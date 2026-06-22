@props(['value'])
@php
    $styles = ['paid'=>'bg-emerald-50 text-emerald-700 ring-emerald-600/20','active'=>'bg-emerald-50 text-emerald-700 ring-emerald-600/20','unpaid'=>'bg-rose-50 text-rose-700 ring-rose-600/20','inactive'=>'bg-slate-100 text-slate-600 ring-slate-500/20','partial'=>'bg-amber-50 text-amber-700 ring-amber-600/20','cancelled'=>'bg-slate-100 text-slate-600 ring-slate-500/20'];
@endphp
<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold ring-1 ring-inset {{ $styles[$value] ?? 'bg-sky-50 text-sky-700 ring-sky-600/20' }}">{{ __('app.'.$value) }}</span>
