<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enable HTML minification
    |--------------------------------------------------------------------------
    |
    | You can disable minification completely by setting this to false. When
    | disabled the middleware and service provider will be registered but
    | simply return the unmodified response.
    */
    'enabled' => env('BLADE_MINIFY_PLUS_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Skip minification for named routes
    |--------------------------------------------------------------------------
    |
    | Sometimes you may need to skip minification on specific routes. For
    | example, pages that produce XML, JSON or contain highly dynamic
    | JavaScript frameworks can be excluded here by their route names. If
    | the current request has a named route matching one of these values
    | the middleware will return the response untouched.
    */
    'skip_routes' => [
        // 'webhook.callback',
    ],

    /*
    |--------------------------------------------------------------------------
    | HtmlMin configuration options
    |--------------------------------------------------------------------------
    |
    | The underlying voku\HtmlMin library exposes many switches to fine tune
    | the minification process. We provide a curated set of options here
    | with conservative defaults intended to avoid breaking your pages.
    | Feel free to override these values in your own configuration file
    | by publishing the config (php artisan vendor:publish).
    |
    | See the HtmlMin README for further information on what these options
    | do: the library removes comments and extra whitespace without
    | breaking the content structure【67217553870066†L183-L187】 and offers
    | additional optimisations such as sorting attributes, removing
    | deprecated type attributes and whitespace around tags【67217553870066†L231-L275】.
    */
    'options' => [
        'doOptimizeViaHtmlDomParser' => true,
        'doRemoveComments' => true,
        'doSumUpWhitespace' => true,
        'doRemoveWhitespaceAroundTags' => true,
        'doOptimizeAttributes' => false,
        'doRemoveHttpPrefixFromAttributes' => false,
        'doRemoveHttpsPrefixFromAttributes' => false,
        'doKeepHttpAndHttpsPrefixOnExternalAttributes' => false,
        'doRemoveDefaultAttributes' => false,
        'doRemoveDeprecatedAnchorName' => true,
        'doRemoveDeprecatedScriptCharsetAttribute' => true,
        'doRemoveDeprecatedTypeFromScriptTag' => true,
        'doRemoveDeprecatedTypeFromStylesheetLink' => true,
        'doRemoveDeprecatedTypeFromStyleAndLinkTag' => true,
        'doRemoveDefaultMediaTypeFromStyleAndLinkTag' => true,
        'doRemoveDefaultTypeFromButton' => true,
        'doRemoveEmptyAttributes' => true,
        'doRemoveValueFromEmptyInput' => true,
        'doSortCssClassNames' => false,
        'doSortHtmlAttributes' => false,
        'doRemoveSpacesBetweenTags' => false,
        'doRemoveOmittedQuotes' => false,
        'doRemoveOmittedHtmlTags' => false,
    ],
];