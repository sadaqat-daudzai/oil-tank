<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::search($request->string('q'))->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->status === 'active'))
            ->latest()->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.form', ['customer' => new Customer]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $customer = DB::transaction(function () use ($data) {
            $nextNumber = (Customer::query()->lockForUpdate()->max('id') ?? 0) + 1;

            return Customer::create([...$data, 'customer_code' => 'CUS-'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT)]);
        });
        ActivityLog::record('created', $customer, $customer->name);

        return redirect()->route('customers.show', $customer)->with('success', __('app.saved'));
    }

    public function show(Customer $customer): View
    {
        $customer->load(['invoices' => fn ($q) => $q->latest('invoice_date')->limit(10), 'payments' => fn ($q) => $q->latest('payment_date')->limit(10)]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.form', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $customer->update($this->validated($request, $customer));
        ActivityLog::record('updated', $customer, $customer->name);

        return redirect()->route('customers.show', $customer)->with('success', __('app.updated'));
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        abort_if($customer->invoices()->exists() || $customer->payments()->exists(), 422, __('app.cannot_delete_customer'));
        ActivityLog::record('deleted', $customer, $customer->name);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', __('app.deleted'));
    }

    public function statement(Customer $customer): View
    {
        $invoices = $customer->invoices()->where('status', '!=', 'cancelled')->get()->map(fn ($i) => ['date' => $i->invoice_date, 'type' => 'invoice', 'number' => $i->invoice_number, 'debit' => $i->total_amount, 'credit' => 0]);
        $payments = $customer->payments()->get()->map(fn ($p) => ['date' => $p->payment_date, 'type' => 'payment', 'number' => $p->payment_number, 'debit' => 0, 'credit' => $p->amount]);
        $transactions = $invoices->concat($payments)->sortBy('date')->values();
        $running = (float) $customer->opening_balance;
        $transactions = $transactions->map(function ($row) use (&$running) {
            $running += (float) $row['debit'] - (float) $row['credit'];
            $row['balance'] = $running;

            return $row;
        });

        return view('customers.statement', compact('customer', 'transactions'));
    }

    private function validated(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'], 'address' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', Rule::in(['individual', 'company', 'reseller', 'regular'])],
            'opening_balance' => ['required', 'numeric', 'min:0'], 'credit_limit' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'], 'is_active' => ['required', 'boolean'],
        ]);
    }
}
