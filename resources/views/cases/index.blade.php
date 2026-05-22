@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header & Stats -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#1A2B4B]">{{ __('cases.title') }}</h1>
            <p class="text-slate-500 text-sm">{{ __('cases.subtitle') }}</p>
        </div>
        @if(auth()->user()->role !== 'client')
        <a href="{{ route('cases.create', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-sm hover:shadow-md transition-all active:scale-95">
            <span class="material-symbols-outlined text-lg">add</span>
            {{ __('cases.new_case') }}
        </a>
        @endif
    </div>

    <!-- Stats Grid -->
    @if($stats)
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                    <span class="material-symbols-outlined">gavel</span>
                </div>
                <div>
                    <div class="text-2xl font-black text-[#1A2B4B]">{{ $stats['total'] }}</div>
                    <div class="text-xs text-slate-400 font-bold uppercase tracking-wider">{{ __('cases.stats.total') }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                    <span class="material-symbols-outlined">folder_open</span>
                </div>
                <div>
                    <div class="text-2xl font-black text-[#1A2B4B]">{{ $stats['open'] }}</div>
                    <div class="text-xs text-slate-400 font-bold uppercase tracking-wider">{{ __('cases.stats.open') }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                    <span class="material-symbols-outlined">pending_actions</span>
                </div>
                <div>
                    <div class="text-2xl font-black text-[#1A2B4B]">{{ $stats['pending'] }}</div>
                    <div class="text-xs text-slate-400 font-bold uppercase tracking-wider">{{ __('cases.stats.pending') }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-slate-600">
                    <span class="material-symbols-outlined">archive</span>
                </div>
                <div>
                    <div class="text-2xl font-black text-[#1A2B4B]">{{ $stats['closed'] }}</div>
                    <div class="text-xs text-slate-400 font-bold uppercase tracking-wider">{{ __('cases.stats.closed') }}</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Filters & List -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50 flex flex-col md:flex-row justify-between gap-4">
            <!-- Status Tabs -->
            <div class="flex p-1 bg-slate-50 rounded-xl w-fit">
                <a href="{{ route('cases.index', ['locale' => app()->getLocale()]) }}" class="px-4 py-1.5 rounded-lg text-sm font-bold transition-all {{ !request('status') ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    {{ __('cases.tabs.all') }}
                </a>
                <a href="{{ route('cases.index', ['locale' => app()->getLocale(), 'status' => 'open']) }}" class="px-4 py-1.5 rounded-lg text-sm font-bold transition-all {{ request('status') == 'open' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    {{ __('cases.tabs.open') }}
                </a>
                <a href="{{ route('cases.index', ['locale' => app()->getLocale(), 'status' => 'pending']) }}" class="px-4 py-1.5 rounded-lg text-sm font-bold transition-all {{ request('status') == 'pending' ? 'bg-white text-amber-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    {{ __('cases.tabs.pending') }}
                </a>
                <a href="{{ route('cases.index', ['locale' => app()->getLocale(), 'status' => 'closed']) }}" class="px-4 py-1.5 rounded-lg text-sm font-bold transition-all {{ request('status') == 'closed' ? 'bg-white text-slate-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    {{ __('cases.tabs.closed') }}
                </a>
            </div>

            <!-- Search -->
            <form action="{{ route('cases.index', ['locale' => app()->getLocale()]) }}" method="GET" class="relative w-full md:w-80">
                <span class="absolute inset-y-0 start-3 flex items-center text-slate-400">
                    <span class="material-symbols-outlined text-lg">search</span>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('cases.search_placeholder') }}" class="w-full ps-10 pe-4 py-2 bg-slate-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20 transition-all">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-start">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.table.case_info') }}</th>
                        <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.table.client') }}</th>
                        <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.table.status') }}</th>
                        <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.table.dates') }}</th>
                        <th class="px-6 py-4 text-end"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($cases as $case)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center text-[#1A2B4B]">
                                    <span class="material-symbols-outlined text-xl">gavel</span>
                                </div>
                                <div>
                                    <div class="font-bold text-[#1A2B4B] text-sm group-hover:text-primary transition-colors">{{ $case->title }}</div>
                                    <div class="text-[11px] text-slate-400 font-medium">REF-{{ str_pad($case->id, 5, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-primary/10 flex items-center justify-center text-primary text-[10px] font-black">
                                    {{ $case->client->initials() }}
                                </div>
                                <span class="text-sm font-bold text-[#1A2B4B]">{{ $case->client->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusClasses = match($case->status) {
                                    'open' => 'bg-emerald-50 text-emerald-600',
                                    'pending' => 'bg-amber-50 text-amber-600',
                                    'closed' => 'bg-slate-100 text-slate-600',
                                    default => 'bg-slate-50 text-slate-500'
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $statusClasses }}">
                                {{ __('cases.status.' . $case->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-slate-600">{{ $case->started_at ? $case->started_at->format('M d, Y') : '-' }}</div>
                            <div class="text-[11px] text-slate-400">{{ __('cases.table.opened_date') }}</div>
                        </td>
                        <td class="px-6 py-4 text-end">
                            <a href="{{ route('cases.show', ['locale' => app()->getLocale(), 'case' => $case->id]) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:bg-white hover:text-primary hover:shadow-sm transition-all">
                                <span class="material-symbols-outlined text-xl">arrow_forward_ios</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center text-slate-300">
                                    <span class="material-symbols-outlined text-4xl">inventory_2</span>
                                </div>
                                <div class="text-slate-400 font-bold">{{ __('cases.no_cases_found') }}</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cases->hasPages())
        <div class="p-6 border-t border-slate-50 bg-slate-50/30">
            {{ $cases->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
