<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildGuardian extends Model
{
    use HasFactory;

    protected $table = 'child_guardian';
    protected $guarded = array();

}
