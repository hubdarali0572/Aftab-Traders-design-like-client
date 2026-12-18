<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\PaymentVoucher;
use App\Models\SaleInvoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
            ? PaymentVoucher::whereNotIn('voucher_type', ['receipt', 'adjustment_plus', 'adjustment_minus'])
                ->with(['debitAccount:id,name,account_title', 'creditAccount:id,name,account_title'])
                ->orderByDesc('id')
                ->get()
            : collect();

        return view('payment-vouchers.create', compact('accounts', 'vouchers'));
    }

    /** Show the customer receipt collection form. */
    public function receipt(): View
    {
        $customers = Schema::hasTable('accounts')
            ? Account::whereRaw('LOWER(account_type) = ?', ['customer'])->orderBy('name')->get(['id', 'name', 'account_title', 'account_type', 'city'])
            : collect();
        $vouchers = PaymentVoucher::where('voucher_type', 'receipt')
            ->with(['debitAccount:id,name,account_title', 'creditAccount:id,name,account_title'])
            ->orderByDesc('id')->get();
        $currentUserName = strtoupper(auth()->user()->name ?? 'USER');

        // Attach each customer's current remaining (outstanding) balance so the
        // receipt list can show it without an extra request per row.
        $balances = $vouchers->pluck('credit_account_id')
            ->filter()
            ->unique()
            ->mapWithKeys(fn ($accountId) => [(int) $accountId => $this->accountBalance((int) $accountId)]);

        $vouchers->each(function (PaymentVoucher $voucher) use ($balances) {
            $balance = (float) ($balances->get((int) $voucher->credit_account_id) ?? 0);
            $voucher->setAttribute('remaining', abs($balance));
            $voucher->setAttribute('remaining_side', $balance >= 0 ? 'Dr' : 'Cr');
        });

        return view('payment-vouchers.receipt', compact('customers', 'vouchers', 'currentUserName'));
    }

    /** Return the customer's current Dr/Cr balance for the receipt form. */
    public function customerBalance(Account $account): JsonResponse
    {
        abort_unless(strtolower($account->account_type) === 'customer', 404);

        $balance = $this->accountBalance((int) $account->id);

        return response()->json([
            'account_id' => $account->id,
            'balance' => abs($balance),
            'side' => $balance >= 0 ? 'Dr' : 'Cr',
            'signed_balance' => $balance,
        ]);
    }

    /** Record money received from a customer on credit. */
    public function storeReceipt(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'description' => ['required', 'string', 'max:2000'],
            'customer_account_id' => ['required', 'exists:accounts,id'],
            'payment_mode' => ['required', 'in:Cash,Bank,Cheque'],
        ]);
        $customer = Account::findOrFail($validated['customer_account_id']);
        if (strtolower($customer->account_type) !== 'customer') {
            return response()->json(['message' => 'Select a customer account.'], 422);
        }
        $previousBalance = $this->accountBalance((int) $customer->id);
        $voucher = PaymentVoucher::create([
            'user_id' => auth()->id(),
            'voucher_type' => 'receipt',
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'debit_account_id' => null,
            'credit_account_id' => $customer->id,
            'payment_mode' => $validated['payment_mode'],
            'created_at' => business_now(),
        ]);

        $voucher->load(['debitAccount:id,name,account_title', 'creditAccount:id,name,account_title']);
        $balance = $this->accountBalance((int) $customer->id);
        return response()->json([
            'message' => 'Receipt Voucher saved successfully.',
            'voucher' => $voucher,
            'balance' => abs($balance),
            'balance_side' => $balance >= 0 ? 'Dr' : 'Cr',
            'previous_balance' => $previousBalance,
            'current_balance' => $balance,
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name ?: $customer->account_title,
                'city' => $customer->city,
            ],
        ]);
    }

    /** Post a manual customer balance correction to the customer ledger. */
    public function storeAdjustment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_account_id' => ['required', 'exists:accounts,id'],
            'direction' => ['required', 'in:plus,minus'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'description' => ['required', 'string', 'max:2000'],
        ]);
        $customer = Account::findOrFail($validated['customer_account_id']);
        if (strtolower($customer->account_type) !== 'customer') {
            return response()->json(['message' => 'Select a customer account.'], 422);
        }
        $plus = $validated['direction'] === 'plus';
        $voucher = PaymentVoucher::create([
            'user_id' => auth()->id(),
            'voucher_type' => $plus ? 'adjustment_plus' : 'adjustment_minus',
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'debit_account_id' => $plus ? $customer->id : null,
            'credit_account_id' => $plus ? null : $customer->id,
            'payment_mode' => 'Adjustment',
            'created_at' => business_now(),
        ]);

        $voucher->load(['debitAccount:id,name,account_title', 'creditAccount:id,name,account_title']);
        $balance = $this->accountBalance((int) $customer->id);
        return response()->json([
            'message' => 'Customer balance adjustment saved.',
            'voucher' => $voucher,
            'balance' => abs($balance),
            'balance_side' => $balance >= 0 ? 'Dr' : 'Cr',
        ]);
    }

    /**
     * Verify the logged-in user's password before saving a customer receipt.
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
            'created_at' => business_now(),
        ]);

        return response()->json([
            'message' => 'Payment Voucher saved successfully.',
            'voucher_id' => $voucher->id,
            'voucher' => $voucher->load(['debitAccount:id,name,account_title', 'creditAccount:id,name,account_title']),
        ]);
    }

    private function accountBalance(int $accountId): float
    {
        $balance = (float) SaleInvoice::where('account_id', $accountId)->sum('net_amount');
        $balance += (float) PaymentVoucher::where('debit_account_id', $accountId)->sum('amount');
        $balance -= (float) PaymentVoucher::where('credit_account_id', $accountId)->sum('amount');

        return round($balance, 2);
    }
}
