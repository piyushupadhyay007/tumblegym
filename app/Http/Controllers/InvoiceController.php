<?php
namespace App\Http\Controllers;

use App\Models\Day;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\member;
use App\Models\Package;
use App\Models\PackageType;
use App\Models\PaymentMode;
use App\Models\Time;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['member', 'items']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('invoice_number', 'like', "%{$searchTerm}%")
                    ->orWhere('member_id', 'like', "%{$searchTerm}%")
                    ->orWhere('due_date', 'like', "%{$searchTerm}%")
                    ->orWhere('invoice_date', 'like', "%{$searchTerm}%");
            })->orWhereHas('member', function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%")
                    ->orWhere('phone', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        if (auth()->user()->role == 'franchise') {
            $query->where('user_id', auth()->user()->id);
        }
        $perPage = $request->get('per_page', 5);
        $invoices = $query->orderBy('created_at', 'desc')->paginate($perPage);
        $invoices->appends(['per_page' => $perPage]);
        $stats = [
            'total_invoices' => Invoice::count(),
            'total_amount' => Invoice::sum('paid_amount'),
            'paid_invoices' => Invoice::where('status', 'paid')->count(),
            'pending_invoices' => Invoice::where('status', 'pending')->count(),
        ];
        if (auth()->user()->role == 'franchise') {
            $stats = [
                'total_invoices' => Invoice::where('user_id', auth()->user()->id)->count(),
                'total_amount' => Invoice::where('user_id', auth()->user()->id)->sum('paid_amount'),
                'paid_invoices' => Invoice::where('user_id', auth()->user()->id)->where('status', 'paid')->count(),
                'pending_invoices' => Invoice::where('user_id', auth()->user()->id)->where('status', 'pending')->count(),
            ];
        }
        return view('invoices.index', compact('invoices', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::where('user_id', auth()->user()->id)->orderBy('name')->get();

        if ($members->isEmpty()) {
            return redirect()->route('members.create')
                ->with('error', 'You need to create at least one member before creating an invoice.');
        }

        $packagestype = PackageType::where('user_id', auth()->user()->id)->get();
        $packages = Package::where('user_id', auth()->user()->id)->get();
        $instructors = User::where('role', 'trainer')->where('user_id', auth()->user()->id)->get();
        $users = User::where('role', 'executive')->get();
        $days = Day::all();
        $times = Time::all();
        $paymentmodes = PaymentMode::all();
        return view('invoices.create', compact('members', 'packagestype', 'packages', 'instructors', 'days', 'times', 'users', 'paymentmodes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'client' => 'required|exists:members,id',
            'package_type' => 'nullable|exists:packages_type,id',
            'package' => 'nullable|exists:packages,id',
            'days' => 'nullable|exists:days,id',
            'time' => 'nullable|exists:time,id',
            'sales_executive' => 'nullable',
            'instructor' => 'nullable',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'registration_fees' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'rate' => 'required|numeric|min:0',
            'discount_reason' => 'nullable|string|max:255',
            'payment_mode' => 'required|string|max:100',
            'payment_details' => 'nullable|string',
            'paid_amount' => 'nullable|numeric|min:0',
            'final_balance' => 'nullable|numeric|min:0',
            'comments' => 'nullable|string',
        ]);

        $invoiceNumber = $this->generateInvoiceNumber();
        $franchiseId = auth()->user()->id;
        $data = [
            'invoice_number' => $invoiceNumber,
            'member_id' => $request->client,
            'franchise_id' => $franchiseId,
            'package_type_id' => $request->package_type,
            'package_id' => $request->package,
            'day_id' => $request->days,
            'time_id' => $request->time,
            'staff_id' => $request->sales_executive,
            'instructor_id' => $request->instructor,
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'registration_fees' => $request->registration_fees,
            'discount' => $request->discount,
            'rate' => $request->rate,
            'discount_reason' => $request->discount_reason,
            'payment_mode' => $request->payment_mode,
            'payment_details' => $request->payment_details,
            'paid_amount' => $request->paid_amount,
            'balance' => $request->final_balance,
            'comments' => $request->comments,
            'user_id' => auth()->id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,

        ];
        // dd($data);
        if ($request->final_balance == 0) {
            $data['status'] = 'paid';
        }
        $invoice = Invoice::create($data);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice #' . $invoiceNumber . ' created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['member', 'user', 'instructor', 'day', 'time', 'package', 'package_type']);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $members = Member::orderBy('name')->get();
        $packagestype = PackageType::where('id', $invoice->package_type_id)->first();
        $packages = Package::where('id', $invoice->package_id)->first();

        $instructors = User::where('role', 'trainer')->get();
        $users = User::where('role', 'executive')->get();
        $days = Day::all();
        $times = Time::all();
        $paymentmodes = PaymentMode::all();
        $invoice->load('items');
        return view('invoices.edit', compact('members', 'packagestype', 'packages', 'instructors', 'days', 'times', 'users', 'invoice', 'paymentmodes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $data = [
            'member_id' => $request->member,
            'package_type_id' => $request->package_type,
            'package_id' => $request->package,
            'member_id' => $request->client,
            'day_id' => $request->days,
            'time_id' => $request->time,
            'staff_id' => $request->sales_executive,
            'instructor_id' => $request->instructor,
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'registration_fees' => $request->registration_fees,
            'discount' => $request->discount,
            'rate' => $request->rate,
            'discount_reason' => $request->discount_reason,
            'payment_mode' => $request->payment_mode,
            'payment_details' => $request->payment_details,
            'paid_amount' => $request->paid_amount,
            'balance' => $request->final_balance,
            'comments' => $request->comments,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ];

        $invoice->update($data);
        return redirect()->back()
            ->with('success', 'Invoice updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->back()
            ->with('success', 'Invoice deleted successfully!');
    }

    /**
     * Generate a unique invoice number
     */
    private function generateInvoiceNumber()
    {
        $prefix = 'TG'; // TumbleGym prefix
        $year = date('Y');
        $month = date('m');

        // Get the last invoice number for this month
        $lastInvoice = Invoice::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {
            // Extract the number part and increment
            $lastNumber = (int) substr($lastInvoice->invoice_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Update invoice status
     */
    public function updateStatus(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'status' => 'required|in:unpaid,paid,cancelled,overdue,sent'
        ]);

        $invoice->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Invoice status updated successfully!');
    }

    /**
     * Download invoice as PDF
     */
    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load(['member', 'items']);

        // You can use a PDF library like dompdf or tcpdf
        // For now, return a view that can be printed
        return view('invoices.pdf', compact('invoice'));
    }
    public function saveInvoice(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->storeAs('public/invoices', time() . '.pdf'); 

            $url = Storage::url($path);

            return response()->json(['url' => url($url)]);
        }

        return response()->json(['error' => 'File not found'], 400);
    }
}
