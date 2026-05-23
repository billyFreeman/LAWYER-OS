<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Exception;

class QueueResolverService
{
    /**
     * Get the safest connection to use for AI jobs.
     * Fallback to 'database' if Redis is unavailable.
     */
    public static function resolveAIConnection(): string
    {
        $connection = config('queues.ai.connection', 'database');

        if ($connection === 'redis') {
            if (self::isRedisAvailable()) {
                return 'redis';
            }

            Log::warning('Redis connection failed or unavailable. Falling back to database queue connection for AI jobs.');
            return 'database';
        }

        return $connection;
    }

    /**
     * Safely dispatch an AI job.
     */
    public static function dispatchAI($job)
    {
        $connection = self::resolveAIConnection();
        $queue = config('queues.ai.queue', 'ai');

        return dispatch($job)->onConnection($connection)->onQueue($queue);
    }

    /**
     * Check if Redis is actually responsive.
     */
    private static function isRedisAvailable(): bool
    {
        try {
            // ping will throw an exception if Redis is down or missing
            Redis::connection()->ping();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
