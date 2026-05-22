@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center p-6 bg-background relative overflow-hidden">
    <!-- Dot Pattern Background -->
    <div class="absolute inset-0 -z-10 opacity-[0.05]" style="background-image: radial-gradient(circle at 2px 2px, #031635 1px, transparent 0); background-size: 40px 40px;"></div>

    <div class="w-full max-w-[440px] flex flex-col items-center">
        <div class="mb-10 text-center">
            <div class="flex items-center justify-center gap-2 mb-6">
                <div class="w-12 h-12 bg-primary flex items-center justify-center rounded-lg shadow-md">
                    <span class="material-symbols-outlined text-white text-2xl">gavel</span>
                </div>
                <span class="font-h1 text-2xl text-primary tracking-tighter">LexMorocco</span>
            </div>
            <h1 class="font-h1 text-primary text-3xl mb-2">Réinitialiser votre accès</h1>
            <p class="font-body-sm text-on-surface-variant max-w-[320px] mx-auto">
                Veuillez saisir votre nouveau mot de passe pour sécuriser votre compte professionnel.
            </p>
        </div>

        <div class="w-full bg-white border border-border-subtle rounded-2xl p-8 shadow-sm">
            <form method="POST" action="{{ route('password.update', ['locale' => App::getLocale()]) }}" class="space-y-6">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email (Read-only as per typical secure flow) -->
                <div class="space-y-2">
                    <label class="font-label-caps text-on-surface-variant uppercase" for="email">Email</label>
                    <input class="w-full px-4 py-3 bg-slate-50 border border-border-subtle rounded-lg font-body-sm text-on-surface-variant cursor-not-allowed" 
                        id="email" name="email" value="{{ old('email', $request->email) }}" required readonly type="email">
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <label class="font-label-caps text-on-surface-variant uppercase" for="password">Nouveau mot de passe</label>
                    <div class="relative">
                        <input class="w-full px-4 py-3 bg-white border @error('password') border-red-500 @else border-border-subtle @enderror rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all font-body-sm text-on-surface" 
                            id="password" name="password" placeholder="••••••••••••" required autocomplete="new-password" type="password">
                        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors" type="button">
                            <span class="material-symbols-outlined text-xl">visibility</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <!-- Strength Indicator -->
                    <div class="pt-2 space-y-3">
                        <div class="flex gap-1 h-1">
                            <div class="flex-1 bg-status-open rounded-full"></div>
                            <div class="flex-1 bg-status-open rounded-full"></div>
                            <div class="flex-1 bg-status-open rounded-full"></div>
                            <div class="flex-1 bg-surface-container-high rounded-full"></div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-body-sm text-[12px] text-status-open font-semibold">Mot de passe fort</span>
                        </div>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="space-y-2">
                    <label class="font-label-caps text-on-surface-variant uppercase" for="password_confirmation">Confirmer le mot de passe</label>
                    <div class="relative">
                        <input class="w-full px-4 py-3 bg-white border border-border-subtle rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all font-body-sm text-on-surface" 
                            id="password_confirmation" name="password_confirmation" placeholder="••••••••••••" required autocomplete="new-password" type="password">
                    </div>
                </div>

                <!-- Security Checklist -->
                <div class="bg-surface-muted rounded-lg p-4 border border-border-subtle">
                    <h4 class="font-label-caps text-[10px] text-primary mb-3">EXIGENCES DE SÉCURITÉ :</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 font-body-sm text-[13px] text-status-open">
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            Au moins 12 caractères
                        </li>
                        <li class="flex items-center gap-2 font-body-sm text-[13px] text-status-open">
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            Une lettre majuscule et une minuscule
                        </li>
                        <li class="flex items-center gap-2 font-body-sm text-[13px] text-on-surface-variant opacity-60">
                            <span class="material-symbols-outlined text-sm">circle</span>
                            Au moins un chiffre ou caractère spécial
                        </li>
                    </ul>
                </div>

                <button class="w-full py-4 bg-primary text-white font-h2 text-sm uppercase tracking-widest rounded-xl hover:bg-primary-container active:scale-[0.98] transition-all flex items-center justify-center gap-2 shadow-md" type="submit">
                    Mettre à jour le mot de passe
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </button>
            </form>
        </div>

        <div class="mt-8 flex items-center justify-between w-full px-2">
            <a class="flex items-center gap-1 font-body-sm text-on-surface-variant hover:text-primary transition-colors" href="{{ route('login', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Retour à la connexion
            </a>
            <div class="flex gap-4">
                <a class="font-label-caps text-[11px] text-on-surface-variant hover:underline" href="#">Support</a>
                <a class="font-label-caps text-[11px] text-on-surface-variant hover:underline" href="#">Confidentialité</a>
            </div>
        </div>

        <!-- Decorative Thumbnails -->
        <div class="mt-12 grid grid-cols-2 gap-4 w-full">
            <div class="relative h-32 rounded-xl overflow-hidden border border-border-subtle group cursor-pointer shadow-sm">
                <img alt="Legal Library" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCsi4RUmLvm06MnHKKW_H5TZ4-Ug3HWUiVE8qnBvVvOKa4L9oOEBa2zPGZcZq7HIYe6wQMxxJ9Q1F9K4fxldKCRKdkTtDv7KDeLE6oJGz1JuOsa_9QKI_Xg0upq2CQUpxKgeFHD1Xs8xLAp0X_q0cF18Mw3rnAuZvkyC71NwuexDYlLEksoQKyqOVWGKDLThSqykf2mGeeJuiRXT7QZI6Wc6azdE9ZwksQzO7EaV8hQMST5hK98cEPjafEvkI9h951iWXGZZylhs68">
                <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex items-end p-3">
                    <span class="text-white font-label-caps text-[9px]">RESOURCES JURIDIQUES</span>
                </div>
            </div>
            <div class="relative h-32 rounded-xl overflow-hidden border border-border-subtle group cursor-pointer shadow-sm">
                <img alt="Secure handshake" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCtruDD0r6ubrfSAYWnVms5mGzJeh9YSk5eCPL7agBktOIENyAHXQDepfMMTnUM-I100 12717  100 12717    0     0  31182      0 --:--:-- --:--:-- --:--:-- 31322">
                <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex items-end p-3">
                    <span class="text-white font-label-caps text-[9px]">SÉCURITÉ GARANTIE</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
