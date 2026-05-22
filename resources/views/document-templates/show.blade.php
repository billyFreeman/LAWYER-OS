@extends('layouts.app')

@section('content')
<div class="p-8 max-w-5xl mx-auto w-full">
    <div class="mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('templates.index', ['locale' => app()->getLocale()]) }}" class="p-2 hover:bg-white rounded-full transition-colors text-slate-400 hover:text-primary border border-transparent hover:border-slate-200">
                <span class="material-symbols-outlined rtl:rotate-180">arrow_back</span>
            </a>
            <div>
                <h1 class="font-h1 text-primary mb-1 uppercase tracking-tight">{{ $template->name }}</h1>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">{{ $template->category }}</span>
                    <span class="text-[10px] text-slate-400 font-medium tracking-wide">VERSION {{ $template->version }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('templates.edit', ['locale' => app()->getLocale(), 'template' => $template->id]) }}" class="flex items-center gap-2 bg-white text-slate-600 border border-slate-200 px-4 py-2 rounded-xl font-bold text-xs hover:bg-slate-50 transition-all">
                <span class="material-symbols-outlined text-sm">edit</span>
                Edit Template
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 bg-slate-50 border-b border-slate-100 flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-400">description</span>
            <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Template Content Structure</span>
        </div>
        
        <div class="p-12 bg-slate-100/30 flex justify-center">
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-12 w-full max-w-[210mm] min-h-[297mm] prose prose-sm prose-slate">
                {!! $template->content !!}
            </div>
        </div>
    </div>

    <div class="mt-8 bg-blue-50 border border-blue-100 rounded-2xl p-6 flex items-start gap-4">
        <span class="material-symbols-outlined text-blue-500">info</span>
        <div>
            <h4 class="text-xs font-bold text-blue-900 uppercase tracking-wider mb-1">Variable mapping note</h4>
            <p class="text-[11px] text-blue-700 leading-relaxed">
                The variables shown in the content above (e.g., <code class="bg-blue-100 px-1 rounded">@{{ {{ variable }} }}</code>) will be replaced with actual client and case data when you generate a document for a specific case.
            </p>
        </div>
    </div>
</div>
@endsection
