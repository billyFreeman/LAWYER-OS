<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AIGenerationStatusController extends BaseApiController
{
    /**
     * Get the status of an ongoing AI document generation or OCR job.
     */
    public function status(Request $request, string $jobId): JsonResponse
    {
        // TODO: Query the job status from database or cache/redis
        // Returning polling-ready response format
        $data = [
            'job_id' => $jobId,
            'status' => 'processing', // 'processing', 'completed', 'failed'
            'progress' => 50,
            'result' => null,
            'error' => null
        ];

        return $this->success($data, 'Status retrieved successfully');
    }
}
