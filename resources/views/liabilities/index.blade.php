@extends('layouts.app')
@section('title', __('app.liabilities'))

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div><h2 class="text-2xl font-bold text-slate-950">{{ __('app.liability_center') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('app.customer_liability_help') }}</p></div>
    <div class="rounded-xl border border-brand-100 bg-brand-50 px-4 py-2 text-sm"><span class="text-slate-500">{{ __('app.as_of_date') }}:</span> <strong class="text-brand-700">{{ $currentDate->translatedFormat('d F Y') }}</strong></div>
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ __('app.customers_with_balance') }}</p><p class="mt-2 text-2xl font-black text-slate-950">{{ number_format($summary['customers']) }}</p></div>
    <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ __('app.opening_debt') }}</p><p class="mt-2 text-2xl font-black text-amber-700">{{ number_format($summary['opening'], 2) }} <small class="text-xs text-slate-400">{{ $company['currency'] }}</small></p></div>
    <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ __('app.invoice_debt') }}</p><p class="mt-2 text-2xl font-black text-brand-700">{{ number_format($summary['invoices'], 2) }} <small class="text-xs text-slate-400">{{ $company['currency'] }}</small></p></div>
    <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ __('app.total_owed') }}</p><p class="mt-2 text-2xl font-black text-rose-600">{{ number_format($summary['total'], 2) }} <small class="text-xs text-slate-400">{{ $company['currency'] }}</small></p></div>
</div>

<form class="card mb-5 flex gap-3 p-4"><div class="relative flex-1"><svg class="absolute start-3.5 top-3 size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/></svg><input name="q" value="{{ request('q') }}" class="field ps-10" placeholder="{{ __('app.search_placeholder') }}"></div><button class="btn-secondary">{{ __('app.search') }}</button></form>

<div class="space-y-4">
    @forelse($customers as $customer)
        <article class="liability-customer-card card overflow-hidden">
            <div class="grid items-center gap-4 p-4 sm:p-5 lg:grid-cols-[minmax(13rem,1.4fr)_repeat(4,minmax(7rem,.65fr))_auto]">
                <div class="flex min-w-0 items-center gap-3"><div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 font-black text-brand-700">{{ mb_substr($customer->name, 0, 1) }}</div><div class="min-w-0"><a href="{{ route('customers.show', $customer) }}" class="truncate font-black text-slate-900 hover:text-brand-600">{{ $customer->name }}</a><p class="text-xs font-bold text-brand-600">{{ $customer->customer_code }}</p><p class="truncate text-xs text-slate-400">{{ $customer->phone ?: '—' }}</p></div></div>
                <div><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ __('app.opening_debt') }}</p><p class="mt-1 font-black text-amber-700">{{ number_format($customer->opening_outstanding, 2) }}</p></div>
                <div><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ __('app.invoice_debt') }}</p><p class="mt-1 font-black text-brand-700">{{ number_format($customer->invoice_outstanding, 2) }}</p></div>
                <div><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ __('app.total_paid') }}</p><p class="mt-1 font-black text-emerald-600">{{ number_format($customer->paid_sum, 2) }}</p></div>
                <div><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ __('app.total_owed') }}</p><p class="mt-1 text-lg font-black text-rose-600">{{ number_format($customer->calculated_balance, 2) }}</p></div>
                <div class="flex items-center justify-end gap-2"><button type="button" data-liability-toggle="liability-details-{{ $customer->id }}" aria-expanded="false" class="liability-toggle flex size-10 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-500 transition hover:border-brand-500/30 hover:text-brand-600" title="{{ __('app.invoice_breakdown') }}"><svg class="size-5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg></button>@if(in_array(auth()->user()->role, ['admin', 'accountant']))<a href="{{ route('liabilities.payment.create', $customer) }}" class="btn-primary whitespace-nowrap">{{ __('app.receive_payment') }}</a>@endif</div>
            </div>
            <div id="liability-details-{{ $customer->id }}" class="liability-accordion">
                <div class="overflow-hidden"><div class="border-t border-slate-100 bg-slate-50/70 p-4 sm:p-5">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><div><p class="font-bold text-slate-900">{{ __('app.invoice_breakdown') }}</p><p class="text-xs text-slate-500">{{ __('app.customer_owes_amount', ['amount' => number_format($customer->calculated_balance, 2).' '.$company['currency']]) }}</p></div>@if($customer->opening_outstanding > 0)<span class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">{{ __('app.opening_debt') }}: {{ number_format($customer->opening_outstanding, 2) }}</span>@endif</div>
                    <div class="table-wrap rounded-xl border border-slate-200 bg-white"><table class="data-table"><thead><tr><th>{{ __('app.invoice_number') }}</th><th>{{ __('app.date') }}</th><th>{{ __('app.invoice_balance') }}</th><th>{{ __('app.paid_amount') }}</th><th>{{ __('app.remaining_amount') }}</th><th>{{ __('app.status') }}</th></tr></thead><tbody>@forelse($customer->invoices as $invoice)<tr><td><a href="{{ route('invoices.show', $invoice) }}" class="font-black text-brand-700">{{ $invoice->invoice_number }}</a></td><td>{{ $invoice->invoice_date->format('Y-m-d') }}</td><td>{{ number_format($invoice->total_amount, 2) }}</td><td class="font-bold text-emerald-600">{{ number_format($invoice->paid_amount, 2) }}</td><td class="font-black text-rose-600">{{ number_format($invoice->remaining_amount, 2) }}</td><td><x-status :value="$invoice->status"/></td></tr>@empty<tr><td colspan="6"><x-empty/></td></tr>@endforelse</tbody></table></div>
                </div></div>
            </div>
        </article>
    @empty
        <div class="card p-8"><x-empty/></div>
    @endforelse
</div>
@endsection
