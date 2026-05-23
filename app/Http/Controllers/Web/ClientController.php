<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\LegalCase;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    protected $clientService;

    public function __construct(\App\Services\ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    public function index(Request $request)
    {

        $query = Client::withCount(['cases', 'activeCases', 'documents'])
            ->latest();

        // Filter: archived tab
        if ($request->get('tab') === 'archived') {
            $query->onlyTrashed();
        }

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        // Filter by status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $clients = $query->paginate(10)->withQueryString();

        // Stats
        $totalClients   = Client::count();
        $activeClients  = Client::where('status', 'active')->count();
        $activeCases    = LegalCase::where('status', 'open')->count();
        $archivedCount  = Client::onlyTrashed()->count();

        // Retention rate (active / total * 100)
        $retentionRate  = $totalClients > 0
            ? round(($activeClients / $totalClients) * 100, 1)
            : 0;

        return view('clients.index', compact(
            'clients',
            'totalClients',
            'activeClients',
            'activeCases',
            'archivedCount',
            'retentionRate',
        ));
    }

    public function store(\App\Http\Requests\StoreClientRequest $request)
    {
        $validated = $request->validated();
        $validated['tenant_id'] = tenant();
        $validated['status']    = $validated['status'] ?? 'active';

        $this->clientService->createClient($validated);

        return redirect()
            ->back()
            ->with('success', __('clients.flash.created'));
    }

    public function show($locale, $id)
    {
        $client = Client::with(['cases' => function($q) {
            $q->withCount('documents');
        }])->findOrFail($id);

        // Fetch documents through cases explicitly
        $documents = \App\Models\Document::whereIn('case_id', $client->cases->pluck('id'))->latest()->get();

        // 🚀 Taxonomy Engine Data for Quick Generate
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

        return view('clients.show', compact('client', 'documents', 'templates', 'categories'));
    }

    public function edit($locale, Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(\App\Http\Requests\UpdateClientRequest $request, $locale, Client $client)
    {
        $validated = $request->validated();

        $this->clientService->updateClient($client, $validated);

        return redirect()
            ->back()
            ->with('success', __('clients.flash.updated'));
    }

    public function destroy($locale, Client $client)
    {
        $this->clientService->deleteClient($client);

        return redirect()
            ->back()
            ->with('success', __('clients.flash.deleted'));
    }

    public function restore($locale, int $id)
    {
        $client = Client::onlyTrashed()->findOrFail($id);
        $client->restore();

        return redirect()
            ->back()
            ->with('success', __('clients.flash.updated'));
    }

    public function storeCase(Request $request, $locale, Client $client)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:open,closed',
        ]);

        $validated['tenant_id'] = tenant();
        $validated['status']    = $validated['status'] ?? 'open';
        $validated['started_at'] = now();

        $client->cases()->create($validated);

        return redirect()
            ->back()
            ->with('success', 'Case assigned successfully.');
    }

    public function streamSecureFile(Request $request, $locale, $id)
    {
        $client = \App\Models\Client::findOrFail($id);

        // Security check
        if ($client->tenant_id !== tenant()) {
            \Illuminate\Support\Facades\Log::error('streamSecureFile abort 403', ['client_tenant' => $client->tenant_id, 'tenant' => tenant()]);
            abort(403, 'Unauthorized access to client file.');
        }

        $type = $request->query('type');
        
        $path = null;
        if ($type === 'front') {
            $path = $client->cin_front_path;
        } elseif ($type === 'back') {
            $path = $client->cin_back_path;
        } elseif ($type === 'avatar') {
            $path = $client->avatar_path;
        }

        \Illuminate\Support\Facades\Log::info('streamSecureFile processing', ['client_id' => $client->id, 'type' => $type, 'path' => $path]);

        $upload = app(\App\Services\Upload\UploadService::class);
        $category = $type === 'avatar' ? 'clients/avatar' : 'clients/cin';

        if (!$path || ! $upload->existsOnAny($path)) {
            \Illuminate\Support\Facades\Log::error('streamSecureFile abort 404', ['path' => $path]);
            abort(404, 'File not found.');
        }

        $local = $upload->getLocalPathForProcessingAny($path);
        return response()->file($local);
    }
}
