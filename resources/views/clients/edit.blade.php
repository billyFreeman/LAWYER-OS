@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-8 max-w-5xl mx-auto w-full">
    <!-- Back Navigation -->
    <div class="mb-6">
        <a href="{{ route('clients.show', ['locale' => App::getLocale(), 'client' => $client->id]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-primary transition-colors group">
            <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
            {{ __('clients.show.back') }}
        </a>
    </div>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="font-h1 text-[#1A2B4B] mb-2 uppercase tracking-tight">{{ __('clients.form.edit_title') }}: <span class="text-primary">{{ $client->name }}</span></h1>
        <p class="text-slate-500 font-medium text-sm">{{ __('clients.subtitle') }}</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-6 rounded-3xl mb-8 text-sm font-medium border border-red-100 animate-in fade-in slide-in-from-top-4 duration-300">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clients.update', ['locale' => App::getLocale(), 'client' => $client->id]) }}" method="POST" x-data="{ type: '{{ old('type', $client->type->value ?? \App\Enums\ClientType::INDIVIDUAL->value) }}' }">
        @csrf
        @method('PUT')

        <!-- Main Card -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col mb-8">
            <div class="p-8 md:p-10 space-y-10">
                <!-- Basic Info Section -->
                <div>
                    <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-sm">person</span>
                        </div>
                        {{ __('clients.form.personal_details') }}
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.form.name') }}</label>
                            <input type="text" name="name" value="{{ old('name', $client->name) }}" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                        </div>
                        <div>
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.form.type') }}</label>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="type" value="{{ \App\Enums\ClientType::INDIVIDUAL->value }}" x-model="type" class="peer hidden">
                                    <div class="px-4 py-3 border border-slate-100 rounded-xl bg-slate-50 text-slate-500 font-bold text-xs text-center peer-checked:bg-primary peer-checked:text-white transition-all shadow-sm">
                                        {{ \App\Enums\ClientType::INDIVIDUAL->label() }}
                                    </div>
                                </label>
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="type" value="{{ \App\Enums\ClientType::CORPORATE->value }}" x-model="type" class="peer hidden">
                                    <div class="px-4 py-3 border border-slate-100 rounded-xl bg-slate-50 text-slate-500 font-bold text-xs text-center peer-checked:bg-primary peer-checked:text-white transition-all shadow-sm">
                                        {{ \App\Enums\ClientType::CORPORATE->label() }}
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.form.status') }}</label>
                            <select name="status" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                                <option value="active" {{ old('status', $client->status) === 'active' ? 'selected' : '' }}>{{ __('clients.form.active') }}</option>
                                <option value="pending" {{ old('status', $client->status) === 'pending' ? 'selected' : '' }}>{{ __('clients.form.pending') }}</option>
                                <option value="archived" {{ old('status', $client->status) === 'archived' ? 'selected' : '' }}>{{ __('clients.filter.archived') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-slate-50"></div>

                <!-- Identity & Registration Section -->
                <div>
                    <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-sm">badge</span>
                        </div>
                        {{ __('clients.form.identity_details') ?? 'Identity & Registration' }}
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div x-show="type === '{{ \App\Enums\ClientType::INDIVIDUAL->value }}'" x-transition class="md:col-span-2">
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.form.cin') ?? 'CIN' }}</label>
                            <input type="text" name="cin" value="{{ old('cin', $client->cin) }}" class="w-full md:w-1/2 bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                        </div>

                        <div x-show="type === '{{ \App\Enums\ClientType::CORPORATE->value }}'" x-transition class="contents">
                            <div>
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.form.rc') ?? 'Registre de Commerce (RC)' }}</label>
                                <input type="text" name="rc" value="{{ old('rc', $client->rc) }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                            </div>
                            <div>
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.form.patent') ?? 'Patent' }}</label>
                                <input type="text" name="patent" value="{{ old('patent', $client->patent) }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                            </div>
                            <div>
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.form.cnss_number') ?? 'CNSS Number' }}</label>
                                <input type="text" name="cnss_number" value="{{ old('cnss_number', $client->cnss_number) }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-slate-50"></div>

                <!-- Contact Info Section -->
                <div>
                    <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-sm">contact_mail</span>
                        </div>
                        {{ __('clients.form.contact_details') }}
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.show.email') }}</label>
                            <input type="email" name="email" value="{{ old('email', $client->email) }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                        </div>
                        <div>
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.show.phone') }}</label>
                            <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 block">{{ __('clients.show.address') }}</label>
                            <textarea name="address" rows="3" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">{{ old('address', $client->address) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-slate-50"></div>

                <!-- Additional Notes Section -->
                <div>
                    <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-sm">sticky_note_2</span>
                        </div>
                        {{ __('clients.form.notes') }}
                    </h2>
                    <div>
                        <textarea name="notes" rows="4" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-[#1A2B4B] focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">{{ old('notes', $client->notes) }}</textarea>
                    </div>
                </div>

            </div>
            
            <div class="bg-slate-50/50 px-8 py-8 flex justify-end gap-3 border-t border-slate-50">
                <a href="{{ route('clients.show', ['locale' => App::getLocale(), 'client' => $client->id]) }}" class="px-8 py-3 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">
                    {{ __('clients.form.cancel') }}
                </a>
                <button type="submit" class="px-10 py-3 bg-[#1A2B4B] text-white text-xs font-black rounded-2xl shadow-lg hover:shadow-primary/20 transition-all uppercase tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">save</span>
                    {{ __('clients.form.save') }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
