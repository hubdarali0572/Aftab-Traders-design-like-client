<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\PaymentVoucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PaymentVoucherController extends Controller
{
    /**
     * Show the Single Payment Voucher form.
     */
    public function create(): View
    {
        $accounts = Schema::hasTable('accounts')
            ? Account::orderBy('name', 'asc')->get(['id', 'name', 'account_title'])
            : collect();

        $vouchers = Schema::hasTable('payment_vouchers')
            ? PaymentVoucher::with(['debitAccount:id,name,account_title', 'creditAccount:id,name,account_title'])
                ->orderByDesc('id')
                ->get()
            : collect();

        return view('payment-vouchers.create', compact('accounts', 'vouchers'));
    }

    /**
     * Store a newly created Payment Voucher.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'debit_account_id' => ['required', 'exists:accounts,id'],
            'credit_account_id' => ['required', 'exists:accounts,id', 'different:debit_account_id'],
            'payment_mode' => ['required', 'string', 'max:50'],
            'cheque_dd' => ['nullable', 'string', 'max:2'],
            'cheque_mm' => ['nullable', 'string', 'max:2'],
            'cheque_yyyy' => ['nullable', 'string', 'max:4'],
            'cheque_details' => ['nullable', 'string', 'max:2000'],
        ], [
            'amount.gt' => 'Amount must be greater than zero.',
            'debit_account_id.required' => 'Please select Debit Account.',
            'credit_account_id.required' => 'Please select Credit Account.',
            'credit_account_id.different' => 'Debit and Credit accounts cannot be the same.',
        ]);

        $voucher = PaymentVoucher::create([
            'user_id' => auth()->id(),
            'voucher_type' => 'single',
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
            'debit_account_id' => $validated['debit_account_id'],
            'credit_account_id' => $validated['credit_account_id'],
            'payment_mode' => $validated['payment_mode'],
            'cheque_dd' => $validated['cheque_dd'] ?? null,
            'cheque_mm' => $validated['cheque_mm'] ?? null,
            'cheque_yyyy' => $validated['cheque_yyyy'] ?? null,
            'cheque_details' => $validated['cheque_details'] ?? null,
        ]);

        return response()->json([
            'message' => 'Payment Voucher saved successfully.',
            'voucher_id' => $voucher->id,
            'voucher' => $voucher->load(['debitAccount:id,name,account_title', 'creditAccount:id,name,account_title']),
        ]);
    }
}
