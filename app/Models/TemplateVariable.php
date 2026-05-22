<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateVariable extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label_en',
        'label_ar',
        'label_fr',
        'source_model',
        'source_path',
        'formatting_rules',
        'category'
    ];

    protected $casts = [
        'formatting_rules' => 'json'
    ];
}
