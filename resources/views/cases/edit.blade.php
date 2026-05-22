@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('cases.show', ['locale' => app()->getLocale(), 'case' => $case->id]) }}" class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-primary hover:shadow-sm transition-all">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <div>
            <h1 class="text-2xl font-black text-[#1A2B4B]">{{ __('cases.edit_case_title') ?? 'Edit Legal Case' }}</h1>
            <p class="text-slate-500 text-sm">{{ $case->title }} ({{ $case->reference_number ?: 'REF-' . str_pad($case->id, 5, '0', STR_PAD_LEFT) }})</p>
        </div>
    </div>

    <!-- Wizard Component in Edit Mode -->
    @livewire('cases.create-case-wizard', ['case' => $case])
</div>
@endsection
