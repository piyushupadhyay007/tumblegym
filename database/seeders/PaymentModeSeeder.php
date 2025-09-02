<?php

namespace Database\Seeders;

use App\Models\PaymentMode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PaymentModeSeeder extends Seeder
{
    public function run()
    {
        PaymentMode::create(['name' => 'Cash', 'user_id' => 1]);
        PaymentMode::create(['name' => 'Online', 'user_id' => 1]);
        PaymentMode::create(['name' => 'Cheque', 'user_id' => 1]);
        PaymentMode::create(['name' => 'Google Pay', 'user_id' => 1]);
        PaymentMode::create(['name' => 'Paytm Money', 'user_id' => 1]);
        PaymentMode::create(['name' => 'Online Transfer', 'user_id' => 1]);
        PaymentMode::create(['name' => 'PhonePe', 'user_id' => 1]);
        PaymentMode::create(['name' => 'Whatsapp Pay', 'user_id' => 1]);
    }
}
