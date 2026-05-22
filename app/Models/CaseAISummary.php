<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseAISummary extends Model
{
    use BelongsToTenant;

    protected $table = 'case_ai_summaries';

    protected $fillable = [
        'tenant_id',
        'legal_case_id',
        'generated_by',
        'status',
        'is_stale',
        'failure_reason',
        'last_generated_at',
        'provider',
        'model',
        'summary_type',
        'summary_content',
        'source_hash',
        'document_count',
        'tokens_used',
        'cost',
        'language',
        'version',
        'is_latest',
        'generated_at',
        'expires_at',
    ];

    protected $casts = [
        'is_stale' => 'boolean',
        'is_latest' => 'boolean',
        'last_generated_at' => 'datetime',
        'generated_at' => 'datetime',
        'expires_at' => 'datetime',
        'cost' => 'decimal:4',
        'document_count' => 'integer',
        'tokens_used' => 'integer',
        'version' => 'integer',
    ];

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'legal_case_id');
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
