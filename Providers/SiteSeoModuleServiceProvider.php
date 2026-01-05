<?php

namespace App\Modules\SiteSeo\Providers;

use App\Modules\SiteSeo\Repositories\SiteSeoRepository;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class SiteSeoModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SiteSeoRepository::class, function ($app) {
            return new SiteSeoRepository(new \App\Modules\SiteSeo\Models\SiteSeo());
        });
        $this->app->alias(SiteSeoRepository::class, 'modules.site-seo.repository');
    }

    public function boot(): void
    {
        $enabled = (bool) (Config::get('modules.site-seo.enabled', true));
        if (! $enabled) {
            return;
        }

        // Routes are loaded from routes/admin_new.php
        // $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Publish JSX views
        $this->publishes([
            __DIR__ . '/../resources/js/pages/siteseo' => resource_path('js/pages/siteseo'),
        ], 'site-seo-views');
    }
}

