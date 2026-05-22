<?php

namespace App\Enums;

enum UsageMetric: string
{
    case DocumentsGenerated = 'documents_generated';
    case AiRequests         = 'ai_requests';
    case StorageUsed        = 'storage_used';
    case LawyersCount       = 'lawyers_count';
    case CasesCount         = 'cases_count';
    case EsignaturesSent    = 'e_signatures_sent';

    public function label(): string
    {
        return match($this) {
            self::DocumentsGenerated => __('billing.metric.documents_generated'),
            self::AiRequests         => __('billing.metric.ai_requests'),
            self::StorageUsed        => __('billing.metric.storage_used'),
            self::LawyersCount       => __('billing.metric.lawyers_count'),
            self::CasesCount         => __('billing.metric.cases_count'),
            self::EsignaturesSent    => __('billing.metric.e_signatures_sent'),
        };
    }

    /**
     * Maps metric to the plan limit column name.
     */
    public function planLimitColumn(): ?string
    {
        return match($this) {
            self::DocumentsGenerated => 'document_generation_limit',
            self::AiRequests         => 'ai_generation_limit',
            self::StorageUsed        => 'storage_limit_mb',
            self::LawyersCount       => 'lawyer_limit',
            self::CasesCount         => 'case_limit',
            self::EsignaturesSent    => 'signature_limit',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
