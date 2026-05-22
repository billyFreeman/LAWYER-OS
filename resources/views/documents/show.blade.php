@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-8 max-w-5xl mx-auto w-full">
    
    <!-- 🔙 Back Navigation -->
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ url()->previous() ?: route('documents.index', ['locale' => app()->getLocale()]) }}" 
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-primary transition-colors group">
            <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
            {{ __('common.back') ?? 'Back' }}
        </a>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('documents.download', ['locale' => app()->getLocale(), 'document' => $document->id]) }}" 
               class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 text-primary px-4 py-2 rounded-xl text-xs font-black shadow-sm hover:bg-slate-50 transition-all uppercase tracking-widest">
                <span class="material-symbols-outlined text-sm">download</span>
                {{ __('documents.download') }}
            </a>
        </div>
    </div>

    <!-- 📄 Document Header Card -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-8">
        <div class="p-6 sm:p-8 flex flex-col md:flex-row md:items-center gap-6">
            <div class="w-16 h-16 rounded-2xl bg-primary/5 flex items-center justify-center text-primary flex-shrink-0">
                @php
                    $icon = match(true) {
                        str_contains($document->mime_type, 'pdf') => 'picture_as_pdf',
                        str_contains($document->mime_type, 'image') => 'image',
                        str_contains($document->mime_type, 'word') => 'description',
                        default => 'draft'
                    };
                @endphp
                <span class="material-symbols-outlined text-3xl">{{ $icon }}</span>
            </div>
            <div class="flex-1">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="font-h1 text-2xl text-primary mb-1">{{ $document->name }}</h1>
                        <div class="flex items-center gap-3 text-xs text-slate-500 font-medium uppercase tracking-wider">
                            <span>{{ $document->mime_type }}</span>
                            <span class="text-slate-300">•</span>
                            <span>{{ number_format($document->size / 1024, 1) }} KB</span>
                        </div>
                    </div>
                    @if($document->is_generated)
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-black uppercase tracking-widest self-start sm:self-center">
                            {{ __('documents.generated_success') ? 'System Generated' : 'Generated' }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 border-t border-slate-100 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
            <div class="p-4 flex flex-col gap-1">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.related_case') }}</span>
                <span class="text-sm font-bold text-primary">{{ $document->case->title ?? 'N/A' }}</span>
            </div>
            <div class="p-4 flex flex-col gap-1">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('clients.title') ?? 'Client' }}</span>
                <span class="text-sm font-bold text-primary">{{ $document->case->client->name ?? 'N/A' }}</span>
            </div>
            <div class="p-4 flex flex-col gap-1">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.date') }}</span>
                <span class="text-sm font-bold text-primary">{{ $document->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- 🔍 Document Content Viewer -->
    <div class="bg-[#F8FAFC] rounded-3xl border border-slate-200 shadow-inner overflow-hidden">
        <div class="p-4 border-b border-slate-200 bg-white flex items-center justify-between">
            <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-2">Document Preview</span>
            <div class="flex items-center gap-1">
                <div class="w-2 h-2 rounded-full bg-slate-200"></div>
                <div class="w-2 h-2 rounded-full bg-slate-200"></div>
                <div class="w-2 h-2 rounded-full bg-slate-200"></div>
            </div>
        </div>
        
        <div class="p-8 sm:p-12 min-h-[600px] bg-white mx-4 sm:mx-8 my-8 rounded-xl shadow-sm border border-slate-100 relative">
            <!-- Paper Texture Overlay -->
            <div class="absolute inset-0 opacity-[0.03] pointer-events-none rounded-xl" style="background-image: url('https://www.transparenttextures.com/patterns/paper.png')"></div>
            
            <div class="relative z-10">
                @if($isText)
                    <div class="font-serif text-slate-800 text-lg leading-relaxed whitespace-pre-wrap selection:bg-primary/10">
                        {!! e($content) !!}
                    </div>
                @elseif(str_contains($document->mime_type, 'image'))
                    <div class="flex items-center justify-center h-full">
                        <img src="{{ route('documents.download', ['locale' => app()->getLocale(), 'document' => $document->id]) }}" 
                             alt="{{ $document->name }}" class="max-w-full h-auto rounded-lg shadow-lg">
                    </div>
                @elseif(str_contains($document->mime_type, 'pdf'))
                    <div class="flex flex-col items-center justify-center gap-4 py-20">
                        <span class="material-symbols-outlined text-6xl text-slate-300">picture_as_pdf</span>
                        <p class="text-slate-500 font-medium">PDF preview not supported in this view.</p>
                        <a href="{{ route('documents.download', ['locale' => app()->getLocale(), 'document' => $document->id]) }}" 
                           class="bg-primary text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg hover:shadow-primary/20 transition-all">
                            Open PDF in Browser
                        </a>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center gap-4 py-20">
                        <span class="material-symbols-outlined text-6xl text-slate-300">draft</span>
                        <p class="text-slate-500 font-medium">This file type cannot be previewed online.</p>
                        <a href="{{ route('documents.download', ['locale' => app()->getLocale(), 'document' => $document->id]) }}" 
                           class="bg-primary text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg hover:shadow-primary/20 transition-all">
                            Download File
                        </a>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="p-6 text-center border-t border-slate-200/50">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">End of Document Preview</p>
        </div>
    </div>

</div>
@endsection
