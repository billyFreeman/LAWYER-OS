@extends('layouts.app')

@section('content')
<div class="px-6 py-6 font-manrope h-full overflow-y-auto" x-data="{
    showPaymentModal: false,
    confirmAction(message, formId) {
        if(confirm(message)) {
            document.getElementById(formId).submit();
        }
    }
}">
    <!-- 1. BREADCRUMB -->
    <div class="text-[12px] text-slate-400 mb-4 flex items-center gap-2">
        <a href="{{ route('invoices.index', ['locale' => App::getLocale()]) }}" class="hover:text-[#1A2B4B] transition-colors">{{ __('invoices.show.breadcrumb') }}</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-slate-600 font-bold">{{ $invoice->number }}</span>
    </div>

    <!-- 2. PAGE HEADER ROW -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-2xl font-black text-[#1A2B4B] mb-2">{{ __('invoices.show.invoice_title') }} {{ $invoice->number }}</h1>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $invoice->status->badgeClass() }}">
                {{ $invoice->status->label() }}
            </span>
        </div>

        <div class="flex items-center gap-3">
            @if($invoice->status->value === 'draft')
                <!-- Edit -->
                <a href="{{ route('invoices.edit', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" class="border border-slate-200 bg-white text-[#1A2B4B] px-5 py-2.5 rounded-lg text-[13px] font-bold shadow-sm hover:bg-slate-50 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">edit</span>
                    {{ __('invoices.form.update') }}
                </a>

                <!-- Send -->
                <button @click="confirmAction('{{ __('invoices.confirm.send') }}', 'send-form-{{ $invoice->id }}')" class="bg-primary text-white px-6 py-2.5 rounded-lg text-[13px] font-bold shadow-md hover:opacity-90 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">send</span>
                    {{ __('invoices.show.send_invoice') }}
                </button>
                <form id="send-form-{{ $invoice->id }}" action="{{ route('invoices.send', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" method="POST" class="hidden">
                    @csrf
                </form>
            @endif

            @if($invoice->isPayable())
                <!-- Add Payment -->
                <button @click="showPaymentModal = true" class="bg-emerald-600 text-white px-6 py-2.5 rounded-lg text-[13px] font-bold shadow-md hover:bg-emerald-700 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">add_card</span>
                    {{ __('invoices.payments.add_button') }}
                </button>

                <!-- Mark Paid (Total) -->
                @if($invoice->status->value !== 'paid')
                <button @click="confirmAction('{{ __('invoices.confirm.mark_paid') }}', 'paid-form-{{ $invoice->id }}')" class="border border-emerald-600 text-emerald-600 px-5 py-2.5 rounded-lg text-[13px] font-bold hover:bg-emerald-50 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    {{ __('invoices.show.mark_paid') }}
                </button>
                <form id="paid-form-{{ $invoice->id }}" action="{{ route('invoices.mark-paid', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" method="POST" class="hidden">
                    @csrf
                </form>
                @endif
            @endif

            <!-- Download PDF -->
            <a href="{{ route('invoices.pdf.download', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" target="_blank" class="border border-slate-200 bg-white text-[#1A2B4B] px-4 py-2.5 rounded-lg font-manrope text-[13px] font-bold flex items-center gap-2 hover:bg-slate-50 transition-all shadow-sm">
                <span class="material-symbols-outlined text-lg">download</span>
                {{ __('invoices.show.download') }}
            </a>
        </div>
    </div>

    <!-- 3. INFO GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Card A: Client Info -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">{{ __('invoices.show.client_info') }}</label>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-primary font-bold">
                    {{ substr($invoice->client->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-[#1A2B4B] font-bold text-sm leading-tight">{{ $invoice->client->name }}</div>
                    <div class="text-slate-500 text-xs mt-1">{{ $invoice->client->email }}</div>
                </div>
            </div>
        </div>

        <!-- Card B: Case Info -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">{{ __('invoices.show.related_case') }}</label>
            @if($invoice->legalCase)
                <div class="text-[#1A2B4B] font-bold text-sm leading-tight">{{ $invoice->legalCase->title }}</div>
                <div class="mt-1 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="text-slate-500 text-[11px] font-medium">{{ ucfirst($invoice->legalCase->status ?? 'active') }}</span>
                </div>
            @else
                <div class="text-slate-300 text-sm italic">{{ __('invoices.show.no_case_linked') }}</div>
            @endif
        </div>

        <!-- Card C: Dates -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">{{ __('invoices.show.timeline') }}</label>
            <div class="space-y-2">
                <div class="flex justify-between text-xs">
                    <span class="text-slate-400">{{ __('invoices.show.issued') }}:</span>
                    <span class="text-[#1A2B4B] font-bold">{{ $invoice->issue_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-slate-400">{{ __('invoices.show.due') }}:</span>
                    <span class="{{ $invoice->status->value === 'overdue' ? 'text-red-600' : 'text-[#1A2B4B]' }} font-bold">{{ $invoice->due_date->format('d M Y') }}</span>
                </div>
                @if($invoice->paid_at)
                    <div class="flex justify-between text-xs pt-2 border-t border-slate-100">
                        <span class="text-emerald-600 font-bold">{{ __('invoices.show.paid') }}:</span>
                        <span class="text-emerald-600 font-bold">{{ $invoice->paid_at->format('d M Y') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Card D: Totals Summary -->
        <div class="bg-[#1A2B4B] text-white border border-[#1A2B4B] rounded-xl p-5 shadow-lg relative overflow-hidden">
            <div class="relative z-10">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">{{ __('invoices.show.total_amount') }}</label>
                <div class="text-2xl font-black">{{ number_format($invoice->total_amount, 2) }} <span class="text-xs font-normal opacity-60">MAD</span></div>
                <div class="mt-1 flex justify-between items-center text-[11px] font-bold">
                    <span class="text-emerald-400">{{ number_format($invoice->total_paid, 2) }} {{ __('invoices.payments.total_paid') }}</span>
                    <span class="text-red-400">{{ number_format($invoice->remaining_amount, 2) }} {{ __('invoices.payments.remaining') }}</span>
                </div>
            </div>
            <!-- Decorative circle -->
            <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-white/5 rounded-full"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- 4. LINE ITEMS TABLE (Col Span 2) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                <table class="w-full text-start border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="px-6 py-4 text-start">{{ __('invoices.form.description') }}</th>
                            <th class="px-6 py-4 text-center">{{ __('invoices.form.qty') }}</th>
                            <th class="px-6 py-4 text-end">{{ __('invoices.form.unit_price') }}</th>
                            <th class="px-6 py-4 text-end">{{ __('invoices.form.total') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-[13px] text-[#1A2B4B]">
                        @foreach($invoice->items as $item)
                            <tr class="border-b border-slate-100">
                                <td class="px-6 py-4 font-medium">{{ $item->description }}</td>
                                <td class="px-6 py-4 text-center text-slate-500">{{ (float)$item->quantity }}</td>
                                <td class="px-6 py-4 text-end">{{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-6 py-4 text-end font-bold">{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50/50">
                        <tr>
                            <td colspan="3" class="px-6 py-5 text-end text-sm font-bold text-slate-500">{{ __('invoices.form.grand_total') }}</td>
                            <td class="px-6 py-5 text-end text-lg font-black text-[#1A2B4B]">{{ number_format($invoice->total_amount, 2) }} <span class="text-xs font-normal text-slate-400">MAD</span></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- 5. NOTES SECTION -->
            @if($invoice->notes)
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">notes</span>
                        {{ __('invoices.form.notes') }}
                    </label>
                    <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">{{ $invoice->notes }}</p>
                </div>
            @endif
        </div>

        <!-- 6. PAYMENT HISTORY (Col Span 1) -->
        <div class="space-y-4">
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-full">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('invoices.payments.title') }}</h3>
                    <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">{{ number_format($invoice->total_paid, 2) }} MAD</span>
                </div>

                @if($invoice->payments->isEmpty())
                    <div class="flex flex-col items-center justify-center py-8 text-slate-400">
                        <span class="material-symbols-outlined text-3xl mb-2">payments</span>
                        <p class="text-xs italic">{{ __('invoices.payments.empty') }}</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($invoice->payments->sortByDesc('payment_date') as $payment)
                            <div class="flex justify-between items-start p-3 bg-slate-50 rounded-lg border border-slate-100 group">
                                <div>
                                    <div class="text-[13px] font-bold text-[#1A2B4B]">{{ number_format($payment->amount, 2) }} <span class="text-[10px] font-normal opacity-60">MAD</span></div>
                                    <div class="text-[11px] text-slate-500 flex items-center gap-1 mt-0.5">
                                        <span class="material-symbols-outlined text-[12px]">calendar_today</span>
                                        {{ $payment->payment_date->format('d M Y') }}
                                        <span class="mx-1">•</span>
                                        {{ __('invoices.payments.methods.' . $payment->payment_method) }}
                                    </div>
                                    @if($payment->notes)
                                        <div class="text-[10px] text-slate-400 mt-1 italic">{{ $payment->notes }}</div>
                                    @endif
                                </div>
                                <button @click="confirmAction('{{ __('invoices.confirm.delete') }}', 'delete-payment-{{ $payment->id }}')" class="text-slate-300 hover:text-red-600 transition-colors opacity-0 group-hover:opacity-100">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                                <form id="delete-payment-{{ $payment->id }}" action="{{ route('invoices.payments.destroy', ['locale' => App::getLocale(), 'invoice' => $invoice->id, 'payment' => $payment->id]) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($invoice->remaining_amount > 0)
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <div class="flex justify-between items-center text-xs font-bold text-slate-500 mb-4">
                        <span>{{ __('invoices.payments.remaining') }}</span>
                        <span class="text-red-600">{{ number_format($invoice->remaining_amount, 2) }} MAD</span>
                    </div>
                    <button @click="showPaymentModal = true" class="w-full py-2.5 bg-slate-100 text-[#1A2B4B] rounded-lg text-[12px] font-bold hover:bg-slate-200 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">add_card</span>
                        {{ __('invoices.payments.add_button') }}
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 7. BACK LINK -->
    <a href="{{ route('invoices.index', ['locale' => App::getLocale()]) }}" class="inline-flex items-center gap-2 text-slate-500 text-sm font-bold hover:text-[#1A2B4B] transition-colors group">
        <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
        {{ __('invoices.show.back') }}
    </a>

    <!-- ADD PAYMENT MODAL -->
    <div x-show="showPaymentModal" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden" @click.away="showPaymentModal = false">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-[#1A2B4B] text-white">
                <h3 class="font-black text-sm uppercase tracking-widest">{{ __('invoices.payments.add_button') }}</h3>
                <button @click="showPaymentModal = false" class="text-white/60 hover:text-white">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form action="{{ route('invoices.payments.store', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('invoices.payments.amount') }} (MAD)</label>
                    <input type="number" name="amount" step="0.01" max="{{ $invoice->remaining_amount }}" value="{{ $invoice->remaining_amount }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm font-bold text-[#1A2B4B]" required>
                    <p class="text-[10px] text-slate-500 mt-1 italic">{{ __('invoices.payments.remaining') }}: {{ number_format($invoice->remaining_amount, 2) }} MAD</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('invoices.payments.method') }}</label>
                        <select name="payment_method" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm font-bold text-[#1A2B4B]" required>
                            <option value="cash">{{ __('invoices.payments.methods.cash') }}</option>
                            <option value="bank_transfer">{{ __('invoices.payments.methods.bank_transfer') }}</option>
                            <option value="cheque">{{ __('invoices.payments.methods.cheque') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('invoices.payments.date') }}</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm font-bold text-[#1A2B4B]" required>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('invoices.payments.notes') }}</label>
                    <textarea name="notes" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm text-[#1A2B4B]" placeholder="..."></textarea>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" @click="showPaymentModal = false" class="flex-1 py-2.5 border border-slate-200 text-slate-600 rounded-lg text-[13px] font-bold hover:bg-slate-50 transition-all">
                        {{ __('invoices.form.cancel') }}
                    </button>
                    <button type="submit" class="flex-2 px-8 py-2.5 bg-emerald-600 text-white rounded-lg text-[13px] font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">
                        {{ __('invoices.payments.add_button') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
