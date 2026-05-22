<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpenseCategory extends Model
{
    use HasFactory;

    /**
     * NOTE: We intentionally DO NOT use BelongsToTenant here because
     * system categories (tenant_id = null) must be globally visible.
     * Tenant scoping is handled in the repository's forTenant() scope.
     */

    protected $fillable = [
        'tenant_id',
        'name',
        'color',
        'icon',
        'is_system',
    ];

    protected $casts = [
        'is_system' => 'boolean',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'category_id');
    }

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    /**
     * Returns system categories PLUS this tenant's custom categories.
     * The core scope for all tenant-aware category queries.
     */
    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where(function (Builder $q) use ($tenantId) {
            $q->where('is_system', true)
              ->orWhere('tenant_id', $tenantId);
        });
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    public function isEditable(): bool
    {
        return !$this->is_system;
    }
}
