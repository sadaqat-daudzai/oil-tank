<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Services\CustomerLiabilityPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LiabilityPaymentController extends Controller
{
    public function create(Customer $customer, CustomerLiabilityPaymentService $service): View
    {
        $details = $service->details($customer);
        abort_if($details['current_balance'] <= 0, 422, __('app.no_outstanding_balance'));

        return view('liabilities.payment', $details);
    }

    public function store(Request $request, Customer $customer, CustomerLiabilityPaymentService $service): RedirectResponse
    {
        $data = $request->validate(['amount' => ['required', 'numeric', 'gt:0'], 'notes' => ['nullable', 'string', 'max:2000']]);
        $payment = $service->record($customer, (float) $data['amount'], $data['notes'] ?? null, (int) auth()->id());
        ActivityLog::record('received_customer_payment', $payment, $payment->payment_number);

        return redirect()->route('liabilities.index')->with('success', __('app.saved'));
    }
}
