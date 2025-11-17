<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Product Module Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the Product module
    |
    */

    'default_currency' => env('PRODUCT_DEFAULT_CURRENCY', 'USD'),

    'pagination' => [
        'per_page' => env('PRODUCT_PER_PAGE', 15),
        'max_per_page' => env('PRODUCT_MAX_PER_PAGE', 100),
    ],

    'stock' => [
        'low_stock_threshold' => env('PRODUCT_LOW_STOCK_THRESHOLD', 10),
        'enable_negative_stock' => env('PRODUCT_ENABLE_NEGATIVE_STOCK', false),
    ],
];
