<div>
<div class="flex-1 overflow-y-auto p-8" style="background:#F8FAFC;min-height:100vh">
  <div class="max-w-xl mx-auto text-center py-20">
    <div class="w-20 h-20 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
      <span class="material-symbols-outlined text-white text-3xl">lock</span>
    </div>
    <h2 class="text-2xl font-bold text-[#1A2B4B] mb-3">{{ __('expenses.analytics.upgrade_title') }}</h2>
    <p class="text-slate-500 mb-8 leading-relaxed">{{ __('expenses.analytics.upgrade_body') }}</p>
    <a href="{{ route('billing.plans', ['locale' => app()->getLocale()]) }}"
       class="inline-flex items-center gap-2 bg-[#1A2B4B] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#243860] transition shadow-md">
      <span class="material-symbols-outlined text-[18px]">workspace_premium</span>
      {{ __('expenses.analytics.upgrade_cta') }}
    </a>
  </div>
</div>
</div>
