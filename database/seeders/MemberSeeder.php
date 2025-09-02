<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class MemberSeeder extends Seeder
{
    public function run()
    {
        Member::factory()->count(3)->create();
    }
}
