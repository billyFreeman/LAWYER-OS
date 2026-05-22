<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden" dir="rtl">
    <!-- Wizard Header -->
    <div class="bg-slate-50 border-b border-slate-200 p-4 sm:p-6 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-[#1A2B4B] flex items-center gap-2">
                <span class="material-symbols-outlined text-[#00695C]">upload_file</span>
                الرفع الذكي للمستندات
            </h2>
            <p class="text-xs text-slate-500 mt-1">يتم استخراج البيانات، الأطراف، والمواعيد تلقائياً باستخدام الذكاء الاصطناعي.</p>
        </div>
        <!-- Step Indicators -->
        <div class="hidden sm:flex items-center gap-2 text-sm font-bold">
            <span class="{{ $step >= 1 ? 'text-[#00695C]' : 'text-slate-300' }}">1. الرفع</span>
            <span class="material-symbols-outlined text-slate-300 text-[16px]">chevron_left</span>
            <span class="{{ $step >= 2 ? 'text-[#00695C]' : 'text-slate-300' }}">2. تحليل الذكاء الاصطناعي</span>
            <span class="material-symbols-outlined text-slate-300 text-[16px]">chevron_left</span>
            <span class="{{ $step >= 3 ? 'text-[#00695C]' : 'text-slate-300' }}">3. المراجعة والاعتماد</span>
        </div>
    </div>

    <div class="p-6">
        {{-- STEP 1: UPLOAD FORM --}}
        @if($step === 1)
            <form wire:submit.prevent="processUpload" class="space-y-6">
                <!-- Drag & Drop Area Placeholder / File Input -->
                <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center hover:bg-slate-50 transition-colors {{ $file ? 'bg-emerald-50 border-emerald-300' : '' }}">
                    @if(!$file)
                        <span class="material-symbols-outlined text-5xl text-slate-300 mb-3">cloud_upload</span>
                        <p class="font-bold text-slate-600">اسحب وأفلت المستند هنا، أو اضغط للاختيار</p>
                        <p class="text-xs text-slate-400 mt-1">يدعم PDF, JPG, PNG (الحد الأقصى 20MB)</p>
                    @else
                        <span class="material-symbols-outlined text-5xl text-emerald-500 mb-3">task</span>
                        <p class="font-bold text-emerald-800">{{ $file->getClientOriginalName() }}</p>
                        <p class="text-xs text-emerald-600 mt-1">{{ number_format($file->getSize() / 1024 / 1024, 2) }} MB</p>
                    @endif
                    <input type="file" wire:model.live="file" class="hidden" id="smart-upload-file">
                    <div class="mt-4">
                        <label for="smart-upload-file" class="cursor-pointer px-4 py-2 bg-[#1A2B4B] text-white text-sm font-bold rounded-lg shadow hover:bg-[#2A3B5B] transition-colors">
                            {{ $file ? 'تغيير الملف' : 'اختر ملفاً' }}
                        </label>
                    </div>
                    @error('file') <span class="block mt-2 text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                </div>

                @if($file)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">اسم المستند</label>
                            <input type="text" wire:model="documentName" class="w-full text-sm rounded-lg border-slate-300 focus:ring-[#00695C] focus:border-[#00695C]" placeholder="أدخل اسم المستند (سيظهر في النظام)">
                            @error('documentName') <span class="text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ربط بقضية (اختياري)</label>
                            <select wire:model="caseId" class="w-full text-sm rounded-lg border-slate-300 focus:ring-[#00695C] focus:border-[#00695C]">
                                <option value="">بدون ربط بقضية...</option>
                                @foreach($this->activeCases as $case)
                                    <option value="{{ $case->id }}">{{ $case->case_number }} - {{ $case->client->name ?? 'بدون موكل' }}</option>
                                @endforeach
                            </select>
                            @error('caseId') <span class="text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit" wire:loading.attr="disabled" class="flex items-center gap-2 px-6 py-2.5 bg-[#00695C] text-white text-sm font-bold rounded-lg shadow-sm hover:bg-[#004D40] transition-colors">
                            <span wire:loading.remove class="material-symbols-outlined text-[18px]">auto_awesome</span>
                            <span wire:loading class="animate-spin inline-block w-4 h-4 border-2 border-current border-t-transparent rounded-full" role="status" aria-label="loading"></span>
                            <span wire:loading.remove>رفع وتحليل بالذكاء الاصطناعي</span>
                            <span wire:loading>جاري الرفع والمعالجة...</span>
                        </button>
                    </div>
                @endif
            </form>
        @endif

        {{-- STEP 2: PROCESSING --}}
        @if($step === 2)
            <div class="text-center py-12" wire:poll.2s="checkStatus">
                <div class="relative w-24 h-24 mx-auto mb-6">
                    <div class="absolute inset-0 border-4 border-slate-100 rounded-full"></div>
                    <div class="absolute inset-0 border-4 border-[#00695C] rounded-full border-t-transparent animate-spin"></div>
                    <span class="material-symbols-outlined absolute inset-0 flex items-center justify-center text-3xl text-[#00695C] animate-pulse">smart_toy</span>
                </div>
                <h3 class="text-xl font-black text-[#1A2B4B] mb-2">جاري التحليل...</h3>
                <p class="text-sm text-slate-500">يقوم محرك الذكاء الاصطناعي باستخراج البيانات وفهم محتوى المستند.</p>
                <div class="mt-6 flex justify-center gap-2">
                    <span class="px-3 py-1 bg-[#E0F2F1] text-[#00695C] text-xs font-bold rounded-full">استخراج OCR</span>
                    <span class="px-3 py-1 bg-slate-100 text-slate-500 text-xs font-bold rounded-full animate-pulse">تحليل سياقي</span>
                    <span class="px-3 py-1 bg-slate-100 text-slate-500 text-xs font-bold rounded-full">تدقيق البيانات</span>
                </div>
            </div>
        @endif

        {{-- STEP 3: RESULT --}}
        @if($step === 3)
            <div class="text-center py-8">
                @if($processingStatus === 'requires_review')
                    <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-4xl text-amber-500">rule</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 mb-2">تم التحليل - يتطلب المراجعة</h3>
                    <p class="text-sm text-slate-500 mb-6">وجد الذكاء الاصطناعي بيانات دقيقة تتطلب تأكيدك البشري قبل الحفظ النهائي.</p>
                    <a href="{{ route('documents.ai.review', ['locale' => app()->getLocale(), 'document' => $documentId]) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#1A2B4B] text-white font-bold rounded-lg shadow hover:bg-[#2A3B5B] transition-colors">
                        مراجعة البيانات المستخرجة
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    </a>
                @elseif($processingStatus === 'completed')
                    <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 font-bold">
                        <span class="material-symbols-outlined text-3xl text-emerald-500 animate-bounce">check_circle</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 mb-1">تم التحليل والاعتماد بنجاح</h3>
                    <p class="text-xs text-slate-500 mb-6 font-bold">تم استخراج البيانات بثقة عالية وأُضيفت للمستند تلقائياً.</p>

                    @if($extractedData && isset($extractedData['extracted_suggestions']))
                        @php
                            $suggestions = $extractedData['extracted_suggestions'];
                            $confidencePct = intval(($suggestions['confidence'] ?? 1.0) * 100);
                        @endphp
                        
                        <!-- Premium AI Extraction Showcase Card -->
                        <div class="text-right bg-slate-50 border border-slate-200 rounded-xl p-5 mb-6 max-w-3xl mx-auto shadow-sm">
                            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4 font-bold">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-md flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">auto_awesome</span>
                                        تصنيف: {{ ($extractedData['ai_classification'] ?? '') === 'CIN_card' ? 'بطاقة التعريف الوطنية' : 'حكم قضائي' }}
                                    </span>
                                    <span class="px-2.5 py-1 bg-[#E0F2F1] text-[#00695C] text-xs font-bold rounded-md flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">speed</span>
                                        دقة المطابقة: {{ $confidencePct }}%
                                    </span>
                                </div>
                                <span class="text-xs text-slate-400 font-medium">معرّف المستند: #{{ $documentId }}</span>
                            </div>

                            <!-- Summary -->
                            @if(!empty($suggestions['summary']))
                                <div class="mb-4 bg-white p-3 border border-slate-150 rounded-lg">
                                    <h4 class="text-xs font-bold text-[#1A2B4B] mb-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px] text-[#00695C]">description</span>
                                        ملخص المستند المستخلص:
                                    </h4>
                                    <p class="text-sm text-slate-600 leading-relaxed font-semibold">{{ $suggestions['summary'] }}</p>
                                </div>
                            @endif

                            <!-- Grid Fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                                <!-- Court -->
                                <div class="bg-white p-3 border border-slate-150 rounded-lg flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-teal-50 flex items-center justify-center text-[#00695C] font-bold">
                                        <span class="material-symbols-outlined text-[20px]">gavel</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold">المحكمة</span>
                                        <span class="text-xs font-black text-slate-700">{{ $suggestions['court_name'] ?? 'غير محدد' }}</span>
                                    </div>
                                </div>

                                <!-- Procedural Ref -->
                                <div class="bg-white p-3 border border-slate-150 rounded-lg flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold">
                                        <span class="material-symbols-outlined text-[20px]">tag</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold">المرجع القضائي</span>
                                        <span class="text-xs font-black text-slate-700" dir="ltr">{{ $suggestions['procedural_reference'] ?? 'غير محدد' }}</span>
                                    </div>
                                </div>

                                <!-- Appeal Deadline -->
                                <div class="bg-white p-3 border border-slate-150 rounded-lg flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600 font-bold">
                                        <span class="material-symbols-outlined text-[20px]">event_busy</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold">أجل الاستئناف المرصود</span>
                                        <span class="text-xs font-black text-amber-700">{{ !empty($suggestions['appeal_deadline']) ? $suggestions['appeal_deadline'] : 'غير مكتشف' }}</span>
                                    </div>
                                </div>

                                <!-- Next Hearing Date -->
                                <div class="bg-white p-3 border border-slate-150 rounded-lg flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600 font-bold">
                                        <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold">تاريخ الجلسة القادمة</span>
                                        <span class="text-xs font-black text-emerald-700">{{ !empty($suggestions['next_hearing_date']) ? $suggestions['next_hearing_date'] : 'غير مكتشف' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Parties -->
                            @if(!empty($suggestions['parties']) && is_array($suggestions['parties']))
                                <div class="mb-4">
                                    <span class="block text-xs font-bold text-slate-500 mb-1.5 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px] text-slate-400">group</span>
                                        الأطراف المكتشفة:
                                    </span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($suggestions['parties'] as $party)
                                            <span class="px-2.5 py-1 bg-white border border-slate-200 text-slate-700 text-xs font-bold rounded-lg shadow-sm">
                                                {{ $party }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- OCR Snippet Section -->
                            @if(!empty($extractedData['ocr_text']))
                                <div x-data="{ open: false }" class="border border-slate-200 rounded-lg overflow-hidden bg-white">
                                    <button @click="open = !open" type="button" class="w-full flex items-center justify-between p-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px] text-slate-400">text_snippet</span>
                                            عرض النص المستخرج كاملاً (OCR Text)
                                        </span>
                                        <span class="material-symbols-outlined transition-transform duration-200" :class="open ? 'rotate-180' : ''">keyboard_arrow_down</span>
                                    </button>
                                    <div x-show="open" x-collapse class="border-t border-slate-100 p-3 bg-slate-50">
                                        <pre class="whitespace-pre-wrap text-[11px] text-slate-500 font-mono leading-relaxed text-right font-bold" dir="auto">{{ $extractedData['ocr_text'] }}</pre>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="flex items-center justify-center gap-3 font-bold">
                        <button wire:click="approve" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#1A2B4B] text-white font-bold rounded-lg shadow-sm hover:bg-[#2A3B5B] transition-colors text-sm">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            اعتماد البيانات وحفظ الملف/المحكمة
                        </button>
                        <button wire:click="$set('step', 1); $set('file', null); $set('documentId', null); $set('extractedData', null);" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#00695C] text-white font-bold rounded-lg shadow-sm hover:bg-[#004D40] transition-colors text-sm">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                            رفع مستند جديد
                        </button>
                        <a href="{{ route('documents.index', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-white border border-slate-300 text-slate-700 font-bold rounded-lg shadow-sm hover:bg-slate-50 transition-colors text-sm">
                            الذهاب لمركز المستندات
                            <span class="material-symbols-outlined text-[18px]">folder</span>
                        </a>
                    </div>
                @elseif($processingStatus === 'failed')
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-4xl text-red-500">error</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 mb-2">فشل التحليل</h3>
                    <p class="text-sm text-slate-500 mb-6">حدث خطأ غير متوقع أثناء المعالجة، يمكنك إعادة المحاولة لاحقاً من مركز الذكاء الاصطناعي.</p>
                    <a href="{{ route('documents.ai.activity', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-slate-300 text-slate-700 font-bold rounded-lg shadow-sm hover:bg-slate-50 transition-colors">
                        الذهاب لمركز العمليات
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
