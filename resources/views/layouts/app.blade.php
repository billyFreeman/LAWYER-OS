<!DOCTYPE html>
<html dir="{{ App::getLocale() == 'ar' ? 'rtl' : 'ltr' }}" lang="{{ App::getLocale() }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('dashboard.app_name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-body-md text-on-surface bg-surface-muted">

<!-- Global Notifications -->
@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="fixed top-4 right-4 z-[100] bg-emerald-600 text-white px-6 py-3 rounded-lg shadow-2xl flex items-center gap-3 animate-bounce-in">
        <span class="material-symbols-outlined">check_circle</span>
        <span class="font-bold text-sm">{{ session('success') }}</span>
        <button @click="show = false" class="ms-4 text-white/60 hover:text-white">
            <span class="material-symbols-outlined text-sm">close</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div x-data="{ show: true }" x-show="show" class="fixed top-4 right-4 z-[100] bg-red-600 text-white px-6 py-3 rounded-lg shadow-2xl flex items-center gap-3 animate-shake">
        <span class="material-symbols-outlined">error</span>
        <span class="font-bold text-sm">{{ session('error') }}</span>
        <button @click="show = false" class="ms-4 text-white/60 hover:text-white">
            <span class="material-symbols-outlined text-sm">close</span>
        </button>
    </div>
@endif

@if ($errors->any())
    <div x-data="{ show: true }" x-show="show" class="fixed top-4 right-4 z-[100] bg-orange-600 text-white px-6 py-3 rounded-lg shadow-2xl flex flex-col gap-1 min-w-[300px]">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined">warning</span>
            <span class="font-bold text-sm">{{ __('invoices.flash.error_title') ?? 'Validation Error' }}</span>
            <button @click="show = false" class="ms-auto text-white/60 hover:text-white">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
        <ul class="text-[11px] mt-2 opacity-90 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="flex min-h-screen bg-slate-50/50">
    <!-- SideNavBar -->
    <aside class="hidden md:flex flex-col sticky top-0 h-screen py-6 px-4 gap-2 bg-slate-50 border-e border-slate-200 w-64 flex-shrink-0 overflow-y-auto">
        <div class="mb-8 px-4">
            <div class="text-lg font-black text-[#1A2B4B]">{{ __('dashboard.app_name') }}</div>
            <div class="mt-4 flex items-center gap-3">
                <img alt="Firm Logo" class="w-10 h-10 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzjDV5a6Nc8tnHaff2Vk2sveJt_YgzBGEqb9zLzgEYxFHUy7RyfZLBtTXHj_hs8WKX2ApjZe77XisxW5jIX271ThqDCgNcbgzZBItMXAKULQeEfDxQ3Mh1Sv_o2Sn8-gepEB4N1a1EI05D6YJQG5VaER7mujzcgKLZf8FKlILnOCTyUN_nWXtTRlOcivPXKLnsXFmVd3dZddqAVMkjB1aZ_vWMrrurpyb5Yvi7KXd0TtMXUAf0Sajs6gQr1OZR4RiYEImXdQaH1zk"/>
                <div>
                    <div class="font-manrope text-[13px] font-bold text-[#1A2B4B]">{{ Auth::user()->name }}</div>
                    @if(Auth::user()->tenant)
                        <div class="text-[11px] text-slate-500">{{ Auth::user()->tenant->name }} ({{ Auth::user()->tenant->city ?? __('dashboard.casablanca') }})</div>
                    @else
                        <div class="text-[11px] text-emerald-600 font-bold uppercase tracking-wider">{{ __('dashboard.menu.administration') }}</div>
                    @endif
                </div>
            </div>
        </div>
        <nav class="flex-1 space-y-1 overflow-y-auto">
            <a class="flex items-center gap-3 {{ Request::is('*/dashboard') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('dashboard', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/dashboard') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>dashboard</span>
                <span>{{ __('dashboard.menu.dashboard') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/clients*') ? 'bg-white text-[#1A2B4B] shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('clients.index', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/clients*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>groups</span>
                <span>{{ __('dashboard.menu.client_crm') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/cases*') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('cases.index', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/cases*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>folder_special</span>
                <span>{{ __('dashboard.menu.case_tracking') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/hearings*') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('hearings.index', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/hearings*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>gavel</span>
                <span>{{ __('dashboard.menu.hearings') }}</span>
            </a>
            {{-- ⚖️ Litigation Command Center Calendar --}}
            @if(Auth::user()->hasRole(['admin', 'lawyer', 'paralegal']))
            <a class="flex items-center gap-3 {{ Request::is('*/calendar*') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('calendar.index', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/calendar*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>calendar_month</span>
                <span>{{ __('calendar.nav.label') }}</span>
            </a>
            @endif
            <a class="flex items-center gap-3 {{ Request::is('*/tasks*') ? 'bg-white text-[#1A2B4B] shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('tasks.index', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/tasks*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>assignment</span>
                <span>{{ __('dashboard.menu.tasks') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/documents*') && !Request::is('*/digital-vault*') && !Request::is('*/documents/create*') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('documents.workspace', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/documents*') && !Request::is('*/digital-vault*') && !Request::is('*/documents/create*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>folder_open</span>
                <span>{{ __('dashboard.menu.documents') }}</span>
            </a>
            {{-- ✍️ إنشاء الوثائق --}}
            <a class="flex items-center gap-3 {{ Request::is('*/documents/create*') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('documents.create', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/documents/create*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>post_add</span>
                <span>إنشاء وثيقة</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/digital-vault*') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('documents.vault', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/digital-vault*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>enhanced_encryption</span>
                <span>{{ __('dashboard.menu.digital_vault') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/sign*') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="#">
                <span class="material-symbols-outlined" {{ Request::is('*/sign*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>edit_document</span>
                <span>{{ __('dashboard.menu.e_signature') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/audit*') ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('audit.index', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/audit*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>history_edu</span>
                <span>{{ __('dashboard.menu.audit_log') }}</span>
            </a>
            
            {{-- 🤖 AI Command Center --}}
            <a class="flex items-center gap-3 {{ Request::is('*/documents/ai/activity*') || Request::is('*/ai-center*') ? 'bg-[#00695C] text-white rounded-md shadow-sm ring-1 ring-[#004D40]' : 'text-[#00695C] hover:text-[#004D40] hover:bg-[#E0F2F1]' }} px-4 py-2.5 font-manrope text-[13px] font-bold transition-all duration-200" href="{{ route('documents.ai.activity', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/documents/ai/activity*') || Request::is('*/ai-center*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>smart_toy</span>
                <span>مركز الذكاء الاصطناعي</span>
            </a>
            {{-- Financial Hub (Collapsible Group) --}}
            <div x-data="{ open: {{ Request::is('*/invoices*') || Request::is('*/financial*') ? 'true' : 'false' }} }">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between gap-3
                        {{ Request::is('*/invoices*') || Request::is('*/financial*')
                            ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200'
                            : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }}
                        px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined"
                              {{ Request::is('*/invoices*') || Request::is('*/financial*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>
                            account_balance_wallet
                        </span>
                        <span>{{ __('dashboard.menu.financial') }}</span>
                    </div>
                    <span class="material-symbols-outlined text-[16px] transition-transform duration-200"
                          :style="open ? 'transform: rotate(180deg)' : ''">
                        expand_more
                    </span>
                </button>

                <div x-show="open" x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="mt-1 ms-4 ps-4 border-s-2 border-slate-200 space-y-0.5">

                    {{-- Invoices --}}
                    <a class="flex items-center gap-2.5
                               {{ Request::is('*/invoices*') ? 'text-[#1A2B4B] font-bold bg-slate-100 rounded-md' : 'text-slate-500 hover:text-[#1A2B4B] hover:bg-slate-50 rounded-md' }}
                               px-3 py-2 text-[12px] font-medium transition-all duration-150"
                       href="{{ route('invoices.index', ['locale' => App::getLocale()]) }}">
                        <span class="material-symbols-outlined text-[16px]"
                              {{ Request::is('*/invoices*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>
                            receipt_long
                        </span>
                        <span>{{ __('dashboard.menu.invoices') }}</span>
                    </a>

                    {{-- Outcomes --}}
                    <a class="flex items-center gap-2.5
                               {{ Request::is('*/financial/outcomes*') ? 'text-[#1A2B4B] font-bold bg-slate-100 rounded-md' : 'text-slate-500 hover:text-[#1A2B4B] hover:bg-slate-50 rounded-md' }}
                               px-3 py-2 text-[12px] font-medium transition-all duration-150"
                       href="{{ route('financial.outcomes', ['locale' => App::getLocale()]) }}">
                        <span class="material-symbols-outlined text-[16px]"
                              {{ Request::is('*/financial/outcomes*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>
                            trending_down
                        </span>
                        <span>{{ __('financial.workspace.outcomes_title') }}</span>
                    </a>

                    {{-- Reports --}}
                    <a class="flex items-center gap-2.5
                               {{ Request::is('*/financial/reports*') ? 'text-[#1A2B4B] font-bold bg-slate-100 rounded-md' : 'text-slate-500 hover:text-[#1A2B4B] hover:bg-slate-50 rounded-md' }}
                               px-3 py-2 text-[12px] font-medium transition-all duration-150"
                       href="{{ route('financial.reports', ['locale' => App::getLocale()]) }}">
                        <span class="material-symbols-outlined text-[16px]"
                              {{ Request::is('*/financial/reports*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>
                            bar_chart_4_bars
                        </span>
                        <span>{{ __('financial.workspace.reports_title') }}</span>
                    </a>

                </div>
            </div>
            <a class="flex items-center gap-3
               {{ Request::is('*/billing*')
                   ? 'bg-white text-[#1A2B4B] rounded-md shadow-sm ring-1 ring-slate-200'
                   : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }}
               px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200"
               href="{{ route('billing.dashboard', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined"
                  {{ Request::is('*/billing*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>
                    payments
                </span>
                <span>{{ __('billing.dashboard.title') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/reports*') ? 'bg-white text-[#1A2B4B] shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('reports.index', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/reports*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>monitoring</span>
                <span>التقارير الموحدة</span>
            </a>
            @if(Auth::user()->isSuperAdmin())
            <div class="pt-4 pb-2 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('dashboard.menu.administration') }}</div>
            <a class="flex items-center gap-3 {{ Request::is('*/tenants*') ? 'bg-white text-emerald-600 rounded-md shadow-sm ring-1 ring-emerald-100' : 'text-slate-600 hover:text-emerald-600 hover:bg-emerald-50' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('tenants.index', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/tenants*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>verified_user</span>
                <span>{{ __('dashboard.menu.tenant_verification') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/ai-analytics*') ? 'bg-white text-emerald-600 rounded-md shadow-sm ring-1 ring-emerald-100' : 'text-slate-600 hover:text-emerald-600 hover:bg-emerald-50' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('ai.analytics', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/ai-analytics*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>analytics</span>
                <span>{{ __('dashboard.menu.ai_analytics') }}</span>
            </a>
            @endif
        </nav>
        <div class="mt-auto space-y-1 pt-4 border-t border-slate-200">
            <button class="w-full mb-4 bg-primary text-white py-2 rounded-lg font-manrope text-[13px] font-bold shadow-sm active:scale-95 transition-transform" onclick="window.location='{{ route('cases.create', ['locale' => App::getLocale()]) }}'">
                {{ __('dashboard.new_case') }}
            </button>
            <a class="flex items-center gap-3 text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100 px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="#">
                <span class="material-symbols-outlined">gate</span>
                <span>{{ __('dashboard.menu.client_portal') }}</span>
            </a>
            <a class="flex items-center gap-3 {{ Request::is('*/settings*') ? 'bg-white text-[#1A2B4B] shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-[#1A2B4B] hover:bg-slate-100' }} px-4 py-2.5 font-manrope text-[13px] font-medium transition-all duration-200" href="{{ route('settings', ['locale' => App::getLocale()]) }}">
                <span class="material-symbols-outlined" {{ Request::is('*/settings*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>settings</span>
                <span>{{ __('dashboard.menu.settings') }}</span>
            </a>

            <!-- Language Switcher -->
            @php
                $currentPath = request()->path();
                $currentLocale = App::getLocale();
                $pathWithoutLocale = preg_replace('#^(en|fr|ar)/#', '', $currentPath);
            @endphp
            <div class="pt-3 flex justify-center gap-5 border-t border-slate-200 mt-3">
                <a href="{{ url('en/' . $pathWithoutLocale) }}" class="text-xs font-bold {{ $currentLocale == 'en' ? 'text-primary' : 'text-slate-400 hover:text-slate-600' }}">EN</a>
                <a href="{{ url('fr/' . $pathWithoutLocale) }}" class="text-xs font-bold {{ $currentLocale == 'fr' ? 'text-primary' : 'text-slate-400 hover:text-slate-600' }}">FR</a>
                <a href="{{ url('ar/' . $pathWithoutLocale) }}" class="text-xs font-bold {{ $currentLocale == 'ar' ? 'text-primary' : 'text-slate-400 hover:text-slate-600' }}">عربي</a>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- TopAppBar -->
        <header class="flex justify-between items-center w-full px-6 h-16 sticky top-0 z-50 bg-white border-b border-slate-200">
            <div class="flex items-center gap-4">
                {{-- 🔍 Global AI Search Bar --}}
                <div class="relative"
                     x-data="{
                        query: '',
                        results: [],
                        open: false,
                        loading: false,
                        selected: -1,
                        debounceTimer: null,
                        groupLabels: { clients: 'الموكلون', cases: 'القضايا', documents: 'الوثائق', hearings: 'الجلسات', tasks: 'المهام' },
                        groupIcons:  { clients: 'person', cases: 'folder_special', documents: 'description', hearings: 'gavel', tasks: 'assignment' },
                        colorMap:    { clients: 'text-emerald-600 bg-emerald-50', cases: 'text-blue-600 bg-blue-50', documents: 'text-indigo-600 bg-indigo-50', hearings: 'text-amber-600 bg-amber-50', tasks: 'text-rose-600 bg-rose-50' },
                        groupedResults() {
                            const groups = {};
                            this.results.forEach(r => {
                                if (!groups[r.group]) groups[r.group] = [];
                                groups[r.group].push(r);
                            });
                            return groups;
                        },
                        async search() {
                            if (this.query.length < 2) { this.results = []; this.open = false; return; }
                            this.loading = true;
                            clearTimeout(this.debounceTimer);
                            this.debounceTimer = setTimeout(async () => {
                                try {
                                    const res = await fetch(`{{ route('search.global', ['locale' => App::getLocale()]) }}?q=${encodeURIComponent(this.query)}`, {
                                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
                                    });
                                    const data = await res.json();
                                    this.results = data.results || [];
                                    this.open = this.results.length > 0;
                                } catch(e) { this.results = []; }
                                this.loading = false;
                            }, 280);
                        },
                        navigate(dir) {
                            const max = this.results.length - 1;
                            this.selected = Math.max(-1, Math.min(max, this.selected + dir));
                        },
                        goSelected() {
                            if (this.selected >= 0 && this.results[this.selected]) {
                                window.location = this.results[this.selected].url;
                            }
                        },
                        clear() { this.query = ''; this.results = []; this.open = false; this.selected = -1; }
                     }"
                     @keydown.escape.window="clear()"
                     @click.outside="open = false">

                    {{-- Input --}}
                    <div class="relative">
                        <span class="absolute inset-y-0 start-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-[18px]"
                                  :class="loading ? 'text-[#00695C] animate-spin' : (query ? 'text-[#00695C]' : 'text-slate-400')"
                                  style="font-variation-settings:'FILL' 1;">
                                {{ 'auto_awesome' }}
                            </span>
                        </span>
                        <input
                            x-model="query"
                            @input="search()"
                            @keydown.arrow-down.prevent="navigate(1)"
                            @keydown.arrow-up.prevent="navigate(-1)"
                            @keydown.enter.prevent="goSelected()"
                            @focus="if(query.length >= 2) open = true"
                            type="text"
                            placeholder="ابحث: موكل، قضية، وثيقة، جلسة..."
                            class="ps-10 pe-10 py-2 bg-slate-100 border border-transparent rounded-full text-xs w-[280px] md:w-[360px] focus:bg-white focus:border-[#00695C] focus:ring-2 focus:ring-[#00695C]/20 transition-all font-medium placeholder-slate-400 text-slate-800">
                        <div class="absolute inset-y-0 end-3 flex items-center">
                            <button x-show="query" @click="clear()" class="text-slate-400 hover:text-slate-600">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                            <span x-show="!query" class="text-[10px] font-mono font-bold bg-white text-slate-400 px-1.5 py-0.5 rounded shadow-sm border border-slate-200 tracking-widest pointer-events-none">⌘K</span>
                        </div>
                    </div>

                    {{-- Results Dropdown --}}
                    <div x-show="open"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1 scale-98"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         class="absolute top-full start-0 mt-2 w-[400px] bg-white rounded-2xl border border-slate-200 shadow-2xl z-[200] overflow-hidden max-h-[70vh] overflow-y-auto">

                        {{-- Header --}}
                        <div class="px-4 py-2.5 border-b border-slate-100 bg-slate-50/80 flex items-center justify-between">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">نتائج البحث</span>
                            <span class="text-[10px] font-bold text-slate-400" x-text="results.length + ' نتيجة'"></span>
                        </div>

                        {{-- Grouped results --}}
                        <template x-for="[group, items] in Object.entries(groupedResults())" :key="group">
                            <div class="py-1">
                                {{-- Group label --}}
                                <div class="flex items-center gap-2 px-4 py-1.5">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400"
                                          x-text="groupLabels[group] || group"></span>
                                </div>
                                {{-- Items --}}
                                <template x-for="(item, idx) in items" :key="idx">
                                    <a :href="item.url"
                                       class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors group cursor-pointer"
                                       :class="{ 'bg-slate-50' : selected === results.indexOf(item) }">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 text-[15px]"
                                             :class="colorMap[item.group] || 'text-slate-600 bg-slate-100'">
                                            <span class="material-symbols-outlined text-[17px]" style="font-variation-settings:'FILL' 1;"
                                                  x-text="item.icon || 'search'"></span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-bold text-slate-800 truncate group-hover:text-[#1A2B4B]"
                                                 x-text="item.label"></div>
                                            <div class="text-[10px] text-slate-400 font-medium truncate"
                                                 x-text="item.sublabel"></div>
                                        </div>
                                        <span class="material-symbols-outlined text-[14px] text-slate-300 group-hover:text-slate-500 flex-shrink-0">arrow_back_ios</span>
                                    </a>
                                </template>
                            </div>
                        </template>

                        {{-- Empty state --}}
                        <div x-show="results.length === 0 && !loading" class="px-4 py-8 text-center">
                            <span class="material-symbols-outlined text-3xl text-slate-200 block mb-2">search_off</span>
                            <p class="text-xs text-slate-400 font-medium">لا توجد نتائج</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                
                <!-- Notification Dropdown Component -->
                <x-notifications-dropdown />
                
                <button class="p-2 text-slate-500 hover:bg-slate-50 rounded-full transition-colors">
                    <span class="material-symbols-outlined">help_outline</span>
                </button>
                <div class="h-8 w-[1px] bg-slate-200 mx-2"></div>

                <div class="relative" id="profileDropdown">
                    <button type="button" onclick="toggleDropdown()" class="flex items-center gap-2 hover:opacity-80 transition-opacity focus:outline-none">
                        <img alt="Lawyer Profile Avatar" class="w-8 h-8 rounded-full border border-slate-200 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDMw7bN5cWRvYe5u5dTG176hXbX2o78EGU0zOiBR8v-Saw7w8UfbwpZkwVw_Hz7qSPxUSZLXV_FRE1PXc2nrYMrSBDqaVuR-O7awFjQNRGMuN4Y6S0TpD3cgxE29WN03ZFD37RXAVIgvVl4NfI3rsnnPcamvgE_ThgSOIOZaMax6evLxkJeLTeqgczeQL4xBKk2IvgFAi6BX-LmuO84ASjMqjzpHzSb7LsBF1UtotYH7psz61KpfTCmyfxcXkSvHqnJtAlo1pEbh9c"/>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="dropdownMenu" class="hidden absolute {{ App::getLocale() == 'ar' ? 'left-0' : 'right-0' }} mt-2 w-48 bg-white border border-slate-200 rounded-lg shadow-lg z-[60] overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="text-xs font-bold text-[#1A2B4B]">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition-colors">
                            <span class="material-symbols-outlined text-sm">person</span>
                            {{ __('dashboard.profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout', ['locale' => App::getLocale()]) }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-xs text-red-600 hover:bg-red-50 transition-colors border-t border-slate-100">
                                <span class="material-symbols-outlined text-sm">logout</span>
                                {{ __('dashboard.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <script>
            function toggleDropdown() {
                const menu = document.getElementById('dropdownMenu');
                menu.classList.toggle('hidden');
            }

            // Close dropdown when clicking outside
            window.onclick = function(event) {
                if (!event.target.closest('#profileDropdown')) {
                    const menu = document.getElementById('dropdownMenu');
                    if (menu && !menu.classList.contains('hidden')) {
                        menu.classList.add('hidden');
                    }
                }
            }
        </script>

        <!-- Dashboard Content -->
        <div class="flex-1">
            @yield('content')
            {{ $slot ?? '' }}
        </div>

    </main>
</div>

<!-- Mobile BottomNavBar -->
<div class="md:hidden fixed bottom-0 start-0 end-0 bg-white border-t border-slate-200 flex justify-around items-center h-16 px-4 z-50">
    <a class="flex flex-col items-center gap-1 {{ Request::is('*/dashboard') ? 'text-[#1A2B4B]' : 'text-slate-400' }}" href="{{ route('dashboard', ['locale' => App::getLocale()]) }}">
        <span class="material-symbols-outlined text-2xl" {{ Request::is('*/dashboard') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>dashboard</span>
        <span class="text-[10px] font-bold">{{ __('dashboard.menu.dashboard') }}</span>
    </a>
    <a class="flex flex-col items-center gap-1 {{ Request::is('*/clients*') ? 'text-[#1A2B4B]' : 'text-slate-400' }}" href="{{ route('clients.index', ['locale' => App::getLocale()]) }}">
        <span class="material-symbols-outlined text-2xl" {{ Request::is('*/clients*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>groups</span>
        <span class="text-[10px] font-bold">{{ __('dashboard.menu.client_crm') }}</span>
    </a>
    
    <!-- Highlighted center Scan button -->
    <a class="flex flex-col items-center gap-1 -translate-y-4 bg-gradient-to-br from-[#1A2B4B] to-[#0F1E38] text-white w-12 h-12 rounded-full justify-center shadow-lg active:scale-95 transition-all duration-200 border border-white/20" 
       href="{{ route('documents.workspace', ['locale' => App::getLocale()]) }}?action=scan">
        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">document_scanner</span>
    </a>

    <!-- Notifications link (wire to local layout or header toggle) -->
    <a class="flex flex-col items-center gap-1 text-slate-400 hover:text-[#1A2B4B]" href="{{ route('dashboard', ['locale' => App::getLocale()]) }}#notifications">
        <span class="material-symbols-outlined text-2xl">notifications</span>
        <span class="text-[10px] font-bold">التنبيهات</span>
    </a>
    
    <a class="flex flex-col items-center gap-1 {{ Request::is('*/settings*') ? 'text-[#1A2B4B]' : 'text-slate-400' }}" href="{{ route('settings', ['locale' => App::getLocale()]) }}">
        <span class="material-symbols-outlined text-2xl" {{ Request::is('*/settings*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>settings</span>
        <span class="text-[10px] font-bold">{{ __('dashboard.menu.settings') }}</span>
    </a>
</div>
    @livewire('livewire-ui-modal')

    {{-- 🚀 Floating Quick Action Button (FAB) --}}
    @auth
    <div x-data="{ open: false }"
         class="fixed bottom-6 end-6 z-[90] flex flex-col items-end gap-3"
         @keydown.escape.window="open = false">

        {{-- Expanded Actions --}}
        <div x-show="open"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 scale-95"
             class="flex flex-col items-end gap-2">

            @php
            $fabActions = [
                ['label' => 'إنشاء قضية',   'icon' => 'folder_special', 'url' => route('cases.create',      ['locale' => App::getLocale()]), 'color' => 'bg-[#1A2B4B] text-white'],
                ['label' => 'إنشاء وثيقة',  'icon' => 'post_add',       'url' => route('documents.create',   ['locale' => App::getLocale()]), 'color' => 'bg-indigo-600 text-white'],
                ['label' => 'رفع وثيقة',    'icon' => 'upload_file',    'url' => route('documents.workspace',['locale' => App::getLocale()]), 'color' => 'bg-blue-600 text-white'],
                ['label' => 'تصوير CIN',    'icon' => 'badge',           'url' => route('documents.workspace',['locale' => App::getLocale()]) . '?action=cin', 'color' => 'bg-emerald-600 text-white'],
                ['label' => 'إضافة موكل',   'icon' => 'person_add',     'url' => route('clients.create',     ['locale' => App::getLocale()]), 'color' => 'bg-teal-600 text-white'],
            ];
            @endphp

            @foreach(array_reverse($fabActions) as $action)
            <a href="{{ $action['url'] }}"
               @click="open = false"
               class="group flex items-center gap-3 px-4 py-2.5 {{ $action['color'] }} rounded-2xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-200 text-xs font-black whitespace-nowrap">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">{{ $action['icon'] }}</span>
                {{ $action['label'] }}
            </a>
            @endforeach
        </div>

        {{-- Main FAB Button --}}
        <button @click="open = !open"
                class="w-14 h-14 bg-gradient-to-br from-[#1A2B4B] to-[#0F1E38] text-white rounded-2xl shadow-2xl hover:shadow-[#1A2B4B]/40 hover:scale-110 transition-all duration-300 flex items-center justify-center border border-white/10 group"
                :class="open ? 'rotate-45 bg-gradient-to-br from-red-500 to-rose-600' : ''"
                style="transition: all 0.25s cubic-bezier(0.34,1.56,0.64,1)">
            <span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;">add</span>
        </button>

        {{-- Backdrop --}}
        <div x-show="open"
             @click="open = false"
             x-cloak
             class="fixed inset-0 z-[-1]"
             style="background: transparent;"></div>
    </div>
    @endauth

    @livewireScripts
</body>
</html>
