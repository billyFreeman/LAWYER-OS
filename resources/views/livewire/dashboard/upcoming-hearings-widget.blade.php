<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col h-full">
    <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <span class="material-symbols-outlined">calendar_today</span>
            </div>
            <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('hearings.dashboard.upcoming') }}</h3>
        </div>
        <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-lg text-[10px] font-black uppercase tracking-widest">
            {{ $todayHearings->count() + $upcomingHearings->count() }} {{ __('hearings.total_count') }}
        </span>
    </div>

    <div class="flex-1 overflow-y-auto p-6 space-y-6">
        <!-- Today's Hearings -->
        @if($todayHearings->count() > 0)
        <div class="space-y-3">
            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-2">
                <div class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></div>
                {{ __('hearings.dashboard.today') }}
            </h4>
            <div class="space-y-2">
                @foreach($todayHearings as $hearing)
                <a href="{{ route('cases.show', ['locale' => app()->getLocale(), 'case' => $hearing->case_id]) }}" class="flex items-center gap-4 p-3 bg-red-50/30 border border-red-100 rounded-2xl hover:bg-red-50 transition-all group">
                    <div class="flex flex-col items-center justify-center w-12 h-12 bg-white rounded-xl shadow-sm border border-red-50">
                        <span class="text-[10px] font-black text-red-600 uppercase">{{ $hearing->hearing_date->format('H:i') }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-black text-[#1A2B4B] truncate group-hover:text-red-700 transition-colors">{{ $hearing->legalCase->title }}</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase truncate">{{ $hearing->hearing_type->label() }} • {{ $hearing->courtroom }}</div>
                    </div>
                    <span class="material-symbols-outlined text-slate-300 group-hover:text-red-500 transition-all">chevron_right</span>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Upcoming -->
        <div class="space-y-3">
            @if($todayHearings->count() > 0)
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.dashboard.upcoming') }}</h4>
            @endif
            <div class="space-y-2">
                @forelse($upcomingHearings as $hearing)
                <a href="{{ route('cases.show', ['locale' => app()->getLocale(), 'case' => $hearing->case_id]) }}" class="flex items-center gap-4 p-3 bg-slate-50/50 border border-slate-100 rounded-2xl hover:bg-white hover:shadow-md transition-all group">
                    <div class="flex flex-col items-center justify-center w-12 h-12 bg-white rounded-xl shadow-sm border border-slate-50">
                        <span class="text-[10px] font-black text-slate-400 uppercase">{{ $hearing->hearing_date->format('M') }}</span>
                        <span class="text-sm font-black text-[#1A2B4B]">{{ $hearing->hearing_date->format('d') }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-[#1A2B4B] truncate">{{ $hearing->legalCase->title }}</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase truncate">{{ $hearing->hearing_type->label() }}</div>
                    </div>
                    <span class="material-symbols-outlined text-slate-200 group-hover:text-primary transition-all">arrow_forward</span>
                </a>
                @empty
                    @if($todayHearings->count() == 0)
                    <div class="py-12 text-center space-y-4">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto text-slate-200">
                            <span class="material-symbols-outlined text-3xl">event_busy</span>
                        </div>
                        <p class="text-[#1A2B4B] text-xs italic">{{ __('hearings.dashboard.empty') }}</p>
                    </div>
                    @endif
                @endforelse
            </div>
        </div>
    </div>
</div>
