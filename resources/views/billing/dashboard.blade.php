@extends('layouts.app')

@section('content')
<div class="p-6 space-y-8 animate-fade-in">

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-h1 text-[#1A2B4B]">{{ __('billing.dashboard.title') }}</h1>
            <p class="text-body-sm text-slate-500 mt-1">{{ __('billing.dashboard.subtitle') }}</p>
        </div>
        <a href="{{ route('billing.plans', ['locale' => App::getLocale()]) }}"
           class="inline-flex items-center gap-2 bg-[#1A2B4B] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:bg-[#243d6b] transition-all">
            <span class="material-symbols-outlined text-base">upgrade</span>
            {{ __('billing.dashboard.upgrade_plan') }}
        </a>
    </div>

    {{-- Subscription Status Card --}}
    @if($subscription)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-[#1A2B4B]/10 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-[#1A2B4B] text-3xl">verified</span>
                </div>
                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="text-h2 text-[#1A2B4B]">{{ $plan?->name ?? __('billing.dashboard.no_plan') }}</h2>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $subscription->status->badgeClass() }}">
                            {{ $subscription->status->label() }}
                        </span>
                    </div>
                    <p class="text-body-sm text-slate-500 mt-0.5">
                        @if($subscription->isOnTrial())
                            {{ __('billing.dashboard.trial_ends', ['days' => $subscription->daysRemaining()]) }}
                        @elseif($subscription->ends_at)
                            {{ __('billing.dashboard.renews_on', ['date' => $subscription->ends_at->format('d M Y')]) }}
                        @endif
                    </p>
                </div>
            </div>
            <div class="text-end">
                <div class="text-2xl font-black text-[#1A2B4B]">
                    {{ number_format($plan?->priceFor($subscription->billing_cycle->value) ?? 0, 2) }} MAD
                </div>
                <div class="text-xs text-slate-500">/ {{ $subscription->billing_cycle->label() }}</div>

                @if($subscription->isActive() || $subscription->isOnTrial())
                <form method="POST" action="{{ route('billing.cancel', ['locale' => App::getLocale()]) }}"
                      onsubmit="return confirm('{{ __('billing.dashboard.cancel_confirm') }}')">
                    @csrf
                    <button type="submit" class="mt-3 text-xs text-red-500 hover:text-red-700 underline transition-colors">
                        {{ __('billing.dashboard.cancel_subscription') }}
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @else
    {{-- No Subscription CTA --}}
    <div class="bg-gradient-to-br from-[#1A2B4B] to-[#243d6b] rounded-2xl p-8 text-white text-center shadow-lg">
        <span class="material-symbols-outlined text-5xl text-[#FED488] mb-3">workspace_premium</span>
        <h2 class="text-h2 font-black mb-2">{{ __('billing.dashboard.no_subscription') }}</h2>
        <p class="text-white/70 text-sm mb-6">{{ __('billing.dashboard.choose_plan') }}</p>
        <a href="{{ route('billing.plans', ['locale' => App::getLocale()]) }}"
           class="inline-flex items-center gap-2 bg-[#FED488] text-[#1A2B4B] px-6 py-3 rounded-xl font-bold text-sm hover:bg-amber-300 transition-all shadow">
            <span class="material-symbols-outlined text-base">arrow_forward</span>
            {{ __('billing.dashboard.view_plans') }}
        </a>
    </div>
    @endif

    {{-- Usage Dashboard --}}
    @if($subscription && !empty($usageSummary))
    <div>
        <h2 class="text-h2 text-[#1A2B4B] mb-4">{{ __('billing.dashboard.usage_title') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($usageSummary as $metricKey => $data)
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-semibold text-slate-700">{{ $data['label'] }}</span>
                    @if($data['unlimited'])
                        <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full font-bold">∞</span>
                    @elseif($data['at_limit'])
                        <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-bold">{{ __('billing.usage.at_limit') }}</span>
                    @elseif($data['warning'])
                        <span class="text-xs bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full font-bold">{{ __('billing.usage.warning') }}</span>
                    @endif
                </div>

                @if($data['unlimited'])
                    <div class="text-2xl font-black text-[#1A2B4B]">{{ $data['used'] }}</div>
                    <div class="text-xs text-slate-400 mt-0.5">{{ __('billing.usage.unlimited') }}</div>
                @else
                    <div class="flex items-end gap-2 mb-2">
                        <span class="text-2xl font-black text-[#1A2B4B]">{{ $data['used'] }}</span>
                        <span class="text-sm text-slate-400 mb-0.5">/ {{ $data['limit'] }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5">
                        <div class="h-2.5 rounded-full transition-all duration-700 {{ $data['at_limit'] ? 'bg-red-500' : ($data['warning'] ? 'bg-orange-400' : 'bg-emerald-500') }}"
                             style="width: {{ $data['percentage'] }}%"></div>
                    </div>
                    <div class="text-xs text-slate-400 mt-1.5">{{ $data['percentage'] }}% {{ __('billing.usage.used') }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Quick Links --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('billing.plans', ['locale' => App::getLocale()]) }}"
           class="flex items-center gap-4 bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md hover:border-[#1A2B4B]/30 transition-all group">
            <div class="w-10 h-10 bg-[#FED488]/30 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-[#775a19]">workspace_premium</span>
            </div>
            <div>
                <div class="font-semibold text-[#1A2B4B] text-sm">{{ __('billing.links.plans') }}</div>
                <div class="text-xs text-slate-400">{{ __('billing.links.plans_sub') }}</div>
            </div>
        </a>
        <a href="{{ route('billing.history', ['locale' => App::getLocale()]) }}"
           class="flex items-center gap-4 bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md hover:border-[#1A2B4B]/30 transition-all group">
            <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-emerald-600">receipt_long</span>
            </div>
            <div>
                <div class="font-semibold text-[#1A2B4B] text-sm">{{ __('billing.links.history') }}</div>
                <div class="text-xs text-slate-400">{{ __('billing.links.history_sub') }}</div>
            </div>
        </a>
        <a href="{{ route('billing.plans', ['locale' => App::getLocale()]) }}"
           class="flex items-center gap-4 bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md hover:border-[#1A2B4B]/30 transition-all group">
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-blue-600">upgrade</span>
            </div>
            <div>
                <div class="font-semibold text-[#1A2B4B] text-sm">{{ __('billing.links.upgrade') }}</div>
                <div class="text-xs text-slate-400">{{ __('billing.links.upgrade_sub') }}</div>
            </div>
        </a>
    </div>
</div>
@endsection
