<?php

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;

class ClientRepository extends BaseRepository
{
    public function __construct(Client $model)
    {
        parent::__construct($model);
    }

    public function search(string $query = null, array $filters = [])
    {
        return $this->model->newQuery()
            ->when($query, function (Builder $q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($filters['phone'] ?? null, function (Builder $q, $phone) {
                $q->where('phone', 'like', "%{$phone}%");
            })
            ->when($filters['created_from'] ?? null, function (Builder $q, $date) {
                $q->whereDate('created_at', '>=', $date);
            })
            ->when($filters['created_to'] ?? null, function (Builder $q, $date) {
                $q->whereDate('created_at', '<=', $date);
            })
            ->paginate();
    }
}
