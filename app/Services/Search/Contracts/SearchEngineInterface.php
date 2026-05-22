<?php

namespace App\Services\Search\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface SearchEngineInterface
{
    /**
     * Perform a search query against the index under multi-tenant scoping.
     */
    public function search(string $modelClass, string $query, int $tenantId, array $filters = []): Collection;

    /**
     * Index a model instance.
     */
    public function index(Model $model): void;

    /**
     * Remove a model instance from index.
     */
    public function remove(Model $model): void;

    /**
     * Flush all indices of a specific class.
     */
    public function flush(string $modelClass): void;

    /**
     * Return paginated search collection.
     */
    public function paginate(string $modelClass, string $query, int $tenantId, int $perPage = 15, array $filters = []);
}
