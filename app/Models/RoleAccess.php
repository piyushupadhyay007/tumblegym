<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleAccess extends Model
{
    protected $table = 'role_access';

    protected $fillable = ['role', 'menus'];

    protected $casts = [
        'menus' => 'array',
    ];
}
