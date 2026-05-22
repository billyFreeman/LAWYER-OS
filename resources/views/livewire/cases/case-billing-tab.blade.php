<div class="space-y-6">
    <!-- 📊 Financial KPI Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Revenue Card -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center space-x-4 rtl:space-x-reverse">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">{{ __('cases.billing.stats.gross_revenue') }}</p>
                <p class="text-xl font-bold text-slate-900">{{ number_format($stats['gross_revenue'], 2) }} <span class="text-xs font-normal text-slate-400">{{ __('common.currency') }}</span></p>
            </div>
        </div>

        <!-- Collected Card -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center space-x-4 rtl:space-x-reverse">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <span class="material-symbols-outlined text-2xl">payments</span>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">{{ __('cases.billing.stats.collected') }}</p>
                <p class="text-xl font-bold text-emerald-600">{{ number_format($stats['collected'], 2) }} <span class="text-xs font-normal text-slate-400">{{ __('common.currency') }}</span></p>
            </div>
        </div>

        <!-- Outstanding Card -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center space-x-4 rtl:space-x-reverse">
            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                <span class="material-symbols-outlined text-2xl">pending_actions</span>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">{{ __('cases.billing.stats.outstanding') }}</p>
                <p class="text-xl font-bold text-amber-600">{{ number_format($stats['outstanding'], 2) }} <span class="text-xs font-normal text-slate-400">{{ __('common.currency') }}</span></p>
            </div>
        </div>

        <!-- Profitability Card -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center space-x-4 rtl:space-x-reverse">
            <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                <span class="material-symbols-outlined text-2xl">trending_up</span>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">{{ __('cases.billing.stats.net_profit') }}</p>
                <div class="flex items-baseline space-x-2 rtl:space-x-reverse">
                    <p class="text-xl font-bold text-purple-600">{{ number_format($stats['net_profit'], 2) }}</p>
                    <span class="text-xs font-bold px-1.5 py-0.5 rounded bg-purple-100 text-purple-700">{{ $stats['margin'] }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ⚡ Quick Actions & Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-50 p-4 rounded-2xl">
        <div class="flex items-center space-x-4 rtl:space-x-reverse flex-1">
            <div class="relative flex-1 max-w-xs">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                <input type="text" wire:model.live="search" placeholder="{{ __('cases.billing.placeholders.search_invoice') }}" 
                    class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
            </div>
            <select wire:model.live="status" class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                <option value="">{{ __('cases.billing.filters.all_statuses') }}</option>
                @foreach(App\Enums\CaseBillingStatus::cases() as $s)
                    <option value="{{ $s->value }}">{{ $s->label() }}</option>
                @endforeach
            </select>
        </div>
        <button onclick="Livewire.dispatch('openModal', { component: 'cases.case-billing-form', arguments: { case: {{ $case->id }} } })" 
            class="flex items-center justify-center space-x-2 rtl:space-x-reverse bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-semibold transition-all shadow-sm">
            <span class="material-symbols-outlined text-xl">add_card</span>
            <span>{{ __('cases.billing.actions.create_invoice') }}</span>
        </button>
    </div>

    <!-- 📄 Invoices Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left rtl:text-right border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('cases.billing.table.invoice') }}</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('cases.billing.table.client') }}</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('cases.billing.table.amount') }}</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('cases.billing.table.balance') }}</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('cases.billing.table.status') }}</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right rtl:text-left">{{ __('cases.billing.table.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($billings as $billing)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-900">{{ $billing->invoice_number }}</span>
                                <span class="text-xs text-slate-500">{{ $billing->title }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-medium text-slate-700">{{ $billing->client->name }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-900">{{ number_format($billing->total_amount, 2) }} {{ __('common.currency') }}</span>
                                <span class="text-[10px] text-slate-400">{{ __('cases.billing.table.tax') }}: {{ number_format($billing->tax_amount, 2) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($billing->balance_due > 0)
                                <span class="text-sm font-bold text-amber-600">{{ number_format($billing->balance_due, 2) }} {{ __('common.currency') }}</span>
                            @else
                                <span class="text-xs font-bold text-emerald-600 flex items-center">
                                    <span class="material-symbols-outlined text-sm mr-1 rtl:ml-1">check_circle</span>
                                    {{ __('cases.billing.status.paid') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $billing->status->badgeClass() }}">
                                {{ $billing->status->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right rtl:text-left space-x-2 rtl:space-x-reverse">
                            <button wire:click="viewInvoice({{ $billing->id }})" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors" title="{{ __('cases.billing.actions.view') }}">
                                <span class="material-symbols-outlined text-xl">visibility</span>
                            </button>
                            <button onclick="Livewire.dispatch('openModal', { component: 'cases.billing-payments-manager', arguments: { billing: {{ $billing->id }} } })" 
                                class="p-2 text-slate-400 hover:text-emerald-600 transition-colors" title="{{ __('cases.billing.actions.add_payment') }}">
                                <span class="material-symbols-outlined text-xl">add_card</span>
                            </button>
                            <button wire:click="downloadPdf({{ $billing->id }})" class="p-2 text-slate-400 hover:text-red-600 transition-colors" title="{{ __('cases.billing.actions.download') }}">
                                <span class="material-symbols-outlined text-xl">picture_as_pdf</span>
                            </button>
                            @can('delete', $billing)
                                <button wire:confirm="{{ __('cases.billing.messages.confirm_delete') }}" wire:click="deleteBilling({{ $billing->id }})" 
                                    class="p-2 text-slate-400 hover:text-rose-600 transition-colors" title="{{ __('cases.billing.actions.delete') }}">
                                    <span class="material-symbols-outlined text-xl">delete</span>
                                </button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <span class="material-symbols-outlined text-6xl text-slate-200 mb-4">receipt_long</span>
                                <h3 class="text-lg font-bold text-slate-900">{{ __('cases.billing.empty.title') }}</h3>
                                <p class="text-slate-500 max-w-xs mx-auto">{{ __('cases.billing.empty.subtitle') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($billings->hasPages())
            <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
                {{ $billings->links() }}
            </div>
        @endif
    </div>

    <!-- ⚠️ Outstanding Alerts -->
    @php
        $overdueCount = $case->billings()->where('status', App\Enums\CaseBillingStatus::Overdue)->count();
    @endphp
    @if($overdueCount > 0)
        <div class="flex items-center p-4 bg-rose-50 border border-rose-100 rounded-2xl text-rose-800 animate-pulse">
            <span class="material-symbols-outlined mr-3 rtl:ml-3">warning</span>
            <span class="text-sm font-bold">
                {{ __('cases.billing.alerts.overdue_warning', ['count' => $overdueCount]) }}
            </span>
        </div>
    @endif
</div>
