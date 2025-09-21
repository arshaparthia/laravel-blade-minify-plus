<?php

namespace BladeMinifyPlus\Middleware;

use Closure;
use BladeMinifyPlus\HtmlMinifier;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Illuminate\Http\JsonResponse;

/**
 * Middleware that intercepts HTML responses and minifies their body using
 * the configured HtmlMinifier. Minification can be toggled on or off via
 * configuration and skipped entirely for specific routes.
 */
class MinifyHtmlMiddleware
{
    /**
     * The HtmlMinifier instance to use for minifying responses.
     *
     * @var HtmlMinifier
     */
    protected HtmlMinifier $minifier;

    /**
     * Inject the minifier into the middleware.
     */
    public function __construct(HtmlMinifier $minifier)
    {
        $this->minifier = $minifier;
    }

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Let the request proceed first
        $response = $next($request);

        // If disabled via config, short-circuit
        if (!config('blade-minify-plus.enabled', true)) {
            return $response;
        }

        // Skip non-HTML responses (JSON, binary files, etc.)
        if ($response instanceof BinaryFileResponse) {
            return $response;
        }
        $contentType = $response->headers->get('Content-Type');
        if ($contentType && !str_contains($contentType, 'text/html')) {
            return $response;
        }

        // Skip routes explicitly configured to be ignored
        $route = $request->route();
        $skipRoutes = config('blade-minify-plus.skip_routes', []);
        if ($route && $route->getName() && in_array($route->getName(), $skipRoutes, true)) {
            return $response;
        }

        // Only operate on string content
        $html = $response->getContent();
        if (!is_string($html) || trim($html) === '') {
            return $response;
        }

        try {
            // Perform the minification. Any exceptions will fall back to the
            // original HTML to avoid breaking the page.
            $minified = $this->minifier->minify($html);
            $response->setContent($minified);
        } catch (\Throwable $e) {
            // Optionally log the exception here or leave as silent failure
        }

        return $response;
    }
}