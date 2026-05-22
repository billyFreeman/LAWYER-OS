<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentAIGeneration extends Model
{
    use \App\Traits\BelongsToTenant;
    
    protected $fillable = [
        'uuid',
        'tenant_id',
        'document_id',
        'provider',
        'model',
        'prompt_version',
        'document_type',
        'generated_content',
        'user_edits',
        'regeneration_count',
        'created_by',
    ];

    protected $casts = [
        'generated_content' => 'array',
        'user_edits' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

