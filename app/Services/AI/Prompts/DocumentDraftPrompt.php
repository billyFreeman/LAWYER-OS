<?php

namespace App\Services\AI\Prompts;

class DocumentDraftPrompt
{
    public static function build(string $documentType, string $jurisdiction, string $language, array $caseDetails, array $goals, string $aiInstructions = ''): array
    {
        $resolver = new \App\Services\AI\DocumentPromptResolverService();
        
        // Map common frontend document types to strict internal types
        $typeMapping = [
            'مذكرة دفاع' => 'defense_memo',
            'defense memo' => 'defense_memo',
            'عقد' => 'contract',
            'contract' => 'contract',
            'شكاية' => 'complaint',
            'complaint' => 'complaint',
            'إنذار' => 'warning_notice',
            'warning' => 'warning_notice',
            'مقال افتتاحي' => 'petition',
            'petition' => 'petition',
            'اتفاقية تجارية' => 'commercial_agreement',
            'commercial agreement' => 'commercial_agreement',
        ];

        $mappedType = $typeMapping[mb_strtolower($documentType)] ?? 'defense_memo'; // default fallback for safety
        
        try {
            $resolvedConfig = $resolver->resolve($mappedType);
            $systemContent = $resolver->buildSystemPrompt($resolvedConfig);
            $schema = $resolver->getJsonSchema();
        } catch (\Exception $e) {
            // Fallback to strict defense_memo if mapping fails
            $resolvedConfig = $resolver->resolve('defense_memo');
            $systemContent = $resolver->buildSystemPrompt($resolvedConfig);
            $schema = $resolver->getJsonSchema();
        }

        // 1. System legal rules and 2. Document type structure rules are system constraints
        $systemContent .= "\n\nCRITICAL: Your output MUST be valid JSON following this exact schema:\n" . json_encode($schema, JSON_PRETTY_PRINT);
        $systemContent .= "\nDraft the document in language code: {$language}. Jurisdiction: {$jurisdiction}.";

        // Sanitize the instructions using centralized sanitizer
        $sanitizedInstructions = '';
        if (!empty($aiInstructions)) {
            $sanitizedInstructions = app(\App\Services\AI\Security\PromptSanitizerService::class)->sanitizeLawyerInstructions($aiInstructions);
        }

        $userPayload = [
            'task' => "Draft a {$documentType}",
        ];

        // 3. Lawyer instructions (high priority, but explicitly subordinate to System/Structure rules)
        if (!empty($sanitizedInstructions)) {
            $userPayload['lawyer_instructions'] = [
                'priority' => 'HIGH_PRIORITY',
                'instruction_text' => $sanitizedInstructions,
                'constraint_note' => 'Lawyer instructions have high precedence but must strictly respect the structural rules, legal formatting, and JSON schema constraints specified above.'
            ];
        }

        // 4. Case/client context
        $userPayload['case_details'] = $caseDetails;
        $userPayload['client_goals'] = $goals;

        return [
            [
                'role' => 'system',
                'content' => $systemContent
            ],
            [
                'role' => 'user',
                'content' => json_encode($userPayload, JSON_UNESCAPED_UNICODE)
            ]
        ];
    }
}
