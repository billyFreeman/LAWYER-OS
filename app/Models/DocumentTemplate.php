<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentTemplate extends Model
{
    use BelongsToTenant, HasFactory;

    protected $fillable = [
        'tenant_id',
        'template_category_id',
        'current_version_id',
        'name',
        'slug',
        'content',
        'version',
        'is_system',
        'is_active',
        'language',
        'jurisdiction',
        'placeholders',
        'tags',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'placeholders' => 'json',
        'tags' => 'json',
        'is_system' => 'boolean',
        'is_active' => 'boolean'
    ];

    public function templateCategory()
    {
        return $this->belongsTo(TemplateCategory::class, 'template_category_id');
    }

    public function versions()
    {
        return $this->hasMany(DocumentTemplateVersion::class, 'document_template_id');
    }

    public function currentVersion()
    {
        return $this->belongsTo(DocumentTemplateVersion::class, 'current_version_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($template) {
            $version = $template->versions()->create([
                'version' => 1,
                'content' => $template->content,
                'placeholders' => $template->placeholders,
                'created_by' => auth()->id()
            ]);
            $template->updateQuietly(['current_version_id' => $version->id, 'version' => 1]);
        });

        static::updating(function ($template) {
            if ($template->isDirty('content') || $template->isDirty('placeholders')) {
                $newVersionNumber = ($template->versions()->max('version') ?? 0) + 1;
                $version = $template->versions()->create([
                    'version' => $newVersionNumber,
                    'content' => $template->content,
                    'placeholders' => $template->placeholders,
                    'created_by' => auth()->id(),
                    'notes' => 'Automatic version update'
                ]);
                $template->current_version_id = $version->id;
                $template->version = $newVersionNumber;
            }
        });
    }

    /**
     * Get the tenant that owns the template.
     * Note: tenant_id is nullable (null = global templates).
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
