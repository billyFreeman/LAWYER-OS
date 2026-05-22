<?php

namespace App\Models;

use App\Enums\CalendarEventPriority;
use App\Enums\CalendarEventType;
use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class CalendarEvent extends Model
{
    use HasFactory, BelongsToTenant, HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid',
        'tenant_id',
        'source_type',
        'source_id',
        'case_id',
        'assigned_to',
        'title',
        'description',
        'start_at',
        'end_at',
        'all_day',
        'priority',
        'color',
        'icon',
        'status',
        'metadata',
        'reminder_sent_at',
        'completed_at',
    ];

    protected $casts = [
        'source_type'      => CalendarEventType::class,
        'priority'         => CalendarEventPriority::class,
        'start_at'         => 'datetime',
        'end_at'           => 'datetime',
        'all_day'          => 'boolean',
        'metadata'         => 'array',
        'reminder_sent_at' => 'datetime',
        'completed_at'     => 'datetime',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Dynamically resolve the source model (Hearing, Task, CaseBilling, etc.)
     */
    public function sourceModel(): ?Model
    {
        if (!$this->source_id || !$this->source_type) {
            return null;
        }

        $map = [
            CalendarEventType::Hearing->value   => Hearing::class,
            CalendarEventType::Task->value       => Task::class,
            CalendarEventType::Billing->value    => CaseBilling::class,
            CalendarEventType::Signature->value  => SignatureRequest::class,
            CalendarEventType::CaseEvent->value  => CaseEvent::class,
        ];

        $modelClass = $map[$this->source_type->value] ?? null;

        if (!$modelClass) {
            return null;
        }

        return $modelClass::find($this->source_id);
    }

    // ─────────────────────────────────────────────
    // Query Scopes
    // ─────────────────────────────────────────────

    /**
     * Events within a date range (lazy loading for FullCalendar).
     */
    public function scopeForPeriod(Builder $query, Carbon $start, Carbon $end): Builder
    {
        return $query->where(function ($q) use ($start, $end) {
            $q->whereBetween('start_at', [$start, $end])
              ->orWhereBetween('end_at', [$start, $end])
              ->orWhere(function ($inner) use ($start, $end) {
                  $inner->where('start_at', '<=', $start)
                        ->where('end_at', '>=', $end);
              });
        });
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('source_type', $type);
    }

    public function scopeByPriority(Builder $query, string $priority): Builder
    {
        return $query->where('priority', $priority);
    }

    public function scopeByLawyer(Builder $query, int $userId): Builder
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeByCourt(Builder $query, int $courtId): Builder
    {
        return $query->whereHasMorph('sourceModel', [Hearing::class], function ($q) use ($courtId) {
            $q->where('court_id', $courtId);
        });
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereNull('completed_at')
                     ->where('start_at', '<', now());
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->whereIn('priority', [
            CalendarEventPriority::High->value,
            CalendarEventPriority::Urgent->value,
        ]);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('start_at', today());
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->whereNotNull('completed_at');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereNull('completed_at');
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    public function isCompleted(): bool
    {
        return !is_null($this->completed_at);
    }

    public function isOverdue(): bool
    {
        return is_null($this->completed_at) && $this->start_at->isPast();
    }

    public function isUrgent(): bool
    {
        return in_array($this->priority?->value, [
            CalendarEventPriority::Urgent->value,
            CalendarEventPriority::High->value,
        ]);
    }

    public function getEffectiveColor(): string
    {
        return $this->color ?? $this->source_type?->color() ?? '#1A2B4B';
    }

    public function getEffectiveIcon(): string
    {
        return $this->icon ?? $this->source_type?->icon() ?? 'event';
    }

    /**
     * Return a structured FullCalendar event object.
     */
    public function toFullCalendarArray(): array
    {
        return [
            'id'              => $this->uuid,
            'title'           => $this->title,
            'start'           => $this->start_at->toIso8601String(),
            'end'             => $this->end_at?->toIso8601String(),
            'allDay'          => $this->all_day,
            'backgroundColor' => $this->source_type?->backgroundColor() ?? '#EFF6FF',
            'borderColor'     => $this->getEffectiveColor(),
            'textColor'       => $this->getEffectiveColor(),
            'extendedProps'   => [
                'uuid'        => $this->uuid,
                'type'        => $this->source_type?->value,
                'priority'    => $this->priority?->value,
                'icon'        => $this->getEffectiveIcon(),
                'case_id'     => $this->case_id,
                'assigned_to' => $this->assigned_to,
                'status'      => $this->status,
                'completed'   => $this->isCompleted(),
                'overdue'     => $this->isOverdue(),
            ],
        ];
    }

    /**
     * AI-ready metadata structure.
     * Populated by CalendarEventService when syncing.
     */
    public function getAiSignals(): array
    {
        return $this->metadata['ai_signals'] ?? [
            'conflict_risk'      => null,
            'delay_pattern'      => null,
            'outcome_prediction' => null,
            'missing_action'     => null,
        ];
    }
}
