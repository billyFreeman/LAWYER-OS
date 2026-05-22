<div class="space-y-6" dir="rtl">
    <!-- Breadcrumbs & Title -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('documents.workspace', ['locale' => app()->getLocale()]) }}" class="hover:text-[#1A2B4B] transition-colors">{{ __('مستندات المكتب') }}</a>
                <span class="material-symbols-outlined text-[12px]">chevron_left</span>
                <span class="text-[#1A2B4B]">{{ __('الخزانة الرقمية الذكية') }}</span>
            </div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#1A2B4B] text-[28px]">enhanced_encryption</span>
                {{ __('الخزانة الرقمية الذكية') }}
                <span class="text-xs bg-[#1A2B4B]/10 text-[#1A2B4B] border border-[#1A2B4B]/20 font-bold px-2 py-0.5 rounded-full">
                    {{ __('مركز التحكم بالذكاء الاصطناعي') }}
                </span>
            </h1>
            <p class="text-xs text-slate-400 font-medium mt-1">
                {{ __('إدارة ذكية للمستندات القانونية بمسح ضوئي OCR متكامل، ملخصات ذكية وتتبع تلقائي للمواعيد والاستحقاقات.') }}
            </p>
        </div>
    </div>

    <!-- KPIs grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Documents Card -->
        <div class="bg-white/80 backdrop-blur-md border border-slate-100 p-5 rounded-2xl shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                <span class="material-symbols-outlined text-[24px]">folder_open</span>
            </div>
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ __('إجمالي الوثائق') }}</p>
                <h3 class="text-lg font-bold text-slate-800">{{ $totalDocsCount }}</h3>
            </div>
        </div>

        <!-- Storage Card -->
        <div class="bg-white/80 backdrop-blur-md border border-slate-100 p-5 rounded-2xl shadow-sm space-y-2 transition-all hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-[#00695C]/10 border border-[#00695C]/20 flex items-center justify-center text-[#00695C]">
                        <span class="material-symbols-outlined text-[20px]">cloud_queue</span>
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ __('المساحة المستخدمة') }}</p>
                        <h3 class="text-sm font-bold text-slate-800">{{ $storageUsedFormatted }}</h3>
                    </div>
                </div>
                <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded-md">5 GB</span>
            </div>
            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                <div class="bg-[#00695C] h-full transition-all duration-500" style="width: {{ $storagePercentage }}%"></div>
            </div>
        </div>

        <!-- AI Queue Card -->
        <div class="bg-white/80 backdrop-blur-md border border-slate-100 p-5 rounded-2xl shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                <span class="material-symbols-outlined text-[24px] {{ $processingCount > 0 ? 'animate-spin' : '' }}">psychology_alt</span>
            </div>
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ __('قيد المعالجة الذكية') }}</p>
                <h3 class="text-lg font-bold text-slate-800">{{ $processingCount }}</h3>
            </div>
        </div>

        <!-- Starred Card -->
        <div class="bg-white/80 backdrop-blur-md border border-slate-100 p-5 rounded-2xl shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 rounded-xl bg-amber-50/60 border border-amber-100 flex items-center justify-center text-amber-500">
                <span class="material-symbols-outlined text-[24px]">grade</span>
            </div>
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ __('الوثائق المميزة') }}</p>
                <h3 class="text-lg font-bold text-slate-800">{{ $starredCount }}</h3>
            </div>
        </div>
    </div>

    <!-- Filter Livewire Child Component -->
    @livewire('documents.document-filters')

    <!-- Main Workspace Split Pane -->
    <div class="grid grid-cols-1 lg:grid-cols-10 gap-6 items-start">
        
        <!-- Left Table Listing (60%) -->
        <div class="lg:col-span-6 bg-white/80 backdrop-blur-md border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-500">list_alt</span>
                    {{ __('قائمة وثائق الخزينة') }}
                </h3>
            </div>

            <!-- Documents Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-start">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="text-start py-3 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-wider w-10"></th>
                            <th class="text-start py-3 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ __('المستند') }}</th>
                            <th class="text-start py-3 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ __('القضية / العميل') }}</th>
                            <th class="text-start py-3 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ __('التحليل الذكي') }}</th>
                            <th class="text-start py-3 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-wider w-16"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($documents as $doc)
                            <tr class="hover:bg-slate-50/50 transition-colors cursor-pointer {{ $selectedDocumentId === $doc->id ? 'bg-[#1A2B4B]/5' : '' }}" wire:click="selectDocument({{ $doc->id }})">
                                <!-- Star column -->
                                <td class="py-4 px-6 text-center" wire:click.stop="toggleStar({{ $doc->id }})">
                                    <button class="focus:outline-none">
                                        <span class="material-symbols-outlined text-[18px] {{ $doc->is_starred ? 'text-amber-400 fill-amber-400' : 'text-slate-300 hover:text-amber-400' }}">star</span>
                                    </button>
                                </td>

                                <!-- Title and type -->
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-[28px] text-indigo-500">description</span>
                                        <div class="space-y-1">
                                            <h4 class="text-xs font-bold text-slate-700 max-w-[200px] truncate">{{ $doc->name }}</h4>
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <p class="text-[10px] text-slate-400 font-bold">{{ number_format($doc->size / 1024, 1) }} KB</p>
                                                @if($doc->ai_summary)
                                                    <span class="text-[9px] text-[#00695C] bg-[#00695C]/5 border border-[#00695C]/15 px-1.5 py-0.5 rounded flex items-center gap-0.5 max-w-[250px] truncate" title="{{ $doc->ai_summary }}">
                                                        <span class="material-symbols-outlined text-[10px]">auto_awesome</span>
                                                        {{ Str::limit($doc->ai_summary, 45) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Case and Client -->
                                <td class="py-4 px-6">
                                    @if($doc->case)
                                        <div class="space-y-0.5">
                                            <p class="text-xs font-bold text-slate-700 flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[14px] text-slate-400">gavel</span>
                                                {{ $doc->case->title }}
                                            </p>
                                            @if($doc->case->client)
                                                <p class="text-[10px] text-slate-400 flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[14px] text-slate-400">person</span>
                                                    {{ $doc->case->client->name }}
                                                </p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-[10px] text-amber-600 bg-amber-50 border border-amber-100 px-2 py-0.5 rounded-md font-medium">
                                            {{ __('غير مرتبطة بقضية') }}
                                        </span>
                                    @endif
                                </td>

                                <!-- AI Processing Status -->
                                <td class="py-4 px-6">
                                    @php
                                        $aiStatus = $doc->ai_processing_status;
                                        $badgeClass = $aiStatus ? $aiStatus->badgeClass() : 'bg-slate-100 text-slate-700';
                                        $labelText = $aiStatus ? $aiStatus->label() : __('معلق');
                                    @endphp
                                    <span class="px-2.5 py-0.5 text-[9px] font-bold rounded-full uppercase {{ $badgeClass }}">
                                        {{ $labelText }}
                                    </span>
                                </td>

                                <!-- Action actions -->
                                <td class="py-4 px-6 text-center" wire:click.stop>
                                    <div class="flex items-center gap-2">
                                        <button wire:click="toggleConfidential({{ $doc->id }})" class="p-1 rounded hover:bg-red-50 text-slate-400 hover:text-red-500 transition-colors">
                                            <span class="material-symbols-outlined text-[16px] {{ $doc->is_confidential ? 'text-red-500 fill-red-500' : '' }}">security</span>
                                        </button>
                                        <button onclick="confirm('هل أنت متأكد من رغبتك في حذف هذا المستند نهائياً؟') || event.stopImmediatePropagation()" wire:click="deleteDocument({{ $doc->id }})" class="p-1 rounded hover:bg-red-50 text-slate-400 hover:text-red-500 transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <span class="material-symbols-outlined text-[48px] text-slate-200">folder_off</span>
                                        <div class="space-y-0.5">
                                            <p class="text-xs font-bold text-slate-600">{{ __('لا توجد وثائق في الخزانة الرقمية') }}</p>
                                            <p class="text-[10px] text-slate-400">{{ __('جرب تعديل خيارات البحث أو قم برفع وثائق جديدة من الملفات.') }}</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($documents->hasPages())
                <div class="p-6 border-t border-slate-100">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>

        <!-- Right Side Preview Panel (40%) -->
        <div class="lg:col-span-4 bg-white/80 backdrop-blur-md border border-slate-100 rounded-2xl shadow-sm overflow-hidden sticky top-6">
            @livewire('documents.document-preview-panel')
        </div>

    </div>
</div>
