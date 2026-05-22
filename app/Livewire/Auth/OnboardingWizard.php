<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\Auth;
use App\Models\Tenant;
use App\Onboarding\Services\OnboardingService;
use App\Onboarding\Actions\InitializeTenantAction;
use App\Onboarding\Actions\RegisterOwnerAction;
use App\Onboarding\Actions\UpdateFirmDetailsAction;
use App\Onboarding\Actions\ProcessBrandingAction;
use App\Onboarding\Actions\CompleteOnboardingAction;

class OnboardingWizard extends Component
{
    use WithFileUploads;

    public int $step = 1;
    
    #[Locked]
    public ?int $tenant_id = null;

    /*
    |--------------------------------------------------------------------------
    | Step 1: Firm Info
    |--------------------------------------------------------------------------
    */
    public $firm_name;
    public $legal_name;
    public $city;
    public $firm_phone;
    public $firm_email;

    /*
    |--------------------------------------------------------------------------
    | Step 2: Admin Info
    |--------------------------------------------------------------------------
    */
    public $full_name;
    public $bar_number;
    public $professional_phone;
    public $email;
    public $password;
    public $password_confirmation;

    /*
    |--------------------------------------------------------------------------
    | Step 3: Firm Details
    |--------------------------------------------------------------------------
    */
    public $expected_team_size = 'solo';
    public $practice_areas = [];
    public $preferred_language = 'en';

    /*
    |--------------------------------------------------------------------------
    | Step 4: Branding
    |--------------------------------------------------------------------------
    */
    public $logo;
    public $stamp;
    public $signature;

    public function mount(OnboardingService $onboardingService)
    {
        $tenant = null;

        // Recovery System Check
        if (Auth::check() && Auth::user()->tenant) {
            $tenant = Auth::user()->tenant;
            $onboardingService->resumeSessionIfValid($tenant);
        } else {
            $tenant = $onboardingService->getTenantFromSession();
        }
        
        if ($tenant && $onboardingService->validateSession($tenant)) {
            $this->tenant_id = $tenant->id;
            $this->step = $onboardingService->getCurrentStep($tenant);
            
            // Pre-fill existing data from tenant
            $this->firm_name = $tenant->name;
            $this->legal_name = $tenant->legal_name;
            $this->city = $tenant->city;
            $this->firm_phone = $tenant->phone;
            $this->firm_email = $tenant->email;
            $this->expected_team_size = $tenant->expected_team_size ?? 'solo';
            $this->practice_areas = $tenant->practice_areas ?? [];
            $this->preferred_language = $tenant->preferred_language ?? 'en';
        }
    }

    protected function stepOneRules(): array
    {
        return [
            'firm_name' => ['required', 'string', 'max:255'],
            'legal_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'firm_phone' => ['required', 'string', 'max:30'],
            'firm_email' => ['required', 'email', 'max:255'],
        ];
    }

    protected function stepTwoRules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'bar_number' => ['required', 'string', 'max:50'],
            'professional_phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    protected function stepThreeRules(): array
    {
        return [
            'expected_team_size' => ['required', 'in:solo,2-5,5-10,10+'],
            'practice_areas' => ['required', 'array', 'min:1'],
            'preferred_language' => ['required', 'in:en,ar,fr'],
        ];
    }

    protected function stepFourRules(): array
    {
        return [
            'logo' => ['nullable', 'image', 'max:2048'],
            'stamp' => ['nullable', 'image', 'max:2048'],
            'signature' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected function rules(): array
    {
        return match ($this->step) {
            1 => $this->stepOneRules(),
            2 => $this->stepTwoRules(),
            3 => $this->stepThreeRules(),
            4 => $this->stepFourRules(),
            default => [],
        };
    }

    public function nextStep(
        InitializeTenantAction $initAction, 
        RegisterOwnerAction $registerAction, 
        UpdateFirmDetailsAction $updateDetailsAction,
        ProcessBrandingAction $brandingAction,
        OnboardingService $onboardingService
    ): void {
        if ($this->step >= 4) {
            return;
        }

        $this->validate();

        // Process step logic
        if ($this->step === 1 && !$this->tenant_id) {
            $tenant = $initAction->execute([
                'firm_name' => $this->firm_name,
                'legal_name' => $this->legal_name,
                'city' => $this->city,
                'firm_phone' => $this->firm_phone,
                'firm_email' => $this->firm_email,
            ]);
            $this->tenant_id = $tenant->id;
            $onboardingService->generateSecureSession($tenant);
        } elseif ($this->step === 2 && $this->tenant_id) {
            $tenant = Tenant::find($this->tenant_id);
            
            $registerAction->execute($tenant, [
                'full_name' => $this->full_name,
                'bar_number' => $this->bar_number,
                'professional_phone' => $this->professional_phone,
                'email' => $this->email,
                'password' => $this->password,
            ]);
            // Clear password from state
            $this->password = null;
            $this->password_confirmation = null;
        } elseif ($this->step === 3 && $this->tenant_id) {
            $tenant = Tenant::find($this->tenant_id);
            
            $updateDetailsAction->execute($tenant, [
                'expected_team_size' => $this->expected_team_size,
                'practice_areas' => $this->practice_areas,
                'preferred_language' => $this->preferred_language,
            ]);
        }

        if ($this->tenant_id) {
            $tenant = Tenant::find($this->tenant_id);
            $onboardingService->saveCurrentStep($tenant, $this->step + 1);
        }

        $this->step++;
    }

    public function previousStep(): void
    {
        if ($this->step <= 1) {
            return;
        }

        $this->step--;
    }

    public function handleSubmit(
        ProcessBrandingAction $brandingAction,
        CompleteOnboardingAction $completeAction,
        OnboardingService $onboardingService
    ) {
        if ($this->step < 4) {
            $this->nextStep(
                app(InitializeTenantAction::class),
                app(RegisterOwnerAction::class),
                app(UpdateFirmDetailsAction::class),
                $brandingAction,
                $onboardingService
            );
            return;
        }

        if ($this->step === 4) {
            $this->validate();
            $tenant = Tenant::find($this->tenant_id);
            
            $brandingAction->execute($tenant, [
                'logo' => $this->logo,
                'stamp' => $this->stamp,
                'signature' => $this->signature,
            ]);
            $onboardingService->saveCurrentStep($tenant, 5);
            $this->step = 5;
            return;
        }

        if ($this->step === 5) {
            $tenant = Tenant::find($this->tenant_id);
            $completeAction->execute($tenant);
            $onboardingService->clearSession();
            
            session()->flash('success', 'Your law firm has been created successfully.');
            return redirect()->route('dashboard', [
                'locale' => $this->preferred_language ?? 'en',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.auth.onboarding-wizard')
            ->layout('layouts.guest');
    }
}