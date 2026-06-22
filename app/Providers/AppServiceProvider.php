<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $view->with('company', [
                    'name' => Setting::valueOf('company_name', 'حاجی بابا پطرول پمپ'),
                    'address' => Setting::valueOf('company_address', 'Kabul, Afghanistan'),
                    'phone' => Setting::valueOf('company_phone', ''),
                    'email' => Setting::valueOf('company_email', ''),
                    'logo' => Setting::valueOf('company_logo'),
                    'currency' => Setting::valueOf('currency', 'AFN'),
                    'footer' => Setting::valueOf('invoice_footer', 'Thank you for your business.'),
                ]);
                $view->with('availableLocales', Setting::enabledLocales());
                $view->with('defaultLocale', Setting::defaultLocale());
            } catch (\Throwable) {
                $view->with('company', ['name' => 'حاجی بابا پطرول پمپ', 'address' => '', 'phone' => '', 'email' => '', 'logo' => null, 'currency' => 'AFN', 'footer' => '']);
                $view->with('availableLocales', ['ps']);
                $view->with('defaultLocale', 'ps');
            }
        });
    }
}
