<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\PackageType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PackageSeeder extends Seeder
{
    public function run()
    {
        Package::create(['name' => 'Toddler 1 month 8 classess','duration' => 1,'session' => 7,'start_date' => now(),'end_date' => now(),'fees' => 20000,'package_type_id' => 1,'user_id' => 1]);
        Package::create(['name' => 'Toddler 3 month 24 classess','duration' => 10,'session' => 17,'start_date' => now(),'end_date' => now(),'fees' => 25000,'package_type_id' => 2,'user_id' => 1]);
    }
}
