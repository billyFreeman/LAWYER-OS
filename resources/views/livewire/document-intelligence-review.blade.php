<div class="min-h-screen bg-slate-50 dark:bg-slate-950 p-6 font-sans text-slate-800 dark:text-slate-200" dir="rtl">
    
    <!-- Premium Header and Step Tracker -->
    <div class="max-w-7xl mx-auto mb-8 bg-white dark:bg-slate-900 shadow-sm border border-slate-100 dark:border-slate-800/80 rounded-2xl p-6 transition-all duration-300">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-black text-slate-900 dark:text-white flex items-center gap-2">
                    <span class="p-2.5 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 rounded-xl">
                        <i class="material-icons-outlined text-xl">auto_awesome</i>
                    </span>
                    {{ __('المساعد الذكي لمعالجة وتأسيس الأحكام القضائية') }}
                </h1>
                <p class="text-sm text-slate-500 mt-1">{{ __('معالجة وتأسيس القضايا وتوليد المهام والآجال تلقائياً بنقرة واحدة.') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-900">
                    {{ __('قيد التحليل والمراجعة القانونية') }}
                </span>
            </div>
        </div>

        <!-- Horizontal Stepper -->
        <div class="flex items-center justify-between max-w-3xl mx-auto relative pt-4">
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none" style="height: 24px;">
                <div class="w-full h-0.5 bg-slate-100 dark:bg-slate-800"></div>
            </div>

            <!-- Step 1 -->
            <button type="button" wire:click="setStep('review')" class="relative z-10 flex flex-col items-center gap-2 group focus:outline-none">
                <span class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $currentStep === 'review' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-500/20 scale-110' : 'bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700' }}">
                    1
                </span>
                <span class="text-xs font-bold {{ $currentStep === 'review' ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400' }}">
                    {{ __('مراجعة المستخرجات') }}
                </span>
            </button>

            <!-- Step 2 -->
            <button type="button" wire:click="setStep('link_client')" class="relative z-10 flex flex-col items-center gap-2 group focus:outline-none" {{ empty($suggestions) ? 'disabled' : '' }}>
                <span class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $currentStep === 'link_client' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-500/20 scale-110' : 'bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700' }}">
                    2
                </span>
                <span class="text-xs font-bold {{ $currentStep === 'link_client' ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400' }}">
                    {{ __('تأكيد وربط العميل') }}
                </span>
            </button>

            <!-- Step 3 -->
            <button type="button" wire:click="setStep('create_case')" class="relative z-10 flex flex-col items-center gap-2 group focus:outline-none" {{ empty($suggestions) ? 'disabled' : '' }}>
                <span class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $currentStep === 'create_case' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-500/20 scale-110' : 'bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700' }}">
                    3
                </span>
                <span class="text-xs font-bold {{ $currentStep === 'create_case' ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400' }}">
                    {{ __('تأسيس ملف القضية') }}
                </span>
            </button>
        </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto">
        
        <!-- STEP 1: REVIEW EXTRACTED METADATA -->
        @if($currentStep === 'review')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: Original Scan & Scanned Text -->
                <div class="lg:col-span-5 bg-white dark:bg-slate-900 shadow-xl rounded-2xl p-6 border border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3 mb-4">
                        <h2 class="text-base font-bold text-slate-800 dark:text-white flex items-center gap-1.5">
                            <i class="material-icons-outlined text-lg">visibility</i>
                            {{ __('المستند والتحليل الأصلي') }}
                        </h2>
                        <span class="text-xs font-mono text-slate-400 bg-slate-50 dark:bg-slate-800 px-2 py-0.5 rounded">{{ $document->name }}</span>
                    </div>

                    <!-- PDF Preview / OCR Text Box -->
                    <div class="space-y-6">
                        <div class="w-full bg-slate-50 dark:bg-slate-800/40 border border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-6 flex justify-center items-center h-48">
                            <div class="text-center">
                                <span class="material-icons text-slate-400 text-4xl mb-1 animate-pulse">picture_as_pdf</span>
                                <p class="text-xs text-slate-500 dark:text-slate-400 font-bold mb-2">{{ __('ملف الحكم بصيغة PDF') }}</p>
                                <a href="{{ route('documents.download', ['document' => $document->id]) }}" class="inline-flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-white text-xs px-3 py-1.5 rounded-lg font-bold transition-all duration-200">
                                    <i class="material-icons text-sm">download</i>
                                    {{ __('تحميل المستند الأصلي') }}
                                </a>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 flex items-center gap-1">
                                <i class="material-icons text-sm">text_fields</i>
                                {{ __('النص المستخرج (OCR)') }}
                            </h3>
                            <div class="bg-slate-50 dark:bg-slate-800/20 border border-slate-100 dark:border-slate-800 rounded-xl p-4 font-mono text-xs leading-relaxed text-slate-600 dark:text-slate-400 max-h-96 overflow-y-auto whitespace-pre-wrap select-all">
                                {{ $document->generation_metadata['ocr_text'] ?? __('لا يوجد نص متاح حالياً.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: High-Fidelity Review Cards -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- Confidence score banner -->
                    <div class="p-4 bg-emerald-50/40 dark:bg-emerald-950/20 border border-emerald-100/45 dark:border-emerald-900 rounded-2xl flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5">
                            <span class="p-1.5 bg-emerald-500 text-white rounded-lg text-xs font-bold flex items-center">
                                <i class="material-icons text-sm">bolt</i>
                            </span>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 dark:text-white">{{ __('ثقة استخراج الذكاء الاصطناعي') }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5">{{ __('مستخرجات ذكية مطابقة للمتطلبات القضائية المغربية.') }}</p>
                            </div>
                        </div>
                        <span class="text-base font-black text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950 px-3 py-1 rounded-xl">
                            {{ $confidence * 100 }}%
                        </span>
                    </div>

                    <!-- AI Summary Card -->
                    <div class="bg-white dark:bg-slate-900 shadow-xl rounded-2xl p-6 border border-slate-100 dark:border-slate-800/80">
                        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <i class="material-icons-outlined text-base">summarize</i>
                            {{ __('ملخص الحكم الصادر') }}
                        </h3>
                        <textarea wire:model.blur="suggestions.summary" rows="4" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 text-slate-800 dark:text-white leading-relaxed"></textarea>
                    </div>

                    <!-- 1. Judicial Metadata Card -->
                    <div class="bg-white dark:bg-slate-900 shadow-xl rounded-2xl p-6 border border-slate-100 dark:border-slate-800/80">
                        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-1.5 border-b border-slate-100 dark:border-slate-800 pb-2">
                            <i class="material-icons-outlined text-base">gavel</i>
                            {{ __('المعطيات القضائية للملف') }}
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('المحكمة') }}</label>
                                <input type="text" wire:model.blur="suggestions.court_name" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('رقم الملف المرجعي') }}</label>
                                <input type="text" wire:model.blur="suggestions.case_number" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-mono font-semibold text-slate-800 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('رقم الحكم') }}</label>
                                <input type="text" wire:model.blur="suggestions.judgment_number" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-mono font-semibold text-slate-800 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('الغرفة') }}</label>
                                <input type="text" wire:model.blur="suggestions.chamber" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 text-slate-800 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- 2. Parties details Card -->
                    <div class="bg-white dark:bg-slate-900 shadow-xl rounded-2xl p-6 border border-slate-100 dark:border-slate-800/80">
                        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-1.5 border-b border-slate-100 dark:border-slate-800 pb-2">
                            <i class="material-icons-outlined text-base">people</i>
                            {{ __('أطراف الدعوى والهويات المستخرجة') }}
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('المدعي (الموكل)') }}</label>
                                <input type="text" wire:model.blur="suggestions.plaintiff_name" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('المدعى عليه (الخصم)') }}</label>
                                <input type="text" wire:model.blur="suggestions.defendant_name" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('رقم بطاقة التعريف (CIN)') }}</label>
                                <input type="text" wire:model.blur="suggestions.cin" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-mono font-semibold text-slate-800 dark:text-white uppercase">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('رقم الهاتف') }}</label>
                                <input type="text" wire:model.blur="suggestions.phone" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- 3. Financial Metadata Card -->
                    <div class="bg-white dark:bg-slate-900 shadow-xl rounded-2xl p-6 border border-slate-100 dark:border-slate-800/80">
                        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-1.5 border-b border-slate-100 dark:border-slate-800 pb-2">
                            <i class="material-icons-outlined text-base">monetization_on</i>
                            {{ __('المعطيات المالية المحكوم بها') }}
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('المبلغ المحكوم به (درهم)') }}</label>
                                <input type="text" wire:model.blur="suggestions.awarded_amount" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-emerald-600 dark:text-emerald-400">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('المصاريف والرسوم القضائية') }}</label>
                                <input type="text" wire:model.blur="suggestions.legal_fees" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 text-slate-800 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- 4. Procedural Deadlines Card -->
                    <div class="bg-white dark:bg-slate-900 shadow-xl rounded-2xl p-6 border border-slate-100 dark:border-slate-800/80">
                        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-1.5 border-b border-slate-100 dark:border-slate-800 pb-2">
                            <i class="material-icons-outlined text-base">event_note</i>
                            {{ __('الآجال والتواريخ القانونية') }}
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-rose-600 mb-1">{{ __('أجل الطعن بالاستئناف') }}</label>
                                <input type="text" wire:model.blur="suggestions.appeal_deadline" class="w-full text-sm rounded-lg border-red-200 dark:border-red-900 dark:bg-slate-800 focus:border-rose-500 focus:ring-rose-500 text-rose-600 font-semibold">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-amber-600 mb-1">{{ __('أجل التنفيذ الجبري') }}</label>
                                <input type="text" wire:model.blur="suggestions.execution_deadline" class="w-full text-sm rounded-lg border-amber-200 dark:border-amber-900 dark:bg-slate-800 focus:border-amber-500 focus:ring-amber-500 text-amber-600 font-semibold">
                            </div>
                        </div>
                    </div>

                    <!-- AI Action Center -->
                    <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-xl flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div>
                            <h4 class="text-base font-bold">{{ __('التحقق من العميل والبدء في التأسيس') }}</h4>
                            <p class="text-xs text-slate-400 mt-1">{{ __('سينقلك هذا الخيار للتحقق من وجود العميل في النظام أو تسجيله كعميل جديد.') }}</p>
                        </div>
                        <button type="button" wire:click="setStep('link_client')"
                            class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl text-sm font-bold shadow-md shadow-emerald-500/25 transition-all duration-200 w-full sm:w-auto justify-center">
                            <span>{{ __('الاستمرار للخطوة التالية') }}</span>
                            <i class="material-icons text-sm">arrow_left</i>
                        </button>
                    </div>

                    <!-- Retry Trigger -->
                    <div class="flex justify-center mt-4">
                        <button wire:click="retry" wire:loading.attr="disabled" class="text-xs text-slate-400 hover:text-slate-600 underline flex items-center gap-1 transition-colors">
                            <span wire:loading.remove wire:target="retry" class="material-symbols-outlined text-[14px]">sync</span>
                            <span wire:loading wire:target="retry" class="material-symbols-outlined text-[14px] animate-spin">sync</span>
                            {{ __('إعادة معالجة المستند الأصلي بالذكاء الاصطناعي') }}
                        </button>
                    </div>

                </div>
            </div>

        <!-- STEP 2: CLIENT MATCHING & INTEGRATION -->
        @elseif($currentStep === 'link_client')
            <div class="max-w-4xl mx-auto space-y-6">
                <!-- Back Button -->
                <button type="button" wire:click="setStep('review')" class="inline-flex items-center gap-1 text-sm font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white transition-colors">
                    <i class="material-icons text-base">arrow_right</i>
                    {{ __('رجوع إلى مراجعة المستخرجات') }}
                </button>

                @livewire('create-client-from-judgment', ['document' => $document])
            </div>

        <!-- STEP 3: CASE ESTABLISHMENT & TASK INTAKE -->
        @elseif($currentStep === 'create_case')
            <div class="max-w-4xl mx-auto space-y-6">
                <!-- Back Button -->
                <button type="button" wire:click="setStep('link_client')" class="inline-flex items-center gap-1 text-sm font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white transition-colors">
                    <i class="material-icons text-base">arrow_right</i>
                    {{ __('رجوع إلى ربط وتأكيد العميل') }}
                </button>

                @livewire('create-case-from-judgment', ['document' => $document])
            </div>
        @endif

    </div>

</div>
