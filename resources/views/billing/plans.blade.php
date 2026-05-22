@extends('layouts.app')

@section('content')
<div class="p-6 space-y-8 animate-fade-in">
    {{-- Header --}}
    <div class="text-center max-w-2xl mx-auto">
        <h1 class="text-h1 text-[#1A2B4B]">{{ __('billing.plans.title') }}</h1>
        <p class="text-body-sm text-slate-500 mt-2">{{ __('billing.plans.subtitle') }}</p>
    </div>

    @livewire('billing.plans-index')

    {{-- Trust Badges --}}
    <div class="flex flex-wrap justify-center gap-8 text-center pt-4">
        <div class="flex items-center gap-2 text-slate-500 text-sm">
            <span class="material-symbols-outlined text-emerald-500 text-lg">lock</span>
            {{ __('billing.plans.secure_payment') }}
        </div>
        <div class="flex items-center gap-2 text-slate-500 text-sm">
            <span class="material-symbols-outlined text-emerald-500 text-lg">cancel</span>
            {{ __('billing.plans.cancel_anytime') }}
        </div>
        <div class="flex items-center gap-2 text-slate-500 text-sm">
            <span class="material-symbols-outlined text-emerald-500 text-lg">support_agent</span>
            {{ __('billing.plans.support') }}
        </div>
    </div>
</div>
@endsection
