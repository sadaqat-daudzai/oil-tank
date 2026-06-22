<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:180'], 'company_address' => ['nullable', 'string', 'max:500'], 'company_phone' => ['nullable', 'string', 'max:80'],
            'company_email' => ['nullable', 'email'], 'invoice_prefix' => ['required', 'string', 'max:10'], 'invoice_footer' => ['nullable', 'string', 'max:1000'],
            'currency' => ['required', 'string', 'max:15'], 'logo' => ['nullable', 'image', 'max:2048'],
            'enabled_languages' => ['required', 'array', 'min:1'], 'enabled_languages.*' => ['required', Rule::in(Setting::LOCALES)],
            'default_locale' => ['required', Rule::in(Setting::LOCALES)],
        ]);
        $enabledLanguages = array_values(array_unique($data['enabled_languages']));
        if (! in_array($data['default_locale'], $enabledLanguages, true)) {
            return back()->withErrors(['default_locale' => __('app.default_language_enabled')])->withInput();
        }
        unset($data['enabled_languages']);
        foreach (Setting::LOCALES as $locale) {
            $data["language_{$locale}_enabled"] = in_array($locale, $enabledLanguages, true) ? '1' : '0';
        }
        unset($data['logo']);
        if ($request->hasFile('logo')) {
            $old = Setting::valueOf('company_logo');
            if ($old) {
                Storage::disk('public')->delete($old);
            } $data['company_logo'] = $request->file('logo')->store('company', 'public');
        }
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            Cache::forget("setting.{$key}");
        }
        User::whereNotIn('locale', $enabledLanguages)->update(['locale' => $data['default_locale']]);
        if (! in_array(session('locale'), $enabledLanguages, true)) {
            session(['locale' => $data['default_locale']]);
        }
        ActivityLog::record('updated_settings', Setting::class);

        return back()->with('success', __('app.updated'));
    }
}
