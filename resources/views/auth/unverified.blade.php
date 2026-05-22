@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center p-6 font-inter">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden relative group">
        
        <!-- Top accent line -->
        <div class="h-1 w-full bg-indigo-500 absolute top-0 left-0"></div>

        <div class="p-8 text-center">
            <!-- Icon -->
            <div class="mx-auto w-16 h-16 bg-amber-50 rounded-full flex items-center justify-center mb-6 border border-amber-100">
                <span class="material-symbols-outlined text-[32px] text-amber-500">
                    admin_panel_settings
                </span>
            </div>

            <!-- Title -->
            <h2 class="text-xl font-bold text-slate-900 mb-2 font-manrope">
                {{ __('auth.unverified_title') }}
            </h2>

            <!-- Message -->
            <p class="text-sm text-slate-500 mb-8 leading-relaxed">
                {{ __('auth.unverified_message') }}
            </p>

            <!-- Support Button -->
            <a href="mailto:support@lexmorocco.com" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors focus:ring-4 focus:ring-indigo-600/10 outline-none">
                <span class="material-symbols-outlined text-[18px] mr-2 {{ app()->getLocale() == 'ar' ? 'ml-2 mr-0' : '' }}">
                    support_agent
                </span>
                {{ __('auth.contact_support') }}
            </a>

            <!-- Go Back Link -->
            <div class="mt-6">
                <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 transition-colors flex items-center justify-center">
                    <span class="material-symbols-outlined text-[16px] mr-1 {{ app()->getLocale() == 'ar' ? 'ml-1 mr-0 rotate-180' : '' }}">
                        arrow_back
                    </span>
                    {{ __('auth.go_back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
