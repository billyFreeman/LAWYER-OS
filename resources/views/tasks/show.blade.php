@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 sm:p-8 w-full max-w-5xl mx-auto">
    
    <!-- Top Navigation -->
    <div class="mb-6">
        <a href="{{ route('tasks.index', ['locale' => App::getLocale()]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-primary transition-colors group">
            <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform rtl:rotate-180">arrow_back</span>
            {{ __('tasks.back_to_list') }}
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
    <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 shadow-sm">
        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
        <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Header Section -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6 flex flex-col sm:flex-row sm:items-start justify-between gap-6 p-6 sm:p-8">
        <div>
            <div class="flex items-center gap-3 mb-2 flex-wrap">
                <h1 class="font-h1 text-2xl text-primary">{{ $task->title }}</h1>
                <div class="flex items-center gap-2">
                    @php
                        $statusColor = match($task->status) {
                            'pending' => 'bg-slate-100 text-slate-600 border-slate-200',
                            'in_progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'overdue' => 'bg-red-50 text-red-700 border-red-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                        
                        $priorityColor = match($task->priority) {
                            'high' => 'bg-red-50 text-red-700 border-red-200',
                            'medium' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'low' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            default => 'bg-slate-50 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <span class="px-2.5 py-1 rounded-full border text-[10px] font-bold uppercase {{ $statusColor }}">
                        {{ __('tasks.status.' . $task->status) }}
                    </span>
                    <span class="px-2.5 py-1 rounded-full border text-[10px] font-bold uppercase {{ $priorityColor }}">
                        {{ __('tasks.priority.' . $task->priority) }}
                    </span>
                </div>
            </div>
            <p class="text-slate-500 text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px]">tag</span>
                Task #{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}
            </p>
        </div>
        
        <div class="flex items-center gap-3 shrink-0">
            <a href="/{{ App::getLocale() }}/tasks/{{ $task->id }}/edit" class="flex items-center gap-2 bg-white text-slate-600 border border-slate-200 px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:bg-slate-50 transition-all">
                <span class="material-symbols-outlined text-sm">edit</span>
                {{ __('tasks.edit_title') }}
            </a>
            @if($task->status !== 'completed')
            <form action="{{ route('tasks.complete', ['locale' => App::getLocale(), 'task' => $task->id]) }}" method="POST" class="inline" onsubmit="this.querySelector('button').disabled = true; this.querySelector('button').innerHTML = '<span class=\'material-symbols-outlined text-sm animate-spin\'>sync</span> ...';">
                @csrf
                @method('PATCH')
                <button type="submit" class="flex items-center gap-2 bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:opacity-95 transition-all">
                    <span class="material-symbols-outlined text-sm">check_circle</span>
                    {{ __('tasks.mark_completed') }}
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Task Info -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Description Card -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-400">description</span>
                    {{ __('tasks.description') }}
                </h2>
                <div class="text-slate-600 text-sm leading-relaxed whitespace-pre-line">
                    {{ $task->description ?: __('tasks.no_description') }}
                </div>
            </div>

            <!-- Details Card -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-400">info</span>
                    {{ __('tasks.view_subtitle') }}
                </h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8">
                    
                    <!-- Case -->
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">{{ __('tasks.table.case') }}</div>
                        @if($task->legalCase)
                        <a href="#" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                            <span class="material-symbols-outlined text-[16px]">folder_open</span>
                            {{ $task->legalCase->title }}
                        </a>
                        @else
                        <span class="text-sm text-slate-400">—</span>
                        @endif
                    </div>

                    <!-- Due Date -->
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">{{ __('tasks.table.due_date') }}</div>
                        @if($task->due_date)
                            @php
                                $isOverdue = $task->due_date->isPast() && $task->status !== 'completed';
                                $dateColor = $isOverdue ? 'text-red-600' : 'text-slate-700';
                            @endphp
                            <div class="flex items-center gap-1.5 text-sm font-medium {{ $task->status === 'completed' ? 'text-slate-400 line-through' : $dateColor }}">
                                <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                {{ $task->due_date->format('M d, Y \a\t g:i A') }}
                            </div>
                        @else
                            <span class="text-sm text-slate-400">—</span>
                        @endif
                    </div>

                    <!-- Assigned To -->
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">{{ __('tasks.table.assigned_to') }}</div>
                        @if($task->assignee)
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center text-[10px] font-bold text-white shadow-inner">
                                {{ strtoupper(substr($task->assignee->name, 0, 2)) }}
                            </div>
                            <span class="text-sm font-medium text-slate-700">{{ $task->assignee->name }}</span>
                        </div>
                        @else
                        <span class="text-sm text-slate-400">{{ __('tasks.unassigned') }}</span>
                        @endif
                    </div>

                    <!-- Created By -->
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">{{ __('tasks.created_by') }}</div>
                        @if($task->assigner)
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600 shadow-inner">
                                {{ strtoupper(substr($task->assigner->name, 0, 2)) }}
                            </div>
                            <span class="text-sm font-medium text-slate-600">{{ $task->assigner->name }}</span>
                            <span class="text-xs text-slate-400">({{ $task->created_at->format('M d, Y') }})</span>
                        </div>
                        @else
                        <span class="text-sm text-slate-400">—</span>
                        @endif
                    </div>

                </div>
            </div>

        </div>

        <!-- Right Column: Activity Timeline -->
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-6 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-400">history</span>
                    {{ __('tasks.activity_timeline') }}
                </h2>
                
                @if($task->activities && $task->activities->count() > 0)
                <div class="relative">
                    <!-- Timeline Line -->
                    <div class="absolute top-0 bottom-0 left-[15px] w-px bg-slate-200"></div>

                    <div class="space-y-6">
                        @foreach($task->activities as $activity)
                            @php
                                $icon = match($activity->action) {
                                    'created' => ['icon' => 'add_task', 'bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'text' => 'text-blue-600'],
                                    'updated' => ['icon' => 'edit', 'bg' => 'bg-slate-50', 'border' => 'border-slate-200', 'text' => 'text-slate-500'],
                                    'status_changed' => ['icon' => 'autorenew', 'bg' => 'bg-amber-50', 'border' => 'border-amber-200', 'text' => 'text-amber-600'],
                                    'deleted' => ['icon' => 'delete', 'bg' => 'bg-red-50', 'border' => 'border-red-200', 'text' => 'text-red-600'],
                                    default => ['icon' => 'history', 'bg' => 'bg-slate-50', 'border' => 'border-slate-200', 'text' => 'text-slate-500'],
                                };
                            @endphp
                            
                            <div class="relative flex gap-4">
                                <div class="w-8 h-8 rounded-full {{ $icon['bg'] }} border {{ $icon['border'] }} flex items-center justify-center shrink-0 z-10">
                                    <span class="material-symbols-outlined text-[14px] {{ $icon['text'] }}">{{ $icon['icon'] }}</span>
                                </div>
                                <div class="pt-1.5 flex-1">
                                    <p class="text-sm text-slate-700">
                                        <span class="font-bold">{{ $activity->user ? $activity->user->name : 'System' }}</span>
                                        {{ $activity->label }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-0.5" title="{{ $activity->created_at->format('M d, Y H:i') }}">
                                        {{ $activity->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @else
                <!-- Empty State -->
                <div class="py-8 text-center flex flex-col items-center">
                    <span class="material-symbols-outlined text-4xl text-slate-200 mb-2">history_toggle_off</span>
                    <p class="text-sm text-slate-400 italic">{{ __('tasks.no_activity') }}</p>
                </div>
                @endif

            </div>

        </div>

    </div>

</div>
@endsection
