<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InvoiceFeatureTest extends TestCase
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

        $this->tenant = Tenant::create(['name' => 'Test Law Firm', 'subscription_plan' => 'premium']);

        // Bind tenant context for CLI/testing
        app()->instance('tenant_id', $this->tenant->id);

        $this->admin = User::create([
            'name'      => 'Admin User',
            'email'     => 'admin@test.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->lawyer = User::create([
            'name'      => 'Lawyer User',
            'email'     => 'lawyer@test.com',
            'password'  => Hash::make('password'),
            'role'      => 'lawyer',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->clientUser = User::create([
            'name'      => 'Client User',
            'email'     => 'client@test.com',
            'password'  => Hash::make('password'),
            'role'      => 'client',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->client = Client::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->clientUser->id,
        ]);
    }

    // =========================================================================
    // CRUD: Create
    // =========================================================================

    public function test_admin_can_create_invoice_with_items(): void
    {
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/invoices', [
            'client_id'  => $this->client->id,
            'issue_date' => '2026-05-01',
            'due_date'   => '2026-05-31',
            'items' => [
                ['description' => 'Service A', 'quantity' => 2, 'unit_price' => 100],
                ['description' => 'Service B', 'quantity' => 1, 'unit_price' => 50],
            ]
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.status', 'draft')
                 ->assertJsonPath('data.total_amount', 250);

        $this->assertDatabaseHas('invoices', ['tenant_id' => $this->tenant->id, 'client_id' => $this->client->id]);
        $this->assertDatabaseCount('invoice_items', 2);
    }

    public function test_invoice_requires_at_least_one_item(): void
    {
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/invoices', [
            'client_id'  => $this->client->id,
            'issue_date' => '2026-05-01',
            'due_date'   => '2026-05-31',
            'items'      => []
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['items']);
    }

    // =========================================================================
    // CRUD: Update
    // =========================================================================

    public function test_can_update_draft_invoice(): void
    {
        $this->actingAs($this->lawyer);

        $invoice = Invoice::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
            'status'    => InvoiceStatus::Draft,
        ]);

        $response = $this->putJson("/api/v1/invoices/{$invoice->id}", [
            'notes' => 'Updated notes',
            'items' => [
                ['description' => 'New Item', 'quantity' => 1, 'unit_price' => 500]
            ]
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.total_amount', 500)
                 ->assertJsonPath('data.notes', 'Updated notes');
    }

    public function test_cannot_update_sent_invoice(): void
    {
        $this->actingAs($this->admin);

        $invoice = Invoice::factory()->sent()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);

        $response = $this->putJson("/api/v1/invoices/{$invoice->id}", [
            'notes' => 'Attempt update'
        ]);

        $response->assertStatus(422);
    }

    // =========================================================================
    // Actions: Send & Mark Paid
    // =========================================================================

    public function test_can_send_draft_invoice(): void
    {
        $this->actingAs($this->lawyer);

        $invoice = Invoice::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
            'status'    => InvoiceStatus::Draft,
        ]);

        $response = $this->postJson("/api/v1/invoices/{$invoice->id}/send");

        $response->assertStatus(200)
                 ->assertJsonPath('data.status', 'sent');
        
        $this->assertEquals(InvoiceStatus::Sent, $invoice->fresh()->status);
    }

    public function test_can_mark_sent_invoice_as_paid(): void
    {
        $this->actingAs($this->admin);

        $invoice = Invoice::factory()->sent()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);

        $response = $this->postJson("/api/v1/invoices/{$invoice->id}/mark-paid");

        $response->assertStatus(200)
                 ->assertJsonPath('data.status', 'paid');
        
        $this->assertNotNull($invoice->fresh()->paid_at);
    }

    // =========================================================================
    // Permissions & Isolation
    // =========================================================================

    public function test_client_can_view_own_invoice(): void
    {
        $this->actingAs($this->clientUser);

        $invoice = Invoice::factory()->sent()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);

        $this->getJson("/api/v1/invoices/{$invoice->id}")
             ->assertStatus(200)
             ->assertJsonPath('data.id', $invoice->id);
    }

    public function test_client_cannot_view_other_invoice(): void
    {
        $this->actingAs($this->clientUser);

        $otherClient = Client::factory()->create(['tenant_id' => $this->tenant->id]);
        $otherInvoice = Invoice::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $otherClient->id,
        ]);

        $this->getJson("/api/v1/invoices/{$otherInvoice->id}")
             ->assertStatus(403);
    }

    public function test_tenant_isolation_returns_404(): void
    {
        $tenant2 = Tenant::create(['name' => 'Other Firm', 'subscription_plan' => 'free']);
        
        // Context switch to create data in tenant2
        app()->instance('tenant_id', $tenant2->id);
        $client2 = Client::factory()->create(['tenant_id' => $tenant2->id]);
        $invoice2 = Invoice::factory()->create([
            'tenant_id' => $tenant2->id, 
            'client_id' => $client2->id
        ]);

        // Back to tenant1
        app()->instance('tenant_id', $this->tenant->id);
        $this->actingAs($this->admin);

        $this->getJson("/api/v1/invoices/{$invoice2->id}")
             ->assertStatus(404);
    }
}
