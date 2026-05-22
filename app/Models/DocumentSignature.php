<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentSignature extends Model
{
    use BelongsToTenant, HasUuid, HasFactory;

    protected $fillable = [
        'uuid',
        'tenant_id',
        'document_id',
        'signature_request_id',
        'signed_by_user_id',
        'signer_name',
        'signer_email',
        'signature_type',
        'signature_path',
        'signed_pdf_path',
        'signature_hash',
        'signed_at',
        'ip_address',
        'user_agent',
        'device_fingerprint',
        'geo_data',
        'verification_code',
        'verification_method',
        'metadata',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
        'geo_data' => 'json',
        'metadata' => 'json',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(SignatureRequest::class, 'signature_request_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_by_user_id');
    }
}
