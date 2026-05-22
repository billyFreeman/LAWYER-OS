<?php

namespace App\Enums;

enum DocumentAIStatus: string
{
    case Pending        = 'pending';
    case Queued         = 'queued';
    case Processing     = 'processing';
    case Completed      = 'completed';
    case Failed         = 'failed';
    case RequiresReview = 'requires_review';

    /**
     * Get user-friendly translated labels.
     */
    public function label(): string
    {
        return __("documents.ai_status.{$this->value}");
    }

    /**
     * Get static Tailwind badge classes to prevent production pruning.
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::Pending        => 'bg-slate-100 text-slate-700 border border-slate-200',
            self::Queued         => 'bg-blue-50 text-blue-700 border border-blue-200 animate-pulse',
            self::Processing     => 'bg-indigo-50 text-indigo-700 border border-indigo-200 animate-pulse',
            self::Completed      => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            self::Failed         => 'bg-red-50 text-red-700 border border-red-200',
            self::RequiresReview => 'bg-amber-50 text-amber-700 border border-amber-200 font-semibold',
        };
    }
}
