<?php

namespace Tests\Feature\AI;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\AIProviderManager;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\DTO\AIRequest;
use App\Models\Tenant;
use App\Models\User;
use App\Models\AIGeneration;
use App\Services\AI\AIService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GeminiProviderPipelineTest extends TestCase
{
    protected Tenant $tenant;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.sqlite.database' => database_path('database.sqlite')]);
        DB::purge('sqlite');
        DB::reconnect('sqlite');
        DB::beginTransaction();

        $this->tenant = Tenant::create([
            'name' => 'Test Legal Firm',
            'email' => 'test@firm.ma',
            'status' => 'active',
        ]);

        $this->user = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Lawyer Test',
            'email' => 'lawyer@test.ma',
            'password' => bcrypt('secret123'),
        ]);

        app()->instance('tenant_id', $this->tenant->id);
        $this->actingAs($this->user);
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    /**
     * Verify that AIProviderInterface resolves to AIProviderManager and dispatches GeminiProvider.
     */
    public function test_provider_resolves_to_manager_and_dispatches_gemini(): void
    {
        $manager = app(AIProviderInterface::class);
        $this->assertInstanceOf(AIProviderManager::class, $manager);

        $activeProvider = $manager->getActiveProvider();
        $this->assertInstanceOf(GeminiProvider::class, $activeProvider);
    }

    /**
     * Verify GeminiProvider correctly sends prompt, system instructions, and response format.
     */
    public function test_gemini_provider_sends_payload_correctly(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => '{"status": "success", "content": "محتوى عربي متكامل"}']
                            ]
                        ]
                    ]
                ],
                'usageMetadata' => [
                    'promptTokenCount' => 10,
                    'candidatesTokenCount' => 20
                ]
            ], 200)
        ]);

        $request = new AIRequest(
            prompt: 'أكتب مسودة مذكرة دفاع عن حادثة سير',
            systemInstruction: 'أنت محام مغرب خبير',
            options: [
                'temperature' => 0.1,
                'max_tokens' => 2048,
                'response_format' => ['type' => 'json_object']
            ],
            tenantId: $this->tenant->id,
            userId: $this->user->id,
            feature: 'document_draft'
        );

        $manager = app(AIProviderInterface::class);
        $response = $manager->generateText($request);

        $this->assertStringContainsString('محتوى عربي متكامل', $response->text);
        $this->assertEquals(10, $response->promptTokens);
        $this->assertEquals(20, $response->completionTokens);

        Http::assertSent(function ($httpRequest) {
            $payload = json_decode($httpRequest->body(), true);
            
            // Check contents
            $this->assertEquals('أكتب مسودة مذكرة دفاع عن حادثة سير', $payload['contents'][0]['parts'][0]['text'] ?? '');
            
            // Check system instructions
            $this->assertEquals('أنت محام مغرب خبير', $payload['systemInstruction']['parts'][0]['text'] ?? '');

            // Check generation config (response format and temperature)
            $this->assertEquals(0.1, $payload['generationConfig']['temperature'] ?? 0);
            $this->assertEquals('application/json', $payload['generationConfig']['responseMimeType'] ?? '');
            
            return true;
        });
    }

    /**
     * Verify complete synchronous AIService workflow executing document generation using Gemini.
     */
    public function test_ai_service_document_draft_flow_succeeds(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => '{"sections": [{"heading": "تمهيد", "content": "حيثيات القضية وملابساتها"}]}']
                            ]
                        ]
                    ]
                ],
                'usageMetadata' => [
                    'promptTokenCount' => 50,
                    'candidatesTokenCount' => 100
                ]
            ], 200)
        ]);

        $aiService = app(AIService::class);
        $generation = $aiService->createGenerationRecord('document_draft', [
            'document_type' => 'مذكرة دفاع',
            'jurisdiction' => 'Morocco',
            'language' => 'ar',
            'case_id' => null,
            'case_details' => [],
            'goals' => [],
            'ai_instructions' => 'التركيز على الدفع بعدم الاختصاص',
        ]);

        $aiService->processDocumentDraft(
            $generation,
            'مذكرة دفاع',
            'Morocco',
            'ar',
            [],
            [],
            'التركيز على الدفع بعدم الاختصاص'
        );

        $generation->refresh();
        $this->assertEquals('completed', $generation->status);
        
        $responsePayload = $generation->response;
        $this->assertIsArray($responsePayload);
        $this->assertArrayHasKey('sections', $responsePayload);
        $this->assertEquals('تمهيد', $responsePayload['sections'][0]['heading']);
    }
}
