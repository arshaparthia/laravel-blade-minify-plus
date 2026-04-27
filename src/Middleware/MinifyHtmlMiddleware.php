<?php

namespace BladeMinifyPlus\Middleware;

use BladeMinifyPlus\HtmlMinifier;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Middleware that intercepts eligible HTML responses and minifies them.
 */
class MinifyHtmlMiddleware
{
    /**
     * The HtmlMinifier instance used for minifying responses.
     */
    protected HtmlMinifier $minifier;

    public function __construct(HtmlMinifier $minifier)
    {
        $this->minifier = $minifier;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (! $response instanceof Response || ! $this->shouldMinify($request, $response)) {
            return $response;
        }

        $html = $response->getContent();

        if (! is_string($html) || trim($html) === '') {
            return $response;
        }

        try {
            $response->setContent($this->minifier->minify($html));
        } catch (\Throwable) {
            // Fail-safe: keep the original response content.
        }

        return $response;
    }

    /**
     * Determine whether this request/response pair should be minified.
     */
    protected function shouldMinify(Request $request, Response $response): bool
    {
        if (! config('blade-minify-plus.enabled', true)) {
            return false;
        }

        if ($response instanceof BinaryFileResponse || $response instanceof StreamedResponse) {
            return false;
        }

        if ($request->isMethod('HEAD')) {
            return false;
        }

        $route = $request->route();
        $skipRoutes = config('blade-minify-plus.skip_routes', []);

        if ($route && $route->getName() && in_array($route->getName(), $skipRoutes, true)) {
            return false;
        }

        $contentType = strtolower((string) $response->headers->get('Content-Type'));

        if ($contentType === '') {
            return true;
        }

        return str_contains($contentType, 'text/html') || str_contains($contentType, 'application/xhtml+xml');
    }
}
