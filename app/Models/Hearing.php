<?php

namespace App\Models;

use App\Enums\HearingOutcomeType;
use App\Enums\HearingStatus;
use App\Enums\HearingType;
use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

use App\Traits\InvalidatesCaseSummary;

class Hearing extends Model
{
    use HasFactory, BelongsToTenant, HasUuid, SoftDeletes, Searchable, InvalidatesCaseSummary;

    protected $fillable = [
        'uuid',
        'tenant_id',
        'case_id',
        'title',
        'court_id',
        'hearing_type',
        'status',
        'outcome_type',
        'hearing_date',
        'next_hearing_date',
        'deadline_date',
        'deadline_type',
        'courtroom',
        'judge_name',
        'clerk_name',
        'assigned_to',
        'result',
        'judgment_summary',
        'procedural_notes',
        'postponement_reason',
        'created_by',
        'metadata'
    ];

    protected $casts = [
        'hearing_type'      => HearingType::class,
        'status'            => HearingStatus::class,
        'outcome_type'      => HearingOutcomeType::class,
        'hearing_date'      => 'datetime',
        'next_hearing_date' => 'datetime',
        'deadline_date'     => 'datetime',
        'metadata'          => 'json',
    ];

    /**
     * Default eager loads to ensure performance and avoid N+1 queries.
     */
    protected $with = ['court', 'createdBy', 'assignedLawyer'];

    // 🔗 Relationships

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedLawyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(HearingAttachment::class);
    }

    // 🔍 Scopes

    public function scopeUpcoming($query)
    {
        return $query->where('hearing_date', '>=', now())
            ->where('status', HearingStatus::Scheduled)
            ->orderBy('hearing_date');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('hearing_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('hearing_date', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    // 📊 Aggregation Helpers for Dashboard

    public static function getMetrics(int $tenantId): array
    {
        $query = self::where('tenant_id', $tenantId);

        return [
            'total'          => (clone $query)->count(),
            'upcoming_week'  => (clone $query)->whereBetween('hearing_date', [now(), now()->addWeek()])->count(),
            'completed'      => (clone $query)->where('status', HearingStatus::Completed)->count(),
            'postponed_rate' => self::calculatePostponedRate($tenantId),
            'judgment_ready' => (clone $query)->where('hearing_type', HearingType::Judgment)->count(),
        ];
    }

    private static function calculatePostponedRate(int $tenantId): float
    {
        $total = self::where('tenant_id', $tenantId)->count();
        if ($total === 0) return 0;

        $postponed = self::where('tenant_id', $tenantId)
            ->where('status', HearingStatus::Postponed)
            ->count();

        return round(($postponed / $total) * 100, 1);
    }

    /**
     * Get the indexable data array for the model.
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'tenant_id' => (int) $this->tenant_id,
            'case_id' => (int) $this->case_id,
            'title' => $this->title,
            'courtroom' => $this->courtroom,
            'judge_name' => $this->judge_name,
            'procedural_notes' => $this->procedural_notes,
            'judgment_summary' => $this->judgment_summary,
        ];
    }
}
