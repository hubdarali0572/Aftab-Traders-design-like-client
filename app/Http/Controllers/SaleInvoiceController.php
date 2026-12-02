<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Product;
use App\Models\ProductColour;
use App\Models\SaleInvoice;
use App\Models\StockTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleInvoiceController extends Controller
{
    /**
     * Show the Credit Sale Invoice Form.
     */
    public function create(): View
    {
        $accounts = Schema::hasTable('accounts')
            ? Account::orderBy('name', 'asc')->get(['id', 'name', 'account_title'])
            : collect();

        $products = Schema::hasTable('products')
            ? Product::with(['colours' => function ($query) {
                $query->where('is_active', true)->orderBy('colour', 'asc');
            }])
                ->where('is_active', true)
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        return view('sale-invoices.create', [
            'accounts' => $accounts,
            'products' => $products,
            'invoiceType' => 'credit',
            'invoiceTitle' => 'Credit Sale Invoice Form',
            'printTitle' => 'Credit Sale Invoice',
        ]);
    }

    /**
     * Show the Retail Sale Invoice Form.
     */
    public function createRetail(): View
    {
        $accounts = Schema::hasTable('accounts')
            ? Account::orderBy('name', 'asc')->get(['id', 'name', 'account_title'])
            : collect();

        $products = Schema::hasTable('products')
            ? Product::with(['colours' => function ($query) {
                $query->where('is_active', true)->orderBy('colour', 'asc');
            }])
                ->where('is_active', true)
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        return view('sale-invoices.create', [
            'accounts' => $accounts,
            'products' => $products,
            'invoiceType' => 'retail',
            'invoiceTitle' => 'Retail Sale Invoice Form',
            'printTitle' => 'Retail Sale Invoice',
        ]);
    }

    /**
     * Return all generated invoices for the selected customer.
     */
    public function byCustomer(Request $request, Account $account): JsonResponse
    {
        $type = $request->query('type');

        $invoices = SaleInvoice::with('items')
            ->where('account_id', $account->id)
            ->when(in_array($type, ['credit', 'retail'], true), fn ($q) => $q->where('invoice_type', $type))
            ->orderByDesc('id')
            ->get([
                'id',
                'customer_name',
                'teller_name',
                'total_amount',
                'other_expenses',
                'grand_total',
                'adj_amount',
                'net_amount',
                'total_ctns',
                'total_pcs',
                'created_at',
            ]);

        return response()->json([
            'invoices' => $invoices,
        ]);
    }

    /**
     * Store a Credit Sale Invoice and reduce stock on save.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'account_id' => ['nullable', 'exists:accounts,id'],
            'invoice_type' => ['nullable', 'in:credit,retail'],
            'customer_name' => ['required', 'string', 'max:255'],
            'teller_name' => ['nullable', 'string', 'max:255'],
            'other_expenses' => ['nullable', 'numeric', 'min:0'],
            'adj_amount' => ['nullable', 'numeric'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_colour_id' => ['nullable', 'exists:product_colours,id'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
            'items.*.type' => ['required', 'string', 'max:50'],
            'items.*.colour' => ['nullable', 'string', 'max:100'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
        ], [
            'customer_name.required' => 'Please select a customer.',
            'items.required' => 'Please add at least one item to the invoice.',
            'items.min' => 'Please add at least one item to the invoice.',
        ]);

        $invoice = DB::transaction(function () use ($validated) {
            $totalAmount = 0;
            $totalCtns = 0;
            $totalPcs = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $qty = round((float) $itemData['qty'], 2);
                $rate = round((float) $itemData['rate'], 2);
                $lineTotal = round($qty * $rate, 2);
                $type = strtoupper(trim($itemData['type']));

                $totalAmount += $lineTotal;
                if ($type === 'CARTON') {
                    $totalCtns += $qty;
                } else {
                    $totalPcs += $qty;
                }

                $colourName = $itemData['colour'] ?? null;

                if (! empty($itemData['product_colour_id'])) {
                    $freshColour = ProductColour::whereKey($itemData['product_colour_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $colourName = $freshColour->colour;
                    $shopQty = (float) $freshColour->qty_shop;
                    $godownQty = (float) $freshColour->qty_godown;

                    if (($shopQty + $godownQty) < $qty) {
                        throw ValidationException::withMessages([
                            'items' => ["Insufficient stock for {$product->name} ({$freshColour->colour}). Available: " . ($shopQty + $godownQty)],
                        ]);
                    }

                    $remaining = $qty;
                    if ($shopQty > 0) {
                        $deductShop = min($shopQty, $remaining);
                        $freshColour->qty_shop = round($shopQty - $deductShop, 2);
                        $remaining = round($remaining - $deductShop, 2);

                        StockTransaction::create([
                            'product_id' => $product->id,
                            'product_colour_id' => $freshColour->id,
                            'user_id' => auth()->id(),
                            'type' => 'out',
                            'location' => 'Shop',
                            'qty' => $deductShop,
                            'reason' => 'Sale',
                        ]);
                    }

                    if ($remaining > 0) {
                        $freshColour->qty_godown = round($godownQty - $remaining, 2);

                        StockTransaction::create([
                            'product_id' => $product->id,
                            'product_colour_id' => $freshColour->id,
                            'user_id' => auth()->id(),
                            'type' => 'out',
                            'location' => 'Godown',
                            'qty' => $remaining,
                            'reason' => 'Sale',
                        ]);
                    }

                    $freshColour->save();
                }

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_colour_id' => $itemData['product_colour_id'] ?? null,
                    'qty' => $qty,
                    'type' => $type,
                    'product_name' => $product->name . ($product->pcs ? " [{$product->pcs}]" : ''),
                    'colour' => $colourName,
                    'rate' => $rate,
                    'total' => $lineTotal,
                ];
            }

            $otherExpenses = round((float) ($validated['other_expenses'] ?? 0), 2);
            $adjAmount = round((float) ($validated['adj_amount'] ?? 0), 2);
            $grandTotal = round($totalAmount + $otherExpenses, 2);
            $netAmount = round($grandTotal - $adjAmount, 2);

            $invoice = SaleInvoice::create([
                'user_id' => auth()->id(),
                'account_id' => $validated['account_id'] ?? null,
                'invoice_type' => $validated['invoice_type'] ?? 'credit',
                'customer_name' => $validated['customer_name'],
                'teller_name' => $validated['teller_name'] ?? null,
                'total_amount' => $totalAmount,
                'other_expenses' => $otherExpenses,
                'grand_total' => $grandTotal,
                'adj_amount' => $adjAmount,
                'net_amount' => $netAmount,
                'total_ctns' => $totalCtns,
                'total_pcs' => $totalPcs,
            ]);

            $invoice->items()->createMany($preparedItems);

            return $invoice;
        });

        return response()->json([
            'message' => 'Credit Sale Invoice saved successfully.',
            'invoice_id' => $invoice->id,
            'invoice' => $invoice->load('items'),
        ]);
    }

    /**
     * Verify the logged-in user's password before printing/previewing.
     */
    public function verifyPassword(Request $request): JsonResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($request->password, auth()->user()->password)) {
            return response()->json([
                'message' => 'Invalid password. Please try again.',
            ], 422);
        }

        return response()->json([
            'verified' => true,
        ]);
    }
}
