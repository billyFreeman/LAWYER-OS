<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\Auth\OnboardingWizard;
use App\Models\Tenant;
use App\Models\User;

class OnboardingWizardTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_onboarding_flow()
    {
        Livewire::test(OnboardingWizard::class)
            // Step 1
            ->set('firm_name', 'Test Firm')
            ->set('legal_name', 'Test Firm LLC')
            ->set('city', 'New York')
            ->set('firm_phone', '1234567890')
            ->set('firm_email', 'firm@test.com')
            ->call('handleSubmit')
            ->assertHasNoErrors()
            ->assertSet('step', 2)
            
            // Step 2
            ->set('full_name', 'John Doe')
            ->set('bar_number', 'BAR123')
            ->set('professional_phone', '0987654321')
            ->set('email', 'admin@test.com')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('handleSubmit')
            ->tap(function ($component) {
                if ($component->get('step') !== 3) {
                    dump($component->errors());
                }
            })
            ->assertHasNoErrors()
            ->assertSet('step', 3)
            
            // Step 3
            ->set('expected_team_size', '2-5')
            ->set('practice_areas', ['Corporate'])
            ->set('preferred_language', 'en')
            ->call('handleSubmit')
            ->assertHasNoErrors()
            ->assertSet('step', 4)
            
            // Step 4
            ->call('handleSubmit')
            ->assertHasNoErrors()
            ->assertSet('step', 5)
            
            // Step 5
            ->call('handleSubmit')
            ->assertHasNoErrors()
            ->assertRedirect();
            
        $this->assertDatabaseHas('tenants', [
            'name' => 'Test Firm',
            'is_onboarding_completed' => true
        ]);
    }
}
