@extends('layouts.app')

@section('content')
@php
    $itemsData = $invoice->items->map(function($i) {
        return [
            'id' => $i->id,
            'description' => $i->description,
            'quantity' => (float)$i->quantity,
            'unit_price' => (float)$i->unit_price,
            'total' => (float)$i->total
        ];
    });
@endphp
<div class="px-6 py-6 font-manrope h-full overflow-y-auto" x-data="{
    items: {{ Js::from($itemsData) }},
    get grandTotal() { 
        return this.items.reduce((s, i) => s + i.total, 0) 
    },
    addItem() { 
        this.items.push({ id: null, description: '', quantity: 1, unit_price: 0, total: 0 }) 
    },
    removeItem(index) { 
        if(this.items.length > 1) this.items.splice(index, 1) 
    },
    calcLine(item) { 
        item.total = parseFloat((item.quantity * item.unit_price).toFixed(2)) 
    }
}">
    <!-- 1. PAGE HEADER -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-[#1A2B4B]">{{ __('invoices.form.edit_title') }} <span class="text-slate-400">#{{ $invoice->number }}</span></h1>
            <p class="text-sm text-slate-500">{{ __('invoices.subtitle') }}</p>
        </div>
        <div class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $invoice->status->badgeClass() }}">
            {{ $invoice->status->label() }}
        </div>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-xl">
            <div class="flex items-center gap-2 text-red-600 font-bold text-sm mb-2">
                <span class="material-symbols-outlined text-lg">error</span>
                {{ __('Please fix the following errors:') }}
            </div>
            <ul class="list-disc list-inside text-xs text-red-500 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('invoices.update', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        @csrf
        @method('PUT')

        <!-- 2. FORM FIELDS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Client -->
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('invoices.form.client') }}</label>
                <select name="client_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none transition-all @error('client_id') border-red-300 @enderror">
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
                @error('client_id') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            <!-- Case -->
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('invoices.form.legal_case') }}</label>
                <select name="legal_case_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none transition-all">
                    <option value="">{{ __('invoices.form.no_case') }}</option>
                    @foreach($cases as $case)
                        <option value="{{ $case->id }}" {{ old('legal_case_id', $invoice->case_id) == $case->id ? 'selected' : '' }}>
                            {{ $case->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Issue Date -->
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('invoices.form.issue_date') }}</label>
                <input type="date" name="issue_date" value="{{ old('issue_date', $invoice->issue_date->format('Y-m-d')) }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none transition-all @error('issue_date') border-red-300 @enderror">
                @error('issue_date') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            <!-- Due Date -->
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('invoices.form.due_date') }}</label>
                <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none transition-all @error('due_date') border-red-300 @enderror">
                @error('due_date') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            <!-- Notes -->
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">{{ __('invoices.form.notes') }}</label>
                <textarea name="notes" rows="3" placeholder="{{ __('invoices.form.notes_placeholder') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none transition-all">{{ old('notes', $invoice->notes) }}</textarea>
            </div>
        </div>

        <!-- 3. LINE ITEMS SECTION -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
                <label class="text-[11px] font-black text-[#1A2B4B] uppercase tracking-widest">{{ __('invoices.form.line_items') }}</label>
                <button type="button" @click="addItem()" class="text-primary text-xs font-bold flex items-center gap-1 hover:underline">
                    <span class="material-symbols-outlined text-sm">add_circle</span>
                    {{ __('invoices.form.add_item') }}
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="flex items-start gap-3 p-3 bg-slate-50/50 rounded-xl border border-slate-100 transition-all">
                        <!-- Description -->
                        <div class="flex-1">
                            <input type="text" x-model="item.description" placeholder="{{ __('invoices.form.description') }}..." class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none shadow-sm" required>
                            <!-- Hidden inputs for submission -->
                            <input type="hidden" :name="`items[${index}][id]`" :value="item.id">
                            <input type="hidden" :name="`items[${index}][description]`" :value="item.description">
                            <input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity">
                            <input type="hidden" :name="`items[${index}][unit_price]`" :value="item.unit_price">
                        </div>

                        <!-- Qty -->
                        <div class="w-24">
                            <input type="number" x-model.number="item.quantity" @input="calcLine(item)" step="0.01" min="0.01" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none shadow-sm text-center" required>
                        </div>

                        <!-- Unit Price -->
                        <div class="w-32">
                            <input type="number" x-model.number="item.unit_price" @input="calcLine(item)" step="0.01" min="0" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-[#1A2B4B] focus:ring-1 focus:ring-primary outline-none shadow-sm text-end" required>
                        </div>

                        <!-- Total -->
                        <div class="w-32">
                            <div class="w-full bg-slate-100 border border-slate-200 rounded-lg px-3 py-2 text-[13px] text-slate-500 font-bold text-end shadow-inner" x-text="item.total.toFixed(2)"></div>
                        </div>

                        <!-- Remove -->
                        <button type="button" x-show="items.length > 1" @click="removeItem(index)" class="p-2 text-slate-300 hover:text-red-500 transition-colors">
                            <span class="material-symbols-outlined">remove_circle</span>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- 4. GRAND TOTAL ROW -->
        <div class="flex justify-end items-center gap-4 py-4 border-t border-slate-100">
            <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">{{ __('invoices.form.grand_total') }}:</span>
            <div class="text-2xl font-black text-[#1A2B4B]">
                <span x-text="grandTotal.toFixed(2)"></span> 
                <span class="text-xs font-normal text-slate-400">MAD</span>
            </div>
        </div>

        <!-- 5. FORM ACTIONS -->
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
            <a href="{{ route('invoices.show', ['locale' => App::getLocale(), 'invoice' => $invoice->id]) }}" class="border border-slate-200 bg-white text-slate-600 px-6 py-2.5 rounded-lg text-[13px] font-bold hover:bg-slate-50 transition-all">
                {{ __('invoices.form.cancel') }}
            </a>
            <button type="submit" class="bg-primary text-white px-8 py-2.5 rounded-lg font-bold text-[13px] shadow-lg shadow-blue-900/20 hover:opacity-90 transition-all">
                {{ __('invoices.form.update') }}
            </button>
        </div>
    </form>
</div>
@endsection
