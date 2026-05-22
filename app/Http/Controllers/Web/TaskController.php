<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTaskRequest;
use App\Services\TaskService;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Task::class);

        $query = Task::with(['assignee', 'legalCase'])->latest();

        // 🔍 Filters
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($priority = $request->get('priority')) {
            $query->where('priority', $priority);
        }

        if ($request->get('assigned_to') === 'me') {
            $query->where('assigned_to', Auth::id());
        }

        if ($request->get('due_today')) {
            $query->whereDate('due_date', Carbon::today());
        }

        if ($request->get('due_tomorrow')) {
            $query->whereDate('due_date', Carbon::tomorrow());
        }

        if ($request->get('overdue')) {
            $query->where('status', '!=', 'completed')
                  ->where('due_date', '<', Carbon::now());
        }
        
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tasks = $query->paginate(10)->withQueryString();

        return view('tasks.index', compact('tasks'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Task::class);
        
        $users = User::where('tenant_id', auth()->user()->tenant_id)
            ->where('role', '!=', 'client')
            ->orderBy('name')
            ->get();
            
        $cases = LegalCase::orderBy('title')->get();
        $selectedCaseId = $request->get('case_id');
        
        return view('tasks.create', compact('users', 'cases', 'selectedCaseId'));
    }

    public function store(StoreTaskRequest $request, TaskService $taskService)
    {
        $this->authorize('create', Task::class);
        
        $taskService->create($request->validated());

        return redirect()->route('tasks.index', ['locale' => app()->getLocale()])
                         ->with('success', __('tasks.flash_created'));
    }

    public function show($locale, Task $task)
    {
        $this->authorize('view', $task);

        $task->load(['legalCase', 'assignee', 'assigner', 'activities.user']);

        return view('tasks.show', compact('task'));
    }

    public function edit($locale, Task $task)
    {
        $this->authorize('update', $task);
        
        $users = User::where('tenant_id', auth()->user()->tenant_id)
            ->where('role', '!=', 'client')
            ->orderBy('name')
            ->get();
        $cases = LegalCase::orderBy('title')->get();
        
        return view('tasks.edit', compact('task', 'users', 'cases'));
    }

    public function update(\App\Http\Requests\UpdateTaskRequest $request, $locale, Task $task, TaskService $taskService)
    {
        $this->authorize('update', $task);

        $taskService->update($task, $request->validated());

        return redirect()->route('tasks.show', ['locale' => app()->getLocale(), 'task' => $task->id])
                         ->with('success', __('tasks.flash_updated') ?? 'Task updated successfully.');
    }

    public function complete($locale, Task $task, TaskService $taskService)
    {
        $this->authorize('update', $task);

        if ($task->status === 'completed') {
            return back();
        }

        $taskService->update($task, ['status' => 'completed']);

        return back()->with('success', __('tasks.flash_completed'));
    }
}
