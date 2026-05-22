<?php

namespace App\Models;

use App\Enums\CaseBillingItemType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseBillingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'billing_id',
        'type',
        'description',
        'quantity',
        'unit_price',
        'total',
        'related_expense_id',
        'hearing_id',
        'case_event_id',
        'metadata',
    ];

    protected $casts = [
        'type' => CaseBillingItemType::class,
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
        'metadata' => 'array',
    ];

    public function billing(): BelongsTo
    {
        return $this->belongsTo(CaseBilling::class, 'billing_id');
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(CaseExpense::class, 'related_expense_id');
    }

    public function hearing(): BelongsTo
    {
        return $this->belongsTo(Hearing::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(CaseEvent::class, 'case_event_id');
    }
}
