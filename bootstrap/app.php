<?php

use App\Http\Middleware;
use App\Support\Seo;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware as MiddlewareConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            RateLimiter::for('admin-login', fn (Request $r) => [Limit::perMinute(10)->by($r->ip()), Limit::perMinute(5)->by(strtolower((string) $r->input('email')).'|'.$r->ip())]);
            RateLimiter::for('search', fn (Request $r) => Limit::perMinute(60)->by($r->ip()));
            RateLimiter::for('uploads', fn (Request $r) => Limit::perMinute(20)->by($r->user()?->id ?: $r->ip()));
            RateLimiter::for('media-upload', fn (Request $r) => Limit::perMinute(60)->by($r->user()?->id ?: $r->ip()));
        },
    )
    ->withMiddleware(function (MiddlewareConfig $middleware): void {
        // Trust X-Forwarded-* ONLY from the reverse proxies named in HRI_TRUSTED_PROXIES.
        $proxies = array_values(array_filter(array_map('trim', explode(',', (string) env('HRI_TRUSTED_PROXIES', '')))));
        $middleware->trustProxies(at: $proxies ?: null, headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO | Request::HEADER_X_FORWARDED_PORT);
        $middleware->trustHosts(at: fn () => array_filter([parse_url((string) config('app.url'), PHP_URL_HOST) ? '^'.preg_quote(parse_url((string) config('app.url'), PHP_URL_HOST)).'$' : null]));

        $middleware->web(append: [
            Middleware\SecurityHeaders::class,
            Middleware\HandleInertiaRequests::class,
        ]);
        $middleware->alias([
            'admin.network' => Middleware\RestrictAdminNetwork::class,
            'admin.2fa' => Middleware\EnsureTwoFactorAuthenticated::class,
            'admin.reauth' => Middleware\RequireRecentTwoFactor::class,
            'admin.idle' => Middleware\AdminIdleTimeout::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReportDuplicates();
        // Friendly, information-free error pages; stack traces only ever appear with APP_DEBUG in local dev.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();
            if (! app()->hasDebugModeEnabled() && in_array($status, [403, 404, 410, 419, 429, 500, 503], true) && ! $request->expectsJson()) {
                if ($status === 419) {
                    return back()->with('error', 'Your session expired. Please try again.');
                }

                return Inertia::render('Error', ['status' => $status, 'seo' => Seo::make((string) $status, null, null, [], [], true)])
                    ->toResponse($request)->setStatusCode($status);
            }

            return $response;
        });
    })->create();
