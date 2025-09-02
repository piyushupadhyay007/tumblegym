<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Jay Shah',
            'email' => 'admin@tumblegym.com',
            'password' => Hash::make('admin'),
            'role' => 'admin',
            'phone' => '+91 9876543210',
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@tumblegym.com',
            'password' => Hash::make('manager'),
            'role' => 'user',
            'phone' => '+91 9876543211',
        ]);
    }
}
