<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Services\InvoiceBalanceService;
use App\Services\NumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = Invoice::with('customer')->search($request->string('q'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('invoice_date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('invoice_date', '<=', $request->to))
            ->latest('invoice_date')->paginate(15)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request): View
    {
        return view('invoices.form', ['invoice' => new Invoice(['invoice_date' => today(), 'customer_id' => $request->customer]), 'customers' => Customer::where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $invoice = DB::transaction(function () use ($data) {
            $initialPaid = (float) ($data['initial_paid'] ?? 0);
            unset($data['initial_paid']);
            $data = $this->totals($data);
            abort_if($initialPaid > $data['total_amount'], 422, __('app.payment_exceeds_balance'));
            $invoice = Invoice::create([...$data, 'invoice_number' => NumberService::invoice(), 'created_by' => auth()->id(), 'paid_amount' => 0, 'remaining_amount' => $data['total_amount'], 'status' => 'unpaid']);
            if ($initialPaid > 0) {
                $payment = Payment::create(['payment_number' => NumberService::next(Payment::class, 'payment_number', 'PAY'), 'payment_date' => $data['invoice_date'], 'customer_id' => $data['customer_id'], 'invoice_id' => $invoice->id, 'amount' => $initialPaid, 'payment_method' => 'cash', 'received_by' => auth()->id(), 'notes' => __('app.initial_invoice_payment')]);
                PaymentAllocation::create(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'allocation_type' => 'invoice', 'amount' => $initialPaid]);
                InvoiceBalanceService::refresh($invoice);
            }

            return $invoice;
        });
        ActivityLog::record('created', $invoice, $invoice->invoice_number);

        return redirect()->route('invoices.show', $invoice)->with('success', __('app.saved'));
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('customer', 'creator');

        return view('invoices.show', compact('invoice'));
    }

    public function print(Invoice $invoice): View
    {
        $invoice->load('customer', 'creator');

        return view('invoices.print', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        abort_if($invoice->status === 'cancelled' || (float) $invoice->paid_amount > 0, 422, __('app.paid_invoice_not_editable'));

        return view('invoices.form', ['invoice' => $invoice, 'customers' => Customer::where('is_active', true)->orWhereKey($invoice->customer_id)->orderBy('name')->get()]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        abort_if($invoice->status === 'cancelled' || (float) $invoice->paid_amount > 0, 422, __('app.paid_invoice_not_editable'));
        $data = $this->validated($request, true);
        unset($data['initial_paid']);
        $data = $this->totals($data);
        $invoice->update([...$data, 'paid_amount' => 0, 'remaining_amount' => $data['total_amount'], 'status' => 'unpaid']);
        ActivityLog::record('updated', $invoice, $invoice->invoice_number);

        return redirect()->route('invoices.show', $invoice)->with('success', __('app.updated'));
    }

    public function cancel(Request $request, Invoice $invoice): RedirectResponse
    {
        abort_if($invoice->status === 'cancelled', 422);
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        abort_if((float) $invoice->paid_amount > 0, 422, __('app.refund_payments_first'));
        $invoice->update(['status' => 'cancelled', 'cancellation_reason' => $data['reason'], 'cancelled_at' => now()]);
        ActivityLog::record('cancelled', $invoice, $data['reason']);

        return back()->with('success', __('app.invoice_cancelled'));
    }

    public function duplicate(Invoice $invoice): RedirectResponse
    {
        $copy = DB::transaction(function () use ($invoice) {
            $copy = $invoice->replicate(['invoice_number', 'paid_amount', 'remaining_amount', 'status', 'cancellation_reason', 'cancelled_at']);
            $copy->invoice_number = NumberService::invoice();
            $copy->invoice_date = today();
            $copy->paid_amount = 0;
            $copy->remaining_amount = $invoice->total_amount;
            $copy->status = 'unpaid';
            $copy->created_by = auth()->id();
            $copy->save();

            return $copy;
        });
        ActivityLog::record('duplicated', $copy, $invoice->invoice_number);

        return redirect()->route('invoices.edit', $copy)->with('success', __('app.invoice_duplicated'));
    }

    private function validated(Request $request, bool $updating = false): array
    {
        return $request->validate([
            'invoice_date' => ['required', 'date'], 'customer_id' => ['required', 'exists:customers,id'],
            'oil_type' => ['nullable', 'string', 'max:120'], 'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_type' => ['required', Rule::in(['liter', 'barrel', 'gallon', 'other'])], 'unit_price' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'], 'initial_paid' => [$updating ? 'nullable' : 'required', 'numeric', 'min:0'],
            'payment_method' => ['required', Rule::in($updating ? ['cash', 'bank', 'mobile_money', 'cheque', 'credit'] : ['bank', 'mobile_money', 'cheque', 'credit'])],
            'vehicle_number' => ['nullable', 'string', 'max:80'], 'driver_name' => ['nullable', 'string', 'max:120'],
            'delivery_location' => ['nullable', 'string', 'max:255'], 'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function totals(array $data): array
    {
        $data['discount'] = $data['discount'] ?? 0;
        $data['subtotal'] = round((float) $data['quantity'] * (float) $data['unit_price'], 2);
        abort_if((float) $data['discount'] > $data['subtotal'], 422, __('app.discount_too_large'));
        $data['total_amount'] = $data['subtotal'] - (float) $data['discount'];

        return $data;
    }
}
