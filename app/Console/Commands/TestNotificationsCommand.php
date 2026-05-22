<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Tenant;
use App\Models\LegalCase;
use Illuminate\Support\Facades\DB;
use App\Services\TaskService;
use App\Models\Client;

class TestNotificationsCommand extends Command
{
    protected $signature = 'test:notifications';
    protected $description = 'Test the notification data flow';

    public function handle(TaskService $taskService)
    {
        try {
            $tenant1 = Tenant::withoutGlobalScopes()->firstOrCreate(['name' => 'Test Tenant 1']);
            $tenant2 = Tenant::withoutGlobalScopes()->firstOrCreate(['name' => 'Test Tenant 2']);

            $user1 = User::withoutGlobalScopes()->firstOrCreate(['email' => 'user1@test.com'], ['name' => 'User One', 'password' => bcrypt('password'), 'tenant_id' => $tenant1->id, 'role' => 'admin']);
            $user2 = User::withoutGlobalScopes()->firstOrCreate(['email' => 'user2@test.com'], ['name' => 'User Two', 'password' => bcrypt('password'), 'tenant_id' => $tenant1->id, 'role' => 'lawyer']);
            $user3 = User::withoutGlobalScopes()->firstOrCreate(['email' => 'user3@test.com'], ['name' => 'User Three', 'password' => bcrypt('password'), 'tenant_id' => $tenant2->id, 'role' => 'lawyer']);

            app()->instance('tenant_id', $tenant1->id);

            $client = Client::withoutGlobalScopes()->firstOrCreate(['email' => 'client@test.com'], ['name' => 'Client One', 'tenant_id' => $tenant1->id]);
            $case = LegalCase::withoutGlobalScopes()->firstOrCreate(['title' => 'Test Case'], ['tenant_id' => $tenant1->id, 'client_id' => $client->id, 'status' => 'open']);

            DB::table('notifications')->truncate();
            DB::table('jobs')->truncate();

            $this->info("Starting tests...\n");

            // Case 1: Create task -> notification queued
            auth()->login($user1);
            app()->instance('tenant_id', $tenant1->id);

            $this->info("1. Creating task assigned from User 1 to User 2 (Same Tenant)...");
            $task1 = $taskService->create([
                'title' => 'Task for User 2',
                'case_id' => $case->id,
                'priority' => 'high',
                'status' => 'pending',
                'assigned_to' => $user2->id,
            ]);

            $jobsCount = DB::table('jobs')->count();
            $this->line("   -> Jobs in queue: $jobsCount\n");

            // Case 2: Complete task -> notification queued
            auth()->login($user2);
            $this->info("2. User 2 completes the task...");
            $taskService->update($task1, ['status' => 'completed']);
            $jobsCount = DB::table('jobs')->count();
            $this->line("   -> Jobs in queue: $jobsCount\n");

            // Case 3: Same user -> no notification
            auth()->login($user1);
            $this->info("3. User 1 assigns task to User 1 (Self)...");
            $jobsBefore = DB::table('jobs')->count();
            $task2 = $taskService->create([
                'title' => 'Task for User 1',
                'case_id' => $case->id,
                'priority' => 'medium',
                'status' => 'pending',
                'assigned_to' => $user1->id,
            ]);
            $jobsAfter = DB::table('jobs')->count();
            $this->line("   -> Jobs added: " . ($jobsAfter - $jobsBefore) . "\n");

            // Case 4: Different tenant -> blocked
            $this->info("4. User 1 assigns task to User 3 (Different Tenant)...");
            $jobsBefore = DB::table('jobs')->count();
            $task3 = $taskService->create([
                'title' => 'Task for User 3',
                'case_id' => $case->id,
                'priority' => 'medium',
                'status' => 'pending',
                'assigned_to' => $user3->id,
            ]);
            $jobsAfter = DB::table('jobs')->count();
            $this->line("   -> Jobs added: " . ($jobsAfter - $jobsBefore) . "\n");

            // Case 5: Fail simulation -> error logged
            $this->info("5. Simulating notification failure...");
            $notification = new \App\Notifications\TaskAssignedNotification($task1);
            $notification->failed(new \Exception("Simulated queue failure"));
            
            $logContent = file_get_contents(storage_path('logs/laravel.log'));
            if (strpos($logContent, 'Simulated queue failure') !== false) {
                $this->line("   -> Error successfully logged to laravel.log\n");
            } else {
                $this->error("   -> Failed to log error.\n");
            }

            $this->info("Tests finished successfully.");

        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
        }
    }
}
