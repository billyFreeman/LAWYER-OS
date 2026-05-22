<?php

namespace App\Models;

use App\Enums\BriefingDeliveryStatus;
use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DailyBriefing extends Model
{
    use HasFactory, BelongsToTenant, HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid',
        'tenant_id',
        'user_id',
        'briefing_date',
        'payload',
        'priority_summary',
        'generated_at',
        'delivery_status',
        'viewed_at',
        'delivery_channels'
    ];

    protected $casts = [
        'briefing_date'     => 'date',
        'payload'           => 'array',
        'priority_summary'  => 'array',
        'generated_at'      => 'datetime',
        'viewed_at'         => 'datetime',
        'delivery_status'   => BriefingDeliveryStatus::class,
        'delivery_channels' => 'array',
    ];

    // 🔗 Relationships

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    // 🔍 Scopes

    public function scopeToday($query)
    {
        return $query->where('briefing_date', today());
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('viewed_at');
    }

    public function scopeDelivered($query)
    {
        return $query->whereIn('delivery_status', [
            BriefingDeliveryStatus::Viewed,
            BriefingDeliveryStatus::Emailed,
            BriefingDeliveryStatus::WhatsAppSent
        ]);
    }
}
