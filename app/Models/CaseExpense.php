<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CaseExpense extends Model
{
    use HasFactory, BelongsToTenant, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'case_id',
        'expense_id',
        'allocated_amount',
        'is_recoverable',
        'recoverable_amount',
        'recovery_status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'allocated_amount'   => 'decimal:2',
        'recoverable_amount' => 'decimal:2',
        'is_recoverable'     => 'boolean',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    public function scopeRecoverable(Builder $query): Builder
    {
        return $query->where('is_recoverable', true);
    }

    public function scopeRecovered(Builder $query): Builder
    {
        return $query->where('recovery_status', 'recovered');
    }

    public function scopePendingRecovery(Builder $query): Builder
    {
        return $query->where('recovery_status', 'pending');
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    public function isRecovered(): bool
    {
        return $this->recovery_status === 'recovered';
    }

    public function isPendingRecovery(): bool
    {
        return $this->recovery_status === 'pending';
    }
}
