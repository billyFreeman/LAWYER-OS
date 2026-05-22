<?php

namespace App\Traits;

use App\Services\AI\CaseSummaryInvalidationService;

trait InvalidatesCaseSummary
{
    public static function bootInvalidatesCaseSummary()
    {
        static::saved(function ($model) {
            $model->invalidateRelatedCaseSummary();
        });

        static::deleted(function ($model) {
            $model->invalidateRelatedCaseSummary();
        });
    }

    protected function invalidateRelatedCaseSummary()
    {
        // For LegalCase itself
        if ($this instanceof \App\Models\LegalCase) {
            app(CaseSummaryInvalidationService::class)->markAsStale($this->id);
            return;
        }

        // For child models (Document, Hearing, Task, etc.)
        if (!empty($this->case_id)) {
            app(CaseSummaryInvalidationService::class)->markAsStale($this->case_id);
        }
    }
}
