<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientAIExtraction extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'client_ai_extractions';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'session_uuid',
        'uploaded_files',
        'extracted_payload',
        'merged_payload',
        'confidence_score',
        'extraction_type',
        'processing_status',
        'approved_at',
        'rejected_at'
    ];

    protected $casts = [
        'uploaded_files' => 'array',
        'extracted_payload' => 'array',
        'merged_payload' => 'array',
        'confidence_score' => 'float',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function audits()
    {
        return $this->hasMany(ClientAIExtractionAudit::class, 'client_ai_extraction_id');
    }
}
