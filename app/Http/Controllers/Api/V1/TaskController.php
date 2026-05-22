<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskController extends BaseController
{
    protected TaskService $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Task::class);

        $tasks = $this->service->list($request->only([
            'search',
            'priority',
            'status',
            'assigned_to',
            'case_id',
            'due_from',
            'due_to',
            'filter', // added new filter param support
        ]));

        if ($request->query('include') === 'activities') {
            $tasks->load('activities.user');
        }

        $paginated = TaskResource::collection($tasks)->response()->getData(true);

        return $this->successResponse($paginated, 'Tasks retrieved successfully');
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $task = $this->service->create($request->validated());

        return $this->successResponse(
            new TaskResource($task->loadMissing(['assignee', 'legalCase'])),
            'Task created successfully',
            201
        );
    }

    public function show(Request $request, Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        if ($request->query('include') === 'activities') {
            $task->load('activities.user');
        }

        return $this->successResponse(
            new TaskResource($task->loadMissing(['assignee', 'legalCase'])),
            'Task retrieved successfully'
        );
    }

    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $updated = $this->service->update($task, $request->validated());

        return $this->successResponse(
            new TaskResource($updated->loadMissing(['assignee', 'legalCase'])),
            'Task updated successfully'
        );
    }

    public function destroy(Task $task): Response
    {
        $this->authorize('delete', $task);

        $this->service->delete($task);

        return response()->noContent();
    }
}
