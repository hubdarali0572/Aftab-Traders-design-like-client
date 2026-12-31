@extends('layout.master')

@section('title', 'Day Book Report')

@push('style')
<style>
    .db-window {
        background-color: #d8e2ee;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .db-filter-bar {
        background-color: #cfdbe8;
        border-bottom: 1px solid #94a3b8;
        padding: 8px 16px;
        font-size: 11px;
        color: #1e293b;
    }

    .db-input,
    .db-select {
        height: 24px;
        border: 1px solid #8fa3ba;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 11px;
        font-weight: 600;
        padding: 1px 6px;
        outline: none;
    }

    .db-win-btn {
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

    .db-win-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
    }

    .db-sheet {
        background-color: #ffffff;
        border: 1px solid #64748b;
        margin: 12px auto;
        width: 100%;
        max-width: 1100px;
        padding: 20px 28px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .db-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .db-table thead th {
        background-color: #0b3d75;
        color: #ffffff;
        font-weight: 700;
        padding: 5px 8px;
        border: 1px solid #0b3d75;
        text-align: left;
    }

    .db-table tbody td {
        padding: 4px 8px;
        border: 1px solid #475569;
        color: #0f172a;
        font-weight: 500;
    }

    .db-table tfoot td {
        padding: 5px 8px;
        border: 1px solid #475569;
        background-color: #e2e8f0;
        color: #0f172a;
        font-weight: 700;
    }

    .db-row-green {
        background-color: #4ade80;
    }

    .db-row-white {
        background-color: #ffffff;
    }

    .db-statusbar {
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
        .db-window {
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
        .db-filter-bar,
        .db-statusbar,
        .no-print {
            display: none !important;
        }
        .db-sheet {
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
<div class="db-window"
     x-data="dayBookReport({
        searchUrl: '{{ route('reports.day-book.search') }}',
        exitUrl: '{{ route('dashboard.index', ['parent' => 'main-menu']) }}',
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="flex-1">
        <!-- Top Filter Bar -->
        <div class="db-filter-bar flex flex-wrap items-center justify-between gap-3">
            <!-- Left -->
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="font-bold">Select Invoice Type:</span>
                    <label class="flex items-center gap-1 cursor-pointer">
                        <input type="radio" x-model="invoiceType" value="invoice">
                        <span>Invoice Preview</span>
                    </label>
                    <label class="flex items-center gap-1 cursor-pointer">
                        <input type="radio" x-model="invoiceType" value="voucher">
                        <span>Voucher Preview</span>
                    </label>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-bold">Enter Invoice No. :</span>
                    <input type="number" min="1" x-model="invoiceNo" @keydown.enter.prevent="getReport()" class="db-input w-28">
                    <span class="text-red-600 font-bold">*</span>
                </div>
            </div>

            <!-- Middle -->
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <label class="font-bold w-20 text-right">Select Type:</label>
                    <select x-model="accountType" class="db-select w-56">
                        <option value="Customer">Customer</option>
                        <option value="All">All</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <label class="font-bold w-20 text-right">Select Date:</label>
                    <input type="date" x-model="reportDate" class="db-input w-36">
                </div>
            </div>

            <!-- Right -->
            <div class="flex items-center gap-3">
                <button type="button" @click="getReport()" :disabled="loading" class="db-win-btn">
                    <i class="fas fa-binoculars text-blue-700"></i>
                    <span x-text="loading ? 'Loading...' : 'Get Report'"></span>
                </button>
                <span class="text-lg font-bold text-slate-800">Day Book Report</span>
                <button type="button" @click="window.print()" x-show="searched" class="db-win-btn">
                    <i class="fas fa-print text-slate-700"></i>
                    <span>Print</span>
                </button>
                <a :href="exitUrl" class="db-win-btn text-decoration-none">
                    <i class="fas fa-times-circle text-red-600"></i>
                    <span>Exit</span>
                </a>
            </div>
        </div>

        <!-- Day Book Report Sheet -->
        <div class="db-sheet" x-show="searched">
            <!-- Common Report Header -->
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
                        Day Book Report
                    </div>
                    <table class="w-full text-[12px]">
                        <tr>
                            <td class="font-bold w-24 py-0.5">Date &amp; Time:</td>
                            <td>{{ business_now()->format('d-F-Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">User Name:</td>
                            <td class="uppercase" x-text="currentUserName"></td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">Report Date:</td>
                            <td x-text="formatDate(reportDate)"></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Table -->
            <table class="db-table mb-4">
                <thead>
                    <tr>
                        <th class="w-12 text-center">Sr#</th>
                        <th>Account Name</th>
                        <th>Description</th>
                        <th class="w-24 text-right">Debit</th>
                        <th class="w-24 text-right">Credit</th>
                        <th class="w-32 text-center">User Name</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-if="rows.length === 0">
                        <tr>
                            <td colspan="6" class="text-center py-4 text-slate-500">No transactions found for this date.</td>
                        </tr>
                    </template>
                    <template x-for="(row, idx) in rows" :key="idx">
                        <tr :class="idx % 2 === 0 ? 'db-row-green' : 'db-row-white'">
                            <td class="text-center font-bold" x-text="idx + 1"></td>
                            <td class="uppercase font-semibold" x-text="row.account_name"></td>
                            <td x-text="row.description"></td>
                            <td class="text-right" x-text="formatMoney(row.debit)"></td>
                            <td class="text-right" x-text="formatMoney(row.credit)"></td>
                            <td class="text-center uppercase" x-text="row.user_name"></td>
                        </tr>
                    </template>
                </tbody>
                <tfoot x-show="rows.length > 0">
                    <tr>
                        <td colspan="3" class="text-right uppercase">Total</td>
                        <td class="text-right" x-text="formatMoney(totalDebit)"></td>
                        <td class="text-right" x-text="formatMoney(totalCredit)"></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Footer Contact -->
            <div class="text-[12px] text-slate-700 space-y-0.5">
                <div>Phone: 042-37376005, 37635891</div>
                <div>Mobile: 0300-9454729</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function dayBookReport(config) {
    return {
        searchUrl: config.searchUrl,
        exitUrl: config.exitUrl,
        currentUserName: config.currentUserName,
        csrfToken: config.csrfToken,

        invoiceType: 'invoice',
        invoiceNo: '',
        accountType: 'Customer',
        reportDate: '{{ business_now()->format('Y-m-d') }}',

        loading: false,
        searched: false,
        rows: [],

        get totalDebit() {
            return this.rows.reduce((sum, row) => sum + (Number(row.debit) || 0), 0);
        },

        get totalCredit() {
            return this.rows.reduce((sum, row) => sum + (Number(row.credit) || 0), 0);
        },

        formatMoney(val) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Karachi', day: '2-digit', month: 'short', year: 'numeric'
            }).formatToParts(new Date(dateStr));
            const get = type => parts.find(p => p.type === type)?.value || '';
            return `${get('day')}-${get('month')}-${get('year')}`;
        },

        async getReport() {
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
                        date: this.reportDate,
                        account_type: this.accountType,
                        invoice_type: this.invoiceType,
                        invoice_no: this.invoiceNo ? Number(this.invoiceNo) : null
                    })
                });
                const data = await res.json();
                this.rows = data.rows || [];
                this.searched = true;
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
