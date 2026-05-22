@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-6 space-y-6" x-data="{ activeTab: 'overview' }">
    <!-- Breadcrumbs & Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2 text-[11px] font-black text-slate-400 uppercase tracking-widest">
                <a href="{{ route('cases.index', ['locale' => app()->getLocale()]) }}" class="hover:text-primary transition-colors">{{ __('cases.title') }}</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-slate-600">REF-{{ str_pad($case->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h1 class="text-2xl font-black text-[#1A2B4B]">{{ $case->title }}</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('cases.edit', ['locale' => app()->getLocale(), 'case' => $case->id]) }}" class="flex items-center gap-2 bg-white text-slate-600 border border-slate-200 px-4 py-2 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all">
                <span class="material-symbols-outlined text-lg">edit</span>
                {{ __('cases.edit_case') }}
            </a>
            <form action="{{ route('cases.destroy', ['locale' => app()->getLocale(), 'case' => $case->id]) }}" method="POST" onsubmit="return confirm('{{ __('cases.confirm_delete') }}')">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex items-center justify-center w-10 h-10 bg-white text-red-500 border border-red-100 rounded-xl hover:bg-red-50 transition-all">
                    <span class="material-symbols-outlined">delete</span>
                </button>
            </form>
        </div>
    </div>

    {{-- 🧠 AI Actions Bar --}}
    @livewire('cases.case-ai-actions-bar', ['case' => $case])

    {{-- 🚀 Navigation Tabs (Enterprise Style) --}}
    <div class="flex items-center gap-1 bg-slate-100/50 p-1 rounded-2xl w-fit overflow-x-auto no-scrollbar border border-slate-100">
        <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs transition-all uppercase tracking-widest whitespace-nowrap">
            <span class="material-symbols-outlined text-sm">dashboard</span>
            {{ __('cases.tabs.overview') }}
        </button>
        <button @click="activeTab = 'parties'" :class="activeTab === 'parties' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs transition-all uppercase tracking-widest whitespace-nowrap">
            <span class="material-symbols-outlined text-sm">groups</span>
            {{ __('cases.tabs.parties') }}
        </button>
        <button @click="activeTab = 'hearings'" :class="activeTab === 'hearings' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs transition-all uppercase tracking-widest whitespace-nowrap">
            <span class="material-symbols-outlined text-sm">gavel</span>
            {{ __('cases.tabs.hearings') }}
        </button>
        <button @click="activeTab = 'documents'" :class="activeTab === 'documents' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs transition-all uppercase tracking-widest whitespace-nowrap">
            <span class="material-symbols-outlined text-sm">folder_open</span>
            {{ __('cases.tabs.documents') }}
        </button>
        <button @click="activeTab = 'expenses'" :class="activeTab === 'expenses' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs transition-all uppercase tracking-widest whitespace-nowrap">
            <span class="material-symbols-outlined text-sm">monetization_on</span>
            {{ __('cases.tabs.accounting') }}
        </button>
        <button @click="activeTab = 'timeline'" :class="activeTab === 'timeline' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs transition-all uppercase tracking-widest whitespace-nowrap">
            <span class="material-symbols-outlined text-sm">history</span>
            {{ __('cases.tabs.timeline') }}
        </button>
        <button @click="activeTab = 'billing'" :class="activeTab === 'billing' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs transition-all uppercase tracking-widest whitespace-nowrap">
            <span class="material-symbols-outlined text-sm">receipt_long</span>
            {{ __('cases.tabs.billing') }}
        </button>
    </div>

    <!-- 📁 Tab Content Containers -->
    <div class="mt-6">
        
        <!-- 🏠 Overview Tab -->
        <div x-show="activeTab === 'overview'" class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-cloak>
            <div class="lg:col-span-2 space-y-6">
                <!-- Case Information -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('cases.info.section_title') }}</h2>
                        @php
                            $statusClasses = match($case->status) {
                                'open' => 'bg-emerald-50 text-emerald-600',
                                'pending' => 'bg-amber-50 text-amber-600',
                                'closed' => 'bg-slate-100 text-slate-600',
                                default => 'bg-slate-50 text-slate-500'
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $statusClasses }}">
                            {{ __('cases.status.' . $case->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <div class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.info.started_at') }}</div>
                            <div class="text-sm font-bold text-[#1A2B4B]">{{ $case->started_at ? $case->started_at->format('M d, Y') : '-' }}</div>
                        </div>
                        <div class="space-y-1">
                            <div class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.info.closed_at') }}</div>
                            <div class="text-sm font-bold text-[#1A2B4B]">{{ $case->closed_at ? $case->closed_at->format('M d, Y') : '-' }}</div>
                        </div>
                    </div>

                    <div class="space-y-1 pt-4 border-t border-slate-50">
                        <div class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.info.description') }}</div>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $case->description ?: __('cases.info.no_description') }}</p>
                    </div>
                </div>

                <!-- 🧠 Moroccan Legal Template Engine (Quick Access in Overview) -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 overflow-hidden" 
                     x-data="{ 
                        selectedTemplate: '',
                        isPreviewLoading: false,
                        showPreviewModal: false,
                        previewContent: '',
                        async fetchPreview() {
                            if(!this.selectedTemplate) return;
                            this.isPreviewLoading = true;
                            this.showPreviewModal = true;
                            this.previewContent = '';
                            
                            try {
                                const response = await fetch('{{ route('cases.preview-document', ['locale' => app()->getLocale(), 'case' => $case->id]) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({ template_id: this.selectedTemplate })
                                });
                                const data = await response.json();
                                if(data.content) {
                                    this.previewContent = data.content;
                                } else {
                                    this.previewContent = '<p class=\'text-red-500 font-bold p-4 text-center\'>' + (data.error || 'Failed to load preview') + '</p>';
                                }
                            } catch (e) {
                                this.previewContent = '<p class=\'text-red-500 font-bold p-4 text-center\'>Network error occurred</p>';
                            } finally {
                                this.isPreviewLoading = false;
                            }
                        }
                     }">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined">auto_stories</span>
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('documents.generate.title') ?? 'Legal Engine' }}</h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase">{{ __('documents.taxonomy.subtitle') ?? 'Moroccan Legal Taxonomy' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($categories as $category)
                            @php $catTemplates = $templates->get($category->id, collect()); @endphp
                            @if($catTemplates->count() > 0)
                            <div x-data="{ open: false }" class="border border-slate-50 rounded-2xl overflow-hidden bg-slate-50/20">
                                <button @click="open = !open" class="w-full p-4 flex items-center justify-between hover:bg-white transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white" style="background-color: {{ $category->color ?: '#1A2B4B' }}">
                                            <span class="material-symbols-outlined text-sm">{{ $category->icon ?: 'folder' }}</span>
                                        </div>
                                        <div class="text-start">
                                            <div class="text-xs font-black text-[#1A2B4B]">{{ $category->name }}</div>
                                            <div class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter">{{ $catTemplates->count() }} {{ __('documents.templates') ?? 'Templates' }}</div>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                </button>
                                <div x-show="open" x-collapse x-cloak class="p-3 bg-white border-t border-slate-50 space-y-2">
                                    @foreach($catTemplates as $template)
                                    <div class="group p-3 border border-slate-50 rounded-xl hover:border-primary/20 hover:bg-primary/5 transition-all cursor-pointer flex items-center justify-between"
                                         @click="selectedTemplate = '{{ $template->id }}'">
                                        <div class="flex items-center gap-3">
                                            <div class="w-2 h-2 rounded-full" :class="selectedTemplate == '{{ $template->id }}' ? 'bg-primary' : 'bg-slate-200'"></div>
                                            <span class="text-xs font-bold text-slate-600 group-hover:text-primary">{{ $template->name }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>

                    <form action="{{ route('cases.generate-document', ['locale' => app()->getLocale(), 'case' => $case->id]) }}" method="POST" class="mt-6 pt-6 border-t border-slate-50 space-y-4">
                        @csrf
                        <input type="hidden" name="template_id" x-model="selectedTemplate">
                        <button type="submit" :disabled="!selectedTemplate" class="w-full py-4 bg-[#1A2B4B] text-white rounded-2xl font-black text-xs hover:shadow-lg disabled:opacity-50 transition-all flex items-center justify-center gap-2 uppercase tracking-widest group">
                            <span class="material-symbols-outlined group-hover:animate-pulse">bolt</span>
                            {{ __('documents.generate.submit') ?? 'Generate Professional Document' }}
                        </button>
                    </form>
                </div>
            </div>

            {{-- Right Column --}}
            <div class="space-y-6">
                <!-- Client Info Card -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="bg-slate-50/50 p-4 border-b border-slate-100">
                        <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.client_card.title') }}</h3>
                    </div>
                    <div class="p-6 text-center space-y-4">
                        <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center text-primary text-2xl font-black mx-auto">
                            {{ $case->client->initials() }}
                        </div>
                        <div>
                            <h4 class="text-lg font-black text-[#1A2B4B]">{{ $case->client->name }}</h4>
                            <div class="text-xs text-slate-400 font-bold uppercase tracking-wider">{{ $case->client->type }}</div>
                        </div>
                        <a href="{{ route('clients.show', ['locale' => app()->getLocale(), 'client' => $case->client->id]) }}" class="block w-full py-2.5 bg-slate-50 text-[#1A2B4B] rounded-xl font-bold text-xs hover:bg-slate-100 transition-all uppercase tracking-widest">
                            {{ __('cases.client_card.view_profile') }}
                        </a>
                    </div>
                </div>

                <!-- Linked Tasks -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('cases.tasks.section_title') }}</h3>
                        <a href="{{ route('tasks.create', ['locale' => app()->getLocale(), 'case_id' => $case->id]) }}" class="text-primary hover:bg-primary/5 p-1 rounded transition-all">
                            <span class="material-symbols-outlined text-lg">add</span>
                        </a>
                    </div>
                    <div class="space-y-3">
                        @forelse($case->tasks as $task)
                        <div class="p-3 bg-slate-50/50 rounded-2xl border border-slate-100 flex items-center justify-between group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center text-[#1A2B4B]">
                                    <span class="material-symbols-outlined text-[18px]">assignment</span>
                                </div>
                                <div class="text-xs font-bold text-[#1A2B4B]">{{ $task->title }}</div>
                            </div>
                            @if($task->status == 'completed')
                                <span class="material-symbols-outlined text-emerald-500 text-lg">check_circle</span>
                            @else
                                <span class="material-symbols-outlined text-slate-200 text-lg">radio_button_unchecked</span>
                            @endif
                        </div>
                        @empty
                        <div class="text-center py-4 text-slate-400 text-[11px] italic">{{ __('cases.tasks.no_tasks') }}</div>
                        @endforelse
                    </div>
                </div>

                {{-- 🧠 Contextual AI Chat --}}
                @livewire('cases.case-chat-assistant', ['case' => $case])
            </div>
        </div>

        <!-- 👥 Parties Tab -->
        <div x-show="activeTab === 'parties'" x-cloak class="animate-in fade-in slide-in-from-bottom-4 duration-500">
            @livewire('cases.parties-manager', ['caseId' => $case->id])
        </div>

        <!-- ⚖️ Hearings Tab -->
        <div x-show="activeTab === 'hearings'" x-cloak class="animate-in fade-in slide-in-from-bottom-4 duration-500">
            @livewire('cases.hearings-index', ['caseId' => $case->id])
        </div>

        <!-- 📁 Documents Tab -->
        <div x-show="activeTab === 'documents'" x-cloak>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden" 
                 x-data="{ showUploadModal: false, fileName: '' }">
                <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <span class="material-symbols-outlined">folder_open</span>
                        </div>
                        <h2 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('documents.section_title') }}</h2>
                    </div>
                    <button @click="showUploadModal = true; fileName = ''" class="flex items-center gap-2 bg-[#1A2B4B] text-white px-4 py-2 rounded-xl font-bold text-xs hover:bg-opacity-90 transition-all shadow-sm">
                        <span class="material-symbols-outlined text-sm">upload_file</span>
                        {{ __('documents.upload') }}
                    </button>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @forelse($case->documents as $doc)
                        <div class="flex items-center justify-between p-4 bg-white border border-slate-100 rounded-2xl hover:border-primary/30 hover:shadow-md transition-all group">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-2xl">description</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-[#1A2B4B] truncate max-w-[150px]">{{ $doc->name }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">{{ $doc->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('documents.download', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-600 flex items-center justify-center hover:bg-primary hover:text-white transition-all shadow-sm">
                                    <span class="material-symbols-outlined text-sm">download</span>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full py-12 text-center text-slate-400 italic">{{ __('documents.empty') }}</div>
                        @endforelse
                    </div>
                </div>

                <!-- Simple Upload Modal Integration (Reusing logic from original) -->
                <div x-show="showUploadModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2B4B]/40 backdrop-blur-sm" x-cloak>
                    <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden" @click.away="showUploadModal = false">
                        <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                            <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('documents.upload') }}</h3>
                            <button @click="showUploadModal = false" class="text-slate-400 hover:text-red-500 transition-colors">
                                <span class="material-symbols-outlined">close</span>
                            </button>
                        </div>
                        <form action="{{ route('documents.store', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                            @csrf
                            <input type="hidden" name="case_id" value="{{ $case->id }}">
                            <div class="space-y-1">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.name') }}</label>
                                <input type="text" name="name" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm" placeholder="e.g. Identity Document">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.file') }}</label>
                                <input type="file" name="file" required class="w-full text-xs text-slate-500">
                            </div>
                            <button type="submit" class="w-full py-4 bg-primary text-white rounded-2xl font-black text-sm hover:shadow-lg transition-all uppercase tracking-widest">
                                {{ __('documents.upload') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- 💰 Expenses Tab (Matter Accounting) -->
        <div x-show="activeTab === 'expenses'" x-cloak>
            @livewire('cases.case-expenses-tab', ['caseId' => $case->id])
        </div>

        <!-- 🕰️ Timeline Tab -->
        <div x-show="activeTab === 'timeline'" x-cloak>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
                <h2 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider mb-8">{{ __('cases.activities.section_title') }}</h2>
                <div class="space-y-8 relative before:absolute before:inset-0 before:start-4 before:h-full before:w-[1px] before:bg-slate-100">
                    @forelse($case->activities as $activity)
                    @php
                        $isAiEvent = str_contains(strtolower($activity->label), 'ai') || str_contains($activity->label, 'الذكاء الاصطناعي') || str_contains($activity->label, 'استخراج');
                    @endphp
                    <div class="relative ps-10 group">
                        @if($isAiEvent)
                            <div class="absolute start-0 top-0 w-8 h-8 rounded-full bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center text-emerald-500 z-10 shadow-sm animate-pulse-slow">
                                <span class="material-symbols-outlined text-[16px]">auto_awesome</span>
                            </div>
                        @else
                            <div class="absolute start-0 top-0 w-8 h-8 rounded-full bg-white border-2 border-slate-100 flex items-center justify-center text-slate-400 z-10 group-hover:border-primary group-hover:text-primary transition-all">
                                <span class="material-symbols-outlined text-[16px]">history</span>
                            </div>
                        @endif
                        <div class="flex flex-col">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm font-bold {{ $isAiEvent ? 'text-[#00695C]' : 'text-[#1A2B4B]' }}">
                                    @if($isAiEvent) 🤖 @endif {{ $activity->label }}
                                </span>
                                <span class="text-[10px] font-medium text-slate-400">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-[11px] {{ $isAiEvent ? 'text-[#004D40] font-bold bg-[#E0F2F1] w-fit px-2 py-0.5 rounded mt-1' : 'text-slate-500 font-medium' }}">
                                {{ $activity->user->name ?? 'النظام الذكي' }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-slate-400 text-sm italic">{{ __('cases.activities.no_activities') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- 💳 Billing Tab -->
        <div x-show="activeTab === 'billing'" x-cloak class="animate-in fade-in slide-in-from-bottom-4 duration-500">
            @livewire('cases.case-billing-tab', ['case' => $case])
        </div>

    </div>
</div>
    </div>

    <!-- Preview Modal -->
    <div x-show="showPreviewModal" 
         class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-[#1A2B4B]/60 backdrop-blur-md"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         @click.self="showPreviewModal = false">
        
        <div class="bg-white rounded-3xl w-full max-w-4xl max-h-[90vh] shadow-2xl overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary">description</span>
            <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">معاينة الوثيقة</h3>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="window.print()" class="p-2 text-slate-400 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">print</span>
                    </button>
                    <button @click="showPreviewModal = false" class="text-slate-400 hover:text-red-500 transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
            </div>
            
            <div class="flex-1 overflow-y-auto p-8 bg-slate-100/50">
                <div x-show="isPreviewLoading" class="flex flex-col items-center justify-center py-20 gap-4">
                    <div class="w-12 h-12 border-4 border-primary/20 border-t-primary rounded-full animate-spin"></div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">جار تحميل الوثيقة...</p>
                </div>
                
                <div x-show="!isPreviewLoading" 
                     class="bg-white shadow-sm border border-slate-200 rounded-xl p-12 min-h-full mx-auto max-w-[210mm] prose prose-sm"
                     x-html="previewContent">
                </div>
            </div>

            <div class="p-6 border-t border-slate-50 flex justify-end bg-slate-50/50">
                <button @click="showPreviewModal = false" class="px-6 py-2.5 bg-[#1A2B4B] text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:opacity-90 transition-all">
                    إغلاق
                </button>
            </div>
        </div>
    </div>
@endsection
