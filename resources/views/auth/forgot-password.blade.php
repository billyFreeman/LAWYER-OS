@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center p-6 bg-background">
    <!-- Top Branding Anchor -->
    <header class="mb-12 text-center">
        <h1 class="font-h1 text-primary tracking-tight text-4xl">LexMorocco</h1>
        <p class="font-body-sm text-on-surface-variant mt-2 uppercase tracking-widest">Secure Legal Case Management</p>
    </header>

    <main class="w-full max-w-[440px]">
        <div class="bg-white border border-border-subtle p-8 rounded-2xl shadow-sm">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-surface-container flex items-center justify-center rounded-full">
                    <span class="material-symbols-outlined text-primary text-4xl">lock_reset</span>
                </div>
            </div>

            <div class="text-center mb-8">
                <h2 class="font-h2 text-primary text-2xl mb-2">Récupérer le mot de passe</h2>
                <p class="font-body-sm text-on-surface-variant">
                    Entrez votre adresse email professionnelle. Nous vous enverrons un lien d'authentification sécurisé pour réinitialiser vos identifiants.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-6 p-4 bg-status-open/10 border border-status-open/20 rounded-xl flex items-start gap-3">
                    <span class="material-symbols-outlined text-status-open text-xl">verified_user</span>
                    <p class="text-sm text-status-open font-medium">
                        {{ session('status') }}
                    </p>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email', ['locale' => App::getLocale()]) }}" class="space-y-6">
                @csrf
                
                <div class="flex flex-col gap-2">
                    <label class="font-label-caps text-on-surface-variant" for="email">ADRESSE EMAIL PROFESSIONNELLE</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-xl">mail</span>
                        <input class="w-full pl-10 pr-4 py-3 bg-white border @error('email') border-red-500 @else border-border-subtle @enderror rounded-lg focus:ring-1 focus:ring-primary focus:border-primary transition-all font-body-sm text-on-surface" 
                            id="email" name="email" value="{{ old('email') }}" placeholder="maitre.alami@lexmorocco.ma" required autofocus type="email">
                    </div>
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button class="w-full bg-status-open hover:bg-emerald-800 text-white font-semibold py-4 rounded-xl transition-all flex items-center justify-center gap-2 shadow-md active:scale-[0.98]" type="submit">
                    <span class="material-symbols-outlined text-xl">send</span>
                    Envoyer le lien de récupération
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-border-subtle flex justify-center">
                <a class="flex items-center gap-2 text-primary font-body-sm font-semibold hover:underline" href="{{ route('login', ['locale' => App::getLocale()]) }}">
                    <span class="material-symbols-outlined text-lg">arrow_back</span>
                    Retour à la connexion
                </a>
            </div>
        </div>
    </main>

    <!-- Visual Anchor Background Decoration -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none opacity-[0.03]">
        <div class="absolute top-0 right-0 w-1/3 h-1/2">
            <img class="w-full h-full object-cover grayscale" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB47qZAxE3qZXG2B-HsbbaOovWI0daqqfWe4ZEuzzFAPwPQVCyAvBjW_Z2yDrZCeh7O-fKzCvHJksxSXbGzK6pPdj6ihKc7Nbo31Y55ErxykWsRzX4kVg0zEAcCPsQ3ZrhxHDthMgHW-cBar7INkuuRP5ThlMDpC4y-4uqeeY2f33lDIOlgldfE9gA7B6B0v266pzLsfPLy0x4w-Ltc7g-zoBS-KdRUlThQnPya7HBdUOzCb9l7AzQBJwyIUlrIDYc0b_WWggjswWA">
        </div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/2 scale-x-[-1]">
            <img class="w-full h-full object-cover grayscale" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfetTTZMyev3QdOLD7CQoQrv4jKnpEYCt0glMaulDoe8COGc62bthJVf5JW9Rq9GX3Fh2DQHDWylJ93Df4ewxlwcsuDGF4j3EPWqqUXevugYGBmiitrQJg-WfkdhY8U-KyyZlATzOUAoxj9jClpChjHe8hAPCmisTecMMEo0WPaL7hfpE2--YHc_Cq2xcVCWzIFouAYwBcnN9oqW4VAMaOwfHI_1I9pfE3r4_y7XSAirht81ie8dMIe5zsOhPFAEmlyghtByWVvPk">
        </div>
    </div>

    <!-- Security Footer -->
    <footer class="mt-12 flex flex-col items-center gap-4">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2 text-outline opacity-60">
                <span class="material-symbols-outlined text-lg">shield</span>
                <span class="font-label-caps text-[10px]">SSL SECURED</span>
            </div>
            <div class="flex items-center gap-2 text-outline opacity-60">
                <span class="material-symbols-outlined text-lg">gavel</span>
                <span class="font-label-caps text-[10px]">GDPR COMPLIANT</span>
            </div>
        </div>
        <p class="font-label-caps text-[10px] text-outline opacity-40">© 2024 LexMorocco Legal Systems. All Rights Reserved.</p>
    </footer>
</div>
@endsection
