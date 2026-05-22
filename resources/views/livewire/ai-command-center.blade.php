<div class="flex-1 overflow-y-auto bg-slate-50 min-h-screen" dir="rtl" style="padding: 2rem;">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header & Quick Actions -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-[#1A2B4B] font-manrope mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#00695C] text-3xl">smart_toy</span>
                    مركز عمليات الذكاء الاصطناعي
                </h1>
                <p class="text-slate-500 text-sm max-w-2xl">
                    مراقبة وتحكم كامل في جميع عمليات الذكاء الاصطناعي على المنصة. تتبع المهام، دقق النتائج، وراجع تكاليف التشغيل.
                </p>
            </div>
            
            <div class="flex items-center gap-3">
                <button wire:click="retryAllFailed" class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-300 text-slate-700 font-bold text-sm rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">sync</span>
                    إعادة معالجة الأخطاء
                </button>
            </div>
        </div>

        <!-- Session Alerts -->
        @if(session()->has('success'))
            <div class="mb-6 bg-emerald-50 border-r-4 border-emerald-500 p-4 rounded-lg shadow-sm text-emerald-800 flex items-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Tabs Navigation -->
        <div class="flex overflow-x-auto bg-white border border-slate-200 rounded-xl shadow-sm mb-6 p-1">
            <button wire:click="setTab('suggestions')" class="flex-1 min-w-[150px] flex justify-center items-center gap-2 px-4 py-3 text-sm font-bold rounded-lg transition-colors {{ $currentTab === 'suggestions' ? 'bg-amber-50 text-amber-700 shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-50' }}">
                <span class="material-symbols-outlined text-[18px]">rule</span>
                مراجعات معلقة
            </button>
            <button wire:click="setTab('queue')" class="flex-1 min-w-[150px] flex justify-center items-center gap-2 px-4 py-3 text-sm font-bold rounded-lg transition-colors {{ $currentTab === 'queue' ? 'bg-[#E0F2F1] text-[#004D40] shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-50' }}">
                <span class="material-symbols-outlined text-[18px]">hourglass_empty</span>
                قيد المعالجة
            </button>
            <button wire:click="setTab('timeline')" class="flex-1 min-w-[150px] flex justify-center items-center gap-2 px-4 py-3 text-sm font-bold rounded-lg transition-colors {{ $currentTab === 'timeline' ? 'bg-slate-100 text-[#1A2B4B] shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-50' }}">
                <span class="material-symbols-outlined text-[18px]">history</span>
                سجل النشاطات (Audit)
            </button>
            <button wire:click="setTab('failed')" class="flex-1 min-w-[150px] flex justify-center items-center gap-2 px-4 py-3 text-sm font-bold rounded-lg transition-colors {{ $currentTab === 'failed' ? 'bg-red-50 text-red-700 shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-50' }}">
                <span class="material-symbols-outlined text-[18px]">error</span>
                المهام الفاشلة
            </button>
            <button wire:click="setTab('metrics')" class="flex-1 min-w-[150px] flex justify-center items-center gap-2 px-4 py-3 text-sm font-bold rounded-lg transition-colors {{ $currentTab === 'metrics' ? 'bg-blue-50 text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-50' }}">
                <span class="material-symbols-outlined text-[18px]">query_stats</span>
                مقاييس التكلفة
            </button>
        </div>

        <!-- Content Area -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden min-h-[500px]">
            
            {{-- 1. SUGGESTIONS (Pending Review) --}}
            @if($currentTab === 'suggestions')
                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-amber-500">warning</span>
                        مستندات تتطلب مراجعة بشرية
                    </h3>
                    <div class="space-y-4">
                        @forelse($suggestions as $doc)
                            <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-200 rounded-lg hover:border-amber-300 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600">
                                        <span class="material-symbols-outlined text-[20px]">document_scanner</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm">{{ $doc->name }}</h4>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-xs text-slate-500">{{ $doc->created_at->diffForHumans() }}</span>
                                            <span class="text-xs text-slate-300">•</span>
                                            <span class="text-xs font-bold {{ ($doc->ai_confidence_score ?? 1) < 0.70 ? 'text-red-500' : 'text-slate-500' }}">ثقة: {{ number_format(($doc->ai_confidence_score ?? 1) * 100, 1) }}%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded border border-amber-200">
                                        {{ str_limit($doc->ai_error_message ?? 'تأكيد البيانات المستخرجة', 40) }}
                                    </span>
                                    <a href="{{ route('documents.ai.review', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" class="px-4 py-2 bg-[#1A2B4B] text-white text-xs font-bold rounded hover:bg-[#2A3B5B] transition-colors shadow-sm">
                                        مراجعة الآن
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 text-slate-400">
                                <span class="material-symbols-outlined text-4xl mb-3 opacity-50">done_all</span>
                                <p class="text-sm font-bold">لا توجد مستندات تتطلب المراجعة حالياً.</p>
                            </div>
                        @endforelse
                    </div>
                    @if($suggestions->hasPages())
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            {{ $suggestions->links() }}
                        </div>
                    @endif
                </div>
            @endif

            {{-- 2. QUEUE --}}
            @if($currentTab === 'queue')
                <table class="w-full text-right">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500 uppercase tracking-wider font-bold">
                            <th class="px-6 py-4">المستند</th>
                            <th class="px-6 py-4 text-center">الحالة</th>
                            <th class="px-6 py-4 text-left">تاريخ الرفع</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($queue as $doc)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 text-sm">{{ $doc->name }}</div>
                                    <div class="text-xs text-slate-500 font-mono mt-1">{{ $doc->original_name }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $doc->ai_processing_status->badgeClass() ?? 'bg-slate-100 text-slate-800' }}">
                                        @if($doc->ai_processing_status->value === 'processing')
                                            <span class="material-symbols-outlined text-[14px] animate-spin ml-1 inline-block align-middle">sync</span>
                                        @endif
                                        {{ $doc->ai_processing_status->label() ?? $doc->ai_processing_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-left text-xs text-slate-500" dir="ltr">
                                    {{ $doc->created_at->format('Y-m-d H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-slate-400 text-sm">
                                    طابور المعالجة فارغ.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if($queue->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $queue->links() }}
                    </div>
                @endif
            @endif

            {{-- 3. TIMELINE (Audit) --}}
            @if($currentTab === 'timeline')
                <div class="p-6">
                    <div class="relative border-r-2 border-slate-200 ml-4 pl-6 space-y-8 py-4">
                        @forelse($timeline as $audit)
                            <div class="relative">
                                <!-- Node -->
                                @php
                                    $bgColor = match($audit->action_type) {
                                        'approved' => 'bg-emerald-500 ring-emerald-100',
                                        'override' => 'bg-blue-500 ring-blue-100',
                                        'rejected' => 'bg-red-500 ring-red-100',
                                        default => 'bg-slate-500 ring-slate-100'
                                    };
                                    $icon = match($audit->action_type) {
                                        'approved' => 'check',
                                        'override' => 'edit',
                                        'rejected' => 'close',
                                        default => 'circle'
                                    };
                                @endphp
                                <div class="absolute w-8 h-8 rounded-full -right-[2.6rem] top-0 {{ $bgColor }} ring-4 flex items-center justify-center shadow-sm">
                                    <span class="material-symbols-outlined text-white text-[16px]">{{ $icon }}</span>
                                </div>
                                
                                <!-- Content -->
                                <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ $audit->feature }}</span>
                                            <h4 class="font-bold text-slate-800 text-sm mt-1">
                                                {{ $audit->user->name ?? 'النظام' }} 
                                                <span class="font-normal text-slate-600">قام بـ</span> 
                                                @if($audit->action_type === 'approved')
                                                    <span class="text-emerald-600 font-bold">اعتماد تلقائي</span>
                                                @elseif($audit->action_type === 'override')
                                                    <span class="text-blue-600 font-bold">تعديل البيانات واعتمادها</span>
                                                @else
                                                    <span class="text-red-600 font-bold">رفض الاقتراحات</span>
                                                @endif
                                            </h4>
                                        </div>
                                        <div class="text-xs text-slate-400 font-mono" dir="ltr">
                                            {{ $audit->created_at->format('M d, H:i') }}
                                        </div>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-2 bg-slate-50 p-2 rounded border border-slate-100">
                                        <span class="font-bold">المستند:</span> {{ $audit->document->name ?? 'مستند محذوف' }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-slate-400 text-sm">لم يتم تسجيل أي أحداث حتى الآن.</div>
                        @endforelse
                    </div>
                    @if($timeline->hasPages())
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            {{ $timeline->links() }}
                        </div>
                    @endif
                </div>
            @endif

            {{-- 4. FAILED JOBS --}}
            @if($currentTab === 'failed')
                <table class="w-full text-right">
                    <thead>
                        <tr class="bg-red-50 border-b border-red-100 text-xs text-red-800 uppercase tracking-wider font-bold">
                            <th class="px-6 py-4">المستند</th>
                            <th class="px-6 py-4">رسالة الخطأ</th>
                            <th class="px-6 py-4 text-left">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-red-50">
                        @forelse($failed as $doc)
                            <tr class="hover:bg-red-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 text-sm">{{ $doc->name }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs text-red-600 bg-white border border-red-100 rounded p-3 max-w-lg overflow-hidden break-words shadow-sm font-mono leading-relaxed">
                                        {{ $doc->ai_error_message ?? 'خطأ غير معروف.' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-left text-xs text-slate-500" dir="ltr">
                                    {{ $doc->ai_failed_at ? $doc->ai_failed_at->format('Y-m-d H:i') : 'N/A' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-slate-400 text-sm">
                                    لا توجد مهام فاشلة، النظام يعمل بكفاءة.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if($failed->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $failed->links() }}
                    </div>
                @endif
            @endif

            {{-- 5. METRICS --}}
            @if($currentTab === 'metrics')
                <div class="p-8">
                    <h3 class="text-lg font-bold text-slate-800 mb-6">إحصائيات التشغيل والتكلفة</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Total Processed -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm relative overflow-hidden">
                            <div class="absolute -left-4 -bottom-4 opacity-5">
                                <span class="material-symbols-outlined text-[100px]">document_scanner</span>
                            </div>
                            <p class="text-sm font-bold text-slate-500 mb-2">إجمالي المستندات المعالجة</p>
                            <h2 class="text-4xl font-black text-[#1A2B4B]">{{ number_format($metrics['total_documents'] ?? 0) }}</h2>
                        </div>
                        
                        <!-- AI Cost -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm relative overflow-hidden">
                            <div class="absolute -left-4 -bottom-4 opacity-5">
                                <span class="material-symbols-outlined text-[100px]">payments</span>
                            </div>
                            <p class="text-sm font-bold text-slate-500 mb-2">التكلفة الإجمالية (تقديرية)</p>
                            <h2 class="text-4xl font-black text-emerald-600" dir="ltr">${{ $metrics['total_cost_usd'] ?? '0.00' }}</h2>
                        </div>

                        <!-- Avg Confidence -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm relative overflow-hidden">
                            <div class="absolute -left-4 -bottom-4 opacity-5">
                                <span class="material-symbols-outlined text-[100px]">vital_signs</span>
                            </div>
                            <p class="text-sm font-bold text-slate-500 mb-2">متوسط نسبة الثقة</p>
                            <h2 class="text-4xl font-black {{ ($metrics['avg_confidence'] ?? 0) > 0.8 ? 'text-[#1A2B4B]' : 'text-amber-500' }}" dir="ltr">
                                {{ number_format(($metrics['avg_confidence'] ?? 0) * 100, 1) }}%
                            </h2>
                        </div>

                        <!-- Fail Rate -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm relative overflow-hidden">
                            <div class="absolute -left-4 -bottom-4 opacity-5">
                                <span class="material-symbols-outlined text-[100px]">error_circle_rounded</span>
                            </div>
                            <p class="text-sm font-bold text-slate-500 mb-2">معدل الفشل الأوتوماتيكي</p>
                            <h2 class="text-4xl font-black {{ ($metrics['failed_rate'] ?? 0) > 5 ? 'text-red-500' : 'text-slate-700' }}" dir="ltr">
                                {{ number_format($metrics['failed_rate'] ?? 0, 2) }}%
                            </h2>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
