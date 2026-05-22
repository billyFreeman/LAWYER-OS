<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalClause extends Model
{
    use \App\Traits\BelongsToTenant;
    
    protected $fillable = [
        'uuid',
        'tenant_id',
        'type',
        'category',
        'language',
        'clause_content',
        'tags',
        'jurisdiction',
    ];

    protected $casts = [
        'tags' => 'array',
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
