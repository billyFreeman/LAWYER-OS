<?php

namespace App\Repositories;

use App\Models\Hearing;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class HearingRepository
{
    public function __construct(protected Hearing $model) {}

    /**
     * Filter hearings based on criteria.
     */
    public function filter(array $filters = []): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with(['legalCase.client', 'assignedLawyer', 'court'])
            ->when($filters['case_id'] ?? null, fn($q, $id) => $q->where('case_id', $id))
            ->when($filters['status'] ?? null, fn($q, $status) => $q->where('status', $status))
            ->when($filters['hearing_type'] ?? null, fn($q, $type) => $q->where('hearing_type', $type))
            ->when($filters['assigned_to'] ?? null, fn($q, $id) => $q->where('assigned_to', $id))
            ->when($filters['from'] ?? null, fn($q, $date) => $q->where('hearing_date', '>=', $date))
            ->when($filters['to'] ?? null, fn($q, $date) => $q->where('hearing_date', '<=', $date))
            ->orderBy('hearing_date')
            ->paginate(20);
    }

    /**
     * Get upcoming hearings for a tenant.
     */
    public function getUpcoming(int $limit = 10): Collection
    {
        return $this->model->upcoming()
            ->with(['legalCase.client', 'assignedLawyer'])
            ->limit($limit)
            ->get();
    }

    /**
     * Get hearings within a date range for the calendar.
     */
    public function getForCalendar(string $startDate, string $endDate): Collection
    {
        return $this->model->newQuery()
            ->with(['legalCase', 'assignedLawyer', 'court'])
            ->whereBetween('hearing_date', [$startDate, $endDate])
            ->orderBy('hearing_date')
            ->get();
    }

    /**
     * Find a hearing by ID with relations.
     */
    public function find(int $id): ?Hearing
    {
        return $this->model->with(['legalCase.client', 'assignedLawyer', 'court', 'attachments'])->find($id);
    }
}
