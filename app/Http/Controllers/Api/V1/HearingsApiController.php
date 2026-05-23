<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\CalendarEvent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HearingsApiController extends BaseApiController
{
    /**
     * List upcoming hearings.
     */
    public function index(Request $request): JsonResponse
    {
        // TODO: implement actual hearing query with pagination and filters
        $data = [];
        return $this->success($data, 'Hearings retrieved successfully');
    }

    /**
     * Show a specific hearing.
     */
    public function show($id): JsonResponse
    {
        // TODO: implement actual retrieval logic
        return $this->success([], 'Hearing retrieved successfully');
    }

    /**
     * Update hearing.
     */
    public function update(Request $request, $id): JsonResponse
    {
        // TODO: implement actual update logic
        return $this->success([], 'Hearing updated successfully');
    }

    /**
     * Sync with calendar / complete a hearing event.
     */
    public function complete(Request $request, $id): JsonResponse
    {
        // TODO: implement completion logic
        return $this->success([], 'Hearing marked as completed');
    }
}
