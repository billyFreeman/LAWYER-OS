<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class QueueHealthMonitorService
{
    /**
     * Get a comprehensive health report for all queues.
     */
    public static function getHealthReport(): array
    {
        return [
            'database' => self::checkDatabaseQueue(),
            'ai_redis' => self::checkRedisQueue('ai'),
        ];
    }

    /**
     * Check the health of the default database queue.
     */
    private static function checkDatabaseQueue(): array
    {
        $pendingCount = DB::table('jobs')->count();
        $failedCount = DB::table('failed_jobs')->count();
        
        $oldestJob = DB::table('jobs')->orderBy('created_at', 'asc')->first();
        $maxLatency = 0;
        
        if ($oldestJob) {
            // created_at in jobs table is usually an integer timestamp
            $maxLatency = Carbon::now()->timestamp - $oldestJob->created_at;
        }

        return [
            'status' => 'operational',
            'pending_jobs' => $pendingCount,
            'failed_jobs' => $failedCount,
            'max_latency_seconds' => $maxLatency,
            'alerts' => self::generateAlerts($pendingCount, $failedCount, $maxLatency)
        ];
    }

    /**
     * Check the health of a specific Redis queue if available.
     */
    private static function checkRedisQueue(string $queueName): array
    {
        try {
            if (!QueueResolverService::resolveAIConnection() === 'redis') {
                return ['status' => 'inactive', 'reason' => 'Redis is not available or configured'];
            }

            // Using Laravel's Redis facade to query queue length
            $pendingCount = Redis::connection()->llen('queues:' . $queueName);
            
            // To properly track latency and failed jobs in Redis without Horizon, 
            // we would need more complex Redis queries. Horizon will handle this better when enabled.
            // For this read-only monitor, we return basic metrics.

            return [
                'status' => 'operational',
                'pending_jobs' => $pendingCount,
                'alerts' => []
            ];
        } catch (\Exception $e) {
            Log::error("Failed to check Redis queue health: " . $e->getMessage());
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate read-only alerts based on configured thresholds.
     */
    private static function generateAlerts(int $pending, int $failed, int $latency): array
    {
        $alerts = [];
        
        $failedCritical = config('queues.monitoring.failed_jobs.critical', 20);
        $failedWarning = config('queues.monitoring.failed_jobs.warning', 5);
        
        if ($failed >= $failedCritical) {
            $alerts[] = ['level' => 'critical', 'message' => "High failed jobs count: {$failed}"];
        } elseif ($failed >= $failedWarning) {
            $alerts[] = ['level' => 'warning', 'message' => "Elevated failed jobs count: {$failed}"];
        }

        $latencyCritical = config('queues.monitoring.latency.critical', 90);
        $latencyWarning = config('queues.monitoring.latency.warning', 30);

        if ($latency >= $latencyCritical) {
            $alerts[] = ['level' => 'critical', 'message' => "Critical queue latency: {$latency}s"];
        } elseif ($latency >= $latencyWarning) {
            $alerts[] = ['level' => 'warning', 'message' => "High queue latency: {$latency}s"];
        }

        return $alerts;
    }
}
