<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enable HTML minification
    |--------------------------------------------------------------------------
    |
    | Set this to false to bypass minification without removing middleware.
    |
    */
    'enabled' => env('BLADE_MINIFY_PLUS_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Skip minification for named routes
    |--------------------------------------------------------------------------
    |
    | Add route names that should return untouched content.
    |
    */
    'skip_routes' => [
        // 'webhook.callback',
    ],

    /*
    |--------------------------------------------------------------------------
    | HtmlMin configuration options
    |--------------------------------------------------------------------------
    |
    | Each key matches a method on voku\helper\HtmlMin.
    | Conservative defaults are used to keep output safe across Laravel 8-13.
    |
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
