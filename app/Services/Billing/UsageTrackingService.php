<?php

namespace App\Services\Billing;

use App\Enums\UsageMetric;
use App\Models\Subscription;
use App\Models\SubscriptionUsage;
use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UsageTrackingService
{
    private const CACHE_TTL = 300; // 5 minutes

    /**
     * Initialize all usage records for a new subscription.
     */
    public function initializeForSubscription(Subscription $subscription): void
    {
        $metrics = UsageMetric::cases();
        $now = now();

        foreach ($metrics as $metric) {
            SubscriptionUsage::updateOrCreate(
                [
                    'tenant_id'       => $subscription->tenant_id,
                    'subscription_id' => $subscription->id,
                    'metric'          => $metric->value,
                ],
                [
                    'used'     => 0,
                    'reset_at' => $now->copy()->addMonth(),
                ]
            );
        }

        $this->clearCache($subscription->tenant_id);
    }

    /**
     * Increment a usage metric by the given amount.
     */
    public function increment(Tenant $tenant, UsageMetric $metric, int $by = 1): void
    {
        $subscription = $tenant->activeSubscription()->first();

        if (!$subscription) {
            Log::warning("UsageTracking: No active subscription for tenant #{$tenant->id}");
            return;
        }

        DB::transaction(function () use ($tenant, $subscription, $metric, $by) {
            SubscriptionUsage::where('tenant_id', $tenant->id)
                ->where('subscription_id', $subscription->id)
                ->where('metric', $metric->value)
                ->increment('used', $by);
        });

        $this->clearCache($tenant->id);
    }

    /**
     * Decrement a usage metric (e.g., when a document is deleted).
     */
    public function decrement(Tenant $tenant, UsageMetric $metric, int $by = 1): void
    {
        $subscription = $tenant->activeSubscription()->first();

        if (!$subscription) {
            return;
        }

        DB::transaction(function () use ($tenant, $subscription, $metric, $by) {
            SubscriptionUsage::where('tenant_id', $tenant->id)
                ->where('subscription_id', $subscription->id)
                ->where('metric', $metric->value)
                ->where('used', '>', 0)
                ->decrement('used', $by);
        });

        $this->clearCache($tenant->id);
    }

    /**
     * Reset all monthly-cycled metrics for a tenant.
     */
    public function resetMonthly(Tenant $tenant): void
    {
        $subscription = $tenant->activeSubscription()->first();

        if (!$subscription) {
            return;
        }

        // Only reset document/ai metrics (not cumulative ones like storage/lawyers)
        $resettableMetrics = [
            UsageMetric::DocumentsGenerated->value,
            UsageMetric::AiRequests->value,
        ];

        SubscriptionUsage::where('tenant_id', $tenant->id)
            ->where('subscription_id', $subscription->id)
            ->whereIn('metric', $resettableMetrics)
            ->update([
                'used'     => 0,
                'reset_at' => now()->addMonth(),
            ]);

        $this->clearCache($tenant->id);
    }

    /**
     * Get the current usage value for a metric.
     */
    public function getUsage(Tenant $tenant, UsageMetric $metric): int
    {
        return (int) Cache::remember(
            $this->cacheKey($tenant->id, $metric->value),
            self::CACHE_TTL,
            function () use ($tenant, $metric) {
                $subscription = $tenant->activeSubscription()->first();

                if (!$subscription) {
                    return 0;
                }

                return SubscriptionUsage::where('tenant_id', $tenant->id)
                    ->where('subscription_id', $subscription->id)
                    ->where('metric', $metric->value)
                    ->value('used') ?? 0;
            }
        );
    }

    /**
     * Get the plan limit for a metric (null = unlimited).
     */
    public function getLimit(Tenant $tenant, UsageMetric $metric): ?int
    {
        $subscription = $tenant->activeSubscription()->with('plan')->first();

        if (!$subscription || !$subscription->plan) {
            return 0;
        }

        $column = $metric->planLimitColumn();
        return $subscription->plan->$column; // null = unlimited
    }

    /**
     * Get usage as a percentage of the plan limit.
     * Returns 0 if unlimited, 100 if at limit.
     */
    public function getPercentage(Tenant $tenant, UsageMetric $metric): float
    {
        $limit = $this->getLimit($tenant, $metric);

        // Unlimited — 0% consumption
        if ($limit === null) {
            return 0.0;
        }

        // No limit configured (should not happen) — treat as 100%
        if ($limit === 0) {
            return 100.0;
        }

        $used = $this->getUsage($tenant, $metric);
        return min(100.0, round(($used / $limit) * 100, 1));
    }

    /**
     * Check if a tenant has reached the plan limit for a metric.
     */
    public function hasReachedLimit(Tenant $tenant, UsageMetric $metric): bool
    {
        $limit = $this->getLimit($tenant, $metric);

        // null = unlimited — never reached
        if ($limit === null) {
            return false;
        }

        return $this->getUsage($tenant, $metric) >= $limit;
    }

    /**
     * Get a full usage summary for a tenant (used on billing dashboard).
     */
    public function getSummary(Tenant $tenant): array
    {
        $summary = [];

        foreach (UsageMetric::cases() as $metric) {
            $used    = $this->getUsage($tenant, $metric);
            $limit   = $this->getLimit($tenant, $metric);
            $percent = $this->getPercentage($tenant, $metric);

            $summary[$metric->value] = [
                'metric'      => $metric,
                'label'       => $metric->label(),
                'used'        => $used,
                'limit'       => $limit,
                'unlimited'   => $limit === null,
                'percentage'  => $percent,
                'at_limit'    => $limit !== null && $used >= $limit,
                'warning'     => $percent >= 80 && $limit !== null,
            ];
        }

        return $summary;
    }

    private function cacheKey(int $tenantId, string $metric): string
    {
        return "billing.usage.{$tenantId}.{$metric}";
    }

    private function clearCache(int $tenantId): void
    {
        foreach (UsageMetric::cases() as $metric) {
            Cache::forget($this->cacheKey($tenantId, $metric->value));
        }
    }
}
