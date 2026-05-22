<?php

namespace App\Repositories;

use App\Models\LegalCase;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class LegalCaseRepository extends BaseRepository
{
    public function __construct(LegalCase $model)
    {
        parent::__construct($model);
    }

    /**
     * Return a base query with relations always eager-loaded.
     */
    private function baseQuery(): Builder
    {
        return $this->model->newQuery()
            ->with(['client', 'court', 'parties'])
            ->withCount(['events', 'documents', 'tasks']);
    }

    /**
     * Paginate all cases (tenant-scoped automatically via TenantScope).
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->baseQuery()->latest()->paginate($perPage);
    }

    /**
     * Full-text search across title and description.
     */
    public function search(string $query, int $perPage = 15): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->where(function (Builder $q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Filter by status, client_id, and/or date range on started_at.
     *
     * Supported keys: status, client_id, started_from, started_to
     */
    public function filter(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->when($filters['status'] ?? null, function (Builder $q, string $status) {
                $q->where('status', $status);
            })
            ->when($filters['client_id'] ?? null, function (Builder $q, int $clientId) {
                $q->where('client_id', $clientId);
            })
            ->when($filters['started_from'] ?? null, function (Builder $q, string $date) {
                $q->whereDate('started_at', '>=', $date);
            })
            ->when($filters['started_to'] ?? null, function (Builder $q, string $date) {
                $q->whereDate('started_at', '<=', $date);
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Combined search + filter in a single query.
     *
     * Supported params: search, status, client_id, started_from, started_to
     */
    public function searchWithFilters(array $params, int $perPage = 15): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->when($params['search'] ?? null, function (Builder $q, string $query) {
                $q->where(function (Builder $sub) use ($query) {
                    $sub->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                });
            })
            ->when($params['status'] ?? null, function (Builder $q, string $status) {
                $q->where('status', $status);
            })
            ->when($params['client_id'] ?? null, function (Builder $q, int $clientId) {
                $q->where('client_id', $clientId);
            })
            ->when($params['started_from'] ?? null, function (Builder $q, string $date) {
                $q->whereDate('started_at', '>=', $date);
            })
            ->when($params['started_to'] ?? null, function (Builder $q, string $date) {
                $q->whereDate('started_at', '<=', $date);
            })
            ->latest()
            ->paginate($perPage);
    }
}
