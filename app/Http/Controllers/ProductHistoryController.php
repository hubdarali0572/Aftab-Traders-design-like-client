<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Account;
use App\Models\SaleInvoiceItem;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::orderBy('name')->get(['id', 'name', 'pcs', 'c', 'b', 'm', 'kg']);
        $validated = $request->validate([
            'product_id' => ['required_if:search,1', 'nullable', 'integer', 'exists:products,id'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $product = !empty($validated['product_id']) ? Product::with('colours')->find($validated['product_id']) : null;
        $searched = $request->has('search') && $product !== null;
        $transactions = collect();
        $totalIn = $totalOut = 0.0;
        $remaining = 0.0;
        $totalInGodown = $totalOutGodown = $remainingGodown = 0.0;
        $totalInShop = $totalOutShop = $remainingShop = 0.0;

        if ($searched) {
            $endDate = $validated['to_date'] ?? now()->toDateString();
            $stock = StockTransaction::where('product_id', $product->id)
                ->when($validated['from_date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                ->when($validated['to_date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
            $totalIn = (float) (clone $stock)->where('type', 'in')->sum('qty');
            $totalInGodown = (float) (clone $stock)->where('type', 'in')->where('location', 'Godown')->sum('qty');
            $totalInShop = (float) (clone $stock)->where('type', 'in')->where('location', 'Shop')->sum('qty');
            $totalOutGodown = (float) (clone $stock)->where('type', 'out')->whereIn('location', ['Godown', 'Godown to Shop'])->sum('qty');
            $totalOutShop = (float) (clone $stock)->where('type', 'out')->where('location', 'Shop')->sum('qty');

            $items = SaleInvoiceItem::with(['invoice.account'])
                ->where('product_id', $product->id)
                ->whereHas('invoice', function ($q) use ($validated) {
                    $q->when($validated['from_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
                        ->when($validated['to_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date));
                })
                ->get()
                ->sortByDesc(fn ($item) => $item->invoice->created_at)
                ->values();

            // Sales are recorded on invoice lines; stock-out logs can also include transfers,
            // damage, returns, or split location deductions, so they are not a sales total.
            $totalOut = (float) $items->sum(fn ($item) => (float) $item->qty);
            $customerSaleItems = $items
                ->filter(fn ($item) => ($item->invoice?->invoice_type ?? 'credit') === 'credit')
                ->values();

            if ($product->colours->isNotEmpty()) {
                $remainingGodown = (float) $product->colours->sum(function ($colour) use ($endDate) {
                    $netAfterEnd = (float) StockTransaction::where('product_colour_id', $colour->id)
                        ->whereDate('created_at', '>', $endDate)
                        ->whereIn('location', ['Godown', 'Godown to Shop'])
                        ->selectRaw("COALESCE(SUM(CASE WHEN type = 'in' THEN qty ELSE -qty END), 0) as net_qty")
                        ->value('net_qty');

                    return (float) $colour->qty_godown - $netAfterEnd;
                });
                $remainingShop = (float) $product->colours->sum(function ($colour) use ($endDate) {
                    $netAfterEnd = (float) StockTransaction::where('product_colour_id', $colour->id)
                        ->whereDate('created_at', '>', $endDate)
                        ->where('location', 'Shop')
                        ->selectRaw("COALESCE(SUM(CASE WHEN type = 'in' THEN qty ELSE -qty END), 0) as net_qty")
                        ->value('net_qty');

                    return (float) $colour->qty_shop - $netAfterEnd;
                });
                $remaining = $remainingGodown + $remainingShop;
                // Closing balance plus dated deductions gives opening stock plus stock received,
                // without counting the same opening balance and transfer receipts twice.
                $totalInGodown = $remainingGodown + $totalOutGodown;
                $totalInShop = $remainingShop + $totalOutShop;
            } else {
                // PCS inventory is reduced by invoice sales and does not have stock movement rows.
                $pcsSoldAfterEnd = (float) SaleInvoiceItem::where('product_id', $product->id)
                    ->whereRaw('UPPER(type) = ?', ['PCS'])
                    ->whereHas('invoice', fn ($q) => $q->whereDate('created_at', '>', $endDate))
                    ->sum('qty');
                $remaining = (float) $product->pcs + $pcsSoldAfterEnd;
            }

            $transactions = $customerSaleItems->groupBy(fn ($item) => $item->invoice->account_id
                    ? 'account:'.$item->invoice->account_id
                    : 'unlinked:'.mb_strtolower($item->invoice->customer_name))
                ->map(function ($customerItems) {
                    $latest = $customerItems->first();
                    return (object) [
                        'account_id' => $latest->invoice->account_id,
                        'customer_name' => $latest->invoice->customer_name,
                        'latest_at' => $latest->invoice->created_at,
                        'quantity' => (float) $customerItems->sum(fn ($item) => (float) $item->qty),
                        'invoice_count' => $customerItems->pluck('sale_invoice_id')->unique()->count(),
                    ];
                })
                ->sortByDesc('latest_at')
                ->values();
        }

        $transactions = new \Illuminate\Pagination\LengthAwarePaginator(
            $transactions->forPage((int) $request->query('page', 1), 15)->values(),
            $transactions->count(), 15, (int) $request->query('page', 1),
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $unit = $product && $product->colours->isEmpty() ? 'Pieces' : 'Cartons';

        return view('products.history', compact(
            'products', 'product', 'transactions', 'totalIn', 'totalOut', 'remaining', 'unit', 'searched',
            'totalInGodown', 'totalOutGodown', 'remainingGodown', 'totalInShop', 'totalOutShop', 'remainingShop'
        ));
    }

    public function customer(Request $request, Account $account): View
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);
        $product = Product::findOrFail($validated['product_id']);
        $transactions = SaleInvoiceItem::with('invoice')
            ->where('product_id', $product->id)
            ->whereHas('invoice', function ($query) use ($account, $validated) {
                $query->where('account_id', $account->id)
                    ->when($validated['from_date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                    ->when($validated['to_date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
            })
            ->get()
            ->groupBy('sale_invoice_id')
            ->map(function ($invoiceItems) {
                $first = $invoiceItems->first();
                return (object) [
                    'sale_invoice_id' => $first->sale_invoice_id,
                    'invoice' => $first->invoice,
                    'qty' => (float) $invoiceItems->sum(fn ($item) => (float) $item->qty),
                    'type' => $invoiceItems->pluck('type')->unique()->implode(' / '),
                ];
            })
            ->sortByDesc(fn ($item) => $item->invoice->created_at)
            ->values();
        $totalQuantity = (float) $transactions->sum(fn ($item) => (float) $item->qty);
        $invoiceCount = $transactions->count();
        $transactions = new \Illuminate\Pagination\LengthAwarePaginator(
            $transactions->forPage((int) $request->query('page', 1), 15)->values(),
            $transactions->count(), 15, (int) $request->query('page', 1),
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('products.history-customer', compact('account', 'product', 'transactions', 'totalQuantity', 'invoiceCount'));
    }
}
