<?php

namespace App\Http\Middleware;

use App\Models\LoginEvent;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminIdleTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        $last = (int) $request->session()->get('admin.last_activity', time());
        if (Auth::check() && time() - $last > config('hri.security.idle_timeout_minutes') * 60) {
            LoginEvent::record('timeout', $request->user());
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('status', 'Your session expired after a period of inactivity.');
        }
        $request->session()->put('admin.last_activity', time());

        return $next($request);
    }
}
