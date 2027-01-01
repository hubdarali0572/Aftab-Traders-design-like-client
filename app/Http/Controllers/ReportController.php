<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\PaymentVoucher;
use App\Models\SaleInvoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Show the Invoice/Voucher Preview Form.
     */
    public function invoicePreview(): View
    {
        return view('reports.invoice-preview');
    }

    /**
     * Search for a Credit Invoice, Retail Invoice, or Payment Voucher by number.
     */
    public function searchInvoicePreview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:credit,retail,voucher'],
            'number' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['type'] === 'voucher') {
            $voucher = PaymentVoucher::with([
                'debitAccount:id,name,account_title,city',
                'creditAccount:id,name,account_title,city',
            ])->whereNotIn('voucher_type', ['receipt', 'adjustment_plus', 'adjustment_minus'])
                ->find($validated['number']);

            if (! $voucher) {
                return response()->json(['message' => 'Voucher not found.'], 404);
            }

            return response()->json([
                'kind' => 'voucher',
                'record' => $voucher,
            ]);
        }

        $invoice = SaleInvoice::with(['items', 'account:id,name,account_title,city'])
            ->where('invoice_type', $validated['type'])
            ->find($validated['number']);

        if (! $invoice) {
            return response()->json(['message' => 'Invoice not found.'], 404);
        }

        $previousBalance = 0.0;
        $currentBalance = 0.0;
        if ($invoice->account_id) {
            if (Schema::hasTable('sale_invoices')) {
                $currentBalance += (float) SaleInvoice::where('account_id', $invoice->account_id)
                    ->where('created_at', '<=', $invoice->created_at)
                    ->where(function ($query) use ($invoice) {
                        $query->where('created_at', '<', $invoice->created_at)
                            ->orWhere('id', '<=', $invoice->id);
                    })
                    ->sum('net_amount');
            }

            if (Schema::hasTable('payment_vouchers')) {
                $currentBalance += (float) PaymentVoucher::where('debit_account_id', $invoice->account_id)
                    ->where('created_at', '<=', $invoice->created_at)
                    ->sum('amount');
                $currentBalance -= (float) PaymentVoucher::where('credit_account_id', $invoice->account_id)
                    ->where('created_at', '<=', $invoice->created_at)
                    ->sum('amount');
            }

            $currentBalance = round($currentBalance, 2);
            $previousBalance = round($currentBalance - (float) $invoice->net_amount, 2);
        }

        return response()->json([
            'kind' => 'invoice',
            'record' => $invoice,
            'previous_balance' => $previousBalance,
            'current_balance' => $currentBalance,
        ]);
    }

    /**
     * Show the Ledger Report form.
     */
    public function ledger(): View
    {
        $accounts = Schema::hasTable('accounts')
            ? Account::orderBy('name', 'asc')->get(['id', 'name', 'account_title', 'city'])
            : collect();

        return view('reports.ledger', compact('accounts'));
    }

    /**
     * Search and return Ledger Report entries for a customer.
     */
    public function searchLedger(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'apply_date' => ['nullable', 'boolean'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
        ]);

        $account = Account::findOrFail($validated['account_id']);
        $applyDate = (bool) ($validated['apply_date'] ?? false);
        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        $entries = collect();

        if (Schema::hasTable('sale_invoices')) {
            $invoices = SaleInvoice::where('account_id', $account->id)
                ->when($applyDate && $fromDate, fn ($q) => $q->whereDate('created_at', '>=', $fromDate))
                ->when($applyDate && $toDate, fn ($q) => $q->whereDate('created_at', '<=', $toDate))
                ->get(['id', 'net_amount', 'invoice_type', 'created_at']);

            foreach ($invoices as $inv) {
                $label = $inv->invoice_type === 'retail' ? 'Retail Sale Invoice' : 'Sale Invoice';
                $entries->push([
                    'date' => $inv->created_at,
                    'description' => "Transaction Against {$label} No {$inv->id}",
                    'debit' => (float) $inv->net_amount,
                    'credit' => 0.0,
                ]);
            }
        }

        if (Schema::hasTable('payment_vouchers')) {
            $vouchers = PaymentVoucher::where(function ($q) use ($account) {
                $q->where('debit_account_id', $account->id)
                    ->orWhere('credit_account_id', $account->id);
            })
                ->when($applyDate && $fromDate, fn ($q) => $q->whereDate('created_at', '>=', $fromDate))
                ->when($applyDate && $toDate, fn ($q) => $q->whereDate('created_at', '<=', $toDate))
                ->get(['id', 'voucher_type', 'amount', 'description', 'cheque_details', 'debit_account_id', 'credit_account_id', 'created_at']);

            foreach ($vouchers as $v) {
                $isDebit = (int) $v->debit_account_id === (int) $account->id;
                $desc = $v->description ?: '-';
                $entries->push([
                    'date' => $v->created_at,
                    'description' => $desc,
                    'debit' => $isDebit ? (float) $v->amount : 0.0,
                    'credit' => $isDebit ? 0.0 : (float) $v->amount,
                ]);
            }
        }

        $sorted = $entries->sortBy('date')->values();
        $balance = 0.0;
        $rows = $sorted->map(function ($row) use (&$balance) {
            $balance += $row['debit'] - $row['credit'];
            $row['balance'] = $balance;
            return $row;
        });

        return response()->json([
            'account' => $account,
            'rows' => $rows,
            'current_balance' => $balance,
        ]);
    }

    /**
     * Show the Debtor Report form.
     */
    public function debtor(): View
    {
        return view('reports.debtor');
    }

    /**
     * Search and return Debtor Report rows filtered by Local, OutStation, or Both.
     */
    public function searchDebtor(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'filter' => ['required', 'in:Local,OutStation,Both'],
        ]);

        $filter = $validated['filter'];

        $accounts = Account::query()
            ->when($filter === 'Local', fn ($q) => $q->whereRaw('LOWER(city_type) = ?', ['local']))
            ->when($filter === 'OutStation', fn ($q) => $q->whereRaw('LOWER(city_type) = ?', ['outstation']))
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get(['id', 'name', 'account_title', 'city', 'city_type']);

        $invoicesByAcc = Schema::hasTable('sale_invoices')
            ? SaleInvoice::selectRaw('account_id, SUM(net_amount) as total_sales')
                ->whereNotNull('account_id')
                ->groupBy('account_id')
                ->pluck('total_sales', 'account_id')
            : collect();

        $debitVouchersByAcc = Schema::hasTable('payment_vouchers')
            ? PaymentVoucher::selectRaw('debit_account_id, SUM(amount) as total_debit')
                ->whereNotNull('debit_account_id')
                ->groupBy('debit_account_id')
                ->pluck('total_debit', 'debit_account_id')
            : collect();

        $creditVouchersByAcc = Schema::hasTable('payment_vouchers')
            ? PaymentVoucher::selectRaw('credit_account_id, SUM(amount) as total_credit')
                ->whereNotNull('credit_account_id')
                ->groupBy('credit_account_id')
                ->pluck('total_credit', 'credit_account_id')
            : collect();

        $lastPayments = Schema::hasTable('payment_vouchers')
            ? PaymentVoucher::whereNotNull('credit_account_id')
                ->whereNotIn('voucher_type', ['adjustment_plus', 'adjustment_minus'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(['credit_account_id', 'amount', 'created_at'])
                ->unique('credit_account_id')
                ->keyBy('credit_account_id')
            : collect();

        $rows = $accounts->map(function ($acc) use ($invoicesByAcc, $debitVouchersByAcc, $creditVouchersByAcc, $lastPayments) {
            $sales = (float) ($invoicesByAcc[$acc->id] ?? 0);
            $debitVouchers = (float) ($debitVouchersByAcc[$acc->id] ?? 0);
            $creditVouchers = (float) ($creditVouchersByAcc[$acc->id] ?? 0);
            $balance = round($sales + $debitVouchers - $creditVouchers, 2);
            $last = $lastPayments[$acc->id] ?? null;

            return [
                'id' => $acc->id,
                'name' => $acc->name ?: $acc->account_title,
                'city' => $acc->city ?: '-',
                'city_type' => $acc->city_type ?: '-',
                'balance' => $balance,
                'last_payment' => $last ? (float) $last->amount : null,
                'last_date' => $last ? $last->created_at : null,
            ];
        })->sort(fn ($a, $b) => strnatcasecmp(trim((string) $a['name']), trim((string) $b['name'])))->values();

        return response()->json([
            'rows' => $rows,
        ]);
    }

    /**
     * Show the Day Book Report form.
     */
    public function dayBook(): View
    {
        return view('reports.day-book');
    }

    /**
     * Search and return Day Book Report entries for a given date.
     */
    public function searchDayBook(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'account_type' => ['nullable', 'string'],
            'invoice_type' => ['nullable', 'in:invoice,voucher'],
            'invoice_no' => ['nullable', 'integer', 'min:1'],
        ]);

        $date = $validated['date'];
        $invoiceType = $validated['invoice_type'] ?? null;
        $invoiceNo = $validated['invoice_no'] ?? null;
        $entries = collect();

        if (Schema::hasTable('sale_invoices') && (! $invoiceNo || $invoiceType === 'invoice')) {
            $invoices = SaleInvoice::with(['account:id,name,account_title,city,account_type', 'user:id,name'])
                ->when($invoiceNo, fn ($q) => $q->where('id', $invoiceNo), fn ($q) => $q->whereDate('created_at', $date))
                ->get();

            foreach ($invoices as $inv) {
                $accName = $inv->customer_name . ($inv->account?->city ? ' - ' . $inv->account->city : '');
                $label = $inv->invoice_type === 'retail' ? 'Retail Sale Invoice' : 'Sale Invoice';
                $entries->push([
                    'account_name' => $accName,
                    'description' => "Transaction Against {$label} No {$inv->id}",
                    'debit' => (float) $inv->net_amount,
                    'credit' => 0.0,
                    'user_name' => strtoupper($inv->user?->name ?? 'USER'),
                    'created_at' => $inv->created_at,
                ]);
            }
        }

        if (Schema::hasTable('payment_vouchers') && (! $invoiceNo || $invoiceType === 'voucher')) {
            $vouchers = PaymentVoucher::with(['creditAccount:id,name,account_title,city', 'user:id,name'])
                ->when($invoiceNo, fn ($q) => $q->where('id', $invoiceNo), fn ($q) => $q->whereDate('created_at', $date))
                ->get();

            foreach ($vouchers as $v) {
                $accName = ($v->creditAccount?->name ?: $v->creditAccount?->account_title ?: '-') . ($v->creditAccount?->city ? ' - ' . $v->creditAccount->city : '');
                $desc = trim(($v->description ? $v->description . ' ' : '') . "(V#{$v->id})");
                $entries->push([
                    'account_name' => $accName,
                    'description' => $desc,
                    'debit' => 0.0,
                    'credit' => (float) $v->amount,
                    'user_name' => strtoupper($v->user?->name ?? 'USER'),
                    'created_at' => $v->created_at,
                ]);
            }
        }

        $rows = $entries->sort(function ($a, $b) {
            $cmp = strnatcasecmp(trim((string) $a['account_name']), trim((string) $b['account_name']));
            if ($cmp !== 0) {
                return $cmp;
            }

            return strcmp((string) $a['created_at'], (string) $b['created_at']);
        })->values();

        return response()->json([
            'rows' => $rows,
        ]);
    }

    /**
     * Show the CBM Report form.
     */
    public function cbm(): View
    {
        return view('reports.cbm');
    }

    /**
     * Search and return CBM Report rows for products.
     */
    public function searchCbm(Request $request): JsonResponse
    {
        $search = trim((string) $request->input('search', ''));

        $products = Schema::hasTable('products')
            ? \App\Models\Product::with(['colours:id,product_id,qty_godown,rate'])
                ->where('is_active', true)
                ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                ->orderBy('name', 'asc')
                ->get(['id', 'name', 'pcs', 'kg', 'rate', 'c'])
            : collect();

        $rows = $products->map(function ($p) {
            $pcs = (float) ($p->pcs ?? 0);
            $kg = (float) ($p->kg ?? 0);
            $rateKg = (float) ($p->rate ?? 0); // Rate per KG (from product details)
            $cbmPerCtn = (float) ($p->c ?? 0); // Existing CBM per carton value

            // CTN must come from existing godown stock calculation.
            $totalCartons = (float) $p->colours->sum('qty_godown');

            // Product Rate comes from Product Details (colour rate). Use per-colour rates for accuracy.
            $total = (float) $p->colours->sum(function ($colour) use ($pcs) {
                $ctn = (float) ($colour->qty_godown ?? 0);
                $productRate = (float) ($colour->rate ?? 0);

                // Total = CTN Ã¢â€Å“ÃƒÂ¹ PCS Ã¢â€Å“ÃƒÂ¹ Product Rate
                return $ctn * $pcs * $productRate;
            });

            // KG (CTN) = KG Ã¢â€Å“ÃƒÂ¹ Rate per KG
            $kgPerCtn = $kg * $rateKg;

            // Total KG = CTN Ã¢â€Å“ÃƒÂ¹ KG Ã¢â€Å“ÃƒÂ¹ Rate per KG
            $totalKg = $totalCartons * $kg * $rateKg;

            // Rate = (KG Ã¢â€Å“ÃƒÂ¹ Rate per KG) Ã¢â€Å“Ã¢â€¢â€“ PCS
            $ratePerPiece = $pcs > 0 ? ($kg * $rateKg) / $pcs : 0.0;

            // Total CBM = CTN Ã¢â€Å“ÃƒÂ¹ CBM (CTN) (existing CBM data/logic)
            $totalCbm = $totalCartons * $cbmPerCtn;

            // Representative Product Rate from Product Details (for rate-column adjustment).
            $productRateValue = (float) ($p->colours->firstWhere('qty_godown', '>', 0)?->rate
                ?? $p->colours->firstWhere('rate', '>', 0)?->rate
                ?? $p->colours->first()?->rate
                ?? 0);

            return [
                'id' => $p->id,
                'name' => $p->name,
                'total_cartons' => $totalCartons, // CTN (godown)
                'pcs' => $pcs,
                'kg' => $kg,
                'rate_kg' => $rateKg,
                'total' => round($total, 2),
                'kg_per_ctn' => round($kgPerCtn, 2),
                'total_kg_amount' => round($totalKg, 2),
                'rate_per_piece' => round($ratePerPiece, 2),
                'product_rate' => round($productRateValue, 2),
                'cbm_per_ctn' => round($cbmPerCtn, 2),
                'total_cbm' => round($totalCbm, 2),
            ];
        });

        $shopQty = 0.0;
        $shopAmount = 0.0;
        if (Schema::hasTable('product_colours')) {
            $shopQty = (float) \App\Models\ProductColour::sum('qty_shop');
            $shopAmount = (float) \App\Models\ProductColour::selectRaw('COALESCE(SUM(qty_shop * rate), 0) as total')->value('total');
        }

        return response()->json([
            'rows' => $rows,
            'summary' => [
                'total_ctn' => round((float) $rows->sum('total_cartons'), 2),
                'total_amount' => round((float) $rows->sum('total'), 2),
                'total_kg_ctn' => round((float) $rows->sum('total_kg_amount'), 2),
                'grand_total_cbm' => round((float) $rows->sum('total_cbm'), 2),
                'total_qty_shop' => round($shopQty, 2),
                'total_amount_shop' => round($shopAmount, 2),
            ],
        ]);
    }

    /**
     * Show the Retail Sale Report form.
     */
    public function retailSale(): View
    {
        return view('reports.retail-sale');
    }

    /**
     * Search and return Retail Sale Report rows.
     */
    public function searchRetailSale(Request $request): JsonResponse
    {
        $applyDate = (bool) $request->input('apply_date', false);
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $search = trim((string) $request->input('search', ''));
        $invoiceNo = trim((string) $request->input('invoice_no', ''));
        $invoiceId = $invoiceNo !== '' ? (int) $invoiceNo : null;

        // The UI lets the user pick calendar dates in the business timezone,
        // while the database stores UTC timestamps. Convert the chosen local
        // day range to UTC so the rows shown for a date match that date.
        $timezone = config('app.business_timezone', 'Asia/Karachi');
        $fromUtc = $fromDate ? Carbon::parse($fromDate, $timezone)->startOfDay()->utc() : null;
        $toUtc = $toDate ? Carbon::parse($toDate, $timezone)->endOfDay()->utc() : null;

        $rows = Schema::hasTable('sale_invoices')
            ? SaleInvoice::where('invoice_type', 'retail')
                ->when($invoiceId !== null, fn ($q) => $q->where('id', $invoiceId))
                ->when($invoiceId === null && $applyDate && $fromUtc, fn ($q) => $q->where('created_at', '>=', $fromUtc))
                ->when($invoiceId === null && $applyDate && $toUtc, fn ($q) => $q->where('created_at', '<=', $toUtc))
                ->when($invoiceId === null && $search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('customer_name', 'like', "%{$search}%")
                            ->orWhere('id', $search);
                    });
                })
                ->orderBy('customer_name', 'asc')
                ->orderBy('created_at')
                ->orderBy('id')
                ->get([
                    'id',
                    'customer_name',
                    'teller_name',
                    'total_ctns',
                    'total_pcs',
                    'total_amount',
                    'other_expenses',
                    'adj_amount',
                    'net_amount',
                    'created_at',
                ])
            : collect();

        return response()->json([
            'rows' => $rows,
        ]);
    }

    /**
     * Show the Purchase History report form.
     */
    public function purchaseHistory(): View
    {
        return view('reports.purchase-history');
    }

    /**
     * Search and return Purchase History rows.
     */
    public function searchPurchaseHistory(Request $request): JsonResponse
    {
        $applyDate = (bool) $request->input('apply_date', false);
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $search = trim((string) $request->input('search', ''));
        $invoiceNo = trim((string) $request->input('invoice_no', ''));
        $invoiceId = $invoiceNo !== '' ? (int) $invoiceNo : null;

        $timezone = config('app.business_timezone', 'Asia/Karachi');
        $fromUtc = $fromDate ? Carbon::parse($fromDate, $timezone)->startOfDay()->utc() : null;
        $toUtc = $toDate ? Carbon::parse($toDate, $timezone)->endOfDay()->utc() : null;

        $rows = collect();

        if (Schema::hasTable('purchase_products')) {
            $purchases = \App\Models\PurchaseProduct::with('user:id,name')
                ->when($invoiceId !== null, fn ($q) => $q->where('id', $invoiceId))
                ->when($invoiceId === null && $applyDate && $fromUtc, fn ($q) => $q->where('created_at', '>=', $fromUtc))
                ->when($invoiceId === null && $applyDate && $toUtc, fn ($q) => $q->where('created_at', '<=', $toUtc))
                ->when($invoiceId === null && $search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('product', 'like', "%{$search}%")
                            ->orWhere('colour', 'like', "%{$search}%")
                            ->orWhere('id', $search);
                    });
                })
                ->orderBy('created_at')
                ->orderBy('id')
                ->get();

            $rows = $purchases->map(function ($purchase) {
                $name = trim((string) $purchase->product);
                $colourName = trim((string) ($purchase->colour ?? ''));
                $normalizedName = mb_strtolower($name);
                $normalizedColour = mb_strtolower($colourName);

                $product = \App\Models\Product::whereRaw('LOWER(TRIM(name)) = ?', [$normalizedName])->first();
                $colour = null;
                if ($product) {
                    $colour = \App\Models\ProductColour::where('product_id', $product->id)
                        ->get()
                        ->first(fn ($candidate) => mb_strtolower(trim((string) $candidate->colour)) === $normalizedColour);
                }

                $lines = [];
                foreach ([['Godown', 'Cartons', (float) $purchase->ctns, 'qty_godown'], ['Shop', 'PCS', (float) $purchase->pcs, 'qty_shop']] as [$location, $unit, $addedQty, $currentColumn]) {
                    if ($addedQty <= 0) {
                        continue;
                    }

                    $tx = null;
                    if ($product && $colour) {
                        $tx = \App\Models\StockTransaction::where('product_id', $product->id)
                            ->where('product_colour_id', $colour->id)
                            ->where('type', 'in')
                            ->where('reason', 'Purchase')
                            ->where('location', $location)
                            ->where('qty', $addedQty)
                            ->when($purchase->user_id, fn ($q) => $q->where('user_id', $purchase->user_id))
                            ->whereBetween('created_at', [
                                Carbon::parse($purchase->created_at)->subSeconds(5),
                                Carbon::parse($purchase->created_at)->addSeconds(5),
                            ])
                            ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, created_at, ?))', [$purchase->created_at])
                            ->first();
                    }

                    $previousQty = $tx ? (float) $tx->previous_balance : null;
                    $totalQty = $tx ? (float) $tx->balance_after : ($previousQty !== null ? $previousQty + $addedQty : null);
                    $currentQty = $colour ? (float) $colour->{$currentColumn} : null;

                    $lines[] = [
                        'location' => $location,
                        'unit' => $unit,
                        'previous_qty' => $previousQty,
                        'added_qty' => $addedQty,
                        'total_qty' => $totalQty,
                        'current_qty' => $currentQty,
                    ];
                }

                if (empty($lines)) {
                    $lines[] = [
                        'location' => '-',
                        'unit' => '-',
                        'previous_qty' => null,
                        'added_qty' => (float) $purchase->ctns + (float) $purchase->pcs,
                        'total_qty' => null,
                        'current_qty' => null,
                    ];
                }

                return [
                    'id' => $purchase->id,
                    'created_at' => $purchase->created_at,
                    'product' => $purchase->product,
                    'colour' => $purchase->colour,
                    'ctns' => (float) $purchase->ctns,
                    'pcs' => (float) $purchase->pcs,
                    'entered_by' => $purchase->user?->name ?? '',
                    'lines' => $lines,
                ];
            })->values();
        }

        return response()->json([
            'rows' => $rows,
        ]);
    }

    public function purchaseHistoryInvoice(\App\Models\PurchaseProduct $purchaseProduct): View
    {
        $purchaseProduct->load('user:id,name');
        $name = trim((string) $purchaseProduct->product);
        $colourName = trim((string) ($purchaseProduct->colour ?? ''));
        $normalizedName = mb_strtolower($name);
        $normalizedColour = mb_strtolower($colourName);

        $product = \App\Models\Product::whereRaw('LOWER(TRIM(name)) = ?', [$normalizedName])->first();
        $colour = null;
        if ($product) {
            $colour = \App\Models\ProductColour::where('product_id', $product->id)
                ->get()
                ->first(fn ($candidate) => mb_strtolower(trim((string) $candidate->colour)) === $normalizedColour);
        }

        $lines = [];
        foreach ([['Godown', 'Cartons', (float) $purchaseProduct->ctns, 'qty_godown'], ['Shop', 'PCS', (float) $purchaseProduct->pcs, 'qty_shop']] as [$location, $unit, $addedQty, $currentColumn]) {
            if ($addedQty <= 0) {
                continue;
            }
            $tx = null;
            if ($product && $colour) {
                $tx = \App\Models\StockTransaction::where('product_id', $product->id)
                    ->where('product_colour_id', $colour->id)
                    ->where('type', 'in')
                    ->where('reason', 'Purchase')
                    ->where('location', $location)
                    ->where('qty', $addedQty)
                    ->when($purchaseProduct->user_id, fn ($q) => $q->where('user_id', $purchaseProduct->user_id))
                    ->whereBetween('created_at', [
                        Carbon::parse($purchaseProduct->created_at)->subSeconds(5),
                        Carbon::parse($purchaseProduct->created_at)->addSeconds(5),
                    ])
                    ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, created_at, ?))', [$purchaseProduct->created_at])
                    ->first();
            }
            $previousQty = $tx ? (float) $tx->previous_balance : null;
            $totalQty = $tx ? (float) $tx->balance_after : ($previousQty !== null ? $previousQty + $addedQty : null);
            $currentQty = $colour ? (float) $colour->{$currentColumn} : null;
            $lines[] = [
                'location' => $location,
                'unit' => $unit,
                'previous_qty' => $previousQty,
                'added_qty' => $addedQty,
                'total_qty' => $totalQty,
                'current_qty' => $currentQty,
            ];
        }

        return view('reports.purchase-history-invoice', [
            'purchase' => $purchaseProduct,
            'lines' => $lines,
            'product' => $product,
            'colour' => $colour,
        ]);
    }
}


