<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Toutes les URL générées (asset, route, url) sont en https en production.
        if (config('rapidpharma.force_https') && $this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
