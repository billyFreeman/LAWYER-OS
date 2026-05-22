<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Notifications\TaskReminderNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Test Firm', 'subscription_plan' => 'free']);
        app()->instance('tenant_id', $this->tenant->id);

        $this->user = User::create([
            'name'      => 'Test User',
            'email'     => 'user@test.com',
            'password'  => Hash::make('Password123'),
            'role'      => 'lawyer',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_user_can_fetch_notifications(): void
    {
        $this->actingAs($this->user);

        // create fake notification
        $task = \App\Models\Task::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->user->notify(new TaskReminderNotification($task));

        $response = $this->getJson('/api/v1/notifications');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data.data');
    }

    public function test_user_can_mark_notification_as_read(): void
    {
        $this->actingAs($this->user);

        $task = \App\Models\Task::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->user->notify(new TaskReminderNotification($task));

        $notification = $this->user->notifications()->first();
        $this->assertNull($notification->read_at);

        $response = $this->patchJson("/api/v1/notifications/{$notification->id}/mark-as-read");

        $response->assertStatus(200);
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $this->actingAs($this->user);

        $task = \App\Models\Task::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->user->notify(new TaskReminderNotification($task));
        $this->user->notify(new TaskReminderNotification($task));

        $this->assertEquals(2, $this->user->unreadNotifications()->count());

        $response = $this->patchJson('/api/v1/notifications/mark-all-as-read');

        $response->assertStatus(200);
        $this->assertEquals(0, $this->user->unreadNotifications()->count());
    }
}
