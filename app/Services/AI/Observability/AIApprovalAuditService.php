<?php

namespace App\Services\AI\Observability;

use App\Models\AIDecisionAudit;
use App\Models\Document;
use Illuminate\Support\Facades\Request;

class AIApprovalAuditService
{
    /**
     * Log an approved suggestion event.
     */
    public function logApproval(
        Document $document,
        string $feature,
        array $originalPayload,
        array $approvedPayload,
        ?array $confidenceData = null
    ): AIDecisionAudit {
        return AIDecisionAudit::create([
            'tenant_id'           => $document->tenant_id,
            'user_id'             => auth()->id() ?? $document->uploaded_by ?? 1, // Fallback if CLI/no auth
            'document_id'         => $document->id,
            'feature'             => $feature,
            'original_ai_payload' => $originalPayload,
            'approved_payload'    => $approvedPayload,
            'rejected_payload'    => null,
            'confidence_data'     => $confidenceData,
            'action_type'         => 'approved',
            'ip_address'          => Request::ip(),
        ]);
    }

    /**
     * Log an override (modified values during approval) event.
     */
    public function logOverride(
        Document $document,
        string $feature,
        array $originalPayload,
        array $approvedPayload,
        ?array $confidenceData = null
    ): AIDecisionAudit {
        return AIDecisionAudit::create([
            'tenant_id'           => $document->tenant_id,
            'user_id'             => auth()->id() ?? $document->uploaded_by ?? 1,
            'document_id'         => $document->id,
            'feature'             => $feature,
            'original_ai_payload' => $originalPayload,
            'approved_payload'    => $approvedPayload,
            'rejected_payload'    => null,
            'confidence_data'     => $confidenceData,
            'action_type'         => 'override',
            'ip_address'          => Request::ip(),
        ]);
    }

    /**
     * Log a rejection of AI suggestions.
     */
    public function logRejection(
        Document $document,
        string $feature,
        array $originalPayload,
        ?array $confidenceData = null
    ): AIDecisionAudit {
        return AIDecisionAudit::create([
            'tenant_id'           => $document->tenant_id,
            'user_id'             => auth()->id() ?? $document->uploaded_by ?? 1,
            'document_id'         => $document->id,
            'feature'             => $feature,
            'original_ai_payload' => $originalPayload,
            'approved_payload'    => null,
            'rejected_payload'    => $originalPayload,
            'confidence_data'     => $confidenceData,
            'action_type'         => 'rejected',
            'ip_address'          => Request::ip(),
        ]);
    }
}
