<?php
namespace App\Exports;

use App\Models\Member;
use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;


class MemberReportExport implements FromCollection, WithHeadings
{
    protected $from;
    protected $to;

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $data = collect();

        $members = Member::whereBetween('created_at', [$this->from, $this->to])
            ->whereDoesntHave('invoices')
            ->get();

        foreach ($members as $member) {
            $data->push([
                'Mobile No' => $member->phone ?? '',
                'Parent Name' => $member->emergency_contact_name ?? '',
                'Child Name' => $member->name ?? '',
                'Email' => $member->email ?? '',
                'Total Amount Paid' => $member->membership_fee ?? 0,
                'Date' => $member->created_at->format('Y-m-d'),
                'Course' => $member->membership_type ?? '',
                'Start Date' => $member->membership_start_date ?? '',
                'End Date' => $member->membership_end_date ?? '',
                // 'Pending Amount' => $member->pending_amount ?? 0,
            ]);
        }


        $invoices = Invoice::with('member')
            ->whereBetween('created_at', [$this->from, $this->to])
            ->get();

        foreach ($invoices as $invoice) {
            $data->push([
                'Mobile No' => $invoice->member->phone ?? '',
                'Parent Name' => $invoice->member->emergency_contact_name ?? '',
                'Child Name' => $invoice->member->name ?? '',
                'Email' => $invoice->member->email ?? '',
                'Total Amount Paid' => $invoice->paid_amount ?? 0,
                'Date' => $invoice->created_at->format('Y-m-d'),
                'Course' => $invoice->member->membership_type ?? '',
                'Start Date' => $invoice->start_date ?? '',
                'End Date' => $invoice->end_date ?? '',
                'Pending Amount' => $invoice->balance ?? 0,
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Mobile No',
            'Parent Name',
            'Child Name',
            'Email',
            'Total Amount Paid',
            'Date',
            'Course',
            'Start Date',
            'End Date',
            'Pending Amount',
        ];
    }
}
