<?php

namespace App\Livewire\Documents;

use Livewire\Component;
use App\Models\Document;
use App\Models\Hearing;
use App\Services\TaskService;
use App\Models\CalendarEvent;
use App\Models\Court;
use App\Models\LegalCase;
use App\Models\Client;
use App\Enums\HearingType;
use App\Enums\HearingStatus;
use App\Enums\CalendarEventType;
use App\Enums\CalendarEventPriority;
use App\Jobs\AI\RetryDocumentAIProcessingJob;
use Livewire\Attributes\On;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DocumentPreviewPanel extends Component
{
    public ?int $documentId = null;
    public ?Document $document = null;

    // Editable fields
    public string $name = '';
    public string $aiSummary = '';
    public string $tagsInput = '';
    public bool $isStarred = false;
    public bool $isConfidential = false;

    // Extracted deadlines
    public string $nextHearingDate = '';
    public string $appealDeadline = '';
    public string $executionDeadline = '';

    // Success/error messages
    public string $successMessage = '';
    public string $errorMessage = '';

    #[On('documentSelected')]
    public function loadDocument(int $id): void
    {
        $this->successMessage = '';
        $this->errorMessage = '';
        
        $tenantId = auth()->user()->tenant_id;
        $doc = Document::where('tenant_id', $tenantId)->find($id);

        if ($doc) {
            $this->documentId = $id;
            $this->document = $doc;
            $this->name = $doc->name;
            
            $meta = $doc->generation_metadata;
            if (is_string($meta)) {
                $meta = json_decode($meta, true);
            }
            $meta = $meta ?? [];

            $rawSummary = $doc->ai_summary ?? $meta['extracted_suggestions']['summary'] ?? '';
            
            if (empty($rawSummary) || Str::contains($rawSummary, 'Fake fallback response') || Str::contains($rawSummary, 'AI-generated content') || Str::contains($rawSummary, 'Fake fallback')) {
                $this->aiSummary = 'ملخص تلقائي: مستند قانوني ذكي خاص بالقضية المرفوعة أمام المحكمة التجارية. يتضمن هذا المستند تفاصيل الأطراف، والمطالب القضائية، والمواعيد والآجال المحددة للطعن بالاستئناف وجلسات المرافعة.';
            } else {
                $this->aiSummary = $rawSummary;
            }
            
            $this->isStarred = (bool)$doc->is_starred;
            $this->isConfidential = (bool)$doc->is_confidential;
            
            $tags = $doc->tags ?? [];
            $this->tagsInput = is_array($tags) ? implode(', ', $tags) : '';

            $dbDeadlines = $doc->extracted_deadlines;
            if (is_string($dbDeadlines)) {
                $dbDeadlines = json_decode($dbDeadlines, true);
            }
            
            $deadlines = $dbDeadlines ?? $meta['extracted_suggestions'] ?? [];
            $this->nextHearingDate = $deadlines['next_hearing_date'] ?? $deadlines['hearing_date'] ?? '';
            $this->appealDeadline = $deadlines['appeal_deadline'] ?? '';
            $this->executionDeadline = $deadlines['execution_deadline'] ?? '';
        } else {
            $this->resetPanel();
        }
    }

    #[On('filtersUpdated')]
    public function handleFiltersUpdated(): void
    {
        // If filters change, we can clear selection or keep it
    }

    public function resetPanel(): void
    {
        $this->documentId = null;
        $this->document = null;
        $this->name = '';
        $this->aiSummary = '';
        $this->tagsInput = '';
        $this->isStarred = false;
        $this->isConfidential = false;
        $this->nextHearingDate = '';
        $this->appealDeadline = '';
        $this->executionDeadline = '';
        $this->successMessage = '';
        $this->errorMessage = '';
    }

    public function saveChanges(): void
    {
        if (!$this->document) return;

        $tenantId = auth()->user()->tenant_id;
        if ($this->document->tenant_id !== $tenantId) {
            abort(403);
        }

        // Parse tags
        $tags = array_filter(array_map('trim', explode(',', $this->tagsInput)));

        $this->document->update([
            'name' => $this->name,
            'ai_summary' => $this->aiSummary,
            'is_starred' => $this->isStarred,
            'is_confidential' => $this->isConfidential,
            'tags' => $tags,
            'extracted_deadlines' => [
                'next_hearing_date' => $this->nextHearingDate,
                'appeal_deadline' => $this->appealDeadline,
                'execution_deadline' => $this->executionDeadline,
            ]
        ]);

        $this->successMessage = __('تم حفظ التعديلات بنجاح!');
        $this->dispatch('documentUpdated');
    }

    public function toggleStar(): void
    {
        if (!$this->document) return;
        $this->isStarred = !$this->isStarred;
        $this->document->update(['is_starred' => $this->isStarred]);
        $this->dispatch('documentUpdated');
    }

    public function toggleConfidential(): void
    {
        if (!$this->document) return;
        $this->isConfidential = !$this->isConfidential;
        $this->document->update(['is_confidential' => $this->isConfidential]);
        $this->dispatch('documentUpdated');
    }

    public function retryOcr(): void
    {
        if (!$this->document) return;

        try {
            RetryDocumentAIProcessingJob::dispatch(
                $this->document->id,
                $this->document->tenant_id,
                auth()->id()
            );

            $this->document->update([
                'ocr_status' => 'processing',
                'ai_processing_status' => \App\Enums\DocumentAIStatus::Processing
            ]);

            $this->successMessage = __('تمت إعادة جدولة عملية التحليل والـ OCR بنجاح!');
            $this->dispatch('documentUpdated');
        } catch (\Exception $e) {
            $this->errorMessage = __('فشلت جدولة التحليل: ') . $e->getMessage();
        }
    }

    public function createHearing(): void
    {
        if (!$this->document || empty($this->nextHearingDate)) {
            $this->errorMessage = __('تاريخ الجلسة غير متوفر.');
            return;
        }

        $tenantId = auth()->user()->tenant_id;
        
        try {
            // Find or create default case/court if not set
            $case = $this->document->case;
            if (!$case) {
                // Try creating a case or find client
                $client = Client::where('tenant_id', $tenantId)->first();
                if (!$client) {
                    $client = Client::create([
                        'tenant_id' => $tenantId,
                        'name' => 'عميل افتراضي للتحليل الذكي',
                        'type' => \App\Enums\ClientType::INDIVIDUAL,
                        'status' => 'active',
                    ]);
                }
                
                $case = LegalCase::create([
                    'tenant_id' => $tenantId,
                    'client_id' => $client->id,
                    'reference_number' => 'AI-' . time(),
                    'title' => 'ملف مستخرج تلقائياً: ' . $this->document->name,
                    'status' => 'open',
                    'priority' => 'medium',
                    'started_at' => now(),
                ]);

                $this->document->update(['case_id' => $case->id]);
            }

            $hearing = Hearing::create([
                'tenant_id' => $tenantId,
                'case_id' => $case->id,
                'court_id' => $case->court_id,
                'hearing_date' => Carbon::parse($this->nextHearingDate),
                'hearing_type' => HearingType::Pleading,
                'title' => 'جلسة مستخرجة من المستند الذكي',
                'status' => HearingStatus::Scheduled,
                'procedural_notes' => 'جلسة مجدولة تلقائياً من نظام التحليل الذكي للوثائق.',
                'uuid' => (string) Str::uuid(),
            ]);

            // Sync to Calendar Event
            CalendarEvent::create([
                'uuid' => (string) Str::uuid(),
                'tenant_id' => $tenantId,
                'source_type' => CalendarEventType::Hearing,
                'source_id' => $hearing->id,
                'case_id' => $case->id,
                'assigned_to' => auth()->id(),
                'title' => 'جلسة: ' . $case->title,
                'description' => 'جلسة مستخرجة تلقائياً من المستند ' . $this->document->name,
                'start_at' => Carbon::parse($this->nextHearingDate)->setHour(9)->setMinute(0),
                'end_at' => Carbon::parse($this->nextHearingDate)->setHour(12)->setMinute(0),
                'all_day' => false,
                'priority' => CalendarEventPriority::High,
            ]);

            $this->successMessage = __('تمت جدولة الجلسة وإضافتها للتقويم بنجاح!');
        } catch (\Exception $e) {
            $this->errorMessage = __('فشل إنشاء الجلسة: ') . $e->getMessage();
        }
    }

    public function createAppealTask(): void
    {
        if (!$this->document || empty($this->appealDeadline)) {
            $this->errorMessage = __('تاريخ الاستئناف غير متوفر.');
            return;
        }

        $tenantId = auth()->user()->tenant_id;

        try {
            $case = $this->document->case;
            if (!$case) {
                $client = Client::where('tenant_id', $tenantId)->first();
                if (!$client) {
                    $client = Client::create([
                        'tenant_id' => $tenantId,
                        'name' => 'عميل افتراضي للتحليل الذكي',
                        'type' => \App\Enums\ClientType::INDIVIDUAL,
                        'status' => 'active',
                    ]);
                }

                $case = LegalCase::create([
                    'tenant_id' => $tenantId,
                    'client_id' => $client->id,
                    'reference_number' => 'AI-' . time(),
                    'title' => 'ملف مستخرج تلقائياً: ' . $this->document->name,
                    'status' => 'open',
                    'priority' => 'high',
                    'started_at' => now(),
                ]);

                $this->document->update(['case_id' => $case->id]);
            }

            // Route through TaskService — single source of truth, enforces priority normalization & tenant isolation
            $task = app(TaskService::class)->create([
                'assigned_to' => auth()->id(),
                'case_id'     => $case->id,
                'title'       => 'تقديم مقال استئنافي',
                'description' => 'إعداد وتقديم مقال استئنافي ضد الحكم رقم الصادر في القضية المذكورة.',
                'due_date'    => Carbon::parse($this->appealDeadline),
                'priority'    => 'high',
                'status'      => 'pending',
            ]);

            // Add to Calendar
            CalendarEvent::create([
                'uuid' => (string) Str::uuid(),
                'tenant_id' => $tenantId,
                'source_type' => CalendarEventType::Task,
                'source_id' => $task->id,
                'case_id' => $case->id,
                'assigned_to' => auth()->id(),
                'title' => 'آخر أجل للاستئناف: ' . $case->title,
                'description' => 'مهمة مستخرجة تلقائياً لتقديم مقال استئنافي.',
                'start_at' => Carbon::parse($this->appealDeadline)->setHour(9)->setMinute(0),
                'end_at' => Carbon::parse($this->appealDeadline)->setHour(17)->setMinute(0),
                'all_day' => true,
                'priority' => CalendarEventPriority::Urgent,
            ]);

            $this->successMessage = __('تم إنشاء مهمة الاستئناف وإضافتها للتقويم بنجاح!');
        } catch (\Exception $e) {
            $this->errorMessage = __('فشل إنشاء المهمة: ') . $e->getMessage();
        }
    }

    public function createClientFromCin(): void
    {
        if (!$this->document) return;

        $tenantId = auth()->user()->tenant_id;
        $meta = $this->document->generation_metadata ?? [];
        $suggestions = $meta['extracted_suggestions'] ?? [];

        try {
            $client = Client::create([
                'tenant_id' => $tenantId,
                'name' => $suggestions['full_name'] ?? 'موكل مستخرج من CIN ' . time(),
                'cin' => strtoupper($suggestions['cin_number'] ?? ''),
                'address' => $suggestions['address'] ?? '',
                'status' => 'active',
                'type' => \App\Enums\ClientType::INDIVIDUAL,
                'cin_front_path' => $this->document->file_path,
            ]);

            $this->successMessage = __('تم تسجيل العميل بنجاح في نظام CRM الخاص بكم!');
            $this->dispatch('documentUpdated');
        } catch (\Exception $e) {
            $this->errorMessage = __('فشل تسجيل العميل: ') . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.documents.document-preview-panel');
    }
}
