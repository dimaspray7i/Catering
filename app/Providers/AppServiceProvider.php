<?php

namespace App\Providers;

use App\Services\SettingService;
use App\Support\WhatsApp;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class);
        $this->app->singleton(WhatsApp::class);
    }

    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        // Generate https:// URLs in production when the site is configured for HTTPS (also behind proxies).
        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by(
            strtolower((string) $request->input('email')).'|'.$request->ip()
        ));

        View::composer('*', function ($view) {
            $view->with('site', $this->app->make(SettingService::class))
                ->with('wa', $this->app->make(WhatsApp::class));
        });
    }
}
