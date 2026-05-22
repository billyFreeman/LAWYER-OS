<div class="space-y-6">
    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-4 py-3 rounded-2xl text-xs font-bold flex items-center gap-2 animate-in fade-in slide-in-from-top-4 duration-300">
            <span class="material-symbols-outlined text-sm">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-rose-50 border border-rose-100 text-rose-600 px-4 py-3 rounded-2xl text-xs font-bold flex items-center gap-2 animate-in fade-in slide-in-from-top-4 duration-300">
            <span class="material-symbols-outlined text-sm">error</span>
            {{ session('error') }}
        </div>
    @endif

    <!-- 📊 Case Profitability KPI Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.analytics.revenue') }}</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-sm">payments</span>
                </div>
            </div>
            <div class="text-xl font-black text-[#1A2B4B]">{{ number_format($profitability['gross_revenue'], 2) }} <span class="text-[10px] text-slate-400 font-bold">MAD</span></div>
            <div class="text-[10px] text-emerald-500 font-bold mt-1 uppercase">{{ __('expenses.analytics_paid_only') }}</div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.analytics.total_costs') }}</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-sm">shopping_cart</span>
                </div>
            </div>
            <div class="text-xl font-black text-[#1A2B4B]">{{ number_format($profitability['expenses'], 2) }} <span class="text-[10px] text-slate-400 font-bold">MAD</span></div>
            <div class="text-[10px] text-rose-400 font-bold mt-1 uppercase">{{ $allocations->total() }} {{ __('expenses.analytics.allocations') }}</div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.analytics.net_profit') }}</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-sm">account_balance_wallet</span>
                </div>
            </div>
            <div class="text-xl font-black {{ $profitability['net_profit'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                {{ number_format($profitability['net_profit'], 2) }}
            </div>
            <div class="text-[10px] font-bold mt-1 uppercase {{ $profitability['margin'] >= 20 ? 'text-emerald-500' : 'text-amber-500' }}">
                {{ $profitability['margin'] }}% ROI
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.analytics.recoverable') }}</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-sm">rebase_edit</span>
                </div>
            </div>
            <div class="text-xl font-black text-[#1A2B4B]">
                {{ number_format($case->recoverableExpenses(), 2) }}
            </div>
            <div class="text-[10px] text-amber-600 font-bold mt-1 uppercase">
                {{ number_format($case->recoveredExpenses(), 2) }} {{ __('expenses.status.reimbursed') }}
            </div>
        </div>
    </div>

    <!-- 🛠️ Actions & Filters -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="flex items-center gap-2">
            <div class="relative group">
                <span class="absolute start-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 text-sm group-focus-within:text-primary transition-colors">search</span>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('expenses.filters.search') }}" class="bg-white border border-slate-200 rounded-xl ps-9 pe-4 py-2 text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all w-64">
            </div>
            
            <select wire:model.live="recoveryStatus" class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                <option value="">{{ __('expenses.filters.all_statuses') }}</option>
                <option value="pending">{{ __('expenses.status.pending') }}</option>
                <option value="recovered">{{ __('expenses.status.reimbursed') }}</option>
                <option value="waived">{{ __('expenses.outcomes.rejected') ?? 'Waived' }}</option>
            </select>

            <label class="flex items-center gap-2 cursor-pointer group">
                <div class="relative w-8 h-4 bg-slate-200 rounded-full transition-colors group-has-[:checked]:bg-primary">
                    <input type="checkbox" wire:model.live="recoverableOnly" class="sr-only peer">
                    <div class="absolute top-0.5 start-0.5 w-3 h-3 bg-white rounded-full transition-all peer-checked:translate-x-4"></div>
                </div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-600">{{ __('expenses.analytics.recoverable') }}</span>
            </label>
        </div>

        <div class="flex items-center gap-2">
            <button wire:click="openAllocationModal" class="flex items-center gap-2 bg-white text-slate-600 border border-slate-200 px-4 py-2 rounded-xl font-bold text-xs hover:bg-slate-50 transition-all shadow-sm">
                <span class="material-symbols-outlined text-sm">link</span>
                {{ __('expenses.analytics.allocations') }}
            </button>
            <button wire:click="openNewExpenseModal" class="flex items-center gap-2 bg-[#1A2B4B] text-white px-4 py-2 rounded-xl font-bold text-xs hover:bg-opacity-90 transition-all shadow-md">
                <span class="material-symbols-outlined text-sm">add</span>
                {{ __('expenses.index.add_expense') }}
            </button>
        </div>
    </div>

    <!-- 📋 Allocations Table -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-start">
            <thead class="bg-slate-50/50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-start">{{ __('expenses.table.date') }} & {{ __('expenses.table.category') }}</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-start">{{ __('expenses.table.title') }}</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-end">{{ __('expenses.table.amount') }}</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">{{ __('expenses.table.status') }}</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-end">{{ __('cases.activities.section_title') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($allocations as $ce)
                <tr class="group hover:bg-slate-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400">
                                <span class="material-symbols-outlined text-sm">{{ $ce->expense->category->icon ?? 'payments' }}</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-[#1A2B4B]">{{ $ce->expense->expense_date->format('d M Y') }}</span>
                                <span class="text-[10px] text-slate-400 font-bold uppercase">{{ $ce->expense->category->name ?? __('expenses.form.no_category') }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-xs font-bold text-slate-600">{{ $ce->expense->title }}</div>
                        @if($ce->notes)
                            <div class="text-[10px] text-slate-400 truncate max-w-xs">{{ $ce->notes }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-end">
                        <div class="text-sm font-black text-[#1A2B4B]">{{ number_format($ce->allocated_amount, 2) }} <span class="text-[10px] text-slate-400">MAD</span></div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col items-center gap-1">
                            @php
                                $badgeColor = match($ce->recovery_status) {
                                    'recovered' => 'bg-emerald-50 text-emerald-600',
                                    'pending'   => 'bg-amber-50 text-amber-600',
                                    'waived'    => 'bg-slate-100 text-slate-500',
                                    default     => 'bg-slate-50 text-slate-400'
                                };
                                
                                $statusLabel = match($ce->recovery_status) {
                                    'recovered' => __('expenses.status.reimbursed'),
                                    'pending'   => __('expenses.status.pending'),
                                    'waived'    => __('expenses.outcomes.rejected') ?? 'Waived',
                                    default     => $ce->recovery_status
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider {{ $badgeColor }}">
                                {{ $statusLabel }}
                            </span>
                            @if($ce->is_recoverable && $ce->recovery_status === 'pending')
                                <button wire:click="updateStatus({{ $ce->id }}, 'recovered')" class="text-[8px] font-bold text-primary hover:underline uppercase">{{ __('expenses.status.reimbursed') }}</button>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-end">
                        <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button wire:click="deleteAllocation({{ $ce->id }})" wire:confirm="{{ __('cases.confirm_delete') }}" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all">
                                <span class="material-symbols-outlined text-sm">link_off</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                            <span class="material-symbols-outlined text-3xl">account_balance</span>
                        </div>
                        <p class="text-slate-400 text-sm font-medium italic">{{ __('expenses.index.empty') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($allocations->hasPages())
            <div class="p-4 border-t border-slate-50">
                {{ $allocations->links() }}
            </div>
        @endif
    </div>

    <!-- 📦 Modal: Allocate Existing Expense -->
    <div x-show="$wire.showAllocationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2B4B]/40 backdrop-blur-sm" x-cloak>
        <div class="bg-white rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden" @click.away="$wire.set('showAllocationModal', false)">
            <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('expenses.analytics.allocations') }}</h3>
                <button type="button" @click="$wire.set('showAllocationModal', false)" class="text-slate-400 hover:text-red-500">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form wire:submit.prevent="allocateExisting" class="p-6 space-y-4">
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.form.category') }}</label>
                    <select wire:model.live="selectedExpenseId" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm @error('selectedExpenseId') border-rose-500 @enderror">
                        <option value="">{{ __('expenses.form.no_category') }}</option>
                        @foreach($unallocatedExpenses as $exp)
                            <option value="{{ $exp->id }}">{{ $exp->expense_date->format('d/m') }} - {{ $exp->title }} ({{ number_format($exp->remainingUnallocatedAmount(), 2) }} MAD)</option>
                        @endforeach
                    </select>
                    @error('selectedExpenseId') <span class="text-[10px] text-rose-500 font-bold uppercase">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.form.amount') }}</label>
                        <input type="number" step="0.01" wire:model="allocationAmount" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm @error('allocationAmount') border-rose-500 @enderror">
                        @error('allocationAmount') <span class="text-[10px] text-rose-500 font-bold uppercase">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-1 pt-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="allocationIsRecoverable" class="rounded border-slate-300 text-primary">
                            <span class="text-xs font-bold text-slate-600">{{ __('expenses.analytics.recoverable') }}</span>
                        </label>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.form.description') }}</label>
                    <textarea wire:model="allocationNotes" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm h-20 @error('allocationNotes') border-rose-500 @enderror" placeholder="{{ __('expenses.form.description_placeholder') }}"></textarea>
                    @error('allocationNotes') <span class="text-[10px] text-rose-500 font-bold uppercase">{{ $message }}</span> @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" class="w-full py-4 bg-[#1A2B4B] text-white rounded-2xl font-black text-sm hover:shadow-lg transition-all flex items-center justify-center gap-2 uppercase tracking-widest disabled:opacity-50">
                    <span wire:loading.remove wire:target="allocateExisting" class="flex items-center gap-2">
                        <span class="material-symbols-outlined">link</span>
                        {{ __('expenses.form.save') }}
                    </span>
                    <span wire:loading wire:target="allocateExisting" class="flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </span>
                </button>
            </form>
        </div>
    </div>

    <!-- 📦 Modal: Create New Case Expense -->
    <div x-show="$wire.showNewExpenseModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2B4B]/40 backdrop-blur-sm" x-cloak>
        <div class="bg-white rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden" @click.away="$wire.set('showNewExpenseModal', false)">
            <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('expenses.form.create_title') }}</h3>
                <button type="button" @click="$wire.set('showNewExpenseModal', false)" class="text-slate-400 hover:text-red-500">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form wire:submit.prevent="createAndAllocate" class="p-6 space-y-4">
                <div class="space-y-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.form.title') }}</label>
                    <input type="text" wire:model="newTitle" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm @error('newTitle') border-rose-500 @enderror" placeholder="{{ __('expenses.form.title_placeholder') }}">
                    @error('newTitle') <span class="text-[10px] text-rose-500 font-bold uppercase">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.form.amount') }} (MAD)</label>
                        <input type="number" step="0.01" wire:model="newAmount" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm @error('newAmount') border-rose-500 @enderror">
                        @error('newAmount') <span class="text-[10px] text-rose-500 font-bold uppercase">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.form.category') }}</label>
                        <select wire:model="newCategoryId" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm @error('newCategoryId') border-rose-500 @enderror">
                            <option value="">{{ __('expenses.form.no_category') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('newCategoryId') <span class="text-[10px] text-rose-500 font-bold uppercase">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('expenses.form.expense_date') }}</label>
                        <input type="date" wire:model="newDate" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 text-sm @error('newDate') border-rose-500 @enderror">
                        @error('newDate') <span class="text-[10px] text-rose-500 font-bold uppercase">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-1 pt-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="newIsRecoverable" class="rounded border-slate-300 text-primary">
                            <span class="text-xs font-bold text-slate-600">{{ __('expenses.analytics.recoverable') }}</span>
                        </label>
                    </div>
                </div>

                <button type="submit" wire:loading.attr="disabled" class="w-full py-4 bg-primary text-white rounded-2xl font-black text-sm hover:shadow-lg transition-all flex items-center justify-center gap-2 uppercase tracking-widest disabled:opacity-50">
                    <span wire:loading.remove wire:target="createAndAllocate" class="flex items-center gap-2">
                        <span class="material-symbols-outlined">rocket_launch</span>
                        {{ __('expenses.form.save') }}
                    </span>
                    <span wire:loading wire:target="createAndAllocate" class="flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </span>
                </button>
            </form>
        </div>
    </div>
</div>

@script
<script>
    console.log('CaseExpensesTab initialized');
    $wire.on('error', (message) => {
        console.error('Livewire Error:', message);
    });
</script>
@endscript
