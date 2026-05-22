<?php

namespace App\Services\Search;

use App\Services\Search\Contracts\SearchEngineInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class MeilisearchEngine implements SearchEngineInterface
{
    /**
     * Perform a search query against the index under multi-tenant scoping.
     */
    public function search(string $modelClass, string $query, int $tenantId, array $filters = []): Collection
    {
        Log::info("MeilisearchEngine search request received (Placeholder). Redirecting internally to database fallback.");
        
        // Return database fallback internally to prevent runtime crashes while developing Meilisearch
        $dbFallback = new DatabaseSearchEngine();
        return $dbFallback->search($modelClass, $query, $tenantId, $filters);
    }

    /**
     * Index a model instance.
     */
    public function index(Model $model): void
    {
        Log::info("MeilisearchEngine index request (Placeholder). ID: {$model->id}");
    }

    /**
     * Remove a model instance from index.
     */
    public function remove(Model $model): void
    {
        Log::info("MeilisearchEngine remove request (Placeholder). ID: {$model->id}");
    }

    /**
     * Flush all indices of a specific class.
     */
    public function flush(string $modelClass): void
    {
        Log::info("MeilisearchEngine flush request (Placeholder) for class: {$modelClass}");
    }

    /**
     * Return paginated search collection.
     */
    public function paginate(string $modelClass, string $query, int $tenantId, int $perPage = 15, array $filters = [])
    {
        $dbFallback = new DatabaseSearchEngine();
        return $dbFallback->paginate($modelClass, $query, $tenantId, $perPage, $filters);
    }
}
