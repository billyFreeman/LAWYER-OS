@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-8 max-w-7xl mx-auto w-full">
    
    @if(session('success'))
    <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 shadow-sm">
        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
        <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
    @endif
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-h1 text-primary mb-2">{{ __('tasks.title') }}</h1>
            <p class="text-slate-500 font-body-sm">{{ __('tasks.subtitle') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('tasks.create', ['locale' => App::getLocale()]) }}" class="flex items-center gap-2 bg-primary text-white px-5 py-2 rounded-lg text-sm font-bold shadow-sm hover:opacity-95 transition-all">
                <span class="material-symbols-outlined text-sm">add</span>
                {{ __('tasks.new_task') }}
            </a>
        </div>
    </div>

    <!-- Filters Bar -->
    <form method="GET" action="{{ route('tasks.index', ['locale' => App::getLocale()]) }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        
        <div class="flex flex-col sm:flex-row items-center gap-4 flex-1">
            <!-- Search -->
            <div class="relative w-full sm:w-64">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('tasks.search_placeholder') }}" class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" onchange="this.form.submit()">
            </div>

            <!-- Status Dropdown -->
            <select name="status" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-600 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none appearance-none">
                <option value="">{{ __('tasks.all_statuses') }}</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('tasks.status.pending') }}</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>{{ __('tasks.status.in_progress') }}</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('tasks.status.completed') }}</option>
            </select>

            <!-- Priority Dropdown -->
            <select name="priority" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-600 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none appearance-none">
                <option value="">{{ __('tasks.all_priorities') }}</option>
                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>{{ __('tasks.priority.high') }}</option>
                <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>{{ __('tasks.priority.medium') }}</option>
                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>{{ __('tasks.priority.low') }}</option>
            </select>
        </div>

        <div class="flex items-center gap-4">
            <!-- Checkbox -->
            <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                <input type="checkbox" name="assigned_to" value="me" {{ request('assigned_to') === 'me' ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-primary focus:ring-primary">
                {{ __('tasks.assigned_to_me') }}
            </label>

            <!-- Quick Filter Buttons -->
            <div class="flex items-center gap-2 border-l border-slate-200 pl-4">
                <button type="submit" name="overdue" value="1" class="px-3 py-1.5 rounded-md text-xs font-bold text-red-600 bg-red-50 border border-red-200 hover:bg-red-100 transition-colors {{ request('overdue') ? 'ring-2 ring-red-400' : '' }}">
                    {{ __('tasks.overdue') }}
                </button>
                <button type="submit" name="due_today" value="1" class="px-3 py-1.5 rounded-md text-xs font-bold text-amber-600 bg-amber-50 border border-amber-200 hover:bg-amber-100 transition-colors {{ request('due_today') ? 'ring-2 ring-amber-400' : '' }}">
                    {{ __('tasks.today') }}
                </button>
                <button type="submit" name="due_tomorrow" value="1" class="px-3 py-1.5 rounded-md text-xs font-bold text-blue-600 bg-blue-50 border border-blue-200 hover:bg-blue-100 transition-colors {{ request('due_tomorrow') ? 'ring-2 ring-blue-400' : '' }}">
                    {{ __('tasks.tomorrow') }}
                </button>
                @if(request()->anyFilled(['status', 'priority', 'assigned_to', 'due_today', 'due_tomorrow', 'overdue', 'search']))
                <a href="{{ route('tasks.index', ['locale' => App::getLocale()]) }}" class="px-2 py-1.5 text-xs text-slate-500 hover:text-slate-700 underline">{{ __('tasks.clear') }}</a>
                @endif
            </div>
        </div>
    </form>

    <!-- Main Card / Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        
        <div class="overflow-x-auto">
            <table class="w-full text-start whitespace-nowrap">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-start">{{ __('tasks.table.title') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-start">{{ __('tasks.table.case') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-start">{{ __('tasks.table.priority') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-start">{{ __('tasks.table.status') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-start">{{ __('tasks.table.due_date') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-start">{{ __('tasks.table.assigned_to') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-end">{{ __('tasks.table.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    
                    @forelse($tasks as $task)
                    <tr class="hover:bg-slate-50 transition-colors group cursor-pointer" onclick="window.location.href='/{{ App::getLocale() }}/tasks/{{ $task->id }}'">
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-primary">{{ $task->title }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">Task #{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($task->legalCase)
                            <a href="#" class="text-sm text-blue-600 hover:underline font-medium" onclick="event.stopPropagation()">{{ $task->legalCase->title }}</a>
                            @else
                            <span class="text-sm text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $priorityColor = match($task->priority) {
                                    'high' => 'bg-red-50 text-red-700 border-red-200',
                                    'medium' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'low' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    default => 'bg-slate-50 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full border text-[10px] font-bold uppercase {{ $priorityColor }}">{{ __('tasks.priority.' . $task->priority) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColor = match($task->status) {
                                    'pending' => 'bg-slate-100 text-slate-600 border-slate-200',
                                    'in_progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    default => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full border text-[10px] font-bold uppercase {{ $statusColor }}">
                                {{ __('tasks.status.' . $task->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($task->due_date)
                                @php
                                    $isOverdue = $task->due_date->isPast() && $task->status !== 'completed';
                                    $isToday = $task->due_date->isToday();
                                    $dateClass = $isOverdue ? 'text-red-600 font-medium' : ($isToday ? 'text-amber-600 font-medium' : 'text-slate-600');
                                @endphp
                                <div class="text-sm {{ $task->status === 'completed' ? 'text-slate-400 line-through' : $dateClass }}">
                                    {{ $isToday ? __('tasks.today') : $task->due_date->format('M d, Y') }}
                                </div>
                            @else
                                <span class="text-sm text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($task->assignee)
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">{{ strtoupper(substr($task->assignee->name, 0, 2)) }}</div>
                                <span class="text-sm text-slate-600">{{ $task->assignee->name }}</span>
                            </div>
                            @else
                            <span class="text-sm text-slate-400">{{ __('tasks.unassigned') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="/{{ App::getLocale() }}/tasks/{{ $task->id }}" class="p-1.5 text-slate-400 hover:text-primary transition-colors bg-white border border-slate-200 rounded-md shadow-sm" onclick="event.stopPropagation()">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                </a>
                                <a href="/{{ App::getLocale() }}/tasks/{{ $task->id }}/edit" class="p-1.5 text-slate-400 hover:text-primary transition-colors bg-white border border-slate-200 rounded-md shadow-sm" onclick="event.stopPropagation()">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 border border-slate-100">
                                    <span class="material-symbols-outlined text-3xl text-slate-300">task</span>
                                </div>
                                <h3 class="text-lg font-bold text-slate-700 mb-1">{{ __('tasks.no_tasks') }}</h3>
                                <p class="text-slate-500 text-sm max-w-sm mx-auto mb-6">{{ __('tasks.no_tasks_desc') }}</p>
                                <a href="{{ route('tasks.create', ['locale' => App::getLocale()]) }}" class="bg-primary text-white px-5 py-2 rounded-lg text-sm font-bold shadow-sm hover:opacity-95 transition-all">
                                    {{ __('tasks.create_first') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                    
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($tasks->hasPages() || $tasks->total() > 0)
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
            {{ $tasks->links() }}
        </div>
        @endif

    </div>
</div>
@endsection
