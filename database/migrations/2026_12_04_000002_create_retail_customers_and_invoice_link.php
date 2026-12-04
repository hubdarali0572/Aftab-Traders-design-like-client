<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_customers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::table('sale_invoices', function (Blueprint $table) {
            $table->foreignId('retail_customer_id')
                ->nullable()
                ->after('account_id')
                ->constrained('retail_customers')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sale_invoices', function (Blueprint $table) {
            $table->dropConstrainedForeignId('retail_customer_id');
        });

        Schema::dropIfExists('retail_customers');
    }
};
