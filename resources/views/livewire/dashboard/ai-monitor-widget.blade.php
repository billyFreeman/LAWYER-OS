<div class="bg-white border border-[#00695C]/20 rounded-xl p-6 shadow-sm relative overflow-hidden" wire:poll.10s>
    <div class="absolute -start-4 -bottom-4 opacity-[0.03] text-[#00695C]">
        <span class="material-symbols-outlined text-[120px]">smart_toy</span>
    </div>
    
    <div class="flex items-center justify-between mb-4 relative z-10">
        <h3 class="font-black text-[#1A2B4B] text-sm uppercase tracking-wider flex items-center gap-2">
            <span class="material-symbols-outlined text-[#00695C] text-[18px]">monitoring</span>
            مراقبة الذكاء الاصطناعي
        </h3>
        <a href="{{ route('documents.ai.activity', ['locale' => app()->getLocale()]) }}" class="text-[10px] font-bold text-[#00695C] hover:underline bg-[#E0F2F1] px-2 py-1 rounded">مركز العمليات</a>
    </div>

    <div class="space-y-3 relative z-10">
        <!-- Requires Review -->
        @if($reviewCount > 0)
        <a href="{{ route('documents.ai.activity', ['locale' => app()->getLocale()]) }}" class="flex items-center justify-between p-3 bg-amber-50 rounded-lg border border-amber-100 hover:bg-amber-100 transition-colors group">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-amber-500 text-[18px] group-hover:animate-pulse">rule</span>
                <span class="text-xs font-bold text-amber-800">تتطلب المراجعة</span>
            </div>
            <span class="w-6 h-6 rounded-full bg-amber-200 text-amber-800 flex items-center justify-center text-[10px] font-black">{{ $reviewCount }}</span>
        </a>
        @else
        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-100">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-slate-400 text-[18px]">rule</span>
                <span class="text-xs font-bold text-slate-500">لا توجد مراجعات معلقة</span>
            </div>
            <span class="material-symbols-outlined text-slate-300 text-[16px]">check_circle</span>
        </div>
        @endif

        <div class="grid grid-cols-2 gap-3">
            <!-- Processing -->
            <div class="flex flex-col p-3 bg-blue-50 rounded-lg border border-blue-100">
                <div class="flex items-center justify-between mb-1">
                    <span class="material-symbols-outlined text-blue-500 text-[16px] {{ $processingCount > 0 ? 'animate-spin' : '' }}">sync</span>
                    <span class="text-lg font-black text-blue-800">{{ $processingCount }}</span>
                </div>
                <span class="text-[10px] font-bold text-blue-600 uppercase">قيد المعالجة</span>
            </div>

            <!-- Failed -->
            <div class="flex flex-col p-3 {{ $failedCount > 0 ? 'bg-red-50 border-red-100' : 'bg-slate-50 border-slate-100' }} rounded-lg border">
                <div class="flex items-center justify-between mb-1">
                    <span class="material-symbols-outlined text-[16px] {{ $failedCount > 0 ? 'text-red-500' : 'text-slate-400' }}">error</span>
                    <span class="text-lg font-black {{ $failedCount > 0 ? 'text-red-800' : 'text-slate-500' }}">{{ $failedCount }}</span>
                </div>
                <span class="text-[10px] font-bold {{ $failedCount > 0 ? 'text-red-600' : 'text-slate-400' }} uppercase">فشل التحليل</span>
            </div>
        </div>
    </div>
</div>
