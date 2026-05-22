<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\Tenant;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLegalCaseRequest;
use App\Services\DocumentService;
use App\Services\DocumentGeneratorService;

class LegalCaseController extends Controller
{
    public function __construct(
        protected DocumentService $service,
        protected DocumentGeneratorService $generatorService
    ) {}

    /**
     * Preview a document generation without saving it.
     */
    public function previewDocument(Request $request, $locale, LegalCase $case)
    {
        $this->authorize('view', $case);

        $request->validate([
            'template_id' => 'required|exists:document_templates,id'
        ]);

        try {
            $content = $this->generatorService->preview($request->template_id, $case->id);
            return response()->json(['content' => $content]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', LegalCase::class);
        $user = auth()->user();

        // 🛡️ SECURITY: Hardened role-based filtering with eager loading
        $query = LegalCase::with(['client', 'tasks'])->latest();

        if ($user->role === 'client') {
            $query->whereHas('client', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        // Search & Filter
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $cases = $query->paginate(10)->withQueryString();

        // Stats (Staff only)
        $stats = null;
        if ($user->role !== 'client') {
            $stats = [
                'total' => LegalCase::count(),
                'open' => LegalCase::where('status', 'open')->count(),
                'pending' => LegalCase::where('status', 'pending')->count(),
                'closed' => LegalCase::where('status', 'closed')->count(),
            ];
        }

        return view('cases.index', compact('cases', 'stats'));
    }

    public function create()
    {
        $this->authorize('create', LegalCase::class);
        return view('cases.create');
    }

    public function store(StoreLegalCaseRequest $request)
    {
        $this->authorize('create', LegalCase::class);
        $user = auth()->user();

        $data = $request->validated();
        
        if ($user->role !== 'super_admin') {
            $data['tenant_id'] = $user->tenant_id;
        }

        LegalCase::create($data);

        return redirect()
            ->route('cases.index', ['locale' => app()->getLocale()])
            ->with('success', __('cases.flash_created'));
    }

    public function show($locale, $id)
    {
        // 🔒 SECURITY: Enforce view policy for direct access protection
        $case = LegalCase::with(['client', 'tasks.assignee', 'activities.user', 'documents' => function($q) {
            $q->latest();
        }])->findOrFail($id);
        
        $this->authorize('view', $case);

        // Fetch global templates + tenant specific templates with category
        $templates = \App\Models\DocumentTemplate::withoutGlobalScope(\App\Models\Scopes\TenantScope::class)
            ->with('templateCategory')
            ->where(function ($q) {
                $q->whereNull('tenant_id')
                  ->orWhere('tenant_id', tenant());
            })
            ->where('is_active', true)
            ->get()
            ->groupBy(fn($t) => $t->templateCategory?->id ?? 0);

        $categories = \App\Models\TemplateCategory::orderBy('sort_order')->get();

        return view('cases.show', compact('case', 'templates', 'categories'));
    }

    public function generateDocument(Request $request, $locale, $id)
    {
        $case = LegalCase::findOrFail($id);
        $this->authorize('view', $case);

        $validated = $request->validate([
            'template_id' => 'required|exists:document_templates,id',
        ]);

        try {
            $generator = app(\App\Services\DocumentGeneratorService::class);
            $generator->generate($validated['template_id'], $case->id);

            return back()->with('success', __('documents.generated_success') ?? 'Document generated successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit($locale, $id)
    {
        $case = LegalCase::findOrFail($id);
        $this->authorize('update', $case);
        
        return view('cases.edit', compact('case'));
    }

    public function update(Request $request, $locale, $id)
    {
        $case = LegalCase::findOrFail($id);
        $this->authorize('update', $case);

        $validated = $request->validate([
            'client_id'   => 'required|integer|exists:clients,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:open,pending,closed',
            'started_at'  => 'nullable|date',
            'closed_at'   => 'nullable|date',
        ]);

        $case->update($validated);

        return redirect()
            ->route('cases.show', ['locale' => app()->getLocale(), 'case' => $case->id])
            ->with('success', __('cases.flash_updated'));
    }

    public function destroy($locale, $id)
    {
        $case = LegalCase::findOrFail($id);
        $this->authorize('delete', $case);
        $case->delete();

        return redirect()
            ->route('cases.index', ['locale' => app()->getLocale()])
            ->with('success', __('cases.flash_deleted'));
    }
}
