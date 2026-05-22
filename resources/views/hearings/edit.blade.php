@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
    <div class="flex items-center justify-between">
        <a href="{{ route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $hearing->id]) }}" class="flex items-center gap-2 text-slate-400 hover:text-[#1A2B4B] transition-all group">
            <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
            <span class="text-xs font-black uppercase tracking-widest">{{ __('hearings.back_to_list') }}</span>
        </a>
    </div>

    <div class="bg-white p-8 md:p-12 rounded-[3rem] border border-slate-100 shadow-sm space-y-10">
        <div>
            <h1 class="text-3xl font-black text-[#1A2B4B] tracking-tight">{{ __('hearings.edit_hearing') }}</h1>
            <p class="text-slate-500 font-medium mt-1">{{ __('hearings.edit_subtitle') }}</p>
        </div>

        <form action="{{ route('hearings.update', ['locale' => app()->getLocale(), 'hearing' => $hearing->id]) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Case Selection -->
                <div class="col-span-full space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.case') }}</label>
                    <select name="case_id" required class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all opacity-70" disabled>
                        @foreach($cases as $case)
                            <option value="{{ $case->id }}" {{ $hearing->case_id == $case->id ? 'selected' : '' }}>{{ $case->title }}</option>
                        @endforeach
                    </select>
                    <input type="hidden" name="case_id" value="{{ $hearing->case_id }}">
                </div>

                <!-- Title -->
                <div class="col-span-full space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.title') }}</label>
                    <input type="text" name="title" value="{{ old('title', $hearing->title) }}" required placeholder="{{ __('hearings.placeholders.title') }}" class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                </div>

                <!-- Type -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.type') }}</label>
                    <select name="hearing_type" required class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                        @foreach(\App\Enums\HearingType::cases() as $type)
                            <option value="{{ $type->value }}" {{ old('hearing_type', $hearing->hearing_type->value) == $type->value ? 'selected' : '' }}>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.status') }}</label>
                    <select name="status" required class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                        @foreach(\App\Enums\HearingStatus::cases() as $status)
                            <option value="{{ $status->value }}" {{ old('status', $hearing->status->value) == $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date & Time -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.date') }}</label>
                    <input type="datetime-local" name="hearing_date" value="{{ old('hearing_date', $hearing->hearing_date->format('Y-m-d\TH:i')) }}" required class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                </div>

                <!-- Court -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.table.court') }}</label>
                    <select name="court_id" class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                        <option value="">{{ __('hearings.form.select_court') }}</option>
                        @foreach($courts as $court)
                            <option value="{{ $court->id }}" {{ old('court_id', $hearing->court_id) == $court->id ? 'selected' : '' }}>{{ $court->name }} ({{ $court->city }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Assigned To -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.assigned_to') }}</label>
                    <select name="assigned_to" class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                        <option value="">{{ __('hearings.form.unassigned') }}</option>
                        @foreach($lawyers as $lawyer)
                            <option value="{{ $lawyer->id }}" {{ old('assigned_to', $hearing->assigned_to) == $lawyer->id ? 'selected' : '' }}>{{ $lawyer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Logistics -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.courtroom') }}</label>
                    <input type="text" name="courtroom" value="{{ old('courtroom', $hearing->courtroom) }}" placeholder="{{ __('hearings.placeholders.courtroom') }}" class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.judge') }}</label>
                    <input type="text" name="judge_name" value="{{ old('judge_name', $hearing->judge_name) }}" placeholder="{{ __('hearings.placeholders.judge') }}" class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.clerk') }}</label>
                    <input type="text" name="clerk_name" value="{{ old('clerk_name', $hearing->clerk_name) }}" placeholder="{{ __('hearings.placeholders.clerk') }}" class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all">
                </div>

                <!-- Notes -->
                <div class="col-span-full space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.notes') }}</label>
                    <textarea name="procedural_notes" rows="4" class="w-full bg-slate-50 border-none rounded-2xl text-xs font-bold p-4 focus:ring-2 focus:ring-primary/20 transition-all" placeholder="{{ __('hearings.placeholders.notes') }}">{{ old('procedural_notes', $hearing->procedural_notes) }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-50">
                <a href="{{ route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $hearing->id]) }}" class="px-8 py-4 bg-slate-100 text-slate-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-200 transition-all">{{ __('dashboard.clients.cancel') }}</a>
                <button type="submit" class="px-10 py-4 bg-[#1A2B4B] text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:shadow-xl transition-all">{{ __('hearings.edit_hearing') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
