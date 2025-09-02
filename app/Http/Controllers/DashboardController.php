<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Franchise;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembersCurrentMonth = Member::where('status', 'ACTIVE')
                                            // ->where('created_at', '>=', date('Y-m-01'))
                                            ->where('created_at', '<=', date('Y-m-t'))
                                            ->count();
        if (auth()->user()->role == 'franchise') {
            $totalMembersCurrentMonth = Member::where('user_id', auth()->user()->id)->where('status', 'ACTIVE')->where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->count();
        }
        $totalMembersLastMonth = Member::where('status', 'ACTIVE')->where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->count();
        if (auth()->user()->role == 'franchise') {
            $totalMembersLastMonth = Member::where('user_id', auth()->user()->id)->where('status', 'ACTIVE')->where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->count();
        }
        $membersBirthDaysToday = User::whereMonth('date_of_birth', date('m'))
            ->whereDay('date_of_birth', date('d'))
            ->count();
        if (auth()->user()->role == 'franchise') {
            $membersBirthDaysToday = User::where('id', auth()->user()->id)->whereMonth('date_of_birth', date('m'))
                ->whereDay('date_of_birth', date('d'))
                ->count();
            ;
        }

        $totalRevenueCurrentMonth = Invoice::where('status', 'paid')->where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->sum('paid_amount');
        if (auth()->user()->role == 'franchise') {
            $totalRevenueCurrentMonth = Invoice::where('status', 'paid')->where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->where('user_id', auth()->user()->id)->sum('paid_amount');
        }
        $totalRevenueLastMonth = Invoice::where('status', 'paid')->where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->sum('paid_amount');
        if (auth()->user()->role == 'franchise') {
            $totalRevenueLastMonth = Invoice::where('status', 'paid')->where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->where('user_id', auth()->user()->id)->sum('paid_amount');
        }
        $totalLeadsCurrentMonth = Lead::where('status', 'New')->where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->count();
        if (auth()->user()->role == 'franchise') {
            $totalLeadsCurrentMonth = Lead::where('user_id', auth()->user()->id)->where('status', 'New')->where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->count();
        }
        $totalLeadsLastMonth = Lead::where('status', 'New')->where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->count();
        if (auth()->user()->role == 'franchise') {
            $totalLeadsLastMonth = Lead::where('user_id', auth()->user()->id)->where('status', 'New')->where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->count();
        }
        $totalClientsCurrentMonth = Franchise::where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->count();
        if (auth()->user()->role == 'franchise') {
            $totalClientsCurrentMonth = Franchise::where('user_id', auth()->user()->id)->where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->count();
        }
        $totalClientsLastMonth = Franchise::where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->count();
        if (auth()->user()->role == 'franchise') {
            $totalClientsLastMonth = Franchise::where('user_id', auth()->user()->id)->where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->count();
        }
        $totalStaffCurrentMonth = User::whereNotIn('role',['admin','franchise'])->where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->count();
        if (auth()->user()->role == 'franchise') {
            $totalStaffCurrentMonth = User::where('user_id', auth()->user()->id)->where('created_at', '>=', date('Y-m-01'))->where('created_at', '<=', date('Y-m-t'))->count();
        }
        $totalStaffLastMonth = User::where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->count();
        if (auth()->user()->role == 'franchise') {
            $totalStaffLastMonth = User::where('user_id', auth()->user()->id)->where('created_at', '>=', date('Y-m-01', strtotime('last month')))->where('created_at', '<=', date('Y-m-t', strtotime('last month')))->count();
        }
        $recentLeads = Lead::where('user_id', auth()->user()->id)->latest()->paginate(3);

        return view('dashboard', compact('totalMembersCurrentMonth', 'totalMembersLastMonth', 'membersBirthDaysToday', 'totalRevenueCurrentMonth', 'totalRevenueLastMonth', 'totalLeadsCurrentMonth', 'totalLeadsLastMonth', 'totalClientsCurrentMonth', 'totalClientsLastMonth', 'totalStaffCurrentMonth', 'totalStaffLastMonth', 'recentLeads'));
    }
}