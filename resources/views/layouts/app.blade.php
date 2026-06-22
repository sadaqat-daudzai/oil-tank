<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps','fa']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"><meta name="htmx-config" content='{"historyCacheSize":10,"refreshOnHistoryMiss":true}'><title>@yield('title', __('app.dashboard')) · {{ $company['name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body hx-boost="true" hx-target="#app-shell" hx-select="#app-shell" hx-swap="outerHTML show:window:top transition:true" hx-push-url="true" hx-indicator="#global-progress">
<div id="global-progress" class="htmx-indicator fixed inset-x-0 top-0 z-[100] h-1 bg-brand-500 shadow-[0_0_12px_rgba(21,155,116,.75)]"></div>
<div id="crud-modal" data-default-title="{{ __('app.modal_title') }}" data-default-subtitle="{{ __('app.modal_hint') }}" class="fixed inset-0 z-[90] hidden overflow-y-auto overscroll-contain p-3 sm:p-6 lg:p-8" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="crud-modal-title">
    <button type="button" data-close-modal class="crud-modal-backdrop fixed inset-0 cursor-default" aria-label="{{ __('app.close') }}"></button>
    <div class="relative flex min-h-full items-start justify-center">
        <section id="crud-modal-panel" class="relative grid w-full max-w-5xl overflow-clip rounded-[2rem] border border-white/70 bg-white shadow-2xl ring-1 ring-slate-950/5 lg:grid-cols-[15rem_minmax(0,1fr)]">
            <aside class="crud-modal-rail relative min-h-full overflow-hidden p-5 text-white lg:p-6">
                <div class="absolute -end-14 -top-14 size-44 rounded-full border-[28px] border-white/5"></div>
                <div class="absolute -bottom-20 -start-16 size-56 rounded-full bg-brand-500/10 blur-2xl"></div>
                <div class="relative flex h-full flex-col">
                    <div class="flex items-center justify-between lg:block">
                        <div class="flex size-11 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-xl shadow-black/20">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6M9 8h2m-4-5h8l4 4v12a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2zm8 0v5h5"/></svg>
                        </div>
                        <button type="button" data-close-modal class="flex size-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-white/60 transition hover:bg-white/10 hover:text-white lg:hidden" aria-label="{{ __('app.close') }}"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/></svg></button>
                    </div>
                    <div class="relative mt-5 lg:mt-8">
                        <p class="mb-2 text-[9px] font-black uppercase tracking-[.24em] text-brand-100">{{ __('app.app_name') }}</p>
                        <h2 id="crud-modal-title" class="text-xl font-bold leading-tight lg:text-2xl">{{ __('app.modal_title') }}</h2>
                        <p id="crud-modal-subtitle" class="mt-2 text-xs leading-5 text-white/50">{{ __('app.modal_hint') }}</p>
                    </div>
                    <div class="relative mt-6 hidden space-y-4 lg:block">
                        @foreach([__('app.view'), __('app.edit'), __('app.save')] as $step)
                            <div class="flex items-center gap-3"><span class="flex size-6 items-center justify-center rounded-full border border-brand-500/40 bg-brand-500/10 text-[10px] font-bold text-brand-100">{{ $loop->iteration }}</span><span class="text-xs font-semibold text-white/55">{{ $step }}</span></div>
                        @endforeach
                    </div>
                    <div class="relative mt-auto hidden pt-8 lg:block"><div class="rounded-2xl border border-white/10 bg-white/5 p-4"><div class="mb-2 flex items-center gap-2"><span class="size-2 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399]"></span><span class="text-[10px] font-bold uppercase tracking-wider text-white/65">AJAX</span></div><p class="text-[11px] leading-5 text-white/40">{{ __('app.modal_hint') }}</p></div></div>
                </div>
            </aside>
            <div class="crud-modal-workspace min-w-0 overflow-hidden bg-slate-50">
                <header class="relative z-30 hidden items-center justify-between border-b border-slate-200/80 bg-white/90 px-5 py-3 backdrop-blur-xl lg:flex">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500"><span class="size-2 rounded-full bg-brand-500"></span>{{ __('app.modal_title') }}</div>
                    <button type="button" data-close-modal class="flex size-9 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-500 transition hover:rotate-90 hover:bg-slate-100 hover:text-slate-900" aria-label="{{ __('app.close') }}"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/></svg></button>
                </header>
                <div id="crud-modal-content" class="overflow-visible p-4 sm:p-5"></div>
            </div>
        </section>
    </div>
</div>
@php
    $nav = [
        ['dashboard','dashboard','M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['customers.index','customers','M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm13 10v-2a4 4 0 00-3-3.87m-2-12a4 4 0 010 7.75'],
        ['invoices.index','invoices','M9 14l2 2 4-4m5-5v13a2 2 0 01-2 2H6a2 2 0 01-2-2V4a2 2 0 012-2h7l7 5zm-7-5h7V2'],
        ['liabilities.index','liabilities','M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-6v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3l1.42 1.42M2 12h2m16 0h2'],
        ['expenses.index','expenses','M12 8v8m-4-4h8m5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['reports.index','reports','M4 19V9m5 10V5m5 14v-7m5 7V3'],
    ];
    if(auth()->user()->role === 'sales') $nav = array_values(array_filter($nav, fn($x) => !in_array($x[0], ['expenses.index','reports.index'])));
@endphp
<div id="app-shell" hx-history-elt data-locale="{{ app()->getLocale() }}" data-direction="{{ in_array(app()->getLocale(), ['ps','fa']) ? 'rtl' : 'ltr' }}" class="min-h-screen lg:flex">
    <div id="mobile-overlay" class="fixed inset-0 z-30 hidden bg-slate-950/40 lg:hidden" data-toggle="sidebar"></div>
    <aside id="sidebar" class="fixed inset-y-0 z-40 hidden w-72 shrink-0 border-e border-white/10 bg-ink-950 text-white lg:sticky lg:top-0 lg:block lg:h-screen">
        <div class="flex h-full flex-col">
            <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
                <div class="flex size-11 items-center justify-center rounded-2xl bg-brand-500 shadow-lg shadow-brand-500/20">
                    <svg class="size-6" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5S5.5 10 5.5 15.4a6.5 6.5 0 0013 0C18.5 10 12 2.5 12 2.5zm-3 13.2a1 1 0 01-2 0c0-2.8 2.2-5.7 3.2-6.9-1.3 2.8-1.2 5.1-1.2 6.9z"/></svg>
                </div>
                <div><p class="font-bold leading-tight">{{ $company['name'] }}</p><p class="mt-1 text-xs text-white/45">{{ __('app.app_name') }}</p></div>
            </div>
            <nav class="flex-1 space-y-1 overflow-y-auto p-4">
                @foreach($nav as [$route,$label,$path])
                    <a href="{{ route($route) }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs(str_replace('.index','.*',$route)) || request()->routeIs($route) ? 'bg-brand-500 text-white shadow-lg shadow-black/10' : 'text-slate-300 hover:bg-white/7 hover:text-white' }}">
                        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $path }}"/></svg>{{ __('app.'.$label) }}
                    </a>
                @endforeach
                @if(auth()->user()->isAdmin())
                    <p class="px-4 pb-1 pt-5 text-[10px] font-bold uppercase tracking-[.2em] text-white/30">{{ __('app.settings') }}</p>
                    @foreach([['users.index','users'],['expense-categories.index','expense_categories'],['settings.edit','settings'],['backups.index','backup'],['activity.index','activity']] as [$route,$label])
                        <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs(str_replace('.index','.*',$route)) || request()->routeIs($route) ? 'bg-white/12 text-white' : 'text-slate-300 hover:bg-white/7 hover:text-white' }}"><span class="size-1.5 rounded-full bg-brand-500"></span>{{ __('app.'.$label) }}</a>
                    @endforeach
                @endif
            </nav>
            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                    <div class="flex size-9 items-center justify-center rounded-full bg-brand-500/20 text-sm font-bold text-brand-100">{{ mb_substr(auth()->user()->name,0,1) }}</div>
                    <div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p><p class="text-xs text-white/45">{{ __('app.'.(auth()->user()->role === 'sales' ? 'sales_user' : auth()->user()->role)) }}</p></div>
                    <form method="POST" action="{{ route('logout') }}" hx-boost="false">@csrf<button title="{{ __('app.logout') }}" class="text-white/45 hover:text-white"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></button></form>
                </div>
            </div>
        </div>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur lg:px-8">
            <div class="flex items-center gap-3"><button data-toggle="sidebar" class="rounded-xl border border-slate-200 p-2.5 lg:hidden"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button><div><h1 class="text-lg font-bold text-slate-900">@yield('title', __('app.dashboard'))</h1><p class="hidden text-xs text-slate-400 sm:block">{{ now()->translatedFormat('l, d F Y') }}</p></div></div>
            @if(count($availableLocales) > 1)
                <div class="relative"><button data-toggle="language-menu" class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold"><svg class="size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 5h12M9 3v2m1.5 0A18.3 18.3 0 016 13m0 0l-3 3m3-3l3 3m6-13l6 18m-3-6h-6"/></svg>{{ strtoupper(app()->getLocale()) }}</button>
                    <div id="language-menu" class="absolute end-0 mt-2 hidden w-40 overflow-hidden rounded-xl border border-slate-200 bg-white p-1 shadow-xl">@foreach(['en'=>'english','ps'=>'pashto','fa'=>'dari'] as $code=>$label)@if(in_array($code, $availableLocales, true))<a href="{{ route('locale',$code) }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">{{ __('app.'.$label) }}</a>@endif @endforeach</div>
                </div>
            @else
                <span class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-500">{{ strtoupper(app()->getLocale()) }}</span>
            @endif
        </header>
        <main class="p-4 lg:p-8">
            @if(session('success'))<div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800"><span class="flex size-6 items-center justify-center rounded-full bg-emerald-500 text-white">✓</span>{{ session('success') }}</div>@endif
            @if($errors->any())<div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><p class="font-bold">{{ $errors->first() }}</p></div>@endif
            @yield('content')
        </main>
    </div>
</div>
</body></html>
