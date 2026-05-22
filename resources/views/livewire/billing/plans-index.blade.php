<div x-data="{ cycle: @entangle('billingCycle') }">
    {{-- Cycle Toggle --}}
    <div class="flex justify-center mb-10">
        <div class="inline-flex items-center bg-slate-100 rounded-2xl p-1 gap-1">
            <button @click="cycle = 'monthly'"
                    :class="cycle === 'monthly' ? 'bg-white text-[#1A2B4B] shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all">
                {{ __('billing.cycle.monthly') }}
            </button>
            <button @click="cycle = 'yearly'"
                    :class="cycle === 'yearly' ? 'bg-white text-[#1A2B4B] shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2">
                {{ __('billing.cycle.yearly') }}
                <span class="bg-emerald-100 text-emerald-700 text-[10px] font-black px-2 py-0.5 rounded-full">-20%</span>
            </button>
        </div>
    </div>

    {{-- Plan Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
        @foreach($plans as $plan)
            @php
                $isPro = $plan->slug === 'professional';
                $isEnterprise = $plan->slug === 'enterprise';
                $isCurrent = $subscription && $subscription->plan_id === $plan->id;
            @endphp

            <div class="relative rounded-3xl border {{ $isPro ? 'border-[#FED488] shadow-xl ring-2 ring-[#FED488]/40 scale-105 z-10' : 'border-slate-100 shadow-sm' }} bg-white overflow-hidden hover:shadow-lg transition-all flex flex-col">
                
                @if($isPro)
                    <div class="absolute top-0 start-0 end-0 bg-[#FED488] text-[#1A2B4B] text-center text-[10px] font-black py-1.5 uppercase tracking-widest">
                        ⭐ {{ __('billing.plans.most_popular') }}
                    </div>
                @endif

                <div class="p-8 {{ $isPro ? 'pt-12' : '' }} flex-1">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ $isEnterprise ? 'bg-[#1A2B4B]' : ($isPro ? 'bg-[#FED488]/30' : 'bg-slate-100') }}">
                            <span class="material-symbols-outlined {{ $isEnterprise ? 'text-white' : 'text-[#1A2B4B]' }} text-2xl">
                                {{ $isEnterprise ? 'rocket_launch' : ($isPro ? 'workspace_premium' : 'person') }}
                            </span>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-[#1A2B4B]">{{ $plan->name }}</h3>
                            <p class="text-xs text-slate-500">{{ $plan->description }}</p>
                        </div>
                    </div>

                    <div class="mb-8">
                        <div x-show="cycle === 'monthly'" class="flex items-end gap-1">
                            <span class="text-4xl font-black text-[#1A2B4B]">{{ number_format($plan->monthly_price, 0) }}</span>
                            <span class="text-lg font-bold text-slate-500 mb-1">MAD</span>
                            <span class="text-sm text-slate-400 mb-1.5">/{{ __('billing.cycle.month_short') }}</span>
                        </div>
                        <div x-show="cycle === 'yearly'" x-cloak class="flex items-end gap-1">
                            <span class="text-4xl font-black text-[#1A2B4B]">{{ number_format($plan->yearly_price / 12, 0) }}</span>
                            <span class="text-lg font-bold text-slate-500 mb-1">MAD</span>
                            <span class="text-sm text-slate-400 mb-1.5">/{{ __('billing.cycle.month_short') }}</span>
                        </div>
                        <div x-show="cycle === 'yearly'" x-cloak class="text-xs text-emerald-600 font-bold mt-2 flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">event_available</span>
                            {{ __('billing.plans.billed_yearly', ['total' => number_format($plan->yearly_price, 0)]) }} MAD
                        </div>
                    </div>

                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3 text-sm text-slate-600">
                            <span class="material-symbols-outlined text-emerald-500 text-lg">check_circle</span>
                            <span>{{ $plan->lawyer_limit ? $plan->lawyer_limit . ' ' . __('billing.plans.lawyers') : __('billing.plans.unlimited_lawyers') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-slate-600">
                            <span class="material-symbols-outlined text-emerald-500 text-lg">check_circle</span>
                            <span>{{ $plan->case_limit ? $plan->case_limit . ' ' . __('billing.plans.cases') : __('billing.plans.unlimited_cases') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-slate-600">
                            <span class="material-symbols-outlined text-emerald-500 text-lg">check_circle</span>
                            <span>{{ $plan->document_generation_limit ? $plan->document_generation_limit . ' ' . __('billing.plans.documents') : __('billing.plans.unlimited_documents') }}</span>
                        </li>
                        @if($plan->ai_generation_limit !== 0)
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <span class="material-symbols-outlined text-emerald-500 text-lg">check_circle</span>
                                <span>{{ $plan->ai_generation_limit === null ? __('billing.plans.unlimited_ai') : $plan->ai_generation_limit . ' ' . __('billing.plans.ai_requests') }}</span>
                            </li>
                        @endif
                        @foreach($plan->features as $feature)
                            @if(!in_array($feature, ['basic_templates', 'client_management', 'case_tracking', 'task_management', 'pdf_generation']))
                                <li class="flex items-start gap-3 text-sm text-slate-600">
                                    <span class="material-symbols-outlined text-emerald-500 text-lg">check_circle</span>
                                    <span>{{ __('billing.features.' . $feature) }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                <div class="p-8 pt-0">
                    @if($isCurrent)
                        <button disabled class="w-full py-4 rounded-2xl text-sm font-black bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-not-allowed">
                            {{ __('billing.plans.current_plan') }}
                        </button>
                    @else
                        <form method="POST" action="{{ route('billing.subscribe', ['locale' => App::getLocale(), 'plan' => $plan->id]) }}">
                            @csrf
                            <input type="hidden" name="billing_cycle" :value="cycle">
                            <button type="submit" 
                                    class="w-full py-4 rounded-2xl text-sm font-black transition-all {{ $isPro ? 'bg-[#FED488] text-[#1A2B4B] hover:bg-amber-300 shadow-lg shadow-amber-200' : ($isEnterprise ? 'bg-[#1A2B4B] text-white hover:bg-[#243d6b]' : 'bg-slate-100 text-[#1A2B4B] hover:bg-slate-200') }}">
                                {{ __('billing.plans.subscribe') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
