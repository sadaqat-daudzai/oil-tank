<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(): View
    {
        return view('expense-categories.index', ['categories' => ExpenseCategory::withCount('expenses')->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('expense-categories.form', ['category' => new ExpenseCategory]);
    }

    public function store(Request $request): RedirectResponse
    {
        $category = ExpenseCategory::create($this->validated($request));
        ActivityLog::record('created', $category, $category->name_en);

        return redirect()->route('expense-categories.index')->with('success', __('app.saved'));
    }

    public function edit(ExpenseCategory $expenseCategory): View
    {
        return view('expense-categories.form', ['category' => $expenseCategory]);
    }

    public function update(Request $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $expenseCategory->update($this->validated($request, $expenseCategory));
        ActivityLog::record('updated', $expenseCategory, $expenseCategory->name_en);

        return redirect()->route('expense-categories.index')->with('success', __('app.updated'));
    }

    public function destroy(ExpenseCategory $expenseCategory): RedirectResponse
    {
        if ($expenseCategory->expenses()->exists()) {
            return back()->withErrors(['category' => __('app.category_in_use')]);
        }
        ActivityLog::record('deleted', $expenseCategory, $expenseCategory->name_en);
        $expenseCategory->delete();

        return back()->with('success', __('app.deleted'));
    }

    private function validated(Request $request, ?ExpenseCategory $category = null): array
    {
        return $request->validate([
            'name_en' => ['required', 'string', 'max:100', Rule::unique('expense_categories')->ignore($category)],
            'name_ps' => ['required', 'string', 'max:100'], 'name_fa' => ['required', 'string', 'max:100'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
