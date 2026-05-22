<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\InvalidatesCaseSummary;

class CaseClaim extends Model
{
    use HasFactory, BelongsToTenant, HasUuid, InvalidatesCaseSummary;

    protected $fillable = [
        'case_id',
        'tenant_id',
        'uuid',
        'category',
        'title',
        'content',
        'amount',
        'currency',
        'ordering'
    ];

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }
}
