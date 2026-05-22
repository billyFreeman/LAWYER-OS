<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseField extends Model
{
    use HasFactory, BelongsToTenant, HasUuid;

    protected $fillable = [
        'case_id',
        'tenant_id',
        'uuid',
        'key',
        'type',
        'value',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'json'
    ];

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }
}
