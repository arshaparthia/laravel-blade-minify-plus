<?php

namespace BladeMinifyPlus;

use BladeMinifyPlus\Middleware\MinifyHtmlMiddleware;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider responsible for bootstrapping the BladeMinifyPlus package.
 *
 * Works with both Kernel-based apps (Laravel <= 10) and bootstrap/app.php
 * middleware registration (Laravel 11+).
 */
class BladeMinifyPlusServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/blade-minify-plus.php', 'blade-minify-plus');

        $this->app->singleton(HtmlMinifier::class, function () {
            return new HtmlMinifier(config('blade-minify-plus.options', []));
        });
    }

    /**
     * Perform post-registration booting of services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/blade-minify-plus.php' => config_path('blade-minify-plus.php'),
        ], 'blade-minify-plus-config');

        if ($this->app->bound('router')) {
            $this->app['router']->aliasMiddleware('minify', MinifyHtmlMiddleware::class);
        }
    }
}
