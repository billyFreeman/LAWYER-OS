<?php

namespace App\Livewire\Calendar;

use App\Enums\CalendarEventPriority;
use App\Enums\CalendarEventType;
use App\Enums\HearingOutcomeType;
use App\Enums\HearingStatus;
use App\Models\CalendarEvent;
use App\Models\CaseEvent;
use App\Models\Court;
use App\Models\Hearing;
use App\Models\User;
use App\Services\Calendar\CalendarEventService;
use App\Services\Calendar\CourtDayService;
use Livewire\Component;

class LitigationCalendar extends Component
{
    // ─── Initial Data ──────────────────────────────
    public array $initialSummary = [];
    public $lawyersList; 
    public $courtsList;

    // ─── Filters ───────────────────────────────────
    public string $viewMode    = 'month';
    public string $filterType  = '';
    public string $filterLawyer   = '';
    public string $filterCourt    = '';
    public string $filterPriority = '';

    // ─── Side Panel ────────────────────────────────
    public ?string $selectedEventUuid = null;
    public ?array  $selectedEvent     = null;
    public ?array  $selectedCase      = null;
    public ?array  $selectedHearing   = null;
    public ?array  $selectedFinancials = null;
    public bool    $showSidePanel     = false;

    // ─── Modals ────────────────────────────────────
    public bool   $showPostponeModal  = false;
    public string $postponeDate       = '';
    public string $postponeReason     = '';

    public bool   $showNoteModal      = false;
    public string $newNote            = '';

    public bool   $showOutcomeModal   = false;
    public string $selectedOutcome    = '';
    public string $outcomeResult      = '';

    // ─── Listeners ─────────────────────────────────
    protected $listeners = [
        'calendarEventClicked' => 'loadEvent',
        'calendarEventMoved'   => 'handleEventMoved',
        'calendarRefreshed'    => '$refresh',
    ];

    public function mount(array $initialSummary = [], $lawyers = null, $courts = null): void
    {
        $this->initialSummary = $initialSummary;
        $this->lawyersList    = $lawyers;
        $this->courtsList     = $courts;
        $this->filterType     = '';
    }

    // ─────────────────────────────────────────────
    // Side Panel
    // ─────────────────────────────────────────────

    /**
     * Load event detail into the side panel when a calendar event is clicked.
     */
    public function loadEvent(string $uuid): void
    {
        $event = CalendarEvent::withoutGlobalScopes()
            ->where('uuid', $uuid)
            ->where('tenant_id', auth()->user()->tenant_id)
            ->with(['legalCase.client', 'legalCase.court', 'assignedTo'])
            ->first();

        if (!$event) return;

        $this->selectedEventUuid = $uuid;
        $this->selectedEvent     = $event->toFullCalendarArray();
        $this->selectedEvent['description']  = $event->description;
        $this->selectedEvent['status']       = $event->status;
        $this->selectedEvent['completed']    = $event->isCompleted();
        $this->selectedEvent['overdue']      = $event->isOverdue();
        $this->selectedEvent['priority_label'] = $event->priority?->label();
        $this->selectedEvent['priority_class'] = $event->priority?->badgeClass();

        $this->selectedCase = null;
        $this->selectedHearing = null;
        $this->selectedFinancials = null;

        if ($event->legalCase) {
            $case = $event->legalCase;
            $this->selectedCase = [
                'id'               => $case->id,
                'title'            => $case->title,
                'reference_number' => $case->reference_number,
                'status'           => $case->status,
                'client_name'      => $case->client?->name,
                'court_name'       => $case->court?->name,
                'court_city'       => $case->court?->city,
            ];
            $this->selectedFinancials = [
                'outstanding'  => number_format($case->outstandingBalance(), 2),
                'total_revenue'=> number_format($case->totalRevenue(), 2),
                'expenses'     => number_format($case->totalExpenses(), 2),
            ];
        }

        if ($event->source_type?->value === 'hearing' && $event->source_id) {
            $hearing = Hearing::withoutGlobalScopes()
                ->with(['court', 'attachments'])
                ->find($event->source_id);

            if ($hearing) {
                $this->selectedHearing = [
                    'id'                  => $hearing->id,
                    'uuid'                => $hearing->uuid,
                    'type_label'          => $hearing->hearing_type?->label(),
                    'status'              => $hearing->status?->value,
                    'status_label'        => $hearing->status?->label(),
                    'outcome_type'        => $hearing->outcome_type?->value,
                    'outcome_label'       => $hearing->outcome_type?->label(),
                    'courtroom'           => $hearing->courtroom,
                    'judge_name'          => $hearing->judge_name,
                    'clerk_name'          => $hearing->clerk_name,
                    'procedural_notes'    => $hearing->procedural_notes,
                    'postponement_reason' => $hearing->postponement_reason,
                    'next_hearing_date'   => $hearing->next_hearing_date?->format('Y-m-d'),
                    'attachments_count'   => $hearing->attachments->count(),
                ];
            }
        }

        $this->showSidePanel = true;
    }

    public function closeSidePanel(): void
    {
        $this->showSidePanel    = false;
        $this->selectedEventUuid = null;
        $this->selectedEvent    = null;
        $this->selectedCase     = null;
        $this->selectedHearing  = null;
        $this->showPostponeModal = false;
        $this->showOutcomeModal  = false;
        $this->showNoteModal     = false;
    }

    public function markCompleted(): void
    {
        $event = $this->resolveSelectedEvent();
        if (!$event) return;

        $this->calendarService()->markCompleted($event);

        $this->selectedEvent['completed'] = true;
        $this->dispatch('calendar-refresh');
        session()->flash('success', __('calendar.flash.marked_complete'));
    }

    public function openPostponeModal(): void
    {
        $this->postponeDate   = now()->addDays(7)->format('Y-m-d\TH:i');
        $this->postponeReason = '';
        $this->showPostponeModal = true;
    }

    public function submitPostpone(): void
    {
        $this->validate([
            'postponeDate'   => 'required|date|after:today',
            'postponeReason' => 'nullable|string|max:500',
        ]);

        if (!$this->selectedHearing) return;

        $hearing = Hearing::withoutGlobalScopes()->find($this->selectedHearing['id']);
        if (!$hearing) return;

        app(\App\Services\Hearings\HearingService::class)->postpone(
            $hearing,
            $this->postponeDate,
            $this->postponeReason ?: null
        );

        $this->showPostponeModal = false;
        $this->closeSidePanel();
        $this->dispatch('calendar-refresh');
        session()->flash('success', __('calendar.flash.hearing_postponed'));
    }

    public function openNoteModal(): void
    {
        $this->newNote = '';
        $this->showNoteModal = true;
    }

    public function submitNote(): void
    {
        $this->validate(['newNote' => 'required|string|min:3|max:1000']);

        $event = $this->resolveSelectedEvent();
        if (!$event) return;

        $metadata = $event->metadata ?? [];
        $metadata['notes'][] = [
            'text'       => $this->newNote,
            'created_at' => now()->toDateTimeString(),
            'user'       => auth()->user()->name,
        ];
        $event->update(['metadata' => $metadata]);

        if ($event->case_id) {
            CaseEvent::create([
                'tenant_id'   => $event->tenant_id,
                'case_id'     => $event->case_id,
                'type'        => 'note',
                'title'       => __('calendar.note_added'),
                'description' => $this->newNote,
                'event_date'  => now(),
                'performed_by'=> auth()->id(),
                'metadata'    => ['calendar_event_id' => $event->id],
            ]);
        }

        $this->showNoteModal = false;
        $this->newNote = '';
        session()->flash('success', __('calendar.flash.note_added'));
    }

    public function openOutcomeModal(): void
    {
        $this->selectedOutcome = $this->selectedHearing['outcome_type'] ?? '';
        $this->outcomeResult   = '';
        $this->showOutcomeModal = true;
    }

    public function submitOutcome(): void
    {
        $this->validate([
            'selectedOutcome' => 'required|string',
            'outcomeResult'   => 'nullable|string|max:500',
        ]);

        if (!$this->selectedHearing) return;

        $hearing = Hearing::withoutGlobalScopes()->find($this->selectedHearing['id']);
        if (!$hearing) return;

        app(\App\Services\Hearings\HearingService::class)->markAsCompleted($hearing, [
            'outcome_type'     => $this->selectedOutcome,
            'result'           => $this->outcomeResult ?: null,
        ]);

        $this->showOutcomeModal = false;
        $this->closeSidePanel();
        $this->dispatch('calendar-refresh');
        session()->flash('success', __('calendar.flash.outcome_saved'));
    }

    public function updatedFilterType(): void    { $this->dispatch('filters-updated', $this->getFilters()); }
    public function updatedFilterLawyer(): void  { $this->dispatch('filters-updated', $this->getFilters()); }
    public function updatedFilterCourt(): void   { $this->dispatch('filters-updated', $this->getFilters()); }
    public function updatedFilterPriority(): void{ $this->dispatch('filters-updated', $this->getFilters()); }

    public function setViewMode(string $mode): void
    {
        $this->viewMode = $mode;
        $this->dispatch('view-mode-changed', $mode);
    }

    public function render(): \Illuminate\View\View
    {
        $tenantId = auth()->user()->tenant_id;

        $lawyers = $this->lawyersList ?: User::where('tenant_id', $tenantId)
            ->whereIn('role', ['admin', 'lawyer', 'paralegal'])
            ->orderBy('name')->get(['id', 'name']);

        $courts = $this->courtsList ?: Court::where('tenant_id', $tenantId)
            ->orderBy('name')->get(['id', 'name', 'city']);

        return view('livewire.calendar.litigation-calendar', [
            'lawyers'      => $lawyers,
            'courts'       => $courts,
            'eventTypes'   => CalendarEventType::cases(),
            'priorities'   => CalendarEventPriority::cases(),
            'outcomes'     => HearingOutcomeType::cases(),
        ]);
    }

    protected function resolveSelectedEvent(): ?CalendarEvent
    {
        if (!$this->selectedEventUuid) return null;

        return CalendarEvent::withoutGlobalScopes()
            ->where('uuid', $this->selectedEventUuid)
            ->where('tenant_id', auth()->user()->tenant_id)
            ->first();
    }

    protected function getFilters(): array
    {
        return array_filter([
            'type'     => $this->filterType,
            'lawyer'   => $this->filterLawyer,
            'priority' => $this->filterPriority,
        ]);
    }

    protected function calendarService()
    {
        return app(CalendarEventService::class);
    }
}
