<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ClientFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;
    protected User $admin;
    protected User $lawyer;
    protected User $clientUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->tenant = Tenant::create(['name' => 'Test Firm', 'subscription_plan' => 'free']);
        
        // Bind tenant_id for tests so TenantScope doesn't throw Critical Security Exception
        app()->instance('tenant_id', $this->tenant->id);
        
        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->lawyer = User::create([
            'name' => 'Lawyer User',
            'email' => 'lawyer@test.com',
            'password' => Hash::make('Password123'),
            'role' => 'lawyer',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->clientUser = User::create([
            'name' => 'Client User',
            'email' => 'client@test.com',
            'password' => Hash::make('Password123'),
            'role' => 'client',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    // =========================================================================
    // CRUD & Authorization Tests
    // =========================================================================

    public function test_admin_can_create_client()
    {
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/clients', [
            'name' => 'Acme Corp',
            'email' => 'contact@acme.com',
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'Acme Corp');

        $this->assertDatabaseHas('clients', [
            'name' => 'Acme Corp',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_lawyer_cannot_delete_client()
    {
        $this->actingAs($this->lawyer);

        $client = Client::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        $response = $this->deleteJson("/api/v1/clients/{$client->id}");

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_client()
    {
        $this->actingAs($this->admin);

        $client = Client::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        $response = $this->deleteJson("/api/v1/clients/{$client->id}");
        $response->assertStatus(200);
        $this->assertSoftDeleted($client);
    }

    public function test_client_cannot_access_other_clients()
    {
        $this->actingAs($this->clientUser);

        // Client trying to access another client's data (no user_id link)
        $otherClient = Client::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        $response = $this->getJson("/api/v1/clients/{$otherClient->id}");
        $response->assertStatus(403);

        // Client trying to list all clients
        $responseList = $this->getJson("/api/v1/clients");
        $responseList->assertStatus(403);
    }

    public function test_client_can_access_own_client_record()
    {
        $this->actingAs($this->clientUser);

        // Client accessing their OWN record (matched by user_id)
        $ownClient = Client::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->clientUser->id,
        ]);

        $response = $this->getJson("/api/v1/clients/{$ownClient->id}");
        $response->assertStatus(200)
                 ->assertJsonPath('data.user_id', $this->clientUser->id);
    }

    // =========================================================================
    // Email Uniqueness Tests (per tenant, validation-level)
    // =========================================================================

    public function test_same_email_in_same_tenant_fails()
    {
        $this->actingAs($this->admin);

        // Create first client with a specific email
        Client::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'duplicate@test.com',
        ]);

        // Try to create a second client with the same email in the same tenant
        $response = $this->postJson('/api/v1/clients', [
            'name' => 'Second Client',
            'email' => 'duplicate@test.com',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    public function test_same_email_in_different_tenants_passes()
    {
        // Create a client in tenant 1
        Client::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'shared@test.com',
        ]);

        // Create tenant 2 with its own admin
        $tenant2 = Tenant::create(['name' => 'Other Firm', 'subscription_plan' => 'free']);

        $admin2 = User::create([
            'name' => 'Admin Two',
            'email' => 'admin2@test.com',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'tenant_id' => $tenant2->id,
        ]);

        // Switch tenant context to tenant 2
        app()->instance('tenant_id', $tenant2->id);

        $this->actingAs($admin2);

        // Same email should be allowed in a different tenant
        $response = $this->postJson('/api/v1/clients', [
            'name' => 'Cross Tenant Client',
            'email' => 'shared@test.com',
        ]);

        $response->assertStatus(201);
    }
}
