<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

use App\Traits\InvalidatesCaseSummary;

class Document extends Model
{
    use BelongsToTenant, HasFactory, SoftDeletes, HasUuid, Searchable, InvalidatesCaseSummary;

    /**
     * The attributes that are mass assignable.
     * 
     * HARDENING: tenant_id and uploaded_by are removed to prevent mass-assignment vulnerabilities.
     */
    protected $fillable = [
        'uuid',
        'case_id',
        'case_event_id',
        'name',
        'original_name',
        'file_path',
        'size',
        'mime_type',
        'disk',
        'is_generated',
        'template_id',
        'template_version',
        'template_version_id',
        'rendered_content',
        'template_snapshot',
        'generated_hash',
        'generation_metadata',
        'ai_processing_status',
        'ai_processed_at',
        'ai_failed_at',
        'ai_error_message',
        'ai_confidence_score',
        'is_starred',
        'is_confidential',
        'ocr_status',
        'ai_summary',
        'extracted_deadlines',
        'tags',
        'preview_image_path',
    ];

    protected $casts = [
        'is_generated' => 'boolean',
        'size'         => 'integer',
        'template_snapshot' => 'json',
        'generation_metadata' => 'json',
        'ai_processing_status' => \App\Enums\DocumentAIStatus::class,
        'ai_processed_at' => 'datetime',
        'ai_failed_at' => 'datetime',
        'ai_confidence_score' => 'float',
        'is_starred' => 'boolean',
        'is_confidential' => 'boolean',
        'extracted_deadlines' => 'array',
        'tags' => 'array',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    public function case(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    /**
     * Get the client associated with the document via the case.
     */
    public function client()
    {
        return $this->hasOneThrough(
            Client::class,
            LegalCase::class,
            'id', // Foreign key on cases table (case ID)
            'id', // Foreign key on clients table (client ID)
            'case_id', // Local key on documents table
            'client_id' // Local key on cases table
        );
    }

    /**
     * Get the user who uploaded the document.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the template used to generate this document (if applicable).
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(DocumentTemplate::class, 'template_id');
    }

    /**
     * Get the signature requests for the document.
     */
    public function signatureRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SignatureRequest::class);
    }

    /**
     * Check if the document has at least one completed signature.
     */
    public function isSigned(): bool
    {
        return $this->signatures()->exists();
    }

    /**
     * Get the completed signatures for the document.
     */
    public function signatures(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DocumentSignature::class);
    }

    /**
     * Get the audit events for the document signatures.
     */
    public function signatureEvents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DocumentSignatureEvent::class);
    }

    /**
     * Get the decision audit events for the AI suggestions.
     */
    public function aiDecisionAudits(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AIDecisionAudit::class);
    }

    /**
     * Get the indexable data array for the model.
     */
    public function toSearchableArray(): array
    {
        $meta = $this->generation_metadata ?? [];
        $sanitizer = app(\App\Services\AI\Security\SearchSanitizerService::class);
        
        $ocrText = $meta['ocr_text'] ?? '';
        $summary = $this->ai_summary ?? $meta['extracted_suggestions']['summary'] ?? '';

        return [
            'id' => (int) $this->id,
            'tenant_id' => (int) $this->tenant_id,
            'case_id' => (int) $this->case_id,
            'name' => $this->name,
            'original_name' => $this->original_name,
            'file_path' => $this->file_path,
            'ocr_text' => $sanitizer->sanitizeText($ocrText),
            'ai_classification' => $meta['ai_classification'] ?? '',
            'summary' => $sanitizer->sanitizeText($summary),
            'is_confidential' => (bool) $this->is_confidential,
            'tags' => is_array($this->tags) ? implode(' ', $this->tags) : '',
        ];
    }
}
