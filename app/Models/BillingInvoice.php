<?php

namespace App\Models;

use App\Enums\BillingInvoiceStatus;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * BillingInvoice — SaaS subscription billing invoices.
 *
 * IMPORTANT: This is NOT the same as App\Models\Invoice which handles
 * client legal service invoices. These are two separate billing concerns.
 */
class BillingInvoice extends Model
{
    use BelongsToTenant, HasFactory;

    protected $table = 'billing_invoices';

    protected $fillable = [
        'tenant_id',
        'subscription_id',
        'invoice_number',
        'amount',
        'currency',
        'status',
        'gateway',
        'gateway_invoice_id',
        'paid_at',
        'due_date',
        'pdf_path',
        'metadata',
    ];

    protected $casts = [
        'status'   => BillingInvoiceStatus::class,
        'amount'   => 'decimal:2',
        'paid_at'  => 'datetime',
        'due_date' => 'datetime',
        'metadata' => 'array',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    public function isPaid(): bool
    {
        return $this->status === BillingInvoiceStatus::Paid;
    }

    public function isPending(): bool
    {
        return $this->status === BillingInvoiceStatus::Pending;
    }

    public function isOverdue(): bool
    {
        return $this->isPending() && $this->due_date && $this->due_date->isPast();
    }

    public function formattedAmount(): string
    {
        return number_format((float) $this->amount, 2) . ' ' . $this->currency;
    }
}
