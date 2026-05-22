@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto" style="padding: 3rem 2rem; background-color: #F8FAFC; min-height: 100vh;">
    <div class="max-w-5xl mx-auto">
        
        <!-- Navigation Header -->
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 3rem;">
            <div style="display: flex; align-items: center; gap: 1.25rem;">
                <a href="{{ route('documents.workspace', ['locale' => app()->getLocale()]) }}" 
                   style="width: 44px; height: 44px; background: white; border: 1px solid #E2E8F0; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #1A2B4B; text-decoration: none; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: all 0.2s;"
                   onmouseover="this.style.borderColor='#1A2B4B'; this.style.backgroundColor='#F1F5F9'"
                   onmouseout="this.style.borderColor='#E2E8F0'; this.style.backgroundColor='white'">
                    <span class="material-symbols-outlined" style="{{ app()->getLocale() == 'ar' ? 'transform: rotate(180deg)' : '' }}">arrow_back</span>
                </a>
                <div>
                    <h1 style="font-size: 32px; font-weight: 800; color: #1A2B4B; font-family: 'Manrope', sans-serif; letter-spacing: -0.02em;">{{ __('documents.generate.title') }}</h1>
                    <p style="font-size: 14px; color: #64748B; font-family: 'Inter', sans-serif; margin-top: 0.25rem;">{{ __('documents.generate.wizard_subtitle') }}</p>
                </div>
            </div>
        </div>

        <livewire:document-generator />

    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    /* Custom Scrollbar for list selections */
    [style*="overflow-y: auto"]::-webkit-scrollbar {
        width: 6px;
    }
    [style*="overflow-y: auto"]::-webkit-scrollbar-track {
        background: #F1F5F9;
        border-radius: 10px;
    }
    [style*="overflow-y: auto"]::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 10px;
    }
</style>
@endsection
