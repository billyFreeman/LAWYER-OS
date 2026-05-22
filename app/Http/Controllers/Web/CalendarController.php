<?php

namespace App\Http\Controllers\Web;

use App\Enums\HearingOutcomeType;
use App\Enums\HearingStatus;
use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\Court;
use App\Models\Hearing;
use App\Models\User;
use App\Services\Calendar\CalendarEventService;
use App\Services\Calendar\CourtDayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CalendarController extends Controller
{
    public function __construct(
        protected CalendarEventService $calendarService,
        protected CourtDayService $courtDayService,
        protected \App\Services\Hearings\HearingService $hearingService,
    ) {}

    /**
     * Litigation Command Center — main calendar page.
     */
    public function index(): \Illuminate\View\View
    {
        $tenantId = auth()->user()->tenant_id;

        $summary   = $this->calendarService->getDashboardSummary($tenantId);
        $courtDay  = $this->courtDayService->getTodaySchedule($tenantId);
        $urgent    = $this->courtDayService->getUrgentHearings($tenantId);

        $lawyers = User::where('tenant_id', $tenantId)
            ->whereIn('role', ['admin', 'lawyer', 'paralegal'])
            ->orderBy('name')
            ->get(['id', 'name']);

        $courts = Court::where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get(['id', 'name', 'city']);

        return view('calendar.index', compact(
            'summary',
            'courtDay',
            'urgent',
            'lawyers',
            'courts',
        ));
    }

    /**
     * JSON events endpoint for FullCalendar lazy loading.
     * GET /calendar/events?start=...&end=...&type=...&lawyer=...&priority=...
     */
    public function events(Request $request): JsonResponse
    {
        $this->authorize('viewAny', CalendarEvent::class);

        $tenantId = auth()->user()->tenant_id;
        $start    = Carbon::parse($request->input('start', now()->startOfMonth()));
        $end      = Carbon::parse($request->input('end', now()->endOfMonth()));

        $filters = array_filter([
            'type'     => $request->input('type'),
            'lawyer'   => $request->input('lawyer'),
            'priority' => $request->input('priority'),
            'case_id'  => $request->input('case_id'),
        ]);

        $events = $this->calendarService->getEventsForPeriod($tenantId, $start, $end, $filters);

        return response()->json(
            $events->map(fn ($e) => $e->toFullCalendarArray())->values()
        );
    }

    /**
     * Drag-and-drop date update for calendar events.
     * PATCH /calendar/{event}/move
     */
    public function updateEvent(Request $request, CalendarEvent $event): JsonResponse
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'start' => 'required|date',
            'end'   => 'nullable|date|after_or_equal:start',
        ]);

        $oldStart = $event->start_at->toDateTimeString();

        $event->update([
            'start_at' => Carbon::parse($validated['start']),
            'end_at'   => isset($validated['end']) ? Carbon::parse($validated['end']) : null,
        ]);

        // If this is a hearing — use HearingService to ensure side effects are triggered
        if ($event->source_type?->value === 'hearing' && $event->source_id) {
            $hearing = Hearing::withoutGlobalScopes()->find($event->source_id);
            if ($hearing) {
                $this->hearingService->update($hearing, [
                    'hearing_date' => Carbon::parse($validated['start']),
                ]);
            }
        }

        return response()->json(['status' => 'ok', 'event' => $event->toFullCalendarArray()]);
    }

    /**
     * Mark a calendar event as completed.
     * POST /calendar/{event}/complete
     */
    public function completeEvent(CalendarEvent $event): JsonResponse
    {
        $this->authorize('complete', $event);

        $this->calendarService->markCompleted($event);

        return response()->json(['status' => 'completed']);
    }

    /**
     * Get full event detail for the side panel (returns JSON).
     * GET /calendar/{event}/detail
     */
    public function getEventDetail(CalendarEvent $event): JsonResponse
    {
        $this->authorize('view', $event);

        $event->load([
            'legalCase.client',
            'legalCase.court',
            'assignedTo',
        ]);

        $source = $event->sourceModel();
        $hearingDetails = null;
        $caseFinancials = null;

        if ($event->source_type?->value === 'hearing' && $source instanceof Hearing) {
            $source->load(['court', 'attachments']);
            $hearingDetails = [
                'id'                  => $source->id,
                'uuid'                => $source->uuid,
                'type'                => $source->hearing_type?->label(),
                'status'              => $source->status?->value,
                'status_label'        => $source->status?->label(),
                'outcome_type'        => $source->outcome_type?->value,
                'outcome_label'       => $source->outcome_type?->label(),
                'courtroom'           => $source->courtroom,
                'judge_name'          => $source->judge_name,
                'clerk_name'          => $source->clerk_name,
                'procedural_notes'    => $source->procedural_notes,
                'postponement_reason' => $source->postponement_reason,
                'next_hearing_date'   => $source->next_hearing_date?->toDateString(),
                'attachments_count'   => $source->attachments->count(),
                'available_outcomes'  => collect(HearingOutcomeType::cases())->map(fn ($c) => [
                    'value' => $c->value,
                    'label' => $c->label(),
                ]),
            ];
        }

        if ($event->legalCase) {
            $case = $event->legalCase;
            $caseFinancials = [
                'total_revenue'    => $case->totalRevenue(),
                'total_collected'  => $case->totalCollected(),
                'outstanding'      => $case->outstandingBalance(),
                'total_expenses'   => $case->totalExpenses(),
                'recoverable'      => $case->recoverableExpenses(),
            ];
        }

        return response()->json([
            'event'           => $event->toFullCalendarArray(),
            'case'            => $event->legalCase ? [
                'id'               => $event->legalCase->id,
                'title'            => $event->legalCase->title,
                'reference_number' => $event->legalCase->reference_number,
                'status'           => $event->legalCase->status,
                'client_name'      => $event->legalCase->client?->name,
                'court_name'       => $event->legalCase->court?->name,
                'court_city'       => $event->legalCase->court?->city,
                'url'              => route('cases.show', [
                    'locale' => app()->getLocale(),
                    'case'   => $event->legalCase->id,
                ]),
            ] : null,
            'lawyer'          => $event->assignedTo ? [
                'id'   => $event->assignedTo->id,
                'name' => $event->assignedTo->name,
            ] : null,
            'hearing'         => $hearingDetails,
            'financials'      => $caseFinancials,
            'ai_signals'      => $event->getAiSignals(),
            'metadata'        => $event->metadata,
        ]);
    }

    /**
     * Update hearing outcome (one-click outcome buttons).
     * POST /calendar/hearings/{hearing}/outcome
     */
    public function updateHearingOutcome(Request $request, Hearing $hearing): JsonResponse
    {
        $this->authorize('update', $hearing);

        $validated = $request->validate([
            'outcome_type' => 'required|string|in:' . implode(',', HearingOutcomeType::values()),
            'result'       => 'nullable|string|max:500',
        ]);

        $this->hearingService->markAsCompleted($hearing, $validated);

        return response()->json(['status' => 'ok']);
    }

    /**
     * Dashboard summary (AJAX for live metric cards).
     */
    public function summary(): JsonResponse
    {
        $tenantId = auth()->user()->tenant_id;
        return response()->json(
            $this->calendarService->getDashboardSummary($tenantId)
        );
    }
}
