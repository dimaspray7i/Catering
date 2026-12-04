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

        // Active shipping rules for the public delivery section and the order form (cached on the current request only).
        View::composer(['partials.delivery', 'pages.packages.show'], function ($view) {
            $attributes = request()->attributes;
            if (! $attributes->has('deliveryPolicies')) {
                $attributes->set('deliveryPolicies', \App\Models\DeliveryPolicy::active()->ordered()->with('packages:id,name')->get());
            }
            $view->with('deliveryPolicies', $attributes->get('deliveryPolicies'));
        });

        View::composer('*', function ($view) {
            $view->with('site', $this->app->make(SettingService::class))
                ->with('wa', $this->app->make(WhatsApp::class));
        });
    }
}
