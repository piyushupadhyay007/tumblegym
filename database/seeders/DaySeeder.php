<?php

namespace Database\Seeders;

use App\Models\Day;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DaySeeder extends Seeder
{
    public function run()
    {
        Day::create(['name' => 'Monday,Tuesday','user_id' => 1]);
        Day::create(['name' => 'Monday,Tuesday,Wednesday','user_id' => 1]);
    }
}
