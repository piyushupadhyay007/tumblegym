<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\BirthdayNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;

class BirthdayNotify extends Command
{

    protected $signature = 'birthdays:notify';

    protected $description = 'Send birthday notifications to admin';

    public function handle()
    {
        $todayMonth = Carbon::now()->format('m');
        $todayDay = Carbon::now()->format('d');


        $birthdayUsers = User::whereRaw("MONTH(date_of_birth) = ?", [$todayMonth])
            ->whereRaw("DAY(date_of_birth) = ?", [$todayDay])
            ->get();

        if ($birthdayUsers->isEmpty()) {
            $this->info('No birthdays today.');
            return;
        }
        // DB::table('notifications')->where('type', BirthdayNotification::class)->delete();
        foreach ($birthdayUsers as $user) {

            if ($user->user_id) {
                $admin = User::find($user->user_id);
                if ($admin) {
                    $admin->notify(new BirthdayNotification($user));
                }

            } elseif ($user->franchise_id) {
                $franchise = User::find($user->franchise_id);
                if ($franchise) {
                    $franchise->notify(new BirthdayNotification($user));
                }
            }
        }

        $this->info('Birthday notifications sent successfully.');
    }
}
