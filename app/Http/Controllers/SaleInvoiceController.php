<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Product;
use App\Models\ProductColour;
use App\Models\SaleInvoice;
use App\Models\StockTransaction;
use App\Models\PaymentVoucher;
use App\Models\RetailCustomer;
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
     * Show the Sale Invoice Form.
     */
    public function create(): View
    {
        $accounts = Schema::hasTable('accounts')
            ? Account::orderBy('name', 'asc')->get(['id', 'name', 'account_title', 'city'])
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
            'invoiceTitle' => 'Sale Invoice Form',
            'printTitle' => 'Sale Invoice',
        ]);
    }

    /**
     * Show the Retail Sale Invoice Form.
     */
    public function createRetail(): View
    {
        $retailCustomers = RetailCustomer::orderBy('name')->get(['id', 'name']);

        $products = Schema::hasTable('products')
            ? Product::with(['colours' => function ($query) {
                $query->where('is_active', true)->orderBy('colour', 'asc');
            }])
                ->where('is_active', true)
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        return view('sale-invoices.create', [
            'accounts' => collect(),
            'retailCustomers' => $retailCustomers,
            'products' => $products,
            'invoiceType' => 'retail',
            'invoiceTitle' => 'Retail Sale Invoice Form',
            'printTitle' => 'Retail Sale Invoice',
        ]);
    }

    public function retailCustomerInvoices(RetailCustomer $retailCustomer): JsonResponse
    {
        $invoices = SaleInvoice::with('items')
            ->where('retail_customer_id', $retailCustomer->id)
            ->where('invoice_type', 'retail')
            ->orderByDesc('id')
            ->get([
                'id', 'retail_customer_id', 'customer_name', 'teller_name', 'total_amount',
                'discount', 'other_expenses', 'grand_total', 'adj_amount', 'net_amount',
                'total_ctns', 'total_pcs', 'created_at',
            ]);

        return response()->json(['invoices' => $invoices]);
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
                'account_id',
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
     * Store a Sale Invoice and reduce stock on save.
     */
    public function store(Request $request): JsonResponse
    {
        $invoiceType = $request->input('invoice_type', 'credit');
        $isRetail = $invoiceType === 'retail';
        $validated = $request->validate([
            'account_id' => ['nullable', 'exists:accounts,id'],
            'invoice_type' => ['nullable', 'in:credit,retail'],
            'retail_customer_id' => ['nullable', 'integer', 'exists:retail_customers,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'teller_name' => ['nullable', 'string', 'max:255'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'other_expenses' => ['nullable', 'numeric', 'min:0'],
            'adj_amount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_colour_id' => [$isRetail ? 'required' : 'nullable', 'exists:product_colours,id'],
            'items.*.qty' => $isRetail ? ['required', 'integer', 'gt:0'] : ['required', 'numeric', 'gt:0'],
            'items.*.type' => $isRetail ? ['required', 'in:PCS'] : ['required', 'string', 'max:50'],
            'items.*.colour' => ['nullable', 'string', 'max:100'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
        ], [
            'customer_name.required' => 'Please select a customer.',
            'items.required' => 'Please add at least one item to the invoice.',
            'items.min' => 'Please add at least one item to the invoice.',
        ]);

        $validated['customer_name'] = trim($validated['customer_name']);

        $invoice = DB::transaction(function () use ($validated, $isRetail) {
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
                    if ($isRetail) {
                        if ($colourId === null) {
                            throw ValidationException::withMessages([
                                'items' => ['Select a product colour with Shop stock for a retail invoice.'],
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

                        $shopQty = (float) $freshColour->qty_shop;
                        $shopPieces = (int) floor($shopQty + 0.000001);
                        if ($qty > $shopPieces) {
                            throw ValidationException::withMessages([
                                'items' => ['Insufficient Shop PCS stock. Available quantity is '.$shopPieces.'.'],
                            ]);
                        }

                        $freshColour->qty_shop = round($shopQty - $qty, 2);
                        $freshColour->save();

                        StockTransaction::create([
                            'product_id' => $product->id,
                            'product_colour_id' => $freshColour->id,
                            'user_id' => auth()->id(),
                            'type' => 'out',
                            'location' => 'Shop',
                            'qty' => $qty,
                            'previous_balance' => round($shopQty, 2),
                            'balance_after' => (float) $freshColour->qty_shop,
                            'reason' => 'Retail Sale (PCS)',
                        ]);
                    } else {
                        $availablePcs = (float) ($product->pcs ?? 0);
                        if ($availablePcs < $qty) {
                            throw ValidationException::withMessages([
                                'items' => ['Insufficient PCS stock. The selected product quantity is less than the invoice quantity.'],
                            ]);
                        }

                        $product->pcs = (int) round($availablePcs - $qty);
                        $product->save();
                    }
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
                    $godownQty = (float) $freshColour->qty_godown;
                    $availableCartons = $godownQty;

                    if ($availableCartons < $qty) {
                        throw ValidationException::withMessages([
                            'items' => ['Insufficient Godown carton stock. Please add stock before generating the invoice.'],
                        ]);
                    }

                    $freshColour->qty_godown = round($godownQty - $qty, 2);

                    StockTransaction::create([
                        'product_id' => $product->id,
                        'product_colour_id' => $freshColour->id,
                        'user_id' => auth()->id(),
                        'type' => 'out',
                        'location' => 'Godown',
                        'qty' => $qty,
                        'previous_balance' => $godownQty,
                        'balance_after' => (float) $freshColour->qty_godown,
                        'reason' => 'Sale',
                    ]);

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

            $retailCustomer = null;
            if ($isRetail) {
                $retailCustomer = ! empty($validated['retail_customer_id'])
                    ? RetailCustomer::findOrFail($validated['retail_customer_id'])
                    : RetailCustomer::firstOrCreate(['name' => $validated['customer_name']]);
                $validated['customer_name'] = $retailCustomer->name;
            }

            $invoice = SaleInvoice::create([
                'user_id' => auth()->id(),
                'account_id' => $isRetail ? null : ($validated['account_id'] ?? null),
                'retail_customer_id' => $retailCustomer?->id,
                'invoice_type' => $isRetail ? 'retail' : ($validated['invoice_type'] ?? 'credit'),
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

        $invoice->load(['items', 'account', 'retailCustomer']);

        $previousBalance = 0.0;
        $currentBalance = 0.0;
        if ($invoice->account_id) {
            $currentBalance = $this->accountBalance((int) $invoice->account_id);
            $previousBalance = round($currentBalance - (float) $invoice->net_amount, 2);
        }

        return response()->json([
            'message' => 'Sale Invoice saved successfully.',
            'invoice_id' => $invoice->id,
            'invoice' => $invoice,
            'customer' => [
                'id' => $invoice->retail_customer_id ?? $invoice->account_id,
                'city' => $invoice->account?->city,
            ],
            'previous_balance' => $previousBalance,
            'current_balance' => $currentBalance,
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

    private function accountBalance(int $accountId): float
    {
        $balance = 0.0;

        if (Schema::hasTable('sale_invoices')) {
            $balance += (float) SaleInvoice::where('account_id', $accountId)->sum('net_amount');
        }

        if (Schema::hasTable('payment_vouchers')) {
            $balance += (float) PaymentVoucher::where('debit_account_id', $accountId)->sum('amount');
            $balance -= (float) PaymentVoucher::where('credit_account_id', $accountId)->sum('amount');
        }

        return round($balance, 2);
    }
}
