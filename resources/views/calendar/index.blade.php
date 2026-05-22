@extends('layouts.app')

@section('content')
@livewire('calendar.litigation-calendar', [
    'initialSummary' => $summary,
    'lawyers'        => $lawyers,
    'courts'         => $courts,
])

{{-- ════════════════════════════════════════
     FULLCALENDAR v6 — CDN
════════════════════════════════════════ --}}
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('litigation-calendar');
    const locale     = '{{ app()->getLocale() }}';
    const isRtl      = locale === 'ar';
    const csrfToken  = document.querySelector('meta[name="csrf-token"]').content;

    let activeFilters = {};

    // ─── Build events URL with filters ───────────────
    function buildEventsUrl(info, successCallback, failureCallback) {
        const params = new URLSearchParams({
            start: info.startStr,
            end:   info.endStr,
            ...activeFilters
        });

        fetch(`/{{ app()->getLocale() }}/calendar/events?${params}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(successCallback)
        .catch(failureCallback);
    }

    // ─── FullCalendar Init ────────────────────────────
    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale:           isRtl ? 'ar-ma' : locale,
        direction:        isRtl ? 'rtl' : 'ltr',
        initialView:      'dayGridMonth',
        headerToolbar: {
            start:  'prev,next today',
            center: 'title',
            end:    'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
        },
        height:       '100%',
        editable:     true,
        droppable:    true,
        selectable:   true,
        navLinks:     true,
        nowIndicator: true,
        dayMaxEvents: 4,
        eventTimeFormat: { hour: '2-digit', minute: '2-digit', meridiem: false },

        // ─── Lazy event loading ──────────────────────
        events: buildEventsUrl,

        // ─── Custom event render ─────────────────────
        eventContent: function(arg) {
            const props = arg.event.extendedProps;
            const icon  = props.icon  || 'event';
            const priority = props.priority || 'normal';
            const urgentDot = priority === 'urgent' ? '<span class="inline-block w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse me-1 flex-shrink-0"></span>' : '';
            const completedStyle = props.completed ? 'opacity-50 line-through' : '';

            return {
                html: `
                  <div class="flex items-center gap-1 px-1.5 py-0.5 w-full overflow-hidden rounded text-[11px] font-semibold" style="background:${arg.event.backgroundColor}20; border-left: 2px solid ${arg.event.borderColor};">
                    <span class="material-symbols-outlined text-[12px] flex-shrink-0" style="color:${arg.event.borderColor}">${icon}</span>
                    ${urgentDot}
                    <span class="truncate ${completedStyle}" style="color:${arg.event.textColor}">${arg.event.title}</span>
                  </div>`
            };
        },

        // ─── Click → load side panel via Livewire ────
        eventClick: function(info) {
            const uuid = info.event.extendedProps.uuid;
            if (!uuid) return;

            // Notify Livewire component
            Livewire.dispatch('calendarEventClicked', { uuid });
            window.dispatchEvent(new CustomEvent('open-side-panel'));
        },

        // ─── Drag → update via PATCH ──────────────────
        eventDrop: function(info) {
            const uuid = info.event.extendedProps.uuid;
            if (!uuid) return;

            const url = `/{{ app()->getLocale() }}/calendar/${uuid}/move`;

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    start: info.event.startStr,
                    end:   info.event.endStr || null,
                }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.status !== 'ok') info.revert();
            })
            .catch(() => info.revert());
        },

        // ─── Event resize ──────────────────────────────
        eventResize: function(info) {
            const uuid = info.event.extendedProps.uuid;
            if (!uuid) return;
            const url = `/{{ app()->getLocale() }}/calendar/${uuid}/move`;
            fetch(url, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ start: info.event.startStr, end: info.event.endStr }),
            })
            .then(r => r.json())
            .then(data => { if (data.status !== 'ok') info.revert(); })
            .catch(() => info.revert());
        },
    });

    calendar.render();

    // ─── Filter changes from Livewire ─────────────────
    window.addEventListener('filters-updated', e => {
        activeFilters = e.detail || {};
        calendar.refetchEvents();
    });

    // ─── View mode changes from Livewire ──────────────
    window.addEventListener('view-mode-changed', e => {
        const modeMap = { month: 'dayGridMonth', week: 'timeGridWeek', day: 'timeGridDay' };
        calendar.changeView(modeMap[e.detail] || 'dayGridMonth');
    });

    // ─── Calendar refresh from Livewire ───────────────
    window.addEventListener('calendar-refresh', () => calendar.refetchEvents());
});
</script>

<style>
.fc { font-family: 'Manrope', sans-serif; }
.fc .fc-toolbar-title { font-size: 1rem; font-weight: 800; color: #1A2B4B; }
.fc .fc-button { background: #1A2B4B !important; border-color: #1A2B4B !important; font-size: 12px !important; }
.fc .fc-button:hover { opacity: 0.85; }
.fc .fc-button-active { background: #F59E0B !important; border-color: #F59E0B !important; }
.fc .fc-today-button { background: #10B981 !important; border-color: #10B981 !important; }
.fc .fc-daygrid-day.fc-day-today { background-color: #EFF6FF !important; }
.fc .fc-daygrid-day-number { font-size: 12px; font-weight: 700; color: #475569; }
.fc .fc-col-header-cell-cushion { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #94A3B8; }
.fc .fc-event { cursor: pointer; border-radius: 4px !important; }
.fc .fc-popover { border-radius: 12px !important; box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important; }
</style>
@endsection
