<div class="bg-white dark:bg-slate-900 shadow-xl rounded-2xl p-6 border border-slate-100 dark:border-slate-800 transition-all duration-300">
    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4 mb-6">
        <h3 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            <span class="p-2 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 rounded-lg">
                <i class="material-icons-outlined text-lg">person_add</i>
            </span>
            {{ __('ربط وتأكيد هوية العميل') }}
        </h3>
    </div>

    @if (session()->has('success'))
        <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900 rounded-xl flex items-center gap-3">
            <span class="material-icons text-emerald-500">check_circle</span>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border border-rose-100 dark:border-rose-900 rounded-xl flex items-center gap-3">
            <span class="material-icons text-rose-500">error</span>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Mode Selector Tabs -->
    <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-50 dark:bg-slate-800/60 rounded-xl mb-6">
        <button type="button" wire:click="$set('linkMode', 'create')" 
            class="flex items-center justify-center gap-2 py-2.5 text-sm font-semibold rounded-lg transition-all duration-200 {{ $linkMode === 'create' ? 'bg-white dark:bg-slate-700 text-emerald-600 dark:text-emerald-400 shadow-sm border border-slate-100 dark:border-slate-600' : 'text-slate-500 hover:text-slate-800 dark:hover:text-white' }}">
            <i class="material-icons-outlined text-base">person_add_alt</i>
            {{ __('إنشاء عميل جديد') }}
        </button>
        <button type="button" wire:click="$set('linkMode', 'link')" 
            class="flex items-center justify-center gap-2 py-2.5 text-sm font-semibold rounded-lg transition-all duration-200 {{ $linkMode === 'link' ? 'bg-white dark:bg-slate-700 text-emerald-600 dark:text-emerald-400 shadow-sm border border-slate-100 dark:border-slate-600' : 'text-slate-500 hover:text-slate-800 dark:hover:text-white' }}">
            <i class="material-icons-outlined text-base">link</i>
            {{ __('ربط بعميل حالي') }}
            @if(count($duplicates) > 0)
                <span class="bg-rose-500 text-white text-xs px-2 py-0.5 rounded-full font-bold animate-pulse">{{ count($duplicates) }}</span>
            @endif
        </button>
    </div>

    <!-- Main Content Area -->
    <div class="space-y-6">
        @if($linkMode === 'link')
            <!-- Existing Client Match list -->
            <div class="space-y-4">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">
                    {{ __('العملاء المتطابقون المقترحون') }}
                </label>
                
                @if(empty($duplicates))
                    <div class="p-6 bg-slate-50 dark:bg-slate-800/40 border border-dashed border-slate-200 dark:border-slate-700 rounded-xl text-center text-slate-500">
                        <i class="material-icons text-3xl mb-2 text-slate-400">group_off</i>
                        <p class="text-sm">{{ __('لم يتم العثور على أي عملاء مشابهين في النظام.') }}</p>
                        <button type="button" wire:click="$set('linkMode', 'create')" class="mt-2 text-xs font-bold text-emerald-600 hover:underline">
                            {{ __('إنشاء عميل جديد بدلاً من ذلك') }}
                        </button>
                    </div>
                @else
                    <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        @foreach($duplicates as $dup)
                            <label class="relative flex items-start gap-4 p-4 rounded-xl border transition-all duration-200 cursor-pointer {{ $selectedClientId == $dup['client']['id'] ? 'border-emerald-500 bg-emerald-50/30 dark:bg-emerald-950/20' : 'border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/40 bg-white dark:bg-slate-900' }}">
                                <input type="radio" wire:model="selectedClientId" value="{{ $dup['client']['id'] }}" class="mt-1 text-emerald-600 border-slate-300 focus:ring-emerald-500">
                                
                                <div class="flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="font-bold text-slate-800 dark:text-white text-base">{{ $dup['client']['name'] }}</span>
                                        
                                        <!-- Confidence rating indicator badge -->
                                        <span class="px-2 py-0.5 rounded text-xs font-bold {{ $dup['score'] >= 90 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-400' : ($dup['score'] >= 75 ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-400' : 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-400') }}">
                                            {{ $dup['score'] }}% {{ __('تطابق') }}
                                        </span>
                                    </div>
                                    
                                    <div class="text-xs text-slate-500 dark:text-slate-400 space-y-1 mt-1.5">
                                        @if($dup['client']['cin'])
                                            <p class="flex items-center gap-1"><span class="font-semibold text-slate-700 dark:text-slate-300">CIN:</span> {{ $dup['client']['cin'] }}</p>
                                        @endif
                                        @if($dup['client']['phone'])
                                            <p class="flex items-center gap-1"><span class="font-semibold text-slate-700 dark:text-slate-300">الهاتف:</span> {{ $dup['client']['phone'] }}</p>
                                        @endif
                                        @if($dup['client']['address'])
                                            <p class="truncate"><span class="font-semibold text-slate-700 dark:text-slate-300">العنوان:</span> {{ $dup['client']['address'] }}</p>
                                        @endif
                                    </div>
                                    
                                    <!-- Matching reasons -->
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach($dup['reasons'] as $reason)
                                            <span class="bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 px-2 py-0.5 rounded text-[10px] font-semibold">{{ $reason }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <!-- Extracted Form Fields Section -->
        <div class="bg-slate-50 dark:bg-slate-800/40 p-5 rounded-xl border border-slate-100 dark:border-slate-800/60 space-y-4">
            <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2 flex items-center gap-1.5 border-b border-slate-200 dark:border-slate-700 pb-2">
                <i class="material-icons text-base">edit_note</i>
                {{ __('البيانات المستخرجة للعميل') }}
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('اسم المدعي / الطرف') }}</label>
                    <input type="text" wire:model.blur="plaintiffName" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                    @error('plaintiffName') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('رقم بطاقة التعريف الوطنية (CIN)') }}</label>
                    <input type="text" wire:model.blur="cin" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-mono font-semibold text-slate-800 dark:text-white uppercase">
                    @error('cin') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('رقم الهاتف') }}</label>
                    <input type="text" wire:model.blur="phone" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                    @error('phone') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('العنوان') }}</label>
                    <input type="text" wire:model.blur="address" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 text-slate-800 dark:text-white">
                    @error('address') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
            <button type="button" wire:click="save" 
                class="flex items-center justify-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-500/25 hover:shadow-emerald-500/35 transition-all duration-200">
                <i class="material-icons text-base">check_circle</i>
                {{ $linkMode === 'link' ? __('تأكيد وربط العميل') : __('إنشاء وتأكيد العميل الجديد') }}
            </button>
        </div>
    </div>
</div>
