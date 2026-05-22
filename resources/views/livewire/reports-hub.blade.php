<div class="py-10 px-6 max-w-6xl mx-auto" dir="rtl">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-black text-[#1A2B4B] tracking-tight">مركز التقارير الموحد</h1>
            <p class="text-slate-500 text-xs mt-1">تحليل شامل وموحد لأداء المكتب المالي، ونشاط القضايا، ومؤشرات ذكاء المنصة الاصطناعي.</p>
        </div>

        <!-- Timeframe selector -->
        <div class="flex bg-slate-100 rounded-xl p-1 border border-slate-200">
            <button wire:click="$set('timeframe', 'all')"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all {{ $timeframe === 'all' ? 'bg-white text-[#1A2B4B] shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                الكل
            </button>
            <button wire:click="$set('timeframe', 'month')"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all {{ $timeframe === 'month' ? 'bg-white text-[#1A2B4B] shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                هذا الشهر
            </button>
            <button wire:click="$set('timeframe', 'year')"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all {{ $timeframe === 'year' ? 'bg-white text-[#1A2B4B] shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                هذه السنة
            </button>
        </div>
    </div>

    <!-- Financial KPIs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Revenue Collected -->
        <div class="bg-emerald-50/50 border border-emerald-100 p-6 rounded-2xl shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[24px]">payments</span>
            </div>
            <div class="space-y-0.5">
                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">الإيرادات المحصلة</p>
                <h3 class="text-xl font-black text-emerald-950">{{ number_format($totalCollected, 2) }} <span class="text-xs font-medium">درهم</span></h3>
            </div>
        </div>

        <!-- Total Invoiced -->
        <div class="bg-indigo-50/50 border border-indigo-100 p-6 rounded-2xl shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[24px]">receipt_long</span>
            </div>
            <div class="space-y-0.5">
                <p class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider">إجمالي المفوتر</p>
                <h3 class="text-xl font-black text-indigo-950">{{ number_format($totalInvoiced, 2) }} <span class="text-xs font-medium">درهم</span></h3>
            </div>
        </div>

        <!-- Total Expenses -->
        <div class="bg-amber-50/50 border border-amber-100 p-6 rounded-2xl shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[24px]">shopping_cart</span>
            </div>
            <div class="space-y-0.5">
                <p class="text-[10px] font-bold text-amber-700 uppercase tracking-wider">المصاريف المهنية</p>
                <h3 class="text-xl font-black text-amber-950">{{ number_format($totalExpenses, 2) }} <span class="text-xs font-medium">درهم</span></h3>
            </div>
        </div>

        <!-- Net Profit Card -->
        <div class="bg-[#1A2B4B] text-white p-6 rounded-2xl shadow-md flex items-center gap-4 hover:shadow-lg transition-all relative overflow-hidden">
            <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none transform translate-y-6 translate-x-6">
                <span class="material-symbols-outlined text-[120px]">account_balance</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-white/10 text-white flex items-center justify-center backdrop-blur-md">
                <span class="material-symbols-outlined text-[24px]">savings</span>
            </div>
            <div class="space-y-0.5 z-10">
                <p class="text-[10px] font-bold text-slate-300 uppercase tracking-wider">صافي الأرباح</p>
                <h3 class="text-xl font-black text-white">{{ number_format($netProfit, 2) }} <span class="text-xs font-medium text-slate-300">درهم</span></h3>
            </div>
        </div>
    </div>

    <!-- Outstanding alert banner -->
    @if($totalOutstanding > 0)
    <div class="bg-amber-50 border border-amber-200/60 rounded-2xl p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-8">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-amber-500 text-2xl">warning</span>
            <div>
                <h4 class="text-xs font-black text-amber-950">انتباه: ذمم مالية مستحقة معلقة</h4>
                <p class="text-[11px] text-amber-800 font-medium">هناك ما قيمته <strong class="font-bold">{{ number_format($totalOutstanding, 2) }} درهم</strong> كفواتير مستحقة ومرسلة بانتظار تحصيلها من العملاء.</p>
            </div>
        </div>
        <a href="{{ route('invoices.index', ['locale' => app()->getLocale()]) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
            عرض الفواتير المستحقة
        </a>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Section 1: Cases Activity -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="border-b border-slate-100 pb-4 mb-6">
                <h2 class="text-base font-black text-[#1A2B4B] flex items-center gap-2">
                    <span class="material-symbols-outlined text-indigo-500">gavel</span>
                    النشاط والنزاعات القضائية
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">تحليل معدل معالجة وإغلاق القضايا وكثافة جلسات المحاكم للمكتب.</p>
            </div>

            <!-- Case status charts/bars -->
            <div class="space-y-6">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <h4 class="text-lg font-black text-[#1A2B4B]">{{ $totalCases }}</h4>
                        <p class="text-[10px] font-bold text-slate-400">إجمالي الملفات</p>
                    </div>
                    <div class="bg-indigo-50/50 p-4 rounded-xl border border-indigo-100/50">
                        <h4 class="text-lg font-black text-indigo-600">{{ $activeCases }}</h4>
                        <p class="text-[10px] font-bold text-indigo-400">ملفات نشطة</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <h4 class="text-lg font-black text-slate-600">{{ $closedCases }}</h4>
                        <p class="text-[10px] font-bold text-slate-400">ملفات مغلقة</p>
                    </div>
                </div>

                <!-- Active Progress -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs font-bold">
                        <span class="text-slate-600">القضايا النشطة قيد المتابعة</span>
                        <span class="text-indigo-600">{{ $totalCases > 0 ? round(($activeCases / $totalCases) * 100) : 0 }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                        <div class="bg-indigo-600 h-full transition-all duration-500" style="width: {{ $totalCases > 0 ? ($activeCases / $totalCases) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <!-- Closed Progress -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs font-bold">
                        <span class="text-slate-600">معدل إغلاق وتسوية الملفات</span>
                        <span class="text-emerald-600">{{ $totalCases > 0 ? round(($closedCases / $totalCases) * 100) : 0 }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full transition-all duration-500" style="width: {{ $totalCases > 0 ? ($closedCases / $totalCases) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-amber-500 text-lg">event_available</span>
                        <span class="text-xs font-semibold text-slate-600">جلسات المحاكم المسجلة هذا الوقت: <strong>{{ $totalHearings }} جلسة</strong></span>
                    </div>
                    <a href="{{ route('cases.index', ['locale' => app()->getLocale()]) }}" class="text-xs font-bold text-[#1A2B4B] hover:text-[#00695C] transition-colors">إدارة القضايا ←</a>
                </div>
            </div>
        </div>

        <!-- Section 2: AI Telemetry & Intelligence -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="border-b border-slate-100 pb-4 mb-6">
                <h2 class="text-base font-black text-[#1A2B4B] flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-500">auto_awesome</span>
                    ذكاء المنصة وتليمتري AI
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">إحصاءات استهلاك الذكاء الاصطناعي، الأتمتة، ودقة استخراج المستندات.</p>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <!-- AI Generated Docs -->
                <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl space-y-1.5">
                    <div class="flex items-center gap-2 text-indigo-600">
                        <span class="material-symbols-outlined text-[20px]">edit_note</span>
                        <span class="text-[11px] font-black uppercase">الوثائق المولدة بالذكاء الاصطناعي</span>
                    </div>
                    <h4 class="text-xl font-black text-[#1A2B4B]">{{ $aiDocsGenerated }}</h4>
                    <p class="text-[10px] text-slate-400 font-medium">مسودات قانونية مخصصة تمت صياغتها بالذكاء الاصطناعي.</p>
                </div>

                <!-- OCR scans -->
                <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl space-y-1.5">
                    <div class="flex items-center gap-2 text-emerald-600">
                        <span class="material-symbols-outlined text-[20px]">document_scanner</span>
                        <span class="text-[11px] font-black uppercase">المسح الضوئي OCR الذكي</span>
                    </div>
                    <h4 class="text-xl font-black text-[#1A2B4B]">{{ $ocrScansCompleted }}</h4>
                    <p class="text-[10px] text-slate-400 font-medium">مستندات تم استخلاص نصوصها وجدولتها تلقائياً.</p>
                </div>

                <!-- Confidence rating -->
                <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl space-y-1.5">
                    <div class="flex items-center gap-2 text-amber-500">
                        <span class="material-symbols-outlined text-[20px]">verified</span>
                        <span class="text-[11px] font-black uppercase">مستندات فائقة الدقة (>=85%)</span>
                    </div>
                    <h4 class="text-xl font-black text-[#1A2B4B]">{{ $highConfidenceScans }}</h4>
                    <p class="text-[10px] text-slate-400 font-medium">مستندات تم استخراجها بنسبة ثقة عالية ودقيقة للغاية.</p>
                </div>

                <!-- Audits -->
                <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl space-y-1.5">
                    <div class="flex items-center gap-2 text-slate-600">
                        <span class="material-symbols-outlined text-[20px]">shield_heart</span>
                        <span class="text-[11px] font-black uppercase">سجل تدقيق قرارات AI</span>
                    </div>
                    <h4 class="text-xl font-black text-[#1A2B4B]">{{ $aiAuditsCount }}</h4>
                    <p class="text-[10px] text-slate-400 font-medium">عمليات مراجعة واعتماد بشري للقرارات الذكية.</p>
                </div>
            </div>

            <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-indigo-600 text-base">psychology</span>
                    محرك التوليد النشط: <strong>{{ strtoupper(session('custom_ai_provider', config('ai.provider', 'gemini'))) }}</strong>
                </span>
                <a href="{{ route('documents.ai.activity', ['locale' => app()->getLocale()]) }}" class="text-xs font-bold text-[#1A2B4B] hover:text-[#00695C] transition-colors">لوحة تحكم الذكاء الاصطناعي ←</a>
            </div>
        </div>
    </div>
</div>
