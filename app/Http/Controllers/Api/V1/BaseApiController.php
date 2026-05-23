<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseApiController extends Controller
{
    /**
     * Standard success response
     */
    protected function success(mixed $data = [], string $message = 'Operation successful', int $code = 200, array $meta = []): JsonResponse
    {
        return ApiResponse::success($data, $message, $code, $meta);
    }

    /**
     * Standard error response
     */
    protected function error(string $message = 'An error occurred', int $code = 400, mixed $errors = []): JsonResponse
    {
        return ApiResponse::error($message, $code, $errors);
    }

    /**
     * Validation error response
     */
    protected function validationError(mixed $errors = [], string $message = 'Validation failed'): JsonResponse
    {
        return ApiResponse::error($message, 422, $errors);
    }

    /**
     * Paginated response
     */
    protected function paginated(LengthAwarePaginator $paginator, string $message = 'Operation successful'): JsonResponse
    {
        $data = $paginator->items();
        
        $meta = [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];

        return ApiResponse::success($data, $message, 200, $meta);
    }
}
