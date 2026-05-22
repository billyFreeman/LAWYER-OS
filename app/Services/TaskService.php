<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;
use App\Support\AI\TaskPriorityMapper;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class TaskService extends BaseService
{
    protected TaskRepository $repository;

    public function __construct(TaskRepository $repository)
    {
        $this->repository = $repository;
    }

    public function list(array $filters = []): LengthAwarePaginator
    {
        // Enforce role-based viewing:
        // Admin and Lawyer see all tasks in tenant.
        // Assigned users (staff) see only their own tasks.
        $user = auth()->user();
        if ($user && !in_array($user->role, ['admin', 'lawyer'])) {
            $filters['restrict_user'] = $user->id;
        }

        return $this->repository->searchWithFilters($filters);
    }

    public function create(array $data): Task
    {
        $data['tenant_id'] = tenant();
        $data['assigned_by'] = auth()->id();

        $data['priority'] = $this->normalizePriority($data['priority'] ?? null);
        $task = $this->repository->create($data);

        $this->logActivity($task, 'created', null, $task->toArray());

        if ($task->assigned_to) {
            event(new \App\Events\TaskAssigned($task));
        }

        return $task;
    }

    public function update(Task $task, array $data): Task
    {
        $original = $task->toArray();

        // If due_date changes, reset last_reminded_at
        if (array_key_exists('due_date', $data) && $data['due_date'] !== $task->due_date?->toDateTimeString()) {
            $data['last_reminded_at'] = null;
        }

        $this->repository->update($task, $data);
        
        $task->refresh();
        
        $this->logActivity($task, 'updated', $original, $task->toArray());

        if (array_key_exists('status', $data) && $original['status'] !== $task->status) {
            $this->logActivity($task, 'status_changed', ['status' => $original['status']], ['status' => $task->status]);
        }

        // Check if assigned_to changed
        if (array_key_exists('assigned_to', $data) && $original['assigned_to'] !== $task->assigned_to && $task->assigned_to) {
            event(new \App\Events\TaskAssigned($task));
        }

        // Check if status changed to completed
        if ($original['status'] !== 'completed' && $task->status === 'completed') {
            event(new \App\Events\TaskCompleted($task));
        }

        return $task->loadMissing(['assignee', 'legalCase']);
    }

    public function delete(Task $task): bool
    {
        $this->logActivity($task, 'deleted', $task->toArray(), null);
        
        return $this->repository->delete($task);
    }
/**
     * Normalize priority to allowed domain values via centralized mapper.
     *
     * AI-generated values MUST NEVER bypass this method.
     * Logs a warning ONLY when the raw value differs from the normalized value.
     *
     * @param string|null $rawPriority
     * @return string
     */
    private function normalizePriority(?string $rawPriority): string
    {
        $normalized = TaskPriorityMapper::safe($rawPriority);

        // Observability: log only when AI value was actually changed — avoid noisy logs
        if ((string) $rawPriority !== $normalized) {
            Log::warning('[TaskService] AI priority normalized', [
                'original_priority'   => $rawPriority,
                'normalized_priority' => $normalized,
                'tenant_id'           => tenant(),
                'user_id'             => auth()->id(),
            ]);
        }

        return $normalized;
    }


    protected function logActivity(Task $task, string $action, ?array $old = null, ?array $new = null)
    {
        $task->activities()->create([
            'tenant_id' => $task->tenant_id,
            'user_id' => auth()->id(),
            'action' => $action,
            'properties' => [
                'old' => $old,
                'new' => $new,
            ],
        ]);
    }
}
