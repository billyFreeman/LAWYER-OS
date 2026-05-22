<div class="bg-white rounded-3xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
    <!-- Header -->
    <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined">{{ $hearingId ? 'edit' : 'add' }}</span>
            </div>
            <div>
                <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ $hearingId ? __('hearings.edit_hearing') : __('hearings.add_hearing') }}</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">REF-{{ str_pad($caseId, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
        <button wire:click="$dispatch('closeModal')" class="text-slate-400 hover:text-red-500 transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <!-- Form Content -->
    <div class="flex-1 overflow-y-auto p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Basic Info -->
            <div class="space-y-4">
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.type') }}</label>
                    <select wire:model="hearing_type" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-primary transition-all">
                        @foreach($types as $type)
                            <option value="{{ $type->value }}">{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.date') }}</label>
                    <input type="datetime-local" wire:model="hearing_date" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-primary transition-all">
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.status') }}</label>
                    <select wire:model.live="status" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-primary transition-all font-bold">
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}">{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Judicial Info -->
            <div class="space-y-4">
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.courtroom') }}</label>
                    <input type="text" wire:model="courtroom" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-primary transition-all" placeholder="{{ __('hearings.placeholders.courtroom') }}">
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.judge') }}</label>
                    <input type="text" wire:model="judge_name" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-primary transition-all" placeholder="{{ __('hearings.placeholders.judge') }}">
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.clerk') }}</label>
                    <input type="text" wire:model="clerk_name" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-primary transition-all" placeholder="{{ __('hearings.placeholders.clerk') }}">
                </div>
            </div>
        </div>

        <!-- Conditional Sections based on Status -->
        @if($status === 'postponed')
            <div class="p-6 bg-amber-50 rounded-2xl border border-amber-100 space-y-4 animate-in fade-in slide-in-from-top-2">
                <h4 class="text-[10px] font-black text-amber-600 uppercase tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">update</span>
                    {{ __('hearings.form.postponement_details') }}
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-amber-400 uppercase tracking-widest">{{ __('hearings.form.next_date') }}</label>
                        <input type="datetime-local" wire:model="next_hearing_date" class="w-full bg-white border border-amber-100 rounded-xl px-4 py-3 text-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-amber-400 uppercase tracking-widest">{{ __('hearings.form.reason') }}</label>
                        <input type="text" wire:model="postponement_reason" class="w-full bg-white border border-amber-100 rounded-xl px-4 py-3 text-sm" placeholder="{{ __('hearings.form.reason') }}...">
                    </div>
                </div>
            </div>
        @endif

        @if($status === 'completed')
            <div class="p-6 bg-emerald-50 rounded-2xl border border-emerald-100 space-y-4 animate-in fade-in slide-in-from-top-2">
                <h4 class="text-[10px] font-black text-emerald-600 uppercase tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">task_alt</span>
                    {{ __('hearings.form.outcome') }}
                </h4>
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-emerald-400 uppercase tracking-widest">{{ __('hearings.form.outcome') }}</label>
                    <select wire:model="outcome_type" class="w-full bg-white border border-emerald-100 rounded-xl px-4 py-3 text-sm">
                        <option value="">{{ __('hearings.form.select_outcome') }}</option>
                        @foreach($outcomes as $outcome)
                            <option value="{{ $outcome->value }}">{{ $outcome->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-emerald-400 uppercase tracking-widest">{{ __('hearings.form.summary') }}</label>
                    <textarea wire:model="judgment_summary" rows="3" class="w-full bg-white border border-emerald-100 rounded-xl px-4 py-3 text-sm" placeholder="{{ __('hearings.placeholders.summary') }}"></textarea>
                </div>
            </div>
        @endif

        <div class="space-y-1">
            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('hearings.form.notes') }}</label>
            <textarea wire:model="procedural_notes" rows="3" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-primary transition-all" placeholder="{{ __('hearings.placeholders.notes') }}"></textarea>
        </div>
    </div>

    <!-- Footer -->
    <div class="p-6 border-t border-slate-50 bg-slate-50/30 flex items-center justify-end gap-3">
        <button wire:click="$dispatch('closeModal')" class="px-6 py-3 text-slate-500 font-bold text-xs uppercase tracking-widest hover:text-slate-700 transition-all">
            {{ __('cases.form.cancel') }}
        </button>
        <button wire:click="save" class="px-8 py-3 bg-primary text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:shadow-lg transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">check_circle</span>
            {{ __('cases.form.save_changes') }}
        </button>
    </div>
</div>
