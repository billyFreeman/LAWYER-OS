<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\LegalCase;
use App\Models\Court;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\Upload\UploadService;
use Illuminate\Support\Str;

class SmartDocumentUpload extends Component
{
    use WithFileUploads;

    public $file;
    public ?int $caseId = null;
    public string $documentName = '';
    
    // Steps: 1: upload, 2: processing, 3: review/done
    public int $step = 1;
    public ?int $documentId = null;
    public ?string $processingStatus = null;
    public ?array $extractedData = null;

    protected $rules = [
        'file' => 'required|file|max:20480|mimes:pdf,jpg,jpeg,png', // 20MB Max
        'documentName' => 'required|string|max:255',
        'caseId' => 'nullable|exists:cases,id',
    ];

    public function updatedFile()
    {
        if ($this->file) {
            $this->documentName = pathinfo($this->file->getClientOriginalName(), PATHINFO_FILENAME);
        }
    }

    public function processUpload()
    {
        if ($this->file) {
            try {
                // Pre-check if the temporary file is still physically available on the disk
                $this->file->getSize();
            } catch (\Exception $e) {
                $this->file = null;
                $this->addError('file', 'انتهت صلاحية الملف المؤقت المرفوع. يرجى إعادة اختيار الملف ورفعه.');
                return;
            }
        }

        $this->validate();

        $tenantId = auth()->user()->tenant_id;
        
        // Retrieve metadata BEFORE storing the file (to avoid UnableToRetrieveMetadata if Livewire moves/deletes temp file)
        $size = $this->file->getSize();
        $mimeType = $this->file->getMimeType();
        $originalName = $this->file->getClientOriginalName();
        $extension = $this->file->getClientOriginalExtension();

        // 1. Store File securely through a shared upload service.
        $uploadService = app(UploadService::class);
        $path = $uploadService->storeUploadedFile($this->file, 'documents', $tenantId);

        // 2. Create Document
        $document = new Document();
        $document->tenant_id = $tenantId;
        $document->uploaded_by = auth()->id();
        $document->case_id = $this->caseId;
        $document->name = $this->documentName;
        $document->original_name = $originalName;
        $document->file_path = $path;
        $document->mime_type = $mimeType;
        $document->size = $size;
        $document->ai_processing_status = \App\Enums\DocumentAIStatus::Pending;
        $document->save();

        $this->documentId = $document->id;
        $this->step = 2; // Move to Processing View

        // Nullify the temporary file property now that it has been stored permanently.
        // This prevents Livewire from trying to hydrate/inspect the missing temporary file on subsequent requests.
        $this->file = null;

        // 3. Dispatch AI Job
        \App\Jobs\AI\ProcessDocumentOCRJob::dispatch($document->id, $tenantId, auth()->id());
    }

    public function checkStatus()
    {
        if (!$this->documentId) return;

        $doc = Document::find($this->documentId);
        if ($doc) {
            $this->processingStatus = $doc->ai_processing_status->value;
            
            if (in_array($this->processingStatus, ['completed', 'requires_review', 'failed'])) {
                $this->step = 3;
                $this->extractedData = $doc->generation_metadata ?? [];
            }
        }
    }

    public function getActiveCasesProperty()
    {
        return LegalCase::where('tenant_id', auth()->user()->tenant_id)
            ->where('status', '!=', 'closed')
            ->get();
    }

    public function approve()
    {
        if (!$this->documentId) return;

        $doc = Document::find($this->documentId);
        if ($doc) {
            $meta = $doc->generation_metadata ?? [];
            $suggestions = $meta['extracted_suggestions'] ?? [];
            $classification = $doc->ai_classification ?? $meta['ai_classification'] ?? 'judgment';
            $tenantId = $doc->tenant_id;

            if ($classification === 'CIN_card') {
                $cin = strtoupper($suggestions['cin_number'] ?? '');
                $clientName = $suggestions['full_name'] ?? 'CIN Client ' . time();

                // Find existing client by name or cin under the current tenant
                $client = \App\Models\Client::where('tenant_id', $tenantId)
                    ->where(function($q) use ($clientName, $cin) {
                        $q->where('name', $clientName);
                        if (!empty($cin)) {
                            $q->orWhere('cin', $cin);
                        }
                    })
                    ->first();

                if (!$client) {
                    $client = new \App\Models\Client();
                    $client->tenant_id = $tenantId;
                    $client->name = $clientName;
                    $client->cin = $cin;
                    $client->address = $suggestions['address'] ?? '';
                    $client->status = 'active';
                    $client->save();
                }

                if ($doc->case_id) {
                    $case = $doc->case;
                    if ($case) {
                        $case->client_id = $client->id;
                        $case->save();
                    }
                }
            } else {
                // Register Court
                $court = null;
                $courtName = $suggestions['court_name'] ?? null;
                if (!empty($courtName)) {
                    $court = Court::where('name', $courtName)->first();
                    if (!$court) {
                        $court = Court::create([
                            'tenant_id' => $tenantId,
                            'name' => $courtName,
                            'type' => 'commercial',
                            'city' => 'الدار البيضاء',
                        ]);
                    }
                }

                // Register LegalCase
                $proceduralReference = $suggestions['procedural_reference'] ?? null;
                $case = null;
                if (!empty($proceduralReference)) {
                    $case = LegalCase::where('reference_number', $proceduralReference)->first();
                    if (!$case) {
                        // Determine Client Name from the first party in the extracted list
                        $clientName = 'موكل افتراضي (التحليل الذكي)';
                        $partiesList = $suggestions['parties'] ?? [];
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

                        $case = LegalCase::create([
                            'tenant_id' => $tenantId,
                            'client_id' => $client->id,
                            'reference_number' => $proceduralReference,
                            'title' => 'ملف رقم: ' . $proceduralReference,
                            'description' => $suggestions['summary'] ?? 'ملف مضاف تلقائياً عبر التحليل الذكي للأحكام.',
                            'status' => 'open',
                            'priority' => 'medium',
                            'court_id' => $court ? $court->id : null,
                            'started_at' => now(),
                        ]);
                    } else {
                        if ($court && empty($case->court_id)) {
                            $case->court_id = $court->id;
                            $case->save();
                        }
                    }
                }

                // Register Parties (Atraf) in case_parties table
                if ($case) {
                    $partiesList = $suggestions['parties'] ?? [];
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

                if ($case) {
                    $doc->case_id = $case->id;
                }

                // Trigger deadlines
                $caseId = $doc->case_id ?? ($case ? $case->id : null);
                if ($caseId) {
                    event(new \App\Events\AI\AIDeadlineExtracted(
                        (int) $tenantId,
                        (int) $caseId,
                        [
                            'next_hearing_date'  => $suggestions['next_hearing_date'] ?? null,
                            'appeal_deadline'    => $suggestions['appeal_deadline'] ?? null,
                            'create_hearing'     => !empty($suggestions['next_hearing_date']),
                            'create_appeal_task' => !empty($suggestions['appeal_deadline']),
                            'summary'            => $suggestions['summary'] ?? '',
                        ]
                    ));
                }
            }

            // Save document updates
            if ($classification === 'CIN_card') {
                $doc->ai_summary = "بطاقة التعريف الوطنية المغربية للعميل: " . ($suggestions['full_name'] ?? '') . " (رقم: " . strtoupper($suggestions['cin_number'] ?? '') . ")";
                $doc->extracted_deadlines = [
                    'dob' => $suggestions['dob'] ?? '',
                ];
            } else {
                $doc->ai_summary = $suggestions['summary'] ?? '';
                $doc->extracted_deadlines = [
                    'next_hearing_date' => $suggestions['next_hearing_date'] ?? $suggestions['hearing_date'] ?? '',
                    'appeal_deadline' => $suggestions['appeal_deadline'] ?? '',
                    'execution_deadline' => $suggestions['execution_deadline'] ?? '',
                ];
            }

            $doc->ai_processing_status = \App\Enums\DocumentAIStatus::Completed;
            $doc->save();

            session()->flash('success', 'تم اعتماد بيانات المستند وتسجيل القضية والمحكمة بنجاح في النظام!');
            $this->redirect(route('documents.workspace', ['locale' => app()->getLocale()]));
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
        return view('livewire.smart-document-upload');
    }
}
