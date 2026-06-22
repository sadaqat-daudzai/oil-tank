@extends('layouts.app')
@section('title', __('app.company_settings'))

@section('content')
@php
    $languageLabels = ['en' => __('app.english'), 'ps' => __('app.pashto'), 'fa' => __('app.dari')];
    $configuredLanguages = old('enabled_languages', \App\Models\Setting::enabledLocales());
@endphp
<div class="mx-auto max-w-5xl">
    <div class="mb-6"><h2 class="text-2xl font-bold text-slate-950">{{ __('app.company_settings') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('app.company_information') }}</p></div>
    <form method="POST" enctype="multipart/form-data" action="{{ route('settings.update') }}" class="space-y-6">
        @csrf @method('PUT')
        <section class="card p-6 sm:p-8">
            <div class="mb-6"><h3 class="text-lg font-bold text-slate-950">{{ __('app.company_information') }}</h3></div>
            <div class="grid gap-5 md:grid-cols-2">
                <x-input name="company_name" :label="__('app.company_name')" :value="\App\Models\Setting::valueOf('company_name', 'حاجی بابا پطرول پمپ')" required/>
                <x-input name="company_phone" :label="__('app.company_phone')" :value="\App\Models\Setting::valueOf('company_phone')"/>
                <x-input name="company_email" type="email" :label="__('app.company_email')" :value="\App\Models\Setting::valueOf('company_email')"/>
                <x-input name="company_address" :label="__('app.company_address')" :value="\App\Models\Setting::valueOf('company_address')"/>
                <x-input name="invoice_prefix" :label="__('app.invoice_prefix')" :value="\App\Models\Setting::valueOf('invoice_prefix', 'INV')" required/>
                <x-input name="currency" :label="__('app.currency')" :value="\App\Models\Setting::valueOf('currency', 'AFN')" required/>
                <x-input name="logo" type="file" accept="image/*" :label="__('app.company_logo')"/>
                @if($company['logo'])<div><p class="label">{{ __('app.company_logo') }}</p><img src="{{ asset('storage/'.$company['logo']) }}" class="h-16 rounded-lg border border-slate-200 p-1"></div>@endif
            </div>
            <div class="mt-5"><x-textarea name="invoice_footer" :label="__('app.invoice_footer')" :value="\App\Models\Setting::valueOf('invoice_footer')" rows="3"/></div>
        </section>

        <section class="card overflow-hidden">
            <div class="border-b border-slate-100 px-6 py-5 sm:px-8"><h3 class="text-lg font-bold text-slate-950">{{ __('app.language_settings') }}</h3><p class="mt-1 text-sm text-slate-500">{{ __('app.language_settings_help') }}</p></div>
            <div class="p-6 sm:p-8">
                <p class="label mb-3">{{ __('app.enabled_languages') }}</p>
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach($languageLabels as $code => $label)
                        <label class="language-toggle flex cursor-pointer items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 transition hover:border-brand-500/40 hover:bg-brand-50">
                            <span><strong class="block text-sm text-slate-900">{{ $label }}</strong><small class="mt-1 block uppercase tracking-widest text-slate-400">{{ $code }}</small></span>
                            <input type="checkbox" name="enabled_languages[]" value="{{ $code }}" class="size-5 rounded border-slate-300 text-brand-600 focus:ring-brand-500" @checked(in_array($code, $configuredLanguages, true))>
                        </label>
                    @endforeach
                </div>
                @error('enabled_languages')<p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror

                <div class="mt-6 max-w-sm">
                    <x-select name="default_locale" :label="__('app.default_language')" required>
                        @foreach($languageLabels as $code => $label)<option value="{{ $code }}" @selected(old('default_locale', \App\Models\Setting::defaultLocale()) === $code)>{{ $label }}</option>@endforeach
                    </x-select>
                    <p class="mt-2 text-xs text-slate-400">{{ __('app.default_language_help') }}</p>
                </div>
            </div>
        </section>

        <div class="flex justify-end"><button class="btn-primary">{{ __('app.save_settings') }}</button></div>
    </form>
</div>
@endsection
