<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginEvent;
use App\Services\AuditLogger;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorController extends Controller
{
    public function __construct(private readonly TwoFactorService $twoFactor, private readonly AuditLogger $audit) {}

    /** Enrolment: a fresh secret is held in the session until the user proves they scanned it. */
    public function setup(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        if ($user->hasTwoFactorEnabled() && $request->session()->get('auth.2fa_passed_for') === $user->id) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->hasTwoFactorEnabled()) {
            return redirect()->route('admin.2fa.challenge');
        }
        $secret = $request->session()->get('2fa.enrol_secret') ?? $this->twoFactor->generateSecret();
        $request->session()->put('2fa.enrol_secret', $secret);

        return Inertia::render('Admin/Auth/TwoFactorSetup', [
            'qr' => $this->twoFactor->qrSvg($user, $secret),
            'secret' => trim(chunk_split($secret, 4, ' ')),
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:16']]);
        $user = $request->user();
        $secret = $request->session()->get('2fa.enrol_secret');
        if (! $secret || $user->hasTwoFactorEnabled() || ! $this->twoFactor->verify($user, $request->input('code'), $secret)) {
            throw ValidationException::withMessages(['code' => 'That code did not match. Check the time on your phone and try again.']);
        }
        $user->forceFill(['two_factor_secret' => $secret, 'two_factor_confirmed_at' => now()])->save();
        $codes = $this->twoFactor->regenerateRecoveryCodes($user);
        $request->session()->forget('2fa.enrol_secret');
        $request->session()->regenerate();
        $request->session()->put('auth.2fa_passed_for', $user->id);
        $request->session()->put('auth.2fa_confirmed_at', time());
        LoginEvent::record('success', $user);
        $this->audit->log('auth.2fa_enrolled', $user);

        return redirect()->route('admin.2fa.recovery')->with('recoveryCodes', $codes);
    }

    public function recovery(Request $request): Response
    {
        return Inertia::render('Admin/Auth/RecoveryCodes', ['codes' => $request->session()->get('recoveryCodes', [])]);
    }

    public function regenerate(Request $request): RedirectResponse
    {
        $codes = $this->twoFactor->regenerateRecoveryCodes($request->user());
        $this->audit->log('auth.recovery_codes_regenerated', $request->user());

        return redirect()->route('admin.2fa.recovery')->with('recoveryCodes', $codes);
    }
}
