<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8" x-data="{ currentStep: @entangle('currentStep') }">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Main Wizard Content -->
        <div class="flex-1">
            <div class="bg-white rounded-2xl shadow-soft border border-slate-200 overflow-hidden">
                
                <!-- Progress Header -->
                <div class="bg-slate-50 border-b border-slate-200 px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <h2 class="text-xl font-bold text-primary">{{ __('cases.wizard.title') ?? 'New Legal Case' }}</h2>
                            <p class="text-sm text-slate-500">{{ __('cases.wizard.step_indicator', ['current' => $currentStep, 'total' => 5]) ?? "Step $currentStep of 5" }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <div class="w-10 h-1.5 rounded-full {{ $i <= $currentStep ? 'bg-primary' : 'bg-slate-200' }}"></div>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- Step Content -->
                <div class="p-8">
                    
                    <!-- Step 1: Basic Information -->
                    <div x-show="currentStep === 1" x-transition>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.form.title') }}</label>
                                <input type="text" wire:model="title" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all" placeholder="{{ __('cases.form.title_placeholder') ?? 'Enter case title...' }}">
                                @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.form.reference') }}</label>
                                <input type="text" wire:model="reference" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all" placeholder="{{ __('cases.form.reference_placeholder') ?? 'Case Ref # (Auto-generated if empty)' }}">
                            </div>

                            <div class="relative" x-data="{ open: false }">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.form.client') }}</label>
                                
                                @if($isClientLocked)
                                    <div class="w-full bg-slate-100 border-slate-200 rounded-xl px-4 py-3 flex items-center justify-between group">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-xs uppercase">
                                                {{ substr($clientSearch, 0, 1) }}
                                            </div>
                                            <span class="text-sm font-bold text-primary">{{ $clientSearch }}</span>
                                        </div>
                                        <span class="material-symbols-outlined text-slate-400 text-sm">lock</span>
                                    </div>
                                @else
                                    <div class="relative">
                                        <input type="text" 
                                               wire:model.live.debounce.300ms="clientSearch" 
                                               @focus="open = true"
                                               class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all" 
                                               placeholder="{{ __('cases.form.client_search') ?? 'Search CRM clients...' }}">
                                        <span class="absolute inset-y-0 end-3 flex items-center text-slate-400">
                                            <span class="material-symbols-outlined text-lg">search</span>
                                        </span>
                                    </div>
                                    
                                    <div x-show="open && $wire.clientSearch.length > 0" 
                                         @click.away="open = false"
                                         class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                                        @foreach($this->clients as $client)
                                            <button type="button" 
                                                    wire:click="selectClient({{ $client->id }}, '{{ $client->name }}')"
                                                    @click="open = false"
                                                    class="w-full text-start px-4 py-3 hover:bg-slate-50 transition-colors flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-xs">
                                                    {{ substr($client->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-primary">{{ $client->name }}</div>
                                                    <div class="text-[10px] text-slate-500">{{ $client->cin ?? $client->rc }}</div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                                
                                @error('client_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror

                                <div class="mt-4 flex items-center gap-3">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="use_client_as_plaintiff" class="sr-only peer">
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                        <span class="ms-3 text-sm font-medium text-slate-600">{{ __('cases.form.use_as_plaintiff') ?? 'Use as Plaintiff' }}</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.form.court') }}</label>
                                <select wire:model="court_id" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all">
                                    <option value="">{{ __('cases.form.select_court') }}</option>
                                    @foreach($this->courts as $court)
                                        <option value="{{ $court->id }}">{{ $court->city }} - {{ $court->name }}</option>
                                    @endforeach
                                </select>
                                @error('court_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.form.status') }}</label>
                                <select wire:model="status" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all">
                                    <option value="draft">{{ __('cases.wizard.status_options.draft') }}</option>
                                    <option value="filed">{{ __('cases.wizard.status_options.filed') }}</option>
                                    <option value="in_progress">{{ __('cases.wizard.status_options.in_progress') }}</option>
                                    <option value="hearing">{{ __('cases.wizard.status_options.hearing') }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.form.priority') }}</label>
                                <select wire:model="priority" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all">
                                    <option value="low">{{ __('cases.priorities.low') }}</option>
                                    <option value="medium">{{ __('cases.priorities.medium') }}</option>
                                    <option value="high">{{ __('cases.priorities.high') }}</option>
                                    <option value="urgent">{{ __('cases.priorities.urgent') }}</option>
                                </select>
                            </div>

                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.form.description') }}</label>
                                <textarea wire:model="description" rows="4" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all" placeholder="{{ __('cases.form.description_placeholder') }}"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Procedural Parties -->
                    <div x-show="currentStep === 2" x-transition>
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-primary">{{ __('cases.wizard.parties_title') ?? 'Procedural Parties' }}</h3>
                            <button type="button" wire:click="addParty" class="flex items-center gap-2 bg-primary/5 text-primary px-4 py-2 rounded-lg text-sm font-bold hover:bg-primary/10 transition-colors">
                                <span class="material-symbols-outlined text-sm">add</span>
                                {{ __('cases.wizard.add_party') ?? 'Add Party' }}
                            </button>
                        </div>

                        <div class="space-y-4">
                            @foreach($parties as $index => $party)
                                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 relative group animate-fade-in">
                                    <button type="button" wire:click="removeParty({{ $index }})" class="absolute top-4 end-4 text-slate-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">{{ __('cases.wizard.role') }}</label>
                                            <select wire:model="parties.{{ $index }}.type" class="w-full bg-white border-slate-200 rounded-lg text-sm px-3 py-2 focus:ring-primary focus:border-primary">
                                                <option value="plaintiff">{{ __('cases.wizard.party_roles.plaintiff') }}</option>
                                                <option value="defendant">{{ __('cases.wizard.party_roles.defendant') }}</option>
                                                <option value="witness">{{ __('cases.wizard.party_roles.witness') }}</option>
                                                <option value="representative">{{ __('cases.wizard.party_roles.representative') }}</option>
                                            </select>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">{{ __('cases.wizard.full_name') }}</label>
                                            <input type="text" wire:model="parties.{{ $index }}.full_name" class="w-full bg-white border-slate-200 rounded-lg text-sm px-3 py-2 focus:ring-primary focus:border-primary">
                                            @error('parties.'.$index.'.full_name') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">{{ __('cases.wizard.id_type') }}</label>
                                            <select wire:model="parties.{{ $index }}.identity_type" class="w-full bg-white border-slate-200 rounded-lg text-sm px-3 py-2">
                                                <option value="cin">CIN</option>
                                                <option value="rc">RC</option>
                                                <option value="passport">Passport</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">{{ __('cases.wizard.id_number') }}</label>
                                            <input type="text" wire:model="parties.{{ $index }}.identity_number" class="w-full bg-white border-slate-200 rounded-lg text-sm px-3 py-2">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">{{ __('cases.wizard.profession') }}</label>
                                            <input type="text" wire:model="parties.{{ $index }}.profession" class="w-full bg-white border-slate-200 rounded-lg text-sm px-3 py-2">
                                        </div>
                                        <div class="md:col-span-3">
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">{{ __('cases.wizard.address') }}</label>
                                            <input type="text" wire:model="parties.{{ $index }}.address" class="w-full bg-white border-slate-200 rounded-lg text-sm px-3 py-2">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 3: Legal Claims -->
                    <div x-show="currentStep === 3" x-transition>
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-primary">{{ __('cases.wizard.claims_title') ?? 'Legal Claims' }}</h3>
                            <button type="button" wire:click="addClaim" class="flex items-center gap-2 bg-primary/5 text-primary px-4 py-2 rounded-lg text-sm font-bold hover:bg-primary/10 transition-colors">
                                <span class="material-symbols-outlined text-sm">add</span>
                                {{ __('cases.wizard.add_claim') ?? 'Add Claim' }}
                            </button>
                        </div>

                        <div class="space-y-4">
                            @foreach($claims as $index => $claim)
                                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 relative group animate-fade-in">
                                    <button type="button" wire:click="removeClaim({{ $index }})" class="absolute top-4 end-4 text-slate-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>

                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">{{ __('cases.wizard.category') }}</label>
                                            <select wire:model="claims.{{ $index }}.category" class="w-full bg-white border-slate-200 rounded-lg text-sm px-3 py-2 focus:ring-primary focus:border-primary">
                                                <option value="financial">{{ __('cases.wizard.claim_categories.financial') }}</option>
                                                <option value="procedural">{{ __('cases.wizard.claim_categories.procedural') }}</option>
                                                <option value="urgent">{{ __('cases.wizard.claim_categories.urgent') }}</option>
                                                <option value="compensation">{{ __('cases.wizard.claim_categories.compensation') }}</option>
                                                <option value="execution">{{ __('cases.wizard.claim_categories.execution') }}</option>
                                            </select>
                                        </div>
                                        <div class="md:col-span-3">
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">{{ __('cases.wizard.claim_content') }}</label>
                                            <textarea wire:model="claims.{{ $index }}.content" rows="2" class="w-full bg-white border-slate-200 rounded-lg text-sm px-3 py-2 focus:ring-primary focus:border-primary" placeholder="Enter claim details..."></textarea>
                                            @error('claims.'.$index.'.content') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 4: Legal Metadata -->
                    <div x-show="currentStep === 4" x-transition>
                        <h3 class="text-lg font-bold text-primary mb-6">{{ __('cases.wizard.metadata_title') ?? 'Legal Metadata' }}</h3>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.wizard.facts') }}</label>
                                <textarea wire:model="facts" rows="5" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all" placeholder="Narrate the facts of the case..."></textarea>
                                @error('facts') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.wizard.legal_basis') }}</label>
                                <textarea wire:model="legal_basis" rows="4" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all" placeholder="Mention laws, articles, and legal grounds..."></textarea>
                                @error('legal_basis') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.wizard.court_chamber') }}</label>
                                    <input type="text" wire:model="court_chamber" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">{{ __('cases.wizard.execution_ref') }}</label>
                                    <input type="text" wire:model="execution_reference" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary transition-all">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 5: Review -->
                    <div x-show="currentStep === 5" x-transition>
                        <h3 class="text-lg font-bold text-primary mb-6">{{ __('cases.wizard.review_title') ?? 'Review & Create' }}</h3>
                        
                        <div class="space-y-8">
                            <!-- Basic Info Summary -->
                            <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                                <div class="flex items-center gap-2 mb-4 text-primary">
                                    <span class="material-symbols-outlined text-lg">info</span>
                                    <h4 class="font-bold">{{ __('cases.wizard.basic_info') }}</h4>
                                </div>
                                <div class="grid grid-cols-2 gap-y-3 text-sm">
                                    <div class="text-slate-500">{{ __('cases.form.title') }}:</div><div class="font-bold text-primary">{{ $title }}</div>
                                    <div class="text-slate-500">{{ __('cases.form.client') }}:</div><div class="font-bold text-primary">{{ $clientSearch }}</div>
                                    <div class="text-slate-500">{{ __('cases.form.court') }}:</div><div class="font-bold text-primary">{{ $this->courts->find($court_id)->name ?? '---' }}</div>
                                    <div class="text-slate-500">{{ __('cases.form.status') }}:</div><div class="font-bold"><span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-200 text-slate-700 uppercase">{{ __('cases.wizard.status_options.' . $status) }}</span></div>
                                </div>
                            </div>

                            <!-- Parties Summary -->
                            <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                                <div class="flex items-center gap-2 mb-4 text-primary">
                                    <span class="material-symbols-outlined text-lg">groups</span>
                                    <h4 class="font-bold">{{ __('cases.wizard.parties_title') }} ({{ count($parties) }})</h4>
                                </div>
                                <div class="space-y-2">
                                    @foreach($parties as $party)
                                        <div class="flex justify-between items-center text-sm bg-white p-3 rounded-lg border border-slate-100">
                                            <span class="font-bold text-primary">{{ $party['full_name'] }}</span>
                                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-primary/10 text-primary uppercase font-bold">{{ __('cases.wizard.party_roles.' . $party['type']) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Navigation -->
                <div class="bg-slate-50 border-t border-slate-200 px-8 py-4 flex items-center justify-between">
                    <button type="button" 
                            wire:click="prevStep" 
                            x-show="currentStep > 1"
                            class="flex items-center gap-2 text-slate-600 font-bold hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-lg">arrow_back</span>
                        {{ __('cases.wizard.back') ?? 'Back' }}
                    </button>
                    <div x-show="currentStep === 1"></div> <!-- Spacer if back is hidden -->

                    <div class="flex items-center gap-3">
                        <button type="button" class="text-slate-400 hover:text-primary transition-colors text-sm font-bold">
                            {{ __('cases.wizard.save_draft') ?? 'Save Draft' }}
                        </button>
                        
                        @if($currentStep < 5)
                            <button type="button" 
                                    wire:click="nextStep"
                                    class="bg-primary text-white px-8 py-2.5 rounded-xl font-bold shadow-soft hover:scale-[1.02] transition-all active:scale-95 flex items-center gap-2">
                                {{ __('cases.wizard.next') ?? 'Continue' }}
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </button>
                        @else
                            <button type="button" 
                                    wire:click="save"
                                    class="bg-emerald-600 text-white px-8 py-2.5 rounded-xl font-bold shadow-soft hover:scale-[1.02] transition-all active:scale-95 flex items-center gap-2">
                                {{ __('cases.wizard.create') ?? 'Create Legal Case' }}
                                <span class="material-symbols-outlined text-lg">check_circle</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Summary (Sticky) -->
        <aside class="hidden lg:block w-80 flex-shrink-0">
            <div class="sticky top-24 space-y-6">
                <div class="bg-white rounded-2xl shadow-soft border border-slate-200 p-6">
                    <h3 class="text-sm font-black text-slate-400 uppercase mb-4 tracking-widest">{{ __('cases.wizard.summary_sidebar') ?? 'Live Summary' }}</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('cases.form.title') }}</div>
                            <div class="text-sm font-bold text-primary truncate">{{ $title ?: '---' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('cases.form.client') }}</div>
                            <div class="text-sm font-bold text-primary">{{ $clientSearch ?: '---' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('cases.form.court') }}</div>
                            <div class="text-sm font-bold text-primary">{{ $this->courts->find($court_id)->name ?? '---' }}</div>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                            <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('cases.wizard.parties_title') }}</div>
                            <div class="text-sm font-bold text-primary">{{ count($parties) }}</div>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('cases.wizard.claims_title') }}</div>
                            <div class="text-sm font-bold text-primary">{{ count($claims) }}</div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <div class="flex items-center gap-3 p-4 bg-emerald-50 text-emerald-700 rounded-xl">
                            <span class="material-symbols-outlined">security</span>
                            <div class="text-[10px] font-bold leading-tight">Tenant Isolation Active: All data is secure.</div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

    </div>
</div>
