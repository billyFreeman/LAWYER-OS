<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CaseParty extends Model
{
    use HasFactory, BelongsToTenant, HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid',
        'tenant_id',
        'case_id',
        'client_id',
        'type',
        'full_name',
        'identity_number',
        'identity_type',
        'profession',
        'address',
        'phone',
        'email'
    ];

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
