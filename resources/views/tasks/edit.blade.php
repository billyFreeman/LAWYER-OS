@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-8 max-w-5xl mx-auto w-full">
    <!-- Back Navigation -->
    <div class="mb-6">
        <a href="{{ route('tasks.show', ['locale' => App::getLocale(), 'task' => $task->id]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-primary transition-colors group">
            <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
            Back to Task
        </a>
    </div>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="font-h1 text-primary mb-2">Edit Task: {{ $task->title }}</h1>
        <p class="text-slate-500 font-body-sm">Update task details, assignments, and due dates.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm font-medium border border-red-100">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.update', ['locale' => App::getLocale(), 'task' => $task->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Main Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col mb-8">
            <div class="p-8 space-y-8">
                
                <!-- Core Details Section -->
                <div>
                    <h2 class="text-lg font-bold text-primary mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-slate-400">task</span>
                        Core Details
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Task Title <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $task->title) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Linked Case</label>
                            <select name="case_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                                <option value="">No Case (General Task)</option>
                                @foreach($cases as $case)
                                    <option value="{{ $case->id }}" {{ old('case_id', $task->case_id) == $case->id ? 'selected' : '' }}>
                                        {{ $case->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Assigned To</label>
                            <select name="assigned_to" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                                <option value="">Unassigned</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Status & Timing -->
                <div>
                    <h2 class="text-lg font-bold text-primary mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-slate-400">schedule</span>
                        Status & Timing
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Priority</label>
                            <select name="priority" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                                <option value="low" {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                                <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="overdue" {{ old('status', $task->status) === 'overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Due Date</label>
                            <input type="datetime-local" name="due_date" value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d\TH:i') : '') }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Description Section -->
                <div>
                    <h2 class="text-lg font-bold text-primary mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-slate-400">description</span>
                        Description
                    </h2>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Details / Notes</label>
                        <textarea name="description" rows="5" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">{{ old('description', $task->description) }}</textarea>
                    </div>
                </div>

            </div>
            
            <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3 border-t border-slate-200">
                <a href="{{ route('tasks.show', ['locale' => App::getLocale(), 'task' => $task->id]) }}" class="px-6 py-2.5 text-sm font-bold text-slate-500 hover:text-slate-700 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-8 py-2.5 bg-[#2E7D32] text-white text-sm font-bold rounded-lg shadow-sm hover:opacity-95 transition-all">
                    Save Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
