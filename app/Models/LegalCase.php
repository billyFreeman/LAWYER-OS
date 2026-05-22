<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Database\Factories\LegalCaseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Scout\Searchable;

use App\Traits\InvalidatesCaseSummary;

class LegalCase extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant, HasUuid, Searchable, InvalidatesCaseSummary;

    protected $table = 'cases';

    protected $fillable = [
        'uuid',
        'reference_number',
        'tenant_id',
        'client_id',
        'court_id',
        'title',
        'description',
        'status',
        'priority',
        'started_at',
        'closed_at'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    // 🔗 Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function court()
    {
        return $this->belongsTo(Court::class);
    }

    public function parties()
    {
        return $this->hasMany(CaseParty::class, 'case_id');
    }

    public function claims()
    {
        return $this->hasMany(CaseClaim::class, 'case_id')->orderBy('ordering');
    }

    public function fields()
    {
        return $this->hasMany(CaseField::class, 'case_id');
    }

    public function events()
    {
        return $this->hasMany(CaseEvent::class, 'case_id')->orderBy('event_date', 'desc');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'case_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject')->latest();
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'case_id');
    }

    public function billings(): HasMany
    {
        return $this->hasMany(CaseBilling::class, 'case_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'case_id');
    }

    public function caseExpenses(): HasMany
    {
        return $this->hasMany(CaseExpense::class, 'case_id');
    }

    public function hearings(): HasMany
    {
        return $this->hasMany(Hearing::class, 'case_id')->orderBy('hearing_date', 'asc');
    }

    public function latestHearing(): ?Hearing
    {
        return $this->hearings()->where('status', \App\Enums\HearingStatus::Completed)->latest('hearing_date')->first();
    }

    public function nextHearing(): ?Hearing
    {
        return $this->hearings()->where('status', \App\Enums\HearingStatus::Scheduled)->where('hearing_date', '>=', now())->first();
    }

    public function hearingsTimeline()
    {
        return $this->hearings()->orderBy('hearing_date', 'desc')->get();
    }

    public function expenses()
    {
        return $this->belongsToMany(Expense::class, 'case_expenses', 'case_id', 'expense_id')
                    ->withPivot(['allocated_amount', 'is_recoverable', 'recoverable_amount', 'recovery_status'])
                    ->withTimestamps();
    }

    // ─────────────────────────────────────────────
    // Financial Helpers (Accounting Engine)
    // ─────────────────────────────────────────────

    public function totalExpenses(): float
    {
        return (float) $this->caseExpenses()->sum('allocated_amount');
    }

    public function recoverableExpenses(): float
    {
        return (float) $this->caseExpenses()->where('is_recoverable', true)->sum('allocated_amount');
    }

    public function recoveredExpenses(): float
    {
        return (float) $this->caseExpenses()->where('recovery_status', 'recovered')->sum('allocated_amount');
    }

    public function netCaseCost(): float
    {
        return $this->totalExpenses() - $this->recoveredExpenses();
    }

    // ─────────────────────────────────────────────
    // Enterprise Financial Engine (Case Billing)
    // ─────────────────────────────────────────────

    public function totalRevenue(): float
    {
        return (float) $this->billings()
            ->where('status', '!=', \App\Enums\CaseBillingStatus::Canceled)
            ->sum('total_amount');
    }

    public function totalCollected(): float
    {
        return (float) $this->billings()
            ->sum('paid_amount');
    }

    public function outstandingBalance(): float
    {
        return (float) $this->billings()
            ->where('status', '!=', \App\Enums\CaseBillingStatus::Canceled)
            ->sum('balance_due');
    }

    /**
     * Profitability = Revenue (Paid Invoices) - Allocated Expenses
     */
    public function profitability(): array
    {
        $revenue = (float) $this->billings()
            ->where('status', \App\Enums\CaseBillingStatus::Paid)
            ->sum('total_amount');

        $expenses = $this->totalExpenses();
        $profit   = $revenue - $expenses;

        return [
            'gross_revenue' => $revenue,
            'collected' => $this->totalCollected(),
            'outstanding' => $this->outstandingBalance(),
            'recoverable_pending' => (float) $this->caseExpenses()->where('is_recoverable', true)->where('recovery_status', 'pending')->sum('allocated_amount'),
            'expenses' => $expenses,
            'net_profit' => $profit,
            'margin' => $revenue > 0 ? round(($profit / $revenue) * 100, 1) : 0,
        ];
    }

    /**
     * Get the indexable data array for the model.
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'tenant_id' => (int) $this->tenant_id,
            'title' => $this->title,
            'reference_number' => $this->reference_number,
            'status' => $this->status,
            'description' => $this->description,
        ];
    }
}