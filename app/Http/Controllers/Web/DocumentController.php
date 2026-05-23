<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentRequest;
use App\Models\Document;
use App\Models\Client;
use App\Services\DocumentService;
use App\Services\DocumentGeneratorService;
use App\Services\Storage\StorageResolverService;
use App\Services\DocumentAccessLoggerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Config;

class DocumentController extends Controller
{
    public function __construct(
        protected DocumentService $service,
        protected DocumentGeneratorService $generatorService,
        protected StorageResolverService $storageResolver,
        protected DocumentAccessLoggerService $accessLogger
    ) {}

    /**
     * Display the Documents Workspace dashboard.
     */
    public function workspace()
    {
        $this->authorize('viewAny', Document::class);

        $stats = [
            'total_docs' => Document::count(),
            'templates_count' => \App\Models\DocumentTemplate::count(),
            'generated_today' => Document::where('is_generated', true)
                ->whereDate('created_at', now()->today())
                ->count(),
        ];

        // 🕒 Fetch 5 most recent documents for the dashboard activity feed
        $recentDocuments = Document::with(['case.client', 'uploader'])
            ->latest()
            ->limit(5)
            ->get();

        return view('documents.workspace', compact('stats', 'recentDocuments'));
    }

    /**
     * Display the Document Generation Wizard.
     */
    public function generateWorkspace(Request $request)
    {
        $this->authorize('viewAny', Document::class);

        $templates = \App\Models\DocumentTemplate::latest()->get();
        $cases = \App\Models\LegalCase::with('client')->latest()->get();

        return view('documents.generate', compact('templates', 'cases'));
    }

    /**
     * Display a listing of documents (The Library).
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Document::class);

        $selectedClientId = $request->get('client_id');
        $clients = null;
        $documents = null;
        $selectedClient = null;

        if (!$selectedClientId) {
            // 👥 Stage 1: Choose Client
            $clientQuery = Client::withCount(['cases', 'documents'])->latest();
            if ($search = $request->get('search')) {
                $clientQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
            }
            $clients = $clientQuery->paginate(12)->withQueryString();
        } else {
            // 📄 Stage 2: Show Documents for Selected Client
            $selectedClient = Client::findOrFail($selectedClientId);
            
            $docQuery = Document::with(['case', 'uploader'])
                ->whereHas('case', function($q) use ($selectedClientId) {
                    $q->where('client_id', $selectedClientId);
                })
                ->latest();

            if ($search = $request->get('search')) {
                $docQuery->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('original_name', 'like', "%{$search}%");
                });
            }

            $documents = $docQuery->paginate(15)->withQueryString();
        }

        return view('documents.index', compact('clients', 'documents', 'selectedClient'));
    }

    /**
     * Store a newly created document in storage.
     */
    public function store(StoreDocumentRequest $request)
    {
        // 🛡️ Authorization Check
        $this->authorize('create', Document::class);

        try {
            $document = $this->service->store($request->validated() + ['file' => $request->file('file')]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Document uploaded successfully.',
                    'data'    => $document
                ], 201);
            }

            return back()->with('success', 'Document uploaded successfully.');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload document: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Failed to upload document.');
        }
    }

    /**
     * View the document online without downloading.
     */
    public function show($locale, Document $document)
    {
        $this->authorize('view', $document);
        $upload = app(\App\Services\Upload\UploadService::class);

        $path = $document->storage_path ?? $document->file_path;
        if (empty($path) || ! $upload->existsOnAny($path)) {
            abort(404, 'File not found on storage.');
        }

        // 🛡️ Audit Log: Viewed
        app(\App\Services\LegalAuditService::class)->log('document_viewed', $document);
        // Access logging (queued)
        $this->accessLogger->log($document, 'viewed');

        $content = null;
        $isText = str_contains($document->mime_type, 'text') || str_contains($document->mime_type, 'plain');

        if ($isText) {
            $content = $upload->getOnAny($path);
        }

        $document->load(['case.client', 'uploader']);

        return view('documents.show', compact('document', 'content', 'isText'));
    }

    /**
     * Download the requested document securely.
     */
    public function download($locale, Document $document)
    {
        // 🛡️ Authorization Check (Policy ensures same tenant)
        $this->authorize('view', $document);

        // Ensure we use the correct disk from DB or fallback resolver
        $upload = app(\App\Services\Upload\UploadService::class);
        $path = $document->storage_path ?? $document->file_path;

        if (empty($path) || ! $upload->existsOnAny($path)) {
            abort(404, 'File not found on storage.');
        }

        // 🛡️ Audit Log: Downloaded
        app(\App\Services\LegalAuditService::class)->log('document_downloaded', $document);
        // Access logging (queued)
        $this->accessLogger->log($document, 'downloaded');

        $local = $upload->getLocalPathForProcessingAny($path);
        return response()->download($local, $document->original_name ?? $document->name, [
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }
}
