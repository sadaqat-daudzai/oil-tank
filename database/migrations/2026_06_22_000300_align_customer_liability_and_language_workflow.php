<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('liabilities');

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('father_company');
        });

        foreach ([
            'company_name' => 'حاجی بابا پطرول پمپ',
            'language_en_enabled' => '0',
            'language_ps_enabled' => '1',
            'language_fa_enabled' => '0',
            'default_locale' => 'ps',
        ] as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now(), 'created_at' => now()]);
        }

        DB::table('users')->update(['locale' => 'ps']);
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('father_company')->nullable()->after('name');
        });

        Schema::create('liabilities', function (Blueprint $table) {
            $table->id();
            $table->string('liability_number')->unique();
            $table->date('liability_date')->index();
            $table->date('due_date')->nullable()->index();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 18, 2);
            $table->string('reference_number')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['customer_id', 'liability_date']);
        });

        foreach ([
            'company_name' => 'Ariana Oil Tank',
            'language_en_enabled' => '1',
            'language_ps_enabled' => '1',
            'language_fa_enabled' => '1',
            'default_locale' => 'en',
        ] as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now(), 'created_at' => now()]);
        }

        DB::table('users')->update(['locale' => 'en']);
    }
};
