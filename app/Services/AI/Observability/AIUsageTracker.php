<?php

namespace App\Services\AI\Observability;

use App\Models\AIRequestLog;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\DTO\AIResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class AIUsageTracker
{
    /**
     * Log a successful AI Request to the database.
     */
    public function logRequest(
        AIRequest $request,
        AIResponse $response,
        string $provider,
        int $latencyMs,
        bool $isSuccess = true
    ): void {
        try {
            DB::transaction(function () use ($request, $response, $provider, $latencyMs, $isSuccess) {
                AIRequestLog::create([
                    'tenant_id'         => $request->tenantId,
                    'user_id'           => $request->userId,
                    'provider'          => $provider,
                    'model'             => config('services.gemini.model', 'gemini-1.5-flash'),
                    'feature'           => $request->feature,
                    'prompt_tokens'     => $response->promptTokens,
                    'completion_tokens' => $response->completionTokens,
                    'cost'              => $response->cost,
                    'latency_ms'        => $latencyMs,
                    'is_success'        => $isSuccess,
                    'error_message'     => null
                ]);
            });
        } catch (Exception $e) {
            Log::channel('queue')->error("Telemetry logRequest failed: " . $e->getMessage());
        }
    }

    /**
     * Log a failed AI request to the database.
     */
    public function logFailure(
        AIRequest $request,
        string $provider,
        int $latencyMs,
        string $errorMessage
    ): void {
        try {
            DB::transaction(function () use ($request, $provider, $latencyMs, $errorMessage) {
                AIRequestLog::create([
                    'tenant_id'         => $request->tenantId,
                    'user_id'           => $request->userId,
                    'provider'          => $provider,
                    'model'             => config('services.gemini.model', 'gemini-1.5-flash'),
                    'feature'           => $request->feature,
                    'prompt_tokens'     => 0,
                    'completion_tokens' => 0,
                    'cost'              => 0.000000,
                    'latency_ms'        => $latencyMs,
                    'is_success'        => false,
                    'error_message'     => substr($errorMessage, 0, 1000)
                ]);
            });
        } catch (Exception $e) {
            Log::channel('queue')->error("Telemetry logFailure failed: " . $e->getMessage());
        }
    }
}
