<div>
<div class="flex-1 overflow-y-auto p-8" style="background:#F8FAFC;min-height:100vh">
<div class="max-w-3xl mx-auto">

{{-- Header --}}
<div class="mb-6">
  <div class="flex items-center gap-2 text-sm text-slate-400 mb-3">
    <a href="{{ route('financial.outcomes',['locale'=>app()->getLocale()]) }}" class="hover:text-[#1A2B4B] transition">{{ __('expenses.index.title') }}</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-[#1A2B4B] font-medium">{{ $expenseId ? __('expenses.form.edit_title') : __('expenses.form.create_title') }}</span>
  </div>
  <h1 class="text-2xl font-bold text-[#1A2B4B] font-manrope">
    {{ $expenseId ? __('expenses.form.edit_title') : __('expenses.form.create_title') }}
  </h1>
</div>

{{-- Form Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">

  {{-- Errors --}}
  @if($errors->any())
  <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
    <ul class="list-disc list-inside space-y-1">
      @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
  @endif

  {{-- Row 1: Title + Amount --}}
  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
      <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.title') }} *</label>
      <input wire:model="title" type="text" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20 focus:border-[#1A2B4B] {{ $errors->has('title')?'border-red-300':'' }}"
             placeholder="{{ __('expenses.form.title_placeholder') }}"/>
      @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.amount') }} *</label>
      <div class="flex">
        <input wire:model="amount" type="number" step="0.01" min="0.01"
               class="flex-1 border border-slate-200 rounded-s-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20 focus:border-[#1A2B4B] {{ $errors->has('amount')?'border-red-300':'' }}"
               placeholder="0.00"/>
        <select wire:model="currency" class="border border-s-0 border-slate-200 rounded-e-xl px-3 py-2.5 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20">
          <option>MAD</option><option>EUR</option><option>USD</option>
        </select>
      </div>
      @error('amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
  </div>

  {{-- Row 2: Date + Status --}}
  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
      <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.expense_date') }} *</label>
      <input wire:model="expenseDate" type="date" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20 {{ $errors->has('expenseDate')?'border-red-300':'' }}"/>
      @error('expenseDate')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.status') }} *</label>
      <select wire:model="status" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20">
        @foreach($statuses as $s)<option value="{{ $s->value }}">{{ $s->label() }}</option>@endforeach
      </select>
    </div>
  </div>

  {{-- Row 3: Category + Payment Method --}}
  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
      <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.category') }}</label>
      <select wire:model="categoryId" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20">
        <option value="">{{ __('expenses.form.no_category') }}</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->is_system ? '⬡ ' : '◆ ' }}{{ $cat->name }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.payment_method') }}</label>
      <select wire:model="paymentMethod" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20">
        <option value="">{{ __('expenses.form.no_method') }}</option>
        @foreach($methods as $m)<option value="{{ $m->value }}">{{ $m->label() }}</option>@endforeach
      </select>
    </div>
  </div>

  {{-- Vendor --}}
  <div>
    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.vendor_name') }}</label>
    <input wire:model="vendorName" type="text" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20"
           placeholder="{{ __('expenses.form.vendor_placeholder') }}"/>
  </div>

  {{-- Description --}}
  <div>
    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.description') }}</label>
    <textarea wire:model="description" rows="3" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1A2B4B]/20 resize-none"
              placeholder="{{ __('expenses.form.description_placeholder') }}"></textarea>
  </div>

  {{-- Tax Deductible Toggle --}}
  <div class="flex items-center justify-between p-4 bg-emerald-50 rounded-xl border border-emerald-100">
    <div>
      <p class="text-sm font-semibold text-emerald-800">{{ __('expenses.form.tax_deductible') }}</p>
      <p class="text-xs text-emerald-600 mt-0.5">{{ __('expenses.form.tax_deductible_hint') }}</p>
    </div>
    <button type="button" wire:click="$toggle('isTaxDeductible')"
            class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200 focus:outline-none {{ $isTaxDeductible ? 'bg-emerald-500' : 'bg-slate-200' }}">
      <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform duration-200 {{ $isTaxDeductible ? 'translate-x-6' : 'translate-x-1' }}"></span>
    </button>
  </div>

  {{-- Receipt Upload --}}
  <div>
    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">{{ __('expenses.form.receipt') }}</label>

    @if($existingReceiptPath && !$receipt)
    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200 mb-3">
      <div class="flex items-center gap-2 text-sm text-slate-600">
        <span class="material-symbols-outlined text-[18px] text-[#1A2B4B]">attach_file</span>
        {{ __('expenses.form.existing_receipt') }}
      </div>
      <button wire:click="removeExistingReceipt" class="text-xs text-red-500 hover:text-red-700 underline transition">{{ __('expenses.form.remove_receipt') }}</button>
    </div>
    @endif

    <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-[#1A2B4B]/40 transition-colors">
      <input wire:model="receipt" type="file" accept=".jpg,.jpeg,.png,.pdf,.webp" class="hidden" id="receiptInput"/>
      <label for="receiptInput" class="cursor-pointer">
        <span class="material-symbols-outlined text-3xl text-slate-300 block mb-2">cloud_upload</span>
        <p class="text-sm text-slate-500">{{ __('expenses.form.receipt_hint') }}</p>
        <p class="text-xs text-slate-400 mt-1">PDF, JPG, PNG · Max 5MB</p>
      </label>
      @if($receipt)
      <div class="mt-3 inline-flex items-center gap-2 bg-[#1A2B4B]/5 text-[#1A2B4B] px-3 py-1.5 rounded-lg text-xs font-medium">
        <span class="material-symbols-outlined text-[14px]">check_circle</span>
        {{ $receipt instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile ? $receipt->getClientOriginalName() : 'File selected' }}
      </div>
      @endif
    </div>
    @error('receipt')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
  </div>

  {{-- Actions --}}
  <div class="flex items-center justify-between pt-4 border-t border-slate-100">
    <a href="{{ route('financial.outcomes',['locale'=>app()->getLocale()]) }}"
       class="px-5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
      {{ __('expenses.form.cancel') }}
    </a>
    <button wire:click="save" wire:loading.attr="disabled"
            class="inline-flex items-center gap-2 bg-[#1A2B4B] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#243860] transition shadow-md disabled:opacity-60">
      <span wire:loading wire:target="save" class="material-symbols-outlined text-[16px] animate-spin">progress_activity</span>
      <span wire:loading.remove wire:target="save" class="material-symbols-outlined text-[16px]">save</span>
      {{ __('expenses.form.save') }}
    </button>
  </div>

</div>
</div>
</div>
