<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name_ar',
        'name_fr',
        'name_en',
        'icon',
        'description',
        'color',
        'sort_order',
        'required_placeholders',
        'is_system'
    ];

    protected $casts = [
        'required_placeholders' => 'array',
        'is_system' => 'boolean',
        'sort_order' => 'integer'
    ];

    public function templates()
    {
        return $this->hasMany(DocumentTemplate::class, 'template_category_id');
    }

    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_ar;
    }
}
