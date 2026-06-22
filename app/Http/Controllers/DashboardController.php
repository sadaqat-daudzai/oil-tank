<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = today();
        $monthStart = now()->startOfMonth();
        $activeInvoices = Invoice::where('status', '!=', 'cancelled');
        $customerBalances = Customer::withSum(['invoices as sales_sum' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total_amount')
            ->withSum('payments as paid_sum', 'amount')->get()->map(function ($customer) {
                $customer->calculated_balance = (float) $customer->opening_balance + (float) $customer->sales_sum - (float) $customer->paid_sum;

                return $customer;
            });
        $cards = [
            'customers' => Customer::count(),
            'today_sales' => (clone $activeInvoices)->whereDate('invoice_date', $today)->sum('total_amount'),
            'month_sales' => (clone $activeInvoices)->whereDate('invoice_date', '>=', $monthStart)->sum('total_amount'),
            'today_payments' => Payment::whereDate('payment_date', $today)->sum('amount'),
            'liability' => (clone $activeInvoices)->where('remaining_amount', '>', 0)->sum('remaining_amount'),
            'today_expenses' => Expense::whereDate('expense_date', $today)->sum('amount'),
            'month_expenses' => Expense::whereDate('expense_date', '>=', $monthStart)->sum('amount'),
            'net_balance' => Payment::sum('amount') - Expense::sum('amount'),
        ];

        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());
        $chart = $months->map(fn (Carbon $m) => [
            'label' => $m->translatedFormat('M'),
            'sales' => (float) Invoice::where('status', '!=', 'cancelled')->whereBetween('invoice_date', [$m, $m->copy()->endOfMonth()])->sum('total_amount'),
            'payments' => (float) Payment::whereBetween('payment_date', [$m, $m->copy()->endOfMonth()])->sum('amount'),
        ]);
        $maxChart = max(1, (float) $chart->max(fn ($x) => max($x['sales'], $x['payments'])));
        $topCustomers = Customer::withSum(['invoices as sales_sum' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total_amount')
            ->orderByDesc('sales_sum')->limit(5)->get();
        $highestBalances = $customerBalances->filter(fn ($customer) => $customer->calculated_balance > 0)->sortByDesc('calculated_balance')->take(5);
        $recentInvoices = Invoice::with('customer')->latest('invoice_date')->limit(6)->get();
        $expenseCategories = Expense::select('expense_category_id', DB::raw('SUM(amount) total'))->with('category')->groupBy('expense_category_id')->orderByDesc('total')->limit(5)->get();

        return view('dashboard', compact('cards', 'chart', 'maxChart', 'topCustomers', 'highestBalances', 'recentInvoices', 'expenseCategories'));
    }
}
