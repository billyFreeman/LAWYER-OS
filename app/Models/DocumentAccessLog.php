<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentAccessLog extends Model
{
    use HasFactory;

    protected $table = 'document_access_logs';

    protected $fillable = [
        'tenant_id', 'document_id', 'user_id', 'action', 'ip_address', 'user_agent'
    ];
}
