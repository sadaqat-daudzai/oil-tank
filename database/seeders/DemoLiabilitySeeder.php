<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\User;
use App\Services\InvoiceBalanceService;
use Illuminate\Database\Seeder;

class DemoLiabilitySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $tahir = Customer::whereRaw('LOWER(name) = ?', ['tahir'])->first();

        if (! $tahir) {
            $nextNumber = (Customer::max('id') ?? 0) + 1;
            $tahir = Customer::create([
                'customer_code' => 'CUS-'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT),
                'name' => 'Tahir',
                'phone' => '0700000003',
                'type' => 'regular',
                'opening_balance' => 500,
                'is_active' => true,
            ]);
        }

        $existingPartial = $tahir->invoices()->where('status', 'partial')->where('remaining_amount', '>', 0)->count();
        $needed = max(0, 2 - $existingPartial);

        for ($index = 1; $index <= $needed; $index++) {
            $suffix = str_pad((string) $index, 2, '0', STR_PAD_LEFT);
            $invoice = Invoice::firstOrCreate(['invoice_number' => "INV-TAHIR-DEMO-{$suffix}"], [
                'invoice_date' => today(),
                'customer_id' => $tahir->id,
                'oil_type' => 'Petrol',
                'quantity' => 1,
                'unit_type' => 'liter',
                'unit_price' => 50,
                'subtotal' => 50,
                'discount' => 0,
                'total_amount' => 50,
                'paid_amount' => 0,
                'remaining_amount' => 50,
                'payment_method' => 'credit',
                'status' => 'unpaid',
                'created_by' => $admin->id,
            ]);

            $payment = Payment::firstOrCreate(['payment_number' => "PAY-TAHIR-DEMO-{$suffix}"], [
                'payment_date' => today(),
                'customer_id' => $tahir->id,
                'invoice_id' => $invoice->id,
                'amount' => 30,
                'payment_method' => 'cash',
                'received_by' => $admin->id,
                'notes' => 'Demo partial payment',
            ]);
            PaymentAllocation::firstOrCreate(
                ['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'allocation_type' => 'invoice'],
                ['amount' => 30]
            );
            InvoiceBalanceService::refresh($invoice);
        }
    }
}
