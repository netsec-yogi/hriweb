<?php

namespace App\Providers;

use App\Support\MediaRenderer;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Per-request memo of loaded media records (also matters for long-lived workers and tests).
        Event::listen(RequestHandled::class, fn () => MediaRenderer::flush());
    }
}
