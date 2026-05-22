<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\LegalCase;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CaseFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;
    protected User   $admin;
    protected User   $lawyer;
    protected User   $clientUser;
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Test Firm', 'subscription_plan' => 'free']);

        // Bind tenant context so TenantScope resolves correctly
        app()->instance('tenant_id', $this->tenant->id);

        $this->admin = User::create([
            'name'      => 'Admin User',
            'email'     => 'admin@test.com',
            'password'  => Hash::make('Password123'),
            'role'      => 'admin',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->lawyer = User::create([
            'name'      => 'Lawyer User',
            'email'     => 'lawyer@test.com',
            'password'  => Hash::make('Password123'),
            'role'      => 'lawyer',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->clientUser = User::create([
            'name'      => 'Client User',
            'email'     => 'client@test.com',
            'password'  => Hash::make('Password123'),
            'role'      => 'client',
            'tenant_id' => $this->tenant->id,
        ]);

        // Shared client record linked to $clientUser
        $this->client = Client::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->clientUser->id,
        ]);
    }

    // =========================================================================
    // Create
    // =========================================================================

    public function test_admin_can_create_case(): void
    {
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/cases', [
            'title'     => 'Smith vs Jones',
            'status'    => 'open',
            'client_id' => $this->client->id,
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', 'Smith vs Jones')
                 ->assertJsonPath('data.status', 'open')
                 ->assertJsonPath('data.client.id', $this->client->id);

        $this->assertDatabaseHas('cases', [
            'title'     => 'Smith vs Jones',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_lawyer_can_create_case(): void
    {
        $this->actingAs($this->lawyer);

        $response = $this->postJson('/api/v1/cases', [
            'title'     => 'Lawyer Created Case',
            'status'    => 'open',
            'client_id' => $this->client->id,
        ]);

        $response->assertStatus(201);
    }

    public function test_client_cannot_create_case(): void
    {
        $this->actingAs($this->clientUser);

        $response = $this->postJson('/api/v1/cases', [
            'title'     => 'Unauthorized Case',
            'status'    => 'open',
            'client_id' => $this->client->id,
        ]);

        $response->assertStatus(403);
    }

    // =========================================================================
    // Update
    // =========================================================================

    public function test_lawyer_can_update_case(): void
    {
        $this->actingAs($this->lawyer);

        $case = LegalCase::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
            'status'    => 'open',
        ]);

        $response = $this->putJson("/api/v1/cases/{$case->id}", [
            'title'  => 'Updated Title',
            'status' => 'pending',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.title', 'Updated Title')
                 ->assertJsonPath('data.status', 'pending');
    }

    public function test_closing_a_case_stamps_closed_at(): void
    {
        $this->actingAs($this->admin);

        $case = LegalCase::factory()->open()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);

        $this->assertNull($case->closed_at);

        $response = $this->putJson("/api/v1/cases/{$case->id}", [
            'status' => 'closed',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.status', 'closed');

        $this->assertNotNull($case->fresh()->closed_at);
    }

    public function test_reopening_case_preserves_closed_at(): void
    {
        $this->actingAs($this->admin);

        $case = LegalCase::factory()->closed()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);

        $originalClosedAt = $case->closed_at;

        $this->putJson("/api/v1/cases/{$case->id}", ['status' => 'open'])
             ->assertStatus(200);

        // closed_at must NOT be cleared — legal traceability requirement
        $this->assertEquals($originalClosedAt, $case->fresh()->closed_at);
    }

    // =========================================================================
    // Delete
    // =========================================================================

    public function test_lawyer_cannot_delete_case(): void
    {
        $this->actingAs($this->lawyer);

        $case = LegalCase::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);

        $this->deleteJson("/api/v1/cases/{$case->id}")
             ->assertStatus(403);
    }

    public function test_admin_can_delete_case(): void
    {
        $this->actingAs($this->admin);

        $case = LegalCase::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);

        $this->deleteJson("/api/v1/cases/{$case->id}")
             ->assertStatus(204);

        $this->assertSoftDeleted($case);
    }

    // =========================================================================
    // Client — view own cases only
    // =========================================================================

    public function test_client_can_view_own_case(): void
    {
        $this->actingAs($this->clientUser);

        $ownCase = LegalCase::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id, // linked to $clientUser via user_id
        ]);

        $this->getJson("/api/v1/cases/{$ownCase->id}")
             ->assertStatus(200)
             ->assertJsonPath('data.id', $ownCase->id);
    }

    public function test_client_cannot_view_another_clients_case(): void
    {
        $this->actingAs($this->clientUser);

        // A different client with no user_id link to $clientUser
        $otherClient = Client::factory()->create(['tenant_id' => $this->tenant->id]);
        $otherCase   = LegalCase::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $otherClient->id,
        ]);

        $this->getJson("/api/v1/cases/{$otherCase->id}")
             ->assertStatus(403);
    }

    public function test_client_cannot_list_all_cases(): void
    {
        $this->actingAs($this->clientUser);

        $this->getJson('/api/v1/cases')
             ->assertStatus(403);
    }

    // =========================================================================
    // Tenant Isolation
    // =========================================================================

    public function test_case_from_other_tenant_returns_404(): void
    {
        // Create a second tenant with its own admin and case
        $tenant2 = Tenant::create(['name' => 'Other Firm', 'subscription_plan' => 'free']);

        $admin2 = User::create([
            'name'      => 'Admin Two',
            'email'     => 'admin2@test.com',
            'password'  => Hash::make('Password123'),
            'role'      => 'admin',
            'tenant_id' => $tenant2->id,
        ]);

        // Switch context to tenant2 to create a client + case there
        app()->instance('tenant_id', $tenant2->id);

        $client2 = Client::factory()->create(['tenant_id' => $tenant2->id]);
        $case2   = LegalCase::factory()->create([
            'tenant_id' => $tenant2->id,
            'client_id' => $client2->id,
        ]);

        // Switch back to tenant1 and try to access tenant2's case
        app()->instance('tenant_id', $this->tenant->id);
        $this->actingAs($this->admin);

        // TenantScope will exclude the case — route model binding returns 404
        $this->getJson("/api/v1/cases/{$case2->id}")
             ->assertStatus(404);
    }

    // =========================================================================
    // Pagination format
    // =========================================================================

    public function test_index_returns_pagination_with_meta_and_links(): void
    {
        $this->actingAs($this->admin);

        LegalCase::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);

        $response = $this->getJson('/api/v1/cases');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'data'  => [['id', 'title', 'status', 'client']],
                         'meta'  => ['current_page', 'per_page', 'total'],
                         'links' => ['first', 'last', 'prev', 'next'],
                     ],
                     'message',
                 ]);
    }
}
