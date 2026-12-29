<?php

use App\Console\Handlers\Translations\GenericSeoAttributeHandler;
use App\Console\Handlers\Translations\LayoutAttributeHandler;
use App\Console\Handlers\Translations\LayoutDataAttributeHandler;

return [

    /*
    |--------------------------------------------------------------------------
    | Supported Languages
    |--------------------------------------------------------------------------
    |
    | Languages/locales supported by the application. The `lang:check` command
    | uses this list as its priority order before auto-discovering locales in
    | the `lang/` directory.
    |
    */
    'supported_languages' => [
        'id',
        'en',
    ],

    /*
    |--------------------------------------------------------------------------
    | Translation Attribute & Object Scan Handlers
    |--------------------------------------------------------------------------
    |
    | Custom handlers for scanning PHP attributes to extract translation keys.
    |
    */
    'attribute_handlers' => [
        LayoutDataAttributeHandler::class,
        LayoutAttributeHandler::class,
        GenericSeoAttributeHandler::class => [
            'Seo',
            'Title',
        ],
    ],

];
