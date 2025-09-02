<?php

namespace App\Helpers;

class InvoiceHelper
{
    public static function generateInvoiceNumber()
    {
        $lastInvoice = \App\Models\Invoice::latest()->first();
        $number = $lastInvoice ? intval(substr($lastInvoice->invoice_no, 4)) + 1 : 1;
        return 'INV-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public static function calculateTax($amount, $rate = 0.10)
    {
        return $amount * $rate;
    }

    public static function formatCurrency($amount)
    {
        return '₹' . number_format($amount, 2);
    }
}