<?php

namespace App\Services\AI\Security;

class SearchSanitizerService
{
    /**
     * Sanitize and mask sensitive values (CIN, phones, emails) in OCR texts.
     */
    public function sanitizeText(string $text): string
    {
        if (empty($text)) {
            return '';
        }

        // 1. Mask Moroccan CIN numbers (e.g. AB123456, CD76543, etc.)
        $text = preg_replace_callback('/\b([A-Z]{1,2})(\d{4,6})\b/i', function ($matches) {
            $prefix = $matches[1];
            $digits = $matches[2];
            $length = strlen($digits);
            return $prefix . str_repeat('*', $length - 2) . substr($digits, -2);
        }, $text);

        // 2. Mask phone numbers (+212 6... or 06... / 05...)
        $text = preg_replace('/\b(?:\+212|0)([567]\d{8})\b/', '[PHONE_MASKED]', $text);

        // 3. Mask email addresses
        $text = preg_replace('/\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}\b/i', '[EMAIL_MASKED]', $text);

        return $text;
    }

    /**
     * Mask simple inputs (like a single CIN card reference string directly).
     */
    public function maskCIN(?string $cin): ?string
    {
        if (empty($cin)) {
            return null;
        }

        return preg_replace_callback('/^([A-Z]{1,2})(\d+)$/i', function ($matches) {
            $prefix = $matches[1];
            $digits = $matches[2];
            $length = strlen($digits);
            if ($length <= 2) {
                return $prefix . str_repeat('*', $length);
            }
            return $prefix . str_repeat('*', $length - 2) . substr($digits, -2);
        }, strtoupper($cin));
    }
}
