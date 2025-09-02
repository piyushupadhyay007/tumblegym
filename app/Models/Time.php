<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    use HasFactory;
    protected $table = 'time';
    protected $guarded = array();

    public function invoice()
    {
        return $this->hasMany(Invoice::class);
    }
}
