<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('account_type', 30)->default('Customer');
            $table->string('account_title')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('city_type', 50)->default('Local');
            $table->string('city', 100)->nullable();
            $table->text('address')->nullable();
            $table->text('comments')->nullable();
            $table->string('mobile_1', 50)->nullable();
            $table->string('mobile_2', 50)->nullable();
            $table->string('mobile_3', 50)->nullable();
            $table->string('mobile_4', 50)->nullable();
            $table->string('bank_account_title')->nullable();
            $table->string('bank_account_no', 100)->nullable();
            $table->string('bank_name')->nullable();
            $table->string('fax', 50)->nullable();
            $table->string('supplier_email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
