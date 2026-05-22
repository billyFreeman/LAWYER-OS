<?php

namespace App\Models;

use App\Enums\CaseBillingStatus;
use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseBilling extends Model
{
    use HasFactory, BelongsToTenant, HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid',
        'tenant_id',
        'case_id',
        'client_id',
        'invoice_number',
        'prefix',
        'sequence_number',
        'fiscal_year',
        'title',
        'description',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'balance_due',
        'status',
        'currency',
        'due_date',
        'issued_at',
        'paid_at',
        'created_by',
        'metadata',
    ];

    protected $casts = [
        'status' => CaseBillingStatus::class,
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_due' => 'decimal:2',
        'due_date' => 'date',
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
        'metadata' => 'array',
    ];

    // 🔗 Relations
    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function case(): BelongsTo
    {
        return $this->legalCase();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CaseBillingItem::class, 'billing_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(CaseBillingPayment::class, 'billing_id');
    }

    // 💡 Helpers
    public function isPaid(): bool
    {
        return $this->status === CaseBillingStatus::Paid;
    }

    public function isOverdue(): bool
    {
        return $this->status !== CaseBillingStatus::Paid 
            && $this->due_date 
            && $this->due_date->isPast();
    }

    public function remainingBalance(): float
    {
        return (float) $this->balance_due;
    }

    public function profitMargin(): float
    {
        if ($this->total_amount <= 0) return 0;
        
        // Simplified profitability at invoice level
        // (Revenue - Tax) / Total
        $revenue = $this->total_amount - $this->tax_amount;
        return round(($revenue / $this->total_amount) * 100, 1);
    }
}
