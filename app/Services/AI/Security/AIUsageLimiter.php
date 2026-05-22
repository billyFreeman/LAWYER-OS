<?php

namespace App\Services\AI\Security;

use App\Models\Tenant;
use App\Models\AIRequestLog;
use Exception;

class AIUsageLimiter
{
    /**
     * Verify if a tenant is authorized to run an AI task based on daily usage and payloads.
     *
     * @param int $tenantId The active tenant
     * @param string $feature The requested feature (ocr, summary, general)
     * @param array $fileMetadata Optional metadata like pages count or file size
     * @throws Exception if quota or limits are exceeded
     */
    public function checkQuota(int $tenantId, string $feature, array $fileMetadata = []): void
    {
        // 1. Validate strict payload boundaries (always enforced, even in local/testing environments)
        if (isset($fileMetadata['pages']) && $fileMetadata['pages'] > 30) {
            throw new Exception("Document size exceeds maximum allowable limit of 30 pages for OCR processing.");
        }

        if (isset($fileMetadata['size_bytes']) && $fileMetadata['size_bytes'] > 10 * 1024 * 1024) { // 10MB
            throw new Exception("File size exceeds maximum allowable limit of 10MB.");
        }

        // Bypass daily quota limits in local/dev environment to allow unrestricted testing
        if (app()->environment('local', 'testing')) {
            return;
        }

        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            throw new Exception("Tenant invalid or not found.");
        }

        // 2. Plan classification
        $plan = strtolower($tenant->subscription_plan ?? 'starter');

        // 3. Count daily features requested
        $todayLogs = AIRequestLog::where('tenant_id', $tenantId)
            ->whereDate('created_at', today())
            ->where('is_success', true)
            ->get();

        $ocrCount = $todayLogs->where('feature', 'ocr')->count();
        $summaryCount = $todayLogs->where('feature', 'summary')->count();
        $totalCount = $todayLogs->count();

        // Starter Limitations
        if ($plan === 'starter') {
            if ($feature === 'ocr' && $ocrCount >= 100) {
                throw new Exception("Daily OCR scan quota (100 / day) exceeded on Starter Plan. Upgrade to Professional.");
            }
            if ($feature === 'summary' && $summaryCount >= 100) {
                throw new Exception("Daily Document Summary quota (100 / day) exceeded on Starter Plan.");
            }
            if ($totalCount >= 300) {
                throw new Exception("Daily total AI operation quota reached for Starter Plan.");
            }
        }

        // Professional Limitations
        if ($plan === 'professional' || $plan === 'pro') {
            if ($totalCount >= 500) {
                throw new Exception("Daily total AI operations limit (500 / day) reached for Professional Plan.");
            }
        }
    }
}
