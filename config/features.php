<?php

return [
    'mobile_api' => env('FEATURE_MOBILE_API', false),
    'redis_ai_queue' => env('FEATURE_REDIS_AI_QUEUE', false),
    'websockets' => env('FEATURE_WEBSOCKETS', false),
    'signed_urls' => env('FEATURE_SIGNED_URLS', false),
    'meilisearch' => env('FEATURE_MEILISEARCH', false),
];
