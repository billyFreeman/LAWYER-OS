<div>
@if($totalHearings > 0 || count($conflicts) > 0)
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
    {{-- Header --}}
    <div class="px-5 py-3 bg-[#1A2B4B] flex items-center justify-between cursor-pointer" wire:click="toggleExpanded">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-amber-400 text-sm">today</span>
            <span class="text-sm font-black text-white">{{ __('calendar.court_day.title') }}</span>
            <span class="px-2 py-0.5 bg-white/20 rounded-full text-[11px] font-bold text-white">{{ $totalHearings }}</span>
        </div>
        <div class="flex items-center gap-2">
            @if(count($conflicts) > 0)
            <span class="px-2 py-0.5 bg-red-500 rounded-full text-[10px] font-black text-white animate-pulse">
                {{ count($conflicts) }} {{ __('calendar.court_day.conflicts') }}
            </span>
            @endif
            <span class="material-symbols-outlined text-white/60 text-sm transition-transform duration-200 {{ $expanded ? 'rotate-180' : '' }}">expand_more</span>
        </div>
    </div>

    @if($expanded)
    <div class="divide-y divide-slate-100">
        {{-- Conflicts Alert --}}
        @if(count($conflicts) > 0)
        <div class="p-3 bg-red-50 border-b border-red-100">
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined text-red-500 text-sm mt-0.5">warning</span>
                <div>
                    <div class="text-xs font-black text-red-700 mb-1">{{ __('calendar.court_day.conflict_detected') }}</div>
                    @foreach($conflicts as $conflict)
                    <div class="text-[11px] text-red-600">
                        {{ $conflict['lawyer'] }}: {{ $conflict['hearing_1']['time'] }} ↔ {{ $conflict['hearing_2']['time'] }}
                        ({{ $conflict['diff_minutes'] }} {{ __('calendar.court_day.minutes_apart') }})
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Hearings by City --}}
        @foreach($schedule as $cityGroup)
        <div class="p-3">
            <div class="flex items-center gap-1.5 mb-2">
                <span class="material-symbols-outlined text-[#1A2B4B] text-[14px]">location_on</span>
                <span class="text-[11px] font-black text-[#1A2B4B] uppercase tracking-wide">{{ $cityGroup['city'] }}</span>
                <span class="text-[10px] text-slate-400">— {{ $cityGroup['court_name'] }}</span>
            </div>
            <div class="space-y-1.5">
                @foreach($cityGroup['hearings'] as $hearing)
                <div class="flex items-center gap-2 p-2 rounded-lg {{ $hearing['is_urgent'] ? 'bg-red-50 border border-red-100' : 'bg-slate-50' }}">
                    <div class="text-[11px] font-black {{ $hearing['is_urgent'] ? 'text-red-600' : 'text-slate-500' }} w-10 flex-shrink-0">{{ $hearing['time'] }}</div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-slate-900 truncate">{{ $hearing['title'] }}</div>
                        <div class="text-[10px] text-slate-400 truncate">{{ $hearing['client_name'] ?? $hearing['case_ref'] ?? '' }}</div>
                    </div>
                    @if($hearing['is_urgent'])
                    <span class="w-2 h-2 bg-red-500 rounded-full flex-shrink-0 animate-pulse"></span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@else
<div class="bg-white border border-slate-100 rounded-xl p-4 text-center">
    <span class="material-symbols-outlined text-3xl text-slate-200 block mb-1">event_available</span>
    <p class="text-xs text-slate-400">{{ __('calendar.court_day.no_hearings_today') }}</p>
</div>
@endif
</div>
