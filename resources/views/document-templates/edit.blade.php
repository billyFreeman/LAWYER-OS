@extends('layouts.app')

@section('content')
<div class="p-8 max-w-5xl mx-auto w-full">
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('templates.index', ['locale' => app()->getLocale()]) }}" class="p-2 hover:bg-white rounded-full transition-colors text-slate-400 hover:text-primary border border-transparent hover:border-slate-200">
            <span class="material-symbols-outlined rtl:rotate-180">arrow_back</span>
        </a>
        <div>
            <h1 class="font-h1 text-primary mb-1 uppercase tracking-tight">{{ __('documents.templates.edit_title') ?? 'Edit Template: v' }}{{ $template->version }}</h1>
            <p class="text-slate-500 font-body-sm">{{ __('documents.templates.edit_subtitle') ?? 'Updating this template will increment the version number.' }}</p>
        </div>
    </div>

    <form action="{{ route('templates.update', ['locale' => app()->getLocale(), 'template' => $template->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Body -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.templates.name') }}</label>
                                <input type="text" name="name" required value="{{ old('name', $template->name) }}" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="{{ __('documents.templates.name_placeholder') }}">
                            </div>

                            <div class="space-y-1">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.templates.category') }}</label>
                                <select name="template_category_id" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('template_category_id', $template->template_category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : '' }}">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('documents.templates.content') ?? 'Content (Rich Text)' }}</label>
                            <input id="content" type="hidden" name="content" value="{{ old('content', $template->content) }}" required>
                            <trix-editor input="content" class="min-h-[calc(100vh-320px)] bg-slate-50 border-slate-200 rounded-lg prose prose-sm max-w-none focus:ring-2 focus:ring-primary/20 {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}"></trix-editor>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar / Helper -->
            <div class="space-y-6">
                <div class="bg-[#1A2B4B] rounded-xl p-6 text-white shadow-lg shadow-blue-900/20 {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <span class="material-symbols-outlined text-sm">info</span>
                        {{ __('documents.templates.allowed_variables') ?? 'Allowed Variables' }}
                    </h3>
                    <p class="text-[11px] text-slate-300 mb-6 leading-relaxed">
                        {{ __('documents.templates.variables_hint') ?? 'Copy and paste these variables into the editor. They will be automatically replaced with real case data during generation.' }}
                    </p>

                    @php
                    $allowedVariables = [
                        'client.name' => __('document_variables.client.name', [], app()->getLocale()) ?? 'Client Name',
                        'client.email' => __('document_variables.client.email', [], app()->getLocale()) ?? 'Client Email',
                        'client.phone' => __('document_variables.client.phone', [], app()->getLocale()) ?? 'Client Phone',
                        'client.address' => __('document_variables.client.address', [], app()->getLocale()) ?? 'Client Address',
                        'case.title' => __('document_variables.case.title', [], app()->getLocale()) ?? 'Case Title',
                        'case.status' => __('document_variables.case.status', [], app()->getLocale()) ?? 'Case Status',
                        'case.description' => __('document_variables.case.description', [], app()->getLocale()) ?? 'Case Description',
                    ];
                    @endphp

                    <div class="space-y-4">
                        @foreach($allowedVariables as $var => $label)
                            <div class="flex flex-col gap-1 group">
                                <span class="text-[12px] font-bold text-white">{{ $label }}</span>
                                <div onclick="insertVariable('{{ addslashes($label) }}')" class="flex items-center justify-between cursor-pointer {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                    <code class="text-[11px] font-mono font-bold text-emerald-400 bg-white/5 px-2 py-1 rounded border border-white/5 group-hover:border-emerald-400/30 transition-all">
                                        @{{ {{ $var }} }}
                                    </code>
                                    <span class="material-symbols-outlined text-[14px] text-white/20 group-hover:text-emerald-400 transition-all">add_circle</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <button type="submit" class="w-full py-4 bg-[#031635] text-white font-black rounded-lg hover:opacity-90 transition-all shadow-md flex items-center justify-center gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <span class="material-symbols-outlined">update</span>
                        {{ __('common.update') ?? 'Update & Version' }}
                    </button>
                    <a href="{{ route('templates.index', ['locale' => app()->getLocale()]) }}" class="w-full mt-3 py-3 text-center block text-xs font-bold text-slate-400 hover:text-slate-600 transition-colors">
                        {{ __('common.cancel') ?? 'Cancel' }}
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    trix-editor {
        border-color: #e2e8f0 !important;
        background-color: #f8fafc !important;
    }
    trix-toolbar .trix-button-group {
        border-color: #e2e8f0 !important;
        background-color: white !important;
    }
</style>

<script>
    function insertVariable(variable) {
        const editor = document.querySelector("trix-editor").editor;
        editor.insertString(" @{{" + variable + "}} ");
    }
</script>
@endsection
