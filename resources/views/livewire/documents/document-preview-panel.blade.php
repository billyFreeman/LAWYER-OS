<div class="h-full flex flex-col">
    @if($documentId && $document)
        <div class="flex-1 overflow-y-auto p-6 space-y-6 scrollbar-thin">
            <!-- Header Info -->
            <div class="flex items-start justify-between border-b border-slate-100 pb-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 text-[10px] font-bold tracking-wide rounded-full uppercase {{ $document->is_confidential ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-[#1A2B4B]/10 text-[#1A2B4B] border border-[#1A2B4B]/20' }}">
                            {{ $document->is_confidential ? __('سري للغاية') : __('عام') }}
                        </span>
                        <span class="px-2.5 py-0.5 text-[10px] font-bold tracking-wide rounded-full uppercase bg-[#00695C]/10 text-[#00695C] border border-[#00695C]/20">
                            {{ $document->mime_type ?: 'PDF' }}
                        </span>
                    </div>
                    <h2 class="text-base font-bold text-slate-800 leading-tight mt-2">{{ $name }}</h2>
                    <p class="text-xs text-slate-400 font-medium">
                        {{ __('حجم الملف:') }} {{ number_format($document->size / 1024, 1) }} KB | {{ __('تاريخ الرفع:') }} {{ $document->created_at->format('Y-m-d') }}
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <button wire:click="toggleStar" class="p-2 rounded-xl transition-all duration-200 hover:bg-amber-50 group">
                        <span class="material-symbols-outlined {{ $isStarred ? 'fill-amber-400 text-amber-400' : 'text-slate-400 group-hover:text-amber-500' }}">star</span>
                    </button>
                    <button wire:click="toggleConfidential" class="p-2 rounded-xl transition-all duration-200 hover:bg-red-50 group">
                        <span class="material-symbols-outlined {{ $isConfidential ? 'text-red-500 fill-red-500' : 'text-slate-400 group-hover:text-red-500' }}">security</span>
                    </button>
                </div>
            </div>

            <!-- Messages -->
            @if($successMessage)
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 text-xs px-4 py-3 rounded-xl flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span>
                    <span>{{ $successMessage }}</span>
                </div>
            @endif

            @if($errorMessage)
                <div class="bg-red-50 border border-red-100 text-red-800 text-xs px-4 py-3 rounded-xl flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-red-600">error</span>
                    <span>{{ $errorMessage }}</span>
                </div>
            @endif

            <!-- AI Summary Card -->
            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200/60 pb-3">
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <span class="material-symbols-outlined text-indigo-500 text-[18px]">psychology</span>
                        {{ __('الملخص الذكي للمستند') }}
                    </h3>
                    <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-full">
                        {{ __('Gemini Pro') }}
                    </span>
                </div>
                <textarea wire:model.defer="aiSummary" rows="4" class="w-full p-3 text-xs bg-white border border-slate-200 rounded-xl focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] text-slate-700 leading-relaxed" placeholder="ملخص الذكاء الاصطناعي للمستند..."></textarea>
            </div>

            <!-- OCR Text / Transcript Area -->
            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200/60 pb-3">
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <span class="material-symbols-outlined text-slate-500 text-[18px]">receipt_long</span>
                        {{ __('النص المستخرج عبر الماسح الضوئي (OCR)') }}
                    </h3>
                    <button wire:click="retryOcr" class="text-xs text-[#1A2B4B] hover:text-[#00695C] font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">autorenew</span>
                        {{ __('إعادة معالجة') }}
                    </button>
                </div>
                <div class="max-h-60 overflow-y-auto bg-white border border-slate-200 rounded-xl p-3 text-[11px] font-mono text-slate-600 whitespace-pre-wrap leading-loose scrollbar-thin">
                    {{ $document->generation_metadata['ocr_text'] ?? __('لا يتوفر نص مستخرج حالياً.') }}
                </div>
            </div>

            <!-- Extracted Deadlines & Actionable Integrations -->
            <div class="bg-white border border-slate-100 shadow-sm rounded-2xl p-5 space-y-4">
                <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="material-symbols-outlined text-amber-500 text-[18px]">calendar_month</span>
                    {{ __('المواعيد والاستحقاقات المستخرجة') }}
                </h3>

                <div class="space-y-3">
                    <!-- Hearing Date -->
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ __('تاريخ الجلسة القادمة') }}</span>
                            <input type="text" wire:model.defer="nextHearingDate" class="block w-full text-xs font-bold text-slate-700 bg-transparent border-0 p-0 focus:ring-0" placeholder="YYYY-MM-DD">
                        </div>
                        @if($nextHearingDate)
                            <button wire:click="createHearing" class="px-3 py-1.5 bg-[#1A2B4B] hover:bg-[#1A2B4B]/95 text-white text-xs font-bold rounded-lg transition-all duration-200 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">gavel</span>
                                {{ __('جدولة جلسة') }}
                            </button>
                        @endif
                    </div>

                    <!-- Appeal Deadline -->
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ __('آخر أجل للاستئناف') }}</span>
                            <input type="text" wire:model.defer="appealDeadline" class="block w-full text-xs font-bold text-slate-700 bg-transparent border-0 p-0 focus:ring-0" placeholder="YYYY-MM-DD">
                        </div>
                        @if($appealDeadline)
                            <button wire:click="createAppealTask" class="px-3 py-1.5 bg-[#00695C] hover:bg-[#00695C]/95 text-white text-xs font-bold rounded-lg transition-all duration-200 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">assignment</span>
                                {{ __('مهمة استئناف') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Client / CIN Specific Integrations -->
            @if($document->generation_metadata['ai_classification'] ?? '' === 'CIN_card')
                <div class="bg-emerald-50/50 border border-emerald-100 rounded-2xl p-5 space-y-4">
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2 border-b border-emerald-100 pb-3">
                        <span class="material-symbols-outlined text-emerald-600 text-[18px]">badge</span>
                        {{ __('إجراءات بطاقة التعريف الوطنية (CIN)') }}
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ __('تم التعرف على هذا المستند كبطاقة تعريف وطنية مغربية. يمكنك استيراد البيانات المستخرجة مباشرة لإنشاء ملف تعريف عميل جديد في الـ CRM.') }}
                    </p>
                    <button wire:click="createClientFromCin" class="w-full py-2.5 bg-[#00695C] hover:bg-[#00695C]/95 text-white text-xs font-bold rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">person_add</span>
                        {{ __('تسجيل العميل في الـ CRM') }}
                    </button>
                </div>
            @endif

            <!-- Tags -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">{{ __('الوسوم (مفصولة بفاصلة)') }}</label>
                <input type="text" wire:model.defer="tagsInput" class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] text-slate-800" placeholder="عقاري, تجاري, حكم تمهيدي...">
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="border-t border-slate-100 p-6 bg-slate-50/50 rounded-b-2xl flex items-center gap-3">
            <button wire:click="saveChanges" class="flex-1 py-2.5 bg-[#1A2B4B] hover:bg-[#1A2B4B]/95 text-white text-xs font-bold rounded-xl transition-all duration-200 shadow-sm flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[16px]">save</span>
                {{ __('حفظ التغييرات') }}
            </button>
            <a href="{{ route('documents.download', ['document' => $document->id]) }}" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-bold rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[16px]">download</span>
                {{ __('تحميل') }}
            </a>
        </div>
    @else
        <div class="flex-1 flex flex-col items-center justify-center p-12 text-center space-y-4">
            <div class="w-16 h-16 rounded-full bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400">
                <span class="material-symbols-outlined text-[32px]">dock_to_left</span>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-700">{{ __('لم يتم اختيار مستند') }}</h4>
                <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto leading-relaxed">
                    {{ __('اختر أي مستند من القائمة الجانبية لعرض تفاصيل التحليل الذكي، وملخص OCR، والمواعيد المستخرجة.') }}
                </p>
            </div>
        </div>
    @endif
</div>
