<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientAIExtractionAudit extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'client_ai_extraction_audits';

    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'client_ai_extraction_id',
        'field_key',
        'original_value',
        'corrected_value',
        'confidence_score'
    ];

    protected $casts = [
        'confidence_score' => 'float',
        'created_at' => 'datetime'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function extraction()
    {
        return $this->belongsTo(ClientAIExtraction::class, 'client_ai_extraction_id');
    }
}
