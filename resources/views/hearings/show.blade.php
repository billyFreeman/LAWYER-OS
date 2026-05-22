@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700" x-data="{ 
    showComplete: false,
    showPostpone: false
}">
    <!-- Top Navigation & Actions -->
    <div class="flex items-center justify-between">
        <a href="{{ route('hearings.index', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2 text-slate-400 hover:text-[#1A2B4B] transition-all group">
            <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
            <span class="text-xs font-black uppercase tracking-widest">{{ __('hearings.back_to_list') }}</span>
        </a>
        <div class="flex items-center gap-3">
            @can('update', $hearing)
                <button @click="showComplete = true" class="px-5 py-2.5 bg-emerald-50 text-emerald-700 rounded-xl font-bold text-xs hover:bg-emerald-100 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">check_circle</span>
                    {{ __('hearings.mark_completed') }}
                </button>
                <a href="{{ route('hearings.edit', ['locale' => app()->getLocale(), 'hearing' => $hearing->id]) }}" class="px-5 py-2.5 bg-slate-50 text-slate-600 rounded-xl font-bold text-xs hover:bg-slate-100 transition-all flex items-center gap-2 border border-slate-100">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    {{ __('hearings.edit_hearing') }}
                </a>
            @endcan
        </div>
    </div>

    <!-- Header Section -->
    <div class="bg-white p-8 md:p-12 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8">
            <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border {{ $hearing->status->badgeClass() }}">
                {{ $hearing->status->label() }}
            </span>
        </div>

        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center text-[#1A2B4B] flex-shrink-0 border border-slate-100 shadow-inner">
                <span class="material-symbols-outlined text-4xl">{{ $hearing->hearing_type->icon() }}</span>
            </div>
            <div class="space-y-4 max-w-2xl">
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <span class="px-2 py-0.5 bg-[#1A2B4B]/5 text-[#1A2B4B] text-[9px] font-black uppercase tracking-widest rounded-md">{{ $hearing->hearing_type->label() }}</span>
                        <span class="text-xs text-slate-400 font-bold tracking-tight">#{{ $hearing->uuid }}</span>
                    </div>
                    <h1 class="text-3xl font-black text-[#1A2B4B] tracking-tight leading-tight">
                        {{ $hearing->title ?: $hearing->hearing_type->label() }}
                    </h1>
                </div>
                
                <div class="flex flex-wrap gap-x-8 gap-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">event</span>
                        </div>
                        <div>
                            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.table.date') }}</div>
                            <div class="text-xs font-black text-[#1A2B4B]">{{ $hearing->hearing_date->format('d M Y') }} • {{ $hearing->hearing_date->format('H:i') }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">account_balance</span>
                        </div>
                        <div>
                            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.table.court') }}</div>
                            <div class="text-xs font-black text-[#1A2B4B]">{{ $hearing->court ? $hearing->court->name : __('hearings.tbd') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Details Column -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Case Link Card -->
            <div class="bg-[#1A2B4B] p-8 rounded-[2.5rem] text-white relative overflow-hidden shadow-xl shadow-blue-900/10 group">
                <div class="relative z-10 space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-200">{{ __('hearings.related_case') }}</span>
                        <a href="{{ route('cases.show', ['locale' => app()->getLocale(), 'case' => $hearing->case_id]) }}" class="w-10 h-10 bg-white/10 hover:bg-white/20 rounded-xl flex items-center justify-center transition-all">
                            <span class="material-symbols-outlined text-white text-lg">arrow_outward</span>
                        </a>
                    </div>
                    <div>
                        <h2 class="text-xl font-black tracking-tight leading-tight group-hover:text-blue-200 transition-colors">{{ $hearing->legalCase->title }}</h2>
                        <div class="flex items-center gap-2 mt-2 text-blue-100/60 font-bold text-xs">
                            <span class="material-symbols-outlined text-sm">person</span>
                            {{ $hearing->legalCase->client->name }}
                        </div>
                    </div>
                </div>
                <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-white/5 rounded-full blur-3xl group-hover:scale-125 transition-transform duration-1000"></div>
            </div>

            <!-- Notes Section -->
            @if($hearing->procedural_notes)
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-widest flex items-center gap-3">
                    <span class="material-symbols-outlined text-slate-400">description</span>
                    {{ __('hearings.form.notes') }}
                </h3>
                <div class="text-slate-600 text-sm leading-relaxed prose prose-slate max-w-none">
                    {!! nl2br(e($hearing->procedural_notes)) !!}
                </div>
            </div>
            @endif

            <!-- Outcome Section -->
            @if($hearing->status == \App\Enums\HearingStatus::Completed)
            <div class="bg-emerald-50/50 p-8 rounded-[2.5rem] border border-emerald-100 space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-black text-emerald-800 uppercase tracking-widest flex items-center gap-3">
                        <span class="material-symbols-outlined">gavel</span>
                        {{ __('hearings.outcome_details') }}
                    </h3>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-lg text-[9px] font-black uppercase tracking-widest">
                        {{ $hearing->outcome_type ? $hearing->outcome_type->label() : 'Judgment' }}
                    </span>
                </div>
                <div class="space-y-4">
                    <div class="p-5 bg-white rounded-2xl border border-emerald-100/50">
                        <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('hearings.result') }}</div>
                        <div class="text-sm font-bold text-[#1A2B4B]">{{ $hearing->result }}</div>
                    </div>
                    @if($hearing->judgment_summary)
                    <div class="p-5 bg-white rounded-2xl border border-emerald-100/50">
                        <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('hearings.summary') }}</div>
                        <div class="text-xs text-slate-600 leading-relaxed italic">{{ $hearing->judgment_summary }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar Column -->
        <div class="space-y-8">
            <!-- Courtroom Card -->
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('hearings.logistics') }}</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center group-hover:bg-[#1A2B4B] group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-lg">meeting_room</span>
                        </div>
                        <div>
                            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.courtroom') }}</div>
                            <div class="text-xs font-black text-[#1A2B4B]">{{ $hearing->courtroom ?: __('hearings.na') }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center group-hover:bg-[#1A2B4B] group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-lg">person_tie</span>
                        </div>
                        <div>
                            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.judge') }}</div>
                            <div class="text-xs font-black text-[#1A2B4B]">{{ $hearing->judge_name ?: __('hearings.na') }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center group-hover:bg-[#1A2B4B] group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-lg">assignment_ind</span>
                        </div>
                        <div>
                            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.clerk') }}</div>
                            <div class="text-xs font-black text-[#1A2B4B]">{{ $hearing->clerk_name ?: __('hearings.na') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assigned Staff -->
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('hearings.representation') }}</h3>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-sm font-black">
                        {{ $hearing->assignedLawyer ? substr($hearing->assignedLawyer->name, 0, 2) : '??' }}
                    </div>
                    <div>
                        <div class="text-xs font-black text-[#1A2B4B]">{{ $hearing->assignedLawyer ? $hearing->assignedLawyer->name : __('hearings.form.unassigned') }}</div>
                        <div class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ __('hearings.assigned_lawyer') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <template x-if="showComplete">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2B4B]/60 backdrop-blur-sm" @click.self="showComplete = false">
            <div class="bg-white w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl animate-in zoom-in-95 duration-300">
                <h2 class="text-2xl font-black text-[#1A2B4B] tracking-tight mb-6">{{ __('hearings.complete_session') }}</h2>
                <form action="{{ route('hearings.complete', ['locale' => app()->getLocale(), 'hearing' => $hearing->id]) }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.result') }}</label>
                        <textarea name="result" rows="3" required class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all" placeholder="{{ __('hearings.placeholders.result') }}"></textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.summary') }}</label>
                        <textarea name="judgment_summary" rows="4" class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all" placeholder="{{ __('hearings.placeholders.summary') }}"></textarea>
                    </div>
                    <div class="flex gap-3 pt-4">
                        <button type="button" @click="showComplete = false" class="flex-1 py-4 bg-slate-100 text-slate-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-200 transition-all">{{ __('dashboard.clients.cancel') }}</button>
                        <button type="submit" class="flex-1 py-4 bg-[#1A2B4B] text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:shadow-lg transition-all">{{ __('hearings.complete_session') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection
