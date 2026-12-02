<?php

namespace App\Services;

use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorService
{
    public function __construct(private readonly Google2FA $engine) {}

    public function generateSecret(): string
    {
        return $this->engine->generateSecretKey(32);
    }

    public function qrSvg(User $user, string $secret): string
    {
        $uri = $this->engine->getQRCodeUrl(config('hri.two_factor.issuer'), $user->email, $secret);

        return (new Writer(new ImageRenderer(new RendererStyle(220, 1), new SvgImageBackEnd)))->writeString($uri);
    }

    /** Verify a TOTP code once: a code that already succeeded cannot be replayed within its window. */
    public function verify(User $user, string $code, ?string $secret = null): bool
    {
        $code = preg_replace('/\s+/', '', $code);
        $secret ??= $user->two_factor_secret;
        if (! $secret || ! preg_match('/^\d{6}$/', $code)) {
            return false;
        }
        $lastTs = Cache::get("2fa:last-ts:{$user->id}");
        $ts = $this->engine->verifyKeyNewer($secret, $code, $lastTs, config('hri.two_factor.window'));
        if ($ts === false) {
            return false;
        }
        Cache::put("2fa:last-ts:{$user->id}", $ts === true ? $this->engine->getTimestamp() : $ts, now()->addMinutes(5));

        return true;
    }

    /** @return list<string> plain codes (shown once); hashes are stored. */
    public function regenerateRecoveryCodes(User $user): array
    {
        $codes = collect(range(1, config('hri.two_factor.recovery_codes')))
            ->map(fn () => Str::upper(Str::random(5).'-'.Str::random(5)))->all();
        $user->forceFill(['two_factor_recovery_codes' => array_map(fn ($c) => Hash::make($c), $codes)])->save();

        return $codes;
    }

    public function useRecoveryCode(User $user, string $code): bool
    {
        $code = Str::upper(trim($code));
        $hashes = $user->two_factor_recovery_codes ?? [];
        foreach ($hashes as $i => $hash) {
            if (Hash::check($code, $hash)) {
                unset($hashes[$i]);
                $user->forceFill(['two_factor_recovery_codes' => array_values($hashes)])->save();

                return true;
            }
        }

        return false;
    }
}
