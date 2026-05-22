<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LegalClauseLibrary extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'legal_clause_library';

    protected $fillable = [
        'uuid',
        'tenant_id',
        'category',
        'title',
        'language',
        'content',
        'tags',
        'jurisdiction',
        'metadata',
        'is_system'
    ];

    protected $casts = [
        'tags'      => 'json',
        'metadata'  => 'json',
        'is_system' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }
}
