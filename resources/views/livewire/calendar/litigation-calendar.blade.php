{{-- ════════════════════════════════════════════════
     LITIGATION COMMAND CENTER — MASTER VIEW
     Contains Filters, Top Bar, Calendar, Side Panel
════════════════════════════════════════════════ --}}
<div class="flex h-[calc(100vh-4rem)] overflow-hidden bg-slate-50/50">

    {{-- ════════════════════════════════════════
         LEFT FILTER SIDEBAR
    ════════════════════════════════════════ --}}
    <aside class="hidden lg:flex flex-col w-64 flex-shrink-0 bg-white border-e border-slate-200 overflow-y-auto">
        <div class="p-4 border-b border-slate-100">
            <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('calendar.filters.title') }}</h2>
        </div>

        {{-- View Mode Toggle --}}
        <div class="p-4 border-b border-slate-100">
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('calendar.filters.view_mode') }}</div>
            <div class="flex gap-1 p-1 bg-slate-100 rounded-lg">
                @foreach(['month' => 'calendar_month', 'week' => 'view_week', 'day' => 'today'] as $mode => $icon)
                <button wire:click="setViewMode('{{ $mode }}')"
                    class="flex-1 flex flex-col items-center gap-0.5 py-1.5 rounded-md text-[10px] font-bold transition-all {{ $viewMode === $mode ? 'bg-white text-[#1A2B4B] shadow-sm' : 'text-slate-400 hover:text-slate-600' }}">
                    <span class="material-symbols-outlined text-[14px]">{{ $icon }}</span>
                    {{ __('calendar.view.' . $mode) }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Event Type Filter --}}
        <div class="p-4 border-b border-slate-100">
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('calendar.filters.event_type') }}</div>
            <select wire:model.live="filterType" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-primary bg-white">
                <option value="">{{ __('calendar.filters.all_types') }}</option>
                @foreach($eventTypes as $type)
                <option value="{{ $type->value }}">{{ $type->label() }}</option>
                @endforeach
            </select>
        </div>

        {{-- Lawyer Filter --}}
        <div class="p-4 border-b border-slate-100">
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('calendar.filters.lawyer') }}</div>
            <select wire:model.live="filterLawyer" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-primary bg-white">
                <option value="">{{ __('calendar.filters.all_lawyers') }}</option>
                @foreach($lawyers as $lawyer)
                <option value="{{ $lawyer->id }}">{{ $lawyer->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Priority Filter --}}
        <div class="p-4 border-b border-slate-100">
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('calendar.filters.priority') }}</div>
            <div class="space-y-1">
                @foreach($priorities as $priority)
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="radio" wire:model.live="filterPriority" value="{{ $priority->value }}"
                        class="accent-primary">
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full border text-[11px] font-semibold {{ $priority->badgeClass() }}">
                        <span class="material-symbols-outlined text-[11px]">{{ $priority->icon() }}</span>
                        {{ $priority->label() }}
                    </span>
                </label>
                @endforeach
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="radio" wire:model.live="filterPriority" value=""
                        class="accent-primary">
                    <span class="text-[11px] text-slate-500 font-medium">{{ __('calendar.filters.all_priorities') }}</span>
                </label>
            </div>
        </div>

        {{-- Quick Stats in Sidebar --}}
        <div class="p-4 space-y-2">
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('calendar.filters.quick_stats') }}</div>

            <div class="flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ __('calendar.kpi.hearings_today') }}</span>
                <span class="font-black text-[#1A2B4B]">{{ $initialSummary['hearings_today'] ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ __('calendar.kpi.overdue') }}</span>
                <span class="font-black text-red-600">{{ $initialSummary['overdue_actions'] ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ __('calendar.kpi.postponed') }}</span>
                <span class="font-black text-amber-600">{{ $initialSummary['postponed_hearings'] ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ __('calendar.kpi.pending_signatures') }}</span>
                <span class="font-black text-violet-600">{{ $initialSummary['pending_signatures'] ?? 0 }}</span>
            </div>
        </div>
    </aside>

    {{-- ════════════════════════════════════════
         MAIN CALENDAR AREA
    ════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Top Bar (from Index) --}}
        <div class="flex items-center justify-between px-6 py-3 bg-white border-b border-slate-200 shadow-sm flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-[#1A2B4B] rounded-lg">
                    <span class="material-symbols-outlined text-white text-sm">gavel</span>
                </div>
                <div>
                    <h1 class="text-sm font-black text-[#1A2B4B]">{{ __('calendar.page_title') }}</h1>
                    <p class="text-[10px] text-slate-400">{{ now()->translatedFormat('l, j F Y') }}</p>
                </div>
            </div>

            {{-- Dashboard KPI Strip --}}
            <div class="hidden xl:flex items-center gap-6">
                <div class="text-center">
                    <div class="text-lg font-black text-[#1A2B4B]">{{ $initialSummary['hearings_today'] ?? 0 }}</div>
                    <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('calendar.kpi.hearings_today') }}</div>
                </div>
                <div class="w-px h-8 bg-slate-100"></div>
                <div class="text-center">
                    <div class="text-lg font-black text-red-600 {{ ($initialSummary['overdue_actions'] ?? 0) > 0 ? 'animate-pulse' : '' }}">{{ $initialSummary['overdue_actions'] ?? 0 }}</div>
                    <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('calendar.kpi.overdue') }}</div>
                </div>
                <div class="w-px h-8 bg-slate-100"></div>
                <div class="text-center">
                    <div class="text-lg font-black text-amber-600">{{ $initialSummary['urgent_deadlines'] ?? 0 }}</div>
                    <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('calendar.kpi.urgent_deadlines') }}</div>
                </div>
                <div class="w-px h-8 bg-slate-100"></div>
                <div class="text-center">
                    <div class="text-lg font-black text-violet-600">{{ $initialSummary['pending_signatures'] ?? 0 }}</div>
                    <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('calendar.kpi.pending_signatures') }}</div>
                </div>
                <div class="w-px h-8 bg-slate-100"></div>
                <div class="text-center">
                    <div class="text-lg font-black text-rose-600">{{ $initialSummary['unpaid_billings'] ?? 0 }}</div>
                    <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('calendar.kpi.unpaid_billing') }}</div>
                </div>
            </div>
        </div>

        {{-- FullCalendar Container --}}
        <div class="flex-1 p-4 overflow-hidden" id="calendar-wrapper" wire:ignore>
            <div id="litigation-calendar" class="h-full bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden"></div>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         RIGHT SIDE PANEL
    ════════════════════════════════════════ --}}
    @if($showSidePanel && $selectedEvent)
    <div class="flex-shrink-0 w-96 border-s border-slate-200 bg-white shadow-2xl flex flex-col overflow-hidden"
         x-data x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">

        {{-- Panel Header --}}
        <div class="flex items-center justify-between p-4 border-b border-slate-200 bg-slate-50 flex-shrink-0">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: {{ $selectedEvent['backgroundColor'] ?? '#EFF6FF' }}">
                    <span class="material-symbols-outlined text-sm" style="color: {{ $selectedEvent['borderColor'] ?? '#1A2B4B' }}">{{ $selectedEvent['extendedProps']['icon'] ?? 'event' }}</span>
                </div>
                <div>
                    <div class="text-xs font-black text-[#1A2B4B] truncate max-w-[220px]">{{ $selectedEvent['title'] ?? '' }}</div>
                    <div class="text-[10px] text-slate-400">{{ $selectedEvent['extendedProps']['type'] ?? '' }}</div>
                </div>
            </div>
            <button wire:click="closeSidePanel" class="p-1.5 hover:bg-slate-200 rounded-lg transition-colors">
                <span class="material-symbols-outlined text-slate-500 text-sm">close</span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            {{-- Status & Priority --}}
            <div class="flex items-center gap-2 flex-wrap">
                @if($selectedEvent['extendedProps']['completed'] ?? false)
                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-100 text-[11px] font-bold rounded-full">✓ {{ __('calendar.panel.completed') }}</span>
                @elseif($selectedEvent['extendedProps']['overdue'] ?? false)
                    <span class="px-2 py-0.5 bg-red-50 text-red-700 border border-red-100 text-[11px] font-bold rounded-full animate-pulse">⚠ {{ __('calendar.panel.overdue') }}</span>
                @endif
                <span class="px-2 py-0.5 border text-[11px] font-semibold rounded-full {{ $selectedEvent['priority_class'] ?? '' }}">
                    {{ $selectedEvent['priority_label'] ?? '' }}
                </span>
            </div>

            {{-- Date / Time --}}
            <div class="text-xs text-slate-500">
                <span class="material-symbols-outlined text-[14px] align-middle me-1">schedule</span>
                {{ \Carbon\Carbon::parse($selectedEvent['start'])->translatedFormat('l j F Y H:i') }}
                @if(!empty($selectedEvent['end']))
                    → {{ \Carbon\Carbon::parse($selectedEvent['end'])->format('H:i') }}
                @endif
            </div>

            {{-- Description --}}
            @if(!empty($selectedEvent['description']))
            <div class="p-3 bg-slate-50 rounded-lg text-xs text-slate-600">{{ $selectedEvent['description'] }}</div>
            @endif

            {{-- Case Card --}}
            @if($selectedCase)
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="px-3 py-2 bg-[#1A2B4B] flex items-center gap-2">
                    <span class="material-symbols-outlined text-white text-[14px]">folder_special</span>
                    <span class="text-[11px] font-black text-white uppercase tracking-wide">{{ __('calendar.panel.case_info') }}</span>
                </div>
                <div class="p-3 space-y-1.5 text-xs">
                    <div class="font-bold text-slate-900">{{ $selectedCase['title'] }}</div>
                    <div class="text-slate-500 font-mono text-[10px]">{{ $selectedCase['reference_number'] }}</div>
                    @if($selectedCase['client_name'])
                    <div class="flex items-center gap-1 text-slate-600">
                        <span class="material-symbols-outlined text-[12px]">person</span> {{ $selectedCase['client_name'] }}
                    </div>
                    @endif
                    @if($selectedCase['court_name'])
                    <div class="flex items-center gap-1 text-slate-600">
                        <span class="material-symbols-outlined text-[12px]">account_balance</span> {{ $selectedCase['court_name'] }}{{ $selectedCase['court_city'] ? ', '.$selectedCase['court_city'] : '' }}
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Hearing Details --}}
            @if($selectedHearing)
            <div class="border border-blue-100 rounded-xl overflow-hidden">
                <div class="px-3 py-2 bg-blue-50 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-700 text-[14px]">gavel</span>
                    <span class="text-[11px] font-black text-blue-700 uppercase tracking-wide">{{ __('calendar.panel.hearing_details') }}</span>
                </div>
                <div class="p-3 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">{{ __('hearings.form.type') }}</span>
                        <span class="font-semibold text-slate-800">{{ $selectedHearing['type_label'] }}</span>
                    </div>
                    @if($selectedHearing['courtroom'])
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">{{ __('hearings.form.courtroom') }}</span>
                        <span class="font-semibold">{{ $selectedHearing['courtroom'] }}</span>
                    </div>
                    @endif
                    @if($selectedHearing['judge_name'])
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">{{ __('hearings.form.judge') }}</span>
                        <span class="font-semibold">{{ $selectedHearing['judge_name'] }}</span>
                    </div>
                    @endif
                    @if($selectedHearing['procedural_notes'])
                    <div class="mt-2 p-2 bg-amber-50 border border-amber-100 rounded-lg text-amber-700 text-[11px]">{{ $selectedHearing['procedural_notes'] }}</div>
                    @endif
                </div>

                @if(!in_array($selectedHearing['status'] ?? '', ['completed', 'canceled']))
                <div class="p-3 border-t border-blue-100">
                    <button wire:click="openOutcomeModal" class="w-full py-2 bg-[#1A2B4B] hover:bg-[#243b67] text-white text-xs font-bold rounded-lg flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[14px]">task_alt</span>
                        {{ __('calendar.panel.record_outcome') }}
                    </button>
                </div>
                @endif
            </div>
            @endif

            {{-- Financials --}}
            @if($selectedFinancials)
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="px-3 py-2 bg-slate-50 flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-500 text-[14px]">account_balance_wallet</span>
                    <span class="text-[11px] font-black text-slate-500 uppercase tracking-wide">{{ __('calendar.panel.financials') }}</span>
                </div>
                <div class="p-3 grid grid-cols-3 gap-2 text-center text-xs">
                    <div>
                        <div class="font-black text-emerald-600">{{ $selectedFinancials['total_revenue'] }} <span class="text-[9px]">DH</span></div>
                        <div class="text-[10px] text-slate-400">{{ __('calendar.panel.revenue') }}</div>
                    </div>
                    <div>
                        <div class="font-black text-red-600">{{ $selectedFinancials['outstanding'] }} <span class="text-[9px]">DH</span></div>
                        <div class="text-[10px] text-slate-400">{{ __('calendar.panel.outstanding') }}</div>
                    </div>
                    <div>
                        <div class="font-black text-slate-600">{{ $selectedFinancials['expenses'] }} <span class="text-[9px]">DH</span></div>
                        <div class="text-[10px] text-slate-400">{{ __('calendar.panel.expenses') }}</div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Panel Action Footer --}}
        <div class="p-4 border-t border-slate-200 bg-slate-50 flex-shrink-0 space-y-2">
            @if($selectedCase)
            <a href="{{ route('cases.show', ['locale' => app()->getLocale(), 'case' => $selectedCase['id']]) }}"
               class="w-full flex items-center justify-center gap-2 py-2 bg-[#1A2B4B] text-white text-xs font-bold rounded-lg">
                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                {{ __('calendar.panel.open_case') }}
            </a>
            @endif

            <div class="flex gap-2">
                @if(!($selectedEvent['extendedProps']['completed'] ?? false))
                <button wire:click="markCompleted" class="flex-1 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-[12px]">task_alt</span>
                    {{ __('calendar.panel.mark_done') }}
                </button>
                @endif
                <button wire:click="openNoteModal" class="flex-1 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-bold rounded-lg flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-[12px]">edit_note</span>
                    {{ __('calendar.panel.add_note') }}
                </button>
                @if($selectedHearing && !in_array($selectedHearing['status'] ?? '', ['completed', 'canceled']))
                <button wire:click="openPostponeModal" class="flex-1 py-2 bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold rounded-lg flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-[12px]">update</span>
                    {{ __('calendar.panel.postpone') }}
                </button>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Modals (Postpone, Note, Outcome) --}}
    @if($showPostponeModal)
    <div class="fixed inset-0 bg-black/50 z-[60] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
            <h3 class="font-black text-[#1A2B4B] mb-4">{{ __('calendar.postpone.title') }}</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('calendar.postpone.new_date') }}</label>
                    <input type="datetime-local" wire:model="postponeDate" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('calendar.postpone.reason') }}</label>
                    <textarea wire:model="postponeReason" rows="3" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary resize-none"></textarea>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button wire:click="$set('showPostponeModal', false)" class="flex-1 py-2 bg-slate-100 text-slate-700 text-sm font-bold rounded-lg">{{ __('common.cancel') }}</button>
                <button wire:click="submitPostpone" class="flex-1 py-2 bg-amber-500 text-white text-sm font-bold rounded-lg">{{ __('calendar.postpone.confirm') }}</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Note & Outcome modals follow the same logic as above... --}}
    @if($showNoteModal)
    <div class="fixed inset-0 bg-black/50 z-[60] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
            <h3 class="font-black text-[#1A2B4B] mb-4">{{ __('calendar.note.title') }}</h3>
            <textarea wire:model="newNote" rows="4" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm resize-none" placeholder="{{ __('calendar.note.placeholder') }}"></textarea>
            <div class="flex gap-3 mt-4">
                <button wire:click="$set('showNoteModal', false)" class="flex-1 py-2 bg-slate-100 text-slate-700 text-sm font-bold rounded-lg">{{ __('common.cancel') }}</button>
                <button wire:click="submitNote" class="flex-1 py-2 bg-[#1A2B4B] text-white text-sm font-bold rounded-lg">{{ __('calendar.note.save') }}</button>
            </div>
        </div>
    </div>
    @endif

    @if($showOutcomeModal)
    <div class="fixed inset-0 bg-black/50 z-[60] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
            <h3 class="font-black text-[#1A2B4B] mb-4">{{ __('calendar.outcome.title') }}</h3>
            <div class="grid grid-cols-2 gap-2 mb-4">
                @foreach($outcomes as $outcome)
                <button wire:click="$set('selectedOutcome', '{{ $outcome->value }}')"
                    class="py-2 px-3 rounded-lg border text-xs font-bold transition-all {{ $selectedOutcome === $outcome->value ? 'bg-[#1A2B4B] text-white border-[#1A2B4B]' : 'bg-white text-slate-700 border-slate-200' }}">
                    {{ $outcome->label() }}
                </button>
                @endforeach
            </div>
            <textarea wire:model="outcomeResult" rows="2" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm resize-none mb-4" placeholder="{{ __('calendar.outcome.result_placeholder') }}"></textarea>
            <div class="flex gap-3">
                <button wire:click="$set('showOutcomeModal', false)" class="flex-1 py-2 bg-slate-100 text-slate-700 text-sm font-bold rounded-lg">{{ __('common.cancel') }}</button>
                <button wire:click="submitOutcome" class="flex-1 py-2 bg-emerald-600 text-white text-sm font-bold rounded-lg">{{ __('calendar.outcome.save') }}</button>
            </div>
        </div>
    </div>
    @endif

</div>
