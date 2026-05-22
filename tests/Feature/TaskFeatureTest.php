<?php

namespace Tests\Feature;

use App\Jobs\ProcessTaskReminderJob;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\Task;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;
    protected User $admin;
    protected User $lawyer;
    protected User $staff;
    protected User $clientUser;
    protected Client $client;
    protected LegalCase $legalCase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Test Firm', 'subscription_plan' => 'free']);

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

        $this->staff = User::create([
            'name'      => 'Staff User',
            'email'     => 'staff@test.com',
            'password'  => Hash::make('Password123'),
            'role'      => 'lawyer', // we treat staff as lawyer or separate role, using lawyer to allow assignment easily if restricted
            'tenant_id' => $this->tenant->id,
        ]);

        $this->clientUser = User::create([
            'name'      => 'Client User',
            'email'     => 'client@test.com',
            'password'  => Hash::make('Password123'),
            'role'      => 'client',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->client = Client::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id'   => $this->clientUser->id,
        ]);

        $this->legalCase = LegalCase::factory()->create([
            'tenant_id' => $this->tenant->id,
            'client_id' => $this->client->id,
        ]);
    }

    public function test_admin_can_create_task(): void
    {
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/tasks', [
            'title'       => 'Prepare documents',
            'priority'    => 'high',
            'status'      => 'pending',
            'case_id'     => $this->legalCase->id,
            'assigned_to' => $this->staff->id,
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', 'Prepare documents')
                 ->assertJsonPath('data.assigned_to.id', $this->staff->id);

        $this->assertDatabaseHas('tasks', [
            'title'       => 'Prepare documents',
            'tenant_id'   => $this->tenant->id,
            'case_id'     => $this->legalCase->id,
            'assigned_to' => $this->staff->id,
        ]);
    }

    public function test_assigned_user_can_update_their_task(): void
    {
        $this->actingAs($this->staff);

        $task = Task::factory()->create([
            'tenant_id'   => $this->tenant->id,
            'assigned_to' => $this->staff->id,
            'status'      => 'pending',
        ]);

        $response = $this->putJson("/api/v1/tasks/{$task->id}", [
            'status' => 'in_progress',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.status', 'in_progress');
    }

    public function test_client_cannot_access_tasks(): void
    {
        $this->actingAs($this->clientUser);

        $response = $this->getJson('/api/v1/tasks');
        $response->assertStatus(403);
    }

    public function test_cannot_assign_task_to_user_outside_tenant(): void
    {
        $this->actingAs($this->admin);

        $otherTenant = Tenant::create(['name' => 'Other Firm', 'subscription_plan' => 'free']);
        $otherUser = User::create([
            'name'      => 'Other User',
            'email'     => 'other@test.com',
            'password'  => Hash::make('Password123'),
            'role'      => 'lawyer',
            'tenant_id' => $otherTenant->id,
        ]);

        $response = $this->postJson('/api/v1/tasks', [
            'title'       => 'Invalid Assignment',
            'priority'    => 'medium',
            'status'      => 'pending',
            'assigned_to' => $otherUser->id,
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['assigned_to']);
    }

    public function test_scheduled_command_dispatches_reminders(): void
    {
        Queue::fake();

        $task = Task::factory()->create([
            'tenant_id'   => $this->tenant->id,
            'assigned_to' => $this->staff->id,
            'status'      => 'pending',
            'due_date'    => now()->addHours(12),
            'last_reminded_at' => null,
        ]);

        $this->artisan('tasks:send-reminders')->assertExitCode(0);

        Queue::assertPushed(ProcessTaskReminderJob::class);
    }

    public function test_overdue_tasks_command_marks_tasks_as_overdue_and_logs_activity(): void
    {
        $task = Task::factory()->create([
            'tenant_id'   => $this->tenant->id,
            'assigned_to' => $this->staff->id,
            'status'      => 'pending',
            'due_date'    => now()->subDays(2),
            'last_reminded_at' => null,
        ]);

        $this->artisan('tasks:mark-overdue')->assertExitCode(0);

        $this->assertEquals('overdue', $task->fresh()->status);
        $this->assertDatabaseHas('activities', [
            'subject_id' => $task->id,
            'subject_type' => Task::class,
            'action' => 'status_changed',
        ]);
    }
}
