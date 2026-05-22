<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\StoreLegalCaseRequest;
use App\Http\Requests\UpdateLegalCaseRequest;
use App\Http\Resources\LegalCaseResource;
use App\Models\LegalCase;
use App\Services\LegalCaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LegalCaseController extends BaseController
{
    protected LegalCaseService $service;

    public function __construct(LegalCaseService $service)
    {
        $this->service = $service;
    }

    /**
     * List all cases — sorted by latest, with optional search & filters.
     *
     * Supported query params: search, status, client_id, started_from, started_to
     *
     * Response includes: data[], meta{}, links{}
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', LegalCase::class);

        $cases = $this->service->list($request->only([
            'search',
            'status',
            'client_id',
            'started_from',
            'started_to',
        ]));

        // ResourceCollection over a paginator preserves data + meta + links
        $paginated = LegalCaseResource::collection($cases)
            ->response()
            ->getData(true);

        return $this->successResponse($paginated, 'Cases retrieved successfully');
    }

    /**
     * Create a new case.
     */
    public function store(StoreLegalCaseRequest $request): JsonResponse
    {
        $this->authorize('create', LegalCase::class);

        $case = $this->service->create($request->validated());

        return $this->successResponse(
            new LegalCaseResource($case->loadMissing('client')),
            'Case created successfully',
            201
        );
    }

    /**
     * Show a single case.
     */
    public function show(LegalCase $case): JsonResponse
    {
        $this->authorize('view', $case);

        return $this->successResponse(
            new LegalCaseResource($case->loadMissing('client')),
            'Case retrieved successfully'
        );
    }

    /**
     * Update an existing case.
     */
    public function update(UpdateLegalCaseRequest $request, LegalCase $case): JsonResponse
    {
        $this->authorize('update', $case);

        $updated = $this->service->update($case, $request->validated());

        return $this->successResponse(
            new LegalCaseResource($updated->loadMissing('client')),
            'Case updated successfully'
        );
    }

    /**
     * Soft-delete a case.
     * Returns 204 No Content — nothing to serialize after deletion.
     */
    public function destroy(LegalCase $case): Response
    {
        $this->authorize('delete', $case);

        $this->service->delete($case);

        return response()->noContent();
    }
}
