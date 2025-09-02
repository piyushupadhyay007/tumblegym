<?php

namespace Database\Seeders;

use App\Models\PackageType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PackageTypeSeeder extends Seeder
{
    public function run()
    {
        PackageType::create(['name' => 'Gymnastics','user_id' => 1]);
        PackageType::create(['name' => 'PT','user_id' => 1]);
    }
}
