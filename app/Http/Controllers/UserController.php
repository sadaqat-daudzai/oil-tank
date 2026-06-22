<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('users.form', ['user' => new User(['locale' => Setting::defaultLocale()])]);
    }

    public function edit(User $user): View
    {
        return view('users.form', compact('user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = User::create($this->validated($request));
        ActivityLog::record('created', $user, $user->email);

        return redirect()->route('users.index')->with('success', __('app.saved'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);
        ActivityLog::record('updated', $user, $user->email);

        return redirect()->route('users.index')->with('success', __('app.updated'));
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()) || ($user->isAdmin() && User::where('role', 'admin')->count() === 1), 422, __('app.cannot_delete_user'));
        abort_if(
            Invoice::where('created_by', $user->id)->exists()
            || Payment::where('received_by', $user->id)->exists()
            || Expense::where('recorded_by', $user->id)->exists(),
            422,
            __('app.cannot_delete_user')
        );
        ActivityLog::record('deleted', $user, $user->email);
        $user->delete();

        return back()->with('success', __('app.deleted'));
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', Rule::unique('users')->ignore($user)],
            'role' => ['required', Rule::in(['admin', 'sales', 'accountant'])], 'locale' => ['required', Rule::in(Setting::enabledLocales())],
            'is_active' => ['required', 'boolean'], 'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);
    }
}
