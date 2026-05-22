<?php

namespace App\Services\AI;

class DocumentPromptResolverService
{
    /**
     * Resolve the strict prompt configuration for a given document type.
     */
    public function resolve(string $documentType): array
    {
        $config = config('legal_document_prompts');
        
        if (!isset($config[$documentType])) {
            throw new \Exception("Document type '{$documentType}' is not supported by the strict AI registry.");
        }

        $typeConfig = $config[$documentType];

        return [
            'document_type' => $documentType,
            'role_context' => $typeConfig['role_context'],
            'required_sections' => $typeConfig['required_sections'],
            'forbidden_sections' => $typeConfig['forbidden_sections'],
            'tone' => $typeConfig['tone'],
        ];
    }

    /**
     * Generate the strict system prompt string based on the resolved config.
     */
    public function buildSystemPrompt(array $resolvedConfig): string
    {
        $requiredSections = implode(', ', $resolvedConfig['required_sections']);
        $forbiddenSections = implode(', ', $resolvedConfig['forbidden_sections']);
        
        $prompt = "{$resolvedConfig['role_context']}\n\n";
        
        $prompt .= "CRITICAL GENERATION SAFETY RULES:\n";
        $prompt .= "1. NEVER invent or hallucinate Moroccan legal article numbers. If an article number is unknown, omit it or write [رقم الفصل مطلوب].\n";
        $prompt .= "2. NEVER fabricate courts, jurisdictions, or jurisprudence.\n";
        $prompt .= "3. NEVER fabricate identities, names, or ID numbers. If information is missing, you MUST insert: [معلومة مطلوبة]\n\n";

        $prompt .= "DOCUMENT STRUCTURE REQUIREMENTS:\n";
        $prompt .= "You MUST generate the document in a strict structured JSON format. DO NOT generate pure markdown.\n";
        $prompt .= "You MUST include exactly these sections, and in this order:\n";
        $prompt .= "[ {$requiredSections} ]\n\n";

        $prompt .= "FORBIDDEN CONTENT:\n";
        $prompt .= "You MUST NEVER generate or include any of the following terms or sections:\n";
        $prompt .= "[ {$forbiddenSections} ]\n\n";

        $prompt .= "TONE AND STYLE:\n";
        $prompt .= "{$resolvedConfig['tone']}\n";

        return $prompt;
    }

    /**
     * Define the exact JSON schema that Gemini must follow.
     */
    public function getJsonSchema(): array
    {
        return [
            "type" => "object",
            "properties" => [
                "document_title" => [
                    "type" => "string",
                    "description" => "The title of the document."
                ],
                "document_type" => [
                    "type" => "string",
                    "description" => "The type of the document (e.g. contract, complaint)."
                ],
                "language" => [
                    "type" => "string",
                    "description" => "The language code of the document (ar, fr)."
                ],
                "sections" => [
                    "type" => "array",
                    "items" => [
                        "type" => "object",
                        "properties" => [
                            "heading" => [
                                "type" => "string",
                                "description" => "The title of the section."
                            ],
                            "content" => [
                                "type" => "string",
                                "description" => "The detailed legal content of this section."
                            ]
                        ],
                        "required" => ["heading", "content"]
                    ]
                ]
            ],
            "required" => ["document_title", "document_type", "language", "sections"]
        ];
    }
}
