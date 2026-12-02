<?php

namespace App\Http\Middleware;

use App\Models\LoginEvent;
use App\Services\AdminNetworkPolicy;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Server-side IP binding for every admin route, including the login form.
 * The client IP comes from $request->ip(), which honours X-Forwarded-For only
 * when the immediate peer is listed in HRI_TRUSTED_PROXIES (see bootstrap/app.php).
 */
class RestrictAdminNetwork
{
    public function __construct(private readonly AdminNetworkPolicy $policy) {}

    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $user = Auth::user();
        $allowed = $user ? $this->policy->allowsUser($user, $ip) : $this->policy->allowsAnyApproved($ip);

        if (! $allowed) {
            // Record at most one event per IP per minute so a scan cannot flood the log table.
            if (RateLimiter::attempt('ip-denied:'.$ip, 1, fn () => true, 60)) {
                LoginEvent::record('ip_denied', $user);
            }
            Log::channel('security')->warning('admin.ip_denied', ['ip' => $ip, 'user_id' => $user?->id, 'path' => $request->path()]);
            if ($user) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
            }
            abort(404); // do not reveal that an admin portal exists at this address
        }

        return $next($request);
    }
}
