<?php

namespace App\Support\Performance;

use Illuminate\Support\Facades\Redis;

class QueueMetrics
{
    /**
     * Record execution time for a given job type.
     */
    public static function recordExecutionTime(string $jobName, float $milliseconds): void
    {
        // Horizon readiness: Track metrics per job type
        // In a real implementation without Horizon, we could use Redis directly
        // Redis::zadd('queue:metrics:execution_time', $milliseconds, $jobName);
    }

    /**
     * Get the throughput metric.
     */
    public static function getThroughput(): array
    {
        // Placeholder for throughput calculations
        return [
            'jobs_per_minute' => 0,
        ];
    }
}
