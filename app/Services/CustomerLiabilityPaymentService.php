<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use Illuminate\Support\Facades\DB;

class CustomerLiabilityPaymentService
{
    public function details(Customer $customer): array
    {
        $invoices = $customer->invoices()->where('status', '!=', 'cancelled')->where('remaining_amount', '>', 0)->oldest('invoice_date')->oldest('id')->get();
        $invoiceOutstanding = (float) $invoices->sum('remaining_amount');
        $currentBalance = max(0, (float) $customer->balance);

        return [
            'customer' => $customer,
            'invoices' => $invoices,
            'invoice_outstanding' => $invoiceOutstanding,
            'opening_outstanding' => max(0, $currentBalance - $invoiceOutstanding),
            'current_balance' => $currentBalance,
        ];
    }

    public function record(Customer $customer, float $amount, ?string $notes, int $receivedBy): Payment
    {
        return DB::transaction(function () use ($customer, $amount, $notes, $receivedBy) {
            $customer = Customer::query()->lockForUpdate()->findOrFail($customer->id);
            $details = $this->details($customer);
            abort_if($amount <= 0 || $amount > $details['current_balance'] + 0.001, 422, __('app.payment_exceeds_balance'));

            $payment = Payment::create([
                'payment_number' => NumberService::next(Payment::class, 'payment_number', 'PAY'),
                'payment_date' => today(),
                'customer_id' => $customer->id,
                'invoice_id' => null,
                'amount' => $amount,
                'payment_method' => 'cash',
                'notes' => $notes,
                'received_by' => $receivedBy,
            ]);

            $remaining = $amount;
            $affectedInvoices = collect();
            if ($remaining > 0) {
                $invoices = Invoice::query()->where('customer_id', $customer->id)->where('status', '!=', 'cancelled')->where('remaining_amount', '>', 0)->oldest('invoice_date')->oldest('id')->lockForUpdate()->get();
                foreach ($invoices as $invoice) {
                    if ($remaining <= 0.001) {
                        break;
                    }
                    $allocation = min($remaining, (float) $invoice->remaining_amount);
                    PaymentAllocation::create(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'allocation_type' => 'invoice', 'amount' => $allocation]);
                    $affectedInvoices->push($invoice);
                    $remaining -= $allocation;
                }
            }

            $openingAmount = min($remaining, $details['opening_outstanding']);
            if ($openingAmount > 0) {
                PaymentAllocation::create(['payment_id' => $payment->id, 'invoice_id' => null, 'allocation_type' => 'opening_balance', 'amount' => $openingAmount]);
                $remaining -= $openingAmount;
            }

            abort_if($remaining > 0.01, 422, __('app.payment_allocation_failed'));
            $affectedInvoices->each(fn (Invoice $invoice) => InvoiceBalanceService::refresh($invoice));

            return $payment->load('allocations.invoice');
        });
    }
}
