<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

use App\Traits\InvalidatesCaseSummary;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory, SoftDeletes, BelongsToTenant, Searchable, InvalidatesCaseSummary;

    protected $fillable = [
        'tenant_id',
        'assigned_to',
        'assigned_by',
        'case_id',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'last_reminded_at',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'last_reminded_at' => 'datetime',
    ];

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject')->latest('created_at');
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * The user assigned to this task.
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * The case this task is linked to.
     */
    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    /**
     * Get the indexable data array for the model.
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'tenant_id' => (int) $this->tenant_id,
            'case_id' => (int) $this->case_id,
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => $this->status,
        ];
    }
}
