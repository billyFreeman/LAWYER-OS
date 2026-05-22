<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use BelongsToTenant;

    public $timestamps = false; // Only using created_at via DB default
    
    protected $fillable = [
        'tenant_id',
        'user_id',
        'subject_id',
        'subject_type',
        'action',
        'properties',
        'created_at',
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
    ];

    public function subject()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getLabelAttribute(): string
    {
        return match ($this->action) {
            'created' => __('activities.created'),
            'updated' => __('activities.updated'),
            'deleted' => __('activities.deleted'),
            'document_uploaded' => __('activities.document_uploaded'),
            'document_generated' => __('activities.document_generated'),
            'document_viewed' => __('activities.document_viewed'),
            'document_downloaded' => __('activities.document_downloaded'),
            'status_changed' => $this->getStatusChangedLabel(),
            default => str_replace('_', ' ', $this->action),
        };
    }

    protected function getStatusChangedLabel(): string
    {
        $newStatus = $this->properties['new']['status'] ?? 'unknown';
        
        return match ($newStatus) {
            'completed' => __('activities.marked_completed'),
            'overdue' => __('activities.marked_overdue'),
            default => __('activities.changed_status_to') . " " . str_replace('_', ' ', $newStatus),
        };
    }
}
