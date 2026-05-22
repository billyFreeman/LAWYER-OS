<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\Client;
use App\Models\Hearing;
use App\Models\Task;
use App\Models\Court;
use App\Models\LegalCase;
use App\Services\AI\Observability\AIApprovalAuditService;
use App\Events\AI\AISuggestionApproved;
use App\Events\AI\AISuggestionRejected;
use App\Events\AI\AIDeadlineExtracted;
use App\Jobs\AI\RetryDocumentAIProcessingJob;
use Livewire\Component;
use Illuminate\Support\Facades\Request;

class DocumentIntelligenceReview extends Component
{
    public int $documentId = 0;
    public Document $document;

    // Editor fields
    public string $classification = '';
    public array $suggestions = [];
    public float $confidence = 1.0;
    
    // UI tracking flags
    public bool $isSaving = false;
    public string $auditAction = ''; // approved, rejected, override
    public string $currentStep = 'review'; // 'review', 'link_client', 'create_case'

    /**
     * Mount using route model binding — {document} in the route maps to Document $document.
     */
    public function mount(Document $document): void
    {
        // Tenant isolation check — ensure the document belongs to the current tenant
        abort_if($document->tenant_id !== auth()->user()->tenant_id, 403);

        $this->documentId = $document->id;
        $this->document = $document;
        
        $meta = $document->generation_metadata ?? [];
        $this->classification = $document->ai_classification ?? $meta['ai_classification'] ?? 'judgment';
        $this->suggestions = $meta['extracted_suggestions'] ?? [];
        $this->confidence = $document->ai_confidence_score ?? $this->suggestions['confidence'] ?? 1.0;
    }

    /**
     * Transition wizard steps.
     */
    public function setStep(string $step): void
    {
        $this->currentStep = $step;
    }

    /**
     * Submit manual overrides and apply suggestions to CRM or calendar.
     */
    public function approve(): void
    {
        $this->isSaving = true;

        try {
            $originalMeta = $this->document->generation_metadata ?? [];
            $originalSuggestions = $originalMeta['extracted_suggestions'] ?? [];
            
            // 1. Audit check to determine override action type
            $hasOverride = false;
            foreach ($this->suggestions as $key => $value) {
                $orig = $originalSuggestions[$key] ?? '';
                if (is_array($orig)) {
                    if (json_encode($orig) !== json_encode($value)) {
                        $hasOverride = true;
                    }
                } else {
                    if ((string) $orig !== (string) $value) {
                        $hasOverride = true;
                    }
                }
            }

            $action = $hasOverride ? 'override' : 'approved';
            
            // 2. Perform physical mapping integrations
            if ($this->classification === 'CIN_card') {
                $this->applyCinToCRM();
            } else {
                $this->applyJudgmentToLitigation();
            }

            // 3. Write strict Audit records
            $auditService = app(AIApprovalAuditService::class);
            if ($action === 'override') {
                $auditService->logOverride(
                    $this->document,
                    $this->classification === 'CIN_card' ? 'cin_onboard' : 'judgment_confirm',
                    $originalSuggestions,
                    $this->suggestions,
                    ['confidence' => $this->confidence]
                );
            } else {
                $auditService->logApproval(
                    $this->document,
                    $this->classification === 'CIN_card' ? 'cin_onboard' : 'judgment_confirm',
                    $originalSuggestions,
                    $this->suggestions,
                    ['confidence' => $this->confidence]
                );
            }

            // 4. Update Document Model AI status
            $this->document->ai_processing_status = \App\Enums\DocumentAIStatus::Completed;
            
            // Update suggestions inside metadata
            $meta = $this->document->generation_metadata ?? [];
            $meta['extracted_suggestions'] = $this->suggestions;
            $this->document->generation_metadata = $meta;
            $this->document->save();

            // 5. Fire decoupled Domain events
            event(new AISuggestionApproved(
                (int) $this->document->tenant_id,
                (int) (auth()->id() ?? 1),
                $this->document,
                $this->classification === 'CIN_card' ? 'cin_onboard' : 'judgment_confirm',
                $originalSuggestions,
                $this->suggestions,
                ['confidence' => $this->confidence]
            ));

            session()->flash('success', __('documents.generate.generated_success_desc'));
            
            $this->redirect(route('documents.workspace', ['locale' => app()->getLocale()]));

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to approve suggestions: ' . $e->getMessage());
        } finally {
            $this->isSaving = false;
        }
    }

    /**
     * Reject suggestions, transition status, and fire rejection events.
     */
    public function reject(): void
    {
        $this->isSaving = true;

        try {
            $originalMeta = $this->document->generation_metadata ?? [];
            $originalSuggestions = $originalMeta['extracted_suggestions'] ?? [];

            // 1. Audit Log Rejection
            $auditService = app(AIApprovalAuditService::class);
            $auditService->logRejection(
                $this->document,
                $this->classification === 'CIN_card' ? 'cin_onboard' : 'judgment_confirm',
                $originalSuggestions,
                ['confidence' => $this->confidence]
            );

            // 2. Set status to RequiresReview or failed to prevent unsafe automation
            $this->document->ai_processing_status = \App\Enums\DocumentAIStatus::RequiresReview;
            $this->document->ai_error_message = 'AI suggestion was manually rejected by lawyer.';
            $this->document->save();

            // 3. Fire decoupled event
            event(new AISuggestionRejected(
                (int) $this->document->tenant_id,
                (int) (auth()->id() ?? 1),
                $this->document,
                $this->classification === 'CIN_card' ? 'cin_onboard' : 'judgment_confirm',
                $originalSuggestions
            ));

            session()->flash('info', 'AI suggestions successfully rejected.');
            
            $this->redirect(route('documents.workspace', ['locale' => app()->getLocale()]));

        } catch (\Exception $e) {
            session()->flash('error', 'Rejection logging failed: ' . $e->getMessage());
        } finally {
            $this->isSaving = false;
        }
    }

    /**
     * Re-dispatch AI processing pipeline.
     */
    public function retry(): void
    {
        RetryDocumentAIProcessingJob::dispatch(
            $this->document->id,
            $this->document->tenant_id,
            auth()->id()
        );

        session()->flash('info', __('documents.ai_status.queued'));
        
        $this->redirect(route('documents.workspace', ['locale' => app()->getLocale()]));
    }

    /**
     * Maps Moroccan CIN to Client CRM records.
     */
    protected function applyCinToCRM(): void
    {
        $client = new Client();
        $client->tenant_id = $this->document->tenant_id;
        $client->name = $this->suggestions['full_name'] ?? 'CIN Client ' . time();
        $client->cin = strtoupper($this->suggestions['cin_number'] ?? '');
        $client->address = $this->suggestions['address'] ?? '';
        $client->status = 'active';
        $client->save();
        
        // Relate the document's parent case to this client if needed, or simply save the client
        if ($this->document->case) {
            $case = $this->document->case;
            $case->client_id = $client->id;
            $case->save();
        }
    }

    /**
     * Maps judgments to scheduled hearings and high-priority deadline tasks.
     * Automatically registers Court and LegalCase under the tenant if they do not exist.
     */
    protected function applyJudgmentToLitigation(): void
    {
        $tenantId = $this->document->tenant_id;
        $court = null;

        // 1. Resolve or Create Court
        $courtName = $this->suggestions['court_name'] ?? null;
        if (!empty($courtName)) {
            $court = Court::where('name', $courtName)->first();
            if (!$court) {
                $court = Court::create([
                    'tenant_id' => $tenantId,
                    'name' => $courtName,
                    'type' => 'commercial', // default
                    'city' => 'الدار البيضاء', // default Moroccan city
                ]);
            }
        }

        // 2. Resolve or Create Client & LegalCase
        $proceduralReference = $this->suggestions['procedural_reference'] ?? null;
        $case = null;
        if (!empty($proceduralReference)) {
            $case = LegalCase::where('reference_number', $proceduralReference)->first();
            if (!$case) {
                // Determine Client Name from the first party in the extracted list
                $clientName = 'موكل افتراضي (التحليل الذكي)';
                $partiesList = $this->suggestions['parties'] ?? [];
                if (!empty($partiesList) && is_array($partiesList)) {
                    $firstParty = trim($partiesList[0]);
                    if (!empty($firstParty)) {
                        $parsed = $this->parsePartyString($firstParty);
                        $clientName = $parsed['name'];
                    }
                }

                // Find or create the client under this tenant
                $client = \App\Models\Client::where('tenant_id', $tenantId)
                    ->where('name', $clientName)
                    ->first();
                if (!$client) {
                    $client = \App\Models\Client::create([
                        'tenant_id' => $tenantId,
                        'name' => $clientName,
                        'type' => \App\Enums\ClientType::INDIVIDUAL,
                        'status' => 'active',
                        'address' => 'الدار البيضاء',
                    ]);
                }

                // If it doesn't exist, we create a new case under this tenant
                $case = LegalCase::create([
                    'tenant_id' => $tenantId,
                    'client_id' => $client->id,
                    'reference_number' => $proceduralReference,
                    'title' => 'ملف رقم: ' . $proceduralReference,
                    'description' => $this->suggestions['summary'] ?? 'ملف مضاف تلقائياً عبر التحليل الذكي للأحكام.',
                    'status' => 'open',
                    'priority' => 'medium',
                    'court_id' => $court ? $court->id : null,
                    'started_at' => now(),
                ]);
            } else {
                // If it already exists, update its court if it's not set
                if ($court && empty($case->court_id)) {
                    $case->court_id = $court->id;
                    $case->save();
                }
            }
        }

        // 3. Register Parties (Atraf) in case_parties table
        if ($case) {
            $partiesList = $this->suggestions['parties'] ?? [];
            if (!empty($partiesList) && is_array($partiesList)) {
                foreach ($partiesList as $partyStr) {
                    $partyStr = trim($partyStr);
                    if (empty($partyStr)) continue;

                    $parsed = $this->parsePartyString($partyStr);
                    $type = $parsed['type'];
                    $cleanName = $parsed['name'];

                    // Link the party to the client if names match or if client with this name exists
                    $linkedClientId = null;
                    if (isset($client) && $cleanName === $client->name) {
                        $linkedClientId = $client->id;
                    } else {
                        $existingClient = \App\Models\Client::where('name', $cleanName)->first();
                        if ($existingClient) {
                            $linkedClientId = $existingClient->id;
                        }
                    }

                    // Check if this CaseParty already exists to prevent duplicate entries
                    $exists = \App\Models\CaseParty::where('case_id', $case->id)
                        ->where('full_name', $cleanName)
                        ->where('type', $type)
                        ->exists();

                    if (!$exists) {
                        \App\Models\CaseParty::create([
                            'tenant_id' => $tenantId,
                            'case_id' => $case->id,
                            'client_id' => $linkedClientId,
                            'type' => $type,
                            'full_name' => $cleanName,
                        ]);
                    }
                }
            }
        }

        // 4. Link Document to the resolved/created case if not linked
        if ($case) {
            $this->document->case_id = $case->id;
        }

        // 4. Trigger Deadline Extracted Event if we have a case_id
        $caseId = $this->document->case_id ?? ($case ? $case->id : null);
        if ($caseId) {
            event(new AIDeadlineExtracted(
                (int) $tenantId,
                (int) $caseId,
                [
                    'next_hearing_date'  => $this->suggestions['next_hearing_date'] ?? null,
                    'appeal_deadline'    => $this->suggestions['appeal_deadline'] ?? null,
                    'create_hearing'     => !empty($this->suggestions['next_hearing_date']),
                    'create_appeal_task' => !empty($this->suggestions['appeal_deadline']),
                    'summary'            => $this->suggestions['summary'] ?? '',
                ]
            ));
        }
    }

    /**
     * Parse party string to extract role and clean name.
     */
    private function parsePartyString(string $partyStr): array
    {
        $partyStr = trim($partyStr);
        $type = 'plaintiff'; 
        $cleanName = $partyStr;

        if (preg_match('/(?:المدعى\s+عليه|المدعى\s+عليها|المدعى\s+عليهم|المدعى\s+عليهن|مدعى\s+عليه|مدعى\s+عليها|defendant|défendeur)/iu', $partyStr)) {
            $type = 'defendant';
        } elseif (preg_match('/(?:شاهد|شاهدة|شاهدون|شاهدات|witness|témoin)/iu', $partyStr)) {
            $type = 'witness';
        } elseif (preg_match('/(?:وكيل|نائب|ممثل|representative|représentant)/iu', $partyStr)) {
            $type = 'representative';
        } elseif (preg_match('/(?:المدعي|المدعية|المدعون|المدعيات|مدعي|مدعية|plaintiff|demandeur)/iu', $partyStr)) {
            $type = 'plaintiff';
        }

        // Clean prefixes
        $cleanName = preg_replace('/^(?:المدعي|المدعية|المدعون|المدعيات|مدعي|مدعية|المدعى\s+عليه|المدعى\s+عليها|المدعى\s+عليهم|المدعى\s+عليهن|مدعى\s+عليه|مدعى\s+عليها|شاهد|شاهدة|وكيل|نائب|ممثل|plaintiff|demandeur|defendant|défendeur|witness|témoin|representative|représentant)\s*[:：-]?\s*/iu', '', $cleanName);

        // Clean suffixes
        $cleanName = preg_replace('/\s*[(（]?(?:المدعي|المدعية|المدعون|المدعيات|مدعي|مدعية|المدعى\s+عليه|المدعى\s+عليها|المدعى\s+عليهم|المدعى\s+عليهن|مدعى\s+عليه|مدعى\s+عليها|شاهد|شاهدة|وكيل|نائب|ممثل|plaintiff|demandeur|defendant|défendeur|witness|témoin|representative|représentant)[)）]?\s*$/iu', '', $cleanName);
        
        $cleanName = trim($cleanName, " \t\n\r\0\x0B:-：");

        return [
            'type' => $type,
            'name' => $cleanName
        ];
    }

    public function render()
    {
        return view('livewire.document-intelligence-review', [
            'document' => $this->document,
        ])->layout('layouts.app');
    }
}
