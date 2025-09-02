<?php

namespace Database\Seeders;

use App\Models\Time;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class TimeSeeder extends Seeder
{
    public function run()
    {
        Time::create(['name' => '3 to 5','user_id' => 1]);
        Time::create(['name' => '10 to 7','user_id' => 1]);
    }
}
