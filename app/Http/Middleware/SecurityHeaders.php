<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Vite::useCspNonce();
        /** @var Response $response */
        $response = $next($request);

        $dev = app()->environment('local') && file_exists(public_path('hot'));
        $viteDev = $dev ? ' http://localhost:5173 ws://localhost:5173 http://[::1]:5173 ws://[::1]:5173' : '';
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}'".$viteDev,
            "style-src 'self' 'unsafe-inline'".$viteDev, // Vue transition/inline style attributes
            "img-src 'self' data: https:",
            "font-src 'self'",
            "connect-src 'self'".$viteDev,
            "media-src 'self' https:",
            'frame-src https://www.youtube-nocookie.com https://www.google.com',
            "frame-ancestors 'none'",
            "form-action 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            $request->isSecure() ? 'upgrade-insecure-requests' : '',
        ]);

        $headers = [
            'Content-Security-Policy' => rtrim($csp, '; '),
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
            'Cross-Origin-Resource-Policy' => 'same-origin',
        ];
        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=63072000; includeSubDomains; preload';
        }
        foreach ($headers as $k => $v) {
            $response->headers->set($k, $v);
        }
        $response->headers->remove('X-Powered-By');
        if (! headers_sent()) {
            header_remove('X-Powered-By'); // set by PHP itself when expose_php=On
        }
        $response->headers->remove('Server');

        if (str_starts_with($request->path(), config('hri.admin_prefix'))) {
            $response->headers->set('Cache-Control', 'no-store, private');
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
