<?php

namespace App\Services;

use App\Repositories\ClientRepository;
use Illuminate\Database\Eloquent\Model;

class ClientService extends BaseService
{
    protected ClientRepository $repository;

    public function __construct(ClientRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllClients(array $params = [])
    {
        $query = $params['search'] ?? null;
        return $this->repository->search($query, $params);
    }

    public function createClient(array $data): Model
    {
        $data = $this->normalizeData($data);
        return $this->repository->create($data);
    }

    public function updateClient(Model $client, array $data): bool
    {
        $data = $this->normalizeData($data);
        return $this->repository->update($client, $data);
    }

    public function deleteClient(Model $client): bool
    {
        return $this->repository->delete($client);
    }

    protected function normalizeData(array $data): array
    {
        if (isset($data['cin'])) {
            $data['cin'] = strtoupper(trim($data['cin']));
        }
        
        $corporateFields = ['rc', 'patent', 'cnss_number'];
        foreach ($corporateFields as $field) {
            if (isset($data[$field])) {
                // Remove all non-alphanumeric characters (spaces, dashes, etc.)
                $data[$field] = preg_replace('/[^a-zA-Z0-9]/', '', $data[$field]);
            }
        }
        
        return $data;
    }
}
