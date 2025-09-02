<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $table = 'packages';
    protected $guarded = array();

    public function package_type()
    {
        return $this->belongsTo(PackageType::class);
    }

    public function invoice()
    {
        return $this->hasMany(Invoice::class);
    }

}
