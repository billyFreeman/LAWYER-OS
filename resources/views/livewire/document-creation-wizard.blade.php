<div class="min-h-screen bg-slate-50/50 p-6">
    <div class="max-w-4xl mx-auto">

        {{-- Header --}}
        <div class="mb-8">
            <div class="flex items-center gap-2 text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3">
                <a href="{{ route('documents.workspace', ['locale' => app()->getLocale()]) }}" class="hover:text-[#1A2B4B] transition-colors">الوثائق</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-slate-600">إنشاء وثيقة جديدة</span>
            </div>
            <h1 class="text-2xl font-black text-[#1A2B4B]">معالج إنشاء الوثائق</h1>
            <p class="text-sm text-slate-500 mt-1">أنشئ وثيقة قانونية احترافية بمساعدة الذكاء الاصطناعي</p>
        </div>

        {{-- Step Indicator --}}
        <div class="flex items-center gap-0 mb-8">
            @foreach([1 => 'نوع الوثيقة', 2 => 'السياق', 3 => 'المسودة الذكية', 4 => 'المحرر'] as $num => $label)
            <div class="flex items-center {{ $num < 4 ? 'flex-1' : '' }}">
                <div class="flex flex-col items-center">
                    <div @class([
                        'w-10 h-10 rounded-full flex items-center justify-center text-sm font-black border-2 transition-all duration-300',
                        'bg-[#1A2B4B] border-[#1A2B4B] text-white shadow-lg' => $step === $num,
                        'bg-emerald-500 border-emerald-500 text-white' => $step > $num,
                        'bg-white border-slate-200 text-slate-400' => $step < $num,
                    ])>
                        @if($step > $num)
                            <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">check</span>
                        @else
                            {{ $num }}
                        @endif
                    </div>
                    <span @class([
                        'text-[10px] font-bold mt-1.5 whitespace-nowrap',
                        'text-[#1A2B4B]' => $step === $num,
                        'text-emerald-600' => $step > $num,
                        'text-slate-400' => $step < $num,
                    ])>{{ $label }}</span>
                </div>
                @if($num < 4)
                <div @class([
                    'flex-1 h-0.5 mx-2 transition-all duration-500',
                    'bg-emerald-400' => $step > $num,
                    'bg-slate-200' => $step <= $num,
                ])></div>
                @endif
            </div>
            @endforeach
        </div>

        {{-- Step Content --}}
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">

            {{-- ═══════════════════════════════════════
                STEP 1 — Choose Document Type
            ═══════════════════════════════════════ --}}
            @if($step === 1)
            <div class="p-8">
                <div class="flex items-center gap-3 mb-6 pb-6 border-b border-slate-50">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-2xl">description</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-[#1A2B4B]">اختر نوع الوثيقة</h2>
                        <p class="text-xs text-slate-400 font-medium">اختر من القوالب القانونية المغربية المتاحة</p>
                    </div>
                </div>

                @error('selectedTemplateId')
                <div class="mb-4 p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-600 font-bold">{{ $message }}</div>
                @enderror

                {{-- Quick Type Cards --}}
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
                    @php
                    $quickTypes = [
                        ['icon' => 'handshake', 'label' => 'عقد', 'color' => 'blue', 'cat' => 'عقود'],
                        ['icon' => 'notification_important', 'label' => 'إنذار', 'color' => 'amber', 'cat' => 'إنذارات'],
                        ['icon' => 'report', 'label' => 'شكاية', 'color' => 'red', 'cat' => 'شكايات'],
                        ['icon' => 'send', 'label' => 'طلب', 'color' => 'emerald', 'cat' => 'طلبات'],
                        ['icon' => 'badge', 'label' => 'وكالة', 'color' => 'purple', 'cat' => 'وكالات'],
                        ['icon' => 'article', 'label' => 'مذكرة', 'color' => 'slate', 'cat' => 'مذكرات'],
                    ];
                    @endphp
                    @foreach($quickTypes as $qt)
                    <button wire:click="selectCategory('{{ $qt['cat'] }}')"
                            @class([
                                'flex flex-col items-center gap-2 p-4 rounded-2xl border-2 transition-all duration-200 font-bold text-xs hover:shadow-md active:scale-95',
                                'border-[#1A2B4B] bg-[#1A2B4B]/5 text-[#1A2B4B]' => $selectedCategory === $qt['cat'],
                                'border-slate-100 bg-slate-50 text-slate-600 hover:border-slate-200' => $selectedCategory !== $qt['cat'],
                            ])>
                        <div @class([
                            'w-10 h-10 rounded-xl flex items-center justify-center',
                            'bg-blue-100 text-blue-600' => $qt['color'] === 'blue',
                            'bg-amber-100 text-amber-600' => $qt['color'] === 'amber',
                            'bg-red-100 text-red-600' => $qt['color'] === 'red',
                            'bg-emerald-100 text-emerald-600' => $qt['color'] === 'emerald',
                            'bg-purple-100 text-purple-600' => $qt['color'] === 'purple',
                            'bg-slate-100 text-slate-600' => $qt['color'] === 'slate',
                        ])>
                            <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">{{ $qt['icon'] }}</span>
                        </div>
                        {{ $qt['label'] }}
                    </button>
                    @endforeach
                </div>

                {{-- Template List --}}
                @if($templates->count() > 0)
                <div class="space-y-2">
                    <div class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3">
                        {{ $selectedCategory ? 'قوالب ' . $selectedCategory : 'جميع القوالب' }}
                        <span class="text-slate-300 font-medium">({{ $templates->when($selectedCategory, fn($c) => $c->filter(fn($t) => optional($t->category)->name === $selectedCategory))->count() }})</span>
                    </div>
                    @foreach($templates->when($selectedCategory, fn($c) => $c->filter(fn($t) => optional($t->category)->name === $selectedCategory)) as $tpl)
                    <button wire:click="selectTemplate({{ $tpl->id }})"
                            @class([
                                'w-full flex items-center gap-4 p-4 rounded-2xl border-2 transition-all duration-200 text-start hover:shadow-sm',
                                'border-[#1A2B4B] bg-[#1A2B4B]/5' => $selectedTemplateId === $tpl->id,
                                'border-slate-100 hover:border-slate-200 bg-slate-50/50' => $selectedTemplateId !== $tpl->id,
                            ])>
                        <div class="w-2 h-2 rounded-full flex-shrink-0 {{ $selectedTemplateId === $tpl->id ? 'bg-[#1A2B4B]' : 'bg-slate-200' }}"></div>
                        <div class="flex-1">
                            <div class="text-sm font-bold {{ $selectedTemplateId === $tpl->id ? 'text-[#1A2B4B]' : 'text-slate-700' }}">{{ $tpl->name }}</div>
                            @if($tpl->category)
                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $tpl->category->name }}</div>
                            @endif
                        </div>
                        @if($selectedTemplateId === $tpl->id)
                        <span class="material-symbols-outlined text-[#1A2B4B] text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        @endif
                    </button>
                    @endforeach
                </div>
                @else
                <div class="text-center py-12 text-slate-400">
                    <span class="material-symbols-outlined text-4xl block mb-2 opacity-30">folder_open</span>
                    <p class="text-sm font-bold">لا توجد قوالب متاحة</p>
                    <p class="text-xs mt-1">يمكنك المتابعة بدون قالب وسيقوم الذكاء الاصطناعي بإنشاء الوثيقة</p>
                </div>
                @endif
            </div>

            {{-- ═══════════════════════════════════════
                STEP 2 — Context (Case / Client)
            ═══════════════════════════════════════ --}}
            @elseif($step === 2)
            <div class="p-8">
                <div class="flex items-center gap-3 mb-6 pb-6 border-b border-slate-50">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-2xl">link</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-[#1A2B4B]">ربط بقضية أو موكل</h2>
                        <p class="text-xs text-slate-400 font-medium">سيستخدم الذكاء الاصطناعي هذه البيانات لتوليد الوثيقة</p>
                    </div>
                </div>

                @error('context')
                <div class="mb-4 p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-600 font-bold">{{ $message }}</div>
                @enderror

                <div class="space-y-6">
                    {{-- Case selector --}}
                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2">القضية (اختياري)</label>
                        <select wire:model="selectedCaseId"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 focus:outline-none focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10">
                            <option value="">-- اختر قضية --</option>
                            @foreach($allCases as $c)
                            <option value="{{ $c->id }}">{{ $c->title }} {{ $c->client ? '— ' . $c->client->name : '' }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Client selector --}}
                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2">الموكل (اختياري)</label>
                        <select wire:model="selectedClientId"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 focus:outline-none focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10">
                            <option value="">-- اختر موكلاً --</option>
                            @foreach($allClients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Document Title --}}
                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2">عنوان الوثيقة</label>
                        <input type="text" wire:model="documentTitle"
                               placeholder="e.g. عقد بيع عقار — المحمدية 2026"
                               class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 focus:outline-none focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10">
                    </div>

                    {{-- Lawyer Instructions --}}
                    <div class="mt-6 border-t border-slate-100 pt-6" x-data="{ count: @entangle('aiInstructions').live.length || 0 }">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest">
                                تعليمات إضافية للذكاء الاصطناعي (اختياري)
                            </label>
                            <span class="text-[10px] font-bold text-slate-400" :class="count > 5000 ? 'text-red-500' : ''">
                                <span x-text="count"></span> / 5000 حرف
                            </span>
                        </div>
                        <textarea wire:model.live.debounce.500ms="aiInstructions"
                                  rows="6"
                                  dir="rtl"
                                  x-on:input="count = $event.target.value.length"
                                  placeholder='مثال: "أنشئ عقد شراكة بين الطرفين مع تضمين شرط عدم المنافسة لمدة سنتين، وجدول أداء شهري، وتعويض عند الإخلال بالعقد."'
                                  class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 focus:outline-none focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10 min-h-[160px] font-['Cairo',sans-serif] leading-relaxed"></textarea>
                        
                        {{-- Helper Presets --}}
                        <div class="mt-3">
                            <span class="block text-[10px] font-bold text-slate-400 mb-2">اضغط على الخيارات أدناه لتعديل الصياغة بسرعة:</span>
                            <div class="flex flex-wrap gap-2">
                                @php
                                    $chipLabels = [
                                        'formal' => 'رسمي',
                                        'short' => 'مختصر',
                                        'detailed' => 'مفصل',
                                        'strict' => 'صارم قانونياً',
                                        'friendly' => 'ودّي',
                                        'protect_first' => 'حماية للطرف الأول'
                                    ];
                                @endphp
                                @foreach(config('legal_instruction_chips', []) as $key => $phrase)
                                    <button type="button" wire:click="appendInstruction('{{ $key }}')" class="px-3 py-1.5 bg-slate-50 text-[11px] font-bold text-slate-600 rounded-xl hover:bg-[#1A2B4B]/5 hover:text-[#1A2B4B] border border-slate-200/60 transition-all duration-200 active:scale-95">
                                        + {{ $chipLabels[$key] ?? $key }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Collapsible Live Prompt Preview --}}
                        <div x-data="{ open: false }" class="mt-6 border border-slate-100 rounded-2xl overflow-hidden bg-slate-50/50">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-5 py-3.5 text-xs font-bold text-slate-600 hover:bg-slate-100/50 transition-colors">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-indigo-500">visibility</span>
                                    ما الذي سيرسله النظام للذكاء الاصطناعي؟
                                </span>
                                <span class="material-symbols-outlined text-[18px] transition-transform duration-200" :class="open ? 'rotate-180' : ''">expand_more</span>
                            </button>
                            <div x-show="open" x-collapse class="px-5 pb-5 pt-3 border-t border-slate-100 bg-white">
                                <pre class="text-xs text-slate-500 font-semibold leading-relaxed whitespace-pre-wrap font-['Cairo',sans-serif]">{{ $this->promptPreview }}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════
                STEP 3 — AI Draft
            ═══════════════════════════════════════ --}}
            @elseif($step === 3)
            <div class="p-8" wire:poll.2500ms="pollDraftGeneration">
                <div class="flex items-center gap-3 mb-6 pb-6 border-b border-slate-50">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-[#1A2B4B]">المسودة الذكية</h2>
                        <p class="text-xs text-slate-400 font-medium">تم توليدها بالذكاء الاصطناعي — راجعها قبل المتابعة</p>
                    </div>
                </div>

                @if($isGenerating)
                <div class="flex flex-col items-center justify-center py-20 gap-4">
                    <div class="relative">
                        <div class="w-16 h-16 border-4 border-indigo-100 border-t-indigo-500 rounded-full animate-spin"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="material-symbols-outlined text-indigo-500 text-[20px]" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                        </div>
                    </div>
                    <p class="text-sm font-bold text-slate-600">يولد الذكاء الاصطناعي مسودة الوثيقة في الخلفية...</p>
                    <p class="text-xs text-slate-400">نحن نعالج طلبك بأمان عبر طابور المهام الخاص بالذكاء الاصطناعي</p>
                </div>
                @else
                    @if($generationError)
                    <div class="mb-4 p-4 bg-amber-50 border border-amber-200 rounded-2xl flex gap-3 text-start">
                        <span class="material-symbols-outlined text-amber-600 text-2xl flex-shrink-0">warning</span>
                        <div>
                            <p class="text-xs font-bold text-amber-800 leading-relaxed">{{ $generationError }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-6 mb-4">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest">المعاينة</span>
                            <button wire:click="generateAIDraft"
                                    class="flex items-center gap-1 text-[11px] font-bold text-indigo-600 hover:text-indigo-700 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">refresh</span>
                                إعادة التوليد
                            </button>
                        </div>
                        <div class="bg-white rounded-xl border border-slate-100 p-5 max-h-80 overflow-y-auto">
                            <pre class="text-xs text-slate-700 font-medium leading-loose whitespace-pre-wrap font-['Cairo',sans-serif]">{{ $generatedContent }}</pre>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 p-3 bg-indigo-50 border border-indigo-100 rounded-xl">
                        <span class="material-symbols-outlined text-indigo-500 text-[18px]">tips_and_updates</span>
                        <p class="text-xs text-indigo-700 font-medium">ستتمكن من تعديل هذا المحتوى في الخطوة التالية</p>
                    </div>
                @endif
            </div>

            {{-- ═══════════════════════════════════════
                STEP 4 — Editor
            ═══════════════════════════════════════ --}}
            @elseif($step === 4)
            <div class="p-0">
                {{-- Editor toolbar --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <input wire:model.lazy="documentTitle"
                           class="text-base font-black text-[#1A2B4B] bg-transparent border-0 focus:outline-none focus:ring-0 flex-1 me-4"
                           placeholder="عنوان الوثيقة...">
                    <div class="flex items-center gap-2">
                        @if($saveMessage)
                        <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            {{ $saveMessage }}
                        </span>
                        @endif
                        <button wire:click="saveDocument"
                                wire:loading.attr="disabled"
                                @class([
                                    'flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all',
                                    'bg-[#1A2B4B] text-white hover:bg-[#0F1E38] active:scale-95' => !$savedDocumentId,
                                    'bg-emerald-500 text-white' => $savedDocumentId,
                                ])>
                            <span class="material-symbols-outlined text-[16px]"
                                  wire:loading.class="animate-spin" wire:target="saveDocument">
                                {{ $savedDocumentId ? 'check' : 'save' }}
                            </span>
                            {{ $savedDocumentId ? 'محفوظة' : 'حفظ' }}
                        </button>
                        @if($savedDocumentId)
                        <button wire:click="exportPdf"
                                class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-all">
                            <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                            PDF
                        </button>
                        @endif
                    </div>
                </div>

                @if($saveError)
                <div class="mx-6 mt-4 p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-600 font-bold">{{ $saveError }}</div>
                @endif

                {{-- Text Editor Area --}}
                <div class="p-6">
                    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                        {{-- Format bar --}}
                        <div class="flex items-center gap-1 px-4 py-2 border-b border-slate-100 bg-slate-50/50 flex-wrap">
                            @foreach(['format_bold' => 'غامق', 'format_italic' => 'مائل', 'format_underlined' => 'مسطر'] as $icon => $label)
                            <button title="{{ $label }}"
                                    class="p-1.5 text-slate-500 hover:text-[#1A2B4B] hover:bg-slate-100 rounded-lg transition-all">
                                <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                            </button>
                            @endforeach
                            <div class="w-px h-5 bg-slate-200 mx-1"></div>
                            @foreach(['format_align_right' => 'يميناً', 'format_align_center' => 'وسطاً', 'format_align_left' => 'يساراً'] as $icon => $label)
                            <button title="{{ $label }}"
                                    class="p-1.5 text-slate-500 hover:text-[#1A2B4B] hover:bg-slate-100 rounded-lg transition-all">
                                <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                            </button>
                            @endforeach
                            <div class="w-px h-5 bg-slate-200 mx-1"></div>
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest ms-auto">محرر قانوني</span>
                        </div>

                        {{-- Editor --}}
                        <textarea wire:model.lazy="editorContent"
                                  rows="22"
                                  dir="rtl"
                                  class="w-full px-8 py-6 text-sm text-slate-700 leading-loose font-medium resize-none focus:outline-none border-0 font-['Cairo',sans-serif]"
                                  placeholder="ابدأ كتابة الوثيقة هنا..."></textarea>
                    </div>
                </div>
            </div>
            @endif

            {{-- Footer Navigation --}}
            <div class="flex items-center justify-between px-8 py-5 border-t border-slate-50 bg-slate-50/30">
                <button wire:click="prevStep"
                        @class([
                            'flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold border transition-all',
                            'border-slate-200 text-slate-500 hover:bg-white' => $step > 1,
                            'opacity-0 pointer-events-none' => $step === 1,
                        ])>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    السابق
                </button>

                <div class="flex items-center gap-3">
                    @if($step < 4)
                    <button wire:click="nextStep"
                            wire:loading.attr="disabled"
                            @class([
                                'flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs font-black transition-all active:scale-95',
                                'bg-[#1A2B4B] text-white hover:bg-[#0F1E38] shadow-sm' => $step !== 3 || !$isGenerating,
                                'bg-slate-200 text-slate-400 cursor-not-allowed' => $step === 3 && $isGenerating,
                            ])>
                        {{ match($step) { 1 => 'التالي', 2 => 'توليد المسودة', 3 => 'الانتقال للمحرر', default => 'التالي' } }}
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
