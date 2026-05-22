@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-8 max-w-5xl mx-auto w-full">
    
    <!-- Back to Clients -->
    <div class="mb-6">
        <a href="/{{ App::getLocale() }}/clients" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-primary transition-colors group">
            <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
            {{ __('clients.show.back') }}
        </a>
    </div>

    <!-- Client Header -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6" x-data="{ showDocModal: false, fileName: '' }">
        <div class="p-6 sm:p-8 flex items-start gap-6">
            <div class="w-16 h-16 rounded-full bg-primary-container flex items-center justify-center text-white font-bold text-xl flex-shrink-0 shadow-inner">
                {{ $client->initials() }}
            </div>
            <div class="flex-1">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <h1 class="font-h1 text-2xl text-primary">{{ $client->name }}</h1>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase border {{ $client->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                            {{ __('clients.form.' . $client->status) }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="showDocModal = true; fileName = ''" class="inline-flex items-center justify-center gap-2 bg-[#1A2B4B] text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:opacity-90 transition-all">
                            <span class="material-symbols-outlined text-sm">upload_file</span>
                            {{ __('documents.upload') }}
                        </button>
                        <a href="/{{ App::getLocale() }}/clients/{{ $client->id }}/edit" class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 text-primary px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:bg-slate-50 transition-all">
                            <span class="material-symbols-outlined text-sm">edit</span>
                            {{ __('clients.show.edit') }}
                        </a>
                    </div>
                </div>
                <div class="mt-1 flex items-center gap-3 text-sm text-slate-500">
                    <span class="flex items-center gap-1 font-semibold">
                        <span class="material-symbols-outlined text-sm">domain</span>
                        {{ __('clients.form.' . $client->type->value) }}
                    </span>
                    <span>&bull;</span>
                    <span class="text-slate-400">ID: #{{ str_pad($client->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>

        <!-- 📁 Add Document Modal -->
        <div x-show="showDocModal" 
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-[#1A2B4B]/40 backdrop-blur-sm"
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             @click.self="showDocModal = false">
            
            <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                    <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('documents.upload') }}</h3>
                    <button @click="showDocModal = false" class="text-slate-400 hover:text-red-500 transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                
                <form action="{{ route('documents.store', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf
                    
                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.related_case') }}</label>
                        <select name="case_id" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                            <option value="">-- {{ __('documents.select_case') }} --</option>
                            @foreach($client->cases as $case)
                                <option value="{{ $case->id }}">{{ $case->title }} ({{ $case->status }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.name') }}</label>
                        <input type="text" name="name" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="e.g. Identity Document">
                    </div>

                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.file') }}</label>
                        <div class="relative group">
                            <input type="file" name="file" required 
                                   @change="fileName = $event.target.files[0]?.name || ''"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="w-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-8 flex flex-col items-center justify-center gap-2 group-hover:border-primary group-hover:bg-primary/5 transition-all"
                                 :class="fileName ? 'border-primary bg-primary/5' : ''">
                                <span class="material-symbols-outlined text-3xl transition-colors"
                                      :class="fileName ? 'text-primary' : 'text-slate-300 group-hover:text-primary'">
                                    <template x-if="!fileName"><span>add_circle</span></template>
                                    <template x-if="fileName"><span>check_circle</span></template>
                                </span>
                                <span class="text-xs font-bold transition-colors"
                                      :class="fileName ? 'text-primary' : 'text-slate-500 group-hover:text-primary'"
                                      x-text="fileName || 'Click to browse or drag file'"></span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-primary text-white rounded-2xl font-black text-sm hover:shadow-lg hover:shadow-primary/20 transition-all flex items-center justify-center gap-2 uppercase tracking-widest">
                        <span class="material-symbols-outlined">rocket_launch</span>
                        {{ __('documents.upload') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <!-- Contact Info -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-slate-400">contact_mail</span>
                {{ __('clients.show.contact_info') }}
            </h2>
            <div class="space-y-5 text-sm">
                <div class="flex items-start gap-4">
                    <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center border border-slate-100 flex-shrink-0">
                        <span class="material-symbols-outlined text-slate-500 text-sm">mail</span>
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 mb-0.5">{{ __('clients.show.email') }}</div>
                        <div class="text-slate-600">{{ $client->email }}</div>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center border border-slate-100 flex-shrink-0">
                        <span class="material-symbols-outlined text-slate-500 text-sm">phone</span>
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 mb-0.5">{{ __('clients.show.phone') }}</div>
                        <div class="text-slate-600">{{ $client->phone ?: __('dashboard.not_provided') }}</div>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center border border-slate-100 flex-shrink-0">
                        <span class="material-symbols-outlined text-slate-500 text-sm">location_on</span>
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 mb-0.5">{{ __('clients.show.address') }}</div>
                        <div class="text-slate-600">{{ $client->address ?: __('dashboard.not_provided') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Identity Info -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-slate-400">badge</span>
                {{ __('clients.form.identity_details') ?? 'Identity & Registration' }}
            </h2>
            <div class="space-y-5 text-sm">
                @if($client->type->value === \App\Enums\ClientType::INDIVIDUAL->value)
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center border border-slate-100 flex-shrink-0">
                            <span class="material-symbols-outlined text-slate-500 text-sm">id_card</span>
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 mb-0.5">{{ __('clients.form.cin') ?? 'CIN' }}</div>
                            <div class="text-slate-600">{{ $client->cin ?: __('dashboard.not_provided') }}</div>
                        </div>
                    </div>
                @else
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center border border-slate-100 flex-shrink-0">
                            <span class="material-symbols-outlined text-slate-500 text-sm">storefront</span>
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 mb-0.5">{{ __('clients.form.rc') ?? 'RC' }}</div>
                            <div class="text-slate-600">{{ $client->rc ?: __('dashboard.not_provided') }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center border border-slate-100 flex-shrink-0">
                            <span class="material-symbols-outlined text-slate-500 text-sm">receipt_long</span>
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 mb-0.5">{{ __('clients.form.patent') ?? 'Patent' }}</div>
                            <div class="text-slate-600">{{ $client->patent ?: __('dashboard.not_provided') }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center border border-slate-100 flex-shrink-0">
                            <span class="material-symbols-outlined text-slate-500 text-sm">account_balance</span>
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 mb-0.5">{{ __('clients.form.cnss_number') ?? 'CNSS Number' }}</div>
                            <div class="text-slate-600">{{ $client->cnss_number ?: __('dashboard.not_provided') }}</div>
                        </div>
                    </div>
                @endif

                <!-- Identity Documents (CIN Photos) -->
                @if($client->cin_front_path || $client->cin_back_path)
                <div class="mt-6 pt-6 border-t border-slate-100" x-data="{ openImageModal: false, activeImage: '' }">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">مستندات الهوية (KYC)</h3>
                    <div class="flex gap-4">
                        @if($client->cin_front_path)
                        <div class="relative group cursor-pointer" @click="activeImage = '{{ route('clients.secure-file', ['locale' => app()->getLocale(), 'client' => $client->id, 'type' => 'front']) }}'; openImageModal = true">
                            <img src="{{ route('clients.secure-file', ['locale' => app()->getLocale(), 'client' => $client->id, 'type' => 'front']) }}" class="w-32 h-20 object-cover rounded-lg border border-slate-200 shadow-sm transition-all group-hover:border-primary group-hover:shadow-md">
                            <div class="absolute inset-0 bg-black/40 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="material-symbols-outlined text-white">zoom_in</span>
                            </div>
                            <span class="absolute -bottom-2 -right-2 bg-slate-800 text-white text-[9px] font-bold px-2 py-0.5 rounded-md">Front</span>
                        </div>
                        @endif

                        @if($client->cin_back_path)
                        <div class="relative group cursor-pointer" @click="activeImage = '{{ route('clients.secure-file', ['locale' => app()->getLocale(), 'client' => $client->id, 'type' => 'back']) }}'; openImageModal = true">
                            <img src="{{ route('clients.secure-file', ['locale' => app()->getLocale(), 'client' => $client->id, 'type' => 'back']) }}" class="w-32 h-20 object-cover rounded-lg border border-slate-200 shadow-sm transition-all group-hover:border-primary group-hover:shadow-md">
                            <div class="absolute inset-0 bg-black/40 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="material-symbols-outlined text-white">zoom_in</span>
                            </div>
                            <span class="absolute -bottom-2 -right-2 bg-slate-800 text-white text-[9px] font-bold px-2 py-0.5 rounded-md">Back</span>
                        </div>
                        @endif
                    </div>

                    <!-- Fullscreen Image Modal -->
                    <div x-show="openImageModal" 
                         class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-[#1A2B4B]/80 backdrop-blur-sm"
                         x-cloak
                         @click.self="openImageModal = false"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100">
                         
                        <div class="relative w-full max-w-4xl bg-transparent">
                            <button @click="openImageModal = false" class="absolute -top-10 right-0 text-white hover:text-red-400 transition-colors bg-black/50 rounded-full w-8 h-8 flex items-center justify-center">
                                <span class="material-symbols-outlined text-sm">close</span>
                            </button>
                            <img :src="activeImage" class="w-full h-auto rounded-xl shadow-2xl object-contain max-h-[85vh] bg-black/20 backdrop-blur-md">
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Internal Notes -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8 flex flex-col">
            <h2 class="text-lg font-bold text-primary mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-500">sticky_note_2</span>
                {{ __('clients.show.notes') }}
            </h2>
            <div class="flex-1 text-sm text-slate-600 bg-amber-50/50 border border-amber-100/50 rounded-xl p-5">
                @if($client->notes)
                    {!! nl2br(e($client->notes)) !!}
                @else
                    <div class="flex flex-col items-center justify-center h-full text-slate-400 gap-2 opacity-60">
                        <span class="material-symbols-outlined text-3xl">edit_note</span>
                        <span class="italic">{{ __('clients.show.no_notes') }}</span>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Linked Cases -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">
        <div class="p-6 sm:px-8 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-lg font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-500">folder_open</span>
                {{ __('clients.show.linked_cases') }}
            </h2>
            <a href="/{{ app()->getLocale() }}/cases/create?client_id={{ $client->id }}" class="inline-flex items-center justify-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm hover:opacity-95 transition-all">
                <span class="material-symbols-outlined text-sm">add</span>
                {{ __('clients.show.assign_case') }}
            </a>
        </div>
        
        <div class="divide-y divide-slate-100">
            @forelse($client->cases as $case)
                <div class="p-6 sm:px-8 hover:bg-slate-50 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-primary text-sm">{{ $case->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-1">{{ $case->description ?? __('cases.form.no_description') }}</p>
                    </div>
                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[10px] font-bold uppercase border whitespace-nowrap {{ $case->status === 'open' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        {{ __('cases.status.' . $case->status) }}
                    </span>
                </div>
            @empty
                <div class="p-12 text-center flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3 border border-slate-100">
                        <span class="material-symbols-outlined text-3xl text-slate-300">folder_off</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700 mb-1">{{ __('clients.show.no_cases') }}</h3>
                    <p class="text-slate-500 text-xs max-w-sm mx-auto">{{ __('clients.show.no_cases_subtitle') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ⚡ Moroccan Legal Template Engine (Quick Generate) -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6" 
         x-data="{ selectedTemplate: '', selectedCase: '' }">
        <div class="p-6 sm:px-8 border-b border-slate-200 flex items-center justify-between bg-slate-50/30">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">auto_stories</span>
                </div>
                <div>
                    <h2 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('documents.generate.title') ?? 'Generate Legal Document' }}</h2>
                    <p class="text-[10px] text-slate-400 font-bold uppercase">{{ __('documents.taxonomy.subtitle') ?? 'Moroccan Legal Taxonomy' }}</p>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Template Selection -->
                <div class="space-y-4">
                    <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.generate.template') ?? 'Select Template' }}</h3>
                    <div class="space-y-3">
                        @foreach($categories as $category)
                            @php $catTemplates = $templates->get($category->id, collect()); @endphp
                            @if($catTemplates->count() > 0)
                                <div x-data="{ open: false }" class="border border-slate-100 rounded-2xl overflow-hidden bg-slate-50/50">
                                    <button @click="open = !open" type="button" class="w-full p-4 flex items-center justify-between hover:bg-white transition-all">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white" style="background-color: {{ $category->color ?: '#1A2B4B' }}">
                                                <span class="material-symbols-outlined text-sm">{{ $category->icon ?: 'folder' }}</span>
                                            </div>
                                            <div class="text-start">
                                                <div class="text-xs font-black text-[#1A2B4B]">{{ $category->name }}</div>
                                            </div>
                                        </div>
                                        <span class="material-symbols-outlined text-slate-400 text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                    </button>
                                    <div x-show="open" x-collapse x-cloak class="p-2 bg-white border-t border-slate-50 space-y-1">
                                        @foreach($catTemplates as $template)
                                            <div class="group p-3 border border-transparent rounded-xl hover:border-primary/20 hover:bg-primary/5 transition-all cursor-pointer flex items-center justify-between"
                                                 :class="selectedTemplate == '{{ $template->id }}' ? 'border-primary/30 bg-primary/5' : ''"
                                                 @click="selectedTemplate = '{{ $template->id }}'">
                                                <span class="text-xs font-bold text-slate-600 group-hover:text-primary">{{ $template->name }}</span>
                                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center" :class="selectedTemplate == '{{ $template->id }}' ? 'border-primary bg-primary' : 'border-slate-200'">
                                                    <span x-show="selectedTemplate == '{{ $template->id }}'" class="material-symbols-outlined text-white text-[10px]">check</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Case Selection & Submit -->
                <div class="space-y-6">
                    <div class="space-y-4">
                        <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.generate.select_case') ?? 'Link to Case' }}</h3>
                        <div class="grid grid-cols-1 gap-3">
                            @forelse($client->cases as $case)
                                <div class="p-4 border rounded-2xl cursor-pointer transition-all flex items-center justify-between group"
                                     :class="selectedCase == '{{ $case->id }}' ? 'border-primary bg-primary/5 ring-1 ring-primary/20' : 'border-slate-100 hover:border-primary/30 hover:bg-slate-50'"
                                     @click="selectedCase = '{{ $case->id }}'">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center text-slate-400 group-hover:text-primary transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">folder</span>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-[#1A2B4B]">{{ $case->title }}</div>
                                            <div class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">REF-{{ str_pad($case->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center" :class="selectedCase == '{{ $case->id }}' ? 'border-primary bg-primary' : 'border-slate-200'">
                                        <span x-show="selectedCase == '{{ $case->id }}'" class="material-symbols-outlined text-white text-[12px]">check</span>
                                    </div>
                                </div>
                            @empty
                                <div class="p-4 border border-dashed border-slate-200 rounded-2xl text-center">
                                    <p class="text-xs text-slate-400 font-medium italic">{{ __('clients.show.no_cases') }}</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <form x-show="selectedTemplate && selectedCase" 
                          x-transition
                          :action="'/{{ app()->getLocale() }}/cases/' + selectedCase + '/generate-document'" 
                          method="POST" 
                          class="pt-4 border-t border-slate-100">
                        @csrf
                        <input type="hidden" name="template_id" x-model="selectedTemplate">
                        <button type="submit" class="w-full py-4 bg-[#1A2B4B] text-white rounded-2xl font-black text-xs hover:shadow-lg hover:shadow-[#1A2B4B]/20 transition-all flex items-center justify-center gap-2 uppercase tracking-widest group">
                            <span class="material-symbols-outlined group-hover:animate-pulse">bolt</span>
                            {{ __('documents.generate.submit') ?? 'Generate Document' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 📁 Client Documents -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 sm:px-8 border-b border-slate-200">
            <h2 class="text-lg font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-500">description</span>
                {{ __('documents.title') }}
            </h2>
        </div>
        
        <div class="divide-y divide-slate-100">
            @forelse($documents as $doc)
                <div class="p-6 sm:px-8 hover:bg-slate-50 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4 group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                            @php
                                $icon = match(true) {
                                    str_contains($doc->mime_type, 'pdf') => 'picture_as_pdf',
                                    str_contains($doc->mime_type, 'image') => 'image',
                                    str_contains($doc->mime_type, 'word') => 'description',
                                    default => 'draft'
                                };
                            @endphp
                            <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-primary text-sm">{{ $doc->name }}</h3>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[10px] text-slate-400 font-medium uppercase tracking-tighter">{{ __('documents.related_case') }}:</span>
                                <span class="text-[10px] font-bold text-slate-600">{{ $doc->case->title ?? 'N/A' }}</span>
                                <span class="text-slate-300">|</span>
                                <span class="text-[10px] font-medium text-slate-400">{{ number_format($doc->size / 1024, 1) }} KB</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('documents.show', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" 
                           class="inline-flex items-center justify-center w-9 h-9 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                        </a>
                        <a href="{{ route('documents.download', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" 
                           class="inline-flex items-center justify-center w-9 h-9 bg-slate-100 text-slate-600 rounded-lg hover:bg-primary hover:text-white transition-all shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">download</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3 border border-slate-100">
                        <span class="material-symbols-outlined text-3xl text-slate-300">draft</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700 mb-1">{{ __('documents.empty') }}</h3>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
