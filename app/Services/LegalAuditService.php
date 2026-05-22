<?php

namespace App\Services;

use App\Models\LegalAuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class LegalAuditService extends BaseService
{
    public function log(string $event, Model $auditable, ?array $oldValues = null, ?array $newValues = null, ?array $metadata = null): LegalAuditLog
    {
        return LegalAuditLog::create([
            'tenant_id'      => tenant(),
            'user_id'        => auth()->id(),
            'event'          => $event,
            'auditable_type' => get_class($auditable),
            'auditable_id'   => $auditable->id,
            'old_values'     => $oldValues,
            'new_values'     => $newValues,
            'metadata'       => $metadata,
            'ip_address'     => Request::ip(),
            'user_agent'     => Request::userAgent(),
        ]);
    }
}
