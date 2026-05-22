<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\DTO\AIResponse;
use Illuminate\Support\Str;
use Exception;

class FakeAIProvider implements AIProviderInterface
{
    /**
     * Generate plain text response from requests.
     */
    public function generateText(AIRequest $request): AIResponse
    {
        $sleepSeconds = config('ai.fake.sleep_seconds', 2);
        sleep($sleepSeconds);

        if (config('ai.fake.simulate_failures', false) && rand(1, 10) > 8) {
            throw new Exception("Fake AI Provider Error: Simulated random network timeout.");
        }

        $prompt = $request->prompt;
        
        $content = '';
        if (Str::contains($prompt, 'drafting specific legal clauses')) {
            $content = $this->mockClauseGenerationResponse();
        } elseif (Str::contains($prompt, 'FIRST DRAFT ONLY')) {
            $content = $this->mockDocumentDraftResponse();
        } else {
            $content = "Fake fallback response from local AI provider for prompt: " . substr($prompt, 0, 50);
        }

        return new AIResponse(
            $content,
            1.0,
            ['mocked' => true],
            rand(50, 200),
            rand(100, 500),
            0.0
        );
    }

    /**
     * Extract structured data from context using dynamic schemas.
     */
    public function extractStructuredData(AIRequest $request, array $schema): AIResponse
    {
        $sleepSeconds = config('ai.fake.sleep_seconds', 2);
        sleep($sleepSeconds);

        if (config('ai.fake.simulate_failures', false) && rand(1, 10) > 8) {
            throw new Exception("Fake AI Provider Error: Simulated random network timeout.");
        }

        $prompt = $request->prompt;
        
        // Determine whether they are parsing a CIN card or a judgment/other legal doc
        $isCin = Str::contains($prompt, 'CIN') || Str::contains($prompt, 'carte') || isset($schema['properties']['cin_number']);
        $isJudgmentIntake = isset($schema['properties']['plaintiff_name']);
        
        if ($isCin) {
            $data = [
                'full_name' => 'سعيد العلمي',
                'cin_number' => 'AB123456',
                'dob' => '1985-05-15',
                'address' => '123 شارع الحسن الثاني، الدار البيضاء',
                'confidence' => 0.98
            ];
        } elseif ($isJudgmentIntake) {
            $data = [
                'plaintiff_name' => 'م. م. ش شركة النور للخدمات الرقمية',
                'defendant_name' => 'السيد أمين بنسالم',
                'plaintiff_lawyer' => 'الأستاذ رشيد البستاني',
                'defendant_lawyer' => 'الأستاذة فاطمة الزهراء العلمي',
                'cin' => 'LF987654',
                'phone' => '+212661234567',
                'address' => '32 زنقة الحرية، حي المعاريف، الدار البيضاء',
                
                'court_name' => 'المحكمة الابتدائية بتطوان',
                'chamber' => 'الغرفة المدنية',
                'case_number' => '2026/1203/45',
                'judgment_number' => '456',
                'hearing_date' => '2026-05-23',
                'filing_date' => '2025-11-02',
                'judgment_date' => '2026-04-18',
                
                'claim_amount' => '18500.00',
                'awarded_amount' => '13500.00',
                'legal_fees' => '1500.00',
                'penalties' => '500.00',
                
                'judgment_type' => 'civil_judgment',
                'appeal_deadline' => '2026-06-15',
                'execution_deadline' => '2026-08-15',
                'procedural_status' => 'executable',
                
                'summary' => 'حكم مدني ابتدائي صادر عن المحكمة الابتدائية بتطوان يقضي بأداء المدعى عليه أمين بنسالم لفائدة شركة النور للخدمات الرقمية مبلغ 13,500.00 درهم مغربي مع صائر الدعوى والتعويض.',
                'confidence' => 0.96
            ];
        } else {
            $data = [
                'document_type' => 'judgment',
                'summary' => 'حكم تجاري صادر عن المحكمة التجارية بالدار البيضاء يقضي بأداء المدعى عليه مبلغ 50,000 درهم لفائدة المدعي مع التعويض والفوائد القانونية.',
                'parties' => ['أحمد الداودي (مدعي)', 'شركة صومادير (مدعى عليها)'],
                'appeal_deadline' => '2026-06-30',
                'next_hearing_date' => '2026-06-15',
                'procedural_reference' => '2026/1203/45',
                'court_name' => 'المحكمة التجارية بالدار البيضاء',
                'confidence' => 0.95
            ];
        }

        // Keep only keys present in the schema to be compliant
        if (isset($schema['properties'])) {
            $data = array_intersect_key($data, $schema['properties']);
        }

        return new AIResponse(
            json_encode($data, JSON_UNESCAPED_UNICODE),
            $data['confidence'] ?? 0.95,
            ['mocked' => true, 'schema' => $schema],
            rand(100, 300),
            rand(150, 400),
            0.0
        );
    }

    /**
     * Generate float text embeddings for semantic indexation.
     */
    public function generateEmbeddings(string $text): array
    {
        // Return 768 mock float dimensions
        $embeddings = [];
        for ($i = 0; $i < 768; $i++) {
            $embeddings[] = (float) (rand(-1000, 1000) / 10000);
        }
        return $embeddings;
    }

    /**
     * Mock a standard legal clause.
     */
    protected function mockClauseGenerationResponse(): string
    {
        return "Confidentiality Clause: Both parties agree to maintain the strict confidentiality of all proprietary information disclosed during the term of this agreement. This obligation shall survive the termination of this agreement for a period of five (5) years. This clause is governed by the applicable commercial laws and is generated for testing purposes.";
    }

    /**
     * Mock a full document draft.
     */
    protected function mockDocumentDraftResponse(): string
    {
        return "*** AI-generated content must be reviewed by a licensed lawyer before use. ***\n\n" .
               "1. PARTIES\n" .
               "This Agreement is made between [CLIENT NAME] and the opposing party.\n\n" .
               "2. BACKGROUND\n" .
               "This is a simulated AI draft structure. The purpose of this document is to outline the preliminary terms.\n\n" .
               "3. GOVERNING LAW\n" .
               "This document is governed by the laws of the requested jurisdiction.";
    }
}
