<?php

namespace App\Services;

use App\Models\Invoice;

class InvoiceBalanceService
{
    public static function refresh(Invoice $invoice): Invoice
    {
        if ($invoice->status === 'cancelled') {
            return $invoice;
        }
        $paid = min((float) $invoice->paymentAllocations()->sum('amount'), (float) $invoice->total_amount);
        $remaining = max(0, (float) $invoice->total_amount - $paid);
        $status = $remaining <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');
        $invoice->update(['paid_amount' => $paid, 'remaining_amount' => $remaining, 'status' => $status]);

        return $invoice->refresh();
    }
}
