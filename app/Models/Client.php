<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use BelongsToTenant, SoftDeletes, HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'address', 'notes',
        'tenant_id', 'user_id', 'type', 'status',
        'primary_contact', 'industry',
        'cin', 'rc', 'patent', 'cnss_number',
        'avatar_path', 'cin_front_path', 'cin_back_path',
    ];

    protected $casts = [
        'type' => \App\Enums\ClientType::class,
    ];

    // 🔗 Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cases()
    {
        return $this->hasMany(LegalCase::class, 'client_id');
    }

    public function billings()
    {
        return $this->hasMany(CaseBilling::class);
    }

    public function documents()
    {
        return $this->hasManyThrough(Document::class, LegalCase::class, 'client_id', 'case_id');
    }

    public function activeCases()
    {
        return $this->hasMany(LegalCase::class, 'client_id')->where('status', 'open');
    }

    // 🎨 Status color helper
    public function statusColor(): string
    {
        return match($this->status) {
            'active'   => 'emerald',
            'pending'  => 'amber',
            'archived' => 'slate',
            default    => 'slate',
        };
    }

    // 🔤 Avatar initials
    public function initials(): string
    {
        $words = explode(' ', $this->name);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }

        return strtoupper(substr($this->name, 0, 2));
    }

    // 💰 Financial Engine
    public function totalBilled(): float
    {
        return (float) $this->billings()->where('status', '!=', \App\Enums\CaseBillingStatus::Canceled)->sum('total_amount');
    }

    public function totalPaid(): float
    {
        return (float) $this->billings()->sum('paid_amount');
    }

    public function outstandingBalance(): float
    {
        return (float) $this->billings()->where('status', '!=', \App\Enums\CaseBillingStatus::Canceled)->sum('balance_due');
    }
}
