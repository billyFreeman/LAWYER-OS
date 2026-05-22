@extends('layouts.app')

@section('content')
<div class="p-4 md:p-8 max-w-7xl mx-auto w-full">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-h1 text-primary mb-2 uppercase tracking-tight">{{ __('clients.title') }}</h1>
            <p class="text-slate-500 font-medium text-sm">{{ __('clients.subtitle') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="flex items-center gap-2 bg-white border border-slate-200 px-4 py-2 rounded-xl text-sm font-bold text-primary hover:bg-slate-50 transition-all shadow-sm">
                <span class="material-symbols-outlined text-sm">file_download</span>
                {{ __('dashboard.clients.export' ?? 'Export') }}
            </button>
            <button onclick="document.getElementById('addClientModal').classList.remove('hidden')" class="flex items-center gap-2 bg-[#00695C] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:shadow-lg hover:shadow-emerald-600/20 transition-all uppercase tracking-widest">
                <span class="material-symbols-outlined text-sm">qr_code_scanner</span>
                {{ __('clients.add_new') }}
            </button>
            <button onclick="document.getElementById('manualClientModal').classList.remove('hidden')" class="flex items-center gap-2 bg-[#1A2B4B] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:shadow-lg hover:shadow-primary/20 transition-all uppercase tracking-widest">
                <span class="material-symbols-outlined text-sm">person_add</span>
                {{ __('clients.add_manual') }}
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between mb-2 relative z-10">
                <span class="text-slate-400 text-[10px] font-black uppercase tracking-widest">{{ __('dashboard.clients.total_clients' ?? 'TOTAL CLIENTS') }}</span>
                <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">groups</span>
                </div>
            </div>
            <div class="text-3xl font-black text-[#1A2B4B] relative z-10">{{ $clients->total() }}</div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start">
                <thead class="bg-slate-50/50 border-b border-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-[11px] font-black text-slate-400 uppercase tracking-widest text-start">{{ __('clients.table.name') }}</th>
                        <th class="px-6 py-4 text-[11px] font-black text-slate-400 uppercase tracking-widest text-start">{{ __('clients.form.type') }}</th>
                        <th class="px-6 py-4 text-[11px] font-black text-slate-400 uppercase tracking-widest text-start">{{ __('clients.table.contact') }}</th>
                        <th class="px-6 py-4 text-[11px] font-black text-slate-400 uppercase tracking-widest text-start">{{ __('clients.table.status') }}</th>
                        <th class="px-6 py-4 text-[11px] font-black text-slate-400 uppercase tracking-widest text-end">{{ __('clients.table.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($clients as $client)
                    <tr class="hover:bg-slate-50/30 transition-colors group cursor-pointer" onclick="window.location.href='/{{ App::getLocale() }}/clients/{{ $client->id }}'">
                        <!-- Name -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center font-bold text-sm flex-shrink-0 group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                                    {{ $client->initials() }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-[#1A2B4B] group-hover:text-primary transition-colors">{{ $client->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">ID: #{{ str_pad($client->id, 5, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Type -->
                        <td class="px-6 py-4">
                            <span class="text-xs font-bold text-slate-600 bg-slate-100 px-2 py-1 rounded-md uppercase tracking-wider">{{ __('clients.form.' . $client->type->value) }}</span>
                        </td>

                        <!-- Contact -->
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-[#1A2B4B]">{{ $client->email }}</div>
                            <div class="text-[10px] text-slate-400 font-bold tracking-wider mt-0.5">{{ $client->phone ?? '—' }}</div>
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4">
                            @php $color = $client->statusColor(); @endphp
                            <span class="px-3 py-1 rounded-full bg-{{ $color }}-50 text-{{ $color }}-700 border border-{{ $color }}-100 text-[10px] font-black uppercase tracking-widest">
                                {{ __('clients.form.' . $client->status) }}
                            </span>
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-6 py-4 text-end relative" onclick="event.stopPropagation()">
                            <div x-data="{ open: false }" @click.away="open = false" class="inline-block">
                                <button @click="open = !open" class="w-9 h-9 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center hover:bg-primary/10 hover:text-primary transition-all">
                                    <span class="material-symbols-outlined">more_vert</span>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     class="absolute right-6 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 z-50 py-2 text-start">
                                    <a href="/{{ App::getLocale() }}/clients/{{ $client->id }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                        {{ __('dashboard.view' ?? 'View Profile') }}
                                    </a>
                                    <a href="/{{ App::getLocale() }}/clients/{{ $client->id }}/edit" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                        {{ __('clients.form.edit_title') }}
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                <span class="material-symbols-outlined text-4xl">person_off</span>
                            </div>
                            <h3 class="text-slate-400 font-black uppercase tracking-widest text-sm">{{ __('clients.empty.title') }}</h3>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($clients->hasPages())
        <div class="px-6 py-4 bg-slate-50/30 border-t border-slate-50">
            {{ $clients->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add Client Modal -->
<div id="addClientModal" class="hidden fixed inset-0 z-[100] flex items-start py-4 md:py-8 justify-center p-1 bg-[#1A2B4B]/40 backdrop-blur-sm overflow-y-auto">
    <style>
        .custom-livewire-wrapper > div {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-height: 0;
        }
    </style>
    <div class="relative bg-white rounded-3xl w-[98vw] max-w-[1800px] h-[96vh] min-h-[850px] shadow-2xl flex flex-col overflow-hidden animate-in fade-in zoom-in duration-300">
        <div class="p-3 md:p-4 border-b border-slate-50 flex items-center justify-between bg-slate-50/30 flex-shrink-0" dir="rtl">
            <h3 class="text-xs md:text-sm font-black text-[#1A2B4B] uppercase tracking-wider flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-500 animate-pulse">verified_user</span>
                منصة التحقق الرقمي واستيراد بيانات العملاء بالذكاء الاصطناعي (LexMorocco LegalOS AI KYC Hub)
            </h3>
            <button type="button" onclick="document.getElementById('addClientModal').classList.add('hidden')" class="text-slate-400 hover:text-red-500 transition-colors flex items-center justify-center">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="flex-1 min-h-0 flex flex-col overflow-hidden custom-livewire-wrapper">
            @livewire('c-r-m.client-form')
        </div>
    </div>
</div>

<!-- Manual Client Modal -->
<div id="manualClientModal" class="hidden fixed inset-0 z-[100] flex items-start py-4 md:py-8 justify-center p-1 bg-[#1A2B4B]/40 backdrop-blur-sm overflow-y-auto">
    <style>
        .custom-livewire-wrapper > div {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-height: 0;
        }
    </style>
    <div class="relative bg-white rounded-3xl w-[98vw] max-w-[1800px] h-[96vh] min-h-[850px] shadow-2xl flex flex-col overflow-hidden animate-in fade-in zoom-in duration-300">
        <div class="p-3 md:p-4 border-b border-slate-50 flex items-center justify-between bg-slate-50/30 flex-shrink-0" dir="rtl">
            <h3 class="text-xs md:text-sm font-black text-[#1A2B4B] uppercase tracking-wider flex items-center gap-2">
                <span class="material-symbols-outlined text-indigo-500 animate-pulse">person_add</span>
                تسجيل الموكل وتأكيد البيانات يدوياً (LexMorocco LegalOS CRM Manual Intake)
            </h3>
            <button type="button" onclick="document.getElementById('manualClientModal').classList.add('hidden')" class="text-slate-400 hover:text-red-500 transition-colors flex items-center justify-center">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="flex-1 min-h-0 flex flex-col overflow-hidden custom-livewire-wrapper">
            @livewire('c-r-m.client-form', ['isManual' => true])
        </div>
    </div>
</div>

@endsection
