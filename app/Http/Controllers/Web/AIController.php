<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AIGeneration;
use App\Models\LegalCase;
use App\Services\AI\AIService;
use App\Jobs\GenerateAutofillSuggestionsJob;
use App\Jobs\GenerateClauseJob;
use App\Jobs\GenerateDocumentDraftJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AIController extends Controller
{
    public function __construct(
        protected AIService $aiService
    ) {}

    /**
     * Dispatch an Autofill AI request.
     */
    public function autofill(Request $request, LegalCase $case)
    {
        Gate::authorize('view', $case);

        $validated = $request->validate([
            'missing_variables' => 'required|array',
            'template_context' => 'required|string',
        ]);

        $generation = $this->aiService->createGenerationRecord('autofill', [
            'case_id' => $case->id,
            'missing_variables' => $validated['missing_variables'],
        ]);

        GenerateAutofillSuggestionsJob::dispatch(
            $generation->id,
            $case->toArray(),
            $case->client ? $case->client->toArray() : [],
            $validated['missing_variables'],
            $validated['template_context']
        );

        return response()->json(['generation_id' => $generation->id]);
    }

    /**
     * Dispatch a Clause Generation AI request.
     */
    public function generateClause(Request $request)
    {
        // Enforce RBAC at the controller level
        if (auth()->user()->role === 'client') {
            abort(403, 'Clients cannot access AI features.');
        }

        $validated = $request->validate([
            'jurisdiction' => 'required|string',
            'language' => 'required|string',
            'document_type' => 'required|string',
            'clause_type' => 'required|string',
            'context' => 'nullable|array',
        ]);

        $generation = $this->aiService->createGenerationRecord('clause_generation', $validated);

        GenerateClauseJob::dispatch(
            $generation->id,
            $validated['jurisdiction'],
            $validated['language'],
            $validated['document_type'],
            $validated['clause_type'],
            $validated['context'] ?? []
        );

        return response()->json(['generation_id' => $generation->id]);
    }

    /**
     * Dispatch a Document Draft AI request.
     */
    public function generateDraft(Request $request)
    {
        if (auth()->user()->role === 'client') {
            abort(403, 'Clients cannot access AI features.');
        }

        $validated = $request->validate([
            'document_type' => 'required|string',
            'jurisdiction' => 'required|string',
            'language' => 'required|string',
            'case_details' => 'required|array',
            'goals' => 'required|array',
            'ai_instructions' => 'nullable|string|max:5000',
        ]);

        $generation = $this->aiService->createGenerationRecord('document_draft', $validated);

        GenerateDocumentDraftJob::dispatch(
            $generation->id,
            $validated['document_type'],
            $validated['jurisdiction'],
            $validated['language'],
            $validated['case_details'],
            $validated['goals'],
            $validated['ai_instructions'] ?? ''
        );

        return response()->json(['generation_id' => $generation->id]);
    }

    /**
     * Get the status of an AI generation request securely.
     */
    public function status(int $id)
    {
        $generation = AIGeneration::findOrFail($id);

        // Security Validation
        if ($generation->tenant_id !== tenant()) {
            abort(403, 'Unauthorized access to AI generation record.');
        }

        // Optional: Ensure only the creator or an admin can view the status
        if ($generation->user_id !== auth()->id() && auth()->user()->role !== 'admin' && auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized access to AI generation record.');
        }

        return response()->json([
            'id' => $generation->id,
            'status' => $generation->status,
            'response' => $generation->response,
            'error_message' => $generation->error_message,
        ]);
    }
}
