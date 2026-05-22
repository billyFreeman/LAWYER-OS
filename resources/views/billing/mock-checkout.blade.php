@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[70vh] p-6">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 p-10 max-w-md w-full text-center">
        <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="material-symbols-outlined text-4xl">payments</span>
        </div>
        
        <h1 class="text-2xl font-black text-[#1A2B4B] mb-2">Simulated Checkout</h1>
        <p class="text-slate-500 text-sm mb-8">This is a mock payment gateway for development purposes. No real money will be charged.</p>
        
        <div class="bg-slate-50 rounded-2xl p-6 mb-8 text-start space-y-3">
            <div class="flex justify-between text-xs uppercase tracking-widest font-black text-slate-400">
                <span>Invoice Number</span>
                <span class="text-[#1A2B4B]">{{ $invoice->invoice_number }}</span>
            </div>
            <div class="flex justify-between text-xs uppercase tracking-widest font-black text-slate-400">
                <span>Plan</span>
                <span class="text-[#1A2B4B]">{{ $invoice->subscription->plan->name }}</span>
            </div>
            <div class="border-t border-slate-200 pt-3 flex justify-between">
                <span class="font-bold text-[#1A2B4B]">Total Amount</span>
                <span class="font-black text-xl text-[#1A2B4B]">{{ $invoice->formattedAmount() }}</span>
            </div>
        </div>
        
        <div class="space-y-3">
            <form method="POST" action="{{ route('billing.subscribe', ['locale' => App::getLocale(), 'plan' => $invoice->subscription->plan_id]) }}">
                @csrf
                <input type="hidden" name="billing_cycle" value="{{ $invoice->subscription->billing_cycle->value }}">
                <button type="submit" class="w-full py-4 bg-emerald-500 text-white rounded-2xl font-black shadow-lg shadow-emerald-200 hover:bg-emerald-600 transition-all">
                    Confirm Mock Payment
                </button>
            </form>
            
            <a href="{{ route('billing.plans', ['locale' => App::getLocale()]) }}" class="block text-sm text-slate-400 hover:text-slate-600 font-bold transition-colors">
                Cancel and return
            </a>
        </div>
    </div>
</div>
@endsection
