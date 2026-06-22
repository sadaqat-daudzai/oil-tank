@extends('layouts.app')
@section('title', __('app.customers'))

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-950">{{ __('app.customers') }}</h2>
        <p class="mt-1 text-sm text-slate-500">{{ $customers->total() }} {{ __('app.total_customers') }}</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('customers.create') }}" class="btn-primary"><span class="text-lg">+</span>{{ __('app.add_customer') }}</a>
    @endif
</div>

<div class="card overflow-hidden">
    <form class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row">
        <div class="relative flex-1">
            <svg class="absolute start-3.5 top-3 size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
            <input class="field ps-10" name="q" value="{{ request('q') }}" placeholder="{{ __('app.search_placeholder') }}">
        </div>
        <select name="status" class="field sm:w-44">
            <option value="">{{ __('app.all_statuses') }}</option>
            <option value="active" @selected(request('status') === 'active')>{{ __('app.active') }}</option>
            <option value="inactive" @selected(request('status') === 'inactive')>{{ __('app.inactive') }}</option>
        </select>
        <button class="btn-secondary">{{ __('app.filter') }}</button>
    </form>

    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>{{ __('app.customer') }}</th><th>{{ __('app.phone') }}</th><th>{{ __('app.customer_type') }}</th><th>{{ __('app.opening_balance') }}</th><th>{{ __('app.status') }}</th><th>{{ __('app.actions') }}</th></tr></thead>
            <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="flex size-9 items-center justify-center rounded-full bg-brand-50 font-bold text-brand-700">{{ mb_substr($customer->name, 0, 1) }}</div>
                            <div><a href="{{ route('customers.show', $customer) }}" class="font-bold text-slate-900 hover:text-brand-600">{{ $customer->name }}</a><p class="text-xs text-slate-400">{{ $customer->customer_code }}</p></div>
                        </div>
                    </td>
                    <td>{{ $customer->phone ?: '—' }}</td>
                    <td>{{ __('app.'.$customer->type) }}</td>
                    <td>{{ number_format($customer->opening_balance, 2) }} {{ $company['currency'] }}</td>
                    <td><x-status :value="$customer->is_active ? 'active' : 'inactive'"/></td>
                    <td>
                        <div class="flex gap-2">
                            <a class="text-sm font-semibold text-brand-600" href="{{ route('customers.show', $customer) }}">{{ __('app.view') }}</a>
                            @if(auth()->user()->isAdmin())
                                <a class="text-sm font-semibold text-slate-500" href="{{ route('customers.edit', $customer) }}">{{ __('app.edit') }}</a>
                                <form method="POST" action="{{ route('customers.destroy', $customer) }}" data-confirm="{{ __('app.confirm_delete') }}">@csrf @method('DELETE')<button class="text-sm font-semibold text-rose-600">{{ __('app.delete') }}</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><x-empty/></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())<div class="border-t border-slate-100 p-4">{{ $customers->links() }}</div>@endif
</div>
@endsection
