<?php

namespace App\Models;

use App\Enums\ExpensePaymentMethod;
use App\Enums\ExpenseStatus;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use BelongsToTenant, HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'category_id',
        'created_by',
        'title',
        'description',
        'amount',
        'currency',
        'expense_date',
        'payment_method',
        'vendor_name',
        'receipt_path',
        'status',
        'is_tax_deductible',
        'metadata',
    ];

    protected $casts = [
        'status'            => ExpenseStatus::class,
        'payment_method'    => ExpensePaymentMethod::class,
        'expense_date'      => 'date',
        'amount'            => 'decimal:2',
        'is_tax_deductible' => 'boolean',
        'metadata'          => 'array',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByDateRange(Builder $query, ?string $from, ?string $to): Builder
    {
        return $query
            ->when($from, fn ($q) => $q->whereDate('expense_date', '>=', $from))
            ->when($to,   fn ($q) => $q->whereDate('expense_date', '<=', $to));
    }

    public function scopeByCategory(Builder $query, ?int $categoryId): Builder
    {
        return $query->when($categoryId, fn ($q) => $q->where('category_id', $categoryId));
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    public function hasReceipt(): bool
    {
        return !empty($this->receipt_path);
    }

    public function isPaid(): bool
    {
        return $this->status === ExpenseStatus::Paid;
    }

    // ─────────────────────────────────────────────
    // AI / OCR Metadata Helpers
    // ─────────────────────────────────────────────

    public function getAiConfidence(): ?float
    {
        return $this->metadata['ai_confidence'] ?? null;
    }

    public function getOcrText(): ?string
    {
        return $this->metadata['ocr_text'] ?? null;
    }

    public function getExtractedVendor(): ?string
    {
        return $this->metadata['extracted_vendor'] ?? null;
    }

    public function getExtractedInvoiceNumber(): ?string
    {
        return $this->metadata['extracted_invoice_number'] ?? null;
    }

    // ─────────────────────────────────────────────
    // Matter Allocation (Legal ERP Extension)
    // ─────────────────────────────────────────────

    public function caseAllocations()
    {
        return $this->hasMany(CaseExpense::class, 'expense_id');
    }

    public function allocatedCases()
    {
        return $this->belongsToMany(LegalCase::class, 'case_expenses', 'expense_id', 'case_id')
                    ->withPivot(['allocated_amount', 'is_recoverable', 'recoverable_amount', 'recovery_status'])
                    ->withTimestamps();
    }

    public function allocatedAmount(): float
    {
        return (float) $this->caseAllocations()->sum('allocated_amount');
    }

    public function remainingUnallocatedAmount(): float
    {
        return (float) $this->amount - $this->allocatedAmount();
    }
}
