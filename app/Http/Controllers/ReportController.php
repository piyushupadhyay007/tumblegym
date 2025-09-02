<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\MemberReportExport;
use Maatwebsite\Excel\Facades\Excel;
class ReportController extends Controller
{
    public function index()
    {
        $monthlyRevenue = Invoice::where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');
        if (auth()->user()->role == 'franchise') {
            $monthlyRevenue = Invoice::where('user_id', auth()->user()->id)->where('status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount');
        }

        $yearlyRevenue = Invoice::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');
        if (auth()->user()->role == 'franchise') {
            $yearlyRevenue = Invoice::where('user_id', auth()->user()->id)->where('status', 'paid')
                ->whereYear('created_at', now()->year)
                ->sum('total_amount');
        }

        $activeMembers = Client::where('membership_end', '>', now())->count();
        if (auth()->user()->role == 'franchise') {
            $activeMembers = Client::where('user_id', auth()->user()->id)->where('membership_end', '>', now())->count();
        }
        $expiredMembers = Client::where('membership_end', '<=', now())->count();
        if (auth()->user()->role == 'franchise') {
            $expiredMembers = Client::where('user_id', auth()->user()->id)->where('membership_end', '<=', now())->count();
        }

        $recentInvoices = Invoice::with('client')->latest()->take(5)->get();
        if (auth()->user()->role == 'franchise') {
            $recentInvoices = Invoice::with('client')->where('user_id', auth()->user()->id)->latest()->take(5)->get();
        }

        return view('reports.index', compact(
            'monthlyRevenue',
            'yearlyRevenue',
            'activeMembers',
            'expiredMembers',
            'recentInvoices'
        ));
    }

    public function collection_report()
    {
        return view('reports.collection_report');
    }
    public function balance_report()
    {
        return view('reports.balance_report');
    }
    public function balance_sheet_report()
    {
        return view('reports.balance_sheet_report');
    }

    public function sales_report()
    {
        return view('reports.sales_report');
    }
    public function exportEnrollmentReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:from_date',
        ]);

        $from = $request->start_date;
        $to = $request->end_date;

        $fileName = "Report_{$from}_to_{$to}.xlsx";

        return Excel::download(new MemberReportExport($from, $to), $fileName);
    }
}
