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
     * Display the Accounts Management workspace (active accounts).
     */
    public function index(): View
    {
        $accounts = Schema::hasTable('accounts')
            ? Account::where('is_active', true)->orderBy('name', 'asc')->orderBy('id', 'asc')->get()
            : collect();

        return view('definitions.accounts.index', compact('accounts'));
    }

    /**
     * Display deactivated accounts.
     */
    public function deactive(): View
    {
        $accounts = Schema::hasTable('accounts')
            ? Account::where('is_active', false)->orderBy('name', 'asc')->orderBy('id', 'asc')->get()
            : collect();

        return view('definitions.accounts.deactive', compact('accounts'));
    }

    /**
     * Store a newly created account record.
     */
    public function store(AccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $account = Account::create($data);
        $redirectRoute = $account->is_active ? 'accounts.index' : 'accounts.deactive';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Account Saved Successfully.');
    }

    /**
     * Update an existing account record.
     */
    public function update(AccountRequest $request, Account $account): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : $account->is_active;

        $account->update($data);
        $redirectRoute = $account->is_active ? 'accounts.index' : 'accounts.deactive';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Account Updated Successfully.');
    }

    /**
     * Activate a deactivated account.
     */
    public function activate(Account $account): RedirectResponse
    {
        $account->update(['is_active' => true]);

        return redirect()
            ->route('accounts.deactive')
            ->with('success', 'Account Activated Successfully.');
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
