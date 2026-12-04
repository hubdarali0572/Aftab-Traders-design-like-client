<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Move legacy Shop sale deductions back to Godown when the item was
     * previously transferred from Godown to Shop.
     */
    public function up(): void
    {
        DB::table('product_colours')->orderBy('id')->chunkById(100, function ($colours): void {
            foreach ($colours as $colour) {
                $transactions = DB::table('stock_transactions')
                    ->where('product_colour_id', $colour->id)
                    ->orderBy('created_at')
                    ->orderBy('id')
                    ->get();

                $godownBalance = null;
                $hasPriorTransfer = false;
                $reallocatedQty = 0.0;

                foreach ($transactions as $transaction) {
                    $qty = (float) $transaction->qty;
                    $isTransfer = $transaction->type === 'out'
                        && $transaction->location === 'Godown to Shop';

                    if ($isTransfer) {
                        $hasPriorTransfer = true;
                        $godownBalance ??= (float) ($transaction->previous_balance ?? ((float) $transaction->balance_after + $qty));
                        $godownBalance = round($godownBalance - $qty, 2);

                        continue;
                    }

                    if ($transaction->type === 'in' && $transaction->location === 'Godown' && $godownBalance !== null) {
                        $godownBalance = round($godownBalance + $qty, 2);

                        continue;
                    }

                    if ($transaction->type !== 'out' || $transaction->reason !== 'Sale') {
                        continue;
                    }

                    if ($transaction->location === 'Godown') {
                        if ($godownBalance === null) {
                            $godownBalance = (float) ($transaction->previous_balance ?? ((float) $transaction->balance_after + $qty));
                        }
                        $godownBalance = round($godownBalance - $qty, 2);

                        continue;
                    }

                    if ($transaction->location !== 'Shop' || ! $hasPriorTransfer || $godownBalance === null || $qty > $godownBalance) {
                        continue;
                    }

                    $remaining = round($godownBalance - $qty, 2);
                    DB::table('stock_transactions')
                        ->where('id', $transaction->id)
                        ->update([
                            'location' => 'Godown',
                            'previous_balance' => $godownBalance,
                            'balance_after' => $remaining,
                            'updated_at' => now(),
                        ]);

                    $godownBalance = $remaining;
                    $reallocatedQty = round($reallocatedQty + $qty, 2);
                }

                if ($reallocatedQty > 0) {
                    DB::table('product_colours')
                        ->where('id', $colour->id)
                        ->update([
                            'qty_godown' => round((float) $colour->qty_godown - $reallocatedQty, 2),
                            'qty_shop' => round((float) $colour->qty_shop + $reallocatedQty, 2),
                        ]);
                }
            }
        });
    }

    /**
     * Keep the balance reallocation in place when rolling back this data fix.
     */
    public function down(): void
    {
        // Historical sale inventory is intentionally not reversed.
    }
};
