@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-8 max-w-7xl mx-auto w-full">
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="font-h1 text-primary mb-2">{{ __('dashboard.tenants.index_title') }}</h1>
            <p class="text-slate-500 font-body-sm">{{ __('dashboard.tenants.index_subtitle') }}</p>
        </div>
        <div class="flex gap-3">
            <div class="bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></div>
                <span class="text-xs font-bold text-slate-600">{{ __('dashboard.tenants.pending_requests', ['count' => $tenants->where('status', 'pending')->count()]) }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 border border-slate-200 rounded-xl shadow-sm flex items-center justify-between">
            <div>
                <div class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-1">{{ __('dashboard.tenants.total_firms') }}</div>
                <div class="text-3xl font-black text-primary">{{ $tenants->count() }}</div>
            </div>
            <div class="p-3 bg-blue-50 text-primary rounded-lg">
                <span class="material-symbols-outlined text-2xl">domain</span>
            </div>
        </div>
        <div class="bg-white p-6 border border-slate-200 rounded-xl shadow-sm flex items-center justify-between">
            <div>
                <div class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-1 text-emerald-600">{{ __('dashboard.tenants.approved') }}</div>
                <div class="text-3xl font-black text-emerald-600">{{ $tenants->where('status', 'active')->count() }}</div>
            </div>
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg">
                <span class="material-symbols-outlined text-2xl">verified</span>
            </div>
        </div>
        <div class="bg-white p-6 border border-slate-200 rounded-xl shadow-sm flex items-center justify-between">
            <div>
                <div class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-1 text-orange-500">{{ __('dashboard.tenants.pending') }}</div>
                <div class="text-3xl font-black text-orange-500">{{ $tenants->where('status', 'pending')->count() }}</div>
            </div>
            <div class="p-3 bg-orange-50 text-orange-500 rounded-lg">
                <span class="material-symbols-outlined text-2xl animate-pulse">pending_actions</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Tenants Table -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-start">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-4 text-start text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('dashboard.tenants.table_name') }}</th>
                            <th class="px-6 py-4 text-start text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('dashboard.tenants.table_location') }}</th>
                            <th class="px-6 py-4 text-start text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('dashboard.tenants.table_status') }}</th>
                            <th class="px-6 py-4 text-end text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('dashboard.tenants.table_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($tenants->where('status', 'pending') as $tenant)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $tenant->name }}</div>
                                <div class="text-[11px] text-slate-500">ID: #{{ $tenant->id }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $tenant->city ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-orange-50 text-orange-600 border border-orange-100 uppercase">
                                    <span class="w-1.5 h-1.5 rounded-full bg-orange-600 animate-pulse"></span>
                                    {{ __('dashboard.tenants.status_pending') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-end">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('tenants.show', ['locale' => App::getLocale(), 'id' => $tenant->id]) }}" class="p-2 text-slate-400 hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                    </a>
                                    <form action="{{ route('tenants.approve', ['locale' => App::getLocale(), 'id' => $tenant->id]) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="p-2 text-emerald-400 hover:text-emerald-600 transition-colors">
                                            <span class="material-symbols-outlined text-lg">check_circle</span>
                                        </button>
                                    </form>
                                    <form action="{{ route('tenants.reject', ['locale' => App::getLocale(), 'id' => $tenant->id]) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="p-2 text-red-400 hover:text-red-600 transition-colors">
                                            <span class="material-symbols-outlined text-lg">cancel</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                <span class="material-symbols-outlined text-4xl block mb-2 opacity-20">domain_disabled</span>
                                {{ __('dashboard.tenants.no_tenants') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Verification Activity -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
            <h3 class="text-sm font-bold text-slate-900 mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">history</span>
                {{ __('dashboard.tenants.recent_activity') }}
            </h3>
            <div class="space-y-6">
                @forelse($recentVerifications as $v)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full {{ $v->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-lg">{{ $v->status === 'active' ? 'check_circle' : 'cancel' }}</span>
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <div class="text-[11px] font-bold text-slate-900 truncate">{{ $v->name }}</div>
                        <div class="text-[10px] text-slate-500 leading-tight">
                            @if($v->status === 'active')
                                {{ __('dashboard.tenants.approved_by', ['name' => $v->verifier->name ?? 'System']) }}
                            @else
                                {{ __('dashboard.tenants.rejected_by', ['name' => $v->verifier->name ?? 'System']) }}
                            @endif
                        </div>
                        <div class="text-[9px] text-slate-400 mt-1">{{ $v->verified_at ? $v->verified_at->diffForHumans() : '' }}</div>
                    </div>
                </div>
                @empty
                <p class="text-xs text-slate-400 italic text-center py-4">{{ __('dashboard.tenants.no_activity') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
