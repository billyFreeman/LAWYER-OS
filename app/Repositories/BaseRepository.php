<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(Model|int $modelOrId, array $data): bool
    {
        $record = $modelOrId instanceof Model ? $modelOrId : $this->find($modelOrId);
        return $record->update($data);
    }

    public function delete(Model|int $modelOrId): bool
    {
        $record = $modelOrId instanceof Model ? $modelOrId : $this->find($modelOrId);
        return $record->delete();
    }
}
