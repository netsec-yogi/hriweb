<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\LoginEvent;
use App\Models\TrustedNetwork;
use App\Models\User;
use App\Notifications\SecurityAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

/** Hourly: alert on brute-force spikes and expiring emergency access; daily: summary. */
class SecurityDigest extends Command
{
    protected $signature = 'hri:security-digest {--daily}';

    protected $description = 'Send security alerts and the daily digest to security administrators';

    public function handle(): int
    {
        $since = $this->option('daily') ? now()->subDay() : now()->subHour();
        $failed = LoginEvent::whereIn('outcome', ['failed', '2fa_failed', 'throttled'])->where('created_at', '>', $since)->count();
        $denied = LoginEvent::where('outcome', 'ip_denied')->where('created_at', '>', $since)->count();
        $emergency = TrustedNetwork::where('is_emergency', true)->active()->get();
        // Purge expired emergency grants so they cannot be silently revived.
        TrustedNetwork::where('is_emergency', true)->where('expires_at', '<', now()->subDays(30))->delete();

        $lines = [];
        if ($this->option('daily') || $failed >= 25) {
            $lines[] = "Failed sign-in attempts: $failed";
        }
        if ($this->option('daily') || $denied >= 50) {
            $lines[] = "Requests refused by IP binding: $denied";
        }
        foreach ($emergency as $e) {
            $lines[] = "Emergency access ACTIVE: {$e->cidr} ({$e->label}) until {$e->expires_at}";
        }
        if ($this->option('daily')) {
            $lines[] = 'Locked accounts: '.User::where('locked_until', '>', now())->count();
            $lines[] = 'Admins without 2FA enrolled: '.User::whereNull('two_factor_confirmed_at')->where('is_active', true)->count();
            $lines[] = 'Documents not malware-scanned: '.Document::whereIn('scan_status', ['pending', 'skipped'])->count();
        }
        if ($lines) {
            $note = new SecurityAlert($this->option('daily') ? 'Daily security digest' : 'Security alert', $lines);
            Notification::send(User::role('security-admin')->get(), $note);
            if ($to = config('hri.security.security_alert_email')) {
                Notification::route('mail', $to)->notify($note);
            }
        }
        $this->info(implode(PHP_EOL, $lines) ?: 'Nothing to report.');

        return self::SUCCESS;
    }
}
