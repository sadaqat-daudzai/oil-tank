@extends('layouts.app')
@section('title', $customer->exists ? __('app.edit_customer') : __('app.add_customer'))

@section('content')
<div id="crud-fragment" data-index-url="{{ route('customers.index') }}" @if(request()->header('HX-Target') === 'crud-modal-content') hx-target="#crud-modal-content" hx-select="#crud-fragment" hx-swap="innerHTML ignoreTitle:true" hx-push-url="false" @endif>
    <div class="mx-auto max-w-5xl">
        <div class="mb-6 flex items-center justify-between"><div><h2 class="text-2xl font-bold text-slate-950">{{ $customer->exists ? __('app.edit_customer') : __('app.add_customer') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('app.required_fields') }}</p></div><a href="{{ $customer->exists ? route('customers.show', $customer) : route('customers.index') }}" class="btn-secondary">{{ __('app.back') }}</a></div>
        <form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" class="card p-6 sm:p-8">
            @csrf @if($customer->exists) @method('PUT') @endif
            <div class="mb-5 rounded-xl border border-brand-100 bg-brand-50 px-4 py-3 text-sm text-brand-700"><strong>{{ __('app.customer_code') }}:</strong> {{ $customer->exists ? $customer->customer_code : __('app.automatic_customer_id_help') }}</div>
            <div class="grid gap-5 md:grid-cols-2">
                <x-input name="name" :label="__('app.name')" :value="$customer->name" required/>
                <x-input name="phone" :label="__('app.phone')" :value="$customer->phone"/>
                <x-select name="type" :label="__('app.customer_type')" required>@foreach(['individual', 'company', 'reseller', 'regular'] as $value)<option value="{{ $value }}" @selected(old('type', $customer->type ?: 'regular') === $value)>{{ __('app.'.$value) }}</option>@endforeach</x-select>
                <x-select name="is_active" :label="__('app.status')" required><option value="1" @selected(old('is_active', $customer->exists ? (int) $customer->is_active : 1) == 1)>{{ __('app.active') }}</option><option value="0" @selected(old('is_active', $customer->exists ? (int) $customer->is_active : 1) == 0)>{{ __('app.inactive') }}</option></x-select>
                <x-input name="opening_balance" type="number" step="0.01" min="0" :label="__('app.opening_balance')" :value="$customer->opening_balance ?? 0" required/>
                <x-input name="credit_limit" type="number" step="0.01" min="0" :label="__('app.credit_limit')" :value="$customer->credit_limit"/>
            </div>
            <div class="mt-5 grid gap-5"><x-textarea name="address" :label="__('app.address')" :value="$customer->address" rows="2"/><x-textarea name="notes" :label="__('app.notes')" :value="$customer->notes" rows="3"/></div>
            <div class="mt-7 flex justify-end gap-3"><a class="btn-secondary" href="{{ route('customers.index') }}">{{ __('app.cancel') }}</a><button class="btn-primary">{{ $customer->exists ? __('app.update') : __('app.save') }}</button></div>
        </form>
    </div>
</div>
@endsection
