<?php

namespace App\Livewire\CRM;

use App\Models\Client;
use App\Models\ClientAIExtraction;
use App\Models\ClientAIExtractionAudit;
use App\Jobs\AI\ProcessClientIntakeOCRJob;
use App\Services\CRM\ClientDuplicateDetectionService;
use App\Services\CRM\ClientAvatarService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClientForm extends Component
{
    use WithFileUploads;

    // Dual-Sided Card Files (Traditional Uploads)
    public $cin_front;
    public $cin_back;

    // Secure temporary paths
    public $uploadedFrontPath;
    public $uploadedBackPath;

    public $sessionUuid;
    public $extractionId;
    public $processingStatus = 'idle'; // idle, processing, completed, failed
    public $processingStage = 0; // 0 to 6 stages: upload, ocr, ai, duplicates, ready
    
    // Suggestion review DTOs
    public $suggestions = [];
    
    // Final CRM fields (Form State)
    public $name = '';
    public $email = '';
    public $phone = '';
    public $type = 'individual'; // individual, corporate
    public $cin = '';
    public $rc = '';
    public $patent = '';
    public $cnss_number = '';
    public $ice = '';
    public $address = '';
    public $status = 'active';
    public $notes = '';
    
    // Extracted Identity meta fields
    public string $documentType = 'cin';
    public $birth_date = '';
    public $nationality = '';
    
    // Representative fields
    public $hasRepresentative = false;
    public $representativeName = '';
    
    // Duplicate match alerts
    public $duplicates = [];

    // Duplicate Registration Action
    public $existingClientId = null;
    public $existingClientName = null;

    // Face 2 Missing Warning
    public $missingAddressWarning = false;

    // Camera Active Slot
    public $cameraSlot = 'front'; // front, back

    public $isManual = false;

    public function mount($isManual = false)
    {
        $this->isManual = $isManual;
        $this->sessionUuid = (string) Str::uuid();
        $this->type = \App\Enums\ClientType::INDIVIDUAL->value;
    }

    public function getFrontPreviewUrl()
    {
        if (!$this->cin_front) return null;
        try {
            if (method_exists($this->cin_front, 'temporaryUrl') && method_exists($this->cin_front, 'previewable')) {
                if ($this->cin_front->previewable()) {
                    return $this->cin_front->temporaryUrl();
                }
            }
        } catch (\Exception $e) {
            // Suppress and fallback gracefully
        }
        return null;
    }

    public function getBackPreviewUrl()
    {
        if (!$this->cin_back) return null;
        try {
            if (method_exists($this->cin_back, 'temporaryUrl') && method_exists($this->cin_back, 'previewable')) {
                if ($this->cin_back->previewable()) {
                    return $this->cin_back->temporaryUrl();
                }
            }
        } catch (\Exception $e) {
            // Suppress and fallback gracefully
        }
        return null;
    }

    /**
     * Triggered when Front Upload is selected.
     */
    public function updatedCinFront()
    {
        $this->validate([
            'cin_front' => 'image|mimes:jpeg,png,jpg,webp|max:12288'
        ]);

        $tenantId = auth()->user()->tenant_id;
        $this->uploadedFrontPath = app(\App\Services\Upload\UploadService::class)->storeUploadedFile($this->cin_front, 'private', $tenantId);
        $this->processingStage = 1;
    }

    /**
     * Triggered when Back Upload is selected.
     */
    public function updatedCinBack()
    {
        $this->validate([
            'cin_back' => 'image|mimes:jpeg,png,jpg,webp|max:12288'
        ]);

        $tenantId = auth()->user()->tenant_id;
        $this->uploadedBackPath = app(\App\Services\Upload\UploadService::class)->storeUploadedFile($this->cin_back, 'private', $tenantId);
        $this->processingStage = 1;
    }

    /**
     * Camera Capture triggers.
     */
    public function triggerCameraCaptureFront($dataUrl)
    {
        if (empty($dataUrl)) return;

        $image = str_replace('data:image/png;base64,', '', $dataUrl);
        $image = str_replace(' ', '+', $image);
        $imageName = 'capture_front_' . time() . '.png';
        
        $tenantId = auth()->user()->tenant_id;
        $content = base64_decode($image);
        $this->uploadedFrontPath = app(\App\Services\Upload\UploadService::class)->storeRaw($content, 'private', 'png', $tenantId);
        $this->processingStage = 1;
    }

    public function triggerCameraCaptureBack($dataUrl)
    {
        if (empty($dataUrl)) return;

        $image = str_replace('data:image/png;base64,', '', $dataUrl);
        $image = str_replace(' ', '+', $image);
        $imageName = 'capture_back_' . time() . '.png';
        
        $tenantId = auth()->user()->tenant_id;
        $content = base64_decode($image);
        $this->uploadedBackPath = app(\App\Services\Upload\UploadService::class)->storeRaw($content, 'private', 'png', $tenantId);
        $this->processingStage = 1;
    }

    /**
     * Dispatch merged front + back background OCR job.
     */
    public function startOcrProcessing()
    {
        $storedPaths = [];
        if ($this->uploadedFrontPath) {
            $storedPaths['front'] = $this->uploadedFrontPath;
        }
        if ($this->uploadedBackPath) {
            $storedPaths['back'] = $this->uploadedBackPath;
        }

        if (empty($storedPaths)) {
            session()->flash('error', 'الرجاء تحميل الوجه الأمامي أو الخلفي للبطاقة أولاً.');
            return;
        }

        $this->processingStatus = 'processing';
        $this->processingStage = 2; // Stage 2: OCR Processing
        $this->missingAddressWarning = false;

        // Determine if back side is missing for address warning
        if (!isset($storedPaths['back'])) {
            $this->missingAddressWarning = true;
        }

        $tenantId = auth()->user()->tenant_id;
        
        // Determine initial type based on file hints or defaults
        $extractionType = 'cin';
        foreach ($storedPaths as $path) {
            if (Str::contains(strtolower($path), ['rc', 'patent', 'ice', 'cnss', 'company'])) {
                $extractionType = 'company';
            }
        }

        $extraction = ClientAIExtraction::create([
            'tenant_id' => $tenantId,
            'user_id' => auth()->id(),
            'session_uuid' => $this->sessionUuid,
            'uploaded_files' => $storedPaths,
            'extraction_type' => $extractionType,
            'processing_status' => 'pending',
        ]);

        $this->extractionId = $extraction->id;

        // Dispatch background queue job
        ProcessClientIntakeOCRJob::dispatch($extraction->id, $tenantId, auth()->id())
            ->onQueue('ai');
    }

    /**
     * Poll status of background AI job.
     */
    public function checkProcessingStatus()
    {
        if (!$this->extractionId || $this->processingStatus !== 'processing') {
            return;
        }

        $extraction = ClientAIExtraction::find($this->extractionId);
        if (!$extraction) return;

        if ($extraction->processing_status === 'completed') {
            $this->processingStage = 6; // Ready for review!
            $this->processingStatus = 'completed';
            $this->documentType = $extraction->extraction_type;
            
            // Map merged payload suggestions to review DTO array
            $this->suggestions = $extraction->merged_payload ?? [];
            
            // Auto check duplicate on the initial extracted name/cin/rc
            $this->runDuplicateDetection();
        } elseif ($extraction->processing_status === 'failed') {
            $this->processingStatus = 'failed';
        } else {
            // Increment visual pipeline stages organically during polling
            if ($this->processingStage < 5) {
                $this->processingStage++;
            }
        }
    }

    /**
     * Apply suggestion field by field or fully.
     */
    public function toggleSuggestion($index)
    {
        if (!isset($this->suggestions[$index])) return;

        $suggestion = $this->suggestions[$index];
        $field = $suggestion['field'];
        $val = $suggestion['value'];

        $this->suggestions[$index]['approved'] = !$this->suggestions[$index]['approved'];

        if ($this->suggestions[$index]['approved']) {
            if ($field === 'name') $this->name = $val;
            if ($field === 'email') $this->email = $val;
            if ($field === 'phone') $this->phone = $val;
            if ($field === 'address') $this->address = $val;
            if ($field === 'birth_date') $this->birth_date = $val;
            if ($field === 'nationality') $this->nationality = $val;
            if ($field === 'cin' && $this->documentType === 'cin') {
                $this->cin = $val;
                $this->type = 'individual';
            }
            if ($field === 'rc' && $this->documentType === 'company') {
                $this->rc = $val;
                $this->type = 'corporate';
            }
            if ($field === 'patent' && $this->documentType === 'company') $this->patent = $val;
            if ($field === 'cnss_number' && $this->documentType === 'company') $this->cnss_number = $val;
            if ($field === 'ice' && $this->documentType === 'company') {
                $this->ice = $val;
                $this->type = 'corporate';
            }
            if ($field === 'company_representative_payload' && $this->documentType === 'company') {
                $this->hasRepresentative = true;
                $this->representativeName = $val;
            }
        }

        $this->runDuplicateDetection();
    }

    /**
     * Apply all suggestions with high confidence.
     */
    public function applyAllSuggestions()
    {
        foreach ($this->suggestions as $index => $suggestion) {
            if (!$suggestion['approved']) {
                $this->toggleSuggestion($index);
            }
        }
    }

    /**
     * Real-time auto-duplicate detector.
     */
    public function updated($propertyName)
    {
        if (in_array($propertyName, ['name', 'cin', 'rc', 'phone'])) {
            $this->runDuplicateDetection();
        }
    }

    protected function runDuplicateDetection()
    {
        $detector = app(ClientDuplicateDetectionService::class);
        $result = $detector->detect([
            'name' => $this->name,
            'cin' => $this->cin,
            'rc' => $this->rc,
            'phone' => $this->phone
        ]);

        $this->duplicates = $result['matches'] ?? [];
    }

    /**
     * Reset the intake modal state.
     */
     /**
     * Reset the intake modal state.
     */
    public function retryIntake()
    {
        $this->uploadedFrontPath = null;
        $this->uploadedBackPath = null;
        $this->cin_front = null;
        $this->cin_back = null;
        $this->extractionId = null;
        $this->processingStatus = 'idle';
        $this->processingStage = 0;
        $this->suggestions = [];
        $this->duplicates = [];
        $this->existingClientId = null;
        $this->existingClientName = null;
        $this->missingAddressWarning = false;
        $this->documentType = 'cin';
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->cin = '';
        $this->rc = '';
        $this->patent = '';
        $this->cnss_number = '';
        $this->ice = '';
        $this->address = '';
        $this->birth_date = '';
        $this->nationality = '';
        $this->notes = '';
    }

    /**
     * Submit CRM record creation with strict multi-tenant validations.
     */
    public function save()
    {
        // Enforce alignment before validation
        $this->type = $this->documentType === 'cin' ? 'individual' : 'corporate';

        // Apply strict validation rules based on Document Type
        if ($this->documentType === 'cin') {
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:100',
                'address' => 'nullable|string',
                'cin' => ['nullable', 'string', 'regex:/^[A-Z]{1,2}[0-9]{4,8}$/i'],
                'status' => 'required|string|in:active,pending',
            ]);

            // Clear corporate fields completely
            $this->rc = null;
            $this->patent = null;
            $this->cnss_number = null;
            $this->ice = null;
            $this->hasRepresentative = false;
            $this->representativeName = '';

            // Construct Arabic metadata notes
            $metaNotes = [];
            if (!empty($this->birth_date)) {
                $metaNotes[] = "تاريخ الازدياد: " . $this->birth_date;
            }
            if (!empty($this->nationality)) {
                $metaNotes[] = "الجنسية: " . $this->nationality;
            }
            if (!empty($metaNotes)) {
                $this->notes = implode("\n", $metaNotes) . ($this->notes ? "\n\n" . $this->notes : "");
            }
        } else {
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:100',
                'address' => 'nullable|string',
                'rc' => 'nullable|string|max:50',
                'patent' => 'nullable|string|max:50',
                'cnss_number' => 'nullable|string|max:50',
                'ice' => 'nullable|string|max:50',
                'status' => 'required|string|in:active,pending',
            ]);

            // Clear individual fields completely
            $this->cin = null;
            $this->birth_date = null;
            $this->nationality = null;
            
            // Append ICE to notes if present
            if (!empty($this->ice)) {
                $this->notes = "ICE: " . $this->ice . ($this->notes ? "\n" . $this->notes : "");
            }
        }

        $tenantId = auth()->user()->tenant_id;

        // --- DUPLICATE CHECK ---
        if ($this->documentType === 'cin' && !empty($this->cin)) {
            $existing = Client::withTrashed()->where('tenant_id', $tenantId)->where('cin', $this->cin)->first();
            if ($existing && !$this->existingClientId) {
                $this->existingClientId = $existing->id;
                $this->existingClientName = $existing->name . ($existing->trashed() ? ' (محذوف)' : '');
                return; // Stop execution and show prompt
            }
        } elseif ($this->documentType === 'company' && !empty($this->rc)) {
            $existing = Client::withTrashed()->where('tenant_id', $tenantId)->where('rc', $this->rc)->first();
            if ($existing && !$this->existingClientId) {
                $this->existingClientId = $existing->id;
                $this->existingClientName = $existing->name . ($existing->trashed() ? ' (محذوف)' : '');
                return; // Stop execution and show prompt
            }
        }
        // -----------------------

        DB::transaction(function () use ($tenantId) {
            $clientUuid = (string) Str::uuid();

            // Run client avatar extraction and permanent secure photo saving
            $avatarService = app(ClientAvatarService::class);
            $paths = $avatarService->processIntakeImages(
                $this->uploadedFrontPath,
                $this->uploadedBackPath,
                $tenantId,
                $clientUuid
            );

            // 1. Create client
            $client = Client::create([
                'tenant_id' => $tenantId,
                'user_id' => auth()->id(),
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'type' => $this->type,
                'cin' => $this->cin,
                'rc' => $this->rc,
                'patent' => $this->patent,
                'cnss_number' => $this->cnss_number,
                'status' => $this->status,
                'notes' => $this->notes,
                'avatar_path' => $paths['avatar_path'] ?? null,
                'cin_front_path' => $paths['cin_front_path'] ?? null,
                'cin_back_path' => $paths['cin_back_path'] ?? null,
            ]);

            // 2. Audit corrected suggestions
            if ($this->extractionId) {
                $extraction = ClientAIExtraction::find($this->extractionId);
                if ($extraction) {
                    $extraction->approved_at = now();
                    $extraction->save();

                    // Track changes
                    foreach ($this->suggestions as $s) {
                        $field = $s['field'];
                        $original = $s['value'];
                        $corrected = $this->{$field} ?? null;
                        if ($field === 'company_representative_payload') {
                            $corrected = $this->representativeName;
                        }

                        // Create audit trail log
                        ClientAIExtractionAudit::create([
                            'tenant_id' => $tenantId,
                            'user_id' => auth()->id(),
                            'client_ai_extraction_id' => $extraction->id,
                            'field_key' => $field,
                            'original_value' => $original,
                            'corrected_value' => $corrected,
                            'confidence_score' => $s['confidence'] ?? 100.0,
                        ]);
                    }
                }
            }

            // 3. Create corporate owner relationship if checked
            if ($this->type === 'corporate' && $this->hasRepresentative && !empty($this->representativeName)) {
                Client::create([
                    'tenant_id' => $tenantId,
                    'user_id' => auth()->id(),
                    'name' => $this->representativeName,
                    'type' => 'individual',
                    'status' => 'active',
                    'notes' => 'الممثل القانوني للشركة: ' . $this->name,
                ]);
            }
        });

        session()->flash('success', __('تم إنشاء العميل الجديد وحفظ بيانات السجل بنجاح!'));
        return redirect()->route('clients.index', ['locale' => app()->getLocale()]);
    }

    /**
     * Updates the existing client record if the user chooses to override.
     */
    public function updateExistingClient()
    {
        $tenantId = auth()->user()->tenant_id;
        $client = Client::withTrashed()->where('tenant_id', $tenantId)->find($this->existingClientId);

        if (!$client) {
            session()->flash('error', 'العميل غير موجود.');
            return redirect()->route('clients.index', ['locale' => app()->getLocale()]);
        }

        DB::transaction(function () use ($tenantId, $client) {
            $clientUuid = (string) Str::uuid();

            // Run client avatar extraction and permanent secure photo saving
            $avatarService = app(ClientAvatarService::class);
            $paths = $avatarService->processIntakeImages(
                $this->uploadedFrontPath,
                $this->uploadedBackPath,
                $tenantId,
                $clientUuid
            );

            // Update client
            $client->update([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'type' => $this->type,
                'cin' => $this->cin,
                'rc' => $this->rc,
                'patent' => $this->patent,
                'cnss_number' => $this->cnss_number,
                'status' => $this->status,
                'notes' => $this->notes,
                'avatar_path' => $paths['avatar_path'] ?? $client->avatar_path,
                'cin_front_path' => $paths['cin_front_path'] ?? $client->cin_front_path,
                'cin_back_path' => $paths['cin_back_path'] ?? $client->cin_back_path,
            ]);

            // Restore if it was soft deleted
            if ($client->trashed()) {
                $client->restore();
            }

            // Audit corrected suggestions
            if ($this->extractionId) {
                $extraction = ClientAIExtraction::find($this->extractionId);
                if ($extraction) {
                    $extraction->approved_at = now();
                    $extraction->save();

                    foreach ($this->suggestions as $s) {
                        $field = $s['field'];
                        $original = $s['value'];
                        $corrected = $this->{$field} ?? null;
                        if ($field === 'company_representative_payload') {
                            $corrected = $this->representativeName;
                        }

                        ClientAIExtractionAudit::create([
                            'tenant_id' => $tenantId,
                            'user_id' => auth()->id(),
                            'client_ai_extraction_id' => $extraction->id,
                            'field_key' => $field,
                            'original_value' => $original,
                            'corrected_value' => $corrected,
                            'confidence_score' => $s['confidence'] ?? 100.0,
                        ]);
                    }
                }
            }
        });

        session()->flash('success', __('تم تحديث بيانات العميل الموجود بنجاح!'));
        return redirect()->route('clients.index', ['locale' => app()->getLocale()]);
    }

    public function render()
    {
        return view('livewire.crm.client-form');
    }
}
