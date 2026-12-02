<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginEvent;
use App\Models\User;
use App\Notifications\AdminLoginNotification;
use App\Services\AdminNetworkPolicy;
use App\Services\AuditLogger;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    public function __construct(
        private readonly TwoFactorService $twoFactor,
        private readonly AuditLogger $audit,
        private readonly AdminNetworkPolicy $networks,
    ) {}

    public function showLogin(): Response
    {
        return Inertia::render('Admin/Auth/Login', ['status' => session('status')]);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255'], 'password' => ['required', 'string', 'max:255']]);
        $email = strtolower($data['email']);
        $ipKey = 'login-ip:'.$request->ip();
        $acctKey = 'login-acct:'.sha1($email);

        // Brute-force control: per IP and per account, independent of account existence.
        if (RateLimiter::tooManyAttempts($ipKey, 20) || RateLimiter::tooManyAttempts($acctKey, 10)) {
            LoginEvent::record('throttled', null, $email);
            throw ValidationException::withMessages(['email' => 'Too many attempts. Try again in '.max(RateLimiter::availableIn($ipKey), RateLimiter::availableIn($acctKey)).' seconds.']);
        }

        $user = User::where('email', $email)->first();

        if ($user?->isLocked()) {
            LoginEvent::record('locked', $user);
            throw ValidationException::withMessages(['email' => 'This account is temporarily locked. Contact the security administrator if this persists.']);
        }

        // Constant-time path even for unknown accounts.
        $valid = Hash::check($data['password'], $user?->password ?? Cache::rememberForever('auth.dummy-hash', fn () => Hash::make(Str::random(40))));

        if (! $user || ! $valid || ! $user->is_active) {
            RateLimiter::hit($ipKey, 900);
            RateLimiter::hit($acctKey, 900);
            LoginEvent::record('failed', $user, $email);
            if ($user) {
                $this->registerFailure($user);
            }
            throw ValidationException::withMessages(['email' => 'These credentials do not match our records.']);
        }

        if (! $this->networks->allowsUser($user, $request->ip())) {
            LoginEvent::record('ip_denied', $user);
            abort(404);
        }

        RateLimiter::clear($acctKey);
        $user->forceFill(['failed_logins' => 0, 'locked_until' => null])->save();

        // Password step complete; the session is not authenticated until TOTP succeeds.
        $request->session()->regenerate();
        $request->session()->put('auth.pending_user', $user->id);
        $request->session()->put('auth.pending_at', time());

        return $user->hasTwoFactorEnabled()
            ? redirect()->route('admin.2fa.challenge')
            : $this->completeLogin($request, $user, enrolling: true);
    }

    public function showChallenge(Request $request): Response|RedirectResponse
    {
        if (! $this->pendingUser($request) && ! Auth::check()) {
            return redirect()->route('admin.login');
        }

        return Inertia::render('Admin/Auth/TwoFactorChallenge');
    }

    public function challenge(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['nullable', 'string', 'max:16'], 'recovery_code' => ['nullable', 'string', 'max:32']]);
        $user = $this->pendingUser($request) ?? Auth::user();
        if (! $user) {
            return redirect()->route('admin.login');
        }
        $key = '2fa:'.$user->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['code' => 'Too many attempts. Wait '.RateLimiter::availableIn($key).' seconds.']);
        }

        $ok = $request->filled('recovery_code')
            ? $this->twoFactor->useRecoveryCode($user, $request->string('recovery_code'))
            : $this->twoFactor->verify($user, (string) $request->input('code'));

        if (! $ok) {
            RateLimiter::hit($key, 300);
            LoginEvent::record('2fa_failed', $user);
            $this->registerFailure($user);
            throw ValidationException::withMessages(['code' => 'The code is invalid or has already been used.']);
        }
        RateLimiter::clear($key);
        if ($request->filled('recovery_code')) {
            $this->audit->log('auth.recovery_code_used', $user, null, ['remaining' => count($user->two_factor_recovery_codes ?? [])], $user->id);
        }

        return $this->completeLogin($request, $user);
    }

    public function showReauth(): Response
    {
        return Inertia::render('Admin/Auth/TwoFactorChallenge', ['reauth' => true]);
    }

    public function reauth(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:16']]);
        $key = '2fa:'.$request->user()->id;
        if (RateLimiter::tooManyAttempts($key, 5) || ! $this->twoFactor->verify($request->user(), $request->input('code'))) {
            RateLimiter::hit($key, 300);
            throw ValidationException::withMessages(['code' => 'The code is invalid.']);
        }
        $request->session()->put('auth.2fa_confirmed_at', time());

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        LoginEvent::record('logout', $request->user());
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function completeLogin(Request $request, User $user, bool $enrolling = false): RedirectResponse
    {
        $request->session()->forget(['auth.pending_user', 'auth.pending_at']);
        Auth::login($user);                          // never "remember me" for admins
        $request->session()->regenerate();           // prevent session fixation
        $request->session()->put('admin.last_activity', time());

        if ($enrolling) {
            LoginEvent::record('password_ok_enrolling', $user);

            return redirect()->route('admin.2fa.setup');
        }

        $request->session()->put('auth.2fa_passed_for', $user->id);
        $request->session()->put('auth.2fa_confirmed_at', time());
        $this->enforceSessionLimit($user, $request->session()->getId());

        $newIp = $user->last_login_ip !== null && $user->last_login_ip !== $request->ip();
        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->save();
        LoginEvent::record('success', $user);
        $user->notify(new AdminLoginNotification($request->ip(), (string) $request->userAgent(), $newIp));

        if ($user->password_changed_at && $user->password_changed_at->lt(now()->subDays(config('hri.security.password_max_age_days')))) {
            return redirect()->route('admin.account')->with('status', 'Your password has expired. Please choose a new one.');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    /** Keep at most N concurrent sessions; the oldest are terminated. */
    private function enforceSessionLimit(User $user, string $currentId): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }
        $keep = max(1, config('hri.security.max_concurrent_sessions'));
        $old = DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $currentId)
            ->orderByDesc('last_activity')->skip($keep - 1)->take(1000)->pluck('id');
        if ($old->isNotEmpty()) {
            DB::table('sessions')->whereIn('id', $old)->delete();
            $this->audit->log('auth.sessions_pruned', $user, null, ['count' => $old->count()], $user->id);
        }
    }

    private function registerFailure(User $user): void
    {
        $failed = $user->failed_logins + 1;
        $attrs = ['failed_logins' => $failed];
        $max = config('hri.security.max_failed_logins');
        if ($failed % $max === 0) {
            // Progressive lockout: 15, 30, 60 … minutes, capped at 24 h.
            $minutes = min(1440, config('hri.security.lockout_minutes') * 2 ** (intdiv($failed, $max) - 1));
            $attrs['locked_until'] = now()->addMinutes($minutes);
            $this->audit->log('auth.account_locked', $user, null, ['minutes' => $minutes], $user->id);
        }
        $user->forceFill($attrs)->save();
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('auth.pending_user');
        if (! $id || time() - (int) $request->session()->get('auth.pending_at') > 300) {
            return null;
        }

        return User::find($id);
    }
}
