<?php

namespace App\Services\Billing;

use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FeatureGateService
{
    private const CACHE_TTL = 600; // 10 minutes

    /**
     * Check if a tenant's current plan includes a specific feature.
     *
     * Usage: $featureGate->canUseFeature($tenant, 'ai_generation')
     */
    public function canUseFeature(Tenant $tenant, string $feature): bool
    {
        // Super admins always have access to all features
        if ($tenant->owner && $tenant->owner->isSuperAdmin()) {
            return true;
        }

        $features = $this->getPlanFeatures($tenant);

        return in_array($feature, $features)
            || (isset($features[$feature]) && $features[$feature] === true);
    }

    /**
     * Get all features available on the tenant's current plan.
     */
    public function getPlanFeatures(Tenant $tenant): array
    {
        return Cache::remember(
            $this->cacheKey($tenant->id),
            self::CACHE_TTL,
            function () use ($tenant) {
                $subscription = $tenant->activeSubscription()->with('plan')->first();

                if (!$subscription || !$subscription->plan) {
                    return [];
                }

                return $subscription->plan->features ?? [];
            }
        );
    }

    /**
     * Gate a feature — throws 403 if not allowed.
     * Use in controllers/services before running premium logic.
     */
    public function checkAndGate(Tenant $tenant, string $feature): void
    {
        if (!$this->canUseFeature($tenant, $feature)) {
            Log::warning("FeatureGate: Tenant #{$tenant->id} attempted to access gated feature [{$feature}]");
            abort(403, __('billing.feature_not_available', ['feature' => $feature]));
        }
    }

    /**
     * Get the tenant's current plan (cached).
     */
    public function getCurrentPlan(Tenant $tenant): ?Plan
    {
        $subscription = $tenant->activeSubscription()->with('plan')->first();
        return $subscription?->plan;
    }

    /**
     * Clear the feature cache for a tenant (call when subscription changes).
     */
    public function clearCache(Tenant $tenant): void
    {
        Cache::forget($this->cacheKey($tenant->id));
    }

    private function cacheKey(int $tenantId): string
    {
        return "billing.features.{$tenantId}";
    }
}
