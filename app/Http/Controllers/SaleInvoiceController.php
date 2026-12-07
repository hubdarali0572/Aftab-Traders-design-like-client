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
use Illuminate\Support\Facades\Storage;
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
            ? Account::orderBy('name', 'asc')->get(['id', 'name', 'account_title', 'city', 'mobile_1'])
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
                'whatsapp_number' => $invoice->account?->mobile_1,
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

    public function downloadSaleInvoicePdf(SaleInvoice $saleInvoice)
    {
        abort_unless($saleInvoice->invoice_type === 'credit' && $saleInvoice->account_id, 404);

        $saleInvoice->load(['items', 'account', 'user']);
        $items = $saleInvoice->items;
        $pageHeight = 842;
        $top = 818;
        $sheetHeight = 375 + max(0, $items->count() - 1) * 18;
        if ($sheetHeight > 794) {
            $pageHeight = $sheetHeight + 48;
            $top = $pageHeight - 24;
        }
        $bottom = $top - $sheetHeight;
        $content = '';
        $text = function (string $value, float $x, float $y, int $size = 10, bool $bold = false, string $align = 'left', array $color = [0, 0, 0]) use (&$content): void {
            $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: '';
            $value = preg_replace('/[\x00-\x1F\x7F]/', ' ', $value);
            $value = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
            $width = strlen($value) * $size * 0.5;
            if ($align === 'right') $x -= $width;
            if ($align === 'center') $x -= $width / 2;
            $font = $bold ? 'F2' : 'F1';
            $content .= sprintf("%.3f %.3f %.3f rg BT /%s %d Tf 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n", $color[0], $color[1], $color[2], $font, $size, $x, $y, $value);
        };
        $line = function (float $x1, float $y1, float $x2, float $y2, array $color = [0.65, 0.69, 0.74], float $width = 0.5) use (&$content): void {
            $content .= sprintf("%.3f %.3f %.3f RG %.2f w %.2f %.2f m %.2f %.2f l S\n", $color[0], $color[1], $color[2], $width, $x1, $y1, $x2, $y2);
        };
        $fillRect = function (float $x, float $y, float $width, float $height, array $color) use (&$content): void {
            $content .= sprintf("%.3f %.3f %.3f rg %.2f %.2f %.2f %.2f re f\n", $color[0], $color[1], $color[2], $x, $y, $width, $height);
        };
        $blue = [0.043, 0.239, 0.459];
        $gray = [0.42, 0.45, 0.49];
        $light = [0.78, 0.81, 0.85];
        $white = [1, 1, 1];
        $sheetX = 18;
        $sheetWidth = 576;
        $fillRect($sheetX, $bottom, $sheetWidth, $sheetHeight, $white);
        $line($sheetX, $bottom, $sheetX + $sheetWidth, $bottom, [0.39, 0.45, 0.52], 1);
        $line($sheetX, $top, $sheetX + $sheetWidth, $top, [0.39, 0.45, 0.52], 1);
        $line($sheetX, $bottom, $sheetX, $top, [0.39, 0.45, 0.52], 1);
        $line($sheetX + $sheetWidth, $bottom, $sheetX + $sheetWidth, $top, [0.39, 0.45, 0.52], 1);

        $fillRect(34, $top - 45, 255, 32, $blue);
        $text('AFTAB TRADERS', 161.5, $top - 35, 17, true, 'center', $white);
        $text('P O W E R', 161.5, $top - 66, 18, true, 'center', [0.12, 0.17, 0.23]);
        $text('CUSTOMER INVOICE', 161.5, $top - 82, 8, true, 'center', [0.30, 0.34, 0.39]);
        $fillRect(311, $top - 36, 262, 20, $blue);
        $text('Sale Invoice', 442, $top - 30, 11, true, 'center', $white);
        $text('Invoice No:', 313, $top - 52, 9, true);
        $text((string) $saleInvoice->id, 400, $top - 52, 9, true);
        $text('Invoice Date:', 313, $top - 68, 9, true);
        $text($saleInvoice->created_at->format('d-F-Y h:i A'), 400, $top - 68, 9);
        $text('User Name:', 313, $top - 84, 9, true);
        $text(strtoupper($saleInvoice->user?->name ?? 'USER'), 400, $top - 84, 9);
        $text('Teller Name:', 313, $top - 100, 9, true);
        $text($saleInvoice->teller_name ?: '', 400, $top - 100, 9);

        $fillRect(34, $top - 139, 539, 18, $gray);
        $text('Customer ID', 41, $top - 133, 9, true, 'left', $white);
        $text('Customer Name', 303, $top - 133, 9, true, 'center', $white);
        $text('City', 566, $top - 133, 9, true, 'right', $white);
        $text((string) $saleInvoice->account_id, 41, $top - 155, 10, true);
        $text(strtoupper($saleInvoice->customer_name), 303, $top - 155, 10, true, 'center');
        $text(strtoupper($saleInvoice->account?->city ?: '-'), 566, $top - 155, 10, true, 'right');
        $line(34, $top - 161, 573, $top - 161, $light);

        $tableX = 34;
        $tableTop = $top - 173;
        $columns = [34, 75, 129, 195, 440, 497, 573];
        $fillRect($tableX, $tableTop - 20, 539, 20, $blue);
        $headers = ['Sr#', 'Qty', 'Type', 'Product Name', 'Rate', 'Total Amount'];
        for ($i = 0; $i < count($headers); $i++) {
            $center = ($columns[$i] + $columns[$i + 1]) / 2;
            $text($headers[$i], $center, $tableTop - 14, 8, true, 'center', $white);
            if ($i > 0) $line($columns[$i], $tableTop - 20, $columns[$i], $tableTop, $blue);
        }
        $rowTop = $tableTop - 20;
        foreach ($items as $index => $item) {
            $rowBottom = $rowTop - 18;
            $line($tableX, $rowBottom, 573, $rowBottom, $light);
            foreach ($columns as $column) $line($column, $rowBottom, $column, $rowTop, $light);
            $text((string) ($index + 1), 54.5, $rowBottom + 6, 8, true, 'center');
            $text(rtrim(rtrim(number_format((float) $item->qty, 2, '.', ''), '0'), '.'), 95, $rowBottom + 6, 8, false, 'center');
            $text(strtoupper($item->type), 162, $rowBottom + 6, 8, false, 'center');
            $productName = $item->product_name.($item->colour ? ' - '.$item->colour : '');
            $productName = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $productName) ?: '';
            $productName = substr($productName, 0, 56);
            $text($productName, 200, $rowBottom + 6, 8);
            $text(number_format((float) $item->rate, 2), 491, $rowBottom + 6, 8, false, 'right');
            $text(number_format((float) $item->total, 2), 568, $rowBottom + 6, 8, true, 'right');
            $rowTop = $rowBottom;
        }

        $footerTop = $tableTop - 20 - $items->count() * 18 - 8;
        $text('Phone: 042-37376005, 37635891', 36, $footerTop - 14, 8);
        $text('Mobile: 0300-9454729', 36, $footerTop - 29, 8);
        $text('Email: danishaftab2930@gmail.com', 36, $footerTop - 44, 8);
        $text('Web: www.powerlights.com.pk', 36, $footerTop - 59, 8);
        $text('Total Packing: CTN: '.(float) $saleInvoice->total_ctns.', PCS: '.(float) $saleInvoice->total_pcs, 36, $footerTop - 81, 9, true);
        $line(36, $footerTop - 122, 174, $footerTop - 122, [0.12, 0.16, 0.20], 0.7);
        $text('Signature', 105, $footerTop - 134, 8, true, 'center');

        $totals = [
            ['Total Amount:', $saleInvoice->total_amount],
            ['Discount:', $saleInvoice->discount],
            ['Other Amount:', $saleInvoice->other_expenses],
            ['Grand Total:', $saleInvoice->grand_total],
            ['Adj. Amount:', $saleInvoice->adj_amount],
            ['Net Amount:', $saleInvoice->net_amount],
        ];
        foreach ($totals as $index => [$label, $amount]) {
            $y = $footerTop - 14 - $index * 17;
            $text($label, 386, $y, $index === 5 ? 9 : 8, true);
            $text(number_format((float) $amount, $index === 5 ? 0 : 2), 568, $y, $index === 5 ? 9 : 8, $index === 5, 'right');
            if ($index === 4) $line(384, $y - 5, 570, $y - 5, $light);
        }
        $currentBalance = $this->accountBalance((int) $saleInvoice->account_id);
        $text('Previous Balance:', 386, $footerTop - 14 - 6 * 17 - 10, 8, true);
        $text(number_format($currentBalance - (float) $saleInvoice->net_amount, 2), 568, $footerTop - 14 - 6 * 17 - 10, 8, false, 'right');
        $text('Current Balance:', 386, $footerTop - 14 - 7 * 17 - 10, 8, true);
        $text(number_format($currentBalance, 2), 568, $footerTop - 14 - 7 * 17 - 10, 8, true, 'right');

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 '.$pageHeight.'] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>',
            '<< /Length '.strlen($content)." >>\nstream\n".$content."\nendstream",
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf('%010d 00000 n ', $offset)."\n";
        }
        $pdf .= 'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xrefOffset."\n%%EOF";

        $customerName = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $saleInvoice->customer_name) ?: 'Customer';
        $customerName = preg_replace('/[^A-Za-z0-9_-]/', '', $customerName) ?: 'Customer';
        $filename = $customerName.'('.$saleInvoice->id.')-'.$saleInvoice->created_at->format('n-j-Y_H-i').'.pdf';
        $path = 'CustomerInvoice/'.$filename;
        $disk = Storage::disk('local');
        $disk->makeDirectory('CustomerInvoice');

        if (! $disk->put($path, $pdf)) {
            abort(500, 'The invoice PDF could not be saved.');
        }

        return $disk->download($path, $filename, ['Content-Type' => 'application/pdf']);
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
