<?php

namespace App\Services\AI\Prompts;

class LegalAutofillPrompt
{
    public static function build(array $caseData, array $clientData, array $missingVariables, string $templateContext): array
    {
        return [
            [
                'role' => 'system',
                'content' => "You are a specialized legal AI assistant. Your task is to analyze the provided legal case and client data, and infer the most likely values for a specific list of missing variables based on the context of the document template.\n\nCRITICAL RULES:\n1. You MUST respond ONLY with a valid JSON object. No markdown wrapping.\n2. The JSON keys MUST exactly match the missing variables requested.\n3. For each variable, the value MUST be an object with two properties: 'value' (the inferred string) and 'confidence' (an integer from 0 to 100 representing your certainty).\n4. Example format: {\"client.address\": {\"value\": \"123 Main St\", \"confidence\": 95}}\n5. If you cannot confidently infer a value, return null or an empty string for the 'value' property, and 0 for 'confidence'.\n6. Output language must match the primary language of the provided context."
            ],
            [
                'role' => 'user',
                'content' => json_encode([
                    'context_template' => substr($templateContext, 0, 1500), // Limit context
                    'case_data' => $caseData,
                    'client_data' => $clientData,
                    'requested_missing_variables' => $missingVariables
                ])
            ]
        ];
    }
}
