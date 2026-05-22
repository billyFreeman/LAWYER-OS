<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIRequestLog extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'ai_request_logs';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'provider',
        'model',
        'feature',
        'prompt_tokens',
        'completion_tokens',
        'cost',
        'latency_ms',
        'is_success',
        'error_message'
    ];

    protected $casts = [
        'is_success'        => 'boolean',
        'cost'              => 'float',
        'prompt_tokens'     => 'integer',
        'completion_tokens' => 'integer',
        'latency_ms'        => 'integer',
    ];

    // Relationships

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
