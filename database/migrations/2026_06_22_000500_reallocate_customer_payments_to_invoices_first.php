<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $payments = DB::table('payments')
                ->whereNull('invoice_id')
                ->orderBy('payment_date')
                ->orderBy('id')
                ->get();

            if ($payments->isEmpty()) {
                return;
            }

            DB::table('payment_allocations')->whereIn('payment_id', $payments->pluck('id'))->delete();

            foreach ($payments as $payment) {
                $remaining = (float) $payment->amount;
                $invoices = DB::table('invoices')
                    ->where('customer_id', $payment->customer_id)
                    ->where('status', '!=', 'cancelled')
                    ->where('created_at', '<=', $payment->created_at)
                    ->orderBy('invoice_date')
                    ->orderBy('id')
                    ->get();

                foreach ($invoices as $invoice) {
                    if ($remaining <= 0.001) {
                        break;
                    }

                    $alreadyPaid = (float) DB::table('payment_allocations')->where('invoice_id', $invoice->id)->sum('amount');
                    $outstanding = max(0, (float) $invoice->total_amount - $alreadyPaid);
                    $amount = min($remaining, $outstanding);

                    if ($amount <= 0) {
                        continue;
                    }

                    DB::table('payment_allocations')->insert([
                        'payment_id' => $payment->id,
                        'invoice_id' => $invoice->id,
                        'allocation_type' => 'invoice',
                        'amount' => $amount,
                        'created_at' => $payment->created_at,
                        'updated_at' => $payment->updated_at,
                    ]);
                    $remaining -= $amount;
                }

                if ($remaining > 0.001) {
                    DB::table('payment_allocations')->insert([
                        'payment_id' => $payment->id,
                        'invoice_id' => null,
                        'allocation_type' => 'opening_balance',
                        'amount' => $remaining,
                        'created_at' => $payment->created_at,
                        'updated_at' => $payment->updated_at,
                    ]);
                }
            }

            $invoices = DB::table('invoices')
                ->whereIn('customer_id', $payments->pluck('customer_id')->unique())
                ->where('status', '!=', 'cancelled')
                ->get();

            foreach ($invoices as $invoice) {
                $paid = min((float) $invoice->total_amount, (float) DB::table('payment_allocations')->where('invoice_id', $invoice->id)->sum('amount'));
                $remaining = max(0, (float) $invoice->total_amount - $paid);

                DB::table('invoices')->where('id', $invoice->id)->update([
                    'paid_amount' => $paid,
                    'remaining_amount' => $remaining,
                    'status' => $remaining <= 0.001 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid'),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        // Allocation reconciliation cannot be safely reversed.
    }
};
