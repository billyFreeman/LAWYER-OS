<div class="flex flex-col h-full bg-white rounded-2xl shadow-soft border border-slate-200 overflow-hidden" dir="rtl">
    <!-- Header -->
    <div class="p-6 border-bottom bg-slate-50">
        <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">data_exploration</span>
            مستكشف المتغيرات القانونية
        </h3>
        <p class="text-sm text-slate-500 mt-1">استخدم هذه المتغيرات في قوالب المستندات للربط التلقائي مع بيانات القضايا.</p>
        
        <div class="mt-6 flex flex-col md:flex-row gap-4">
            <!-- Search -->
            <div class="relative flex-grow">
                <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-slate-400">search</span>
                </span>
                <input type="text" 
                       wire:model.live="search"
                       class="block w-full pr-10 pl-3 py-2.5 border border-slate-300 rounded-xl focus:ring-primary focus:border-primary text-sm"
                       placeholder="بحث عن متغير...">
            </div>

            <!-- Group Filter -->
            <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar">
                @foreach($groups as $id => $group)
                    <button wire:click="$set('selectedGroup', '{{ $id }}')"
                            class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition-all
                            {{ $selectedGroup === $id ? 'bg-primary text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:border-primary' }}">
                        <span class="material-symbols-outlined text-[18px]">{{ $group['icon'] }}</span>
                        {{ $group['label'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Variables List -->
    <div class="flex-grow overflow-y-auto p-6 space-y-4 custom-scrollbar">
        @forelse($variables as $variable)
            <div class="group p-4 rounded-xl border border-slate-200 hover:border-primary hover:bg-slate-50 transition-all">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex items-center gap-2">
                        <code class="px-2 py-1 bg-slate-100 rounded text-primary font-bold text-sm">
                            &#123;&#123; {{ $variable['key'] }} &#125;&#125;
                        </code>
                        <span class="text-xs px-2 py-0.5 bg-slate-200 text-slate-600 rounded-full font-medium">
                            {{ $groups[$variable['group']]['label'] }}
                        </span>
                    </div>
                    <button onclick="navigator.clipboard.writeText('&#123;&#123;{{ $variable['key'] }}&#125;&#125;').then(() => { 
                                const btn = this;
                                const originalHtml = btn.innerHTML;
                                btn.innerHTML = '<span class=\'material-symbols-outlined text-green-500\'>done</span>';
                                setTimeout(() => btn.innerHTML = originalHtml, 2000);
                             })" 
                            class="p-2 text-slate-400 hover:text-primary transition-colors"
                            title="نسخ المتغير">
                        <span class="material-symbols-outlined text-[20px]">content_copy</span>
                    </button>
                </div>
                
                <h4 class="font-bold text-slate-800 mb-1">{{ $variable['label'] }}</h4>
                <p class="text-xs text-slate-500 mb-3">{{ $variable['description'] }}</p>
                
                <div class="flex items-center gap-2 text-[11px] text-slate-400 italic">
                    <span class="material-symbols-outlined text-[14px]">visibility</span>
                    مثال: {{ $variable['example'] }}
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                <span class="material-symbols-outlined text-4xl mb-2">search_off</span>
                <p>لم يتم العثور على متغيرات مطابقة لبحثك</p>
            </div>
        @endforelse
    </div>

    <!-- Conditional Logic Tip -->
    <div class="p-6 border-t bg-slate-50">
        <div class="p-4 bg-primary/5 rounded-xl border border-primary/20">
            <h5 class="text-sm font-bold text-primary flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined text-[18px]">psychology</span>
                نصيحة المنطق الشرطي (Conditional Logic)
            </h5>
            <p class="text-[11px] text-slate-600 leading-relaxed">
                يمكنك إخفاء أو إظهار فقرات معينة بناءً على وجود البيانات. مثال:<br>
                <code class="bg-white px-1 border rounded text-xs">@@if(plaintiff_count) ... @@endif</code>
            </p>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</div>
