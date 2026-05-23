<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Specialized Queue Configurations
    |--------------------------------------------------------------------------
    |
    | Here we define specific queue connections and thresholds, separated
    | from the global queue.php file to allow graceful degradation and
    | independent monitoring configurations.
    |
    */

    'ai' => [
        'connection' => env('AI_QUEUE_CONNECTION', 'database'),
        'queue'      => 'ai',
        'timeout'    => 300,
        'tries'      => 3,
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Health Monitoring Thresholds
    |--------------------------------------------------------------------------
    |
    | Define latency (seconds) and volume thresholds before raising alerts.
    |
    */
    'monitoring' => [
        'latency' => [
            'warning'  => env('QUEUE_LATENCY_WARNING', 30),
            'critical' => env('QUEUE_LATENCY_CRITICAL', 90),
        ],

        'stuck_job' => [
            'warning'  => env('QUEUE_STUCK_WARNING', 300),
            'critical' => env('QUEUE_STUCK_CRITICAL', 900),
        ],

        'failed_jobs' => [
            'warning'  => env('QUEUE_FAILED_WARNING', 5),
            'critical' => env('QUEUE_FAILED_CRITICAL', 20),
        ],
    ],

];
