@extends('layouts.guest')

@section('content')
<style>
    /* Custom styles to guarantee the selection behavior works perfectly */
    .role-option input:checked + .role-card {
        background-color: #059669 !important; /* emerald-600 */
        border-color: #059669 !important;
        color: white !important;
        box-shadow: 0 10px 15px -3px rgba(6, 78, 59, 0.2);
    }
    .role-option input:checked + .role-card .role-icon {
        color: white !important;
        transform: scale(1.1);
    }
    .role-option input:checked + .role-card .role-label {
        color: white !important;
    }
    .role-option input:checked + .role-card .role-check {
        display: block !important;
    }
</style>

<main class="flex min-h-screen bg-white">
    <section class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-20">
        <div class="w-full max-w-[420px] space-y-12">
            <div>
                <h2 class="font-manrope text-[#031635] text-[32px] font-bold mb-3">{{ __('auth.login_title') }}</h2>
                <p class="text-slate-500 font-inter text-[15px] leading-relaxed">{{ __('auth.login_subtitle') }}</p>
            </div>

            @if (session('status'))
                <div class="p-4 rounded-lg bg-emerald-50 text-emerald-800 text-sm font-medium border border-emerald-100">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login', ['locale' => App::getLocale()]) }}" class="space-y-8">
                @csrf
                
                <!-- 🔘 Role Selector -->
                <div class="space-y-4">
                    <label class="font-inter text-[#031635] text-[11px] font-bold tracking-wider uppercase block">{{ __('auth.role_selection_label') }}</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @php
                            $roles = [
                                ['id' => 'super_admin', 'icon' => 'verified_user', 'label' => __('auth.roles.super_admin')],
                                ['id' => 'admin', 'icon' => 'business', 'label' => __('auth.roles.admin')],
                                ['id' => 'lawyer', 'icon' => 'gavel', 'label' => __('auth.roles.lawyer')],
                                ['id' => 'client', 'icon' => 'person', 'label' => __('auth.roles.client')],
                            ];
                        @endphp
                        @foreach($roles as $role)
                        <div class="role-option relative">
                            <input type="radio" name="role" value="{{ $role['id'] }}" id="role_{{ $role['id'] }}" class="absolute opacity-0 w-full h-full cursor-pointer z-20" {{ old('role', 'admin') == $role['id'] ? 'checked' : '' }} required>
                            <div class="role-card relative flex flex-col items-center justify-center p-3 rounded-xl border border-slate-200 transition-all duration-300 bg-white z-10 pointer-events-none">
                                
                                <!-- Large Icon -->
                                <span class="role-icon material-symbols-outlined text-[20px] mb-1 text-slate-400 transition-all duration-300">{{ $role['icon'] }}</span>
                                
                                <!-- Label with Checkmark on Left -->
                                <div class="flex items-center justify-center gap-1 w-full px-1">
                                    <!-- Mark shown ONLY when parent input is checked -->
                                    <span class="role-check material-symbols-outlined text-[12px] font-bold hidden text-white animate-in slide-in-from-left-1 duration-200">done_all</span>
                                    <span class="role-label text-[9px] font-bold uppercase tracking-tight text-center text-slate-500 transition-all duration-300">{{ $role['label'] }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @error('role')
                        <p class="text-xs text-red-600 mt-1 font-inter">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-6">
                    <div class="space-y-2.5">
                        <label class="font-inter text-[#031635] text-[11px] font-bold tracking-wider uppercase block" for="email">{{ __('auth.email_label') }}</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} flex items-center text-slate-400 group-focus-within:text-[#031635] transition-colors">
                                <span class="material-symbols-outlined text-[20px]">person</span>
                            </div>
                            <input class="w-full h-[54px] {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg focus:ring-2 focus:ring-[#031635]/5 focus:border-[#031635] focus:bg-white outline-none transition-all font-inter text-[15px] text-slate-700 placeholder:text-slate-400" 
                                id="email" name="email" value="{{ old('email') }}" placeholder="nom@avocat.ma" required autofocus autocomplete="username" type="email">
                        </div>
                        @error('email')
                            <p class="text-xs text-red-600 mt-1 font-inter">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2.5">
                        <div class="flex justify-between items-center">
                            <label class="font-inter text-[#031635] text-[11px] font-bold tracking-wider uppercase" for="password">{{ __('auth.password_label') }}</label>
                            <a class="text-[11px] font-bold text-[#031635] hover:underline" href="{{ route('password.request', ['locale' => App::getLocale()]) }}">
                                {{ __('auth.forgot_password') }}
                            </a>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} flex items-center text-slate-400 group-focus-within:text-[#031635] transition-colors">
                                <span class="material-symbols-outlined text-[20px]">lock</span>
                            </div>
                            <input class="w-full h-[54px] {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg focus:ring-2 focus:ring-[#031635]/5 focus:border-[#031635] focus:bg-white outline-none transition-all font-inter text-[15px] text-slate-700 placeholder:text-slate-400" 
                                id="password" name="password" placeholder="••••••••" required autocomplete="current-password" type="password">
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600 mt-1 font-inter">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <input class="w-4.5 h-4.5 text-[#065F46] border-slate-300 rounded focus:ring-offset-0 focus:ring-[#065F46]" id="remember_me" name="remember" type="checkbox">
                    <label class="text-[14px] text-slate-500 font-inter" for="remember_me">{{ __('auth.remember_me') }}</label>
                </div>

                <button class="w-full h-[60px] bg-[#064E3B] text-white font-inter text-[13px] font-bold tracking-[0.2em] rounded-lg shadow-lg shadow-emerald-900/10 hover:bg-[#043b2d] active:scale-[0.98] transition-all flex items-center justify-center uppercase" type="submit">
                    {{ __('auth.login_button') }}
                </button>
            </form>

            <div class="relative flex items-center justify-center py-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-[#F1F5F9]"></div>
                </div>
                <div class="relative px-6 bg-white">
                    <span class="text-[10px] font-bold text-slate-400 tracking-[0.15em] uppercase">{{ __('auth.social_divider') }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <button type="button" class="flex items-center justify-center gap-3 h-[56px] border border-[#E2E8F0] rounded-lg hover:bg-[#F8FAFC] transition-colors group">
                    <img alt="Google" class="w-5 h-5 grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 transition-all" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDNjcm2CbhlP0qHEXKnhxHXJozMuQyQMlsu443Iruo4Bj8D9l6fxhqGM5TN6aFCKRekVfvnkCZqcEo2u3zPCjuxgkBglHQzY8p8bXzs_0daztDjclquGG9HCZwgh1kV-nuX5I1eUMrfjwYyB8iGk8t8MaSL7CofBlbBaph95KYhH5q0Wb89AjgNs10pNwk9QWLazgWn6EaRF7JvGg6PdEHx8xKD7pXuamZRVCr_jC7KClfcAfm8bsFVr-MwjA2iToceaZ2BsRWK3CY">
                    <span class="text-[14px] font-bold text-slate-700">Google Workspace</span>
                </button>
                <button type="button" class="flex items-center justify-center gap-3 h-[56px] border border-[#E2E8F0] rounded-lg hover:bg-[#F8FAFC] transition-colors group">
                    <img alt="LinkedIn" class="w-5 h-5 grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 transition-all" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhbjbiW4FUC9j59RfiDl6uL7HzvEcg7JiSa2iGvZmFIKPGMgOVDnpNuKH9ZVzmQGF-rNlqqN388VP_lE5PK2DZoG4oM22HHtXtBgX_Hrtltyt8cVkmZFrME2Ru3oaUb6_A9dpJSDVAoESG0Pl_eu9g7_g6IzByTfzDXuHeuZ2tk24x9cCGDIuxgcZe7aWjy32ENy-tZN1QgMGRXUpg-sdxjqrcDEdgmj5ss-agjO-SvIDYzPNRZma0JWmdhIdPjn4BalzZrqcohaY">
                    <span class="text-[14px] font-bold text-slate-700">LinkedIn Pro</span>
                </button>
            </div>

            <div class="pt-12 flex flex-col items-center gap-8 text-center">
                <div class="flex items-center gap-2.5 px-5 py-2 bg-slate-50 rounded-full border border-slate-100">
                    <span class="material-symbols-outlined text-[15px] text-slate-400" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                    <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">{{ __('auth.security_pill') }}</span>
                </div>
                
                <p class="text-[12px] text-slate-400 leading-relaxed max-w-[340px]">{{ __('auth.disclaimer') }}</p>

                <div class="pt-2 border-t border-[#F1F5F9] w-full">
                    <p class="text-[14px] text-slate-500 mt-6">
                        {{ __('auth.no_account') }}
                        <a href="{{ route('register', ['locale' => App::getLocale()]) }}" class="font-bold text-[#031635] hover:underline">{{ __('auth.create_account') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visual Anchor (Moved to Right Side) -->
    <section class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-[#031635] flex-col justify-between p-20">
        <div class="absolute inset-0 z-0">
            <img alt="Prestige Law Office" class="w-full h-full object-cover opacity-40 grayscale mix-blend-luminosity" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFqWAUkQBW81Tvvh4ZZ2gdcvvURko2WhMEBWYQivmWiz7rytCdBWCc0HtsXYuQTZNgng_-lVHGq-ouyBPBN0q2oE6JjH1UsINB69ZMqglgIBvIla1b-eKZW4eeqIcYrTdeq6AogZhUf9BumrqWHsAZWAnP8QMcLyyjzTZxYmAjDygudVFw2-lAYJ9i7fIgldVjc1fWoQgVsOrigjf9uAsvHa5U_mo0wPScswOlvjhbfu06w7n766qz-EAu3foNpvTXkV0tX-AKl5k">
        </div>
        
        <div class="relative z-10 w-full h-full flex flex-col justify-between">
            <div>
                <h1 class="text-white text-[28px] font-manrope font-bold tracking-tighter">LexMorocco</h1>
            </div>

            <div class="max-w-xl">
                <h2 class="font-manrope text-white text-[52px] font-bold leading-[1.1] mb-8">
                    {{ __('auth.marketing_title') }}
                </h2>
                <p class="text-white/70 font-inter text-[17px] leading-relaxed max-w-md">
                    {{ __('auth.marketing_desc') }}
                </p>
            </div>

            <div class="flex items-center gap-4">
                <div class="h-[1px] w-12 bg-white/20"></div>
                <span class="text-white/40 font-inter text-[11px] font-semibold tracking-widest uppercase">
                    {{ __('auth.secure_access') }}
                </span>
            </div>
        </div>
    </section>
</main>

<footer class="fixed bottom-10 right-12 hidden lg:block">
    <div class="flex items-center gap-10 text-slate-300 font-inter text-[10px] font-bold uppercase tracking-[0.2em]">
        <span>LexMorocco © 2024</span>
        <a href="#" class="hover:text-primary transition-colors">{{ __('auth.privacy') }}</a>
        <a href="#" class="hover:text-primary transition-colors">{{ __('auth.terms') }}</a>
    </div>
</footer>
@endsection
