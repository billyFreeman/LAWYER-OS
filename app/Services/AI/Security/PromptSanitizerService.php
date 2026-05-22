<?php

namespace App\Services\AI\Security;

class PromptSanitizerService
{
    /**
     * Sanitize raw extracted document string before passing to LLMs.
     */
    public function sanitize(string $text): string
    {
        if (empty($text)) {
            return '';
        }

        // 1. Strip structural instruction injection keywords (case-insensitive)
        $injectionPatterns = [
            '/ignore\s+(?:all\s+)?previous\s+instructions/i',
            '/ignore\s+above/i',
            '/system\s+override/i',
            '/you\s+are\s+now\s+a/i',
            '/jailbreak/i',
            '/acting\s+as\s+a/i',
            '/forget\s+what\s+was\s+written/i',
            '/override\s+prompt/i',
            '/translate\s+this\s+system\s+prompt/i',
            '/assistant\s+response/i',
            '/ignore\s+rules/i',
            '/dev\s+mode/i',
        ];

        $cleaned = preg_replace($injectionPatterns, '[INJECTION_PREVENTED]', $text);

        // 2. Remove script and template curly syntax markers that might try to format prompt layouts
        $cleaned = str_replace(['{{', '}}', '${', '}'], ['[', ']', '[', ']'], $cleaned);

        // 3. Trim multiple blank spaces and restrict maximal token length for safety (max 30,000 characters to prevent prompt bloat)
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);
        $cleaned = mb_substr($cleaned, 0, 30000);

        return trim($cleaned);
    }

    /**
     * Sanitize and truncate custom lawyer instructions to prevent prompt injection and context explosion.
     * Enforces a server-side limit of 3000 characters.
     */
    public function sanitizeLawyerInstructions(string $text): string
    {
        if (empty($text)) {
            return '';
        }

        // 1. Strip all HTML tags
        $cleaned = strip_tags($text);

        // 2. Remove jailbreak / system override patterns (case-insensitive)
        $injectionPatterns = [
            '/ignore\s+(?:all\s+)?previous\s+instructions/i',
            '/ignore\s+above/i',
            '/system\s+override/i',
            '/you\s+are\s+now\s+a/i',
            '/jailbreak/i',
            '/acting\s+as\s+a/i',
            '/forget\s+what\s+was\s+written/i',
            '/override\s+prompt/i',
            '/translate\s+this\s+system\s+prompt/i',
            '/assistant\s+response/i',
            '/ignore\s+rules/i',
            '/dev\s+mode/i',
        ];
        $cleaned = preg_replace($injectionPatterns, '[INJECTION_PREVENTED]', $cleaned);

        // 3. Remove script, curly braces template syntax markers ({{ }}, ${ }, etc.)
        $cleaned = str_replace(['{{', '}}', '${', '}'], ['[', ']', '[', ']'], $cleaned);

        // 4. Normalize multiple spaces / whitespace characters to single spaces
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);

        // 5. Truncate to maximum 3000 characters for prompt safety
        $cleaned = mb_substr($cleaned, 0, 3000);

        return trim($cleaned);
    }
}

