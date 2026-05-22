<div>
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4 text-start text-[10px] uppercase tracking-wider font-black text-slate-400">{{ __('billing.history.invoice') }}</th>
                        <th class="px-6 py-4 text-start text-[10px] uppercase tracking-wider font-black text-slate-400">{{ __('billing.history.plan') }}</th>
                        <th class="px-6 py-4 text-start text-[10px] uppercase tracking-wider font-black text-slate-400">{{ __('billing.history.date') }}</th>
                        <th class="px-6 py-4 text-start text-[10px] uppercase tracking-wider font-black text-slate-400">{{ __('billing.history.amount') }}</th>
                        <th class="px-6 py-4 text-start text-[10px] uppercase tracking-wider font-black text-slate-400">{{ __('billing.history.status') }}</th>
                        <th class="px-6 py-4 text-end text-[10px] uppercase tracking-wider font-black text-slate-400">{{ __('billing.history.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $invoice)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-[#1A2B4B]">{{ $invoice->invoice_number }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-[#1A2B4B]">{{ $invoice->subscription->plan->name }}</span>
                                    <span class="text-[10px] text-slate-400 uppercase tracking-tight">{{ $invoice->subscription->billing_cycle->label() }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                {{ $invoice->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-black text-[#1A2B4B]">{{ $invoice->formattedAmount() }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $invoice->status->badgeClass() }}">
                                    {{ $invoice->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-end">
                                <button class="p-2 text-slate-400 hover:text-[#1A2B4B] transition-colors rounded-lg hover:bg-slate-100" title="{{ __('billing.history.download') }}">
                                    <span class="material-symbols-outlined text-xl">download</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <span class="material-symbols-outlined text-4xl text-slate-200">receipt_long</span>
                                    <span class="text-sm text-slate-400 font-medium">{{ __('billing.history.empty') }}</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($invoices->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>
