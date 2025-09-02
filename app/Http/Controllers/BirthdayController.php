<?php

namespace App\Http\Controllers;

use App\Notifications\BirthdayNotification;
use Illuminate\Http\Request;
use App\Models\User;

class BirthdayController extends Controller
{

  public function index()
    {
        $todayMonth = now()->format('m');
        $todayDay = now()->format('d');

        $loggedInUser = auth()->user();

        // Admin login
        if ($loggedInUser->role === 'admin') {
           
            $staffBirthdays = User::where('user_id', $loggedInUser->id)
                ->whereRaw("MONTH(date_of_birth) = ?", [$todayMonth])
                ->whereRaw("DAY(date_of_birth) = ?", [$todayDay])
                ->get();

        // Franchise login
        } elseif ($loggedInUser->role === 'franchise') {
            
            $staffBirthdays = User::where('franchise_id', $loggedInUser->id)
                ->whereRaw("MONTH(date_of_birth) = ?", [$todayMonth])
                ->whereRaw("DAY(date_of_birth) = ?", [$todayDay])
                ->get();


        } else {
            $staffBirthdays = collect();
        }

        return view('birthdays.index', compact('staffBirthdays'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('birthdays.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('birthdays.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

     public function sendBirthdayNotifications()
    {
        // Get today's birthday users
        $today = now()->format('m-d');
        $birthdayUsers = User::whereRaw("DATE_FORMAT(date_of_birth, '%m-%d') = ?", [$today])->get();

        // Get admin (assuming role = 'admin')
        $admin = User::where('role', 'admin')->first();

        foreach ($birthdayUsers as $user) {
            $admin->notify(new BirthdayNotification($user));
        }

        return "Birthday Notifications Sent!";
    }
}
