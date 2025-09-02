<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Client;

class InvoiceSeeder extends Seeder
{
    public function run()
    {
        $clients = Client::all();

        foreach ($clients as $index => $client) {
            $subtotal = 150.00;
            $taxAmount = $subtotal * 0.10;
            $totalAmount = $subtotal + $taxAmount;

            $invoice = Invoice::create([
                'client_id' => $client->id,
                'invoice_date' => now()->subDays($index),
                'due_date' => now()->addDays(30 - $index),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'status' => $index % 3 == 0 ? 'paid' : ($index % 3 == 1 ? 'unpaid' : 'paid'),
                'notes' => 'Thank you for your business!',
            ]);

            // Add invoice items
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => 'Monthly Membership Fee',
                'quantity' => 1,
                'unit_price' => 120.00,
                'amount' => 120.00,
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => 'Trial Class Add-on',
                'quantity' => 1,
                'unit_price' => 30.00,
                'amount' => 30.00,
            ]);
        }
    }
}
