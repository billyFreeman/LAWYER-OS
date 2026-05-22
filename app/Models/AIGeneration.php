<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIGeneration extends Model
{
    use HasFactory;

    protected $table = 'ai_generations';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'feature_type',
        'status',
        'prompt_version',
        'prompt',
        'response',
        'tokens_used',
        'error_message',
    ];

    protected $casts = [
        'prompt' => 'array',
        'response' => 'array',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);
        
        static::creating(function ($model) {
            if (empty($model->tenant_id)) {
                $model->tenant_id = tenant();
            }
            if (empty($model->user_id) && auth()->check()) {
                $model->user_id = auth()->id();
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
