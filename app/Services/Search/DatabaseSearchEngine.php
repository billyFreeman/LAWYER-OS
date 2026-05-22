<?php

namespace App\Services\Search;

use App\Services\Search\Contracts\SearchEngineInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class DatabaseSearchEngine implements SearchEngineInterface
{
    /**
     * Perform a search query against the index under multi-tenant scoping.
     */
    public function search(string $modelClass, string $query, int $tenantId, array $filters = []): Collection
    {
        $searchQuery = $modelClass::search($query);

        // Standard tenant isolation filter
        $searchQuery->where('tenant_id', $tenantId);

        foreach ($filters as $key => $val) {
            $searchQuery->where($key, $val);
        }

        return $searchQuery->get();
    }

    /**
     * Index a model instance.
     */
    public function index(Model $model): void
    {
        if (method_exists($model, 'searchable')) {
            $model->searchable();
        }
    }

    /**
     * Remove a model instance from index.
     */
    public function remove(Model $model): void
    {
        if (method_exists($model, 'unsearchable')) {
            $model->unsearchable();
        }
    }

    /**
     * Flush all indices of a specific class.
     */
    public function flush(string $modelClass): void
    {
        // Nullify or execute standard DB scout indexes flush
        // Not strictly required for the database engine since it references active tables directly
    }

    /**
     * Return paginated search collection.
     */
    public function paginate(string $modelClass, string $query, int $tenantId, int $perPage = 15, array $filters = [])
    {
        $searchQuery = $modelClass::search($query);
        $searchQuery->where('tenant_id', $tenantId);

        foreach ($filters as $key => $val) {
            $searchQuery->where($key, $val);
        }

        return $searchQuery->paginate($perPage);
    }
}
