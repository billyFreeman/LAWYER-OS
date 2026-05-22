@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-8 max-w-5xl mx-auto w-full">
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('tenants.index', ['locale' => App::getLocale()]) }}" class="p-2 hover:bg-white rounded-full transition-colors text-slate-400 hover:text-primary border border-transparent hover:border-slate-200">
            <span class="material-symbols-outlined rtl:rotate-180">arrow_back</span>
        </a>
        <div>
            <h1 class="font-h1 text-primary mb-1">{{ __('dashboard.tenants.show_title') }}</h1>
            <p class="text-slate-500 font-body-sm">{{ __('dashboard.tenants.show_subtitle') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8">
                    @if($tenant->status === 'approved')
                        <div class="text-emerald-500 flex flex-col items-center opacity-20">
                            <span class="material-symbols-outlined text-8xl">verified</span>
                        </div>
                    @endif
                </div>

                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-16 h-16 rounded-xl bg-slate-100 flex items-center justify-center text-primary text-3xl font-black">
                            {{ substr($tenant->name, 0, 1) }}
                        </div>
                        <div>
                            <h2 class="text-2xl font-black text-slate-900">{{ $tenant->name }}</h2>
                            <p class="text-slate-500 flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">location_on</span>
                                {{ $tenant->city ?? __('dashboard.tenants.table_location') . ' n/a' }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">{{ __('dashboard.tenants.bar_number') }}</label>
                            <div class="text-lg font-mono text-slate-700 bg-slate-50 px-3 py-2 rounded border border-slate-100">
                                {{ $tenant->bar_number ?? 'NOT PROVIDED' }}
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">{{ __('dashboard.tenants.verification_status') }}</label>
                            <div class="mt-2">
                                @if($tenant->status === 'approved')
                                    <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">{{ __('dashboard.tenants.status_verified') }}</span>
                                @elseif($tenant->status === 'rejected')
                                    <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-100">{{ __('dashboard.tenants.status_rejected') }}</span>
                                @else
                                    <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-orange-50 text-orange-600 border border-orange-100">{{ __('dashboard.tenants.status_pending') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($tenant->status === 'pending')
                    <div class="mt-12 flex gap-4">
                        <form action="{{ route('tenants.approve', ['locale' => App::getLocale(), 'id' => $tenant->id]) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full h-12 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 transition-all flex items-center justify-center gap-2 shadow-lg shadow-emerald-200 active:scale-95">
                                <span class="material-symbols-outlined">verified_user</span>
                                {{ __('dashboard.tenants.approve_button') }}
                            </button>
                        </form>
                        <form action="{{ route('tenants.reject', ['locale' => App::getLocale(), 'id' => $tenant->id]) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full h-12 bg-white border border-red-200 text-red-600 font-bold rounded-lg hover:bg-red-50 transition-all flex items-center justify-center gap-2 active:scale-95">
                                <span class="material-symbols-outlined">block</span>
                                {{ __('dashboard.tenants.reject_button') }}
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Audit Trail -->
            <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-400">history</span>
                    {{ __('dashboard.tenants.audit_trail') }}
                </h3>
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-2 h-2 rounded-full bg-slate-300 mt-2"></div>
                        <div>
                            <div class="text-sm font-bold text-slate-700">{{ __('dashboard.tenants.registered_at') }}</div>
                            <div class="text-xs text-slate-400">{{ $tenant->created_at->format('F d, Y \a\t H:i') }}</div>
                        </div>
                    </div>
                    @if($tenant->verified_at)
                    <div class="flex items-start gap-4">
                        <div class="w-2 h-2 rounded-full {{ $tenant->status === 'approved' ? 'bg-emerald-500' : 'bg-red-500' }} mt-2"></div>
                        <div>
                            <div class="text-sm font-bold text-slate-700">{{ __('dashboard.tenants.decision_at', ['status' => strtoupper($tenant->status)]) }}</div>
                            <div class="text-xs text-slate-400">By Super Admin: {{ $tenant->verifier->name ?? 'System' }} on {{ $tenant->verified_at->format('F d, Y \a\t H:i') }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <div class="bg-[#1A2B4B] rounded-xl p-6 text-white shadow-lg shadow-blue-900/20">
                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">{{ __('dashboard.tenants.composition') }}</h4>
                <div class="flex items-center gap-4 mb-6">
                    <div class="text-3xl font-black">{{ $tenant->users->count() }}</div>
                    <div class="text-xs text-slate-400 leading-tight">{{ __('dashboard.tenants.total_users') }}</div>
                </div>
                <div class="space-y-3">
                    @foreach($tenant->users as $user)
                    <div class="flex items-center gap-3 p-2 bg-white/5 rounded-lg border border-white/5">
                        <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-[10px] font-bold">
                            {{ substr($user->name, 0, 2) }}
                        </div>
                        <div class="flex-1 overflow-hidden">
                            <div class="text-[11px] font-bold truncate">{{ $user->name }}</div>
                            <div class="text-[9px] text-slate-400">{{ strtoupper($user->role) }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
