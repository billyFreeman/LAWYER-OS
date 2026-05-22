<?php

namespace App\Services;

use App\Models\Court;
use App\Repositories\CourtRepository;

class CourtService extends BaseService
{
    protected CourtRepository $repository;

    public function __construct(CourtRepository $repository)
    {
        $this->repository = $repository;
    }

    public function list(array $filters = [])
    {
        return $this->repository->all();
    }

    public function create(array $data): Court
    {
        $data['tenant_id'] = tenant(); // Can be null for global courts
        return $this->repository->create($data);
    }
}
