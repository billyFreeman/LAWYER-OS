<?php

namespace App\Livewire;

use App\Models\DocumentTemplate;
use App\Models\TemplateCategory;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\Document;
use App\Models\AIGeneration;
use App\Services\AI\AIService;
use App\Services\AI\Security\PromptSanitizerService;
use App\Services\DocumentGeneratorService;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class DocumentCreationWizard extends Component
{
    // Steps: 1=type, 2=context, 3=ai-draft, 4=editor
    public int $step = 1;

    // Step 1 — Type
    public ?int $selectedTemplateId = null;
    public string $selectedCategory = '';

    // Step 2 — Context
    public ?int $selectedCaseId = null;
    public ?int $selectedClientId = null;
    public string $aiInstructions = '';

    // Step 3 — AI Draft
    public bool $isGenerating = false;
    public string $generatedContent = '';
    public string $generationError = '';
    public ?int $aiGenerationId = null;
    public ?string $generationStartedAt = null; // ISO timestamp for timeout tracking

    // Step 4 — Editor
    public string $documentTitle = '';
    public string $editorContent = '';
    public bool $isSaving = false;
    public ?int $savedDocumentId = null;
    public string $saveMessage = '';
    public string $saveError = '';

    public function mount(): void
    {
        // Pre-fill case if passed via query string
        $this->selectedCaseId = request('case_id') ? (int)request('case_id') : null;
    }

    public function selectCategory(string $category): void
    {
        $this->selectedCategory = $category;
        $this->selectedTemplateId = null; // Clear template when changing category
        $this->documentTitle = $category;
    }

    public function selectTemplate(int $id): void
    {
        $this->selectedTemplateId = $id;
        $template = DocumentTemplate::with('category')->find($id);
        if ($template) {
            $this->documentTitle = $template->name;
            if ($template->category) {
                $this->selectedCategory = $template->category->name;
            }
        }
    }

    // ──────────────────────────────────────────
    // Step Navigation
    // ──────────────────────────────────────────

    public function nextStep(): void
    {
        match ($this->step) {
            1 => $this->validateStep1(),
            2 => $this->validateStep2(),
            3 => $this->prepareEditor(),
            default => null,
        };
    }

    public function prevStep(): void
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    private function validateStep1(): void
    {
        if (!$this->selectedTemplateId && !$this->selectedCategory) {
            $this->addError('selectedTemplateId', 'يرجى اختيار نوع الوثيقة أو فئتها للمتابعة');
            return;
        }
        $this->step = 2;
    }

    private function validateStep2(): void
    {
        $this->validate([
            'aiInstructions' => 'nullable|string|max:5000',
        ]);

        if (!$this->selectedCaseId && !$this->selectedClientId) {
            $this->addError('context', 'يرجى اختيار قضية أو موكل على الأقل');
            return;
        }
        $this->step = 3;
        $this->generateAIDraft();
    }

    private function prepareEditor(): void
    {
        $this->editorContent = $this->generatedContent;
        $this->step = 4;
    }

    // ──────────────────────────────────────────
    // Step 3 — AI Draft Generation
    // ──────────────────────────────────────────

    public function generateAIDraft(): void
    {
        $this->isGenerating = true;
        $this->generationError = '';
        $this->generatedContent = '';
        $this->aiGenerationId = null;

        try {
            // Regeneration consistency: if document already saved, reuse its instruction snapshot
            if ($this->savedDocumentId) {
                $existingDoc = Document::find($this->savedDocumentId);
                if ($existingDoc && isset($existingDoc->generation_metadata['ai_instructions'])) {
                    $this->aiInstructions = $existingDoc->generation_metadata['ai_instructions'] ?? '';
                }
            }

            $template = DocumentTemplate::find($this->selectedTemplateId);
            $case     = $this->selectedCaseId
                ? LegalCase::with(['client', 'court', 'parties', 'hearings'])->find($this->selectedCaseId)
                : null;
            $client   = $this->selectedClientId
                ? Client::find($this->selectedClientId)
                : ($case?->client);

            $documentType = $template
                ? $template->name
                : ($this->selectedCategory ?: 'وثيقة عامة');

            // Sanitize instructions through centralized pipeline
            $sanitizedInstructions = '';
            if (!empty($this->aiInstructions)) {
                $sanitizedInstructions = app(PromptSanitizerService::class)
                    ->sanitizeLawyerInstructions($this->aiInstructions);
            }

            // 1. Create audit record (stays pending until processDocumentDraft completes)
            $aiService  = app(AIService::class);
            $generation = $aiService->createGenerationRecord('document_draft', [
                'document_type'   => $documentType,
                'jurisdiction'    => 'Morocco',
                'language'        => 'ar',
                'case_id'         => $case?->id,
                'case_details'    => $case ? $case->toArray() : [],
                'goals'           => $client ? $client->toArray() : [],
                'ai_instructions' => $sanitizedInstructions,
            ]);

            $this->aiGenerationId = $generation->id;

            // 2. Call the AI service directly — no queue worker required
            //    The service writes status=completed|failed back to $generation
            $aiService->processDocumentDraft(
                $generation,
                $documentType,
                'Morocco',
                'ar',
                $case ? $case->toArray() : [],
                $client ? $client->toArray() : [],
                $sanitizedInstructions
            );

            // 3. Reload the record to get the result written by processDocumentDraft
            $generation->refresh();

            if ($generation->status === 'completed') {
                $this->resolveGeneratedContent($generation->response);
                $this->dispatch('notify', type: 'success', message: 'تم توليد مسودة الوثيقة بنجاح!');
            } else {
                // AI failed — load fallback and surface the error
                $errMsg = $generation->error_message ?? 'خطأ غير معروف من نموذج الذكاء الاصطناعي.';
                $this->generationError  = 'تنبيه: ' . $errMsg . ' — تم تحميل نموذج قياسي للتعديل.';
                $this->generatedContent = $this->getFallbackTemplate($this->selectedCategory);
                $this->dispatch('notify', type: 'warning', message: 'تم تحميل نموذج قياسي.');
            }

        } catch (\Exception $e) {
            Log::error('DocumentCreationWizard::generateAIDraft failed: ' . $e->getMessage());
            $this->generationError  = 'تنبيه: تعذر الاتصال بالذكاء الاصطناعي — ' . $e->getMessage() . '. تم تحميل نموذج مغربي قياسي.';
            $this->generatedContent = $this->getFallbackTemplate($this->selectedCategory);
            $this->dispatch('notify', type: 'warning', message: 'تم تحميل نموذج قياسي للتعديل الفوري.');
        }

        $this->editorContent = $this->generatedContent;
        $this->isGenerating  = false;
        $this->aiGenerationId = null;
    }

    /**
     * Resolves the AIGeneration response into a clean string for the editor.
     */
    private function resolveGeneratedContent(mixed $response): void
    {
        if (is_array($response)) {
            $draft = '';
            if (isset($response['title'])) {
                $draft .= $response['title'] . "\n\n";
            }
            if (isset($response['content'])) {
                $draft .= $response['content'];
            } elseif (isset($response['sections']) && is_array($response['sections'])) {
                foreach ($response['sections'] as $sec) {
                    if (is_array($sec)) {
                        $draft .= (isset($sec['heading']) ? '=== ' . $sec['heading'] . " ===\n" : '')
                               . (isset($sec['content']) ? $sec['content'] . "\n\n" : '');
                    }
                }
            } elseif (isset($response['raw'])) {
                $draft = $response['raw'];
            } else {
                $draft = json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            $this->generatedContent = trim($draft);
        } elseif (is_string($response) && !empty($response)) {
            $this->generatedContent = $response;
        } else {
            $this->generatedContent = $this->getFallbackTemplate($this->selectedCategory);
            $this->generationError  = 'تنبيه: أرجع الذكاء الاصطناعي محتوىً فارغاً — تم تحميل نموذج قياسي.';
        }
    }

    /**
     * Poll the state of asynchronous document draft generation securely.
     * Called every 2 seconds from wire:poll while on step 3.
     */
    public function pollDraftGeneration(): void
    {
        // Safety: if no generation is pending, nothing to do
        if (!$this->aiGenerationId || !$this->isGenerating) {
            return;
        }

        // Timeout guard: if job has been running > 90s, load fallback
        if ($this->generationStartedAt) {
            $elapsed = now()->diffInSeconds(\Illuminate\Support\Carbon::parse($this->generationStartedAt));
            if ($elapsed > 90) {
                $this->generationError = 'استغرق توليد الوثيقة وقتاً أطول من المتوقع. تم تحميل نموذج قياسي للتعديل.';
                $this->generatedContent = $this->getFallbackTemplate($this->selectedCategory);
                $this->editorContent = $this->generatedContent;
                $this->isGenerating = false;
                $this->aiGenerationId = null;
                $this->generationStartedAt = null;
                $this->dispatch('notify', type: 'warning', message: 'تم تحميل نموذج قياسي.');
                return;
            }
        }

        $generation = \App\Models\AIGeneration::find($this->aiGenerationId);
        if (!$generation) {
            // Record not found — abort gracefully
            $this->isGenerating = false;
            $this->aiGenerationId = null;
            $this->generationStartedAt = null;
            return;
        }

        if ($generation->status === 'completed') {
            $response = $generation->response;

            // Format structural JSON response into human-readable text
            if (is_array($response)) {
                $draftContent = '';
                if (isset($response['title'])) {
                    $draftContent .= $response['title'] . "\n\n";
                }
                if (isset($response['content'])) {
                    $draftContent .= $response['content'];
                } elseif (isset($response['sections']) && is_array($response['sections'])) {
                    foreach ($response['sections'] as $sec) {
                        if (is_array($sec)) {
                            $draftContent .= (isset($sec['heading']) ? "=== " . $sec['heading'] . " ===\n" : '')
                                           . (isset($sec['content']) ? $sec['content'] . "\n\n" : '');
                        }
                    }
                } elseif (isset($response['raw'])) {
                    $draftContent = $response['raw'];
                } else {
                    $draftContent = json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                }
                $this->generatedContent = trim($draftContent);
            } elseif (is_string($response) && !empty($response)) {
                $this->generatedContent = $response;
            } else {
                // Empty or null response from model — load fallback
                $this->generatedContent = $this->getFallbackTemplate($this->selectedCategory);
                $this->generationError = 'تنبيه: أرجع الذكاء الاصطناعي محتوىً فارغاً. تم تحميل نموذج قياسي.';
            }

            $this->editorContent  = $this->generatedContent;
            $this->isGenerating   = false;
            $this->aiGenerationId = null;
            $this->generationStartedAt = null;
            $this->dispatch('notify', type: 'success', message: 'تم توليد مسودة الوثيقة بنجاح!');

        } elseif ($generation->status === 'failed') {
            $this->generationError  = 'فشل توليد الوثيقة: ' . ($generation->error_message ?? 'خطأ غير معروف.');
            $this->generatedContent = $this->getFallbackTemplate($this->selectedCategory);
            $this->editorContent    = $this->generatedContent;
            $this->isGenerating     = false;
            $this->aiGenerationId   = null;
            $this->generationStartedAt = null;
            $this->dispatch('notify', type: 'error', message: 'تعذر توليد الوثيقة. تم تحميل نموذج قياسي.');
        }
        // status === 'pending' or 'processing' — keep polling
    }

    /**
     * Appends predefined instruction phrases to the textarea input.
     */
    public function appendInstruction(string $chipKey): void
    {
        $chips = config('legal_instruction_chips', []);
        $phrase = $chips[$chipKey] ?? '';

        if (!empty($phrase)) {
            if (empty(trim($this->aiInstructions))) {
                $this->aiInstructions = $phrase;
            } else {
                $this->aiInstructions = rtrim($this->aiInstructions, ' .') . ' ' . $phrase;
            }
        }
    }

    /**
     * Getter for live prompt preview content, protecting sensitive rules.
     */
    public function getPromptPreviewProperty(): string
    {
        $template = DocumentTemplate::find($this->selectedTemplateId);
        $documentType = $template ? $template->name : ($this->selectedCategory ?: 'وثيقة عامة');
        
        $preview = "نوع الوثيقة: {$documentType}\n";
        
        if ($this->selectedCaseId) {
            $case = LegalCase::find($this->selectedCaseId);
            if ($case) {
                $preview .= "القضية المرتبطة: {$case->title} (مرجع: {$case->reference_number})\n";
            }
        }
        
        if ($this->selectedClientId) {
            $client = Client::find($this->selectedClientId);
            if ($client) {
                $preview .= "الموكل المرتبط: {$client->name}\n";
            }
        } elseif ($this->selectedCaseId) {
            $case = LegalCase::with('client')->find($this->selectedCaseId);
            if ($case?->client) {
                $preview .= "الموكل المرتبط: {$case->client->name}\n";
            }
        }
        
        if (!empty($this->aiInstructions)) {
            $preview .= "تعليمات المحامي الإضافية:\n" . $this->aiInstructions;
        } else {
            $preview .= "تعليمات المحامي الإضافية: (لم يتم إدخال أي تعليمات إضافية بعد)";
        }
        
        return $preview;
    }

    private function getFallbackTemplate(string $category): string
    {
        return match ($category) {
            'عقود' => "بسم الله الرحمن الرحيم\n\nالمملكة المغربية\n\nعقد اتفاق وشراكة\n\nتم الاتفاق والتعاقد في هذا اليوم المبارك الموافق لـ " . now()->format('Y/m/d') . " بين كل من:\n\n1. الطرف الأول: السيد(ة) {{اسم الطرف الأول كامل}}، حامل(ة) لبطاقة التعريف الوطنية رقم {{رقم CIN}}، والساكن(ة) بـ {{العنوان الكامل}}.\n\n2. الطرف الثاني: السيد(ة) {{اسم الطرف الثاني كامل}}، حامل(ة) لبطاقة التعريف الوطنية رقم {{رقم CIN}}، والساكن(ة) بـ {{العنوان الكامل}}.\n\nمقدمة تمهيدية:\nحيث يهدف هذا الاتفاق إلى تنظيم العلاقة القانونية بين الطرفين بخصوص {{موضوع الشراكة أو التعاقد بوضوح}}، فقد اتفق الطرفان وهما بكامل أهليتهما المعتبرة قانوناً على البنود التالية:\n\nالبند الأول: التمهيد السابق جزء لا يتجزأ من هذا العقد ومفسر لبنوده.\n\nالبند الثاني (الالتزامات):\nيلتزم الطرف الأول بـ {{التزامات الطرف الأول}}.\nبينما يلتزم الطرف الثاني بـ {{التزامات الطرف الثاني}}.\n\nالبند الثالث (المدة):\nيسري هذا العقد ابتداءً من تاريخ توقيعه ولمدة {{مدة العقد}} قابلة للتجديد باتفاق الطرفين كتابةً.\n\nالبند الرابع (فض النزاعات):\nكل نزاع قد ينشأ حول تفسير أو تطبيق بنود هذا العقد يعرض ودياً، وفي حالة تعذر ذلك يعرض على أنظار المحكمة الابتدائية بـ {{المدينة}}.\n\nحرر في عدة نسخ مصادق عليها، بـ {{المدينة}} في " . now()->format('Y/m/d') . "\n\nتوقيع الطرف الأول:                                          توقيع الطرف الثاني:",
            
            'إنذارات' => "المملكة المغربية\n\nمكتب الأستاذ {{اسم المحامي}}\nالمحامي بهيئة {{الهيئة}}\nالعنوان: {{عنوان المكتب}}\nالهاتف: {{رقم الهاتف}}\n\nإنذار ودي بالوفاء والامتثال\n\nموجه إلى السيد(ة): {{اسم المنذر إليه الكامل}}\nالساكن بـ: {{عنوان المنذر إليه الكامل}}\n\nبناءً على طلب موكلي السيد(ة): {{اسم المنذر الكامل}}، والساكن بـ: {{عنوان المنذر}}، والجاعل محل مخابرة معه بمكتب محاميه الموقع أسفله.\n\nسيدي / سيدتي،\nيشرفني أن أنهي إلى علمكم ما يلي:\n\nبموجب {{العلاقة القانونية: مثلاً عقد كراء أو سند دين}} المؤرخ في {{تاريخ السند}}، فإنكم مدينون لموكلي بمبلغ إجمالي قدره {{المبلغ بالأرقام والكلمات}} درهم، يمثل {{سبب الدين: مثلاً واجبات كرائية متأخرة أو قيمة الكمبيالة}}.\n\nوحيث أن موكلي قد طالبكم ودياً بالوفاء بما بذمتكم في مراراً متعددة ولكن دون جدوى.\n\nلأجله، فإنني أنذركم بموجب هذا الإنذار وأضرب لكم أجلاً أقصاه {{عدد الأيام}} يوماً من تاريخ توصلكم بهذا الإنذار لتأدية المبلغ المذكور أعلاه كاملاً بين يدي موكلي أو في حساب مكتبنا.\n\nوفي حالة صرم هذا الأجل دون استجابتكم، فإن موكلي سيكون مضطراً ومكرهاً لسلوك كافة المساطر القانونية والقضائية الكفيلة بحفظ حقوقه ومصالحه، بما في ذلك المطالبة بالتعويض عن التماطل والصائر القانوني.\n\nوتقبلوا فائق التقدير والاحترام.\n\nتوقيع وإمضاء المحامي:",
            
            'شكايات' => "إلى السيد: وكيل الملك لدى المحكمة الابتدائية بـ {{المدينة}}\n\nالموضوع: شكاية من أجل {{عنوان الشكاية: مثلاً النصب والاحتيال أو إصدار شيك بدون رصيد}}\n\nلفائدة السيد(ة): {{اسم المشتكي الكامل}}، المهنة {{المهنة}}، الساكن بـ {{العنوان الكامل}}.\nنائبه: الأستاذ {{اسم المحامي}}، المحامي بهيئة {{الهيئة}}.\n\nضد السيد(ة): {{اسم المشتكى به الكامل}}، الساكن بـ {{عنوان المشتكى به}}.\n\nسيدي وكيل الملك المحترم،\n\nيتشرف المشتكي بأن يعرض على سيادتكم الوقائع التالية:\n\nحيث أنه بتاريخ {{تاريخ الواقعة}}، قام المشتكى به بـ {{سرد مختصر وتفصيلي للوقائع والأفعال المرتكبة بالتفصيل}}.\n\nوحيث أن الأفعال التي اقترفها المشتكى به تكتسي صبغة جرمية معاقب عليها بموجب القانون الجنائي المغربي خصوصاً الفصل {{الفصل القانوني إن وجد}}.\n\nوحيث أن المشتكي يتوفر على حجج تثبت ادعاءه وهي عبارة عن: {{قائمة الحجج والشهود}}.\n\nلأجله ومن أجله، يلتمس المشتكي من سيادتكم بكل احترام:\n1. إعطاء تعليماتكم السامية للضابطة القضائية المختصة من أجل إجراء بحث في موضوع هذه الشكاية واستدعاء المشتكى به والتحقيق معه.\n2. إحالة المشتكى به على المحكمة لمحاكمته طبقاً للقانون مع حفظ حق المشتكي في تقديم مطالبه المدنية.\n\nوتقبلوا سيدي وكيل الملك فائق التقدير والاحترام القانوني.\n\nتوقيع نائب المشتكي الأستاذ:",
            
            'طلبات' => "إلى السيد: رئيس المحكمة الابتدائية بـ {{المدينة}}\n\nالموضوع: طلب ترميم أو استصدار أمر بـ {{عنوان الطلب: مثلاً معاينة استعجالية أو حجز تحفظي}}\n\nلفائدة السيد(ة): {{اسم العارض الكامل}}، الحامل لبطاقة التعريف الوطنية رقم {{رقم CIN}}.\nنائبه: الأستاذ {{اسم المحامي}}، المحامي بهيئة {{الهيئة}}.\n\nسيدي الرئيس المحترم،\n\nيتشرف العارض بأن يرفع إلى سيادتكم هذا الطلب عارضاً فيه ما يلي:\n\nحيث أن العارض {{سرد أسباب الطلب والمصلحة القانونية المستعجلة}}.\n\nوحيث أن الحالة تكتسي صبغة الاستعجال القصوى وتتطلب تدخلاً عاجلاً لحفظ مصالح العارض المشروعة.\n\nوحيث أن مقتضيات الفصل {{الفصل: مثلاً 148 أو 149 من قانون المسطرة المدنية}} تسعف العارض في طلبه هذا.\n\nلأجله، يلتمس العارض من سيادتكم بكل احترام:\n- إصدار أمركم المطاع قاضياً بـ {{الإجراء المطلوب بالتفصيل: مثلاً تعيين مفوض قضائي لإجراء معاينة}}.\n\nوتقبلوا سيدي الرئيس فائق التقدير والاحترام.\n\nتحت جميع التحفظات.\n\nإمضاء نائب العارض:",
            
            'وكالات' => "المملكة المغربية\n\nوكالة خاصة / عامة في التقاضي\n\nأنا الموقع(ة) أسفله:\nالسيد(ة): {{اسم الموكل الكامل}}، الحامل لبطاقة التعريف الوطنية رقم {{رقم CIN}}، الساكن بـ {{العنوان الكامل}}.\n\nبموجب هذه الوثيقة وبكل شروط صحتها القانونية والشرعية، أشهد أنني وكلت عني الأستاذ {{اسم المحامي}}، المحامي بهيئة {{الهيئة}}، والجاعل محل المخابرة معه بمكتبه بـ {{عنوان المكتب}}.\n\nوذلك ليمثلني وينوب عني في:\n- تقديم المقالات، الشكايات، الطعون، وتتبع كافة القضايا والملفات المعروضة أو التي ستعرض أمام مختلف محاكم المملكة المغربية بمختلف درجاتها (ابتدائية، استئناف، نقض).\n- النيابة عني في حضور الجلسات، وتقديم المذكرات الجوابية، والتوقيع على كافة المحاضر والوثائق المتعلقة بالدعاوى الخاصة بي.\n- قبض المبالغ، والصلح، والإبراء، والتنازل، والتحكيم (في حالة الوكالة الشاملة).\n\nوكالة مستمرة وتامة ومفوضة لنيابة تامة لا يشوبها أي غموض.\n\nحرر في {{المدينة}} بتاريخ " . now()->format('Y/m/d') . "\n\nتوقيع وإمضاء الموكل (مع تصحيح الإمضاء):",
            
            'مذكرات' => "إلى السيد القاضي المقرر لدى المحكمة الابتدائية بـ {{المدينة}}\n\nملف رقم: {{رقم الملف القضائي}}\nجلسة يوم: {{تاريخ الجلسة القادمة}}\n\nمذكرة جوابية ودفاعية تعقيبية\n\nلفائدة السيد(ة): {{اسم العارض الكامل}} (مدعى عليه)، النائب عنه الأستاذ {{اسم المحامي}}، المحامي بهيئة {{الهيئة}}.\n\nضد السيد(ة): {{اسم المدعي الكامل}}.\n\nسيدي القاضي المحترم،\n\nيتشرف العارض بالرد على المقال الافتتاحي للدعوى بما يلي:\n\nمن حيث الشكل:\nحيث أن الدعوى الحالية قد افتقدت للشروط الشكلية المتطلبة بموجب الفصل 1 و32 من قانون المسطرة المدنية، مما يتعين معه الحكم بعدم قبولها شكلاً.\n\nمن حيث الموضوع:\nأولاً: بخصوص ادعاءات الطرف المدعي فهي عارية من الصحة وغير مؤسسة واقعاً وقانوناً، حيث أن {{الرد المفصل على الوقائع والدفوع الدفاعية}}.\n\nثانياً: من الناحية القانونية، فإن مقتضيات الفصل {{الفصل القانوني}} من قانون الالتزامات والعقود تنص على أن البينة على من ادعى، والمدعي لم يتقدم بأي دليل مقنع يؤيد دعواه.\n\nلأجله، يلتمس العارض من المحكمة الموقرة بكل احترام:\n- في الشكل: الحكم بعدم قبول الدعوى.\n- في الموضوع: الحكم برفض الطلب وإبقاء الصائر على عاتق المدعي.\n\nتحت جميع التحفظات.\n\nتوقيع نائب العارض:",
            
            default => "بسم الله الرحمن الرحيم\n\nالمملكة المغربية\n\n[اسم الوثيقة القياسية]\n\nبتاريخ " . now()->format('Y/m/d') . "\n\nنحن الموقعون أدناه:\n\nالطرف الأول: السيد(ة) {{اسم الطرف الأول}}، CIN رقم {{رقم CIN}}.\nالطرف الثاني: السيد(ة) {{اسم الطرف الثاني}}، CIN رقم {{رقم CIN}}.\n\nبموجب هذه الوثيقة تم الاتفاق على ما يلي:\n\n{{محتوى الوثيقة}}\n\nحرر في {{المدينة}} بـ " . now()->format('Y/m/d') . "\n\nإمضاء الطرفين:"
        };
    }

    // ──────────────────────────────────────────
    // Step 4 — Save Document
    // ──────────────────────────────────────────

    public function saveDocument(): void
    {
        if (empty(trim($this->documentTitle))) {
            $this->saveError = 'يرجى إدخال عنوان للوثيقة';
            return;
        }

        $this->isSaving = true;
        $this->saveError = '';

        try {
            $tenantId = auth()->user()->tenant_id;
            
            $uploadService = app(\App\Services\Upload\UploadService::class);
            $caseIdFolder = $this->selectedCaseId ? $this->selectedCaseId : 'general';
            $filename = \Illuminate\Support\Str::slug($this->documentTitle) . '_' . time() . '.txt';
            $storagePath = $uploadService->storeRaw($this->editorContent, 'documents', 'txt', $tenantId);

            $doc = Document::create([
                'tenant_id'   => $tenantId,
                'uploaded_by' => auth()->id(),
                'case_id'     => $this->selectedCaseId,
                'name'        => $this->documentTitle,
                'original_name' => $this->documentTitle . '.txt',
                'file_path'   => $storagePath,
                'storage_path'=> $storagePath,
                'disk'        => app(\App\Services\Storage\StorageResolverService::class)->resolve('documents'),
                'storage_disk'=> app(\App\Services\Storage\StorageResolverService::class)->resolve('documents'),
                'storage_provider' => app(\App\Services\Storage\StorageResolverService::class)->provider('documents'),
                'mime_type'   => 'text/plain',
                'size'        => strlen($this->editorContent),
                'is_generated' => true,
                'ai_processing_status' => \App\Enums\DocumentAIStatus::Completed,
                'ai_summary'  => mb_substr(strip_tags($this->editorContent), 0, 300),
                'generation_metadata' => [
                    'source'              => 'ai_wizard',
                    'template_id'         => $this->selectedTemplateId,
                    'content'             => $this->editorContent,
                    'ai_instructions'     => $this->aiInstructions,
                    'ai_instruction_hash' => md5($this->aiInstructions),
                ],
            ]);

            $this->savedDocumentId = $doc->id;
            $this->saveMessage = 'تم حفظ الوثيقة بنجاح!';
            $this->dispatch('notify', type: 'success', message: 'تم حفظ الوثيقة بنجاح!');

        } catch (\Exception $e) {
            $this->saveError = 'فشل الحفظ: ' . $e->getMessage();
        }

        $this->isSaving = false;
    }

    public function exportPdf(): void
    {
        if ($this->savedDocumentId) {
            $this->redirect(route('documents.show', ['locale' => app()->getLocale(), 'document' => $this->savedDocumentId]));
        }
    }

    public function render()
    {
        $categories = TemplateCategory::orderBy('name')->get();
        $templates  = DocumentTemplate::with('category')->orderBy('name')->get();
        $allCases   = LegalCase::where('tenant_id', auth()->user()->tenant_id)->with('client:id,name')->orderBy('title')->get(['id', 'title', 'client_id']);
        $allClients = Client::where('tenant_id', auth()->user()->tenant_id)->orderBy('name')->get(['id', 'name']);

        return view('livewire.document-creation-wizard', [
            'categories' => $categories,
            'templates'  => $templates,
            'allCases'   => $allCases,
            'allClients' => $allClients,
        ])->layout('layouts.app');
    }
}
