<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$from, $to] = $this->dates($request);
        $invoices = Invoice::with('customer')->where('status', '!=', 'cancelled')->whereBetween('invoice_date', [$from, $to])
            ->when($request->customer_id, fn ($q, $v) => $q->where('customer_id', $v))->when($request->status, fn ($q, $v) => $q->where('status', $v))->latest('invoice_date')->get();
        $payments = Payment::with('customer')->whereBetween('payment_date', [$from, $to])->when($request->customer_id, fn ($q, $v) => $q->where('customer_id', $v))->latest('payment_date')->get();
        $expenses = Expense::with('category')->whereBetween('expense_date', [$from, $to])->when($request->category_id, fn ($q, $v) => $q->where('expense_category_id', $v))->latest('expense_date')->get();
        $summary = ['sales' => $invoices->sum('total_amount'), 'received' => $payments->sum('amount'), 'unpaid' => $invoices->sum('remaining_amount'), 'expenses' => $expenses->sum('amount'), 'net' => $payments->sum('amount') - $expenses->sum('amount')];
        $customers = Customer::orderBy('name')->get();
        $categories = ExpenseCategory::where('is_active', true)->get();

        return view('reports.index', compact('from', 'to', 'invoices', 'payments', 'expenses', 'summary', 'customers', 'categories'));
    }

    public function export(Request $request): StreamedResponse
    {
        [$from, $to] = $this->dates($request);
        $type = $request->string('type')->toString();
        abort_unless(in_array($type, ['sales', 'payments', 'expenses'], true), 404);

        return response()->streamDownload(function () use ($type, $from, $to) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            if ($type === 'sales') {
                fputcsv($out, ['Invoice', 'Date', 'Customer', 'Total', 'Paid', 'Balance', 'Status']);
                Invoice::with('customer')->whereBetween('invoice_date', [$from, $to])->each(fn ($x) => fputcsv($out, [$x->invoice_number, $x->invoice_date->format('Y-m-d'), $x->customer->name, $x->total_amount, $x->paid_amount, $x->remaining_amount, $x->status]));
            }
            if ($type === 'payments') {
                fputcsv($out, ['Payment', 'Date', 'Customer', 'Amount']);
                Payment::with('customer')->whereBetween('payment_date', [$from, $to])->each(fn ($x) => fputcsv($out, [$x->payment_number, $x->payment_date->format('Y-m-d'), $x->customer->name, $x->amount]));
            }
            if ($type === 'expenses') {
                fputcsv($out, ['Expense', 'Date', 'Category', 'Paid to', 'Amount', 'Method']);
                Expense::with('category')->whereBetween('expense_date', [$from, $to])->each(fn ($x) => fputcsv($out, [$x->expense_number, $x->expense_date->format('Y-m-d'), $x->category->name_en, $x->paid_to, $x->amount, $x->payment_method]));
            }
            fclose($out);
        }, "{$type}-{$from}-{$to}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function dates(Request $request): array
    {
        $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);

        return [$request->from ?: now()->startOfMonth()->toDateString(), $request->to ?: now()->toDateString()];
    }
}
