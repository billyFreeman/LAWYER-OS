@extends('layouts.app')

@section('head')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<style>
    .fc { --fc-button-bg-color: #1A2B4B; --fc-button-border-color: #1A2B4B; --fc-button-hover-bg-color: #2A3B5B; --fc-button-active-bg-color: #1A2B4B; --fc-event-bg-color: #1A2B4B; --fc-event-border-color: #1A2B4B; }
    .fc .fc-toolbar-title { font-size: 1.25rem; font-weight: 900; color: #1A2B4B; font-family: 'Manrope', sans-serif; text-transform: uppercase; letter-spacing: -0.025em; }
    .fc .fc-button { font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; border-radius: 12px; padding: 0.75rem 1.25rem; transition: all 0.2s; }
    .fc-event { border-radius: 8px; padding: 4px 8px; font-weight: 700; font-size: 0.75rem; border: none; cursor: pointer; transition: transform 0.2s; }
    .fc-event:hover { transform: translateY(-1px); box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
</style>
@endsection

@section('content')
<div class="space-y-8 animate-in fade-in duration-700">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-[#1A2B4B] tracking-tight">{{ __('hearings.calendar_title') }}</h1>
            <p class="text-slate-500 font-medium mt-1">{{ __('hearings.calendar_subtitle') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('hearings.index', ['locale' => app()->getLocale()]) }}" class="px-5 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-sm hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-lg">list</span>
                {{ __('hearings.view_list') }}
            </a>
            <a href="{{ route('hearings.create', ['locale' => app()->getLocale()]) }}" class="px-5 py-3 bg-[#1A2B4B] text-white rounded-2xl font-bold text-sm hover:shadow-lg transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">add</span>
                {{ __('hearings.add_hearing') }}
            </a>
        </div>
    </div>

    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden" x-data="{
        init() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: '{{ app()->getLocale() }}',
                direction: '{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: '{{ route('hearings.calendar', ['locale' => app()->getLocale()]) }}',
                eventClick: function(info) {
                    if (info.event.url) {
                        window.location.href = info.event.url;
                        info.jsEvent.preventDefault();
                    }
                }
            });
            calendar.render();
        }
    }">
        <div id="calendar"></div>
    </div>
</div>
@endsection
