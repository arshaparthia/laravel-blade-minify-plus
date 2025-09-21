<?php

namespace BladeMinifyPlus;

use voku\helper\HtmlMin;

/**
 * Wrapper around voku\HtmlMin that applies configuration options on
 * construction and exposes a simple minify method.
 */
class HtmlMinifier
{
    /**
     * Instance of the underlying HtmlMin library.
     *
     * @var HtmlMin
     */
    protected HtmlMin $minifier;

    /**
     * Create a new minifier instance.
     *
     * @param array $options An array of option flags keyed by the underlying
     *                       HtmlMin method names (without the 'set' prefix).
     */
    public function __construct(array $options = [])
    {
        $this->minifier = new HtmlMin();

        // Loop through each option and call the corresponding method on the
        // HtmlMin instance. Only boolean values are considered.
        foreach ($options as $method => $value) {
            if (method_exists($this->minifier, $method) && is_bool($value)) {
                $this->minifier->{$method}($value);
            }
        }
    }

    /**
     * Minify the given HTML string.
     *
     * @param string $html Raw HTML to be minified.
     * @return string Minified HTML.
     */
    public function minify(string $html): string
    {
        return $this->minifier->minify($html);
    }
}