<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildMember extends Model
{
    use HasFactory;

    protected $table = 'child_members';
    protected $guarded = array();

    // Relationships
    public function parentMember()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
    
     public function guardians()
    {
        return $this->belongsTo(ChildGuardian::class, 'child_member_id');
    }

    // Accessors
    public function getAgeAttribute()
    {
        return $this->attributes['age'];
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
        return match($this->status) {
            'ACTIVE' => 'bg-green-100 text-green-800',
            'INACTIVE' => 'bg-gray-100 text-gray-800',
            'PENDING' => 'bg-yellow-100 text-yellow-800',
            'EXPIRED' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    public function getMembershipTypeBadgeClassAttribute()
    {
        return match($this->membership_type) {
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
}
