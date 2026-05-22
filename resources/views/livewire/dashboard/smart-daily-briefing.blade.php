<div class="space-y-6" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    {{-- 🌅 Morning Greeting & Quick Stats --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-[#1A2B4B] via-[#23385e] to-[#0f1b31] rounded-3xl p-8 shadow-2xl border border-white/5">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">
                    {{ __('briefing.greeting', ['name' => auth()->user()->name]) }}
                </h1>
                <p class="text-slate-400 mt-1 font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                @if(isset($briefing->delivery_status) && $briefing->delivery_status === \App\Enums\BriefingDeliveryStatus::Pending->value)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-500/20 text-blue-200 border border-blue-500/30 animate-pulse backdrop-blur-sm">
                        <span class="material-symbols-outlined text-[14px] animate-spin">sync</span>
                        Briefing Refreshing...
                    </span>
                @endif
                
                <button wire:click="refreshBriefing" wire:loading.attr="disabled"
                        class="flex items-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 disabled:opacity-50 transition-all rounded-xl text-white text-sm font-semibold border border-white/10 backdrop-blur-md">
                    <span class="material-symbols-outlined text-[20px] {{ $isLoading ? 'animate-spin' : '' }}" wire:loading.class="animate-spin" wire:target="refreshBriefing">refresh</span>
                    <span wire:loading.remove wire:target="refreshBriefing">{{ __('briefing.actions.refresh') }}</span>
                    <span wire:loading wire:target="refreshBriefing">Queuing...</span>
                </button>
            </div>
        </div>

        {{-- 📊 Quick KPI Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
            @php
                $summary = $briefing->priority_summary ?? [];
            @endphp
            <div class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-2xl p-4 transition-all hover:bg-white/10">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">{{ __('briefing.stats.hearings') }}</p>
                <p class="text-2xl font-black text-white mt-1">{{ count($briefing->payload['hearings'] ?? []) }}</p>
            </div>
            <div class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-2xl p-4 transition-all hover:bg-white/10">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">{{ __('briefing.stats.tasks') }}</p>
                <p class="text-2xl font-black text-white mt-1">{{ count($briefing->payload['tasks'] ?? []) }}</p>
            </div>
            <div class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-2xl p-4 transition-all hover:bg-white/10">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider text-red-400">{{ __('briefing.priority.critical') }}</p>
                <p class="text-2xl font-black text-red-500 mt-1">{{ $summary['critical'] ?? 0 }}</p>
            </div>
            <div class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-2xl p-4 transition-all hover:bg-white/10">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider text-amber-400">{{ __('briefing.priority.high') }}</p>
                <p class="text-2xl font-black text-amber-500 mt-1">{{ $summary['high'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- 🚨 Urgent Alerts Panel --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-extrabold text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-500">campaign</span>
                        {{ __('briefing.sections.urgent_alerts') }}
                    </h2>
                    <div class="flex items-center gap-1 bg-white p-1 rounded-xl border border-slate-200 shadow-sm">
                        @foreach(['all', 'critical', 'high', 'medium'] as $filter)
                            <button wire:click="setFilter('{{ $filter }}')" 
                                    class="px-3 py-1 rounded-lg text-[11px] font-bold uppercase tracking-tight transition-all {{ $activeFilter === $filter ? 'bg-[#1A2B4B] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50' }}">
                                {{ __("briefing.filters.$filter") }}
                            </button>
                        @endforeach
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($this->filtered_alerts as $alert)
                            <div class="flex gap-4 p-4 rounded-2xl border transition-all hover:shadow-md {{ \App\Enums\BriefingPriority::from($alert['priority'])->badgeClass() }}">
                                <div class="flex-shrink-0">
                                    <span class="material-symbols-outlined text-[24px]">
                                        {{ \App\Enums\BriefingPriority::from($alert['priority'])->icon() }}
                                    </span>
                                </div>
                                <div class="flex-grow">
                                    <h3 class="font-bold text-sm leading-tight">{{ $alert['title'] }}</h3>
                                    <p class="text-xs mt-1 opacity-80">{{ $alert['message'] }}</p>
                                </div>
                                <div class="flex-shrink-0 self-center">
                                    <a href="{{ $alert['action_url'] }}" class="flex items-center justify-center w-8 h-8 rounded-full bg-black/5 hover:bg-black/10 transition-all">
                                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                    <span class="material-symbols-outlined text-[32px]">task_alt</span>
                                </div>
                                <p class="text-slate-500 font-bold">{{ __('briefing.messages.no_alerts') }}</p>
                                <p class="text-slate-400 text-xs mt-1">{{ __('briefing.messages.operational_clear') }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 🗓️ Today's Schedule & Timeline --}}
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="font-extrabold text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-indigo-500">event_note</span>
                        {{ __('briefing.sections.today_schedule') }}
                    </h2>
                </div>
                <div class="p-6">
                    <div class="relative space-y-6">
                        @php $hearings = $briefing->payload['hearings'] ?? []; @endphp
                        @forelse($hearings as $hearing)
                            <div class="relative flex gap-4">
                                @if(!$loop->last) <div class="absolute top-8 left-4 -ml-px w-0.5 h-full bg-slate-100"></div> @endif
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center relative z-10">
                                    <span class="material-symbols-outlined text-[18px] text-indigo-600">gavel</span>
                                </div>
                                <div class="flex-grow pt-0.5">
                                    <div class="flex justify-between">
                                        <h4 class="font-bold text-sm text-slate-800">{{ $hearing['case_title'] }}</h4>
                                        <span class="text-xs font-black text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-lg">{{ $hearing['time'] }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">location_on</span>
                                        {{ $hearing['court'] }} — {{ $hearing['room'] }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-slate-400 text-sm py-4">{{ __('briefing.messages.no_hearings_today') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- 💰 Financial & Operational Sidebar --}}
        <div class="space-y-6">
            {{-- Financial Snapshot Card --}}
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">{{ __('briefing.sections.financial') }}</h3>
                
                <div class="space-y-4">
                    <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100">
                        <div class="flex justify-between items-center">
                            <span class="text-emerald-700 text-xs font-bold">{{ __('briefing.financial.monthly_revenue') }}</span>
                            <span class="material-symbols-outlined text-emerald-500 text-[18px]">trending_up</span>
                        </div>
                        <p class="text-xl font-black text-emerald-900 mt-1">
                            {{ number_format($briefing->payload['financial']['monthly_revenue'] ?? 0, 2) }} <span class="text-[10px] font-bold">DH</span>
                        </p>
                    </div>

                    <div class="p-4 bg-amber-50 rounded-2xl border border-amber-100">
                        <div class="flex justify-between items-center">
                            <span class="text-amber-700 text-xs font-bold">{{ __('briefing.financial.recoverables') }}</span>
                            <span class="material-symbols-outlined text-amber-500 text-[18px]">payments</span>
                        </div>
                        <p class="text-xl font-black text-amber-900 mt-1">
                            {{ number_format($briefing->payload['financial']['unpaid_recoverables_amount'] ?? 0, 2) }} <span class="text-[10px] font-bold">DH</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Pending Tasks Mini-Widget --}}
            <div class="bg-[#1A2B4B] rounded-3xl shadow-xl p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">{{ __('briefing.sections.tasks') }}</h3>
                    <a href="{{ route('tasks.index', ['locale' => app()->getLocale()]) }}" class="text-[10px] font-bold uppercase hover:text-amber-400 transition-all">{{ __('briefing.actions.view_all') }}</a>
                </div>

                <div class="space-y-3">
                    @forelse($briefing->payload['tasks'] ?? [] as $task)
                        <div class="flex items-center gap-3 p-3 bg-white/5 rounded-2xl border border-white/5">
                            <div class="w-2 h-2 rounded-full {{ $task['priority'] === 'high' ? 'bg-red-500' : 'bg-blue-500' }}"></div>
                            <div class="flex-grow">
                                <p class="text-xs font-bold truncate">{{ $task['title'] }}</p>
                                <p class="text-[10px] text-slate-500 mt-0.5">{{ $task['due_date'] }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-slate-500 text-xs py-4">{{ __('briefing.messages.no_tasks') }}</p>
                    @endforelse
                </div>
            </div>

            {{-- Signature Requests Tracker --}}
            @if(count($briefing->payload['signatures'] ?? []) > 0)
                <div class="bg-indigo-50 rounded-3xl p-6 border border-indigo-100">
                    <h3 class="text-xs font-black text-indigo-700 uppercase tracking-widest mb-4">{{ __('briefing.sections.signatures') }}</h3>
                    <div class="space-y-2">
                        @foreach($briefing->payload['signatures'] as $sig)
                            <div class="flex items-center justify-between text-xs font-bold text-indigo-900">
                                <span class="truncate max-w-[150px]">{{ $sig['document_name'] }}</span>
                                <span class="text-red-500 text-[10px] uppercase">{{ __('briefing.alerts.expires_soon') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
