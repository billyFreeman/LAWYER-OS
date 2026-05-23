<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardStatsApiController extends BaseApiController
{
    /**
     * Get aggregate dashboard statistics for the mobile home screen.
     */
    public function index(Request $request): JsonResponse
    {
        // TODO: Implement actual data gathering queries here
        // e.g. active cases, upcoming hearings this week, AI tokens used.
        
        $data = [
            'kpis' => [
                'active_cases' => 0,
                'upcoming_hearings' => 0,
                'pending_tasks' => 0,
                'ai_tokens_used' => 0,
            ],
            'recent_activity' => []
        ];

        return $this->success($data, 'Dashboard statistics retrieved successfully');
    }
}
