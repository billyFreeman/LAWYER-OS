<div class="p-0 bg-white rounded-2xl overflow-hidden shadow-2xl">
    <!-- Header -->
    <div class="px-6 py-4 bg-emerald-600 flex items-center justify-between">
        <h2 class="text-xl font-bold text-white flex items-center">
            <span class="material-symbols-outlined mr-2 rtl:ml-2">payments</span>
            {{ __('cases.billing.actions.manage_payments') }}
        </h2>
        <button wire:click="closeModal" class="text-white/80 hover:text-white transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <div class="p-6 space-y-8">
        <!-- Summary Info -->
        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{{ __('cases.billing.table.invoice') }}</p>
                <p class="text-lg font-extrabold text-slate-900">{{ $billing->invoice_number }}</p>
            </div>
            <div class="text-right rtl:text-left">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{{ __('cases.billing.table.balance') }}</p>
                <p class="text-lg font-extrabold text-amber-600">{{ number_format($billing->balance_due, 2) }} {{ __('common.currency') }}</p>
            </div>
        </div>

        @if($billing->balance_due > 0)
            <!-- Record New Payment -->
            <form wire:submit="save" class="space-y-4 bg-emerald-50/30 p-6 rounded-2xl border border-emerald-100">
                <h3 class="text-sm font-bold text-emerald-900 uppercase tracking-widest mb-2">{{ __('cases.billing.actions.add_payment') }}</h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">{{ __('cases.billing.payments.amount') }}</label>
                        <div class="relative">
                            <input type="number" step="0.01" wire:model="amount" class="w-full bg-white border border-slate-200 rounded-xl pl-4 pr-12 py-2.5 font-bold text-emerald-700 focus:ring-2 focus:ring-emerald-500">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">{{ __('common.currency') }}</span>
                        </div>
                        @error('amount') <span class="text-[10px] text-rose-500 font-bold uppercase mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">{{ __('cases.billing.payments.date') }}</label>
                        <input type="date" wire:model="payment_date" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">{{ __('cases.billing.payments.method') }}</label>
                        <select wire:model="payment_method" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                            @foreach(App\Enums\CaseBillingPaymentMethod::cases() as $method)
                                <option value="{{ $method->value }}">{{ $method->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">{{ __('cases.billing.payments.reference') }}</label>
                        <input type="text" wire:model="reference" placeholder="{{ __('cases.billing.placeholders.payment_ref') }}" 
                            class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">{{ __('cases.billing.payments.notes') }}</label>
                    <textarea wire:model="notes" rows="2" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm" placeholder="{{ __('cases.billing.placeholders.payment_notes') }}"></textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-8 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-lg shadow-emerald-100 transition-all flex items-center">
                        <span class="material-symbols-outlined text-xl mr-2 rtl:ml-2">verified</span>
                        {{ __('cases.billing.actions.record_payment') }}
                    </button>
                </div>
            </form>
        @else
            <div class="p-6 bg-emerald-50 rounded-2xl border border-emerald-100 text-center">
                <span class="material-symbols-outlined text-emerald-600 text-5xl mb-2">check_circle</span>
                <p class="text-emerald-900 font-extrabold text-lg">{{ __('cases.billing.status.fully_paid') }}</p>
                <p class="text-emerald-700 text-sm">{{ __('cases.billing.messages.invoice_cleared') }}</p>
            </div>
        @endif

        <!-- Payment History -->
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-slate-500 uppercase tracking-widest">{{ __('cases.billing.payments.history') }}</h3>
            
            <div class="space-y-3">
                @forelse($payments as $payment)
                    <div class="flex items-center justify-between p-4 bg-white border border-slate-100 rounded-2xl hover:border-indigo-100 transition-colors shadow-sm group">
                        <div class="flex items-center space-x-4 rtl:space-x-reverse">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors">
                                <span class="material-symbols-outlined">payments</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ number_format($payment->amount, 2) }} {{ __('common.currency') }}</p>
                                <p class="text-[10px] text-slate-500 font-medium uppercase">{{ $payment->payment_method->label() }} • {{ $payment->payment_date->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="text-right rtl:text-left">
                            <p class="text-[10px] text-slate-400 font-bold uppercase mb-1">{{ __('cases.billing.table.reference') }}</p>
                            <p class="text-xs font-medium text-slate-700">{{ $payment->reference ?: '-' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <p class="text-sm text-slate-400 font-medium italic">{{ __('cases.billing.empty.no_payments') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
