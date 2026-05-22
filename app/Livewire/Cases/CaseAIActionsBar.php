<?php

namespace App\Livewire\Cases;

use App\Models\LegalCase;
use App\Models\Document;
use App\Services\AI\AIOrchestratorService;
use App\Services\AI\DTO\AIRequest;
use App\Services\TaskService;
use App\Services\Tasks\TaskDuplicateDetector;
use App\Support\AI\TaskPriorityMapper;
use Livewire\Component;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CaseAIActionsBar extends Component
{
    public LegalCase $case;

    public bool $isLoading = false;
    public string $activeAction = '';
    public string $resultSummary = '';
    public string $errorMessage = '';
    public bool $showResult = false;
    public array $extractedHearingsToSave = [];

    /**
     * AI-generated task suggestions awaiting lawyer approval.
     * Pure Livewire state — nothing is persisted until acceptTask() is called.
     *
     * Each element is a plain array (TaskSuggestionData::toArray() output)
     * with an additional 'added' flag that flips to true after approval.
     *
     * @var array<int, array<string, mixed>>
     */
    public array $suggestedTasks = [];

    /**
     * The latest AI summary record for this case.
     */
    public ?\App\Models\CaseAISummary $latestSummary = null;

    public function mount(LegalCase $case): void
    {
        $this->case = $case;
        $this->loadLatestSummary();
    }

    public function loadLatestSummary(): void
    {
        $service = app(\App\Services\AI\CaseAISummaryService::class);
        $this->latestSummary = $service->getLatestSummary($this->case);
        $activeJob = $service->getActiveGeneration($this->case);
        
        if ($this->latestSummary) {
            $this->resultSummary = $this->latestSummary->summary_content;
            $this->showResult = true;
            $this->activeAction = 'summarize'; // Set context so the Save button shows up
            
            // If the job failed previously and there is no active job, show error
            if ($this->latestSummary->status === 'failed') {
                $this->errorMessage = 'فشل توليد الملخص: ' . $this->latestSummary->failure_reason;
            }
        }

        if ($activeJob) {
            $this->isLoading = true;
            $this->activeAction = 'summarize';
            $this->showResult = true; // Ensure the panel opens to show the pending badge
            
            // First time generation: attach active job so the badge can render
            if (!$this->latestSummary) {
                $this->latestSummary = $activeJob;
            } else {
                // Regeneration: override status in memory so badge shows 'Regenerating' instead of 'Cached'
                $this->latestSummary->status = $activeJob->status;
            }
        } else {
            $this->isLoading = false;
        }
    }

    /**
     * 1. تلخيص الملف — Generate AI case dossier summary via background job.
     */
    public function summarizeCase(bool $forceRefresh = false): void
    {
        $this->startAction('summarize');
        
        try {
            $service = app(\App\Services\AI\CaseAISummaryService::class);
            
            if ($forceRefresh) {
                // If forced, we invalidate cache to allow immediate regeneration
                $service->flushCache($this->case);
            }

            $service->generateSummary($this->case, auth()->id());
            
            $this->loadLatestSummary();
            $this->dispatch('notify', type: 'info', message: 'جاري إنشاء الملخص باستخدام الذكاء الاصطناعي...');

        } catch (\Throwable $e) {
            Log::error("CaseAIActionsBar::summarizeCase failed: " . $e->getMessage());
            $this->errorMessage = 'حدث خطأ: ' . $e->getMessage();
            $this->isLoading = false;
            $this->activeAction = '';
            $this->showResult = true;
        }
    }

    public function checkSummaryStatus(): void
    {
        if ($this->activeAction === 'summarize' && $this->isLoading) {
            $this->loadLatestSummary();
        }
    }

    /**
     * Save the generated AI summary to the case description.
     */
    public function saveToCaseDescription(): void
    {
        if ($this->resultSummary) {
            $this->case->update([
                'description' => $this->resultSummary
            ]);
            
            $this->dispatch('notify', type: 'success', message: 'تم حفظ الملخص في تفاصيل الملف بنجاح.');
            $this->redirect(request()->header('Referer'));
        } else {
            $this->dispatch('notify', type: 'error', message: 'لا يوجد ملخص لحفظه.');
        }
    }

    /**
     * 2. استخراج الآجال — Extract deadlines from all linked documents.
     */
    public function extractDeadlines(): void
    {
        $this->startAction('deadlines');

        try {
            $tenantId = auth()->user()->tenant_id;
            $case = $this->case->load(['documents', 'hearings']);

            $deadlinesFound = [];
            $this->extractedHearingsToSave = []; // Reset

            // Pull deadlines from extracted document data
            foreach ($case->documents as $doc) {
                $deadlines = $doc->extracted_deadlines;
                if (is_string($deadlines)) {
                    $deadlines = json_decode($deadlines, true);
                }
                if ($deadlines) {
                    if (!empty($deadlines['appeal_deadline'])) {
                        $deadlinesFound[] = "📋 أجل الاستئناف ({$doc->name}): " . $deadlines['appeal_deadline'];
                    }
                    if (!empty($deadlines['execution_deadline'])) {
                        $deadlinesFound[] = "⚖️ أجل التنفيذ ({$doc->name}): " . $deadlines['execution_deadline'];
                    }
                    $hearingDate = $deadlines['next_hearing_date'] ?? $deadlines['hearing_date'] ?? null;
                    if (!empty($hearingDate)) {
                        $deadlinesFound[] = "📅 الجلسة القادمة ({$doc->name}): " . $hearingDate;
                        $this->extractedHearingsToSave[] = [
                            'date' => $hearingDate,
                            'title' => 'جلسة مستخرجة من ' . $doc->name,
                        ];
                    }
                }
            }

            // Add upcoming hearings
            foreach ($case->hearings->where('status', \App\Enums\HearingStatus::Scheduled) as $hearing) {
                $deadlinesFound[] = "🔔 جلسة مجدولة مسبقاً: " . $hearing->hearing_date?->format('Y-m-d') . ' — ' . ($hearing->title ?? '');
            }

            if (empty($deadlinesFound)) {
                $this->resultSummary = "لم يتم العثور على آجال مستخرجة. تأكد من تحليل الوثائق المرفوعة أولاً.";
            } else {
                $this->resultSummary = "**الآجال والمواعيد المستخرجة:**\n\n" . implode("\n", $deadlinesFound);
            }

            $this->showResult = true;
            $this->dispatch('notify', type: 'success', message: 'تم استخراج الآجال بنجاح!');

        } catch (\Exception $e) {
            $this->errorMessage = 'فشل استخراج الآجال: ' . $e->getMessage();
        }

        $this->endAction();
    }

    /**
     * Save the extracted hearings to database and calendar.
     */
    public function saveExtractedHearings(): void
    {
        if (empty($this->extractedHearingsToSave)) {
            $this->dispatch('notify', type: 'error', message: 'لا توجد جلسات مستخرجة لحفظها.');
            return;
        }

        $tenantId = auth()->user()->tenant_id;
        $caseId = $this->case->id;
        $courtId = $this->case->court_id;

        $savedCount = 0;

        foreach ($this->extractedHearingsToSave as $hearingData) {
            try {
                $hearingDate = \Carbon\Carbon::parse($hearingData['date']);
                
                $hearing = \App\Models\Hearing::create([
                    'tenant_id' => $tenantId,
                    'case_id' => $caseId,
                    'court_id' => $courtId,
                    'hearing_date' => $hearingDate,
                    'hearing_type' => \App\Enums\HearingType::Pleading,
                    'title' => $hearingData['title'],
                    'status' => \App\Enums\HearingStatus::Scheduled,
                    'procedural_notes' => 'جلسة مجدولة تلقائياً من نظام التحليل الذكي للوثائق.',
                    'uuid' => (string) \Illuminate\Support\Str::uuid(),
                ]);

                \App\Models\CalendarEvent::create([
                    'uuid' => (string) \Illuminate\Support\Str::uuid(),
                    'tenant_id' => $tenantId,
                    'source_type' => \App\Enums\CalendarEventType::Hearing,
                    'source_id' => $hearing->id,
                    'case_id' => $caseId,
                    'assigned_to' => auth()->id(),
                    'title' => 'جلسة: ' . $this->case->title,
                    'description' => $hearingData['title'],
                    'start_at' => $hearingDate->copy()->setHour(9)->setMinute(0),
                    'end_at' => $hearingDate->copy()->setHour(12)->setMinute(0),
                    'all_day' => false,
                    'priority' => \App\Enums\CalendarEventPriority::High,
                ]);

                $savedCount++;
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to save AI extracted hearing: " . $e->getMessage());
            }
        }

        $this->extractedHearingsToSave = []; 

        if ($savedCount > 0) {
            $this->dispatch('notify', type: 'success', message: "تم جدولة {$savedCount} جلسة في التقويم بنجاح!");
            $this->redirect(request()->header('Referer'));
        } else {
            $this->dispatch('notify', type: 'error', message: 'فشل حفظ الجلسات.');
        }
    }

    /**
     * 3. تحليل الوثائق — Re-queue OCR analysis for all case documents.
     */
    public function analyzeDocuments(): void
    {
        $this->startAction('analyze');

        try {
            $tenantId = auth()->user()->tenant_id;
            $case = $this->case->load('documents');
            $count = 0;

            foreach ($case->documents as $doc) {
                if ($doc->ai_processing_status !== \App\Enums\DocumentAIStatus::Processing) {
                    \App\Jobs\AI\RetryDocumentAIProcessingJob::dispatch($doc->id, $tenantId, auth()->id());
                    $count++;
                }
            }

            $this->resultSummary = $count > 0
                ? "تم إعادة جدولة تحليل {$count} وثيقة. ستظهر النتائج خلال لحظات."
                : "جميع الوثائق قيد المعالجة حالياً أو لا توجد وثائق للتحليل.";

            $this->showResult = true;
            $this->dispatch('notify', type: 'success', message: "تم جدولة تحليل {$count} وثيقة!");

        } catch (\Exception $e) {
            $this->errorMessage = 'فشل جدولة التحليل: ' . $e->getMessage();
        }

        $this->endAction();
    }

    /**
     * 4. Generate AI task SUGGESTIONS — HUMAN-IN-THE-LOOP.
     *
     * This method NEVER persists tasks.
     * It builds a suggestion list stored in $this->suggestedTasks.
     * The lawyer must click [Add to Tasks] for each suggestion to persist it.
     *
     * Manual task creation (TaskService CRUD) is completely separate and untouched.
     */
    public function generateTasks(): void
    {
        $this->startAction('tasks');
        $this->suggestedTasks = []; // Clear previous suggestions

        try {
            $tenantId = auth()->user()->tenant_id;
            $orchestrator = app(AIOrchestratorService::class);
            $case = $this->case->load(['hearings', 'documents', 'tasks']);

            $existingTasks = $case->tasks->map(fn($t) => $t->title)->join(', ');

            // Structured prompt requesting JSON output with reasoning + confidence
            $prompt = "أنت مساعد قانوني مغربي متخصص. بناءً على معطيات هذا الملف القضائي، اقترح 5 مهام قانونية.\n\n"
                . "القضية: {$case->title}\n"
                . "الحالة: {$case->status}\n"
                . "المهام الموجودة: {$existingTasks}\n"
                . "عدد الجلسات: " . $case->hearings->count() . "\n"
                . "عدد الوثائق: " . $case->documents->count() . "\n\n"
                . "أجب بـ JSON فقط (بدون أي نص خارج المصفوفة)، مصفوفة من 5 عناصر:\n"
                . '[{"title":"...","priority":"high|medium|low","due_date":"YYYY-MM-DD","reasoning":"...","confidence":0.85}]\n'
                . "لا تستخدم مصطلح urgent أو critical. فقط: high, medium, low.";

            $request = new AIRequest(
                $prompt,
                'أنت محامٍ مغربي متخصص في إدارة الملفات القضائية.',
                ['temperature' => 0.3],
                $tenantId,
                auth()->id(),
                'task_suggestion'
            );

            $response = $orchestrator->generateText($request);

            // ── Parse JSON response ──────────────────────────────────────────────
            $suggestions = $this->parseAISuggestions($response->text);

            if (empty($suggestions)) {
                $this->errorMessage = 'لم يتمكن الذكاء الاصطناعي من توليد اقتراحات صالحة. يرجى المحاولة مجدداً.';
                $this->endAction();
                return;
            }

            // ── Preload existing tasks ONCE for duplicate detection ───────────────
            $detector = new TaskDuplicateDetector();
            $detector->preload($tenantId, $this->case->id);

            // ── Build suggestion list with duplicate flags ────────────────────────
            foreach ($suggestions as $suggestion) {
                $dueDate = !empty($suggestion['due_date'])
                    ? Carbon::parse($suggestion['due_date'])
                    : Carbon::now()->addDays(14);

                $duplication = $detector->check($suggestion['title'], $dueDate);

                $this->suggestedTasks[] = [
                    'title'            => mb_substr($suggestion['title'], 0, 200),
                    'description'      => 'مهمة مقترحة بالذكاء الاصطناعي من تحليل ملف القضية.',
                    'due_date'         => $dueDate->format('Y-m-d'),
                    'priority'         => TaskPriorityMapper::safe($suggestion['priority'] ?? 'medium'),
                    'confidence_score' => (float) ($suggestion['confidence'] ?? 0.80),
                    'ai_reasoning'     => mb_substr($suggestion['reasoning'] ?? '', 0, 300),
                    'is_duplicate'     => $duplication['is_duplicate'],
                    'existing_task_id' => $duplication['existing_task_id'],
                    'added'            => false,
                ];
            }

            // Suggestions panel has its own UI — do NOT show generic result panel
            $this->showResult = false;

        } catch (\Exception $e) {
            Log::error('[CaseAIActionsBar] Task suggestion failed', [
                'case_id' => $this->case->id,
                'error'   => $e->getMessage(),
            ]);
            $this->errorMessage = 'فشل توليد اقتراحات المهام: ' . $e->getMessage();
        }

        $this->endAction();
    }

    /**
     * Approve a single AI task suggestion and persist it.
     *
     * Called when the lawyer clicks [Add to Tasks] on a suggestion card.
     * Uses TaskService as the single source of truth (normalization + auditing).
     *
     * Idempotency: double-clicks are blocked by the 'added' flag.
     * Tenant isolation: TaskService sets tenant_id from tenant().
     */
    public function acceptTask(int $index): void
    {
        if (!isset($this->suggestedTasks[$index])) {
            return;
        }

        $suggestion = $this->suggestedTasks[$index];

        // ── Idempotency guards ───────────────────────────────────────────────────
        if ($suggestion['added'] === true) {
            return; // Already persisted — ignore double-click
        }

        if ($suggestion['is_duplicate'] === true) {
            return; // Duplicate — never persist
        }

        // ── Re-check duplicate at persist time (double-click / race condition) ───
        $tenantId = auth()->user()->tenant_id;
        $detector = new TaskDuplicateDetector();
        $detector->preload($tenantId, $this->case->id);
        $dueDate = Carbon::parse($suggestion['due_date']);

        $recheck = $detector->check($suggestion['title'], $dueDate);
        if ($recheck['is_duplicate']) {
            // Mark as duplicate in state so UI updates immediately
            $this->suggestedTasks[$index]['is_duplicate']     = true;
            $this->suggestedTasks[$index]['existing_task_id'] = $recheck['existing_task_id'];
            return;
        }

        // ── Persist via TaskService — single source of truth ────────────────────
        app(TaskService::class)->create([
            'assigned_to' => auth()->id(),
            'case_id'     => $this->case->id,
            'title'       => $suggestion['title'],
            'description' => $suggestion['ai_reasoning'] ?: $suggestion['description'],
            'due_date'    => $dueDate,
            'priority'    => $suggestion['priority'],
            'status'      => 'pending',
        ]);

        // ── Flip UI state instantly (no page reload) ─────────────────────────────
        $this->suggestedTasks[$index]['added'] = true;

        $this->dispatch('notify', type: 'success', message: 'تمت إضافة المهمة بنجاح!');
        $this->dispatch('taskCreated'); // Notify parent components (e.g., task list)
    }

    /**
     * Dismiss the AI suggestion panel and clear all suggestions from state.
     */
    public function closeSuggestions(): void
    {
        $this->suggestedTasks = [];
    }

    /**
     * Parse AI JSON response into a structured array.
     * Falls back to plain-text line parsing if JSON is malformed.
     *
     * @return array<int, array{title: string, priority: string, due_date: string, reasoning: string, confidence: float}>
     */
    private function parseAISuggestions(string $text): array
    {
        // ── Attempt JSON parse ───────────────────────────────────────────────────
        $cleaned = trim($text);

        // Strip markdown code fences if present
        $cleaned = preg_replace('/^```(?:json)?\s*/i', '', $cleaned);
        $cleaned = preg_replace('/\s*```$/', '', $cleaned);

        // Extract JSON array if wrapped in prose
        if (preg_match('/(\[.*\])/s', $cleaned, $matches)) {
            $cleaned = $matches[1];
        }

        $decoded = json_decode($cleaned, true);

        if (is_array($decoded) && !empty($decoded)) {
            return array_slice($decoded, 0, 5);
        }

        // ── Fallback: plain-text line parser ─────────────────────────────────────
        Log::warning('[CaseAIActionsBar] JSON parse failed — using plain-text fallback', [
            'raw' => mb_substr($text, 0, 300),
        ]);

        $suggestions = [];
        $lines = array_filter(explode("\n", trim($text)));

        foreach (array_slice($lines, 0, 5) as $line) {
            $line = trim($line, "\u{2022}-* \t"); // strip bullets
            if (empty($line)) continue;

            $priority = 'medium';
            if (str_contains($line, 'عاجل') || str_contains($line, '[high]') || str_contains($line, '[HIGH]')) {
                $priority = 'high';
            } elseif (str_contains($line, 'مهم') || str_contains($line, '[medium]')) {
                $priority = 'medium';
            }

            $suggestions[] = [
                'title'      => mb_substr(preg_replace('/^\[.*?\]\s*-\s*/', '', $line), 0, 200),
                'priority'   => $priority,
                'due_date'   => Carbon::now()->addDays(14)->format('Y-m-d'),
                'reasoning'  => '',
                'confidence' => 0.70,
            ];
        }

        return $suggestions;
    }

    /**
     * Navigate to document creation wizard pre-filled with this case.
     */
    public function createDocument(): void
    {
        $this->redirect(route('documents.create', ['locale' => app()->getLocale(), 'case_id' => $this->case->id]));
    }

    public function closeResult(): void
    {
        $this->showResult = false;
        $this->resultSummary = '';
        $this->errorMessage = '';
    }

    private function startAction(string $action): void
    {
        $this->isLoading = true;
        $this->activeAction = $action;
        $this->errorMessage = '';
        $this->showResult = false;
    }

    private function endAction(): void
    {
        $this->isLoading = false;
    }

    public function render()
    {
        return view('livewire.cases.case-ai-actions-bar');
    }
}
