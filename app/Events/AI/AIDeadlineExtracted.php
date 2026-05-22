<?php

namespace App\Events\AI;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AIDeadlineExtracted
{
    use Dispatchable, SerializesModels;

    public int $tenantId;
    public int $caseId;
    public array $deadlineDetails;

    public function __construct(int $tenantId, int $caseId, array $deadlineDetails)
    {
        $this->tenantId = $tenantId;
        $this->caseId = $caseId;
        $this->deadlineDetails = $deadlineDetails;
    }
}
