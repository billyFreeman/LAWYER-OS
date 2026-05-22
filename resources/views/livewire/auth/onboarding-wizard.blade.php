<div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-inter"
     dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

    <div class="sm:mx-auto sm:w-full sm:max-w-3xl">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-600 text-white mb-4 shadow-sm">
                <span class="material-symbols-outlined text-2xl">account_balance</span>
            </div>
            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">
                {{ __('onboarding.title') }}
            </h2>
            <p class="mt-2 text-sm text-slate-500 max-w-lg mx-auto">
                {{ __('onboarding.subtitle') }}
            </p>
        </div>
    </div>

    <div class="mt-4 sm:mx-auto sm:w-full sm:max-w-4xl">
        <div class="bg-white py-8 px-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-2xl sm:px-12 border border-slate-200/60">

            <!-- Clean Stepper -->
            <div class="mb-10 mt-2">
                <div class="relative flex justify-between items-center px-2">
                    <!-- Track -->
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-slate-100 rounded-full"></div>
                    <!-- Progress -->
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-indigo-600 rounded-full transition-all duration-500 ease-in-out"
                         style="width: {{ (($step - 1) / 4) * 100 }}%">
                    </div>

                    @foreach([1, 2, 3, 4, 5] as $s)
                        <div class="relative z-10 flex flex-col items-center group">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold transition-all duration-300
                                {{ $step === $s 
                                    ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20 ring-4 ring-white' 
                                    : ($step > $s 
                                        ? 'bg-indigo-600 text-white ring-4 ring-white' 
                                        : 'bg-white text-slate-400 border border-slate-200 ring-4 ring-white') 
                                }}">
                                
                                @if($step > $s)
                                    <span class="material-symbols-outlined text-[18px]">check</span>
                                @else
                                    {{ $s }}
                                @endif
                            </div>
                            <span class="absolute -bottom-6 text-[11px] font-semibold uppercase tracking-wider whitespace-nowrap
                                {{ $step >= $s ? 'text-indigo-600' : 'text-slate-400' }}">
                                {{ __('onboarding.step_names.' . $s) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- FORM -->
            <form wire:submit.prevent="handleSubmit" class="space-y-6 pt-4">

                {{-- STEP 1 --}}
                @if($step === 1)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                        <div class="md:col-span-2">
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.firm_name') }}</label>
                            <input wire:model="firm_name" type="text" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('firm_name') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.legal_name') }}</label>
                            <input wire:model="legal_name" type="text" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('legal_name') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.city') }}</label>
                            <input wire:model="city" type="text" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('city') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.firm_phone') }}</label>
                            <input wire:model="firm_phone" type="text" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('firm_phone') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.firm_email') }}</label>
                            <input wire:model="firm_email" type="email" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('firm_email') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                @endif

                {{-- STEP 2 --}}
                @if($step === 2)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                        <div class="md:col-span-2">
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.full_name') }}</label>
                            <input wire:model="full_name" type="text" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('full_name') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.bar_number') }}</label>
                            <input wire:model="bar_number" type="text" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('bar_number') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.professional_phone') }}</label>
                            <input wire:model="professional_phone" type="text" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('professional_phone') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2 pt-4 mt-2 border-t border-slate-100">
                            <div class="flex items-center text-slate-800 font-semibold text-sm mb-4">
                                <span class="material-symbols-outlined text-[18px] mr-1.5 text-indigo-600">lock</span> Login Credentials
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.email_credentials') }}</label>
                            <input wire:model="email" type="email" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('email') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.password') }}</label>
                            <input wire:model="password" type="password" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                            @error('password') <span class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">{{ __('onboarding.password_confirmation') }}</label>
                            <input wire:model="password_confirmation" type="password" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                        </div>
                    </div>
                @endif

                {{-- STEP 3 --}}
                @if($step === 3)
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-3">{{ __('onboarding.expected_team_size') }}</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach(['solo', '2-5', '5-10', '10+'] as $size)
                                    <label class="relative flex cursor-pointer rounded-lg border bg-white p-3 shadow-sm hover:border-slate-300 transition-all 
                                        {{ $expected_team_size === $size ? 'border-indigo-600 ring-1 ring-indigo-600 bg-indigo-50/30' : 'border-slate-200' }}">
                                        <input type="radio" wire:model="expected_team_size" value="{{ $size }}" class="sr-only">
                                        <div class="flex items-center justify-between w-full">
                                            <span class="text-sm font-medium {{ $expected_team_size === $size ? 'text-indigo-900' : 'text-slate-700' }}">{{ $size }}</span>
                                            @if($expected_team_size === $size)
                                                <span class="material-symbols-outlined text-[18px] text-indigo-600">check_circle</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-2">
                            <label class="block text-[13px] font-semibold text-slate-700 mb-3">{{ __('onboarding.practice_areas') }}</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach(\App\Onboarding\Enums\PracticeArea::cases() as $area)
                                    <label class="relative flex items-center p-3 cursor-pointer rounded-lg border transition-all 
                                        {{ in_array($area->value, $practice_areas) ? 'border-indigo-600 bg-indigo-50/30 ring-1 ring-indigo-600' : 'border-slate-200 hover:border-slate-300' }}">
                                        <input type="checkbox" wire:model="practice_areas" value="{{ $area->value }}" class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-600 mr-3">
                                        <span class="text-[13px] font-medium {{ in_array($area->value, $practice_areas) ? 'text-indigo-900' : 'text-slate-700' }}">
                                            {{ $area->label() }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('practice_areas') <span class="text-red-500 text-[11px] mt-1 font-medium block">{{ $message }}</span> @enderror
                        </div>

                        <div class="pt-2">
                            <label class="block text-[13px] font-semibold text-slate-700 mb-2">{{ __('onboarding.preferred_language') }}</label>
                            <select wire:model="preferred_language" class="block w-full rounded-lg border-slate-200 text-sm focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-shadow py-2.5 px-3">
                                <option value="en">English</option>
                                <option value="fr">Français</option>
                                <option value="ar">العربية</option>
                            </select>
                        </div>
                    </div>
                @endif

                {{-- STEP 4 --}}
                @if($step === 4)
                    <div class="space-y-6">
                        <!-- Logo Upload -->
                        <div class="border border-slate-200 rounded-xl p-5 bg-slate-50/50">
                            <div class="flex items-center gap-5">
                                <div class="w-20 h-20 bg-white rounded-lg border border-slate-200 flex flex-col items-center justify-center relative overflow-hidden shadow-sm group hover:border-indigo-400 cursor-pointer transition-colors">
                                    @if($logo)
                                        <img src="{{ $logo->temporaryUrl() }}" class="w-full h-full object-contain p-1">
                                    @else
                                        <span class="material-symbols-outlined text-slate-300 text-2xl group-hover:text-indigo-500 transition-colors">add_photo_alternate</span>
                                        <span class="text-[10px] font-medium text-slate-400 mt-1">Logo</span>
                                    @endif
                                    <input type="file" wire:model="logo" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-bold text-slate-800">{{ __('onboarding.logo') }}</h4>
                                    <p class="text-[12px] text-slate-500 mt-0.5">Recommended 512x512px. Used for dashboards and client portals.</p>
                                    @error('logo') <span class="text-red-500 text-[11px] font-medium block mt-1">{{ $message }}</span> @enderror
                                    <div wire:loading wire:target="logo" class="text-[11px] text-indigo-600 font-medium mt-1 flex items-center">
                                        <span class="material-symbols-outlined text-[14px] animate-spin mr-1">sync</span> Uploading...
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Stamp -->
                            <div class="border border-slate-200 p-5 rounded-xl bg-white shadow-sm hover:border-slate-300 transition-colors relative">
                                <h4 class="text-sm font-bold text-slate-800 mb-1 flex items-center">
                                    <span class="material-symbols-outlined text-[18px] text-slate-400 mr-1.5">verified</span>
                                    {{ __('onboarding.stamp') }}
                                </h4>
                                <p class="text-[11px] text-slate-500 mb-3">Stored on private encrypted storage.</p>
                                <input type="file" wire:model="stamp" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                                @if($stamp) 
                                    <div class="mt-3">
                                        <img src="{{ $stamp->temporaryUrl() }}" class="h-12 object-contain border border-slate-100 rounded-lg p-1 bg-slate-50"> 
                                    </div>
                                @endif
                                @error('stamp') <span class="text-red-500 text-[11px] font-medium block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Signature -->
                            <div class="border border-slate-200 p-5 rounded-xl bg-white shadow-sm hover:border-slate-300 transition-colors relative">
                                <h4 class="text-sm font-bold text-slate-800 mb-1 flex items-center">
                                    <span class="material-symbols-outlined text-[18px] text-slate-400 mr-1.5">draw</span>
                                    {{ __('onboarding.signature') }}
                                </h4>
                                <p class="text-[11px] text-slate-500 mb-3">Used for automated document generation.</p>
                                <input type="file" wire:model="signature" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                                @if($signature) 
                                    <div class="mt-3">
                                        <img src="{{ $signature->temporaryUrl() }}" class="h-12 object-contain border border-slate-100 rounded-lg p-1 bg-slate-50"> 
                                    </div>
                                @endif
                                @error('signature') <span class="text-red-500 text-[11px] font-medium block mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @endif

                {{-- STEP 5 --}}
                @if($step === 5)
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-5">
                            <span class="material-symbols-outlined text-3xl">done_all</span>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-2">{{ __('onboarding.ready_title') }}</h3>
                        <p class="text-slate-500 text-sm max-w-sm mx-auto mb-8">
                            {{ __('onboarding.ready_subtitle') }}
                        </p>
                        
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-left inline-block w-full max-w-sm">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">What's Next?</h4>
                            <ul class="space-y-3">
                                <li class="flex items-start text-[13px] text-slate-600 font-medium">
                                    <span class="material-symbols-outlined text-[16px] text-indigo-500 mr-2 mt-0.5">group_add</span>
                                    Invite your legal team and partners
                                </li>
                                <li class="flex items-start text-[13px] text-slate-600 font-medium">
                                    <span class="material-symbols-outlined text-[16px] text-indigo-500 mr-2 mt-0.5">upload_file</span>
                                    Upload existing case files and clients
                                </li>
                                <li class="flex items-start text-[13px] text-slate-600 font-medium">
                                    <span class="material-symbols-outlined text-[16px] text-indigo-500 mr-2 mt-0.5">description</span>
                                    Customize your automated legal templates
                                </li>
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                    @if($step > 1)
                        <button type="button" wire:click="previousStep"
                            class="inline-flex items-center px-4 py-2 border border-slate-300 text-[13px] font-semibold rounded-lg text-slate-700 bg-white hover:bg-slate-50 transition-colors focus:outline-none focus:ring-2 focus:ring-slate-200">
                            {{ __('onboarding.previous') }}
                        </button>
                    @else
                        <div></div>
                    @endif

                    <button type="submit" wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center px-6 py-2.5 border border-transparent text-[13px] font-semibold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-4 focus:ring-indigo-600/20 disabled:opacity-70">
                        <span wire:loading.remove>
                            {{ $step === 5 ? __('onboarding.finish') : __('onboarding.continue') }}
                        </span>
                        <span wire:loading class="flex items-center">
                            <span class="material-symbols-outlined text-[16px] animate-spin mr-1.5">sync</span> Processing...
                        </span>
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Security Badges -->
        <div class="mt-6 flex justify-center gap-6 text-slate-400 text-[11px] font-medium uppercase tracking-wider">
            <div class="flex items-center">
                <span class="material-symbols-outlined text-[14px] mr-1">lock</span> 256-bit Encryption
            </div>
            <div class="flex items-center">
                <span class="material-symbols-outlined text-[14px] mr-1">shield</span> Enterprise Security
            </div>
        </div>
    </div>
</div>