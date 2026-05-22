@extends('layouts.guest')

@section('content')
<div class="flex min-h-screen bg-[#F8FAFC]" x-data="{ 
    step: 1,
    canGoNext() {
        if (this.step === 1) {
            return document.getElementById('name').value && 
                   document.getElementById('email').value && 
                   document.getElementById('password').value && 
                   document.getElementById('password').value === document.getElementById('password_confirmation').value;
        }
        if (this.step === 2) {
            return document.getElementById('firm_name').value && document.getElementById('city').value;
        }
        return true;
    }
}">
    <!-- Sidebar -->
    <aside class="hidden lg:flex w-[320px] shrink-0 bg-[#1e2a47] flex-col justify-between relative overflow-hidden text-white">
        <!-- Background Overlay -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-20"></div>
        </div>

        <div class="relative z-10 p-8 flex-1">
            <div class="mb-12">
                <h1 class="text-white text-[20px] font-manrope font-bold tracking-tighter uppercase">LexMorocco</h1>
                <p class="text-slate-400 font-inter text-[11px] mt-1 tracking-wide">{{ __('dashboard.app_name') }}</p>
            </div>
            
            <div class="space-y-8">
                <!-- Step 1 -->
                <div class="flex items-start gap-4 transition-all duration-300">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-bold text-sm shadow-md transition-colors duration-300" 
                        :class="step >= 1 ? 'bg-emerald-600 text-white' : 'border border-slate-500 text-slate-400'">1</div>
                    <div class="pt-1 space-y-1">
                        <h3 class="font-inter text-[13px] font-bold transition-colors duration-300" :class="step >= 1 ? 'text-white' : 'text-slate-400'">{{ __('auth.step_1_title') }}</h3>
                        <p class="text-[11px] transition-colors duration-300" :class="step >= 1 ? 'text-slate-400' : 'text-slate-500'">{{ __('auth.step_1_desc') }}</p>
                    </div>
                </div>
                <!-- Step 2 -->
                <div class="flex items-start gap-4 transition-all duration-300">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-bold text-sm transition-colors duration-300" 
                        :class="step >= 2 ? 'bg-emerald-600 text-white shadow-md' : 'border border-slate-500 text-slate-400'">2</div>
                    <div class="pt-1 space-y-1">
                        <h3 class="font-inter text-[13px] font-medium transition-colors duration-300" :class="step >= 2 ? 'text-white font-bold' : 'text-slate-400'">{{ __('auth.step_2_title') }}</h3>
                        <p class="text-[11px] transition-colors duration-300" :class="step >= 2 ? 'text-slate-400' : 'text-slate-500'">{{ __('auth.step_2_desc') }}</p>
                    </div>
                </div>
                <!-- Step 3 -->
                <div class="flex items-start gap-4 transition-all duration-300">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-bold text-sm transition-colors duration-300" 
                        :class="step >= 3 ? 'bg-emerald-600 text-white shadow-md' : 'border border-slate-500 text-slate-400'">3</div>
                    <div class="pt-1 space-y-1">
                        <h3 class="font-inter text-[13px] font-medium transition-colors duration-300" :class="step >= 3 ? 'text-white font-bold' : 'text-slate-400'">{{ __('auth.step_3_title') }}</h3>
                        <p class="text-[11px] transition-colors duration-300" :class="step >= 3 ? 'text-slate-400' : 'text-slate-500'">{{ __('auth.step_3_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Badge -->
        <div class="relative z-10 p-8">
            <div class="bg-white/5 p-5 rounded-xl border border-white/10">
                <div class="flex items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-emerald-500 text-lg" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                    <h4 class="font-inter text-white text-[13px] font-bold">{{ __('auth.security_certified') }}</h4>
                </div>
                <p class="text-[11px] text-slate-400 leading-relaxed">{{ __('auth.security_desc') }}</p>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col items-center justify-center p-6 lg:p-12 overflow-y-auto w-full">
        <div class="w-full max-w-[760px]">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="font-inter text-[#1e2a47] text-[20px] font-medium mb-2">{{ __('auth.register_title') }}</h2>
                <p class="text-slate-500 font-inter text-[14px] leading-relaxed max-w-xl">{{ __('auth.register_subtitle') }}</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-xl border border-slate-200 p-8 shadow-sm">
                <form method="POST" action="{{ route('register', ['locale' => App::getLocale()]) }}" class="space-y-6">
                    @csrf
                    
                    <!-- Step 1: Account Details -->
                    <div x-show="step === 1" x-transition.opacity.duration.300ms class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="font-inter text-[#1e2a47] text-[13px] font-medium block" for="name">{{ __('auth.name_label') }}</label>
                            <input class="w-full h-11 px-4 bg-white border border-slate-200 rounded text-[14px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                id="name" name="name" value="{{ old('name') }}" placeholder="Maître Nom et Prénom" required autofocus autocomplete="name" type="text">
                            @error('name') <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="font-inter text-[#1e2a47] text-[13px] font-medium block" for="email">{{ __('auth.email_pro_label') }}</label>
                            <input class="w-full h-11 px-4 bg-white border border-slate-200 rounded text-[14px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                id="email" name="email" value="{{ old('email') }}" placeholder="contact@cabinet.ma" required autocomplete="username" type="email">
                            @error('email') <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="font-inter text-[#1e2a47] text-[13px] font-medium block" for="password">{{ __('auth.password_label') }}</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-3' : 'left-3' }} flex items-center text-slate-400 pointer-events-none">
                                    <span class="material-symbols-outlined text-[18px]">lock</span>
                                </div>
                                <input class="w-full h-11 {{ app()->getLocale() == 'ar' ? 'pr-10 pl-4' : 'pl-10 pr-4' }} bg-white border border-slate-200 rounded text-[14px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                    id="password" name="password" placeholder="••••••••" required autocomplete="new-password" type="password">
                            </div>
                                @error('password') <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="font-inter text-[#1e2a47] text-[13px] font-medium block" for="password_confirmation">{{ __('auth.password_confirm_label') }}</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-3' : 'left-3' }} flex items-center text-slate-400 pointer-events-none">
                                    <span class="material-symbols-outlined text-[18px]">lock</span>
                                </div>
                                <input class="w-full h-11 {{ app()->getLocale() == 'ar' ? 'pr-10 pl-4' : 'pl-10 pr-4' }} bg-white border border-slate-200 rounded text-[14px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                    id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" type="password">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Firm Information -->
                    <div x-show="step === 2" x-transition.opacity.duration.300ms class="grid grid-cols-1 md:grid-cols-2 gap-6" x-cloak>
                        <div class="space-y-2 md:col-span-2">
                            <label class="font-inter text-[#1e2a47] text-[13px] font-medium block" for="firm_name">{{ __('auth.firm_name_label') }}</label>
                            <input class="w-full h-11 px-4 bg-white border border-slate-200 rounded text-[14px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                id="firm_name" name="firm_name" value="{{ old('firm_name') }}" placeholder="{{ __('auth.firm_name_placeholder') }}" type="text">
                        </div>

                        <div class="space-y-2">
                            <label class="font-inter text-[#1e2a47] text-[13px] font-medium block" for="city">{{ __('auth.city_label') }}</label>
                            <input class="w-full h-11 px-4 bg-white border border-slate-200 rounded text-[14px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                id="city" name="city" value="{{ old('city') }}" placeholder="{{ __('auth.city_placeholder') }}" type="text">
                        </div>

                        <div class="space-y-2">
                            <label class="font-inter text-[#1e2a47] text-[13px] font-medium block" for="phone">{{ __('auth.phone_pro_label') }}</label>
                            <input class="w-full h-11 px-4 bg-white border border-slate-200 rounded text-[14px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                id="phone" name="phone" value="{{ old('phone') }}" placeholder="{{ __('auth.phone_pro_placeholder') }}" type="tel">
                        </div>
                    </div>

                    <!-- Step 3: Bar Verification -->
                    <div x-show="step === 3" x-transition.opacity.duration.300ms class="space-y-6" x-cloak>
                        <div class="space-y-2">
                            <label class="font-inter text-[#1e2a47] text-[13px] font-medium block" for="bar_number">{{ __('auth.id_label') }}</label>
                            <input class="w-full h-11 px-4 bg-white border border-slate-200 rounded text-[14px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                id="bar_number" name="bar_number" value="{{ old('bar_number') }}" placeholder="{{ __('auth.id_placeholder') }}" type="text">
                            <p class="text-[11px] text-slate-500 italic mt-2">{{ __('auth.bar_verification_notice') }}</p>
                        </div>
                    </div>

                    <!-- Footer / Navigation -->
                    <div class="pt-6 mt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-6">
                        <div class="flex gap-4">
                            <button x-show="step > 1" @click="step--" type="button" class="px-4 h-11 border border-slate-200 text-slate-600 font-inter text-[13px] font-medium rounded hover:bg-slate-50 transition-colors flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] ltr:rotate-180">arrow_forward</span>
                                {{ __('auth.previous_button') }}
                            </button>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                            <p class="text-[11px] text-slate-500 max-w-xs leading-relaxed" x-show="step === 3">
                                {{ __('auth.terms_text') }}
                            </p>
                            <button x-show="step < 3" @click="step++" type="button" class="w-full sm:w-auto px-6 h-11 bg-[#031635] text-white font-inter text-[13px] font-medium rounded shadow-sm hover:bg-[#0a2756] transition-colors flex items-center justify-center gap-2">
                                {{ __('auth.continue_button') }}
                                <span class="material-symbols-outlined text-[18px] rtl:rotate-180">arrow_forward</span>
                            </button>
                            <button x-show="step === 3" type="submit" class="w-full sm:w-auto px-6 h-11 bg-emerald-600 text-white font-inter text-[13px] font-medium rounded shadow-sm hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2 animate-in fade-in zoom-in duration-300">
                                {{ __('auth.complete_registration') }}
                                <span class="material-symbols-outlined text-[18px]">done_all</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Badges Below Form -->
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="flex items-center gap-3 bg-[#F1F5F9] px-4 py-3 rounded-lg">
                    <span class="material-symbols-outlined text-emerald-600 text-lg" style="font-variation-settings: 'FILL' 1;">security</span>
                    <span class="font-inter text-[11px] font-medium text-slate-600">{{ __('auth.encryption_aes') }}</span>
                </div>
                <div class="flex items-center gap-3 bg-[#F1F5F9] px-4 py-3 rounded-lg">
                    <span class="material-symbols-outlined text-emerald-600 text-lg" style="font-variation-settings: 'FILL' 1;">cloud_done</span>
                    <span class="font-inter text-[11px] font-medium text-slate-600">{{ __('auth.realtime_backup') }}</span>
                </div>
                <div class="flex items-center gap-3 bg-[#F1F5F9] px-4 py-3 rounded-lg">
                    <span class="material-symbols-outlined text-emerald-600 text-lg" style="font-variation-settings: 'FILL' 1;">gavel</span>
                    <span class="font-inter text-[11px] font-medium text-slate-600">{{ __('auth.barreau_compliant') }}</span>
                </div>
            </div>

            <!-- Bottom Image Banner -->
            <div class="mt-10 relative w-full h-[180px] rounded-xl overflow-hidden shadow-sm">
                <img alt="Prestige Legal Office" class="w-full h-full object-cover grayscale-[0.2]" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDpt23jZ2IxAhntgHvXCGmS4iLe3oKEC_F1ty8wIUfGWWIK8wBu6LgFsw5GeFvWvoGmDbFMD_eUWJP03LSYZelzC3ssgZA-GqMGH7Shv4QM-N-5IylIj1">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent flex items-end p-6">
                    <p class="text-white font-inter text-[15px] italic">"La technologie au service de l'excellence juridique."</p>
                </div>
            </div>
            
            <div class="mt-6 text-center">
                <p class="font-inter text-[13px] text-slate-500">
                    {{ __('auth.already_have_account') }} 
                    <a href="{{ route('login', ['locale' => App::getLocale()]) }}" class="font-medium text-[#031635] hover:underline ms-1">{{ __('auth.login_button') }}</a>
                </p>
            </div>
            
        </div>
    </main>
</div>
@endsection
