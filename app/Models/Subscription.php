<?php

namespace App\Models;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use BelongsToTenant, HasFactory;

    protected $fillable = [
        'tenant_id',
        'plan_id',
        'gateway',
        'gateway_subscription_id',
        'status',
        'billing_cycle',
        'starts_at',
        'ends_at',
        'trial_ends_at',
        'canceled_at',
    ];

    protected $casts = [
        'status'        => SubscriptionStatus::class,
        'billing_cycle' => BillingCycle::class,
        'starts_at'     => 'datetime',
        'ends_at'       => 'datetime',
        'trial_ends_at' => 'datetime',
        'canceled_at'   => 'datetime',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(SubscriptionUsage::class);
    }

    public function billingInvoices(): HasMany
    {
        return $this->hasMany(BillingInvoice::class);
    }

    // ─────────────────────────────────────────────
    // Status Helpers
    // ─────────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === SubscriptionStatus::Active;
    }

    public function isOnTrial(): bool
    {
        return $this->status === SubscriptionStatus::Trial
            && ($this->trial_ends_at === null || $this->trial_ends_at->isFuture());
    }

    public function isUsable(): bool
    {
        return $this->status->isUsable();
    }

    public function isExpired(): bool
    {
        return $this->status === SubscriptionStatus::Expired
            || ($this->ends_at !== null && $this->ends_at->isPast() && $this->status !== SubscriptionStatus::Active);
    }

    public function isCanceled(): bool
    {
        return $this->status === SubscriptionStatus::Canceled;
    }

    public function daysRemaining(): int
    {
        if ($this->isOnTrial() && $this->trial_ends_at) {
            return max(0, now()->diffInDays($this->trial_ends_at, false));
        }
        if ($this->ends_at) {
            return max(0, now()->diffInDays($this->ends_at, false));
        }
        return 0;
    }
}
