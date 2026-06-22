@extends('layouts.app')
@section('title', __('app.receive_payment'))

@section('content')
<div id="crud-fragment" data-index-url="{{ route('liabilities.index') }}" @if(request()->header('HX-Target') === 'crud-modal-content') hx-target="#crud-modal-content" hx-select="#crud-fragment" hx-swap="innerHTML ignoreTitle:true" hx-push-url="false" @endif>
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-center justify-between"><div><h2 class="text-2xl font-bold text-slate-950">{{ __('app.receive_payment') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('app.automatic_allocation_help') }}</p></div><a href="{{ route('liabilities.index') }}" class="btn-secondary">{{ __('app.back') }}</a></div>
        <form method="POST" action="{{ route('liabilities.payment.store', $customer) }}" class="card overflow-hidden">
            @csrf
            <div class="bg-ink-950 p-5 text-white sm:p-6"><div class="flex items-center justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-widest text-brand-100">{{ __('app.customer') }}</p><h3 class="mt-1 text-xl font-black">{{ $customer->name }}</h3><p class="mt-1 text-xs text-white/50">{{ $customer->customer_code }} · {{ $customer->phone }}</p></div><div class="text-end"><p class="text-xs text-white/50">{{ __('app.total_owed') }}</p><p class="mt-1 text-3xl font-black text-brand-100">{{ number_format($current_balance, 2) }}</p><p class="text-xs text-white/40">{{ $company['currency'] }}</p></div></div></div>
            <div class="p-5 sm:p-6">
                <div class="mb-5 grid gap-3 sm:grid-cols-3"><div class="rounded-xl bg-amber-50 p-4"><p class="text-xs font-bold text-amber-700">{{ __('app.opening_debt') }}</p><p class="mt-1 text-lg font-black text-amber-800">{{ number_format($opening_outstanding, 2) }}</p></div><div class="rounded-xl bg-brand-50 p-4"><p class="text-xs font-bold text-brand-700">{{ __('app.invoice_debt') }}</p><p class="mt-1 text-lg font-black text-brand-800">{{ number_format($invoice_outstanding, 2) }}</p></div><div class="rounded-xl bg-slate-100 p-4"><p class="text-xs font-bold text-slate-500">{{ __('app.total_owed') }}</p><p class="mt-1 text-lg font-black text-slate-800">{{ number_format($current_balance, 2) }}</p></div></div>
                <div class="rounded-xl border border-brand-100 bg-brand-50/60 p-4 text-sm text-brand-700"><strong>{{ __('app.automatic_allocation') }}:</strong> {{ __('app.automatic_allocation_order') }}</div>
                <div class="mt-5">
                    <x-input id="liability-payment-amount" name="amount" type="number" step="0.01" min="0.01" :max="$current_balance" :label="__('app.amount')" :value="old('amount')" :placeholder="__('app.enter_payment_amount')" inputmode="decimal" autofocus required/>
                    <p class="mt-1.5 text-xs font-medium text-slate-500">{{ __('app.maximum_payment', ['amount' => number_format($current_balance, 2).' '.$company['currency']]) }}</p>
                </div>

                <div class="mt-5"><x-textarea name="notes" :label="__('app.notes')" :value="old('notes')" rows="3"/></div>
                <div class="mt-6 flex justify-end"><button class="btn-primary min-w-36">{{ __('app.receive_payment') }}</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
