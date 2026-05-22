<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Services\ClientService;
use Illuminate\Http\Request;

class ClientController extends BaseController
{
    protected ClientService $service;

    public function __construct(ClientService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Client::class);

        $clients = $this->service->getAllClients($request->all());

        return $this->successResponse(
            ClientResource::collection($clients)->response()->getData(true),
            'Clients retrieved successfully'
        );
    }

    public function store(StoreClientRequest $request)
    {
        $this->authorize('create', Client::class);

        $client = $this->service->createClient($request->validated());

        return $this->successResponse(
            new ClientResource($client),
            'Client created successfully',
            201
        );
    }

    public function show(Client $client)
    {
        $this->authorize('view', $client);

        return $this->successResponse(
            new ClientResource($client),
            'Client retrieved successfully'
        );
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $this->authorize('update', $client);

        $this->service->updateClient($client, $request->validated());

        return $this->successResponse(
            new ClientResource($client->fresh()),
            'Client updated successfully'
        );
    }

    public function destroy(Client $client)
    {
        $this->authorize('delete', $client);

        $this->service->deleteClient($client);

        return $this->successResponse([], 'Client deleted successfully');
    }
}
