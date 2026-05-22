<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\Hearing;
use App\Models\Task;
use App\Jobs\AI\ProcessDocumentOCRJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class AIDocumentIntelligenceController extends Controller
{
    /**
     * Trigger asynchronous OCR and structured extraction for a Document.
     */
    public function analyze(Request $request, Document $document)
    {
        // Enforce tenant isolation via global scopes automatically loaded or model ownership checks
        if ($document->tenant_id !== app('tenant_id')) {
            abort(403, 'Unauthorized access to document.');
        }

        // Dispatch async pipeline to Redis Isolated Queue 'ai'
        ProcessDocumentOCRJob::dispatch(
            $document->id,
            $document->tenant_id,
            auth()->id()
        );

        return response()->json([
            'success' => true,
            'message' => __('AI analysis and OCR extraction dispatched successfully.'),
            'data' => [
                'document_id' => $document->id,
                'status' => 'processing'
            ]
        ], 202);
    }

    /**
     * Retrieve suggested metadata extractions for a Document.
     */
    public function suggestions(Document $document)
    {
        if ($document->tenant_id !== app('tenant_id')) {
            abort(403, 'Unauthorized access to document.');
        }

        $meta = $document->generation_metadata ?? [];

        return response()->json([
            'success' => true,
            'data' => [
                'document_id' => $document->id,
                'ai_classification' => $meta['ai_classification'] ?? null,
                'ocr_confidence' => $meta['ocr_confidence'] ?? null,
                'ocr_text_length' => isset($meta['ocr_text']) ? strlen($meta['ocr_text']) : 0,
                'suggestions' => $meta['extracted_suggestions'] ?? null,
            ]
        ]);
    }

    /**
     * Human-in-the-Loop: Confirm CIN details to onboarding CRM.
     */
    public function confirmCin(Request $request, Document $document)
    {
        if ($document->tenant_id !== app('tenant_id')) {
            abort(403, 'Unauthorized access to document.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cin' => 'required|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Create new onboarding Client record safely using validated human input
            $client = new Client();
            $client->name = $validated['name'];
            $client->cin = strtoupper($validated['cin']);
            $client->address = $validated['address'];
            $client->notes = $validated['notes'] ?? __('Onboarded via AI OCR CIN Extractor.');
            $client->tenant_id = $document->tenant_id;
            $client->status = 'active';
            $client->save();

            // Mark document suggestions as confirmed to prevent double-confirmation
            $meta = $document->generation_metadata ?? [];
            $meta['confirmed_at'] = now()->toDateTimeString();
            $meta['confirmed_client_id'] = $client->id;
            $document->generation_metadata = $meta;
            $document->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => __('Client successfully onboarded and verified from CIN card.'),
                'data' => $client
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            Log::channel('single')->error("Confirm CIN failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('Failed to confirm onboarding: ') . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Human-in-the-Loop: Confirm Judgment summary and schedule hearings/appeal tasks.
     */
    public function confirmJudgment(Request $request, Document $document)
    {
        if ($document->tenant_id !== app('tenant_id')) {
            abort(403, 'Unauthorized access to document.');
        }

        $validated = $request->validate([
            'case_id' => 'required|exists:cases,id',
            'summary' => 'required|string',
            'next_hearing_date' => 'nullable|date',
            'appeal_deadline' => 'nullable|date',
            'create_hearing' => 'nullable|boolean',
            'create_appeal_task' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $case = LegalCase::where('tenant_id', $document->tenant_id)->findOrFail($validated['case_id']);
            $results = [];

            // 1. Create scheduled hearing if next_hearing_date is verified by human
            if (!empty($validated['next_hearing_date']) && ($validated['create_hearing'] ?? false)) {
                $hearing = new Hearing();
                $hearing->case_id = $case->id;
                $hearing->tenant_id = $document->tenant_id;
                $hearing->title = __('Scheduled Follow-up Hearing');
                $hearing->hearing_date = $validated['next_hearing_date'];
                $hearing->status = \App\Enums\HearingStatus::Scheduled;
                $hearing->hearing_type = \App\Enums\HearingType::Appeal;
                $hearing->procedural_notes = __('Automatically scheduled from AI Judgment summary. Raw summary: ') . $validated['summary'];
                $hearing->created_by = auth()->id();
                $hearing->save();
                
                $results['hearing_id'] = $hearing->id;
            }

            // 2. Create high priority appeal task if deadline is confirmed
            if (!empty($validated['appeal_deadline']) && ($validated['create_appeal_task'] ?? false)) {
                $task = new Task();
                $task->case_id = $case->id;
                $task->tenant_id = $document->tenant_id;
                $task->title = __('Urgent Appeal Filing Deadline');
                $task->description = __('AI Extracted Judgment Summary: ') . $validated['summary'];
                $task->priority = 'high';
                $task->status = 'pending';
                $task->due_date = $validated['appeal_deadline'];
                $task->assigned_to = auth()->id();
                $task->assigned_by = auth()->id();
                $task->save();

                $results['task_id'] = $task->id;
            }

            // Mark document suggestions as confirmed
            $meta = $document->generation_metadata ?? [];
            $meta['confirmed_at'] = now()->toDateTimeString();
            $meta['confirmed_case_id'] = $case->id;
            $document->generation_metadata = $meta;
            $document->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => __('Judgment details confirmed and mapped to case files successfully.'),
                'data' => $results
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            Log::channel('single')->error("Confirm Judgment failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('Failed to confirm judgment suggestions: ') . $e->getMessage()
            ], 500);
        }
    }
}
