<?php

namespace App\Services\AI\OCR;

use App\Models\Document;
use Illuminate\Support\Facades\Log;

class DocumentFingerprintService
{
    /**
     * Compute SHA-256 hash of a file path.
     */
    public function hashFile(string $filePath): string
    {
        if (!file_exists($filePath)) {
            Log::warning("File does not exist for hashing: {$filePath}. Using string fallback.");
            return hash('sha256', $filePath);
        }

        return hash_file('sha256', $filePath);
    }

    /**
     * Check if a document is an exact duplicate based on its file hash.
     */
    public function findExactDuplicate(int $tenantId, string $hash, ?int $excludeId = null): ?Document
    {
        $query = Document::where('tenant_id', $tenantId)
            ->where('generated_hash', $hash);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->first();
    }

    /**
     * Measure basic Jaccard text similarity (0.0 to 1.0) between two OCR strings.
     */
    public function textSimilarity(string $text1, string $text2): float
    {
        $words1 = array_unique(array_filter(explode(' ', strtolower(preg_replace('/[^\w\s]+/u', '', $text1)))));
        $words2 = array_unique(array_filter(explode(' ', strtolower(preg_replace('/[^\w\s]+/u', '', $text2)))));

        if (empty($words1) && empty($words2)) {
            return 1.0;
        }

        if (empty($words1) || empty($words2)) {
            return 0.0;
        }

        $intersection = count(array_intersect($words1, $words2));
        $union = count(array_unique(array_merge($words1, $words2)));

        return (float) ($intersection / $union);
    }

    /**
     * Check if a document has high OCR textual similarity to existing documents.
     */
    public function findFuzzyDuplicate(int $tenantId, string $ocrText, ?int $excludeId = null, float $threshold = 0.85): ?Document
    {
        if (strlen($ocrText) < 20) {
            return null; // Skip very short text chunks
        }

        $documents = Document::where('tenant_id', $tenantId)
            ->whereNotNull('generation_metadata')
            ->get();

        foreach ($documents as $doc) {
            if ($excludeId && $doc->id === $excludeId) {
                continue;
            }

            $existingOcr = $doc->generation_metadata['ocr_text'] ?? '';
            if (empty($existingOcr)) {
                continue;
            }

            $score = $this->textSimilarity($ocrText, $existingOcr);
            if ($score >= $threshold) {
                Log::info("Fuzzy duplicate document detected: ID {$doc->id} matches with similarity score {$score}");
                return $doc;
            }
        }

        return null;
    }
}
