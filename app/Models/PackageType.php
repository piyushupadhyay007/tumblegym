<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageType extends Model
{
    use HasFactory;

    protected $table = 'packages_type';
    protected $guarded = array();

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function invoice()
    {
        return $this->hasMany(Invoice::class);
    }

}
