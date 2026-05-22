<div class="space-y-6">
    <!-- Header with Add Button -->
    <div class="flex items-center justify-between mb-2">
        <div>
            <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ __('cases.tabs.parties') }}</h3>
            <p class="text-[10px] text-slate-400 font-bold uppercase">{{ __('cases.placeholders.parties.description') }}</p>
        </div>
        <button wire:click="openAddModal" class="flex items-center gap-2 bg-[#1A2B4B] text-white px-4 py-2 rounded-xl font-bold text-xs hover:bg-opacity-90 transition-all shadow-sm">
            <span class="material-symbols-outlined text-sm">person_add</span>
            {{ __('cases.wizard.add_party') }}
        </button>
    </div>

    <!-- Parties Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @php
            $roles = [
                'plaintiff' => ['icon' => 'person_check', 'color' => 'emerald', 'label' => __('cases.wizard.party_roles.plaintiff')],
                'defendant' => ['icon' => 'person_alert', 'color' => 'amber', 'label' => __('cases.wizard.party_roles.defendant')],
                'witness' => ['icon' => 'visibility', 'color' => 'blue', 'label' => __('cases.wizard.party_roles.witness')],
                'representative' => ['icon' => 'shield_person', 'color' => 'slate', 'label' => __('cases.wizard.party_roles.representative')],
            ];
        @endphp

        @foreach($roles as $roleKey => $roleInfo)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col h-full">
                <div class="p-4 border-b border-slate-50 flex items-center justify-between bg-{{ $roleInfo['color'] }}-50/30">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-{{ $roleInfo['color'] }}-100 text-{{ $roleInfo['color'] }}-600 flex items-center justify-center">
                            <span class="material-symbols-outlined text-sm">{{ $roleInfo['icon'] }}</span>
                        </div>
                        <h4 class="text-[11px] font-black text-{{ $roleInfo['color'] }}-900 uppercase tracking-widest">{{ $roleInfo['label'] }}</h4>
                    </div>
                    <span class="px-2 py-0.5 bg-{{ $roleInfo['color'] }}-100 text-{{ $roleInfo['color'] }}-700 rounded-lg text-[10px] font-black">
                        {{ isset($parties[$roleKey]) ? $parties[$roleKey]->count() : 0 }}
                    </span>
                </div>

                <div class="p-4 space-y-3 flex-1 overflow-y-auto">
                    @if(isset($parties[$roleKey]) && $parties[$roleKey]->count() > 0)
                        @foreach($parties[$roleKey] as $party)
                            <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-between group hover:bg-white hover:border-{{ $roleInfo['color'] }}-200 hover:shadow-sm transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-white border border-slate-100 flex items-center justify-center text-{{ $roleInfo['color'] }}-600 font-bold text-sm">
                                        {{ strtoupper(substr($party->full_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-black text-[#1A2B4B]">{{ $party->full_name }}</div>
                                        <div class="text-[10px] text-slate-400 font-medium">
                                            @if($party->identity_number)
                                                {{ strtoupper($party->identity_type) }}: {{ $party->identity_number }} •
                                            @endif
                                            {{ $party->phone ?? $party->email ?? __('hearings.na') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="editParty('{{ $party->id }}')" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-primary hover:border-primary flex items-center justify-center transition-all">
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                    </button>
                                    <button onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" wire:click="deleteParty('{{ $party->id }}')" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-red-500 hover:border-red-500 flex items-center justify-center transition-all">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="py-12 flex flex-col items-center justify-center text-slate-300">
                            <span class="material-symbols-outlined text-3xl mb-2">{{ $roleInfo['icon'] }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-widest">{{ __('cases.activities.no_activities') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Add/Edit Modal -->
    <div x-data="{ open: @entangle('showModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-[#1A2B4B]/60 backdrop-blur-md">
        <div class="bg-white rounded-3xl w-full max-w-2xl shadow-2xl overflow-hidden flex flex-col animate-in fade-in zoom-in duration-300" @click.away="open = false">
            <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined">{{ $editingPartyId ? 'edit' : 'person_add' }}</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-[#1A2B4B] uppercase tracking-wider">{{ $editingPartyId ? __('cases.edit_case_title') : __('cases.wizard.add_party') }}</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">{{ __('cases.wizard.basic_info') }}</p>
                    </div>
                </div>
                <button @click="open = false" class="text-slate-400 hover:text-red-500 transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form wire:submit.prevent="save" class="p-8 space-y-6">
                <!-- Client Search -->
                <div class="relative">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1 block">{{ __('cases.form.client_search') }}</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 start-4 flex items-center text-slate-400">
                            <span class="material-symbols-outlined text-sm">search</span>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="searchClient" class="w-full bg-slate-50 border border-slate-100 rounded-2xl ps-11 pe-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="{{ __('cases.form.client_search') }}">
                    </div>
                    
                    @if(!empty($clientResults))
                        <div class="absolute z-10 w-full mt-2 bg-white border border-slate-100 rounded-2xl shadow-xl overflow-hidden">
                            @foreach($clientResults as $client)
                                <button type="button" wire:click="selectClient({{ $client->id }})" class="w-full p-4 flex items-center gap-3 hover:bg-slate-50 transition-all text-start border-b border-slate-50 last:border-0">
                                    <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-black">
                                        {{ $client->initials() }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-[#1A2B4B]">{{ $client->name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $client->email }}</div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Role -->
                    <div>
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1 block">{{ __('cases.wizard.role') }}</label>
                        <select wire:model="type" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 transition-all">
                            <option value="plaintiff">{{ __('cases.wizard.party_roles.plaintiff') }}</option>
                            <option value="defendant">{{ __('cases.wizard.party_roles.defendant') }}</option>
                            <option value="witness">{{ __('cases.wizard.party_roles.witness') }}</option>
                            <option value="representative">{{ __('cases.wizard.party_roles.representative') }}</option>
                        </select>
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1 block">{{ __('cases.wizard.full_name') }}</label>
                        <input type="text" wire:model="full_name" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="John Doe">
                        @error('full_name') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>

                    <!-- ID Type -->
                    <div>
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1 block">{{ __('cases.wizard.id_type') }}</label>
                        <select wire:model="identity_type" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 transition-all">
                            <option value="cin">CIN</option>
                            <option value="passport">Passport</option>
                            <option value="ice">ICE</option>
                            <option value="rc">RC</option>
                            <option value="if">IF</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- ID Number -->
                    <div>
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1 block">{{ __('cases.wizard.id_number') }}</label>
                        <input type="text" wire:model="identity_number" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="ID Number">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1 block">{{ __('clients.phone') }}</label>
                        <input type="text" wire:model="phone" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="+212...">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1 block">{{ __('clients.email') }}</label>
                        <input type="email" wire:model="email" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="email@example.com">
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1 block">{{ __('cases.wizard.address') }}</label>
                    <textarea wire:model="address" rows="2" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Full Address..."></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" @click="open = false" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-200 transition-all">
                        {{ __('cases.form.cancel') }}
                    </button>
                    <button type="submit" class="px-8 py-3 bg-[#1A2B4B] text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:shadow-lg transition-all flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">save</span>
                        {{ $editingPartyId ? __('cases.form.save_changes') : __('cases.wizard.add_party') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
