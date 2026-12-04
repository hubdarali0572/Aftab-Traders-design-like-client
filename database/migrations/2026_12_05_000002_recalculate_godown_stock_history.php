<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('product_colours')->orderBy('id')->chunkById(100, function ($colours): void {
            foreach ($colours as $colour) {
                $transactions = DB::table('stock_transactions')
                    ->where('product_colour_id', $colour->id)
                    ->orderBy('created_at')
                    ->orderBy('id')
                    ->get();

                $netGodownMovement = 0.0;
                foreach ($transactions as $transaction) {
                    if ($transaction->location === 'Godown' || $transaction->location === 'Godown to Shop') {
                        $netGodownMovement += $transaction->type === 'in'
                            ? (float) $transaction->qty
                            : -(float) $transaction->qty;
                    }
                }

                $balance = round((float) $colour->qty_godown - $netGodownMovement, 2);
                foreach ($transactions as $transaction) {
                    if ($transaction->location !== 'Godown' && $transaction->location !== 'Godown to Shop') {
                        continue;
                    }

                    $previous = $balance;
                    $balance = round(
                        $balance + ($transaction->type === 'in' ? (float) $transaction->qty : -(float) $transaction->qty),
                        2
                    );

                    DB::table('stock_transactions')->where('id', $transaction->id)->update([
                        'previous_balance' => $previous,
                        'balance_after' => $balance,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        // The recalculated Godown ledger remains authoritative.
    }
};
