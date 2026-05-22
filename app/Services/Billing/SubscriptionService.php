<?php

namespace App\Services\Billing;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Enums\UsageMetric;
use App\Models\BillingInvoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SubscriptionService
{
    public function __construct(
        private readonly UsageTrackingService $usageTracking,
        private readonly SubscriptionBillingService $billingService,
    ) {}

    /**
     * Start a free trial for a tenant on a given plan.
     * Used immediately after onboarding completion.
     */
    public function startTrial(Tenant $tenant, Plan $plan, int $trialDays = 14): Subscription
    {
        return DB::transaction(function () use ($tenant, $plan, $trialDays) {
            // Cancel any existing active subscriptions first
            $this->cancelExistingSubscriptions($tenant);

            $now = now();
            $subscription = Subscription::create([
                'tenant_id'     => $tenant->id,
                'plan_id'       => $plan->id,
                'status'        => SubscriptionStatus::Trial->value,
                'billing_cycle' => BillingCycle::Monthly->value,
                'starts_at'     => $now,
                'trial_ends_at' => $now->copy()->addDays($trialDays),
                'ends_at'       => $now->copy()->addDays($trialDays),
            ]);

            // Initialize usage tracking for all metrics
            $this->usageTracking->initializeForSubscription($subscription);

            // Sync tenant plan reference
            $tenant->update([
                'plan_id'             => $plan->id,
                'subscription_status' => SubscriptionStatus::Trial->value,
            ]);

            Log::info("Trial started for tenant #{$tenant->id} on plan [{$plan->slug}]");

            return $subscription;
        });
    }

    /**
     * Activate a subscription (upgrade from trial or new payment).
     */
    public function activate(Subscription $subscription, BillingCycle $cycle): Subscription
    {
        return DB::transaction(function () use ($subscription, $cycle) {
            $now = now();
            $endsAt = $cycle === BillingCycle::Yearly
                ? $now->copy()->addYear()
                : $now->copy()->addMonth();

            $subscription->update([
                'status'        => SubscriptionStatus::Active->value,
                'billing_cycle' => $cycle->value,
                'starts_at'     => $now,
                'ends_at'       => $endsAt,
                'trial_ends_at' => null,
            ]);

            // Sync tenant reference
            $subscription->tenant->update([
                'subscription_status' => SubscriptionStatus::Active->value,
                'plan_id'             => $subscription->plan_id,
            ]);

            // Generate billing invoice
            $this->billingService->generateBillingInvoice($subscription);

            Log::info("Subscription #{$subscription->id} activated for tenant #{$subscription->tenant_id}");

            return $subscription->fresh();
        });
    }

    /**
     * Create a new subscription for a tenant on a plan.
     */
    public function createForTenant(Tenant $tenant, Plan $plan, BillingCycle $cycle): Subscription
    {
        return DB::transaction(function () use ($tenant, $plan, $cycle) {
            $this->cancelExistingSubscriptions($tenant);

            $now = now();
            $endsAt = $cycle === BillingCycle::Yearly
                ? $now->copy()->addYear()
                : $now->copy()->addMonth();

            $subscription = Subscription::create([
                'tenant_id'     => $tenant->id,
                'plan_id'       => $plan->id,
                'status'        => SubscriptionStatus::Active->value,
                'billing_cycle' => $cycle->value,
                'starts_at'     => $now,
                'ends_at'       => $endsAt,
            ]);

            $this->usageTracking->initializeForSubscription($subscription);

            $tenant->update([
                'plan_id'             => $plan->id,
                'subscription_status' => SubscriptionStatus::Active->value,
            ]);

            $this->billingService->generateBillingInvoice($subscription);

            return $subscription;
        });
    }

    /**
     * Cancel a subscription immediately.
     */
    public function cancel(Subscription $subscription): Subscription
    {
        return DB::transaction(function () use ($subscription) {
            $subscription->update([
                'status'      => SubscriptionStatus::Canceled->value,
                'canceled_at' => now(),
            ]);

            $subscription->tenant->update([
                'subscription_status' => SubscriptionStatus::Canceled->value,
            ]);

            Log::info("Subscription #{$subscription->id} canceled for tenant #{$subscription->tenant_id}");

            return $subscription->fresh();
        });
    }

    /**
     * Renew an active subscription for another cycle.
     */
    public function renew(Subscription $subscription): Subscription
    {
        return DB::transaction(function () use ($subscription) {
            $cycle = $subscription->billing_cycle;
            $newEndsAt = ($cycle === BillingCycle::Yearly)
                ? now()->addYear()
                : now()->addMonth();

            $subscription->update([
                'status'  => SubscriptionStatus::Active->value,
                'ends_at' => $newEndsAt,
            ]);

            // Reset monthly usage metrics
            $this->usageTracking->resetMonthly($subscription->tenant);

            // Generate renewal billing invoice
            $this->billingService->generateBillingInvoice($subscription);

            Log::info("Subscription #{$subscription->id} renewed until {$newEndsAt}");

            return $subscription->fresh();
        });
    }

    /**
     * Mark subscription as expired (called by cron job).
     */
    public function markExpired(Subscription $subscription): void
    {
        $subscription->update([
            'status' => SubscriptionStatus::Expired->value,
        ]);

        $subscription->tenant->update([
            'subscription_status' => SubscriptionStatus::Expired->value,
        ]);
    }

    /**
     * Get the active subscription for a tenant (eager loads plan).
     */
    public function getActiveSubscription(Tenant $tenant): ?Subscription
    {
        return $tenant->activeSubscription()->with('plan')->first();
    }

    /**
     * Cancel all existing active/trial subscriptions for a tenant.
     */
    private function cancelExistingSubscriptions(Tenant $tenant): void
    {
        $tenant->subscriptions()
            ->whereIn('status', [
                SubscriptionStatus::Active->value,
                SubscriptionStatus::Trial->value,
            ])
            ->update([
                'status'      => SubscriptionStatus::Canceled->value,
                'canceled_at' => now(),
            ]);
    }
}
