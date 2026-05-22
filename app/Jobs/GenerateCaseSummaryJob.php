<?php

namespace App\Jobs;

use App\Models\LegalCase;
use App\Models\CaseAISummary;
use App\Models\AIGeneration;
use App\Services\AI\AIOrchestratorService;
use App\Services\AI\DTO\AIRequest;
use App\Traits\TenantAwareJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenerateCaseSummaryJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAwareJob;

    public $tries = 3;
    public $backoff = [60, 300, 900];
    public $timeout = 180;

    public function __construct(
        public int $caseId,
        public int $userId,
        public string $sourceHash,
        public int $summaryId
    ) {
        $this->captureTenantContext();
    }

    /**
     * The unique ID of the job.
     */
    public function uniqueId(): string
    {
        $tenantId = app()->bound('tenant') ? app('tenant')->id : 'system';
        return "{$tenantId}_{$this->caseId}_{$this->sourceHash}";
    }

    public function handle(AIOrchestratorService $orchestrator): void
    {
        $summaryRecord = CaseAISummary::withoutGlobalScopes()->find($this->summaryId);
        
        if (!$summaryRecord || $summaryRecord->status === 'completed') {
            return;
        }

        try {
            $this->restoreTenantContext();
            $summaryRecord->update(['status' => 'processing']);

            $case = LegalCase::withoutGlobalScopes()->with(['client', 'court', 'parties', 'hearings', 'documents', 'tasks'])->find($this->caseId);
            
            if (!$case) {
                throw new \Exception("Case not found.");
            }

            // Build rich case context
            $hearingList = $case->hearings->map(fn($h) => $h->hearing_date?->format('Y-m-d') . ': ' . ($h->title ?? $h->hearing_type?->value))->join("\n");
            $taskList = $case->tasks->map(fn($t) => '- ' . $t->title . ' (أجل: ' . ($t->due_date?->format('Y-m-d') ?? 'غير محدد') . ')')->join("\n");
            $docList = $case->documents->map(fn($d) => '- ' . $d->name . ($d->ai_summary ? ': ' . substr($d->ai_summary, 0, 100) : ''))->join("\n");

            $prompt = "أنت مساعد قانوني مغربي متخصص. لخص هذا الملف القضائي بشكل احترافي باللغة العربية الفصحى المغربية.\n\n"
                . "عنوان القضية: {$case->title}\n"
                . "رقم المرجع: {$case->reference_number}\n"
                . "الموكل: {$case->client?->name}\n"
                . "المحكمة: {$case->court?->name}\n"
                . "الحالة: {$case->status}\n"
                . "الجلسات:\n{$hearingList}\n"
                . "المهام:\n{$taskList}\n"
                . "الوثائق:\n{$docList}\n\n"
                . "اكتب ملخصاً قانونياً احترافياً يشمل: أهم الوقائع، الوضع الإجرائي الحالي، الإجراءات العاجلة، والتوصيات.";

            $request = new AIRequest(
                $prompt, 
                'أنت محامٍ مغربي محترف.', 
                ['temperature' => 0.3], 
                $case->tenant_id, 
                $this->userId, 
                'case_summary'
            );

            // Cost Observability via existing AIGeneration tracking handled by Orchestrator
            // Usually Orchestrator logs to AIGeneration, we can also extract token info.
            $response = $orchestrator->generateText($request);

            // Transactional versioning update
            DB::transaction(function () use ($summaryRecord, $case, $response) {
                // Mark previous 'is_latest' as false
                CaseAISummary::where('legal_case_id', $this->caseId)
                    ->where('id', '!=', $this->summaryId)
                    ->update(['is_latest' => false]);

                // Set new summary to completed and latest
                $summaryRecord->update([
                    'status' => 'completed',
                    'is_latest' => true,
                    'summary_content' => $response->text,
                    'generated_at' => now(),
                    'last_generated_at' => now(),
                    'tokens_used' => $response->tokenUsage ?? 0,
                    'model' => $response->modelUsed ?? 'default',
                    'provider' => $response->providerUsed ?? 'gemini',
                    'document_count' => $case->documents->count(),
                ]);
            });

            // Update Redis Hot Cache
            app(\App\Services\AI\CaseAISummaryService::class)->flushCache($case);

        } catch (\Exception $e) {
            Log::error("GenerateCaseSummaryJob failed: " . $e->getMessage());
            
            $summaryRecord->update([
                'status' => 'failed',
                'failure_reason' => $e->getMessage()
            ]);
            
            // Allow job to fail and trigger retry logic by re-throwing
            throw $e;
        }
    }
}
