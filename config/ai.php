<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default AI Provider
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the AI providers below you wish
    | to use as your default provider for all AI-related features.
    | Supported: "openai", "fake"
    |
    */
    'provider' => env('AI_PROVIDER', 'gemini'),

    /*
    |--------------------------------------------------------------------------
    | OpenAI Provider Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration specific to the OpenAI provider.
    |
    */
    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Fake Provider Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for local testing without API credits.
    |
    */
    'fake' => [
        'sleep_seconds' => env('FAKE_AI_SLEEP', 2),
        // If true, randomly simulates a failed response
        'simulate_failures' => env('FAKE_AI_FAILURES', false), 
    ]
];
