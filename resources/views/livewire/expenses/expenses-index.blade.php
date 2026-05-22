<div>
<div class="flex-1 overflow-y-auto p-8" style="background:#F8FAFC;min-height:100vh">
<div class="max-w-7xl mx-auto space-y-6">

{{-- Header --}}
<div class="flex items-center justify-between flex-wrap gap-4">
  <div>
    <h1 class="text-2xl font-bold text-[#1A2B4B] font-manrope">{{ __('expenses.index.title') }}</h1>
    <p class="text-sm text-slate-500 mt-1">{{ __('expenses.index.subtitle') }}</p>
  </div>
  @can('create', \App\Models\Expense::class)
  <a href="{{ route('financial.outcomes.create', ['locale'=>app()->getLocale()]) }}"
     class="inline-flex items-center gap-2 bg-[#1A2B4B] text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#243860] transition shadow-md">
    <span class="material-symbols-outlined text-[18px]">add</span>{{ __('expenses.index.add_expense') }}
  </a>
  @endcan
</div>

{{-- Flash --}}
@if(session('success'))
<div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
  <span class="material-symbols-outlined text-[18px]">check_circle</span>{{ session('success') }}
</div>
@endif

{{-- KPI Cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
  @foreach([
    ['label'=>__('expenses.summary.total'),      'val'=>$summary['total'],      'color'=>'text-[#1A2B4B]', 'sub'=>$summary['count'].' '.__('expenses.summary.entries')],
    ['label'=>__('expenses.status.paid'),         'val'=>$summary['paid'],       'color'=>'text-emerald-600','sub'=>null],
    ['label'=>__('expenses.status.pending'),      'val'=>$summary['pending'],    'color'=>'text-amber-600',  'sub'=>null],
    ['label'=>__('expenses.status.reimbursed'),   'val'=>$summary['reimbursed'], 'color'=>'text-blue-600',   'sub'=>null],
  ] as $card)
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
    <p class="text-xs font-medium uppercase tracking-wide {{ $card['color'] }} opacity-70">{{ $card['label'] }}</p>
    <p class="text-2xl font-bold {{ $card['color'] }} mt-1">{{ number_format($card['val'],2) }} <span class="text-sm font-normal text-slate-400">MAD</span></p>
    @if($card['sub'])<p class="text-xs text-slate-400 mt-1">{{ $card['sub'] }}</p>@endif
  </div>
  @endforeach
</div>

{{-- Filters --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="lg:col-span-2 relative">
      <span class="material-symbols-outlined absolute {{ app()->getLocale()==='ar'?'right-3':'left-3' }} top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
      <input wire:model.live.debounce.400ms="search" type="text" placeholder="{{ __('expenses.filters.search') }}"
             class="{{ app()->getLocale()==='ar'?'pr-10 text-right':'pl-10' }} w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20"/>
    </div>
    <select wire:model.live="status" class="border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20">
      <option value="">{{ __('expenses.filters.all_statuses') }}</option>
      @foreach($statuses as $s)<option value="{{ $s->value }}">{{ $s->label() }}</option>@endforeach
    </select>
    <select wire:model.live="categoryId" class="border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20">
      <option value="">{{ __('expenses.filters.all_categories') }}</option>
      @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
    </select>
    <input wire:model.live="dateFrom" type="date" class="border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20"/>
  </div>
  <div class="flex items-center justify-between mt-3 flex-wrap gap-3">
    <input wire:model.live="dateTo" type="date" class="border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20"/>
    <button wire:click="resetFilters" class="text-sm text-slate-500 hover:text-slate-700 underline transition">{{ __('expenses.filters.reset') }}</button>
  </div>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm {{ app()->getLocale()==='ar'?'text-right':'text-left' }}">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          @foreach([__('expenses.table.title'),__('expenses.table.category'),__('expenses.table.amount'),__('expenses.table.date'),__('expenses.table.status'),__('expenses.table.receipt'),''] as $th)
          <th class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ $th }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        @forelse($expenses as $expense)
        <tr class="hover:bg-slate-50/60 transition-colors group">
          <td class="px-5 py-4">
            <div class="font-semibold text-[#1A2B4B]">{{ $expense->title }}</div>
            @if($expense->vendor_name)<div class="text-xs text-slate-400 mt-0.5">{{ $expense->vendor_name }}</div>@endif
          </td>
          <td class="px-5 py-4">
            @if($expense->category)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium"
                  style="background-color:{{ $expense->category->color }}20;color:{{ $expense->category->color }}">
              <span class="material-symbols-outlined text-[13px]">{{ $expense->category->icon }}</span>{{ $expense->category->name }}
            </span>
            @else<span class="text-slate-400">—</span>@endif
          </td>
          <td class="px-5 py-4">
            <span class="font-bold text-[#1A2B4B]">{{ number_format($expense->amount,2) }}</span>
            <span class="text-xs text-slate-400 ms-1">{{ $expense->currency }}</span>
            @if($expense->is_tax_deductible)<span class="ms-1 text-[10px] bg-emerald-50 text-emerald-600 px-1.5 py-0.5 rounded-full font-medium">TDX</span>@endif
          </td>
          <td class="px-5 py-4 text-slate-500">{{ $expense->expense_date?->format('d M Y') }}</td>
          <td class="px-5 py-4">
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold {{ $expense->status?->badgeClass() }}">
              <span class="material-symbols-outlined text-[12px]">{{ $expense->status?->iconName() }}</span>{{ $expense->status?->label() }}
            </span>
          </td>
          <td class="px-5 py-4">
            @if($expense->hasReceipt())
            <a href="{{ app(\App\Services\ExpenseService::class)->receiptSignedUrl($expense) }}" target="_blank"
               class="inline-flex items-center gap-1 text-xs text-[#1A2B4B] hover:text-amber-600 transition">
              <span class="material-symbols-outlined text-[16px]">attach_file</span>{{ __('expenses.table.view_receipt') }}
            </a>
            @else<span class="text-slate-300">—</span>@endif
          </td>
          <td class="px-5 py-4">
            <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
              @can('update',$expense)
              <a href="{{ route('financial.outcomes.edit',['locale'=>app()->getLocale(),'expense'=>$expense->id]) }}"
                 class="p-1.5 text-slate-400 hover:text-[#1A2B4B] hover:bg-slate-100 rounded-lg transition">
                <span class="material-symbols-outlined text-[17px]">edit</span>
              </a>@endcan
              @can('delete',$expense)
              <button wire:click="confirmDelete({{ $expense->id }})"
                      class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
                <span class="material-symbols-outlined text-[17px]">delete</span>
              </button>@endcan
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="px-5 py-16 text-center">
          <span class="material-symbols-outlined text-5xl text-slate-200 block mb-3">receipt_long</span>
          <p class="text-slate-400 font-medium">{{ __('expenses.index.empty') }}</p>
          <p class="text-slate-300 text-sm mt-1">{{ __('expenses.index.empty_sub') }}</p>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($expenses->hasPages())
  <div class="px-5 py-4 border-t border-slate-100">{{ $expenses->links() }}</div>
  @endif
</div>

</div>
</div>

{{-- Delete Modal --}}
@if($confirmingDeleteId)
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4">
    <div class="text-center">
      <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <span class="material-symbols-outlined text-red-600 text-2xl">warning</span>
      </div>
      <h3 class="text-lg font-bold text-[#1A2B4B] mb-2">{{ __('expenses.delete.confirm_title') }}</h3>
      <p class="text-sm text-slate-500 mb-6">{{ __('expenses.delete.confirm_body') }}</p>
      <div class="flex gap-3">
        <button wire:click="cancelDelete" class="flex-1 px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition">{{ __('expenses.delete.cancel') }}</button>
        <button wire:click="delete({{ $confirmingDeleteId }})" class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition">{{ __('expenses.delete.confirm') }}</button>
      </div>
    </div>
  </div>
</div>
@endif
</div>
