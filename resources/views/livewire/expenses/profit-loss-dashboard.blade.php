<div>
<div class="flex-1 overflow-y-auto p-8" style="background:#F8FAFC;min-height:100vh">
<div class="max-w-7xl mx-auto space-y-6">

{{-- Header + Period Selectors --}}
<div class="flex items-center justify-between flex-wrap gap-4">
  <div>
    <h1 class="text-2xl font-bold text-[#1A2B4B] font-manrope">{{ __('expenses.analytics.title') }}</h1>
    <p class="text-sm text-slate-500 mt-1">{{ __('expenses.analytics.subtitle') }}</p>
  </div>
  <div class="flex items-center gap-3">
    <select wire:model.live="selectedMonth" class="border border-slate-200 rounded-xl px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20">
      <option value="">{{ __('expenses.analytics.full_year') }}</option>
      @foreach(range(1,12) as $m)
      <option value="{{ $m }}">{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
      @endforeach
    </select>
    <select wire:model.live="selectedYear" class="border border-slate-200 rounded-xl px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20">
      @foreach($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
    </select>
  </div>
</div>

{{-- KPI Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  {{-- Revenue --}}
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
    <div class="flex items-center justify-between mb-3">
      <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ __('expenses.analytics.revenue') }}</p>
      <span class="material-symbols-outlined text-[20px] text-emerald-500">trending_up</span>
    </div>
    <p class="text-2xl font-bold text-emerald-600">{{ number_format($profitLoss['revenue'],2) }}</p>
    <p class="text-xs text-slate-400 mt-1">MAD</p>
  </div>
  {{-- Expenses --}}
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
    <div class="flex items-center justify-between mb-3">
      <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ __('expenses.analytics.total_expenses') }}</p>
      <span class="material-symbols-outlined text-[20px] text-red-400">trending_down</span>
    </div>
    <p class="text-2xl font-bold text-red-500">{{ number_format($profitLoss['expenses'],2) }}</p>
    <p class="text-xs text-slate-400 mt-1">MAD</p>
  </div>
  {{-- Net Profit --}}
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
    <div class="flex items-center justify-between mb-3">
      <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ __('expenses.analytics.net_profit') }}</p>
      <span class="material-symbols-outlined text-[20px] {{ $profitLoss['net_profit']>=0?'text-emerald-500':'text-red-400' }}">{{ $profitLoss['net_profit']>=0?'arrow_upward':'arrow_downward' }}</span>
    </div>
    <p class="text-2xl font-bold {{ $profitLoss['net_profit']>=0?'text-emerald-600':'text-red-500' }}">{{ number_format($profitLoss['net_profit'],2) }}</p>
    <p class="text-xs text-slate-400 mt-1">MAD &middot; {{ $profitLoss['margin_pct'] }}% {{ __('expenses.analytics.margin') }}</p>
  </div>
  {{-- Cash Flow --}}
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
    <div class="flex items-center justify-between mb-3">
      <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ __('expenses.analytics.cashflow') }}</p>
      <span class="material-symbols-outlined text-[20px] {{ $cashFlow['positive']?'text-blue-500':'text-amber-500' }}">account_balance</span>
    </div>
    <p class="text-2xl font-bold {{ $cashFlow['positive']?'text-blue-600':'text-amber-600' }}">{{ number_format($cashFlow['net_cash'],2) }}</p>
    <p class="text-xs text-slate-400 mt-1">MAD &middot; {{ __('expenses.analytics.paid_only') }}</p>
  </div>
</div>

{{-- Monthly Bar Chart + Category Breakdown --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  {{-- CSS Bar Chart --}}
  <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
    <h2 class="text-sm font-bold text-[#1A2B4B] mb-5">{{ __('expenses.analytics.monthly_trend') }}</h2>
    <div class="flex items-end gap-2 h-40">
      @foreach($monthlyTrend as $m => $data)
      @php $maxVal = $maxBar ?: 1; @endphp
      <div class="flex-1 flex flex-col items-center gap-1 group">
        <div class="w-full flex flex-col justify-end gap-0.5" style="height:120px">
          {{-- Revenue bar --}}
          <div class="w-full rounded-t-sm bg-emerald-400/80 transition-all duration-500 relative group"
               style="height:{{ max(2, ($data['revenue']/$maxVal)*110) }}px"
               title="{{ __('expenses.analytics.revenue') }}: {{ number_format($data['revenue'],0) }} MAD">
          </div>
          {{-- Expense bar --}}
          <div class="w-full rounded-t-sm bg-red-400/70 transition-all duration-500"
               style="height:{{ max(2, ($data['expenses']/$maxVal)*110) }}px"
               title="{{ __('expenses.analytics.total_expenses') }}: {{ number_format($data['expenses'],0) }} MAD">
          </div>
        </div>
        <span class="text-[9px] text-slate-400 font-medium">{{ \Carbon\Carbon::create()->month($m)->format('M') }}</span>
      </div>
      @endforeach
    </div>
    <div class="flex items-center gap-5 mt-4 pt-4 border-t border-slate-50">
      <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded-sm bg-emerald-400/80"></div><span class="text-xs text-slate-500">{{ __('expenses.analytics.revenue') }}</span></div>
      <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded-sm bg-red-400/70"></div><span class="text-xs text-slate-500">{{ __('expenses.analytics.total_expenses') }}</span></div>
    </div>
  </div>

  {{-- Category Breakdown --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
    <h2 class="text-sm font-bold text-[#1A2B4B] mb-5">{{ __('expenses.analytics.by_category') }}</h2>
    @if($categoryBreakdown->isEmpty())
    <div class="text-center py-8">
      <span class="material-symbols-outlined text-3xl text-slate-200 block mb-2">pie_chart</span>
      <p class="text-xs text-slate-400">{{ __('expenses.analytics.no_data') }}</p>
    </div>
    @else
    <div class="space-y-3">
      @foreach($categoryBreakdown as $cat)
      <div>
        <div class="flex items-center justify-between text-xs mb-1">
          <div class="flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[13px]" style="color:{{ $cat['color'] }}">{{ $cat['icon'] }}</span>
            <span class="font-medium text-slate-600">{{ $cat['name'] }}</span>
          </div>
          <span class="text-slate-500 font-semibold">{{ number_format($cat['total'],0) }}</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-1.5">
          <div class="h-1.5 rounded-full transition-all duration-500" style="width:{{ $cat['percentage'] }}%;background-color:{{ $cat['color'] }}"></div>
        </div>
        <div class="text-[10px] text-slate-400 mt-0.5 text-right">{{ $cat['percentage'] }}% &middot; {{ $cat['count'] }} {{ __('expenses.analytics.entries') }}</div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</div>

{{-- Tax Deductible Summary --}}
<div class="rounded-2xl p-6" style="background: linear-gradient(to right, #1A2B4B, #243860); color: #ffffff;">
  <div class="flex items-center justify-between flex-wrap gap-4">
    <div>
      <p class="text-sm font-semibold opacity-80" style="color: #ffffff;">{{ __('expenses.analytics.tax_deductible') }}</p>
      <p class="text-3xl font-bold mt-1" style="color: #ffffff;">{{ number_format($profitLoss['tax_deductible'],2) }} <span class="text-lg font-normal opacity-70">MAD</span></p>
      <p class="text-xs opacity-60 mt-1" style="color: #ffffff;">{{ __('expenses.analytics.tax_deductible_hint') }}</p>
    </div>
    <div class="flex items-center gap-2 px-4 py-3 rounded-xl" style="background: rgba(255,255,255,0.1);">
      <span class="material-symbols-outlined text-amber-400 text-2xl">receipt_long</span>
      <div>
        <p class="text-xs opacity-70" style="color: #ffffff;">{{ __('expenses.analytics.cash_inflow') }}</p>
        <p class="font-bold" style="color: #ffffff;">{{ number_format($cashFlow['inflow'],2) }} MAD</p>
      </div>
    </div>
    <div class="flex items-center gap-2 px-4 py-3 rounded-xl" style="background: rgba(255,255,255,0.1);">
      <span class="material-symbols-outlined text-red-400 text-2xl">payments</span>
      <div>
        <p class="text-xs opacity-70" style="color: #ffffff;">{{ __('expenses.analytics.cash_outflow') }}</p>
        <p class="font-bold" style="color: #ffffff;">{{ number_format($cashFlow['outflow'],2) }} MAD</p>
      </div>
    </div>
  </div>
</div>

</div>
</div>
</div>
