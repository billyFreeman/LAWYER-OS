<?php

namespace App\Services\Calendar;

use App\Enums\CalendarEventPriority;
use App\Enums\CalendarEventType;
use App\Enums\HearingStatus;
use App\Models\CalendarEvent;
use App\Models\CaseBilling;
use App\Models\Hearing;
use App\Models\SignatureRequest;
use App\Models\Task;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CalendarEventService
{
    // ─────────────────────────────────────────────
    // Sync Methods — called after source model changes
    // ─────────────────────────────────────────────

    /**
     * Sync a Hearing into the calendar_events table.
     * Called after create/update/postpone/complete in Hearings\HearingService.
     */
    public function syncHearing(Hearing $hearing): CalendarEvent
    {
        $priority = $this->resolveHearingPriority($hearing);

        $attrs = [
            'uuid'        => (string) Str::uuid(),
            'tenant_id'   => $hearing->tenant_id,
            'source_type' => CalendarEventType::Hearing->value,
            'source_id'   => $hearing->id,
            'case_id'     => $hearing->case_id,
            'assigned_to' => $hearing->assigned_to,
            'title'       => $hearing->title ?? $hearing->hearing_type?->label() ?? __('calendar.hearing'),
            'description' => $hearing->procedural_notes,
            'start_at'    => $hearing->hearing_date,
            'end_at'      => $hearing->hearing_date->copy()->addHours(2),
            'all_day'     => false,
            'priority'    => $priority->value,
            'color'       => CalendarEventType::Hearing->color(),
            'icon'        => CalendarEventType::Hearing->icon(),
            'status'      => $hearing->status?->value,
            'metadata'    => $this->buildHearingMetadata($hearing),
        ];

        return CalendarEvent::withoutGlobalScopes()->updateOrCreate(
            ['source_type' => CalendarEventType::Hearing->value, 'source_id' => $hearing->id],
            $attrs
        );
    }

    /**
     * Sync a Task into the calendar_events table.
     */
    public function syncTask(Task $task): ?CalendarEvent
    {
        if (!$task->due_date) {
            return null;
        }

        $attrs = [
            'uuid'        => (string) Str::uuid(),
            'tenant_id'   => $task->tenant_id,
            'source_type' => CalendarEventType::Task->value,
            'source_id'   => $task->id,
            'case_id'     => $task->case_id,
            'assigned_to' => $task->assigned_to,
            'title'       => $task->title,
            'description' => $task->description,
            'start_at'    => $task->due_date,
            'end_at'      => null,
            'all_day'     => true,
            'priority'    => $this->resolveTaskPriority($task)->value,
            'color'       => CalendarEventType::Task->color(),
            'icon'        => CalendarEventType::Task->icon(),
            'status'      => $task->status,
            'metadata'    => [
                'task_id'  => $task->id,
                'ai_signals' => $this->defaultAiSignals(),
            ],
        ];

        return CalendarEvent::withoutGlobalScopes()->updateOrCreate(
            ['source_type' => CalendarEventType::Task->value, 'source_id' => $task->id],
            $attrs
        );
    }

    /**
     * Sync a CaseBilling due date into the calendar.
     */
    public function syncBillingDueDate(CaseBilling $billing): ?CalendarEvent
    {
        if (!$billing->due_date) {
            return null;
        }

        $attrs = [
            'uuid'        => (string) Str::uuid(),
            'tenant_id'   => $billing->tenant_id,
            'source_type' => CalendarEventType::Billing->value,
            'source_id'   => $billing->id,
            'case_id'     => $billing->case_id,
            'assigned_to' => null,
            'title'       => __('calendar.billing_due', ['invoice' => $billing->invoice_number]),
            'description' => __('calendar.billing_due_desc', ['amount' => number_format($billing->balance_due, 2)]),
            'start_at'    => Carbon::parse($billing->due_date)->startOfDay(),
            'end_at'      => null,
            'all_day'     => true,
            'priority'    => $billing->isOverdue()
                                ? CalendarEventPriority::Urgent->value
                                : CalendarEventPriority::High->value,
            'color'       => CalendarEventType::Billing->color(),
            'icon'        => CalendarEventType::Billing->icon(),
            'status'      => $billing->status?->value,
            'metadata'    => [
                'billing_id'   => $billing->id,
                'invoice_no'   => $billing->invoice_number,
                'balance_due'  => (float) $billing->balance_due,
                'is_overdue'   => $billing->isOverdue(),
                'ai_signals'   => $this->defaultAiSignals(),
            ],
        ];

        return CalendarEvent::withoutGlobalScopes()->updateOrCreate(
            ['source_type' => CalendarEventType::Billing->value, 'source_id' => $billing->id],
            $attrs
        );
    }

    /**
     * Sync a SignatureRequest expiry deadline.
     */
    public function syncSignatureDeadline(SignatureRequest $sig): ?CalendarEvent
    {
        if (!$sig->expires_at) {
            return null;
        }

        $attrs = [
            'uuid'        => (string) Str::uuid(),
            'tenant_id'   => $sig->tenant_id,
            'source_type' => CalendarEventType::Signature->value,
            'source_id'   => $sig->id,
            'case_id'     => null,
            'assigned_to' => $sig->requested_by,
            'title'       => __('calendar.signature_expires', ['signer' => $sig->signer_name]),
            'description' => __('calendar.signature_expires_desc'),
            'start_at'    => $sig->expires_at,
            'end_at'      => null,
            'all_day'     => false,
            'priority'    => CalendarEventPriority::High->value,
            'color'       => CalendarEventType::Signature->color(),
            'icon'        => CalendarEventType::Signature->icon(),
            'status'      => $sig->status,
            'metadata'    => [
                'signature_request_id' => $sig->id,
                'document_id'          => $sig->document_id,
                'signer_name'          => $sig->signer_name,
                'ai_signals'           => $this->defaultAiSignals(),
            ],
        ];

        return CalendarEvent::withoutGlobalScopes()->updateOrCreate(
            ['source_type' => CalendarEventType::Signature->value, 'source_id' => $sig->id],
            $attrs
        );
    }

    // ─────────────────────────────────────────────
    // Query / Read Methods
    // ─────────────────────────────────────────────

    /**
     * Get all events for a tenant within a period, with optional filters.
     * Used by CalendarController@events for FullCalendar lazy loading.
     */
    public function getEventsForPeriod(?int $tenantId, Carbon $start, Carbon $end, array $filters = []): Collection
    {
        if (!$tenantId) return collect();

        $query = CalendarEvent::withoutGlobalScopes()
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->forPeriod($start, $end)
            ->with(['legalCase:id,title,reference_number', 'assignedTo:id,name']);

        if (!empty($filters['type'])) {
            $query->where('source_type', $filters['type']);
        }

        if (!empty($filters['lawyer'])) {
            $query->where('assigned_to', $filters['lawyer']);
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['case_id'])) {
            $query->where('case_id', $filters['case_id']);
        }

        return $query->orderBy('start_at')->get();
    }

    /**
     * Dashboard summary metrics for a tenant.
     */
    public function getDashboardSummary(?int $tenantId): array
    {
        if (!$tenantId) {
            return [
                'hearings_today'      => 0,
                'overdue_actions'     => 0,
                'urgent_deadlines'    => 0,
                'pending_signatures'  => 0,
                'unpaid_billings'     => 0,
                'postponed_hearings'  => 0,
                'events_this_week'    => 0,
                'heatmap'             => [],
            ];
        }

        $base = CalendarEvent::withoutGlobalScopes()
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at');

        $hearingBase = Hearing::where('tenant_id', $tenantId);

        return [
            'hearings_today'     => (clone $base)
                ->where('source_type', CalendarEventType::Hearing->value)
                ->whereDate('start_at', today())
                ->count(),

            'overdue_actions'    => (clone $base)
                ->whereNull('completed_at')
                ->where('start_at', '<', now())
                ->count(),

            'urgent_deadlines'   => (clone $base)
                ->whereIn('priority', [
                    CalendarEventPriority::Urgent->value,
                    CalendarEventPriority::High->value,
                ])
                ->whereNull('completed_at')
                ->where('start_at', '>=', now())
                ->where('start_at', '<=', now()->addDays(7))
                ->count(),

            'postponed_hearings' => (clone $hearingBase)
                ->where('status', HearingStatus::Postponed)
                ->count(),

            'pending_signatures' => SignatureRequest::where('tenant_id', $tenantId)
                ->where('status', 'pending')
                ->count(),

            'unpaid_billings'    => CaseBilling::where('tenant_id', $tenantId)
                ->whereIn('status', ['draft', 'sent'])
                ->where('balance_due', '>', 0)
                ->count(),

            'events_this_week'   => (clone $base)
                ->whereBetween('start_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),

            // Heatmap: event counts per day for current month
            'heatmap'            => $this->getMonthlyHeatmap($tenantId),
        ];
    }

    /**
     * Get daily event counts for heatmap visualization.
     */
    public function getMonthlyHeatmap(?int $tenantId, ?Carbon $month = null): array
    {
        if (!$tenantId) return [];

        $month = $month ?: now();
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $rows = CalendarEvent::withoutGlobalScopes()
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->whereBetween('start_at', [$start, $end])
            ->selectRaw('DATE(start_at) as day, COUNT(*) as count')
            ->groupBy('day')
            ->pluck('count', 'day')
            ->toArray();

        // Fill all days of month with 0 default
        $result = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $key = $d->toDateString();
            $result[$key] = $rows[$key] ?? 0;
        }

        return $result;
    }

    /**
     * Detect overdue procedural events for a tenant.
     */
    public function detectOverdue(?int $tenantId): Collection
    {
        if (!$tenantId) return collect();

        return CalendarEvent::withoutGlobalScopes()
            ->where('tenant_id', $tenantId)
            ->whereNull('completed_at')
            ->where('start_at', '<', now())
            ->whereNull('deleted_at')
            ->with(['legalCase:id,title', 'assignedTo:id,name'])
            ->orderBy('start_at')
            ->get();
    }

    /**
     * Mark a calendar event as completed.
     */
    public function markCompleted(CalendarEvent $event): CalendarEvent
    {
        $event->update(['completed_at' => now()]);
        return $event;
    }

    // ─────────────────────────────────────────────
    // Internal Helpers
    // ─────────────────────────────────────────────

    protected function resolveHearingPriority(Hearing $hearing): CalendarEventPriority
    {
        // Hearings within 48 hours = urgent
        if ($hearing->hearing_date?->diffInHours(now(), false) >= -48 &&
            $hearing->hearing_date?->isFuture()) {
            return CalendarEventPriority::Urgent;
        }

        // Hearings within 7 days = high
        if ($hearing->hearing_date?->isFuture() &&
            $hearing->hearing_date?->diffInDays(now()) <= 7) {
            return CalendarEventPriority::High;
        }

        return CalendarEventPriority::Normal;
    }

    protected function resolveTaskPriority(Task $task): CalendarEventPriority
    {
        return match($task->priority ?? 'normal') {
            'urgent'  => CalendarEventPriority::Urgent,
            'high'    => CalendarEventPriority::High,
            'low'     => CalendarEventPriority::Low,
            default   => CalendarEventPriority::Normal,
        };
    }

    protected function buildHearingMetadata(Hearing $hearing): array
    {
        return [
            'hearing_id'          => $hearing->id,
            'hearing_type'        => $hearing->hearing_type?->value,
            'court_id'            => $hearing->court_id,
            'courtroom'           => $hearing->courtroom,
            'judge_name'          => $hearing->judge_name,
            'clerk_name'          => $hearing->clerk_name,
            'outcome_type'        => $hearing->outcome_type?->value,
            'postponement_reason' => $hearing->postponement_reason,
            'next_hearing_date'   => $hearing->next_hearing_date?->toDateString(),
            'ai_signals'          => $this->defaultAiSignals(),
        ];
    }

    protected function defaultAiSignals(): array
    {
        return [
            'conflict_risk'      => null,  // Future: detect overlapping hearings
            'delay_pattern'      => null,  // Future: analyze postponement frequency
            'outcome_prediction' => null,  // Future: ML prediction
            'missing_action'     => null,  // Future: detect missing follow-ups
        ];
    }
}
