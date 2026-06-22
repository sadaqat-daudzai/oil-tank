@extends('layouts.app')
@section('title', __('app.dashboard'))

@section('content')
@php
    $todayCollectionRate = $cards['today_sales'] > 0 ? min(100, $cards['today_payments'] / $cards['today_sales'] * 100) : 0;
    $monthExpenseRate = $cards['month_sales'] > 0 ? min(100, $cards['month_expenses'] / $cards['month_sales'] * 100) : 0;
@endphp

<div class="dashboard-canvas" data-dashboard-canvas>

<section class="dashboard-terminal reactive-surface dashboard-reveal relative mb-6 overflow-hidden rounded-[2rem] bg-ink-950 p-6 text-white shadow-2xl shadow-ink-950/15 sm:p-8" data-reactive-scene>
    <div class="oil-grid parallax-back absolute inset-0 opacity-25"></div>
    <div class="reactive-glow absolute inset-0"></div>
    <div class="dashboard-aurora dashboard-aurora-one"></div><div class="dashboard-aurora dashboard-aurora-two"></div>
    <div class="terminal-orbit" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="dashboard-particles" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
    <div class="terminal-signal-line" aria-hidden="true"><span></span><span></span><span></span></div>
    <div class="relative grid items-center gap-8 xl:grid-cols-[1.25fr_.75fr]">
        <div class="relative z-10">
            <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1.5 text-[10px] font-black uppercase tracking-[.2em] text-emerald-300 backdrop-blur-xl"><span class="terminal-pulse size-2 rounded-full bg-emerald-400"></span>{{ __('app.live_operations') }}</div>
            <p class="text-xs font-black uppercase tracking-[.26em] text-brand-100">{{ $company['name'] }}</p>
            <h2 class="mt-3 max-w-3xl text-3xl font-black leading-tight sm:text-4xl">{{ __('app.oil_command_center') }}</h2>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-400">{{ __('app.oil_command_subtitle') }}</p>
            <div class="mt-7 flex flex-wrap gap-3">
                @if(in_array(auth()->user()->role, ['admin', 'sales']))
                    <a href="{{ route('invoices.create') }}" class="dashboard-action dashboard-action-primary inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-500/20" data-magnetic data-ripple><span class="text-lg">+</span>{{ __('app.new_invoice') }}</a>
                @endif
            </div>
        </div>
        <div class="terminal-finance-visual parallax-front relative mx-auto h-60 w-full max-w-sm" aria-hidden="true">
            <div class="terminal-radar"><span></span><i></i></div>
            <div class="terminal-gauge gauge-a" style="--gauge-value: {{ $todayCollectionRate * 3.6 }}deg"><i></i><b>{{ number_format($todayCollectionRate) }}%</b></div>
            <div class="terminal-gauge gauge-b" style="--gauge-value: {{ $monthExpenseRate * 3.6 }}deg"><i></i><b>{{ number_format($monthExpenseRate) }}%</b></div>
            <div class="finance-vapor finance-vapor-one"></div><div class="finance-vapor finance-vapor-two"></div>
            <div class="finance-pipe"><i></i><i></i><i></i><i></i></div>
            <div class="finance-tank finance-tank-a"><em></em><span style="--liquid-level: {{ max(18, min(86, $todayCollectionRate)) }}%"></span><b>{{ number_format($todayCollectionRate) }}%</b><small>{{ __('app.payments') }}</small></div>
            <div class="finance-tank finance-tank-b"><em></em><span style="--liquid-level: {{ max(14, min(82, $monthExpenseRate)) }}%"></span><b>{{ number_format($monthExpenseRate) }}%</b><small>{{ __('app.expenses') }}</small></div>
            <div class="dashboard-tanker"><div class="dashboard-tanker-tank">OIL</div><div class="dashboard-tanker-cab"></div><i></i><i></i><span></span></div>
            <div class="finance-ground"></div>
        </div>
    </div>
</section>

<div class="dashboard-kpi-grid relative mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="kpi-flow-thread" aria-hidden="true"><i></i><i></i><i></i></div>
    @foreach([
        ['today_sales', 'today_sales', '01', 'emerald'],
        ['today_payments', 'today_payments', '02', 'aqua'],
        ['liability', 'unpaid_balance', '03', 'brass'],
        ['net_balance', 'net_balance', '04', 'petrol'],
    ] as [$key, $label, $number, $tone])
        @php
            $metricWidth = min(100, max(8, abs($cards[$key]) / max(1, max(array_map('abs', [$cards['today_sales'], $cards['today_payments'], $cards['liability'], $cards['net_balance']]))) * 100));
        @endphp
        <div class="dashboard-kpi dashboard-tone-{{ $tone }} reactive-card dashboard-reveal group card relative overflow-hidden p-5" style="--reveal-delay: {{ $loop->index * 90 }}ms" data-reactive-card data-ripple>
            <div class="kpi-orbit absolute end-0 top-0 size-24 rounded-bl-full opacity-70"></div>
            <div class="kpi-shine"></div>
            <div class="relative">
                <div class="mb-5 flex items-center justify-between"><p class="text-sm font-bold text-slate-500">{{ __('app.'.$label) }}</p><span class="kpi-index text-[10px] font-black tracking-widest">{{ $number }}</span></div>
                <p class="text-2xl font-black text-slate-950"><span data-count="{{ $cards[$key] }}" data-decimals="2">{{ number_format($cards[$key], 2) }}</span> <small class="text-xs font-bold text-slate-400">{{ $company['currency'] }}</small></p>
                <div class="kpi-track mt-4 h-1.5 overflow-hidden rounded-full"><div class="metric-fill h-full rounded-full" style="--fill-width: {{ $metricWidth }}%"></div></div>
            </div>
        </div>
    @endforeach
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([['customers', 'total_customers', 'petrol'], ['month_sales', 'month_sales', 'emerald'], ['today_expenses', 'today_expenses', 'brass'], ['month_expenses', 'month_expenses', 'aqua']] as [$key, $label, $tone])
        <div class="dashboard-mini-stat dashboard-tone-{{ $tone }} reactive-card dashboard-reveal relative flex items-center gap-4 overflow-hidden rounded-2xl border bg-white p-4 shadow-sm" style="--reveal-delay: {{ 260 + $loop->index * 80 }}ms" data-reactive-card>
            <div class="mini-stat-icon relative z-10 flex size-11 shrink-0 items-center justify-center rounded-xl text-sm font-black">{{ $loop->iteration }}</div>
            <div><p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('app.'.$label) }}</p><p class="mt-1 text-lg font-black text-slate-900"><span data-count="{{ $cards[$key] }}" data-decimals="{{ $key === 'customers' ? 0 : 2 }}">{{ $key === 'customers' ? number_format($cards[$key]) : number_format($cards[$key], 2) }}</span>@if($key !== 'customers') <small class="text-xs text-slate-400">{{ $company['currency'] }}</small>@endif</p></div>
        </div>
    @endforeach
</div>

<div class="grid gap-6 xl:grid-cols-3">
    <section class="dashboard-panel reactive-panel dashboard-reveal card relative overflow-hidden p-6 xl:col-span-2" style="--reveal-delay: 420ms" data-reactive-panel>
        <div class="mb-6 flex items-center justify-between"><div><p class="section-kicker-emerald text-[10px] font-black uppercase tracking-[.2em]">{{ __('app.financial_flow') }}</p><h3 class="mt-1 text-lg font-black text-slate-950">{{ __('app.sales_payments_trend') }}</h3></div><div class="flex gap-4 text-xs font-semibold text-slate-500"><span class="flex items-center gap-1.5"><i class="legend-sales size-2 rounded-full"></i>{{ __('app.sales') }}</span><span class="flex items-center gap-1.5"><i class="legend-payments size-2 rounded-full"></i>{{ __('app.payments') }}</span></div></div>
        <div class="chart-stage flex h-64 items-end gap-3 rounded-2xl bg-slate-50/80 px-4 pb-4 pt-8 sm:gap-6">
            @foreach($chart as $item)
                <div class="flex h-full flex-1 flex-col justify-end"><div class="flex flex-1 items-end justify-center gap-1.5"><div class="animated-bar sales-bar w-3 rounded-t-lg sm:w-5" style="--bar-height: {{ max(2, $item['sales'] / $maxChart * 100) }}%; --bar-delay: {{ $loop->index * 70 }}ms" data-value="{{ number_format($item['sales']) }}"></div><div class="animated-bar payment-bar w-3 rounded-t-lg sm:w-5" style="--bar-height: {{ max(2, $item['payments'] / $maxChart * 100) }}%; --bar-delay: {{ 80 + $loop->index * 70 }}ms" data-value="{{ number_format($item['payments']) }}"></div></div><p class="mt-3 text-center text-[10px] font-black uppercase tracking-wider text-slate-400">{{ $item['label'] }}</p></div>
            @endforeach
        </div>
    </section>
    <section class="dashboard-panel reactive-panel dashboard-reveal card relative overflow-hidden" style="--reveal-delay: 500ms" data-reactive-panel>
        <div class="border-b border-slate-100 p-5"><p class="section-kicker-brass text-[10px] font-black uppercase tracking-[.2em]">{{ __('app.account_exposure') }}</p><h3 class="mt-1 font-black text-slate-950">{{ __('app.high_balance_customers') }}</h3></div>
        <div class="space-y-1 p-3">@forelse($highestBalances as $customer)<a href="{{ route('customers.show', $customer) }}" class="customer-balance-row flex items-center gap-3 rounded-xl p-3"><div class="balance-avatar flex size-10 items-center justify-center rounded-xl font-black">{{ mb_substr($customer->name, 0, 1) }}</div><div class="min-w-0 flex-1"><p class="truncate text-sm font-bold text-slate-800">{{ $customer->name }}</p><p class="text-[10px] text-slate-400">{{ $customer->customer_code }}</p></div><p class="balance-value text-sm font-black">{{ number_format($customer->calculated_balance, 2) }}</p></a>@empty<x-empty/>@endforelse</div>
    </section>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <section class="dashboard-panel reactive-panel dashboard-reveal card relative overflow-hidden xl:col-span-2" style="--reveal-delay: 560ms" data-reactive-panel>
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5"><div><p class="text-[10px] font-black uppercase tracking-[.2em] text-brand-600">{{ __('app.today_activity') }}</p><h3 class="mt-1 font-black text-slate-950">{{ __('app.recent_invoices') }}</h3></div><a href="{{ route('invoices.index') }}" class="text-xs font-black uppercase tracking-wider text-brand-600">{{ __('app.view_all') }}</a></div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>{{ __('app.invoice_number') }}</th><th>{{ __('app.customer') }}</th><th>{{ __('app.total_amount') }}</th><th>{{ __('app.status') }}</th></tr></thead><tbody>@forelse($recentInvoices as $invoice)<tr><td><a class="font-black text-brand-700" href="{{ route('invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a></td><td>{{ $invoice->customer->name }}</td><td class="font-bold">{{ number_format($invoice->total_amount, 2) }}</td><td><x-status :value="$invoice->status"/></td></tr>@empty<tr><td colspan="4"><x-empty/></td></tr>@endforelse</tbody></table></div>
    </section>
    <section class="dashboard-panel reactive-panel dashboard-reveal card relative overflow-hidden p-6" style="--reveal-delay: 640ms" data-reactive-panel>
        <div class="mb-5"><p class="section-kicker-brass text-[10px] font-black uppercase tracking-[.2em]">{{ __('app.expenses') }}</p><h3 class="mt-1 font-black text-slate-950">{{ __('app.expense_breakdown') }}</h3></div>
        <div class="space-y-5">@forelse($expenseCategories as $item)<div><div class="mb-2 flex justify-between text-xs"><span class="font-bold text-slate-600">{{ $item->category->localized_name }}</span><span class="font-black text-slate-900">{{ number_format($item->total, 2) }}</span></div><div class="expense-track h-2 overflow-hidden rounded-full"><div class="expense-fill h-full rounded-full" style="--fill-width: {{ min(100, $item->total / max(1, $expenseCategories->max('total')) * 100) }}%"></div></div></div>@empty<x-empty/>@endforelse</div>
    </section>
</div>
</div>
@endsection
