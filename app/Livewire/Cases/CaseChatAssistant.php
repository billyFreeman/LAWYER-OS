<?php

namespace App\Livewire\Cases;

use App\Models\LegalCase;
use App\Services\AI\AIOrchestratorService;
use App\Services\AI\DTO\AIRequest;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Log;

class CaseChatAssistant extends Component
{
    public LegalCase $case;

    public bool $isOpen = false;
    public bool $isTyping = false;
    public string $userMessage = '';
    public array $messages = [];

    // Pre-built context
    public string $caseContext = '';

    public function mount(LegalCase $case): void
    {
        $this->case = $case;
        $this->buildCaseContext();

        // Seed welcome message
        $this->messages[] = [
            'role' => 'assistant',
            'content' => "مرحباً! أنا مساعدك القانوني الذكي لملف **{$case->title}**.\n\nأنا على علم بجميع تفاصيل هذا الملف: الأطراف، الجلسات، الوثائق، والآجال.\n\nكيف يمكنني مساعدتك؟",
            'time' => now()->format('H:i'),
        ];
    }

    private function buildCaseContext(): void
    {
        $case = $this->case->load(['client', 'court', 'parties', 'hearings', 'documents', 'tasks']);

        $hearings = $case->hearings->map(fn($h) =>
            $h->hearing_date?->format('Y-m-d') . ': ' . ($h->title ?? $h->hearing_type?->value ?? 'جلسة')
            . ' — الحالة: ' . ($h->status?->value ?? '')
        )->join("\n");

        $documents = $case->documents->map(fn($d) =>
            '- ' . $d->name
            . ($d->ai_summary ? ' | ملخص: ' . mb_substr($d->ai_summary, 0, 150) : '')
            . ($d->extracted_deadlines ? ' | آجال: ' . json_encode($d->extracted_deadlines, JSON_UNESCAPED_UNICODE) : '')
        )->join("\n");

        $tasks = $case->tasks->map(fn($t) =>
            '- ' . $t->title . ' (أولوية: ' . $t->priority . ', أجل: ' . ($t->due_date?->format('Y-m-d') ?? '—') . ', حالة: ' . $t->status . ')'
        )->join("\n");

        $parties = $case->parties->map(fn($p) =>
            '- ' . $p->full_name . ' (' . $p->type . ')'
        )->join("\n");

        $this->caseContext = "معطيات الملف القضائي:\n"
            . "العنوان: {$case->title}\n"
            . "المرجع: {$case->reference_number}\n"
            . "الموكل: {$case->client?->name}\n"
            . "المحكمة: {$case->court?->name}\n"
            . "الحالة: {$case->status}\n"
            . "الأطراف:\n{$parties}\n"
            . "الجلسات:\n{$hearings}\n"
            . "الوثائق:\n{$documents}\n"
            . "المهام:\n{$tasks}";
    }

    public function togglePanel(): void
    {
        $this->isOpen = !$this->isOpen;
    }

    public function sendMessage(): void
    {
        $userMsg = trim($this->userMessage);
        if (empty($userMsg)) return;

        // Add user message
        $this->messages[] = [
            'role' => 'user',
            'content' => $userMsg,
            'time' => now()->format('H:i'),
        ];

        $this->userMessage = '';
        $this->isTyping = true;

        try {
            $tenantId = auth()->user()->tenant_id;
            $orchestrator = app(AIOrchestratorService::class);

            // Build conversation history
            $history = array_map(fn($m) => $m['role'] . ': ' . $m['content'], array_slice($this->messages, -6));

            $prompt = "أنت مساعد قانوني مغربي ذكي متخصص. لديك وصول كامل لمعلومات هذا الملف.\n\n"
                . $this->caseContext . "\n\n"
                . "سياق المحادثة:\n" . implode("\n", $history) . "\n\n"
                . "سؤال المحامي: {$userMsg}\n\n"
                . "أجب بشكل احترافي، محدد، ومفيد. استند إلى المعطيات الواردة. إذا لزم الأمر، اقترح إجراءات قانونية ملموسة.";

            $request = new AIRequest(
                $prompt,
                'أنت مستشار قانوني مغربي متخصص في قانون المسطرة المدنية والتجارية.',
                ['temperature' => 0.4, 'max_tokens' => 1024],
                $tenantId,
                auth()->id(),
                'case_chat'
            );

            $response = $orchestrator->generateText($request);

            $this->messages[] = [
                'role' => 'assistant',
                'content' => $response->text,
                'time' => now()->format('H:i'),
            ];

        } catch (\Exception $e) {
            Log::error("CaseChatAssistant::sendMessage failed: " . $e->getMessage());
            $this->messages[] = [
                'role' => 'assistant',
                'content' => 'عذراً، حدث خطأ في الاتصال بخدمة الذكاء الاصطناعي. يرجى المحاولة مرة أخرى.',
                'time' => now()->format('H:i'),
                'error' => true,
            ];
        }

        $this->isTyping = false;
    }

    public function askSuggested(string $question): void
    {
        $this->userMessage = $question;
        $this->sendMessage();
    }

    public function clearChat(): void
    {
        $this->messages = [];
        $this->mount($this->case);
    }

    public function render()
    {
        return view('livewire.cases.case-chat-assistant');
    }
}
