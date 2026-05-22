<div>
    <div class="max-w-5xl mx-auto">
        <!-- Error Handling -->
        @if (session()->has('error'))
            <div style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                <span class="material-symbols-outlined">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Success Handling -->
        @if (session()->has('success'))
            <div style="background: #ECFDF5; border: 1px solid #6EE7B7; color: #065F46; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                <span class="material-symbols-outlined">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Step Indicators -->
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 4rem;">
            @foreach([1, 2, 3, 4] as $i)
                <div style="display: flex; align-items: center; gap: 0.75rem; flex: 1;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <div style="width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; transition: all 0.4s; cursor: pointer;"
                         wire:click="$set('step', {{ $i }})"
                         style="{{ $step >= $i ? 'background: #1A2B4B; color: white;' : 'background: #E2E8F0; color: #94A3B8;' }}">
                        @if($step > $i)
                            <span class="material-symbols-outlined text-sm">done</span>
                        @else
                            <span>{{ $i }}</span>
                        @endif
                    </div>
                    @if($i < 4)
                    <div style="flex: 1; height: 2px; border-radius: 1px; transition: all 0.4s; {{ $step > $i ? 'background: #1A2B4B' : ($step == $i ? 'background: #CBD5E1' : 'background: #E2E8F0') }}"></div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Wizard Content Card -->
        <div class="relative">
            <!-- Variables Explorer Trigger -->
            <button wire:click="$toggle('showExplorer')" 
                    class="absolute -top-12 right-0 flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 shadow-sm transition-all z-10">
                <span class="material-symbols-outlined text-primary">{{ $showExplorer ? 'close' : 'data_exploration' }}</span>
                {{ $showExplorer ? 'إغلاق المستكشف' : 'مستكشف المتغيرات' }}
            </button>

            @if($showExplorer)
                <div class="absolute top-0 right-0 w-full md:w-96 h-[600px] z-50 animate-in slide-in-from-right duration-300">
                    @livewire('document-variables-explorer')
                </div>
            @endif

            <div style="background: white; border: 1px solid #E2E8F0; border-radius: 24px; padding: 2.5rem; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
            
            <!-- Step 1: Select Case -->
            @if($step === 1)
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <h3 style="font-size: 20px; font-weight: 700; color: #1A2B4B; font-family: 'Manrope', sans-serif;">1. {{ __('documents.generate.select_case') ?? 'Select Case' }}</h3>
                    <div style="position: relative; width: 300px;">
                        <span class="material-symbols-outlined" style="position: absolute; top: 50%; transform: translateY(-50%); font-size: 18px; color: #94A3B8; {{ app()->getLocale() == 'ar' ? 'right: 12px;' : 'left: 12px;' }}">search</span>
                        <input type="text" wire:model.live="searchCase" placeholder="{{ __('common.search') }}" 
                               style="width: 100%; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 13px; outline: none; transition: border-color 0.2s; {{ app()->getLocale() == 'ar' ? 'padding: 0.6rem 2.5rem 0.6rem 1rem; text-align: right;' : 'padding: 0.6rem 1rem 0.6rem 2.5rem;' }}"
                               onfocus="this.style.borderColor='#1A2B4B'">
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 1rem; max-height: 500px; overflow-y: auto;" class="{{ app()->getLocale() == 'ar' ? 'pl-2' : 'pr-2' }}">
                    @foreach($cases as $case)
                    <div wire:click="setCase('{{ $case->id }}', '{{ $case->title }}')" 
                         style="cursor: pointer; padding: 1.25rem 1.5rem; border-radius: 16px; border: 2px solid #F1F5F9; background: #F8FAFC; transition: all 0.3s; display: flex; align-items: center; justify-content: space-between; {{ $case_id == $case->id ? 'border-color: #1A2B4B; background: white; transform: translateX(' . (app()->getLocale() == 'ar' ? '-4px' : '4px') . ')' : '' }} {{ app()->getLocale() == 'ar' ? 'flex-direction: row-reverse; text-align: right;' : '' }}">
                        <div style="display: flex; align-items: center; gap: 1.25rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <div style="width: 44px; height: 44px; background: white; border: 1px solid #E2E8F0; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1A2B4B; {{ $case_id == $case->id ? 'background: #1A2B4B; color: white;' : '' }}">
                                <span class="material-symbols-outlined">gavel</span>
                            </div>
                            <div>
                                <div style="font-weight: 700; font-size: 15px; color: #1A2B4B;">{{ $case->title }}</div>
                                <div style="font-size: 13px; color: #64748B;">{{ __('clients.title') ?? 'Client' }}: <span style="font-weight: 600;">{{ $case->client->name }}</span></div>
                            </div>
                        </div>
                        <div style="{{ app()->getLocale() == 'ar' ? 'text-align: left;' : 'text-align: right;' }}">
                            <div style="font-size: 11px; font-weight: 800; color: #94A3B8; letter-spacing: 0.05em;">#{{ $case->case_number }}</div>
                            <div style="font-size: 10px; color: #CBD5E1; margin-top: 2px;">{{ $case->created_at->format('d/m/Y') }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Step 2: Select Template -->
            @if($step === 2)
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <h3 style="font-size: 20px; font-weight: 700; color: #1A2B4B; font-family: 'Manrope', sans-serif;">2. {{ __('documents.generate.template') ?? 'Select Template' }}</h3>
                    <div style="position: relative; width: 300px;">
                        <span class="material-symbols-outlined" style="position: absolute; top: 50%; transform: translateY(-50%); font-size: 18px; color: #94A3B8; {{ app()->getLocale() == 'ar' ? 'right: 12px;' : 'left: 12px;' }}">search</span>
                        <input type="text" wire:model.live="searchTemplate" placeholder="{{ __('documents.templates.search_placeholder') ?? 'Search templates...' }}" 
                               style="width: 100%; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 13px; outline: none; transition: border-color 0.2s; {{ app()->getLocale() == 'ar' ? 'padding: 0.6rem 2.5rem 0.6rem 1rem; text-align: right;' : 'padding: 0.6rem 1rem 0.6rem 2.5rem;' }}"
                               onfocus="this.style.borderColor='#1A2B4B'">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; max-height: 500px; overflow-y: auto; {{ app()->getLocale() == 'ar' ? 'padding-left: 0.5rem;' : 'padding-right: 0.5rem;' }}">
                    @foreach($templates as $tpl)
                    <div wire:click="setTemplate('{{ $tpl->id }}', '{{ $tpl->name }}')" 
                         style="cursor: pointer; padding: 1.5rem; border-radius: 16px; border: 2px solid #F1F5F9; background: #F8FAFC; transition: all 0.3s; display: flex; align-items: flex-start; gap: 1rem; {{ $template_id == $tpl->id ? 'border-color: #1A2B4B; background: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(26,43,75,0.05)' : '' }} {{ app()->getLocale() == 'ar' ? 'flex-direction: row-reverse; text-align: right;' : '' }}">
                        <div style="width: 44px; height: 44px; background: white; border: 1px solid #E2E8F0; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #1A2B4B; flex-shrink: 0; {{ $template_id == $tpl->id ? 'background: #1A2B4B; color: white; border-color: #1A2B4B' : '' }}">
                            <span class="material-symbols-outlined">description</span>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; font-size: 15px; color: #1A2B4B; margin-bottom: 0.25rem;">{{ $tpl->name }}</div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                <span style="font-size: 10px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; background: #E2E8F0; padding: 2px 6px; border-radius: 4px;">{{ $tpl->category }}</span>
                                <span style="font-size: 10px; color: #94A3B8;">v{{ $tpl->version ?? 1 }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Step 3: Preview -->
            @if($step === 3)
            <div style="{{ app()->getLocale() == 'ar' ? 'text-align: right;' : '' }}">
                <h3 style="font-size: 20px; font-weight: 700; color: #1A2B4B; font-family: 'Manrope', sans-serif; margin-bottom: 2rem;">3. {{ __('documents.generate.preview') }}</h3>
                
                <div style="display: flex; gap: 2rem; align-items: flex-start;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <!-- Variables Sidebar -->
                    <div style="width: 300px; flex-shrink: 0; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 16px; padding: 1.5rem;" @if($ai_generation_id) wire:poll.2s="pollAIGeneration" @endif>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <h4 style="font-size: 13px; font-weight: 800; color: #1A2B4B; display: flex; align-items: center; gap: 0.5rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                <span class="material-symbols-outlined text-sm">data_object</span>
                                {{ __('documents.generate.available_variables') }}
                            </h4>
                            
                            @php
                                $hasMissingEditable = false;
                                foreach($variable_statuses as $status) {
                                    if($status['is_missing'] && $status['is_editable']) {
                                        $hasMissingEditable = true;
                                        break;
                                    }
                                }
                            @endphp

                            @if($hasMissingEditable)
                                <button type="button" wire:click="suggestMissingInformation" 
                                        style="background: #E0E7FF; color: #4338CA; border: none; border-radius: 6px; padding: 4px 8px; font-size: 10px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 4px; transition: all 0.2s;"
                                        {{ in_array($ai_status, ['pending', 'processing']) ? 'disabled' : '' }}>
                                    @if(in_array($ai_status, ['pending', 'processing']))
                                        <span class="material-symbols-outlined" style="font-size: 12px; animation: spin 1s linear infinite;">sync</span>
                                        {{ __('common.generating') ?? 'AI is generating suggestions...' }}
                                    @else
                                        <span class="material-symbols-outlined" style="font-size: 12px;">auto_awesome</span>
                                        {{ __('documents.ai_suggest') ?? 'AI Autofill' }}
                                    @endif
                                </button>
                                
                                <style>
                                    @keyframes spin { 100% { transform: rotate(360deg); } }
                                </style>
                            @endif
                        </div>
                        
                        @if($ai_error)
                            <div style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; font-size: 11px;">
                                <div style="font-weight: 700; margin-bottom: 4px;">AI generation failed. Please try again.</div>
                                <div style="color: #DC2626; margin-bottom: 8px;">{{ $ai_error }}</div>
                                <button type="button" wire:click="retryAIGeneration" style="background: white; border: 1px solid #FCA5A5; color: #991B1B; padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                    <span class="material-symbols-outlined" style="font-size: 12px;">refresh</span>
                                    Retry AI Suggestion
                                </button>
                            </div>
                        @endif

                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            @forelse($variable_statuses as $varKey => $status)
                                <div style="background: white; border: 1px solid {{ $status['is_missing'] ? '#FECACA' : '#E2E8F0' }}; border-radius: 10px; padding: 1rem; {{ app()->getLocale() == 'ar' ? 'text-align: right;' : 'text-align: left;' }}">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                        <div style="font-size: 13px; font-weight: 800; color: {{ in_array($varKey, $ignored_variables) ? '#94A3B8' : '#1A2B4B' }}; text-decoration: {{ in_array($varKey, $ignored_variables) ? 'line-through' : 'none' }};">{{ $status['label'] }}</div>
                                        @if($status['is_missing'])
                                            <span style="color: #DC2626; font-size: 16px;" class="material-symbols-outlined">cancel</span>
                                        @else
                                            <span style="color: #16A34A; font-size: 16px;" class="material-symbols-outlined">check_circle</span>
                                        @endif
                                    </div>
                                    <div style="font-family: monospace; font-size: 10px; color: #64748B;">@{{ {{ $varKey }} }}</div>
                                    
                                    @if($status['is_missing'])
                                        @if($status['is_editable'])
                                            <div style="margin-top: 12px; display: flex; gap: 8px; flex-direction: column;">
                                                <input type="text" wire:model="quick_edit_data.{{ $varKey }}" placeholder="{{ __('common.enter_value') ?? 'Enter value...' }}" style="width: 100%; padding: 6px 10px; font-size: 12px; border: 1px solid #E2E8F0; border-radius: 6px; outline: none; transition: border-color 0.2s; {{ app()->getLocale() == 'ar' ? 'text-align: right;' : '' }}" onfocus="this.style.borderColor='#1A2B4B'">
                                                
                                                @if(isset($ai_confidences[$varKey]) && $ai_confidences[$varKey] > 0)
                                                    <div style="font-size: 10px; font-weight: 700; color: #059669; display: flex; align-items: center; gap: 4px; background: #ECFDF5; padding: 2px 6px; border-radius: 4px; align-self: flex-start;">
                                                        <span class="material-symbols-outlined" style="font-size: 10px;">verified</span>
                                                        Confidence: {{ $ai_confidences[$varKey] }}%
                                                    </div>
                                                @endif

                                                <div style="display: flex; align-items: center; justify-content: space-between;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                                    <button wire:click="confirmUpdate('{{ $varKey }}')" style="background: #1A2B4B; color: white; border: none; border-radius: 6px; padding: 6px 12px; font-size: 12px; font-weight: 700; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center; gap: 4px;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                                        <span class="material-symbols-outlined" style="font-size: 14px;">save</span>
                                                        {{ __('common.save') ?? 'Save' }}
                                                    </button>

                                                    <button type="button" wire:click="toggleIgnoreVariable('{{ $varKey }}')" style="font-size: 10px; color: {{ in_array($varKey, $ignored_variables) ? '#16A34A' : '#64748B' }}; background: none; border: none; padding: 0; cursor: pointer; display: flex; align-items: center; gap: 2px;">
                                                        <span class="material-symbols-outlined" style="font-size: 12px;">{{ in_array($varKey, $ignored_variables) ? 'visibility' : 'visibility_off' }}</span>
                                                        {{ in_array($varKey, $ignored_variables) ? (app()->getLocale() == 'ar' ? 'استعادة' : 'Restore') : (app()->getLocale() == 'ar' ? 'إزالة من المستند' : 'Remove from Doc') }}
                                                    </button>
                                                </div>
                                            </div>
                                        @else
                                            <div style="margin-top: 12px; padding-top: 8px; border-top: 1px dashed #E2E8F0; display: flex; align-items: center; justify-content: space-between;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                                <a href="/{{ app()->getLocale() }}/cases/{{ $case_id }}/edit" target="_blank" style="font-size: 11px; font-weight: 800; color: #2563EB; text-decoration: none; display: flex; align-items: center; gap: 4px;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                                    {{ __('documents.complete_missing_info') }}
                                                    <span class="material-symbols-outlined" style="font-size: 14px;">open_in_new</span>
                                                </a>

                                                <button type="button" wire:click="toggleIgnoreVariable('{{ $varKey }}')" style="font-size: 10px; color: {{ in_array($varKey, $ignored_variables) ? '#16A34A' : '#64748B' }}; background: none; border: none; padding: 0; cursor: pointer; display: flex; align-items: center; gap: 2px;">
                                                    <span class="material-symbols-outlined" style="font-size: 12px;">{{ in_array($varKey, $ignored_variables) ? 'visibility' : 'visibility_off' }}</span>
                                                    {{ in_array($varKey, $ignored_variables) ? (app()->getLocale() == 'ar' ? 'استعادة' : 'Restore') : (app()->getLocale() == 'ar' ? 'إزالة من المستند' : 'Remove from Doc') }}
                                                </button>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @empty
                                <div style="font-size: 12px; color: #94A3B8;">{{ __('common.no_data') ?? 'No variables found.' }}</div>
                            @endforelse
                        </div>

                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #E2E8F0;">
                            <div style="font-size: 11px; color: #64748B; line-height: 1.5;">
                                <strong style="color: #1A2B4B;">{{ __('common.note') }}:</strong> {{ __('documents.generate.note_variables_extracted') }}
                            </div>
                        </div>
                    </div>

                    <!-- HTML Preview Pane -->
                    <div style="flex: 1; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; background: white;">
                        <div style="background: #F1F5F9; padding: 0.75rem 1.5rem; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <span style="font-size: 12px; font-weight: 700; color: #475569;">{{ $template_name }}</span>
                            <span style="font-size: 10px; font-weight: 800; color: #94A3B8; letter-spacing: 0.05em;">{{ __('documents.generate.live_preview') }}</span>
                        </div>
                        <div style="padding: 2rem; max-height: 500px; overflow-y: auto; font-size: 14px; line-height: 1.6; color: #334155;" class="prose max-w-none">
                            {!! $preview_content !!}
                        </div>
                    </div>
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1.25rem; background: #FFF9EB; padding: 1.5rem; border-radius: 16px; border: 1px solid #FED488;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <div style="width: 40px; height: 40px; background: #FED488; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #785A1A; flex-shrink: 0;">
                        <span class="material-symbols-outlined">lightbulb</span>
                    </div>
                    <div style="font-size: 14px; color: #785A1A; line-height: 1.6;">
                        <strong style="display: block; margin-bottom: 0.25rem;">{{ __('common.note') }}</strong>
                        {{ __('documents.generate.disclaimer') }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Step 4: Generate & History -->
            @if($step === 4)
            <div style="{{ app()->getLocale() == 'ar' ? 'text-align: right;' : '' }}">
                <div style="display: flex; align-items: center; justify-content: center; flex-direction: column; padding: 3rem 0; text-align: center;">
                    <div style="width: 80px; height: 80px; background: #DCFCE7; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #166534; margin-bottom: 1.5rem;">
                        <span class="material-symbols-outlined" style="font-size: 40px;">task_alt</span>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 800; color: #1A2B4B; margin-bottom: 0.5rem; font-family: 'Manrope', sans-serif;">{{ __('documents.generated_success') }}</h3>
                    <p style="color: #64748B; font-size: 15px; max-w-md mx-auto">{{ __('documents.generate.generated_success_desc') }}</p>
                </div>
                
                <h4 style="font-size: 16px; font-weight: 700; color: #1A2B4B; margin-bottom: 1rem; border-bottom: 1px solid #E2E8F0; padding-bottom: 0.5rem;">{{ __('documents.generate.history') }}</h4>
                
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @forelse($document_history as $doc)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem 1.5rem; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <div style="display: flex; align-items: center; gap: 1rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <div style="width: 40px; height: 40px; background: white; border: 1px solid #E2E8F0; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #2E7D32;">
                                <span class="material-symbols-outlined">picture_as_pdf</span>
                            </div>
                            <div>
                                <div style="font-weight: 700; font-size: 14px; color: #1A2B4B;">{{ $doc->name }}</div>
                                <div style="font-size: 12px; color: #64748B; display: flex; align-items: center; gap: 0.5rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                    <span>{{ __('documents.generate.generated_by') }} {{ $doc->uploader->name ?? __('common.system') }}</span>
                                    <span>&bull;</span>
                                    <span>{{ __('documents.generate.template_v') }}{{ $doc->template_version ?? 1 }}</span>
                                </div>
                            </div>
                        </div>
                        <div style="text-align: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }};">
                            <div style="font-size: 12px; font-weight: 600; color: #475569;">{{ $doc->created_at->format('M d, Y h:i A') }}</div>
                            <a href="/{{ app()->getLocale() }}/documents/{{ $doc->id }}/download" style="font-size: 12px; font-weight: 700; color: #2563EB; text-decoration: none; display: inline-block; margin-top: 4px;">{{ __('documents.generate.download_pdf') }}</a>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 2rem; color: #94A3B8; font-size: 14px;">{{ __('documents.generate.no_history') }}</div>
                    @endforelse
                </div>
            </div>
            @endif

            <!-- Form Footer Buttons -->
            @if($step < 4)
            <div style="display: flex; justify-content: space-between; margin-top: 4rem; padding-top: 2rem; border-top: 1px solid #F1F5F9;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                @if($step > 1)
                <button type="button" wire:click="prevStep"
                        style="padding: 0.75rem 2rem; border-radius: 12px; border: 1px solid #E2E8F0; background: white; color: #1A2B4B; font-weight: 700; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='#F8FAFC'"
                        onmouseout="this.style.background='white'">
                    {{ __('common.previous') }}
                </button>
                @else
                <div style="flex: 1;"></div>
                @endif
                
                @if($step < 3)
                <button type="button" wire:click="nextStep"
                        style="padding: 0.75rem 2.5rem; border-radius: 12px; border: none; font-weight: 700; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem; {{ ($step === 1 && empty($case_id)) || ($step === 2 && empty($template_id)) ? 'background: #E2E8F0; color: #94A3B8; cursor: not-allowed;' : 'background: #1A2B4B; color: white; cursor: pointer;' }}"
                        class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}"
                        {{ ($step === 1 && empty($case_id)) || ($step === 2 && empty($template_id)) ? 'disabled' : '' }}>
                    {{ __('common.next') }}
                    <span class="material-symbols-outlined text-sm" style="{{ app()->getLocale() == 'ar' ? 'transform: rotate(180deg)' : '' }}">arrow_forward</span>
                </button>
                @endif
                
                @if($step === 3)
                <button type="button" wire:click="generate" 
                        wire:loading.attr="disabled"
                        style="padding: 0.75rem 3rem; border-radius: 12px; border: none; background: #2E7D32; color: white; font-weight: 800; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 4px 12px rgba(46,125,50,0.2);"
                        onmouseover="this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.transform='translateY(0)'"
                        class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <span wire:loading wire:target="generate" class="material-symbols-outlined animate-spin" style="font-size: 20px;">sync</span>
                    <span wire:loading.remove wire:target="generate" class="material-symbols-outlined">auto_fix_high</span>
                    <span wire:loading wire:target="generate">{{ __('common.processing') ?? 'Processing...' }}</span>
                    <span wire:loading.remove wire:target="generate">{{ __('documents.generate.submit') }}</span>
                </button>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Quick Edit Confirmation Modal -->
    @if($confirming_var)
    <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.5); z-index: 50; display: flex; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 450px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); {{ app()->getLocale() == 'ar' ? 'text-align: right;' : 'text-align: left;' }}">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                <div style="width: 48px; height: 48px; background: #FEF3C7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #D97706;">
                    <span class="material-symbols-outlined" style="font-size: 24px;">warning</span>
                </div>
                <h3 style="font-size: 20px; font-weight: 800; color: #1A2B4B; font-family: 'Manrope', sans-serif;">{{ __('common.confirm_update') ?? 'Confirm Update' }}</h3>
            </div>
            
            <p style="font-size: 15px; color: #475569; margin-bottom: 2rem; line-height: 1.6;">
                {{ __('documents.generate.confirm_update_desc', ['field' => $variable_statuses[$confirming_var]['label'] ?? $confirming_var]) }}
            </p>
            
            <div style="display: flex; gap: 1rem; justify-content: flex-end;" class="{{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                <button wire:click="cancelUpdate" style="padding: 0.75rem 1.5rem; border: 1px solid #E2E8F0; background: white; border-radius: 10px; font-weight: 700; cursor: pointer; color: #475569; transition: background 0.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='white'">{{ __('common.cancel') ?? 'Cancel' }}</button>
                <button wire:click="saveMissingVariable" style="padding: 0.75rem 2rem; background: #2E7D32; color: white; border: none; border-radius: 10px; font-weight: 800; cursor: pointer; box-shadow: 0 4px 12px rgba(46,125,50,0.2); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">{{ __('common.confirm') ?? 'Confirm' }}</button>
            </div>
        </div>
    </div>
    @endif
</div>
