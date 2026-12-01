<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountRequest;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Display the Accounts Management workspace.
     */
    public function index(): View
    {
        $accounts = Schema::hasTable('accounts')
            ? Account::orderBy('id', 'asc')->get()
            : collect();

        return view('definitions.accounts.index', compact('accounts'));
    }

    /**
     * Store a newly created account record.
     */
    public function store(AccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['is_active'] = $request->boolean('is_active');

        Account::create($data);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account Saved Successfully.');
    }

    /**
     * Update an existing account record.
     */
    public function update(AccountRequest $request, Account $account): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $account->update($data);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account Updated Successfully.');
    }

    /**
     * Remove the specified account record.
     */
    public function destroy(Account $account): RedirectResponse
    {
        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account Deleted Successfully.');
    }
}
