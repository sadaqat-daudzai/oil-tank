<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();
            $table->string('allocation_type', 30);
            $table->decimal('amount', 18, 2);
            $table->timestamps();
            $table->index(['invoice_id', 'allocation_type']);
        });

        $openingAllocated = [];
        $payments = DB::table('payments')->orderBy('payment_date')->orderBy('id')->get();

        foreach ($payments as $payment) {
            if ($payment->invoice_id) {
                DB::table('payment_allocations')->insert([
                    'payment_id' => $payment->id,
                    'invoice_id' => $payment->invoice_id,
                    'allocation_type' => 'invoice',
                    'amount' => $payment->amount,
                    'created_at' => $payment->created_at,
                    'updated_at' => $payment->updated_at,
                ]);

                continue;
            }

            $remaining = (float) $payment->amount;
            $customer = DB::table('customers')->find($payment->customer_id);
            if (! $customer) {
                continue;
            }

            $alreadyAllocated = $openingAllocated[$customer->id] ?? 0;
            $openingAvailable = max(0, (float) $customer->opening_balance - $alreadyAllocated);
            $openingAmount = min($remaining, $openingAvailable);
            if ($openingAmount > 0) {
                DB::table('payment_allocations')->insert([
                    'payment_id' => $payment->id,
                    'invoice_id' => null,
                    'allocation_type' => 'opening_balance',
                    'amount' => $openingAmount,
                    'created_at' => $payment->created_at,
                    'updated_at' => $payment->updated_at,
                ]);
                $openingAllocated[$customer->id] = $alreadyAllocated + $openingAmount;
                $remaining -= $openingAmount;
            }

            if ($remaining <= 0) {
                continue;
            }

            $invoices = DB::table('invoices')->where('customer_id', $customer->id)->where('status', '!=', 'cancelled')->where('remaining_amount', '>', 0)->orderBy('invoice_date')->orderBy('id')->get();
            foreach ($invoices as $invoice) {
                if ($remaining <= 0) {
                    break;
                }
                $amount = min($remaining, (float) $invoice->remaining_amount);
                DB::table('payment_allocations')->insert([
                    'payment_id' => $payment->id,
                    'invoice_id' => $invoice->id,
                    'allocation_type' => 'invoice',
                    'amount' => $amount,
                    'created_at' => $payment->created_at,
                    'updated_at' => $payment->updated_at,
                ]);
                $paid = min((float) $invoice->total_amount, (float) $invoice->paid_amount + $amount);
                $balance = max(0, (float) $invoice->total_amount - $paid);
                DB::table('invoices')->where('id', $invoice->id)->update([
                    'paid_amount' => $paid,
                    'remaining_amount' => $balance,
                    'status' => $balance <= 0 ? 'paid' : 'partial',
                ]);
                $remaining -= $amount;
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_allocations');
    }
};
