<?php

namespace App\Services\Search;

use App\Services\Search\Contracts\SearchEngineInterface;
use Illuminate\Support\Manager;
use Illuminate\Support\Facades\Log;

class SearchEngineManager extends Manager implements SearchEngineInterface
{
    /**
     * Get the default driver name.
     */
    public function getDefaultDriver(): string
    {
        return env('SEARCH_ENGINE_DRIVER', 'database');
    }

    /**
     * Create the database search driver instance.
     */
    public function createDatabaseDriver(): SearchEngineInterface
    {
        return new DatabaseSearchEngine();
    }

    /**
     * Create the Meilisearch driver instance.
     */
    public function createMeilisearchDriver(): SearchEngineInterface
    {
        return new MeilisearchEngine();
    }

    /**
     * Proxy calls to the active driver.
     */
    public function search(string $modelClass, string $query, int $tenantId, array $filters = []): \Illuminate\Support\Collection
    {
        return $this->driver()->search($modelClass, $query, $tenantId, $filters);
    }

    public function index(\Illuminate\Database\Eloquent\Model $model): void
    {
        $this->driver()->index($model);
    }

    public function remove(\Illuminate\Database\Eloquent\Model $model): void
    {
        $this->driver()->remove($model);
    }

    public function flush(string $modelClass): void
    {
        $this->driver()->flush($modelClass);
    }

    public function paginate(string $modelClass, string $query, int $tenantId, int $perPage = 15, array $filters = [])
    {
        return $this->driver()->paginate($modelClass, $query, $tenantId, $perPage, $filters);
    }
}
