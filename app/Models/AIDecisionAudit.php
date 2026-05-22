<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Exception;

class AIDecisionAudit extends Model
{
    use BelongsToTenant;

    // The audits table is strictly additive - no timestamps needed since created_at is automatically written by DB.
    public $timestamps = false;

    protected $table = 'ai_decision_audits';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'document_id',
        'feature',
        'original_ai_payload',
        'approved_payload',
        'rejected_payload',
        'confidence_data',
        'action_type',
        'ip_address',
    ];

    protected $casts = [
        'original_ai_payload' => 'array',
        'approved_payload'    => 'array',
        'rejected_payload'    => 'array',
        'confidence_data'     => 'array',
        'created_at'          => 'datetime',
    ];

    /**
     * Enforce strict immutability. No updates or deletions allowed.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::updating(function ($model) {
            throw new Exception("Enterprise Audit Violation: AI Decision Audit logs are strictly immutable and cannot be updated.");
        });

        static::deleting(function ($model) {
            throw new Exception("Enterprise Audit Violation: AI Decision Audit logs are strictly immutable and cannot be deleted.");
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
