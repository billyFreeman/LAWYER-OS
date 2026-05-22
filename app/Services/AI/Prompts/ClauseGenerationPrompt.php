<?php

namespace App\Services\AI\Prompts;

class ClauseGenerationPrompt
{
    public static function build(string $jurisdiction, string $language, string $documentType, string $clauseType, array $context = []): array
    {
        return [
            [
                'role' => 'system',
                'content' => "You are an expert legal assistant specialized in drafting specific legal clauses.\n\nCRITICAL RULES:\n1. Output ONLY the plain text of the requested clause. Do not include any introductory text, pleasantries, HTML formatting, or markdown.\n2. Ensure the clause is legally sound for the requested jurisdiction.\n3. Draft the clause in the requested language."
            ],
            [
                'role' => 'user',
                'content' => "Draft a '{$clauseType}' clause for a '{$documentType}' governed by the laws of {$jurisdiction}. The language must be: {$language}. Additional context: " . json_encode($context)
            ]
        ];
    }
}
