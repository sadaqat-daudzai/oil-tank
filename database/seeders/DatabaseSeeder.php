<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@otms.test'], ['name' => 'System Administrator', 'password' => 'password', 'role' => 'admin', 'locale' => 'ps', 'is_active' => true]);
        User::updateOrCreate(['email' => 'sales@otms.test'], ['name' => 'Sales Officer', 'password' => 'password', 'role' => 'sales', 'locale' => 'ps', 'is_active' => true]);
        User::updateOrCreate(['email' => 'accountant@otms.test'], ['name' => 'Accountant', 'password' => 'password', 'role' => 'accountant', 'locale' => 'ps', 'is_active' => true]);

        $categories = [
            ['Fuel', 'سون توکي', 'مواد سوخت'], ['Transport', 'ټرانسپورټ', 'ترانسپورت'], ['Salary', 'معاش', 'معاش'], ['Office rent', 'د دفتر کرایه', 'کرایه دفتر'],
            ['Electricity', 'برېښنا', 'برق'], ['Internet', 'انټرنېټ', 'انترنت'], ['Repair and maintenance', 'ترمیم او ساتنه', 'ترمیم و نگهداری'],
            ['Driver expense', 'د موټر چلوونکي لګښت', 'مصرف راننده'], ['Food and refreshment', 'خواړه او څښاک', 'غذا و نوشیدنی'],
            ['Tax or government fee', 'مالیه یا دولتي فیس', 'مالیات یا فیس دولتی'], ['Miscellaneous', 'متفرقه', 'متفرقه'], ['Other', 'نور', 'سایر'],
        ];
        foreach ($categories as [$en,$ps,$fa]) {
            ExpenseCategory::firstOrCreate(['name_en' => $en], ['name_ps' => $ps, 'name_fa' => $fa]);
        }

        foreach ([
            'company_name' => 'حاجی بابا پطرول پمپ', 'company_address' => 'Kabul, Afghanistan', 'company_phone' => '+93 700 000 000',
            'company_email' => 'info@example.com', 'invoice_prefix' => 'INV', 'invoice_footer' => 'Thank you for your business.', 'currency' => 'AFN',
            'language_en_enabled' => '0', 'language_ps_enabled' => '1', 'language_fa_enabled' => '0', 'default_locale' => 'ps',
        ] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if (! app()->environment('testing')) {
            $this->call(DemoLiabilitySeeder::class);
        }
    }
}
