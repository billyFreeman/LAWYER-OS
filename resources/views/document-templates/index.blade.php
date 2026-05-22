@extends('layouts.app')

@section('content')
<div class="p-8 max-w-7xl mx-auto w-full">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-h1 text-primary mb-2 uppercase tracking-tight">{{ __('documents.templates.title') }}</h1>
            <p class="text-slate-500 font-body-sm">{{ __('documents.templates.subtitle') }}</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('templates.create', ['locale' => app()->getLocale()]) }}" class="bg-[#031635] text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-md hover:opacity-90 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">add</span>
                {{ __('documents.templates.create') }}
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-6">
        <form action="{{ route('templates.index', ['locale' => app()->getLocale()]) }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="relative col-span-1 md:col-span-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('documents.templates.search_placeholder') }}" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
            </div>

            <select name="category_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none cursor-pointer">
                <option value="">{{ __('documents.templates.all_categories') ?? 'All Categories' }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>

            <select name="visibility" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none cursor-pointer">
                <option value="">{{ __('documents.templates.all_visibility') }}</option>
                <option value="global" {{ request('visibility') == 'global' ? 'selected' : '' }}>{{ __('documents.templates.global') }}</option>
                <option value="firm" {{ request('visibility') == 'firm' ? 'selected' : '' }}>{{ __('documents.templates.firm') }}</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-slate-900 text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-800 transition-all">
                    {{ __('documents.filter') }}
                </button>
                @if(request()->anyFilled(['search', 'category', 'visibility']))
                    <a href="{{ route('templates.index', ['locale' => app()->getLocale()]) }}" class="p-2.5 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 transition-all flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">close</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Templates Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-start border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-widest">
                    <th class="px-6 py-4 text-start">{{ __('documents.templates.table.name') }}</th>
                    <th class="px-6 py-4 text-start">{{ __('documents.templates.table.category') }}</th>
                    <th class="px-6 py-4 text-center">{{ __('documents.templates.table.version') }}</th>
                    <th class="px-6 py-4 text-center">{{ __('documents.templates.table.visibility') }}</th>
                    <th class="px-6 py-4 text-end">{{ __('documents.templates.table.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($templates as $template)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="font-bold text-slate-900 text-sm">{{ $template->name }}</div>
                                @if($template->is_system)
                                    <span class="bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase px-2 py-0.5 rounded-md border border-emerald-100 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[12px]">verified</span>
                                        System
                                    </span>
                                @endif
                            </div>
                            <div class="text-[10px] text-slate-400 mt-1">{{ __('common.created') ?? 'Created' }} {{ $template->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-600">
                                {{ $template->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-mono font-bold text-primary bg-primary/5 px-2 py-0.5 rounded border border-primary/10">
                                v{{ $template->version ?? 1 }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($template->tenant_id)
                                <span class="text-[10px] font-bold text-blue-600 flex items-center justify-center gap-1">
                                    <span class="material-symbols-outlined text-sm">business</span>
                                    {{ strtoupper(__('documents.templates.firm')) }}
                                </span>
                            @else
                                <span class="text-[10px] font-bold text-emerald-600 flex items-center justify-center gap-1">
                                    <span class="material-symbols-outlined text-sm">public</span>
                                    {{ strtoupper(__('documents.templates.global')) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('templates.show', ['locale' => app()->getLocale(), 'template' => $template->id]) }}" class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all border border-transparent hover:border-emerald-100" title="{{ __('common.view') ?? 'View Content' }}">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </a>
                                <a href="{{ route('templates.edit', ['locale' => app()->getLocale(), 'template' => $template->id]) }}" class="p-2 text-slate-400 hover:text-primary hover:bg-white rounded-lg transition-all border border-transparent hover:border-slate-200" title="{{ __('common.edit') ?? 'Edit Structure' }}">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                                @if($template->tenant_id && !$template->is_system)
                                    <form action="{{ route('templates.destroy', ['locale' => app()->getLocale(), 'template' => $template->id]) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('documents.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all border border-transparent hover:border-red-100">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">
                            {{ __('documents.templates.empty') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($templates->hasPages())
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
                {{ $templates->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
