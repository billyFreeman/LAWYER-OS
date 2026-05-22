<div class="bg-white/80 backdrop-blur-md border border-slate-100 rounded-2xl p-6 shadow-sm mb-6 flex flex-col gap-4">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-500">filter_alt</span>
            {{ __('مرشحات البحث المتقدمة') }}
        </h3>
        <button wire:click="resetFilters" class="text-xs text-[#1A2B4B] hover:text-[#00695C] font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">restart_alt</span>
            {{ __('إعادة تعيين') }}
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Search -->
        <div class="lg:col-span-2">
            <label class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase tracking-wider">{{ __('البحث النصي') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 start-3 flex items-center text-slate-400">
                    <span class="material-symbols-outlined text-[16px]">search</span>
                </span>
                <input wire:model.live.debounce.300ms="search" type="text" class="w-full ps-9 pe-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10 transition-all text-slate-800 placeholder-slate-400" placeholder="اسم المستند، نصوص OCR، كلمات مفتاحية...">
            </div>
        </div>

        <!-- AI Status -->
        <div>
            <label class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase tracking-wider">{{ __('حالة التحليل الذكي') }}</label>
            <select wire:model.live="aiStatus" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10 transition-all text-slate-800">
                <option value="">{{ __('الكل') }}</option>
                <option value="pending">{{ __('قيد الانتظار') }}</option>
                <option value="processing">{{ __('جاري المعالجة') }}</option>
                <option value="completed">{{ __('مكتملة') }}</option>
                <option value="failed">{{ __('فاشلة') }}</option>
                <option value="requires_review">{{ __('بحاجة لمراجعة') }}</option>
            </select>
        </div>

        <!-- Client -->
        <div>
            <label class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase tracking-wider">{{ __('العميل الموكل') }}</label>
            <select wire:model.live="clientId" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10 transition-all text-slate-800">
                <option value="">{{ __('كل العملاء') }}</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Case -->
        <div>
            <label class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase tracking-wider">{{ __('ملف القضية') }}</label>
            <select wire:model.live="caseId" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10 transition-all text-slate-800">
                <option value="">{{ __('كل القضايا') }}</option>
                @foreach($cases as $case)
                    <option value="{{ $case->id }}">{{ $case->title ?: $case->reference_number }}</option>
                @endforeach
            </select>
        </div>

        <!-- Checkboxes -->
        <div class="flex items-center gap-4 lg:col-span-1 pt-4">
            <label class="flex items-center gap-2 cursor-pointer select-none">
                <input wire:model.live="isStarred" type="checkbox" class="w-4 h-4 text-[#1A2B4B] border-slate-300 rounded focus:ring-[#1A2B4B]/20">
                <span class="text-xs font-semibold text-slate-700">{{ __('المفضلة') }}</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer select-none">
                <input wire:model.live="isConfidential" type="checkbox" class="w-4 h-4 text-red-600 border-slate-300 rounded focus:ring-red-500/20">
                <span class="text-xs font-semibold text-slate-700">{{ __('سري') }}</span>
            </label>
        </div>
    </div>

    <!-- Category Filter Chips -->
    <div class="border-t border-slate-100 pt-4 flex flex-wrap items-center gap-2">
        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider me-2">{{ __('تصنيف المستند:') }}</span>
        
        <button wire:click="$set('category', '')" 
                class="px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 border 
                       {{ $category === '' ? 'bg-[#1A2B4B] border-[#1A2B4B] text-white shadow-sm' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100' }}">
            {{ __('الكل') }}
        </button>

        @php
            $cats = [
                'عقد' => 'عقود وإتفاقيات',
                'إنذار' => 'إنذارات قضائية',
                'شكاية' => 'شكايات وطلبات',
                'حكم' => 'أحكام وقرارات',
                'مذكرة' => 'مذكرات الدفاع',
            ];
        @endphp

        @foreach($cats as $key => $label)
            <button wire:click="$set('category', '{{ $key }}')" 
                    class="px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 border 
                           {{ $category === $key ? 'bg-[#1A2B4B] border-[#1A2B4B] text-white shadow-sm' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>
</div>
