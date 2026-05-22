@extends('layouts.app')

@section('content')
<div class="p-8 max-w-7xl mx-auto w-full">
    <div class="mb-8">
        <h1 class="font-h1 text-primary mb-2">{{ __('dashboard.welcome_title') }}</h1>
        <p class="text-slate-500 font-body-sm">{{ __('dashboard.welcome_message', ['name' => Auth::user()?->name ?? __('dashboard.maitre_alami')]) }}</p>
    </div>

    {{-- 🧠 Smart Daily Briefing Engine --}}
    <div class="mb-10">
        @livewire('dashboard.smart-daily-briefing')
    </div>
    
    <!-- KPI Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Clients -->
        <div class="bg-white p-5 border border-slate-200 rounded-xl hover:shadow-sm transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                    <span class="material-symbols-outlined">group</span>
                </div>
                <span class="text-xs font-semibold text-emerald-600">{{ $totalClientsCount }} {{ __('dashboard.total') }}</span>
            </div>
            <div class="text-2xl font-bold text-slate-900">{{ $totalClientsCount }}</div>
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mt-1">{{ __('dashboard.menu.client_crm') }}</div>
        </div>

        <!-- Pending Tasks -->
        <div class="bg-white p-5 border border-slate-200 rounded-xl hover:shadow-sm transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-orange-50 text-orange-500 rounded-lg">
                    <span class="material-symbols-outlined">assignment_late</span>
                </div>
                @if(($tasksStats->overdue ?? 0) > 0)
                    <span class="text-xs font-semibold text-red-600 animate-pulse">{{ __('dashboard.kpi.overdue', ['count' => $tasksStats->overdue]) }}</span>
                @else
                    <span class="text-xs font-semibold text-orange-500">{{ __('dashboard.active') }}</span>
                @endif
            </div>
            <div class="text-2xl font-bold text-slate-900">{{ (int)(($tasksStats->pending ?? 0) + ($tasksStats->in_progress ?? 0)) }}</div>
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mt-1">{{ __('dashboard.kpi.pending_tasks') }}</div>
        </div>

        <!-- Active Cases -->
        <div class="bg-white p-5 border border-slate-200 rounded-xl hover:shadow-sm transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-red-50 text-red-600 rounded-lg">
                    <span class="material-symbols-outlined">gavel</span>
                </div>
                <span class="text-xs font-semibold text-red-600">{{ $casesStats->open }} {{ __('dashboard.status.active') }}</span>
            </div>
            <div class="text-2xl font-bold text-slate-900">{{ $casesStats->open }}</div>
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mt-1">{{ __('dashboard.kpi.active_cases') }}</div>
        </div>

        <!-- Next Action Card (Dark Blue Bento) -->
        <div class="bg-[#1A2B4B] p-5 rounded-xl shadow-lg relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-2 bg-white/10 text-white rounded-lg">
                        <span class="material-symbols-outlined">event_repeat</span>
                    </div>
                    <span class="text-xs font-semibold text-emerald-400">{{ __('dashboard.upcoming') }}</span>
                </div>
                @php
                    $nextTask = $upcomingTasks->first();
                @endphp
                <div class="text-lg font-bold text-white truncate">{{ $nextTask ? $nextTask->title : __('dashboard.all_caught_up') }}</div>
                <div class="text-xs font-medium text-slate-300 mt-1">
                    @if($nextTask && $nextTask->due_date)
                        @if($nextTask->due_date->isToday())
                            {{ __('dashboard.due_today_at', ['time' => $nextTask->due_date->format('H:i')]) }}
                        @else
                            {{ __('dashboard.due_diff', ['diff' => $nextTask->due_date->diffForHumans()]) }}
                        @endif
                    @else
                        {{ __('dashboard.no_deadlines') }}
                    @endif
                </div>
            </div>
            <div class="absolute -end-4 -bottom-4 opacity-10 text-white">
                <span class="material-symbols-outlined text-8xl">account_balance</span>
            </div>
        </div>
    </div>
    
    <!-- Main Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Recent Activity Table -->
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-h2 text-primary flex items-center gap-2 text-lg">
                        <span class="material-symbols-outlined">history</span>
                        {{ __('dashboard.recent_activity') }}
                    </h3>
                    <button class="text-sm font-semibold text-[#1A2B4B] hover:underline">{{ __('dashboard.view_all') }}</button>
                </div>
                <div class="p-0">
                    <table class="w-full text-start">
                        <tbody class="divide-y divide-slate-50">
                            @foreach($recentActivities as $activity)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                                            <span class="material-symbols-outlined">
                                                @if($activity->subject_type === \App\Models\LegalCase::class) gavel 
                                                @elseif($activity->subject_type === \App\Models\Task::class) assignment 
                                                @elseif($activity->subject_type === \App\Models\Client::class) person
                                                @else history @endif
                                            </span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-900">
                                                {{ $activity->user?->name ?? __('dashboard.system') }} {{ $activity->label }}
                                            </div>
                                            <div class="text-xs text-slate-500 truncate max-w-[280px]">{{ $activity->subject?->title ?? $activity->subject?->name ?? __('hearings.na') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-end">
                                    <span class="text-xs text-slate-400">{{ $activity->created_at->diffForHumans() }}</span>
                                </td>
                            </tr>
                            @endforeach
                            @if($recentActivities->isEmpty())
                            <tr>
                                <td colspan="2" class="px-6 py-12 text-center text-slate-400">
                                    <span class="material-symbols-outlined text-4xl block mb-2 opacity-20">history_toggle_off</span>
                                    {{ __('dashboard.no_activity') }}
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Quick Action Banner -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('cases.index', ['locale' => App::getLocale()]) }}" class="bg-white border border-slate-200 p-6 rounded-xl flex flex-col items-center justify-center gap-3 hover:border-primary hover:bg-slate-50 transition-all group shadow-sm">
                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 group-hover:bg-primary group-hover:text-white transition-colors shadow-inner">
                        <span class="material-symbols-outlined text-2xl">add_box</span>
                    </div>
                    <span class="font-bold text-slate-900">{{ __('dashboard.quick_actions.new_case_file') }}</span>
                </a>
                <a href="{{ route('tasks.index', ['locale' => App::getLocale()]) }}" class="bg-white border border-slate-200 p-6 rounded-xl flex flex-col items-center justify-center gap-3 hover:border-primary hover:bg-slate-50 transition-all group shadow-sm">
                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 group-hover:bg-primary group-hover:text-white transition-colors shadow-inner">
                        <span class="material-symbols-outlined text-2xl">note_add</span>
                    </div>
                    <span class="font-bold text-slate-900">{{ __('dashboard.create_task') }}</span>
                </a>
                <a href="{{ route('documents.workspace', ['locale' => App::getLocale()]) }}" class="bg-white border border-slate-200 p-6 rounded-xl flex flex-col items-center justify-center gap-3 hover:border-primary hover:bg-slate-50 transition-all group shadow-sm">
                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 group-hover:bg-primary group-hover:text-white transition-colors shadow-inner">
                        <span class="material-symbols-outlined text-2xl">edit_document</span>
                    </div>
                    <span class="font-bold text-slate-900">{{ __('dashboard.quick_actions.e_signature') }}</span>
                </a>
            </div>
        </div>
        
        <!-- Right Column -->
        <div class="space-y-8">
            <!-- 🤖 AI Enterprise Insights & Monitors -->
            <div class="space-y-4">
                @livewire('dashboard.ai-insights-widget')
                @livewire('dashboard.ai-monitor-widget')
            </div>

            <!-- ⚖️ Litigation Command Center Quick Access -->
            <div class="space-y-6">
                {{-- Launch Button --}}
                <a href="{{ route('calendar.index', ['locale' => App::getLocale()]) }}" 
                   class="flex items-center justify-between w-full p-4 bg-[#1A2B4B] rounded-xl shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all group overflow-hidden relative">
                    <div class="relative z-10">
                        <div class="text-white font-black text-sm mb-1 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-amber-400">rocket_launch</span>
                            {{ __('calendar.page_title') }}
                        </div>
                        <div class="text-white/60 text-[10px] uppercase font-bold tracking-widest">{{ __('dashboard.open_command_center') ?? 'Launch Control →' }}</div>
                    </div>
                    <div class="absolute -end-6 -bottom-6 opacity-10 text-white group-hover:rotate-12 transition-transform">
                        <span class="material-symbols-outlined text-7xl">calendar_month</span>
                    </div>
                </a>

                {{-- Today's Court Schedule (Smart Grouping) --}}
                @livewire('calendar.court-day-widget')

                {{-- Activity Density Heatmap --}}
                @livewire('calendar.calendar-heatmap-widget')
            </div>

            @livewire('dashboard.upcoming-hearings-widget')

            <!-- Case Status Distribution -->
            <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                <h3 class="font-h2 text-primary text-lg mb-6">{{ __('dashboard.case_status.title') }}</h3>
                <div class="space-y-5">
                    <div>
                        <div class="flex justify-between text-xs font-bold mb-2">
                            <span class="text-slate-600">{{ __('cases.stats.open') }}</span>
                            <span class="text-slate-400">{{ $caseStatusDistribution['open'] }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-primary h-full transition-all duration-700 ease-out shadow-sm" style="width: {{ $caseStatusDistribution['open'] }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs font-bold mb-2">
                            <span class="text-slate-600">{{ __('cases.stats.closed') }}</span>
                            <span class="text-slate-400">{{ $caseStatusDistribution['closed'] }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-slate-300 h-full transition-all duration-700 ease-out shadow-sm" style="width: {{ $caseStatusDistribution['closed'] }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-50">
                    <div class="flex justify-around text-center">
                        <div>
                            <div class="text-sm font-bold text-slate-900">{{ $casesStats->total }}</div>
                            <div class="text-[10px] text-slate-400 uppercase font-bold tracking-widest">{{ __('dashboard.total') }}</div>
                        </div>
                        <div class="w-px bg-slate-100"></div>
                        <div>
                            <div class="text-sm font-bold text-emerald-600">{{ $casesStats->open }}</div>
                            <div class="text-[10px] text-slate-400 uppercase font-bold tracking-widest">{{ __('dashboard.active') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
