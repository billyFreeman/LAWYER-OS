<div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-xs font-black text-[#1A2B4B] flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[14px]">grid_view</span>
            {{ __('calendar.heatmap.title') }}
        </h3>
        <span class="text-[10px] text-slate-400 font-bold">{{ $monthLabel }}</span>
    </div>

    {{-- Day-of-week headers --}}
    <div class="grid grid-cols-7 gap-0.5 mb-0.5">
        @foreach(['M','T','W','T','F','S','S'] as $d)
        <div class="text-center text-[9px] font-black text-slate-300 uppercase">{{ $d }}</div>
        @endforeach
    </div>

    {{-- Heatmap grid --}}
    @php
        $firstDay = \Carbon\Carbon::now()->startOfMonth();
        $padding  = ($firstDay->dayOfWeek + 6) % 7;
    @endphp
    <div class="grid grid-cols-7 gap-0.5">
        {{-- Padding cells --}}
        @for($i = 0; $i < $padding; $i++)
        <div class="aspect-square"></div>
        @endfor

        {{-- Day cells --}}
        @foreach($heatmap as $date => $count)
        @php
            $intensity = $maxCount > 0 ? $count / $maxCount : 0;
            $day       = \Carbon\Carbon::parse($date)->day;
            $isToday   = $date === now()->toDateString();
            $bg = $count === 0
                ? 'bg-slate-100'
                : ($intensity > 0.75 ? 'bg-[#1A2B4B]' : ($intensity > 0.5 ? 'bg-blue-500' : ($intensity > 0.25 ? 'bg-blue-300' : 'bg-blue-100')));
        @endphp
        <div title="{{ $count }} {{ __('calendar.heatmap.events') }} — {{ $date }}"
             class="aspect-square rounded-sm flex items-center justify-center cursor-pointer transition-transform hover:scale-110 {{ $bg }} {{ $isToday ? 'ring-2 ring-amber-400 ring-offset-1' : '' }}">
            <span class="text-[8px] font-bold {{ $count > 0 ? ($intensity > 0.5 ? 'text-white' : 'text-blue-700') : 'text-slate-400' }}">{{ $day }}</span>
        </div>
        @endforeach
    </div>

    {{-- Legend --}}
    <div class="flex items-center justify-end gap-1.5 mt-2">
        <span class="text-[9px] text-slate-400">{{ __('calendar.heatmap.less') }}</span>
        <div class="w-3 h-3 rounded-sm bg-slate-100"></div>
        <div class="w-3 h-3 rounded-sm bg-blue-100"></div>
        <div class="w-3 h-3 rounded-sm bg-blue-300"></div>
        <div class="w-3 h-3 rounded-sm bg-blue-500"></div>
        <div class="w-3 h-3 rounded-sm bg-[#1A2B4B]"></div>
        <span class="text-[9px] text-slate-400">{{ __('calendar.heatmap.more') }}</span>
    </div>
</div>
