<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\LegalCase;
use App\Models\Court;
use App\Models\Hearing;
use App\Enums\HearingType;
use App\Enums\HearingStatus;
use App\Services\Litigation\JudgmentWorkflowGeneratorService;
use App\Services\AI\Deadlines\DeadlineExtractionService;
use App\Services\TaskService;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateCaseFromJudgment extends Component
{
    public Document $document;
    public ?int $resolvedClientId = null;

    // Form fields
    public string $caseTitle = '';
    public string $caseNumber = '';
    public string $courtName = '';
    public string $chamber = '';
    public string $judgmentNumber = '';
    public string $judgmentDate = '';
    
    public string $claimAmount = '';
    public string $awardedAmount = '';

    public string $appealDeadline = '';
    public string $executionDeadline = '';
    public string $hearingDate = '';

    // Task Checklist
    public array $suggestedTasks = [];
    public array $selectedTaskIndices = [];

    protected $listeners = ['clientResolved' => 'handleClientResolved'];

    public function mount(Document $document)
    {
        $this->document = $document;
        $meta = $document->generation_metadata ?? [];
        $suggestions = $meta['extracted_suggestions'] ?? [];
        $this->resolvedClientId = $meta['resolved_client_id'] ?? null;

        // Prefill case properties
        $this->caseNumber = $suggestions['case_number'] ?? '';
        $this->caseTitle = "قضية رقم " . ($this->caseNumber ?: Str::upper(Str::random(6))) . " - " . ($suggestions['plaintiff_name'] ?? '');
        $this->courtName = $suggestions['court_name'] ?? '';
        $this->chamber = $suggestions['chamber'] ?? '';
        $this->judgmentNumber = $suggestions['judgment_number'] ?? '';
        $this->judgmentDate = $suggestions['judgment_date'] ?? '';

        $this->claimAmount = $suggestions['claim_amount'] ?? '';
        $this->awardedAmount = $suggestions['awarded_amount'] ?? '';

        $this->appealDeadline = $suggestions['appeal_deadline'] ?? '';
        $this->executionDeadline = $suggestions['execution_deadline'] ?? '';
        $this->hearingDate = $suggestions['hearing_date'] ?? '';

        // Generate Suggested Workflows
        $workflowService = app(JudgmentWorkflowGeneratorService::class);
        $this->suggestedTasks = $workflowService->generateTasks($suggestions);
        
        // Select all suggested tasks by default
        $this->selectedTaskIndices = array_keys($this->suggestedTasks);
    }

    public function handleClientResolved($clientId)
    {
        $this->resolvedClientId = $clientId;
    }

    public function toggleTaskSelection($index)
    {
        if (in_array($index, $this->selectedTaskIndices)) {
            $this->selectedTaskIndices = array_values(array_diff($this->selectedTaskIndices, [$index]));
        } else {
            $this->selectedTaskIndices[] = $index;
        }
    }

    public function save()
    {
        if (!$this->resolvedClientId) {
            session()->flash('error', __('يرجى ربط أو تأكيد هوية العميل أولاً.'));
            return;
        }

        $this->validate([
            'caseTitle' => 'required|string|max:255',
            'caseNumber' => 'required|string|max:100',
            'courtName' => 'required|string|max:255',
            'chamber' => 'nullable|string|max:255',
            'judgmentNumber' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () {
            $tenantId = auth()->user()->tenant_id;
            $userId = auth()->id();

            // 1. Resolve or Create Court
            $court = Court::where('name', $this->courtName)->first();
            if (!$court) {
                $court = new Court();
                $court->tenant_id = $tenantId;
                $court->name = $this->courtName;
                $court->type = 'primary'; // Default
                $court->city = 'Tétouan'; // Default city from OCR
                $court->save();
            }

            // 2. Create the Legal Case
            $case = new LegalCase();
            $case->tenant_id = $tenantId;
            $case->client_id = $this->resolvedClientId;
            $case->court_id = $court->id;
            $case->title = $this->caseTitle;
            $case->reference_number = $this->caseNumber;
            $case->description = "تم إنشاؤها تلقائياً من الحكم المستند الرقمي رقم: {$this->judgmentNumber}.";
            $case->status = 'open';
            $case->priority = 'high';
            $case->started_at = now();
            $case->save();

            // 3. Save Case Fields / Custom Metadata (judgment information)
            if ($this->judgmentNumber) {
                $case->fields()->create([
                    'tenant_id' => $tenantId,
                    'key' => 'judgment_number',
                    'type' => 'text',
                    'value' => $this->judgmentNumber,
                    'metadata' => ['label' => 'رقم الحكم'],
                ]);
            }
            if ($this->judgmentDate) {
                $case->fields()->create([
                    'tenant_id' => $tenantId,
                    'key' => 'judgment_date',
                    'type' => 'date',
                    'value' => $this->judgmentDate,
                    'metadata' => ['label' => 'تاريخ الحكم'],
                ]);
            }
            if ($this->chamber) {
                $case->fields()->create([
                    'tenant_id' => $tenantId,
                    'key' => 'chamber',
                    'type' => 'text',
                    'value' => $this->chamber,
                    'metadata' => ['label' => 'الغرفة'],
                ]);
            }

            // 4. Optionally Schedule a Follow-up Hearing if hearingDate is provided
            if (!empty($this->hearingDate)) {
                try {
                    $hearing = new Hearing();
                    $hearing->tenant_id = $tenantId;
                    $hearing->case_id = $case->id;
                    $hearing->court_id = $court->id;
                    $hearing->hearing_date = \Carbon\Carbon::parse($this->hearingDate);
                    $hearing->hearing_type = HearingType::Pleading;
                    $hearing->title = "جلسة المتابعة التلقائية";
                    $hearing->status = HearingStatus::Scheduled;
                    $hearing->procedural_notes = "جلسة متابعة مجدولة بناءً على مستخرجات الذكاء الاصطناعي للحكم الابتدائي.";
                    $hearing->uuid = (string) Str::uuid();
                    $hearing->save();
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning("Failed to auto-schedule follow-up hearing: " . $e->getMessage());
                }
            }

            // 5. Sync Deadlines, Tasks, and Timeline Events using DeadlineExtractionService
            $suggestions = [
                'appeal_deadline' => $this->appealDeadline,
                'execution_deadline' => $this->executionDeadline,
                'judgment_number' => $this->judgmentNumber,
                'summary' => $this->document->generation_metadata['extracted_suggestions']['summary'] ?? ''
            ];
            $deadlineService = app(DeadlineExtractionService::class);
            $deadlineService->syncDeadlines($case, $suggestions);

            // 6. Create Approved Custom Workflow Tasks
            // All task creation MUST pass through TaskService — the single source of truth.
            // TaskService enforces priority normalization, tenant isolation, and auditing.
            foreach ($this->selectedTaskIndices as $idx) {
                if (isset($this->suggestedTasks[$idx])) {
                    $sTask = $this->suggestedTasks[$idx];
                    app(TaskService::class)->create([
                        'case_id'     => $case->id,
                        'title'       => $sTask['title'],
                        'description' => $sTask['description'],
                        'due_date'    => $sTask['due_date'],
                        'priority'    => $sTask['priority'], // TaskService normalizes this
                        'status'      => 'pending',
                    ]);
                }
            }

            // 7. Associate the Document with the Case
            $this->document->case_id = $case->id;
            
            $meta = $this->document->generation_metadata ?? [];
            $meta['resolved_case_id'] = $case->id;
            $this->document->generation_metadata = $meta;
            $this->document->save();
        });

        session()->flash('success', __('تم إنشاء ملف القضية بنجاح وربط جميع المهام والمواعيد المقترحة!'));
        
        // Redirect to case review
        return redirect()->route('documents.index');
    }

    public function render()
    {
        return view('livewire.create-case-from-judgment');
    }
}
