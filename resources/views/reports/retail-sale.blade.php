@extends('layout.master')

@section('title', 'Retail Sale Report')

@push('style')
<style>
    .rsr-window {
        background-color: #d8e2ee;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .rsr-filter-bar {
        background-color: #cfdbe8;
        border-bottom: 1px solid #94a3b8;
        padding: 8px 16px;
        font-size: 12px;
        color: #1e293b;
    }

    .rsr-input {
        height: 24px;
        border: 1px solid #8fa3ba;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 12px;
        font-weight: 600;
        padding: 1px 6px;
        outline: none;
    }

    .rsr-win-btn {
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

    .rsr-win-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
    }

    .rsr-sheet {
        background-color: #ffffff;
        border: 1px solid #64748b;
        margin: 12px auto;
        width: 100%;
        max-width: 1100px;
        padding: 20px 28px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .rsr-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .rsr-table thead th {
        background-color: #0b3d75;
        color: #ffffff;
        font-weight: 700;
        padding: 5px 8px;
        border: 1px solid #0b3d75;
        text-align: left;
    }

    .rsr-table tbody td,
    .rsr-table tfoot td {
        padding: 4px 8px;
        border: 1px solid #475569;
        color: #0f172a;
        font-weight: 500;
    }

    .rsr-row-green {
        background-color: #4ade80;
    }

    .rsr-row-white {
        background-color: #ffffff;
    }

    .rsr-statusbar {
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
        .rsr-window {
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
        .rsr-filter-bar,
        .rsr-statusbar,
        .no-print {
            display: none !important;
        }
        .rsr-sheet {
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
<div class="rsr-window"
     x-data="retailSaleReport({
        searchUrl: '{{ route('reports.retail-sale.search') }}',
        exitUrl: '{{ route('dashboard.index') }}',
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="flex-1">
        <!-- Top Filter Bar -->
        <div class="rsr-filter-bar flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-lg font-bold text-slate-800 mr-2">Retail Sale Report</span>

                <label class="flex items-center gap-1 font-bold cursor-pointer">
                    <input type="checkbox" x-model="applyDate">
                    <span>Apply Date</span>
                </label>

                <div class="flex items-center gap-1.5">
                    <span class="font-bold">From:</span>
                    <input type="date" x-model="fromDate" :disabled="!applyDate" class="rsr-input">
                </div>

                <div class="flex items-center gap-1.5">
                    <span class="font-bold">To:</span>
                    <input type="date" x-model="toDate" :disabled="!applyDate" class="rsr-input">
                </div>

                <div class="flex items-center gap-1.5">
                    <span class="font-bold">Search:</span>
                    <input type="text" x-model="search" @keydown.enter.prevent="getReport()" placeholder="Inv # or Customer" class="rsr-input w-44 font-normal">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" @click="getReport()" :disabled="loading" class="rsr-win-btn">
                    <i class="fas fa-binoculars text-blue-700"></i>
                    <span x-text="loading ? 'Loading...' : 'Get Report'"></span>
                </button>
                <button type="button" @click="window.print()" x-show="searched" class="rsr-win-btn">
                    <i class="fas fa-print text-slate-700"></i>
                    <span>Print</span>
                </button>
                <a :href="exitUrl" class="rsr-win-btn text-decoration-none">
                    <i class="fas fa-times-circle text-red-600"></i>
                    <span>Exit</span>
                </a>
            </div>
        </div>

        <!-- Retail Sale Report Sheet -->
        <div class="rsr-sheet" x-show="searched">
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
                        Retail Sale Report
                    </div>
                    <table class="w-full text-[12px]">
                        <tr>
                            <td class="font-bold w-24 py-0.5">Issue Date:</td>
                            <td>{{ now()->format('d-F-Y h:i A') }}</td>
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

            <!-- Table -->
            <table class="rsr-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">Sr#</th>
                        <th class="w-16 text-center">Inv #</th>
                        <th class="w-28">Date</th>
                        <th>Customer Name</th>
                        <th class="w-16 text-right">CTNs</th>
                        <th class="w-16 text-right">PCs</th>
                        <th class="w-28 text-right">Total Amount</th>
                        <th class="w-24 text-right">Other Exp.</th>
                        <th class="w-24 text-right">Adj. Amount</th>
                        <th class="w-28 text-right">Net Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-if="rows.length === 0">
                        <tr>
                            <td colspan="10" class="text-center py-4 text-slate-500">No retail sale invoices found.</td>
                        </tr>
                    </template>
                    <template x-for="(row, idx) in rows" :key="row.id">
                        <tr :class="idx % 2 === 0 ? 'rsr-row-green' : 'rsr-row-white'">
                            <td class="text-center font-bold" x-text="idx + 1"></td>
                            <td class="text-center font-bold" x-text="row.id"></td>
                            <td x-text="formatDate(row.created_at)"></td>
                            <td class="uppercase font-semibold" x-text="row.customer_name"></td>
                            <td class="text-right" x-text="Number(row.total_ctns || 0)"></td>
                            <td class="text-right" x-text="Number(row.total_pcs || 0)"></td>
                            <td class="text-right" x-text="formatMoney(row.total_amount)"></td>
                            <td class="text-right" x-text="formatMoney(row.other_expenses)"></td>
                            <td class="text-right" x-text="formatMoney(row.adj_amount)"></td>
                            <td class="text-right font-bold" x-text="formatMoney(row.net_amount)"></td>
                        </tr>
                    </template>
                </tbody>
                <tfoot x-show="rows.length > 0">
                    <tr class="bg-[#e2e8f0] font-bold">
                        <td colspan="9" class="text-right">Grand Total:</td>
                        <td class="text-right" x-text="formatMoney(grandNetTotal)"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function retailSaleReport(config) {
    return {
        searchUrl: config.searchUrl,
        exitUrl: config.exitUrl,
        currentUserName: config.currentUserName,
        csrfToken: config.csrfToken,

        applyDate: false,
        fromDate: '{{ now()->format('Y-m-d') }}',
        toDate: '{{ now()->format('Y-m-d') }}',
        search: '',

        loading: false,
        searched: false,
        rows: [],

        get grandNetTotal() {
            return this.rows.reduce((sum, r) => sum + Number(r.net_amount || 0), 0);
        },

        formatMoney(val) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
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
                        apply_date: this.applyDate,
                        from_date: this.fromDate,
                        to_date: this.toDate,
                        search: this.search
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
