<?php

namespace BladeMinifyPlus;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

/**
 * Service provider responsible for bootstrapping the BladeMinifyPlus package.
 *
 * Laravel 11/12 note: Configure middleware via bootstrap/app.php using withMiddleware().
 */
class BladeMinifyPlusServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     */
    public function register(): void
    {
        // Merge our package configuration with the application's copy
        $this->mergeConfigFrom(__DIR__ . '/../config/blade-minify-plus.php', 'blade-minify-plus');

        // Bind the HtmlMinifier as a singleton so it can be reused across requests
        $this->app->singleton(HtmlMinifier::class, function ($app) {
            $options = config('blade-minify-plus.options', []);
            return new HtmlMinifier($options);
        });
    }

    /**
     * Perform post-registration booting of services.
     */
    public function boot(): void
    {
        // Publish configuration when the user runs vendor:publish
        $this->publishes([
            __DIR__ . '/../config/blade-minify-plus.php' => config_path('blade-minify-plus.php'),
        ], 'blade-minify-plus-config');

        // Register the middleware alias so it can be referenced in routes and groups
        $router = $this->app['router'];
        $router->aliasMiddleware('minify', \BladeMinifyPlus\Middleware\MinifyHtmlMiddleware::class);

        /*
         * Optionally you could push the middleware into the web group here. We
         * deliberately avoid this so the developer remains in control over
         * where minification is applied. If you wish to automatically add the
         * middleware to the web group, uncomment the following lines and
         * configure the 'enabled' flag in your config file.
         */
        // if (config('blade-minify-plus.enabled', true)) {
        //     $router->pushMiddlewareToGroup('web', \BladeMinifyPlus\Middleware\MinifyHtmlMiddleware::class);
        // }
    }
}