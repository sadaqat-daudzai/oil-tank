<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LiabilityController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::query()
            ->with(['invoices' => fn ($query) => $query->where('status', '!=', 'cancelled')->oldest('invoice_date')->oldest('id')])
            ->withSum(['invoices as sales_sum' => fn ($query) => $query->where('status', '!=', 'cancelled')], 'total_amount')
            ->withSum('payments as paid_sum', 'amount')
            ->when($request->q, fn ($query, $term) => $query->where(fn ($search) => $search
                ->where('name', 'like', "%{$term}%")
                ->orWhere('customer_code', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")))
            ->get()
            ->map(function (Customer $customer) {
                $customer->invoice_outstanding = (float) $customer->invoices->sum('remaining_amount');
                $customer->calculated_balance = max(0, (float) $customer->opening_balance + (float) $customer->sales_sum - (float) $customer->paid_sum);
                $customer->opening_outstanding = max(0, $customer->calculated_balance - $customer->invoice_outstanding);

                return $customer;
            })
            ->filter(fn (Customer $customer) => $customer->calculated_balance > 0.001)
            ->sortByDesc('calculated_balance')
            ->values();

        $summary = [
            'customers' => $customers->count(),
            'opening' => $customers->sum('opening_outstanding'),
            'invoices' => $customers->sum('invoice_outstanding'),
            'total' => $customers->sum('calculated_balance'),
        ];
        $currentDate = today();

        return view('liabilities.index', compact('customers', 'summary', 'currentDate'));
    }
}
