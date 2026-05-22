<div class="p-0 bg-white rounded-2xl overflow-hidden shadow-2xl">
    <!-- Header -->
    <div class="px-6 py-4 bg-indigo-600 flex items-center justify-between">
        <h2 class="text-xl font-bold text-white flex items-center">
            <span class="material-symbols-outlined mr-2 rtl:ml-2">receipt_long</span>
            {{ $billing ? __('cases.billing.actions.edit_invoice') : __('cases.billing.actions.create_invoice') }}
        </h2>
        <button wire:click="closeModal" class="text-white/80 hover:text-white transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <form wire:submit="save" class="p-6 space-y-6">
        <!-- Basic Info Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">{{ __('cases.billing.form.title') }}</label>
                    <input type="text" wire:model="title" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all">
                    @error('title') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">{{ __('cases.billing.form.description') }}</label>
                    <textarea wire:model="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all"></textarea>
                </div>
            </div>

            <div class="space-y-4 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">{{ __('cases.billing.form.prefix') }}</label>
                        <input type="text" wire:model="prefix" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm uppercase">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">{{ __('cases.billing.form.due_date') }}</label>
                        <input type="date" wire:model="due_date" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">{{ __('cases.billing.form.tax_rate') }} (%)</label>
                    <input type="number" step="0.01" wire:model.live="tax_rate" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm">
                </div>
            </div>
        </div>

        <!-- Expense Recovery Quick Picker -->
        @if($recoverableExpenses->count() > 0)
            <div class="bg-indigo-50 border border-indigo-100 p-4 rounded-2xl">
                <h3 class="text-sm font-bold text-indigo-900 mb-3 flex items-center">
                    <span class="material-symbols-outlined text-lg mr-2 rtl:ml-2">receipt_long</span>
                    {{ __('cases.billing.form.recoverable_expenses') }}
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($recoverableExpenses as $exp)
                        <button type="button" wire:click="addRecoverableExpense({{ $exp->id }})" 
                            class="bg-white border border-indigo-200 hover:bg-indigo-600 hover:text-white px-3 py-1.5 rounded-lg text-xs font-medium text-indigo-700 flex items-center transition-all group shadow-sm">
                            <span class="mr-2 rtl:ml-2">{{ $exp->expense->name }} ({{ number_format($exp->allocated_amount, 2) }} {{ __('common.currency') }})</span>
                            <span class="material-symbols-outlined text-sm group-hover:scale-125 transition-transform">add_circle</span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Line Items Section -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900 flex items-center">
                    <span class="material-symbols-outlined mr-2 rtl:ml-2">list_alt</span>
                    {{ __('cases.billing.form.items') }}
                </h3>
                <button type="button" wire:click="addItem" class="text-indigo-600 hover:text-indigo-700 font-bold text-sm flex items-center">
                    <span class="material-symbols-outlined text-sm mr-1 rtl:ml-1">add_circle</span>
                    {{ __('cases.billing.actions.add_item') }}
                </button>
            </div>

            <div class="border border-slate-100 rounded-2xl overflow-hidden shadow-sm bg-slate-50/30">
                <table class="w-full border-collapse">
                    <thead class="bg-slate-100/50">
                        <tr>
                            <th class="px-4 py-3 text-left rtl:text-right text-xs font-bold text-slate-500 uppercase">{{ __('cases.billing.table.type') }}</th>
                            <th class="px-4 py-3 text-left rtl:text-right text-xs font-bold text-slate-500 uppercase">{{ __('cases.billing.table.description') }}</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase w-24">{{ __('cases.billing.table.qty') }}</th>
                            <th class="px-4 py-3 text-right rtl:text-left text-xs font-bold text-slate-500 uppercase w-32">{{ __('cases.billing.table.price') }}</th>
                            <th class="px-4 py-3 text-right rtl:text-left text-xs font-bold text-slate-500 uppercase w-32">{{ __('cases.billing.table.total') }}</th>
                            <th class="px-4 py-3 text-center w-12"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($items as $index => $item)
                            <tr wire:key="billing-item-{{ $index }}">
                                <td class="px-4 py-3">
                                    <select wire:model="items.{{ $index }}.type" class="w-full bg-slate-50 border-0 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                                        @foreach(App\Enums\CaseBillingItemType::cases() as $type)
                                            <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" wire:model="items.{{ $index }}.description" 
                                        class="w-full bg-slate-50 border-0 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500" placeholder="{{ __('cases.billing.placeholders.item_description') }}">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" step="0.01" wire:model.live="items.{{ $index }}.quantity" wire:change="updateItemTotal({{ $index }})"
                                        class="w-full bg-slate-50 border-0 rounded-lg text-sm text-center focus:ring-2 focus:ring-indigo-500">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" step="0.01" wire:model.live="items.{{ $index }}.unit_price" wire:change="updateItemTotal({{ $index }})"
                                        class="w-full bg-slate-50 border-0 rounded-lg text-sm text-right rtl:text-left focus:ring-2 focus:ring-indigo-500">
                                </td>
                                <td class="px-4 py-3 text-right rtl:text-left font-bold text-slate-900 text-sm">
                                    {{ number_format($item['total'], 2) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" wire:click="removeItem({{ $index }})" class="text-slate-300 hover:text-rose-600 transition-colors">
                                        <span class="material-symbols-outlined text-xl">delete</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50/50">
                        @php
                            $subtotal = collect($items)->sum('total');
                            $tax = $subtotal * ($tax_rate / 100);
                            $total = $subtotal + $tax;
                        @endphp
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-right rtl:text-left text-sm font-medium text-slate-500">{{ __('cases.billing.table.subtotal') }}</td>
                            <td class="px-4 py-2 text-right rtl:text-left text-sm font-bold text-slate-900">{{ number_format($subtotal, 2) }}</td>
                            <td></td>
                        </tr>
                        @if($tax_rate > 0)
                            <tr>
                                <td colspan="4" class="px-4 py-2 text-right rtl:text-left text-sm font-medium text-slate-500">{{ __('cases.billing.table.tax') }} ({{ $tax_rate }}%)</td>
                                <td class="px-4 py-2 text-right rtl:text-left text-sm font-bold text-slate-900">{{ number_format($tax, 2) }}</td>
                                <td></td>
                            </tr>
                        @endif
                        <tr class="border-t border-slate-200">
                            <td colspan="4" class="px-4 py-4 text-right rtl:text-left font-bold text-slate-900 uppercase tracking-wider">{{ __('cases.billing.table.total_amount') }}</td>
                            <td class="px-4 py-4 text-right rtl:text-left font-extrabold text-indigo-600 text-lg">{{ number_format($total, 2) }} {{ __('common.currency') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @error('items') <p class="text-xs text-rose-500 font-bold">{{ $message }}</p> @enderror
        </div>

        <!-- Footer Actions -->
        <div class="flex items-center justify-end space-x-3 rtl:space-x-reverse pt-4 border-t border-slate-100">
            <button type="button" wire:click="closeModal" class="px-6 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-all">
                {{ __('common.actions.cancel') }}
            </button>
            <button type="submit" class="px-8 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 transition-all transform active:scale-95">
                {{ $billing ? __('cases.billing.actions.save_changes') : __('cases.billing.actions.generate_invoice') }}
            </button>
        </div>
    </form>
</div>
