<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class SignatureRequest extends Model
{
    use BelongsToTenant, HasUuid, HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'tenant_id',
        'document_id',
        'requested_by',
        'signer_name',
        'signer_email',
        'signer_phone',
        'signer_order',
        'token',
        'verification_method',
        'status',
        'expires_at',
        'viewed_at',
        'signed_at',
        'rejected_at',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'json',
        'expires_at' => 'datetime',
        'viewed_at' => 'datetime',
        'signed_at' => 'datetime',
        'rejected_at' => 'datetime',
        'signer_order' => 'integer',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function signature(): HasOne
    {
        return $this->hasOne(DocumentSignature::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
