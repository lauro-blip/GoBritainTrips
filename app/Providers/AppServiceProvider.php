<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Enquiries: limit per IP (config/gotour.php).
        RateLimiter::for('enquiries', fn (Request $r) => Limit::perMinute(config('gotour.rate_limit_per_minute'))->by($r->ip()));

        // Admin login: 5 attempts per minute per email+IP.
        RateLimiter::for('admin-login', fn (Request $r) => Limit::perMinute(5)->by(strtolower((string) $r->input('email')).'|'.$r->ip()));

        // Production never auto-uses a development app URL for generated links.
        View::composer(['layouts.app', 'partials.*', 'components.*'], function ($view) {
            $view->with('site', \App\Models\Setting::everything());
        });
    }
}
