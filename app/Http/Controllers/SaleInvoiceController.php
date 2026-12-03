<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Product;
use App\Models\ProductColour;
use App\Models\SaleInvoice;
use App\Models\StockTransaction;
use App\Models\PaymentVoucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleInvoiceController extends Controller
{
    public function show(SaleInvoice $saleInvoice): View
    {
        $saleInvoice->load(['items', 'account', 'user']);
        $paid = $saleInvoice->account_id
            ? (float) PaymentVoucher::where('credit_account_id', $saleInvoice->account_id)->sum('amount')
            : 0.0;
        $due = max(0, (float) $saleInvoice->net_amount - $paid);
        $contact = $saleInvoice->account?->phone ?: $saleInvoice->account?->mobile_1;

        return view('sale-invoices.show', compact('saleInvoice', 'paid', 'due', 'contact'));
    }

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
                'discount',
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
            'discount' => ['nullable', 'numeric', 'min:0'],
            'other_expenses' => ['nullable', 'numeric', 'min:0'],
            'adj_amount' => ['nullable', 'numeric', 'min:0'],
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
            $lockedProducts = [];
            $lockedColours = [];
            $initialProductPcs = [];

            foreach ($validated['items'] as $itemData) {
                $productId = (int) $itemData['product_id'];
                if (! isset($lockedProducts[$productId])) {
                    $lockedProducts[$productId] = Product::whereKey($productId)->lockForUpdate()->firstOrFail();
                    $initialProductPcs[$productId] = (float) ($lockedProducts[$productId]->pcs ?? 0);
                }
                $product = $lockedProducts[$productId];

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
                $colourId = ! empty($itemData['product_colour_id']) ? (int) $itemData['product_colour_id'] : null;

                if ($type === 'PCS') {
                    $availablePcs = (float) ($product->pcs ?? 0);
                    if ($availablePcs < $qty) {
                        throw ValidationException::withMessages([
                            'items' => ['Insufficient PCS stock. The selected product quantity is less than the invoice quantity.'],
                        ]);
                    }

                    $product->pcs = (int) round($availablePcs - $qty);
                    $product->save();
                } else {
                    if ($colourId === null) {
                        throw ValidationException::withMessages([
                            'items' => ['Insufficient carton stock. Please add stock before generating the invoice.'],
                        ]);
                    }

                    if (! isset($lockedColours[$colourId])) {
                        $lockedColours[$colourId] = ProductColour::whereKey($colourId)
                            ->lockForUpdate()
                            ->firstOrFail();
                    }
                    $freshColour = $lockedColours[$colourId];

                    if ((int) $freshColour->product_id !== (int) $product->id) {
                        throw ValidationException::withMessages([
                            'items' => ['Selected colour does not belong to the selected product.'],
                        ]);
                    }

                    $colourName = $freshColour->colour;
                    $shopQty = (float) $freshColour->qty_shop;
                    $godownQty = (float) $freshColour->qty_godown;
                    $availableCartons = $shopQty + $godownQty;

                    if ($availableCartons < $qty) {
                        throw ValidationException::withMessages([
                            'items' => ['Insufficient carton stock. Please add stock before generating the invoice.'],
                        ]);
                    }

                    $remaining = $qty;
                    $currentBalance = $availableCartons;
                    if ($shopQty > 0) {
                        $deductShop = min($shopQty, $remaining);
                        $freshColour->qty_shop = round($shopQty - $deductShop, 2);
                        $remaining = round($remaining - $deductShop, 2);
                        $balanceAfterShop = round($currentBalance - $deductShop, 2);

                        StockTransaction::create([
                            'product_id' => $product->id,
                            'product_colour_id' => $freshColour->id,
                            'user_id' => auth()->id(),
                            'type' => 'out',
                            'location' => 'Shop',
                            'qty' => $deductShop,
                            'previous_balance' => $currentBalance,
                            'balance_after' => $balanceAfterShop,
                            'reason' => 'Sale',
                        ]);
                        $currentBalance = $balanceAfterShop;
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
                            'previous_balance' => $currentBalance,
                            'balance_after' => round($currentBalance - $remaining, 2),
                            'reason' => 'Sale',
                        ]);
                    }

                    $freshColour->save();
                }

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_colour_id' => $colourId,
                    'qty' => $qty,
                    'type' => $type,
                    'product_name' => $product->name . ($initialProductPcs[$productId] ? " [{$initialProductPcs[$productId]}]" : ''),
                    'colour' => $colourName,
                    'rate' => $rate,
                    'total' => $lineTotal,
                ];
            }

            $totalAmount = round($totalAmount, 2);
            $discount = round((float) ($validated['discount'] ?? 0), 2);
            $otherExpenses = round((float) ($validated['other_expenses'] ?? 0), 2);
            $adjAmount = round((float) ($validated['adj_amount'] ?? 0), 2);

            if ($discount > $totalAmount) {
                throw ValidationException::withMessages([
                    'discount' => ['Discount cannot be greater than the total amount.'],
                ]);
            }

            $grandTotal = round($totalAmount - $discount + $otherExpenses, 2);

            if ($adjAmount > $grandTotal) {
                throw ValidationException::withMessages([
                    'adj_amount' => ['Adjusted amount cannot be greater than the grand total.'],
                ]);
            }

            $netAmount = round($grandTotal - $adjAmount, 2);

            $invoice = SaleInvoice::create([
                'user_id' => auth()->id(),
                'account_id' => $validated['account_id'] ?? null,
                'invoice_type' => $validated['invoice_type'] ?? 'credit',
                'customer_name' => $validated['customer_name'],
                'teller_name' => $validated['teller_name'] ?? null,
                'total_amount' => $totalAmount,
                'discount' => $discount,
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
