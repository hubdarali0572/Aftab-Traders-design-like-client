<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_vouchers') && Schema::hasColumn('payment_vouchers', 'debit_account_id')) {
            Schema::table('payment_vouchers', function (Blueprint $table): void {
                $table->foreignId('debit_account_id')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Receipt vouchers may contain a null debit account, so making this non-null
        // again would require inventing account data and could corrupt the ledger.
    }
};
