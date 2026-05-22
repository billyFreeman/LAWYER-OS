<?php

namespace App\Models;

use App\Enums\UsageMetric;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionUsage extends Model
{
    use BelongsToTenant, HasFactory;

    protected $fillable = [
        'tenant_id',
        'subscription_id',
        'metric',
        'used',
        'reset_at',
    ];

    protected $casts = [
        'metric'   => UsageMetric::class,
        'used'     => 'integer',
        'reset_at' => 'datetime',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    public function scopeForMetric($query, UsageMetric $metric)
    {
        return $query->where('metric', $metric->value);
    }
}
