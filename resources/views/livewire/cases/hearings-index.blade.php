<div class="space-y-6">
    <!-- 📊 Hearing Metrics & Next Session -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Next Hearing Hero -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-8 text-[#1A2B4B] relative overflow-hidden border border-slate-100 shadow-sm">
            <div class="relative z-10 flex flex-col h-full justify-between gap-8">
                <div class="flex items-start justify-between">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-[#1A2B4B]">
                            <span class="material-symbols-outlined text-sm">event</span>
                            {{ __('hearings.stats.next') }}
                        </div>
                        @if($nextHearing)
                            <h3 class="text-2xl font-black tracking-tight text-[#1A2B4B]">{{ $nextHearing->hearing_type->label() }}</h3>
                        @else
                            <h3 class="text-2xl font-black tracking-tight text-[#1A2B4B]">{{ __('hearings.no_hearings') }}</h3>
                        @endif
                    </div>
                    <button onclick="Livewire.dispatch('openModal', { component: 'cases.hearing-form', arguments: { caseId: {{ $caseId }} }})" class="bg-[#1A2B4B] hover:bg-[#2A3B5B] text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all flex items-center gap-2 shadow-lg shadow-blue-900/10">
                        <span class="material-symbols-outlined text-sm">add_circle</span>
                        {{ __('hearings.add_hearing') }}
                    </button>
                </div>

                @if($nextHearing)
                <div class="flex flex-wrap items-center gap-8">
                    <div class="space-y-1">
                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ __('hearings.form.date') }}</div>
                        <div class="text-lg font-black text-[#1A2B4B]">{{ $nextHearing->hearing_date->format('M d, Y') }}</div>
                        <div class="text-xs font-bold text-slate-500">{{ $nextHearing->hearing_date->format('H:i') }}</div>
                    </div>
                    <div class="w-px h-10 bg-slate-100"></div>
                    <div class="space-y-1">
                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ __('hearings.form.courtroom') }}</div>
                        <div class="text-lg font-black text-[#1A2B4B]">{{ $nextHearing->courtroom ?? 'TBD' }}</div>
                    </div>
                    <div class="w-px h-10 bg-slate-100"></div>
                    <div class="space-y-1">
                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ __('hearings.form.judge') }}</div>
                        <div class="text-lg font-black text-[#1A2B4B]">{{ $nextHearing->judge_name ?? '---' }}</div>
                    </div>
                </div>
                @endif
            </div>
            <!-- Abstract background shape -->
            <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-slate-50 rounded-full blur-3xl"></div>
        </div>

        <!-- Mini Stats -->
        <div class="space-y-4">
            <div class="bg-white rounded-3xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
                <div class="space-y-1">
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.stats.total') }}</div>
                    <div class="text-2xl font-black text-[#1A2B4B]">{{ $metrics['total'] }}</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">
                    <span class="material-symbols-outlined">gavel</span>
                </div>
            </div>
            <div class="bg-white rounded-3xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
                <div class="space-y-1">
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.stats.completed') }}</div>
                    <div class="text-2xl font-black text-emerald-600">{{ $metrics['completed'] }}</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <span class="material-symbols-outlined">task_alt</span>
                </div>
            </div>
            <div class="bg-white rounded-3xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
                <div class="space-y-1">
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.stats.postponed') }}</div>
                    <div class="text-2xl font-black text-amber-600">{{ $metrics['postponed'] }}</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center">
                    <span class="material-symbols-outlined">update</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Hearings List -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-6 py-4 text-start text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.date') }}</th>
                        <th class="px-6 py-4 text-start text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.type') }}</th>
                        <th class="px-6 py-4 text-start text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.judge') }}</th>
                        <th class="px-6 py-4 text-start text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.status') }}</th>
                        <th class="px-6 py-4 text-end"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($hearings as $hearing)
                        <tr class="hover:bg-slate-50/30 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black text-[#1A2B4B]">{{ $hearing->hearing_date->format('d M Y') }}</span>
                                    <span class="text-[10px] font-bold text-slate-400">{{ $hearing->hearing_date->format('H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500">
                                        <span class="material-symbols-outlined text-sm">{{ $hearing->hearing_type->icon() }}</span>
                                    </div>
                                    <span class="text-xs font-bold text-slate-600">{{ $hearing->hearing_type->label() }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-slate-600">{{ $hearing->judge_name ?: '---' }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">{{ $hearing->courtroom }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest {{ $hearing->status->badgeClass() }} border">
                                    {{ $hearing->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-end">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button onclick="Livewire.dispatch('openModal', { component: 'cases.hearing-form', arguments: { hearingId: {{ $hearing->id }}, caseId: {{ $caseId }} }})" class="p-2 bg-slate-50 text-slate-400 hover:text-primary rounded-lg transition-all">
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm italic">
                                {{ __('hearings.no_hearings') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($hearings->hasPages())
            <div class="px-6 py-4 border-t border-slate-50">
                {{ $hearings->links() }}
            </div>
        @endif
    </div>
</div>
