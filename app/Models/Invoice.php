<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Invoice extends Model
{
    use BelongsToTenant, HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'case_id',
        'number',
        'status',
        'issue_date',
        'due_date',
        'total_amount',
        'notes',
        'paid_at',
    ];

    protected $casts = [
        'status'       => InvoiceStatus::class,
        'issue_date'   => 'date',
        'due_date'     => 'date',
        'paid_at'      => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    // ─────────────────────────────────────────────
    // Relations
    // ─────────────────────────────────────────────

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    /**
     * Get the total amount paid across all payments.
     */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    /**
     * Get the remaining balance of the invoice.
     */
    public function getRemainingAmountAttribute(): float
    {
        return (float) $this->total_amount - $this->total_paid;
    }

    /**
     * Recalculate and persist total_amount from line items.
     */
    public function recalculateTotal(): void
    {
        $this->update([
            'total_amount' => $this->items()->sum('total'),
        ]);
    }

    public function isEditable(): bool
    {
        return $this->status === InvoiceStatus::Draft;
    }

    public function isSendable(): bool
    {
        return $this->status === InvoiceStatus::Draft;
    }

    public function isPayable(): bool
    {
        return in_array($this->status, [
            InvoiceStatus::Sent,
            InvoiceStatus::Overdue,
            InvoiceStatus::PartiallyPaid
        ]);
    }

    /**
     * Get the indexable data array for the model.
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'tenant_id' => (int) $this->tenant_id,
            'client_id' => (int) $this->client_id,
            'case_id' => (int) $this->case_id,
            'number' => $this->number,
            'status' => $this->status ? $this->status->value : null,
            'notes' => $this->notes,
        ];
    }
}
