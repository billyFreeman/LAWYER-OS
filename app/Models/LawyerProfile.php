<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LawyerProfile extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'bar_number',
        'bar_association',
        'city',
        'office_address',
        'office_phone',
        'signature_path',
        'stamp_path'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
