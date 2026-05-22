<?php

namespace App\Models;

use App\Enums\CaseBillingPaymentMethod;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseBillingPayment extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'payment_reference_uuid',
        'tenant_id',
        'billing_id',
        'amount',
        'payment_method',
        'payment_date',
        'reference',
        'notes',
        'received_by',
        'metadata',
    ];

    protected $casts = [
        'payment_method' => CaseBillingPaymentMethod::class,
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'metadata' => 'array',
    ];

    public function billing(): BelongsTo
    {
        return $this->belongsTo(CaseBilling::class, 'billing_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
