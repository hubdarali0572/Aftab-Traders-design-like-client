<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Convert existing Shop carton balances and movements into pieces.
     * Godown-to-Shop history remains in cartons and receives a matching Shop-in row.
     */
    public function up(): void
    {
        DB::table('product_colours')->orderBy('id')->chunkById(100, function ($colours): void {
            foreach ($colours as $colour) {
                $piecesPerCarton = (int) DB::table('products')->where('id', $colour->product_id)->value('pcs');
                if ($piecesPerCarton < 1) {
                    if ((float) $colour->qty_shop > 0) {
                        throw new RuntimeException('Set PCS per carton for product '.$colour->product_id.' before converting its Shop stock.');
                    }
                    continue;
                }

                $transactions = DB::table('stock_transactions')
                    ->where('product_colour_id', $colour->id)
                    ->orderBy('created_at')
                    ->orderBy('id')
                    ->get();

                $shopNetCartons = 0.0;
                $godownNetCartons = 0.0;
                foreach ($transactions as $transaction) {
                    if ($transaction->location === 'Godown to Shop' && $transaction->type === 'out') {
                        $shopNetCartons += (float) $transaction->qty;
                        $godownNetCartons -= (float) $transaction->qty;
                    } elseif ($transaction->location === 'Shop') {
                        $shopNetCartons += $transaction->type === 'in'
                            ? (float) $transaction->qty
                            : -(float) $transaction->qty;
                    } elseif ($transaction->location === 'Godown') {
                        $godownNetCartons += $transaction->type === 'in'
                            ? (float) $transaction->qty
                            : -(float) $transaction->qty;
                    }
                }

                $openingShopCartons = (float) $colour->qty_shop - $shopNetCartons;
                $shopBalancePieces = round($openingShopCartons * $piecesPerCarton, 2);
                $godownBalanceCartons = round((float) $colour->qty_godown - $godownNetCartons, 2);

                foreach ($transactions as $transaction) {
                    if ($transaction->type === 'out' && $transaction->location === 'Godown to Shop') {
                        $previousGodownCartons = $godownBalanceCartons;
                        $godownBalanceCartons = round($godownBalanceCartons - (float) $transaction->qty, 2);
                        DB::table('stock_transactions')->where('id', $transaction->id)->update([
                            'previous_balance' => $previousGodownCartons,
                            'balance_after' => $godownBalanceCartons,
                        ]);

                        $transferPieces = round((float) $transaction->qty * $piecesPerCarton, 2);
                        $remainingPieces = round($shopBalancePieces + $transferPieces, 2);

                        DB::table('stock_transactions')->insert([
                            'product_id' => $transaction->product_id,
                            'product_colour_id' => $transaction->product_colour_id,
                            'user_id' => $transaction->user_id,
                            'type' => 'in',
                            'location' => 'Shop',
                            'qty' => $transferPieces,
                            'previous_balance' => $shopBalancePieces,
                            'balance_after' => $remainingPieces,
                            'reason' => 'Transfer',
                            'created_at' => $transaction->created_at,
                            'updated_at' => $transaction->updated_at,
                        ]);

                        $shopBalancePieces = $remainingPieces;
                        continue;
                    }

                    if ($transaction->location === 'Godown') {
                        $previousGodownCartons = $godownBalanceCartons;
                        $godownBalanceCartons = round(
                            $godownBalanceCartons + ($transaction->type === 'in' ? (float) $transaction->qty : -(float) $transaction->qty),
                            2
                        );
                        DB::table('stock_transactions')->where('id', $transaction->id)->update([
                            'previous_balance' => $previousGodownCartons,
                            'balance_after' => $godownBalanceCartons,
                        ]);

                        continue;
                    }

                    if ($transaction->location !== 'Shop') {
                        continue;
                    }

                    $qtyPieces = round((float) $transaction->qty * $piecesPerCarton, 2);
                    $previousPieces = $shopBalancePieces;
                    $shopBalancePieces = round(
                        $shopBalancePieces + ($transaction->type === 'in' ? $qtyPieces : -$qtyPieces),
                        2
                    );

                    DB::table('stock_transactions')
                        ->where('id', $transaction->id)
                        ->update([
                            'qty' => $qtyPieces,
                            'previous_balance' => $previousPieces,
                            'balance_after' => $shopBalancePieces,
                        ]);
                }

                DB::table('product_colours')
                    ->where('id', $colour->id)
                    ->update(['qty_shop' => round((float) $colour->qty_shop * $piecesPerCarton, 2)]);
            }
        });
    }

    public function down(): void
    {
        // Shop quantities are now piece-based; historical balance conversion is not reversed.
    }
};
