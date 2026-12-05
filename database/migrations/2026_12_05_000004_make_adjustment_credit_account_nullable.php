<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_vouchers') && Schema::hasColumn('payment_vouchers', 'credit_account_id')) {
            Schema::table('payment_vouchers', function (Blueprint $table): void {
                $table->foreignId('credit_account_id')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Adjustment vouchers may contain a null credit account, so do not make it non-null again.
    }
};
