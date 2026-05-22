<div class="bg-[#1A2B4B] rounded-xl p-6 shadow-sm relative overflow-hidden text-white">
    <div class="absolute -end-4 -bottom-4 opacity-10">
        <span class="material-symbols-outlined text-[120px]">lightbulb</span>
    </div>
    
    <div class="flex items-center justify-between mb-4 relative z-10">
        <h3 class="font-black text-white text-sm uppercase tracking-wider flex items-center gap-2">
            <span class="material-symbols-outlined text-amber-400 text-[18px]">lightbulb</span>
            رؤى الذكاء الاصطناعي
        </h3>
        <span class="text-[10px] font-bold text-[#1A2B4B] bg-amber-400 px-2 py-1 rounded">مُحدث الآن</span>
    </div>

    <div class="space-y-3 relative z-10">
        @if($urgentDeadlinesCount > 0)
        <a href="{{ route('tasks.index', ['locale' => app()->getLocale()]) }}" class="flex items-center justify-between p-3 bg-white/10 rounded-lg hover:bg-white/20 transition-colors group border border-white/5">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-red-400 text-[18px]">timer</span>
                <span class="text-xs font-bold text-white group-hover:text-amber-300 transition-colors">مواعيد نهائية عاجلة</span>
            </div>
            <span class="w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center text-[10px] font-black shadow-sm">{{ $urgentDeadlinesCount }}</span>
        </a>
        @endif

        @if($inactiveFilesCount > 0)
        <a href="{{ route('cases.index', ['locale' => app()->getLocale()]) }}" class="flex items-center justify-between p-3 bg-white/10 rounded-lg hover:bg-white/20 transition-colors group border border-white/5">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-amber-400 text-[18px]">inventory_2</span>
                <span class="text-xs font-bold text-white group-hover:text-amber-300 transition-colors">ملفات خاملة (>30 يوم)</span>
            </div>
            <span class="w-6 h-6 rounded-full bg-amber-500 text-white flex items-center justify-center text-[10px] font-black shadow-sm">{{ $inactiveFilesCount }}</span>
        </a>
        @endif

        @if($urgentDeadlinesCount == 0 && $inactiveFilesCount == 0)
        <div class="text-center py-4">
            <span class="material-symbols-outlined text-white/20 text-3xl mb-2">done_all</span>
            <p class="text-xs text-white/60 font-medium">جميع ملفاتك نشطة ولا توجد مخاطر قريبة. عمل ممتاز!</p>
        </div>
        @endif
    </div>
</div>
