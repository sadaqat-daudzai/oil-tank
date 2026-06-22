<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Services\NumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $expenses = Expense::with('category')->when($request->q, fn ($q, $v) => $q->where(fn ($x) => $x->where('expense_number', 'like', "%{$v}%")->orWhere('paid_to', 'like', "%{$v}%")))
            ->when($request->category, fn ($q, $v) => $q->where('expense_category_id', $v))->when($request->from, fn ($q, $v) => $q->whereDate('expense_date', '>=', $v))->when($request->to, fn ($q, $v) => $q->whereDate('expense_date', '<=', $v))
            ->latest('expense_date')->paginate(15)->withQueryString();
        $categories = ExpenseCategory::where('is_active', true)->get();

        return view('expenses.index', compact('expenses', 'categories'));
    }

    public function create(): View
    {
        return view('expenses.form', ['expense' => new Expense(['expense_date' => today()]), 'categories' => ExpenseCategory::where('is_active', true)->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['expense_number'] = NumberService::next(Expense::class, 'expense_number', 'EXP');
        $data['recorded_by'] = auth()->id();
        $data['attachment_path'] = $request->file('attachment')?->store('receipts', 'public');
        $expense = Expense::create($data);
        ActivityLog::record('created', $expense, $expense->expense_number);

        return redirect()->route('expenses.index')->with('success', __('app.saved'));
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.form', ['expense' => $expense, 'categories' => ExpenseCategory::where('is_active', true)->get()]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('attachment')) {
            if ($expense->attachment_path) {
                Storage::disk('public')->delete($expense->attachment_path);
            } $data['attachment_path'] = $request->file('attachment')->store('receipts', 'public');
        }
        $expense->update($data);
        ActivityLog::record('updated', $expense, $expense->expense_number);

        return redirect()->route('expenses.index')->with('success', __('app.updated'));
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        if ($expense->attachment_path) {
            Storage::disk('public')->delete($expense->attachment_path);
        }
        ActivityLog::record('deleted', $expense, $expense->expense_number);
        $expense->delete();

        return back()->with('success', __('app.deleted'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'expense_date' => ['required', 'date'], 'expense_category_id' => ['required', 'exists:expense_categories,id'], 'amount' => ['required', 'numeric', 'gt:0'],
            'paid_to' => ['nullable', 'string', 'max:150'], 'payment_method' => ['required', Rule::in(['cash', 'bank', 'mobile_money', 'cheque', 'credit'])],
            'description' => ['nullable', 'string', 'max:2000'], 'receipt_number' => ['nullable', 'string', 'max:100'], 'attachment' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
