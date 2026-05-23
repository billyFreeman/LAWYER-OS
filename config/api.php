<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Rate Limiting Config
    |--------------------------------------------------------------------------
    |
    | Define the rate limits for various API groups.
    | These values represent max requests per minute.
    |
    */
    'limits' => [
        'auth'    => env('API_RATE_LIMIT_AUTH', 5),
        'api'     => env('API_RATE_LIMIT_STANDARD', 60),
        'ai'      => env('API_RATE_LIMIT_AI', 10),
        'uploads' => env('API_RATE_LIMIT_UPLOADS', 20),
        'polling' => env('API_RATE_LIMIT_POLLING', 30),
    ],
];
