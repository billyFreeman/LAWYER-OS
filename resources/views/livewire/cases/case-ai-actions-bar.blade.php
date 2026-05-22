<div class="w-full" x-data="{ resultOpen: @entangle('showResult') }">
    {{-- ✨ AI Actions Bar --}}
    <div class="relative bg-gradient-to-r from-[#0F1E38] via-[#1A2B4B] to-[#0F1E38] rounded-2xl border border-[#1A2B4B]/40 shadow-xl overflow-hidden mb-6">
        {{-- Subtle glow overlay --}}
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/20 via-transparent to-emerald-900/10 pointer-events-none"></div>
        <div class="absolute top-0 start-0 end-0 h-px bg-gradient-to-r from-transparent via-indigo-400/30 to-transparent"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center gap-4 px-6 py-4">
            {{-- Label --}}
            <div class="flex items-center gap-2 flex-shrink-0">
                <div class="w-8 h-8 rounded-lg bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center">
                    <span class="material-symbols-outlined text-indigo-300 text-[18px]"
                          style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                </div>
                <div>
                    <div class="text-white font-black text-xs uppercase tracking-wider">مساعد الملف الذكي</div>
                    <div class="text-indigo-300/60 text-[10px] font-medium">AI Case Actions</div>
                </div>
            </div>

            <div class="w-px h-8 bg-white/10 hidden md:block flex-shrink-0"></div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center gap-2 flex-1">
                {{-- تلخيص الملف --}}
                <button wire:click="summarizeCase"
                        wire:loading.attr="disabled"
                        @class([
                            'group flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 border',
                            'bg-indigo-500/20 border-indigo-400/30 text-indigo-200 hover:bg-indigo-500/40 hover:border-indigo-400/60 hover:text-white active:scale-95',
                            'opacity-60 cursor-not-allowed' => $isLoading && $activeAction !== 'summarize',
                        ])>
                    <span class="material-symbols-outlined text-[16px] group-hover:animate-pulse"
                          wire:loading.class="animate-spin" wire:loading.class.remove="group-hover:animate-pulse"
                          wire:target="summarizeCase">
                        {{ $activeAction === 'summarize' ? 'refresh' : 'summarize' }}
                    </span>
                    <span>تلخيص الملف</span>
                </button>

                {{-- تحليل الوثائق --}}
                <button wire:click="analyzeDocuments"
                        wire:loading.attr="disabled"
                        @class([
                            'group flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 border',
                            'bg-blue-500/20 border-blue-400/30 text-blue-200 hover:bg-blue-500/40 hover:border-blue-400/60 hover:text-white active:scale-95',
                            'opacity-60 cursor-not-allowed' => $isLoading && $activeAction !== 'analyze',
                        ])>
                    <span class="material-symbols-outlined text-[16px]"
                          wire:loading.class="animate-spin" wire:target="analyzeDocuments">
                        {{ $activeAction === 'analyze' ? 'refresh' : 'document_scanner' }}
                    </span>
                    <span>تحليل الوثائق</span>
                </button>

                {{-- استخراج الآجال --}}
                <button wire:click="extractDeadlines"
                        wire:loading.attr="disabled"
                        @class([
                            'group flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 border',
                            'bg-amber-500/20 border-amber-400/30 text-amber-200 hover:bg-amber-500/40 hover:border-amber-400/60 hover:text-white active:scale-95',
                            'opacity-60 cursor-not-allowed' => $isLoading && $activeAction !== 'deadlines',
                        ])>
                    <span class="material-symbols-outlined text-[16px]"
                          wire:loading.class="animate-spin" wire:target="extractDeadlines">
                        {{ $activeAction === 'deadlines' ? 'refresh' : 'schedule' }}
                    </span>
                    <span>استخراج الآجال</span>
                </button>

                {{-- إنشاء وثيقة --}}
                <button wire:click="createDocument"
                        @class([
                            'group flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 border',
                            'bg-emerald-500/20 border-emerald-400/30 text-emerald-200 hover:bg-emerald-500/40 hover:border-emerald-400/60 hover:text-white active:scale-95',
                        ])>
                    <span class="material-symbols-outlined text-[16px]">post_add</span>
                    <span>إنشاء وثيقة</span>
                </button>

                {{-- اقتراح المهام (Human-in-the-loop) --}}
                <button wire:click="generateTasks"
                        wire:loading.attr="disabled"
                        @class([
                            'group flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 border',
                            'bg-rose-500/20 border-rose-400/30 text-rose-200 hover:bg-rose-500/40 hover:border-rose-400/60 hover:text-white active:scale-95',
                            'opacity-60 cursor-not-allowed' => $isLoading && $activeAction !== 'tasks',
                        ])>
                    <span class="material-symbols-outlined text-[16px]"
                          wire:loading.class="animate-spin" wire:target="generateTasks">
                        {{ $activeAction === 'tasks' ? 'refresh' : 'task_alt' }}
                    </span>
                    <span>اقتراح المهام</span>
                </button>
            </div>

            {{-- Global loading indicator --}}
            @if($isLoading)
            <div class="flex items-center gap-2 text-indigo-300 text-[11px] font-bold animate-pulse flex-shrink-0">
                <div class="w-3 h-3 rounded-full bg-indigo-400 animate-bounce"></div>
                <div class="w-3 h-3 rounded-full bg-indigo-400 animate-bounce [animation-delay:.15s]"></div>
                <div class="w-3 h-3 rounded-full bg-indigo-400 animate-bounce [animation-delay:.3s]"></div>
                <span>يعمل الذكاء الاصطناعي...</span>
            </div>
            @endif
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         AI TASK SUGGESTIONS PANEL — Human-in-the-Loop
         Rendered only when $suggestedTasks is populated.
         No task is persisted until the lawyer clicks [إضافة للمهام].
    ══════════════════════════════════════════════════════════════════ --}}
    @if(!empty($suggestedTasks))
    <div class="mb-6 bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden"
         x-data="{}"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0">

        {{-- Panel Header --}}
        <div class="flex items-center justify-between px-5 py-3 border-b border-slate-100 bg-gradient-to-r from-rose-50 to-white">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-rose-500 text-[18px]" style="font-variation-settings: 'FILL' 1;">task_alt</span>
                <span class="text-sm font-black text-[#1A2B4B]">مهام مقترحة بالذكاء الاصطناعي</span>
                <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-600 rounded-full border border-rose-200">
                    {{ count($suggestedTasks) }} اقتراحات
                </span>
                <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-700 rounded-full border border-amber-200">
                    تحتاج مراجعة المحامي
                </span>
            </div>
            <button wire:click="closeSuggestions"
                    class="p-1 text-slate-400 hover:text-red-500 transition-colors rounded-lg"
                    title="إغلاق">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        {{-- Suggestion Cards --}}
        <div class="divide-y divide-slate-50">
            @foreach($suggestedTasks as $index => $suggestion)
            <div class="p-5 hover:bg-slate-50/50 transition-colors duration-150
                        {{ $suggestion['is_duplicate'] || $suggestion['added'] ? 'opacity-75' : '' }}">
                <div class="flex items-start justify-between gap-4">

                    {{-- Left: Content --}}
                    <div class="flex-1 min-w-0">
                        {{-- Priority Badge + Title --}}
                        <div class="flex items-center gap-2 mb-1">
                            @php
                                $badgeClass = match($suggestion['priority']) {
                                    'high'   => 'bg-red-100 text-red-700 border-red-200',
                                    'medium' => 'bg-amber-100 text-amber-700 border-amber-200',
                                    'low'    => 'bg-slate-100 text-slate-600 border-slate-200',
                                    default  => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                                $priorityLabel = match($suggestion['priority']) {
                                    'high'   => 'عالية',
                                    'medium' => 'متوسطة',
                                    'low'    => 'منخفضة',
                                    default  => 'متوسطة',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-black rounded-full border {{ $badgeClass }} uppercase tracking-wider">
                                {{ $priorityLabel }}
                            </span>

                            {{-- Confidence Score --}}
                            <span class="text-[10px] text-slate-400 font-medium">
                                • {{ round($suggestion['confidence_score'] * 100) }}٪ ثقة
                            </span>
                        </div>

                        {{-- Task Title --}}
                        <p class="text-sm font-bold text-[#1A2B4B] leading-snug mb-1">
                            {{ $suggestion['title'] }}
                        </p>

                        {{-- Due Date --}}
                        <div class="flex items-center gap-1 text-xs text-slate-500 mb-2">
                            <span class="material-symbols-outlined text-[12px]">event</span>
                            <span>الأجل: {{ \Carbon\Carbon::parse($suggestion['due_date'])->translatedFormat('d/m/Y') }}</span>
                        </div>

                        {{-- AI Reasoning --}}
                        @if(!empty($suggestion['ai_reasoning']))
                        <div class="flex items-start gap-1.5 text-xs text-slate-500 bg-slate-50 rounded-lg px-3 py-2 border border-slate-100">
                            <span class="material-symbols-outlined text-[12px] text-indigo-400 mt-0.5 flex-shrink-0">info</span>
                            <span class="leading-relaxed">{{ $suggestion['ai_reasoning'] }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Right: Action Button --}}
                    <div class="flex-shrink-0 flex flex-col items-end gap-2 pt-1">

                        @if($suggestion['is_duplicate'])
                            {{-- Duplicate: show info badge + link --}}
                            <div class="flex flex-col items-end gap-1">
                                <span class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    المهمة موجودة بالفعل
                                </span>
                                @if($suggestion['existing_task_id'])
                                <a href="{{ route('tasks.show', ['locale' => app()->getLocale(), 'task' => $suggestion['existing_task_id']]) }}"
                                   class="text-[10px] text-indigo-500 hover:text-indigo-700 underline font-medium"
                                   target="_blank">
                                    عرض المهمة ←
                                </a>
                                @endif
                            </div>

                        @elseif($suggestion['added'])
                            {{-- Added: success state --}}
                            <span class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl">
                                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                تمت الإضافة
                            </span>

                        @else
                            {{-- Default: Add button --}}
                            <button wire:click="acceptTask({{ $index }})"
                                    wire:loading.attr="disabled"
                                    wire:target="acceptTask({{ $index }})"
                                    class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold bg-[#1A2B4B] hover:bg-[#0F1E38] text-white rounded-xl border border-[#1A2B4B] transition-all duration-150 active:scale-95 shadow-sm">
                                <span class="material-symbols-outlined text-[14px]"
                                      wire:loading.class="animate-spin"
                                      wire:target="acceptTask({{ $index }})">
                                    add_task
                                </span>
                                <span wire:loading.remove wire:target="acceptTask({{ $index }})">إضافة للمهام</span>
                                <span wire:loading wire:target="acceptTask({{ $index }})">جارٍ الإضافة...</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Panel Footer --}}
        <div class="px-5 py-3 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between">
            <p class="text-[11px] text-slate-400 font-medium flex items-center gap-1">
                <span class="material-symbols-outlined text-[12px]">shield</span>
                هذه اقتراحات مساعِدة فقط — المحامي يتخذ القرار النهائي
            </p>
            <button wire:click="closeSuggestions"
                    class="text-[11px] text-slate-500 hover:text-red-500 font-bold transition-colors">
                إغلاق الاقتراحات
            </button>
        </div>
    </div>
    @endif

    {{-- Result / Error Panel (for summarize, analyze, deadlines — untouched) --}}
    @if($showResult || $errorMessage)
    <div x-show="resultOpen || {{ $errorMessage ? 'true' : 'false' }}"
         @if($isLoading && $activeAction === 'summarize') wire:poll.5s="checkSummaryStatus" @endif
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="mb-6 bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">

        {{-- Result header --}}
        <div class="flex items-center justify-between p-4 border-b border-slate-50 bg-slate-50/50">
            <div class="flex items-center gap-2">
                @if($errorMessage)
                    <span class="material-symbols-outlined text-red-500 text-[18px]">error</span>
                    <span class="text-sm font-bold text-red-600">حدث خطأ</span>
                @else
                    <span class="material-symbols-outlined text-indigo-500 text-[18px]" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                    <span class="text-sm font-bold text-[#1A2B4B]">نتيجة التحليل الذكي</span>

                    @if($latestSummary)
                        @if($latestSummary->status === 'completed')
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-green-100 text-green-700 rounded-full border border-green-200">Cached</span>
                        @elseif($latestSummary->status === 'stale')
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-700 rounded-full border border-amber-200">Needs Refresh</span>
                        @elseif($latestSummary->status === 'pending' || $latestSummary->status === 'processing')
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-blue-100 text-blue-700 rounded-full border border-blue-200">Regenerating</span>
                        @elseif($latestSummary->status === 'failed')
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-red-100 text-red-700 rounded-full border border-red-200">Failed</span>
                        @endif

                        <span class="text-xs text-slate-400 font-medium ms-2">
                            Last AI Analysis: {{ $latestSummary->last_generated_at ? $latestSummary->last_generated_at->diffForHumans() : 'Now' }}
                        </span>

                        <button wire:click="summarizeCase(true)" class="ms-2 px-2 py-1 text-[10px] font-bold bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-md border border-slate-200 flex items-center gap-1 transition-colors">
                            <span class="material-symbols-outlined text-[12px]">refresh</span>
                            Refresh Summary
                        </button>
                    @endif
                @endif
            </div>
            <button wire:click="closeResult" class="p-1 text-slate-400 hover:text-red-500 transition-colors rounded-lg">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        {{-- Result body --}}
        <div class="p-5">
            @if($errorMessage)
                <p class="text-sm text-red-600 leading-relaxed">{{ $errorMessage }}</p>
            @else
                <div class="text-sm text-slate-700 leading-loose whitespace-pre-wrap font-medium @if($latestSummary && $latestSummary->status === 'stale') opacity-60 @endif">{{ $resultSummary }}</div>

                @if($resultSummary && (!isset($latestSummary) || !in_array($latestSummary->status, ['pending', 'processing'])))
                <div class="mt-4 pt-4 border-t border-slate-50 flex justify-end gap-3">
                    @if($activeAction === 'summarize')
                        <button wire:click="saveToCaseDescription" class="flex items-center gap-2 bg-indigo-50 border border-indigo-100 text-indigo-600 hover:bg-indigo-100 hover:text-indigo-700 px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">save</span>
                            حفظ في الملخص والملاحظات
                        </button>
                    @elseif($activeAction === 'deadlines' && !empty($extractedHearingsToSave))
                        <button wire:click="saveExtractedHearings" class="flex items-center gap-2 bg-amber-50 border border-amber-100 text-amber-600 hover:bg-amber-100 hover:text-amber-700 px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">calendar_add_on</span>
                            حفظ الجلسات المستخرجة في التقويم
                        </button>
                    @endif
                </div>
                @endif
            @endif
        </div>
    </div>
    @endif
</div>
