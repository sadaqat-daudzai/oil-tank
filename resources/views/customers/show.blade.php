@extends('layouts.app')
@section('title', __('app.customer_details'))

@section('content')
<div id="crud-fragment" @if(request()->header('HX-Target') === 'crud-modal-content') hx-target="#crud-modal-content" hx-select="#crud-fragment" hx-swap="innerHTML ignoreTitle:true" hx-push-url="false" @endif>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex items-center gap-4"><div class="flex size-14 items-center justify-center rounded-2xl bg-brand-100 text-xl font-bold text-brand-700">{{ mb_substr($customer->name, 0, 1) }}</div><div><div class="flex items-center gap-2"><h2 class="text-2xl font-bold text-slate-950">{{ $customer->name }}</h2><x-status :value="$customer->is_active ? 'active' : 'inactive'"/></div><p class="mt-1 text-sm font-bold text-brand-600">{{ __('app.customer_code') }}: {{ $customer->customer_code }}</p><p class="text-xs text-slate-400">{{ $customer->phone ?: '—' }}</p></div></div>
        <div class="flex flex-wrap gap-2"><a class="btn-secondary" target="_blank" hx-boost="false" href="{{ route('customers.statement', $customer) }}">{{ __('app.statement') }}</a>@if(in_array(auth()->user()->role, ['admin', 'sales']))<a class="btn-primary" href="{{ route('invoices.create', ['customer' => $customer->id]) }}">{{ __('app.new_invoice') }}</a>@endif @if(auth()->user()->isAdmin())<a class="btn-secondary" href="{{ route('customers.edit', $customer) }}">{{ __('app.edit') }}</a>@endif</div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ __('app.total_purchased') }}</p><p class="mt-2 text-2xl font-bold text-slate-950">{{ number_format($customer->total_sales, 2) }} <small class="text-sm text-slate-400">{{ $company['currency'] }}</small></p></div>
        <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ __('app.total_paid') }}</p><p class="mt-2 text-2xl font-bold text-emerald-600">{{ number_format($customer->total_paid, 2) }} <small class="text-sm text-slate-400">{{ $company['currency'] }}</small></p></div>
        <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ __('app.current_balance') }}</p><p class="mt-2 text-2xl font-bold {{ $customer->balance > 0 ? 'text-rose-600' : 'text-slate-950' }}">{{ number_format($customer->balance, 2) }} <small class="text-sm text-slate-400">{{ $company['currency'] }}</small></p></div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-6"><h3 class="mb-5 font-bold text-slate-900">{{ __('app.customer_details') }}</h3><dl class="space-y-4 text-sm">@foreach([__('app.customer_code') => $customer->customer_code, __('app.customer_type') => __('app.'.$customer->type), __('app.address') => $customer->address, __('app.credit_limit') => $customer->credit_limit ? number_format($customer->credit_limit, 2).' '.$company['currency'] : '—', __('app.created_at') => $customer->created_at->format('Y-m-d')] as $label => $value)<div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</dt><dd class="mt-1 font-medium text-slate-700">{{ $value ?: '—' }}</dd></div>@endforeach</dl></div>
        <div class="space-y-6 xl:col-span-2">
            <div class="card overflow-hidden"><h3 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-900">{{ __('app.sales_history') }}</h3><div class="table-wrap"><table class="data-table"><thead><tr><th>{{ __('app.invoice_number') }}</th><th>{{ __('app.date') }}</th><th>{{ __('app.total_amount') }}</th><th>{{ __('app.status') }}</th></tr></thead><tbody>@forelse($customer->invoices as $invoice)<tr><td><a class="font-bold text-brand-600" href="{{ route('invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a></td><td>{{ $invoice->invoice_date->format('Y-m-d') }}</td><td>{{ number_format($invoice->total_amount, 2) }}</td><td><x-status :value="$invoice->status"/></td></tr>@empty<tr><td colspan="4"><x-empty/></td></tr>@endforelse</tbody></table></div></div>
            <div class="card overflow-hidden"><h3 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-900">{{ __('app.payment_history') }}</h3><div class="table-wrap"><table class="data-table"><thead><tr><th>{{ __('app.payment_number') }}</th><th>{{ __('app.date') }}</th><th>{{ __('app.amount') }}</th></tr></thead><tbody>@forelse($customer->payments as $payment)<tr><td>{{ $payment->payment_number }}</td><td>{{ $payment->payment_date->format('Y-m-d') }}</td><td class="font-bold text-emerald-600">{{ number_format($payment->amount, 2) }}</td></tr>@empty<tr><td colspan="3"><x-empty/></td></tr>@endforelse</tbody></table></div></div>
        </div>
    </div>
</div>
@endsection
