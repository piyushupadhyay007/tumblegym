<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'membership_type',
        'membership_start_date',
        'membership_end_date',
        'membership_fee',
        'status',
        'last_activity',
        'notes',
        'profile_image',
        'user_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'membership_start_date' => 'date',
        'membership_end_date' => 'date',
        'last_activity' => 'date',
        'membership_fee' => 'decimal:2'
    ];

    // Relationships
    public function childMembers()
    {
        return $this->hasMany(ChildMember::class, 'member_id');
    }

    // Accessors
    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function getDaysUntilExpiryAttribute()
    {
        return $this->membership_end_date ? $this->membership_end_date->diffInDays(now(), false) : null;
    }

    public function getIsExpiredAttribute()
    {
        return $this->membership_end_date ? $this->membership_end_date->isPast() : false;
    }

    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'ACTIVE' => 'bg-green-100 text-green-800',
            'INACTIVE' => 'bg-gray-100 text-gray-800',
            'PENDING' => 'bg-yellow-100 text-yellow-800',
            'EXPIRED' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    public function getMembershipTypeBadgeClassAttribute()
    {
        return match ($this->membership_type) {
            'Trial' => 'bg-blue-100 text-blue-800',
            'Basic' => 'bg-pink-100 text-pink-800',
            'Standard' => 'bg-cyan-100 text-cyan-800',
            'Premium' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'ACTIVE');
    }

    public function scopeExpiring($query, $days = 30)
    {
        return $query->whereBetween('membership_end_date', [now(), now()->addDays($days)]);
    }

    public function scopeNewThisMonth($query)
    {
        return $query->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'member_id', 'id');
    }
}
