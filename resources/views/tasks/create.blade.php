@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 sm:p-8 w-full max-w-4xl mx-auto">
    
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <a href="{{ route('tasks.index', ['locale' => App::getLocale()]) }}" class="text-slate-400 hover:text-primary transition-colors">
                <span class="material-symbols-outlined rtl:rotate-180">arrow_back</span>
            </a>
            <h1 class="font-h1 text-2xl text-primary">{{ __('tasks.create_title') }}</h1>
        </div>
        <p class="text-slate-500 text-sm ml-9">{{ __('tasks.subtitle') }}</p>
    </div>

    <!-- Main Form Card -->
    <form action="{{ route('tasks.store', ['locale' => App::getLocale()]) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        @csrf
        
        <div class="p-6 sm:p-8 space-y-8">
            
            <!-- Section: Basic Information -->
            <div>
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">{{ __('tasks.details_section') }}</h2>
                <div class="grid grid-cols-1 gap-6">
                    
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-bold text-slate-700 mb-1.5">{{ __('tasks.form.title') }} <span class="text-red-500">*</span></label>
                        <input type="text" id="title" name="title" class="w-full px-4 py-2.5 bg-slate-50 border @error('title') border-red-300 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-primary/20 focus:border-primary @enderror rounded-lg text-sm transition-all outline-none" placeholder="{{ __('tasks.form.title_placeholder') }}" value="{{ old('title') }}">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-bold text-slate-700 mb-1.5">{{ __('tasks.form.description') }}</label>
                        <textarea id="description" name="description" rows="4" class="w-full px-4 py-2.5 bg-slate-50 border @error('description') border-red-300 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-primary/20 focus:border-primary @enderror rounded-lg text-sm transition-all outline-none" placeholder="{{ __('tasks.form.description_placeholder') }}">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">error</span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section: Assignment & Linking -->
            <div>
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">{{ __('tasks.assignment_section') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Linked Case -->
                    <div>
                        <label for="case_id" class="block text-sm font-bold text-slate-700 mb-1.5">{{ __('tasks.form.case') }}</label>
                        <div class="relative">
                            <select id="case_id" name="case_id" @if($selectedCaseId) disabled @endif class="w-full pl-4 pr-10 py-2.5 bg-slate-50 border @error('case_id') border-red-300 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-primary/20 focus:border-primary @enderror rounded-lg text-sm text-slate-700 transition-all outline-none appearance-none cursor-pointer">
                                <option value="" {{ !$selectedCaseId ? 'selected' : '' }}>{{ __('tasks.form.case_placeholder') }}</option>
                                @foreach($cases as $case)
                                    <option value="{{ $case->id }}" {{ (old('case_id', $selectedCaseId) == $case->id) ? 'selected' : '' }}>{{ $case->title }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                        </div>
                        @if($selectedCaseId)
                            <input type="hidden" name="case_id" value="{{ $selectedCaseId }}">
                        @endif
                        @error('case_id')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Assigned To -->
                    <div>
                        <label for="assigned_to" class="block text-sm font-bold text-slate-700 mb-1.5">{{ __('tasks.form.assignee') }} <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="assigned_to" name="assigned_to" class="w-full pl-4 pr-10 py-2.5 bg-slate-50 border @error('assigned_to') border-red-300 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-primary/20 focus:border-primary @enderror rounded-lg text-sm text-slate-700 transition-all outline-none appearance-none cursor-pointer">
                                <option value="" disabled {{ !old('assigned_to') ? 'selected' : '' }}>{{ __('tasks.form.assignee_placeholder') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                        </div>
                        @error('assigned_to')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span> {{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Section: Status & Deadlines -->
            <div>
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">{{ __('tasks.assignment_desc') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- Due Date -->
                    <div>
                        <label for="due_date" class="block text-sm font-bold text-slate-700 mb-1.5">{{ __('tasks.form.due_date') }} <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="datetime-local" id="due_date" name="due_date" value="{{ old('due_date') }}" class="w-full pl-4 pr-4 py-2.5 bg-slate-50 border @error('due_date') border-red-300 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-primary/20 focus:border-primary @enderror rounded-lg text-sm text-slate-700 transition-all outline-none cursor-pointer">
                        </div>
                        @error('due_date')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Priority -->
                    <div>
                        <label for="priority" class="block text-sm font-bold text-slate-700 mb-1.5">{{ __('tasks.form.priority') }}</label>
                        <div class="relative">
                            <select id="priority" name="priority" class="w-full pl-4 pr-10 py-2.5 bg-slate-50 border @error('priority') border-red-300 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-primary/20 focus:border-primary @enderror rounded-lg text-sm text-slate-700 transition-all outline-none appearance-none cursor-pointer">
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>{{ __('tasks.priority.low') }}</option>
                                <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>{{ __('tasks.priority.medium') }}</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>{{ __('tasks.priority.high') }}</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                        </div>
                        @error('priority')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-bold text-slate-700 mb-1.5">{{ __('tasks.form.status') }}</label>
                        <div class="relative">
                            <select id="status" name="status" class="w-full pl-4 pr-10 py-2.5 bg-slate-50 border @error('status') border-red-300 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-primary/20 focus:border-primary @enderror rounded-lg text-sm text-slate-700 transition-all outline-none appearance-none cursor-pointer">
                                <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>{{ __('tasks.status.pending') }}</option>
                                <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>{{ __('tasks.status.in_progress') }}</option>
                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>{{ __('tasks.status.completed') }}</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                        </div>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span> {{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

        </div>

        <!-- Form Actions -->
        <div class="bg-slate-50 px-6 py-5 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="{{ route('tasks.index', ['locale' => App::getLocale()]) }}" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
                {{ __('tasks.form.cancel') }}
            </a>
            <button type="submit" class="flex items-center gap-2 bg-primary text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm hover:opacity-95 transition-all">
                <span class="material-symbols-outlined text-sm">save</span>
                {{ __('tasks.form.save') }}
            </button>
        </div>

    </form>
</div>
@endsection
