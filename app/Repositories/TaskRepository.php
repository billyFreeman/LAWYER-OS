<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskRepository extends BaseRepository
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    private function baseQuery(): Builder
    {
        return $this->model->newQuery()->with(['assignee', 'legalCase']);
    }

    public function searchWithFilters(array $params, int $perPage = 15): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->when($params['search'] ?? null, function (Builder $q, string $query) {
                $q->where(function (Builder $sub) use ($query) {
                    $sub->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                });
            })
            ->when($params['priority'] ?? null, function (Builder $q, string $priority) {
                $q->where('priority', $priority);
            })
            ->when($params['status'] ?? null, function (Builder $q, string $status) {
                $q->where('status', $status);
            })
            ->when($params['assigned_to'] ?? null, function (Builder $q, int $assignedTo) {
                $q->where('assigned_to', $assignedTo);
            })
            ->when($params['case_id'] ?? null, function (Builder $q, int $caseId) {
                $q->where('case_id', $caseId);
            })
            ->when($params['due_from'] ?? null, function (Builder $q, string $date) {
                $q->whereDate('due_date', '>=', $date);
            })
            ->when($params['due_to'] ?? null, function (Builder $q, string $date) {
                $q->whereDate('due_date', '<=', $date);
            })
            // Handle overdue either via ?overdue=1 or ?filter=overdue
            ->when(($params['overdue'] ?? false) || ($params['filter'] ?? '') === 'overdue', function (Builder $q) {
                $q->where('due_date', '<', now())
                  ->whereNotIn('status', ['completed', 'overdue']);
            })
            // Handle due_today either via ?due_today=1 or ?filter=due_today
            ->when(($params['due_today'] ?? false) || ($params['filter'] ?? '') === 'due_today', function (Builder $q) {
                $q->whereDate('due_date', today());
            })
            // Handle due_tomorrow either via ?due_tomorrow=1 or ?filter=due_tomorrow
            ->when(($params['due_tomorrow'] ?? false) || ($params['filter'] ?? '') === 'due_tomorrow', function (Builder $q) {
                $q->whereDate('due_date', tomorrow());
            })
            // assigned_to=me filter
            ->when(($params['assigned_to'] ?? null) === 'me', function (Builder $q) {
                $q->where('assigned_to', auth()->id());
            })
            // Regular assigned_to filter
            ->when(isset($params['assigned_to']) && $params['assigned_to'] !== 'me', function (Builder $q) use ($params) {
                $q->where('assigned_to', $params['assigned_to']);
            })
            // If the user role is not admin/lawyer, we must enforce assigned_to restrict.
            ->when($params['restrict_user'] ?? null, function (Builder $q, int $userId) {
                $q->where('assigned_to', $userId);
            })
            ->latest()
            ->paginate($perPage);
    }
}
