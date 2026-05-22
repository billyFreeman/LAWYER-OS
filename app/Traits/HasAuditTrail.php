<?php

namespace App\Traits;

use App\Services\LegalAuditService;
use Illuminate\Database\Eloquent\Model;

trait HasAuditTrail
{
    public static function bootHasAuditTrail()
    {
        static::updated(function (Model $model) {
            $oldValues = $model->getOriginal();
            $newValues = $model->getAttributes();
            
            // Only log if something actually changed and it's not just timestamps
            $changes = $model->getChanges();
            unset($changes['updated_at']);
            
            if (!empty($changes)) {
                app(LegalAuditService::class)->log(
                    'updated', 
                    $model, 
                    array_intersect_key($oldValues, $changes), 
                    $changes
                );
            }
        });

        static::deleted(function (Model $model) {
            app(LegalAuditService::class)->log('deleted', $model, $model->toArray());
        });

        static::created(function (Model $model) {
            app(LegalAuditService::class)->log('created', $model, null, $model->toArray());
        });
    }
}
