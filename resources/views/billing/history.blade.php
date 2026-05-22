@extends('layouts.app')

@section('content')
<div class="p-6 space-y-8 animate-fade-in">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-h1 text-[#1A2B4B]">{{ __('billing.history.title') }}</h1>
            <p class="text-body-sm text-slate-500 mt-1">{{ __('billing.history.subtitle') }}</p>
        </div>
        <a href="{{ route('billing.dashboard', ['locale' => App::getLocale()]) }}" 
           class="inline-flex items-center gap-2 text-[#1A2B4B] hover:text-[#243d6b] transition-colors font-bold text-sm">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            {{ __('billing.history.back_to_billing') }}
        </a>
    </div>

    {{-- Livewire Table --}}
    @livewire('billing.billing-history')
</div>
@endsection
