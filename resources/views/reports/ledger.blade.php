@extends('layout.master')

@section('title', 'Ledger Report')

@push('style')
<style>
    .lr-window {
        background-color: #d8e2ee;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .lr-filter-bar {
        background-color: #cfdbe8;
        border-bottom: 1px solid #94a3b8;
        padding: 8px 12px;
        font-size: 11px;
        color: #1e293b;
    }

    .lr-input,
    .lr-select {
        height: 24px;
        border: 1px solid #8fa3ba;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 11px;
        font-weight: 600;
        padding: 1px 6px;
        outline: none;
    }

    .lr-win-btn {
        background: linear-gradient(to bottom, #f8fafc, #dbe4ee);
        border: 1px solid #8fa3ba;
        border-radius: 2px;
        height: 28px;
        padding: 0 14px;
        font-size: 11px;
        font-weight: 600;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
    }

    .lr-win-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
    }

    .lr-sheet {
        background-color: #ffffff;
        border: 1px solid #64748b;
        margin: 12px auto;
        width: 100%;
        max-width: 1050px;
        padding: 20px 28px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .lr-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .lr-table thead th {
        background-color: #0b3d75;
        color: #ffffff;
        font-weight: 700;
        padding: 5px 8px;
        border: 1px solid #0b3d75;
        text-align: left;
    }

    .lr-table tbody td {
        padding: 4px 8px;
        border: 1px solid #94a3b8;
        color: #0f172a;
        font-weight: 500;
    }

    .lr-row-green {
        background-color: #4ade80;
    }

    .lr-row-white {
        background-color: #ffffff;
    }

    .lr-statusbar {
        background-color: #1e3a5f;
        color: #e2e8f0;
        font-size: 11px;
        padding: 3px 12px;
        display: flex;
        align-items: center;
        gap: 24px;
        border-top: 1px solid #0f172a;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm;
        }
        html, body,
        .main-wrapper,
        .page-wrapper,
        .page-content,
        .app-workspace-canvas,
        .lr-window {
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            border: none !important;
            box-shadow: none !important;
        }
        .aftab-fixed-header,
        .lr-filter-bar,
        .lr-statusbar,
        .no-print {
            display: none !important;
        }
        .lr-sheet {
            margin: 0 !important;
            padding: 8px 12px !important;
            border: none !important;
            box-shadow: none !important;
            max-width: 100% !important;
        }
    }
</style>
@endpush

@section('content')
<div class="lr-window"
     x-data="ledgerReport({
        accounts: @js($accounts),
        searchUrl: '{{ route('reports.ledger.search') }}',
        exitUrl: '{{ route('dashboard.index') }}',
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="flex-1">
        <!-- Top Filter Bar -->
        <div class="lr-filter-bar">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <!-- Left: Date & Invoice Type -->
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <label class="flex items-center gap-1 font-bold cursor-pointer">
                            <input type="checkbox" x-model="applyDate">
                            <span>Apply Date</span>
                        </label>
                        <span class="font-bold">From</span>
                        <input type="date" x-model="fromDate" :disabled="!applyDate" class="lr-input">
                        <span class="font-bold">To</span>
                        <input type="date" x-model="toDate" :disabled="!applyDate" class="lr-input">
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold">Select Invoice Type:</span>
                        <label class="flex items-center gap-1 cursor-pointer">
                            <input type="radio" x-model="invoicePreviewType" value="invoice">
                            <span>Invoice Preview</span>
                        </label>
                        <label class="flex items-center gap-1 cursor-pointer">
                            <input type="radio" x-model="invoicePreviewType" value="voucher">
                            <span>Voucher Preview</span>
                        </label>
                        <span class="font-bold ml-2">Enter Invoice / Voucher No. :</span>
                        <input type="text" x-model="invoiceNoFilter" class="lr-input w-24">
                        <span class="text-red-600 font-bold">*</span>
                    </div>
                </div>

                <!-- Middle: Customer Name / ID -->
                <div class="space-y-1.5 flex-1 min-w-[300px] max-w-[480px]">
                    <div class="flex items-center gap-6 border border-[#94a3b8] bg-[#e2e8f0] px-2 py-0.5">
                        <label class="flex items-center gap-1 font-bold cursor-pointer">
                            <input type="radio" x-model="searchBy" value="name">
                            <span>Customer Name</span>
                        </label>
                        <label class="flex items-center gap-1 font-bold cursor-pointer">
                            <input type="radio" x-model="searchBy" value="id">
                            <span>Customer ID</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="font-bold w-28 text-right">Select Customer:</label>
                        <div class="flex-1 min-w-0 relative" @click.outside="accountDropdownOpen=false">
                            <input type="text"
                                   x-model="accountSearch"
                                   @focus="accountDropdownOpen=true"
                                   @input="accountDropdownOpen=true; onAccountSearchInput()"
                                   @keydown.escape="accountDropdownOpen=false"
                                   class="lr-select w-full"
                                   placeholder="Search or select customer"
                                   autocomplete="off">
                            <button type="button" class="absolute inset-y-0 right-0 px-2 text-slate-500" style="border:0;background:transparent;"
                                    @click="accountDropdownOpen=!accountDropdownOpen" aria-label="Toggle customer list">
                                <i class="fas fa-chevron-down text-[10px]"></i>
                            </button>
                            <div x-show="accountDropdownOpen" x-transition class="absolute z-30 w-full bg-white border border-slate-400 max-h-56 overflow-auto shadow" style="display:none;">
                                <template x-if="filteredAccounts.length===0">
                                    <div class="px-2 py-2 text-[12px] text-slate-500">No matching customer.</div>
                                </template>
                                <template x-for="acc in filteredAccounts" :key="acc.id">
                                    <div class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                                         :class="String(selectedAccountId) === String(acc.id) ? 'bg-amber-50 font-semibold' : ''"
                                         @mousedown.prevent="selectAccount(acc)"
                                         x-text="(acc.name || acc.account_title) + (acc.city ? ' - ' + acc.city : '')"></div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="font-bold w-28 text-right">Select Customer ID:</label>
                        <select x-model="selectedAccountId" @change="syncAccountSearchFromId()" class="lr-select flex-1">
                            <option value="">-- Select ID --</option>
                            <template x-for="acc in accounts" :key="'id-' + acc.id">
                                <option :value="acc.id" x-text="acc.id + ' - ' + (acc.name || acc.account_title)"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <!-- Right: Title & Buttons -->
                <div class="flex flex-col items-end gap-2">
                    <div class="text-lg font-bold text-slate-700">Ledger Report</div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="searchLedger()" :disabled="loading" class="lr-win-btn">
                            <i class="fas fa-binoculars text-blue-700"></i>
                            <span x-text="loading ? 'Searching...' : 'Search'"></span>
                        </button>
                        <button type="button" @click="window.print()" x-show="account" class="lr-win-btn">
                            <i class="fas fa-print text-slate-700"></i>
                            <span>Print</span>
                        </button>
                        <a :href="exitUrl" class="lr-win-btn text-decoration-none">
                            <i class="fas fa-times-circle text-red-600"></i>
                            <span>Exit</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Error Banner -->
        <template x-if="errorMessage">
            <div class="max-w-5xl mx-auto mt-2 px-3 py-1.5 text-xs font-semibold bg-red-100 border border-red-400 text-red-700" x-text="errorMessage"></div>
        </template>

        <!-- Ledger Report Sheet -->
        <div class="lr-sheet" x-show="account">
            <!-- Header -->
            <div class="flex items-start justify-between gap-6 mb-4">
                <div class="w-1/2">
                    <div class="bg-[#0b3d75] text-white text-center py-2 px-4 text-2xl font-extrabold tracking-wide">
                        AFTAB TRADERS
                    </div>
                    <div class="text-center text-sm font-bold text-slate-700 mt-1">
                        Deals in Whole sales
                    </div>
                </div>

                <div class="w-5/12">
                    <div class="bg-[#0b3d75] text-white text-center py-1 px-3 text-sm font-bold mb-1.5">
                        Ledger Report
                    </div>
                    <table class="w-full text-[12px]">
                        <tr>
                            <td class="font-bold w-24 py-0.5">Issue Date:</td>
                            <td x-text="issueDate"></td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">User Name:</td>
                            <td class="uppercase" x-text="currentUserName"></td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">From:</td>
                            <td x-text="applyDate && fromDate ? fromDate : '---'"></td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">To:</td>
                            <td x-text="applyDate && toDate ? toDate : '---'"></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Account Info & Current Balance -->
            <div class="flex items-end justify-between mb-2 text-[13px]">
                <div class="space-y-0.5">
                    <div><span class="font-bold inline-block w-32">Account Code :</span> <span x-text="account?.id"></span></div>
                    <div><span class="font-bold inline-block w-32">Account Name :</span> <span class="uppercase font-semibold" x-text="account?.name || account?.account_title"></span></div>
                    <div><span class="font-bold inline-block w-32">City :</span> <span class="uppercase" x-text="account?.city || '-'"></span></div>
                </div>
                <div class="font-bold text-[14px] border-b-2 border-[#0b3d75] pb-0.5">
                    Current Balance: <span x-text="formatMoney(currentBalance, 0) + (currentBalance >= 0 ? ' Dr' : ' Cr')"></span>
                </div>
            </div>

            <!-- Ledger Table -->
            <table class="lr-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">Sr#</th>
                        <th class="w-28">Date</th>
                        <th>Description</th>
                        <th class="w-28 text-right">Debit</th>
                        <th class="w-28 text-right">Credit</th>
                        <th class="w-28 text-right">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-if="rows.length === 0">
                        <tr>
                            <td colspan="6" class="text-center py-4 text-slate-500">No ledger transactions found.</td>
                        </tr>
                    </template>
                    <template x-for="(row, idx) in rows" :key="idx">
                        <tr :class="idx % 2 === 0 ? 'lr-row-green' : 'lr-row-white'">
                            <td class="text-center font-bold" x-text="idx + 1"></td>
                            <td x-text="formatDate(row.date)"></td>
                            <td x-text="row.description"></td>
                            <td class="text-right" x-text="formatMoney(row.debit, 0)"></td>
                            <td class="text-right" x-text="formatMoney(row.credit, 0)"></td>
                            <td class="text-right font-bold" x-text="formatMoney(row.balance, 0)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function ledgerReport(config) {
    return {
        accounts: config.accounts || [],
        searchUrl: config.searchUrl,
        exitUrl: config.exitUrl,
        currentUserName: config.currentUserName,
        csrfToken: config.csrfToken,

        applyDate: false,
        fromDate: '{{ now()->format('Y-m-d') }}',
        toDate: '{{ now()->format('Y-m-d') }}',
        invoicePreviewType: 'invoice',
        invoiceNoFilter: '',
        searchBy: 'name',
        selectedAccountId: '',
        accountSearch: '',
        accountDropdownOpen: false,

        loading: false,
        errorMessage: '',
        account: null,
        rows: [],
        currentBalance: 0,
        issueDate: '{{ now()->format('d-F-Y h:i A') }}',

        formatMoney(val, decimals = 0) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            const dd = String(d.getDate()).padStart(2, '0');
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const yyyy = d.getFullYear();
            return `${dd}-${mm}-${yyyy}`;
        },

        get filteredAccounts() {
            const term = String(this.accountSearch || '').trim().toLowerCase();
            if (!term) return this.accounts;
            return this.accounts.filter(acc => {
                const name = String(acc.name || acc.account_title || '').toLowerCase();
                const city = String(acc.city || '').toLowerCase();
                const id = String(acc.id || '');
                return name.includes(term) || city.includes(term) || id.includes(term);
            });
        },
        selectAccount(acc) {
            this.selectedAccountId = acc ? String(acc.id) : '';
            this.accountSearch = acc ? ((acc.name || acc.account_title || '') + (acc.city ? ' - ' + acc.city : '')) : '';
            this.accountDropdownOpen = false;
        },
        onAccountSearchInput() {
            const term = String(this.accountSearch || '').trim().toLowerCase();
            const selected = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            const selectedLabel = selected ? ((selected.name || selected.account_title || '') + (selected.city ? ' - ' + selected.city : '')).toLowerCase() : '';
            if (!term) {
                this.selectedAccountId = '';
                return;
            }
            if (this.selectedAccountId && term !== selectedLabel) {
                this.selectedAccountId = '';
            }
        },
        syncAccountSearchFromId() {
            const selected = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            this.accountSearch = selected ? ((selected.name || selected.account_title || '') + (selected.city ? ' - ' + selected.city : '')) : '';
        },

        async searchLedger() {
            this.errorMessage = '';
            if (!this.selectedAccountId) {
                this.errorMessage = 'Please select a customer.';
                return;
            }
            this.loading = true;
            try {
                const res = await fetch(this.searchUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({
                        account_id: this.selectedAccountId,
                        apply_date: this.applyDate,
                        from_date: this.fromDate,
                        to_date: this.toDate
                    })
                });
                const data = await res.json();
                if (!res.ok) {
                    this.errorMessage = data.message || 'Failed to load ledger.';
                    return;
                }
                this.account = data.account;
                this.rows = data.rows || [];
                this.currentBalance = data.current_balance || 0;
            } catch (e) {
                this.errorMessage = 'Network error while loading ledger.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
