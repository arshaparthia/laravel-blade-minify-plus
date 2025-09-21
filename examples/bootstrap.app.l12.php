<?php
// Example bootstrap/app.php snippet for Laravel 12 to register the BladeMinifyPlus middleware efficiently.
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use BladeMinifyPlus\Middleware\MinifyHtmlMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Alias for routes: ->middleware('minify')
        $middleware->alias([
            'minify' => MinifyHtmlMiddleware::class,
        ]);

        // Optionally add to the 'web' group automatically, production only
        if (config('app.env') === 'production' && config('blade-minify-plus.enabled', true)) {
            $middleware->appendToGroup('web', MinifyHtmlMiddleware::class);
        }

        // Example: ensure minify runs late in the stack
        $middleware->priority([
            // ... other middlewares you want to run earlier
            MinifyHtmlMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // ...
    })
    ->create();
