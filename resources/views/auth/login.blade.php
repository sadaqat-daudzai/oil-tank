<!DOCTYPE html>
<html class="h-full overflow-hidden" lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('app.login') }} · {{ $company['name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page h-dvh overflow-hidden bg-slate-100">
<div class="grid h-dvh overflow-hidden lg:grid-cols-[1.18fr_.82fr]">
    <section class="oil-login-scene reactive-surface relative hidden h-dvh min-h-0 overflow-hidden px-8 py-6 text-white lg:flex lg:flex-col xl:px-12 xl:py-8" data-reactive-scene>
        <div class="oil-grid parallax-back absolute inset-0 opacity-25"></div>
        <div class="reactive-glow absolute inset-0"></div>
        <div class="terminal-aurora terminal-aurora-one"></div>
        <div class="terminal-aurora terminal-aurora-two"></div>
        <div class="terminal-stars absolute inset-0"></div>

        <header class="relative z-20 flex shrink-0 items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="oil-logo flex size-11 items-center justify-center rounded-2xl bg-brand-500 shadow-xl shadow-brand-500/25 xl:size-12">
                    <svg class="size-6 xl:size-7" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5S5.5 10 5.5 15.4a6.5 6.5 0 0013 0C18.5 10 12 2.5 12 2.5zm-3 13.2a1 1 0 01-2 0c0-2.8 2.2-5.7 3.2-6.9-1.3 2.8-1.2 5.1-1.2 6.9z"/></svg>
                </div>
                <div><p class="font-bold">{{ $company['name'] }}</p><p class="text-[11px] text-white/45">{{ __('app.app_name') }}</p></div>
            </div>
            <div class="flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1.5 text-[9px] font-bold uppercase tracking-widest text-emerald-300 backdrop-blur-xl"><span class="terminal-pulse size-2 rounded-full bg-emerald-400"></span>{{ __('app.terminal_live') }}</div>
        </header>

        <div class="login-scene-content relative z-10 flex min-h-0 flex-1 flex-col">
            <div class="login-hero mt-5 max-w-2xl shrink-0 xl:mt-7">
                <p class="mb-2 text-[10px] font-black uppercase tracking-[.3em] text-brand-100">{{ __('app.oil_operations') }}</p>
                <h1 class="max-w-xl text-3xl font-black leading-[1.08] xl:text-5xl">{{ __('app.login_hero_title') }}</h1>
                <p class="mt-3 max-w-xl text-xs leading-6 text-slate-400 xl:text-sm xl:leading-7">{{ __('app.login_hero_text') }}</p>
            </div>

            <div class="oil-terminal parallax-front relative mt-1 min-h-0 flex-1" aria-hidden="true">
                <div class="terminal-moon"><span></span></div>
                <div class="terminal-vapor vapor-one"></div><div class="terminal-vapor vapor-two"></div>
                <div class="pipeline pipeline-one"><i></i><i></i><i></i><i></i></div>
                <div class="oil-tank tank-one"><div class="tank-beacon"></div><div class="tank-roof"></div><div class="tank-shell"><div class="tank-level level-high"><span></span></div><div class="tank-ribs"></div><div class="tank-label">D-01</div></div></div>
                <div class="oil-tank tank-two"><div class="tank-beacon"></div><div class="tank-roof"></div><div class="tank-shell"><div class="tank-level level-mid"><span></span></div><div class="tank-ribs"></div><div class="tank-label">P-02</div></div></div>
                <div class="oil-tank tank-three"><div class="tank-beacon"></div><div class="tank-roof"></div><div class="tank-shell"><div class="tank-level level-low"><span></span></div><div class="tank-ribs"></div><div class="tank-label">K-03</div></div></div>
                <div class="terminal-ground"></div>
                <div class="oil-truck"><div class="truck-light"></div><div class="truck-tank"><span>OIL</span></div><div class="truck-cab"></div><div class="truck-wheel wheel-one"></div><div class="truck-wheel wheel-two"></div></div>
            </div>

            <div class="login-stats relative z-20 grid shrink-0 grid-cols-3 gap-2 xl:gap-3">
                @foreach([[__('app.invoices'), '01'], [__('app.payments'), '02'], [__('app.liabilities'), '03']] as [$label, $number])
                    <div class="login-stat group rounded-xl border border-white/8 bg-white/5 px-3 py-2.5 backdrop-blur-xl xl:rounded-2xl xl:px-4 xl:py-3"><p class="text-[8px] font-black tracking-widest text-brand-100">{{ $number }}</p><p class="mt-1 text-[11px] font-semibold text-white/60 group-hover:text-white">{{ $label }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <main class="login-main relative flex h-dvh min-h-0 items-center justify-center overflow-hidden px-5 py-5 sm:px-10 lg:px-8 xl:px-12">
        <div class="mobile-terminal-bg absolute inset-x-0 top-0 h-40 overflow-hidden lg:hidden" aria-hidden="true"><i></i><i></i><i></i><span></span></div>
        <div class="absolute -end-10 -top-10 size-64 rounded-full bg-brand-100/70 blur-3xl"></div>
        <div class="absolute -bottom-24 -start-20 size-64 rounded-full bg-brand-100/60 blur-3xl"></div>
        <div class="login-form-panel relative w-full max-w-md rounded-[1.75rem] border border-white/80 bg-white/75 p-5 shadow-2xl shadow-slate-900/10 backdrop-blur-2xl sm:p-7 lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none lg:backdrop-blur-none">
            <div class="mb-5 flex items-center gap-3 lg:hidden">
                <div class="flex size-10 items-center justify-center rounded-xl bg-brand-600 text-white shadow-lg shadow-brand-600/20"><svg class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5S5.5 10 5.5 15.4a6.5 6.5 0 0013 0C18.5 10 12 2.5 12 2.5z"/></svg></div>
                <div><p class="text-sm font-bold text-slate-950">{{ $company['name'] }}</p><p class="text-[10px] text-slate-400">{{ __('app.app_name') }}</p></div>
            </div>
            <div class="mb-6">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-brand-100 bg-brand-50 px-3 py-1.5 text-[9px] font-black uppercase tracking-widest text-brand-700"><span class="terminal-pulse size-1.5 rounded-full bg-brand-500"></span>{{ __('app.secure_access') }}</div>
                <h2 class="text-3xl font-black tracking-tight text-slate-950">{{ __('app.welcome_back') }}</h2>
                <p class="mt-1.5 text-sm text-slate-500">{{ __('app.login_subtitle') }}</p>
            </div>
            @if($errors->any())<div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm font-medium text-rose-700">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <x-input name="email" type="email" :label="__('app.email')" value="admin@otms.test" required autofocus/>
                <x-input name="password" type="password" :label="__('app.password')" value="password" required/>
                <div class="flex items-center justify-between"><label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">{{ __('app.remember_me') }}</label><span class="text-[10px] font-semibold text-slate-400">{{ __('app.demo_credentials') }}</span></div>
                <button class="login-button btn-primary w-full py-3.5 text-sm shadow-lg shadow-brand-600/20" data-magnetic>{{ __('app.login') }}<svg class="size-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg></button>
            </form>
            @if(count($availableLocales) > 1)
                <div class="mt-5 flex justify-center gap-5 border-t border-slate-200 pt-4 text-xs">@foreach(['en' => 'English', 'ps' => 'پښتو', 'fa' => 'دری'] as $code => $label)@if(in_array($code, $availableLocales, true))<a class="font-bold text-slate-400 transition hover:-translate-y-0.5 hover:text-brand-600" href="{{ route('locale', $code) }}">{{ $label }}</a>@endif @endforeach</div>
            @endif
        </div>
    </main>
</div>
</body>
</html>
