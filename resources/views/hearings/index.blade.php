@extends('layouts.app')

@section('content')
<div class="space-y-8 animate-in fade-in duration-700">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-[#1A2B4B] tracking-tight">{{ __('hearings.title') }}</h1>
            <p class="text-slate-500 font-medium mt-1">{{ __('hearings.subtitle') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('hearings.calendar', ['locale' => app()->getLocale()]) }}" class="px-5 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-sm hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-lg">calendar_month</span>
                {{ __('hearings.view_calendar') }}
            </a>
            <a href="{{ route('hearings.create', ['locale' => app()->getLocale()]) }}" class="px-5 py-3 bg-[#1A2B4B] text-white rounded-2xl font-bold text-sm hover:shadow-lg hover:shadow-blue-900/20 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">add</span>
                {{ __('hearings.add_hearing') }}
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined">event</span>
                </div>
                <div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.stats.total') }}</div>
                    <div class="text-xl font-black text-[#1A2B4B]">{{ $hearings->total() }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined">pending_actions</span>
                </div>
                <div>
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.status.scheduled') }}</div>
                    <div class="text-xl font-black text-[#1A2B4B]">{{ $hearings->where('status', \App\Enums\HearingStatus::Scheduled)->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-3xl border border-slate-100 shadow-sm">
        <form action="{{ route('hearings.index', ['locale' => app()->getLocale()]) }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <select name="status" class="bg-slate-50 border-none rounded-xl text-xs font-bold text-slate-600 focus:ring-2 focus:ring-primary/20 transition-all">
                <option value="">{{ __('hearings.filter.all_statuses') }}</option>
                @foreach(\App\Enums\HearingStatus::cases() as $status)
                    <option value="{{ $status->value }}" {{ ($filters['status'] ?? '') == $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                @endforeach
            </select>
            <select name="hearing_type" class="bg-slate-50 border-none rounded-xl text-xs font-bold text-slate-600 focus:ring-2 focus:ring-primary/20 transition-all">
                <option value="">{{ __('hearings.filter.all_types') }}</option>
                @foreach(\App\Enums\HearingType::cases() as $type)
                    <option value="{{ $type->value }}" {{ ($filters['hearing_type'] ?? '') == $type->value ? 'selected' : '' }}>{{ $type->label() }}</option>
                @endforeach
            </select>
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="bg-slate-50 border-none rounded-xl text-xs font-bold text-slate-600 focus:ring-2 focus:ring-primary/20 transition-all">
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="bg-slate-50 border-none rounded-xl text-xs font-bold text-slate-600 focus:ring-2 focus:ring-primary/20 transition-all">
            <button type="submit" class="bg-slate-100 text-[#1A2B4B] rounded-xl font-black text-xs uppercase tracking-widest hover:bg-slate-200 transition-all">
                {{ __('hearings.filter.apply') }}
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-50">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.table.date') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.table.case') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.table.type') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.table.court') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.table.status') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-end">{{ __('hearings.table.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($hearings as $hearing)
                    <tr class="hover:bg-slate-50/30 transition-all group">
                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="text-xs font-black text-[#1A2B4B]">{{ $hearing->hearing_date->format('d M Y') }}</span>
                                <span class="text-[10px] text-slate-400 font-bold">{{ $hearing->hearing_date->format('H:i') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex flex-col max-w-xs">
                                <span class="text-xs font-bold text-[#1A2B4B] truncate">{{ $hearing->legalCase->title }}</span>
                                <span class="text-[10px] text-primary font-black uppercase tracking-tighter">{{ $hearing->legalCase->client->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest border {{ $hearing->hearing_type->badgeClass() }}">
                                {{ $hearing->hearing_type->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-slate-300 text-sm">account_balance</span>
                                <span class="text-xs text-slate-600 font-medium">{{ $hearing->court ? $hearing->court->name : __('hearings.na') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest border {{ $hearing->status->badgeClass() }}">
                                {{ $hearing->status->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-end">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-all">
                                <a href="{{ route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $hearing->id]) }}" class="p-2 text-slate-400 hover:text-primary transition-all">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </a>
                                <a href="{{ route('hearings.edit', ['locale' => app()->getLocale(), 'hearing' => $hearing->id]) }}" class="p-2 text-slate-400 hover:text-amber-600 transition-all">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-20 h-20 bg-slate-50 text-slate-200 rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined text-4xl">gavel</span>
                                </div>
                                <div>
                                    <p class="text-slate-500 font-bold text-sm">{{ __('hearings.empty.title') }}</p>
                                    <p class="text-slate-400 text-xs mt-1">{{ __('hearings.empty.subtitle') }}</p>
                                </div>
                                <a href="{{ route('hearings.create', ['locale' => app()->getLocale()]) }}" class="mt-2 px-6 py-2.5 bg-[#1A2B4B] text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:shadow-lg transition-all">
                                    {{ __('hearings.add_hearing') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-50">
            {{ $hearings->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
