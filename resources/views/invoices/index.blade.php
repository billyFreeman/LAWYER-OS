@extends('layouts.app')

@section('content')
<div class="px-6 py-6 font-manrope h-full overflow-y-auto" x-data="{
    confirmDelete(invoiceId) {
        if(confirm('{{ __('invoices.confirm.delete') }}')) {
            document.getElementById('delete-form-' + invoiceId).submit();
        }
    },
    confirmSend(invoiceId) {
        if(confirm('{{ __('invoices.confirm.send') }}')) {
            document.getElementById('send-form-' + invoiceId).submit();
        }
    }
}">
    <!-- 1. PAGE HEADER ROW -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold text-[#1A2B4B]">{{ __('invoices.title') }}</h1>
            <p class="text-sm text-slate-500">{{ __('invoices.subtitle') }}</p>
        </div>
        <a href="{{ route('invoices.create', ['locale' => App::getLocale()]) }}" class="bg-primary text-white px-4 py-2 rounded-lg font-bold text-[13px] flex items-center gap-2 shadow-lg shadow-blue-900/20 hover:opacity-90 transition-all">
            <span class="material-symbols-outlined text-[18px]">add</span>
            {{ __('invoices.add_new') }}
        </a>
    </div>

    <!-- 2. FILTER BAR -->
    <div class="bg-white border border-slate-200 rounded-xl p-4 mb-6 shadow-sm">
        <form action="{{ route('invoices.index', ['locale' => App::getLocale()]) }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('invoices.filter.status') }}</label>
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none transition-all">
                    <option value="">{{ __('invoices.filter.all_statuses') }}</option>
                    @foreach(App\Enums\InvoiceStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ ($filters['status'] ?? '') == $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('invoices.filter.client') }}</label>
                <input type="text" name="client" value="{{ $filters['client'] ?? '' }}" placeholder="{{ __('invoices.filter.search_client') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none transition-all">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('invoices.filter.from') }}</label>
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none transition-all">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-white border border-slate-200 text-[#1A2B4B] px-4 py-2 rounded-lg font-bold text-[13px] hover:bg-slate-50 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">filter_list</span>
                    {{ __('invoices.filter.apply') }}
                </button>
                @if(!empty($filters))
                    <a href="{{ route('invoices.index', ['locale' => App::getLocale()]) }}" class="p-2 text-slate-400 hover:text-red-500 transition-colors" title="{{ __('invoices.filter.clear') }}">
                        <span class="material-symbols-outlined">restart_alt</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 3. INVOICE TABLE -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
        <table class="w-full text-start border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <th class="px-6 py-4 text-start w-16">{{ __('invoices.table.number') }}</th>
                    <th class="px-6 py-4 text-start">{{ __('invoices.table.client') }}</th>
                    <th class="px-6 py-4 text-start">{{ __('invoices.table.case') }}</th>
                    <th class="px-6 py-4 text-start">{{ __('invoices.table.issue_date') }}</th>
                    <th class="px-6 py-4 text-end">{{ __('invoices.table.total') }}</th>
                    <th class="px-6 py-4 text-center">{{ __('invoices.table.status') }}</th>
                    <th class="px-6 py-4 text-end">{{ __('invoices.table.actions') }}</th>
                </tr>
            </thead>
            <tbody class="text-[13px] text-[#1A2B4B]">
                @forelse($invoices as $invoice)
                    <tr class="border-b border-slate-100 hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4 font-bold text-slate-400">#{{ $invoice->number }}</td>
                        <td class="px-6 py-4">
                            <div class="font-bold">{{ $invoice->client->name }}</div>
                            <div class="text-[11px] text-slate-500">{{ $invoice->client->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-slate-600 italic">{{ $invoice->legalCase->title ?? '—' }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">
                            {{ $invoice->issue_date->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="font-black">{{ number_format($invoice->total_amount, 2) }} <span class="text-[10px] text-slate-400 font-normal">MAD</span></div>
                            @if($invoice->total_paid > 0 && $invoice->status->value !== 'paid')
                                <div class="text-[10px] text-emerald-600 font-bold mt-0.5">
                                    {{ __('invoices.payments.total_paid') }}: {{ number_format($invoice->total_paid, 2) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $invoice->status->badgeClass() }}">
                                {{ $invoice->status->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex justify-end items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('invoices.show', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" class="p-1.5 text-slate-400 hover:text-primary hover:bg-slate-100 rounded-md transition-all" title="View Details">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </a>
                                
                                @if($invoice->status->value === 'draft')
                                    <a href="{{ route('invoices.edit', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" class="p-1.5 text-slate-400 hover:text-[#1A2B4B] hover:bg-slate-100 rounded-md transition-all" title="Edit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    
                                    <button @click="confirmSend({{ $invoice->id }})" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-md transition-all" title="{{ __('invoices.show.send_invoice') }}">
                                        <span class="material-symbols-outlined text-lg">send</span>
                                    </button>
                                    <form id="send-form-{{ $invoice->id }}" action="{{ route('invoices.send', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" method="POST" class="hidden">
                                        @csrf
                                    </form>

                                    <button @click="confirmDelete({{ $invoice->id }})" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-all" title="Delete">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                    <form id="delete-form-{{ $invoice->id }}" action="{{ route('invoices.destroy', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <span class="material-symbols-outlined text-slate-200 text-6xl mb-4">receipt_long</span>
                                <p class="text-slate-400 font-bold mb-2">{{ __('invoices.empty.title') }}</p>
                                <a href="{{ route('invoices.create', ['locale' => App::getLocale()]) }}" class="text-primary text-[13px] font-bold hover:underline">
                                    {{ __('invoices.empty.cta') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($invoices->hasPages())
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
