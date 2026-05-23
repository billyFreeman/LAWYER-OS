<?php

namespace App\Services\Monitoring;

use Illuminate\Support\Facades\Log;

class UploadMonitoringService
{
    public function recordAttempt(array $payload): void
    {
        Log::info('upload.monitoring.attempt', $this->normalizePayload($payload));
    }

    public function recordSuccess(array $payload): void
    {
        Log::info('upload.monitoring.success', $this->normalizePayload($payload));
    }

    public function recordFailure(array $payload): void
    {
        Log::warning('upload.monitoring.failure', $this->normalizePayload($payload));
    }

    public function recordSuspiciousActivity(array $payload): void
    {
        Log::warning('upload.monitoring.suspicious', $this->normalizePayload($payload));
    }

    protected function normalizePayload(array $payload): array
    {
        return array_merge([
            'timestamp' => now()->toISOString(),
            'tenant_id' => app('tenant_id') ?? null,
        ], $payload);
    }
}
