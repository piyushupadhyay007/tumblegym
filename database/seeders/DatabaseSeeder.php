<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            ClientSeeder::class,
            MemberSeeder::class,
            PackageTypeSeeder::class,
            PackageSeeder::class,
            DaySeeder::class,
            TimeSeeder::class,
            PaymentModeSeeder::class,
            // InvoiceSeeder::class,
        ]);
    }
}
