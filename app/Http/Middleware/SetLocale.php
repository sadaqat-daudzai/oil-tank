<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $enabled = Setting::enabledLocales();
        $default = Setting::defaultLocale();
        $locale = session('locale', $request->user()?->locale ?? $default);
        $locale = in_array($locale, $enabled, true) ? $locale : $default;
        session(['locale' => $locale]);
        app()->setLocale($locale);

        return $next($request);
    }
}
