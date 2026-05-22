<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_registration()
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => 'Password123',
            'tenant_name' => 'Test Law Firm'
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['success', 'data' => ['user', 'token'], 'message']);

        $this->assertDatabaseHas('tenants', ['name' => 'Test Law Firm']);
        $this->assertDatabaseHas('users', ['email' => 'admin@test.com', 'role' => 'admin']);
    }

    public function test_failed_registration_due_to_weak_password()
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => 'weak',
            'tenant_name' => 'Test Law Firm'
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['password']);
    }

    public function test_successful_login()
    {
        $tenant = Tenant::create(['name' => 'Test Firm', 'subscription_plan' => 'free']);
        User::create([
            'name' => 'John Doe',
            'email' => 'john@test.com',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'tenant_id' => $tenant->id,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'john@test.com',
            'password' => 'Password123',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['success', 'data' => ['user', 'token'], 'message']);
    }

    public function test_login_failure()
    {
        $tenant = Tenant::create(['name' => 'Test Firm', 'subscription_plan' => 'free']);
        User::create([
            'name' => 'John Doe',
            'email' => 'john@test.com',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'tenant_id' => $tenant->id,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'john@test.com',
            'password' => 'WrongPassword',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    public function test_rate_limit_triggered_on_register()
    {
        // 3 requests allowed per minute on register
        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/api/v1/auth/register', [
                'name' => "Admin User $i",
                'email' => "admin$i@test.com",
                'password' => 'Password123',
                'tenant_name' => "Test Law Firm $i"
            ]);
        }

        // 4th request should fail with 429 Too Many Requests
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Admin User 4',
            'email' => 'admin4@test.com',
            'password' => 'Password123',
            'tenant_name' => 'Test Law Firm 4'
        ]);

        $response->assertStatus(429);
    }
}
