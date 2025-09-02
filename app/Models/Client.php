<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'date_of_birth',
        'gender',
        'membership_start',
        'membership_end',
        'membership_type',
        'membership_fee',
        'avatar',
        'name',
        'email',
        'phone',
        'address',
        'status',
        'membership_type',
        'emergency_contact',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'membership_start' => 'date',
        'membership_end' => 'date',
        'membership_fee' => 'decimal:2',
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random';
    }
}


