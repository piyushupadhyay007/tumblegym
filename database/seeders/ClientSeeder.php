<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run()
    {
        $clients = [
            [
                'name' => 'Devdas B',
                'email' => 'georgia.young@example.com',
                'phone' => '+91 9876543212',
                'membership_type' => 'monthly',
                'membership_fee' => 2000.00,
                'membership_start' => now(),
                'membership_end' => now()->addMonth(),
                'user_id' => 1
            ],
            [
                'name' => 'Surya Kala',
                'email' => 'felicia.reid@example.com',
                'phone' => '+91 9876543213',
                'membership_type' => 'monthly',
                'membership_fee' => 2000.00,
                'membership_start' => now(),
                'membership_end' => now()->addMonth(),
                'user_id' => 1
            ],
            [
                'name' => 'Chaitanya Rathi',
                'email' => 'nathan.roberts@example.com',
                'phone' => '+91 9876543214',
                'membership_type' => 'monthly',
                'membership_fee' => 2000.00,
                'membership_start' => now(),
                'membership_end' => now()->addMonth(),
                'user_id' => 1
            ],
            [
                'name' => 'Hema Chaudhari',
                'email' => 'sara.cruz@example.com',
                'phone' => '+91 9876543215',
                'membership_type' => 'monthly',
                'membership_fee' => 2000.00,
                'membership_start' => now(),
                'membership_end' => now()->addMonth(),
                'user_id' => 1
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}