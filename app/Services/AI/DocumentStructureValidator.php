<?php

namespace App\Services\AI;

class DocumentStructureValidator
{
    /**
     * Validate the generated JSON output against the strict rules.
     * Throws an exception if validation fails.
     *
     * @param string $jsonOutput The raw JSON string returned by AI.
     * @param array $resolvedConfig The config from DocumentPromptResolverService.
     * @return array The decoded, validated JSON payload.
     * @throws \Exception
     */
    public function validate(string $jsonOutput, array $resolvedConfig): array
    {
        $data = json_decode($jsonOutput, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Structural Validation Failed: The AI did not return valid JSON.");
        }

        // 1. Verify schema
        if (!isset($data['sections']) || !is_array($data['sections'])) {
            throw new \Exception("Structural Validation Failed: Missing 'sections' array in the generated output.");
        }

        $generatedContent = mb_strtolower($jsonOutput);

        // 2. Verify forbidden words (Cross-contamination check)
        foreach ($resolvedConfig['forbidden_sections'] as $forbiddenWord) {
            if (mb_substr_count($generatedContent, mb_strtolower($forbiddenWord)) > 0) {
                throw new \Exception("Structural Validation Failed: The document contains forbidden legal terminology ('{$forbiddenWord}'). The AI incorrectly contaminated the document type.");
            }
        }

        // 3. Verify Required Sections
        $generatedHeadings = array_map(function ($section) {
            return mb_strtolower(trim($section['heading'] ?? ''));
        }, $data['sections']);

        // Since AI might rephrase headings slightly, we do a substring check
        // Or we just check if the content of the document broadly contains the required sections
        foreach ($resolvedConfig['required_sections'] as $requiredSection) {
            $found = false;
            foreach ($generatedHeadings as $heading) {
                if (mb_substr_count($heading, mb_strtolower($requiredSection)) > 0) {
                    $found = true;
                    break;
                }
            }

            // Fallback: check the entire output text just in case it missed the exact heading format
            if (!$found && mb_substr_count($generatedContent, mb_strtolower($requiredSection)) > 0) {
                $found = true;
            }

            if (!$found) {
                // If it's a strict failure, throw. For now, we just enforce the forbidden words strictly,
                // and loosely warn on required sections. But since the CTO asked for strict structure:
                throw new \Exception("Structural Validation Failed: Missing required section '{$requiredSection}'.");
            }
        }

        return $data;
    }
}
