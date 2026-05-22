<div class="bg-white dark:bg-slate-900 shadow-xl rounded-2xl p-6 border border-slate-100 dark:border-slate-800 transition-all duration-300">
    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4 mb-6">
        <h3 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            <span class="p-2 bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 rounded-lg">
                <i class="material-icons-outlined text-lg">gavel</i>
            </span>
            {{ __('تأسيس ملف القضية الابتدائي') }}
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

    @if(!$resolvedClientId)
        <div class="p-6 bg-amber-50/50 dark:bg-amber-950/20 border border-dashed border-amber-200 dark:border-amber-900 rounded-2xl text-center">
            <i class="material-icons text-amber-500 text-4xl mb-2 animate-bounce">warning</i>
            <h4 class="font-bold text-slate-800 dark:text-white text-base mb-1">{{ __('يرجى ربط العميل أولاً') }}</h4>
            <p class="text-slate-500 text-sm">{{ __('لا يمكن تأسيس قضية بدون عميل مرتبط في النظام.') }}</p>
        </div>
    @else
        <div class="space-y-8">
            <!-- Part 1: Judicial Metadata -->
            <div>
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-1.5 border-b border-slate-100 dark:border-slate-800 pb-2">
                    <i class="material-icons text-base">info</i>
                    {{ __('المعلومات القضائية الأساسية') }}
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('عنوان القضية المقترح') }}</label>
                        <input type="text" wire:model.blur="caseTitle" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                        @error('caseTitle') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('رقم الملف / القضية المرجعي') }}</label>
                        <input type="text" wire:model.blur="caseNumber" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-mono font-semibold text-slate-800 dark:text-white">
                        @error('caseNumber') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('المحكمة المصدرة') }}</label>
                        <input type="text" wire:model.blur="courtName" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                        @error('courtName') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('رقم الحكم الصادر') }}</label>
                        <input type="text" wire:model.blur="judgmentNumber" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-mono font-semibold text-slate-800 dark:text-white">
                        @error('judgmentNumber') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('تاريخ النطق بالحكم') }}</label>
                        <input type="text" wire:model.blur="judgmentDate" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 text-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('الغرفة القضائية') }}</label>
                        <input type="text" wire:model.blur="chamber" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 text-slate-800 dark:text-white">
                    </div>
                </div>
            </div>

            <!-- Part 2: Financial Metadata & Schedule Dates -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Financial Metadata -->
                <div class="bg-slate-50 dark:bg-slate-800/40 p-5 rounded-xl border border-slate-100 dark:border-slate-800/60">
                    <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4 flex items-center gap-1.5 border-b border-slate-200 dark:border-slate-700 pb-2">
                        <i class="material-icons text-base">monetization_on</i>
                        {{ __('المبالغ والتعويضات المالية') }}
                    </h4>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('مبلغ المطالبة الأصلي (درهم)') }}</label>
                            <input type="text" wire:model="claimAmount" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('المبلغ المحكوم به (درهم)') }}</label>
                            <input type="text" wire:model="awardedAmount" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-800 dark:text-white text-emerald-600 dark:text-emerald-400">
                        </div>
                    </div>
                </div>

                <!-- Schedule Dates -->
                <div class="bg-slate-50 dark:bg-slate-800/40 p-5 rounded-xl border border-slate-100 dark:border-slate-800/60">
                    <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4 flex items-center gap-1.5 border-b border-slate-200 dark:border-slate-700 pb-2">
                        <i class="material-icons text-base">calendar_today</i>
                        {{ __('الآجال والمواعيد الاستحقاقية') }}
                    </h4>
                    
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('أجل الطعن بالاستئناف') }}</label>
                            <input type="text" wire:model="appealDeadline" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-rose-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('أجل التنفيذ الجبري') }}</label>
                            <input type="text" wire:model="executionDeadline" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-amber-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">{{ __('تاريخ أول جلسة') }}</label>
                            <input type="text" wire:model="hearingDate" class="w-full text-sm rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 focus:border-emerald-500 focus:ring-emerald-500 font-semibold text-slate-700 dark:text-slate-300">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Part 3: Procedural Workflow Tasks Recommendations -->
            <div>
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-1.5 border-b border-slate-100 dark:border-slate-800 pb-2">
                    <i class="material-icons text-base">playlist_add_check</i>
                    {{ __('قائمة المهام الإجرائية المقترحة للتأسيس') }}
                </h4>

                <div class="space-y-3">
                    @foreach($suggestedTasks as $idx => $task)
                        <div class="flex items-start gap-4 p-4 rounded-xl border transition-all duration-200 bg-slate-50 dark:bg-slate-800/40 border-slate-100 dark:border-slate-800/60 {{ in_array($idx, $selectedTaskIndices) ? 'border-emerald-500/35 bg-emerald-50/10' : '' }}">
                            <input type="checkbox" wire:click="toggleTaskSelection({{ $idx }})" {{ in_array($idx, $selectedTaskIndices) ? 'checked' : '' }} class="mt-1 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500">
                            
                            <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="md:col-span-2">
                                    <input type="text" wire:model="suggestedTasks.{{ $idx }}.title" class="w-full bg-transparent border-0 p-0 text-sm font-bold text-slate-800 dark:text-white focus:ring-0 mb-1">
                                    <textarea wire:model="suggestedTasks.{{ $idx }}.description" rows="1" class="w-full bg-transparent border-0 p-0 text-xs text-slate-500 dark:text-slate-400 focus:ring-0 resize-none"></textarea>
                                </div>
                                <div class="flex flex-col justify-center gap-1">
                                    <div class="flex items-center gap-1 text-xs font-semibold text-slate-500">
                                        <i class="material-icons text-sm">schedule</i>
                                        <span>{{ __('تاريخ الاستحقاق:') }}</span>
                                    </div>
                                    <input type="text" wire:model="suggestedTasks.{{ $idx }}.due_date" class="bg-transparent border-0 p-0 text-xs font-mono font-bold text-slate-700 dark:text-slate-300 focus:ring-0">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Submit Action -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                <button type="button" wire:click="save" 
                    class="flex items-center justify-center gap-2 px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-sm font-bold shadow-md shadow-amber-500/25 hover:shadow-amber-500/35 transition-all duration-200">
                    <i class="material-icons text-base">create_new_folder</i>
                    {{ __('إنشاء ملف القضية بالكامل') }}
                </button>
            </div>
        </div>
    @endif
</div>
