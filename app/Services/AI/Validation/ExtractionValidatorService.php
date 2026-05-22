<?php

namespace App\Services\AI\Validation;

use Carbon\Carbon;

class ExtractionValidatorService
{
    /**
     * Validate Moroccan National Identity Card (CIN) format.
     * Examples: 'A123456', 'AB123456', 'C76543'
     */
    public function validateCIN(?string $cin): bool
    {
        if (empty($cin)) {
            return false;
        }

        $cleanCin = strtoupper(trim(str_replace(' ', '', $cin)));
        
        // Pattern: 1 to 2 uppercase letters followed by 5 to 7 digits
        return (bool) preg_match('/^[A-Z]{1,2}\d{5,7}$/', $cleanCin);
    }

    /**
     * Validate and parse a target legal date (e.g. Appeal, Hearing).
     */
    public function validateDate(?string $dateString): ?string
    {
        if (empty($dateString)) {
            return null;
        }

        try {
            // Attempt standard Carbon parsing
            $parsed = Carbon::parse($dateString);
            
            // Dates in the deep past or far future should be rejected or normalized
            if ($parsed->year < 1900 || $parsed->year > 2100) {
                return null;
            }

            return $parsed->toDateString(); // YYYY-MM-DD
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Normalize Moroccan Judicial Court Names into enterprise standardized listings.
     */
    public function normalizeCourtName(?string $courtName): string
    {
        if (empty($courtName)) {
            return 'محكمة غير محددة'; // Unspecified Court
        }

        $courtName = trim($courtName);

        $mapping = [
            'TPI' => 'المحكمة الابتدائية', // Tribunal de Première Instance
            'Tribunal de Premiere Instance' => 'المحكمة الابتدائية',
            'Cour d\'Appel' => 'محكمة الاستئناف',
            'Cour d Appel' => 'محكمة الاستئناف',
            'Cassation' => 'محكمة النقض',
            'Cour de Cassation' => 'محكمة النقض',
            'Commercial' => 'المحكمة التجارية',
            'Administrative' => 'المحكمة الإدارية',
        ];

        foreach ($mapping as $key => $standardArabic) {
            if (stripos($courtName, $key) !== false || mb_stripos($courtName, $standardArabic) !== false) {
                return $standardArabic;
            }
        }

        return $courtName; // Return original if not matched
    }

    /**
     * Validate Invoice amount figures.
     */
    public function validateInvoiceAmount(?float $amount): bool
    {
        if ($amount === null) {
            return false;
        }

        // Amount must be positive and within realistic legal SaaS limits (under 1,000,000 MAD)
        return $amount >= 0 && $amount < 1000000;
    }

    /**
     * Validate standard Moroccan judicial decision reference format (e.g., '1234/2026' or '1234/2301/2026').
     */
    public function validateProceduralReference(?string $reference): bool
    {
        if (empty($reference)) {
            return false;
        }

        $cleanRef = trim($reference);

        // Assert at least 1 digit, a slash, and a 4 digit year
        return (bool) preg_match('/^\d+(?:\/\d+)*\/\d{4}$/', $cleanRef);
    }
}
