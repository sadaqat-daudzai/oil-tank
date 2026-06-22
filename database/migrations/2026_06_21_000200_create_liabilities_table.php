<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('liabilities');
    }
};
