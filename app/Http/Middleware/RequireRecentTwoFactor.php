<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Re-authentication gate for sensitive actions (users, roles, trusted networks, 2FA reset). */
class RequireRecentTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $at = (int) $request->session()->get('auth.2fa_confirmed_at', 0);
        if (time() - $at > config('hri.two_factor.reauth_minutes') * 60) {
            if ($request->isMethod('GET')) {
                $request->session()->put('url.intended', $request->fullUrl());
            }

            return redirect()->route('admin.reauth')->with('status', 'Please confirm your authenticator code to continue.');
        }

        return $next($request);
    }
}
