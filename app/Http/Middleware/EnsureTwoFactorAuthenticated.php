<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Every admin must have enrolled TOTP and passed it in this session. No exceptions, no bypass flag. */
class EnsureTwoFactorAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user->hasTwoFactorEnabled()) {
            return redirect()->route('admin.2fa.setup');
        }
        if ($request->session()->get('auth.2fa_passed_for') !== $user->id) {
            return redirect()->route('admin.2fa.challenge');
        }

        return $next($request);
    }
}
