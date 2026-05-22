<?php

namespace App\Models;

use App\Enums\UsageMetric;
use App\Services\Billing\FeatureGateService;
use App\Services\Billing\UsageTrackingService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'legal_name',
        'email',
        'phone',
        'city',
        'subscription_plan',
        'bar_number',
        'status',
        'verified_at',
        'verified_by',
        'expected_team_size',
        'lawyers_count',
        'practice_areas',
        'preferred_language',
        'logo_path',
        'stamp_path',
        'signature_path',
        'owner_user_id',
        'is_onboarding_completed',
        'onboarding_step',
        'onboarding_started_at',
        'onboarding_completed_at',
        'subscription_status',
        'plan_id',
    ];

    protected $casts = [
        'verified_at'             => 'datetime',
        'practice_areas'          => 'array',
        'is_onboarding_completed' => 'boolean',
        'onboarding_started_at'   => 'datetime',
        'onboarding_completed_at' => 'datetime',
    ];

    // ─────────────────────────────────────────────
    // Existing Relationships (preserved)
    // ─────────────────────────────────────────────

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // ─────────────────────────────────────────────
    // Billing Relationships (new — non-breaking)
    // ─────────────────────────────────────────────

    /**
     * Get the tenant's current active or trial subscription.
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)
            ->whereIn('status', ['active', 'trial'])
            ->latest();
    }

    /**
     * Get all subscriptions for this tenant.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get the current plan via the FK already on the tenants table.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Get all billing invoices (SaaS subscription invoices, not client invoices).
     */
    public function billingInvoices(): HasMany
    {
        return $this->hasMany(BillingInvoice::class);
    }

    // ─────────────────────────────────────────────
    // Feature Gate Helpers
    // ─────────────────────────────────────────────

    /**
     * Check if the tenant's current plan includes a specific feature.
     *
     * Usage: $tenant->canUseFeature('ai_generation')
     */
    public function canUseFeature(string $feature): bool
    {
        return app(FeatureGateService::class)->canUseFeature($this, $feature);
    }

    /**
     * Check if the tenant has reached a usage quota limit.
     *
     * Usage: $tenant->hasReachedLimit('documents_generated')
     */
    public function hasReachedLimit(string $metric): bool
    {
        $usageMetric = UsageMetric::from($metric);
        return app(UsageTrackingService::class)->hasReachedLimit($this, $usageMetric);
    }

    /**
     * Get the current subscription (active or trial).
     */
    public function currentSubscription(): ?Subscription
    {
        return $this->activeSubscription()->with('plan')->first();
    }
}
