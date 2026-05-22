<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Plan extends Model
{
    use HasFactory;

    // Plans are GLOBAL (not tenant-scoped) — no BelongsToTenant trait
    protected $fillable = [
        'name',
        'slug',
        'description',
        'monthly_price',
        'yearly_price',
        'lawyer_limit',
        'case_limit',
        'storage_limit_mb',
        'document_generation_limit',
        'ai_generation_limit',
        'features',
        'is_active',
        'is_public',
        'sort_order',
    ];

    protected $casts = [
        'monthly_price'              => 'decimal:2',
        'yearly_price'               => 'decimal:2',
        'lawyer_limit'               => 'integer',
        'case_limit'                 => 'integer',
        'storage_limit_mb'           => 'integer',
        'document_generation_limit'  => 'integer',
        'ai_generation_limit'        => 'integer',
        'features'                   => 'array',
        'is_active'                  => 'boolean',
        'is_public'                  => 'boolean',
        'sort_order'                 => 'integer',
    ];

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    // ─────────────────────────────────────────────
    // Feature Helpers
    // ─────────────────────────────────────────────

    /**
     * Check if this plan has a specific feature flag enabled.
     */
    public function hasFeature(string $feature): bool
    {
        $features = $this->features ?? [];
        return in_array($feature, $features) || isset($features[$feature]) && $features[$feature] === true;
    }

    /**
     * Get price by billing cycle.
     */
    public function priceFor(string $cycle): float
    {
        return $cycle === 'yearly' ? (float) $this->yearly_price : (float) $this->monthly_price;
    }

    /**
     * Whether a limit is unlimited (null = unlimited).
     */
    public function isUnlimited(string $limitColumn): bool
    {
        return is_null($this->$limitColumn);
    }

    /**
     * Get all active public plans, cached for performance.
     */
    public static function getPublicPlans(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('billing.public_plans', 600, function () {
            return static::active()->public()->ordered()->get();
        });
    }

    /**
     * Clear plans cache when a plan is saved/deleted.
     */
    protected static function booted(): void
    {
        static::saved(fn() => Cache::forget('billing.public_plans'));
        static::deleted(fn() => Cache::forget('billing.public_plans'));
    }
}
