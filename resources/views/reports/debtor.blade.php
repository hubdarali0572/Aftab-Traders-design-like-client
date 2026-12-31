@extends('layout.master')

@section('title', 'Debtor Report')

@push('style')
<style>
    .dr-window {
        background-color: #d8e2ee;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dr-filter-bar {
        background-color: #cfdbe8;
        border-bottom: 1px solid #94a3b8;
        padding: 8px 16px;
        font-size: 12px;
        color: #1e293b;
    }

    .dr-select {
        height: 26px;
        border: 1px solid #8fa3ba;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 12px;
        font-weight: 600;
        padding: 2px 8px;
        outline: none;
    }

    .dr-win-btn {
        background: linear-gradient(to bottom, #f8fafc, #dbe4ee);
        border: 1px solid #8fa3ba;
        border-radius: 2px;
        height: 28px;
        padding: 0 16px;
        font-size: 11px;
        font-weight: 600;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
    }

    .dr-win-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
    }

    .dr-sheet {
        background-color: #ffffff;
        border: 1px solid #64748b;
        margin: 12px auto;
        width: 100%;
        max-width: 1100px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .dr-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .dr-table thead th {
        background-color: #0b3d75;
        color: #ffffff;
        font-weight: 700;
        padding: 5px 8px;
        border: 1px solid #0b3d75;
        text-align: left;
    }

    .dr-table tbody td {
        padding: 4px 8px;
        border: 1px solid #475569;
        color: #0f172a;
        font-weight: 600;
    }

    .dr-table tfoot td {
        padding: 5px 8px;
        border: 1px solid #475569;
        background-color: #e2e8f0;
        color: #0f172a;
        font-weight: 700;
    }

    .dr-row-green {
        background-color: #4ade80;
    }

    .dr-row-white {
        background-color: #ffffff;
    }

    .dr-row-pink {
        background-color: #fb7185;
    }

    .dr-statusbar {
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
        .dr-window {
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
        .dr-filter-bar,
        .dr-statusbar,
        .no-print {
            display: none !important;
        }
        .dr-sheet {
            margin: 0 !important;
            border: none !important;
            box-shadow: none !important;
            max-width: 100% !important;
        }
    }
</style>
@endpush

@section('content')
<div class="dr-window"
     x-data="debtorReport({
        searchUrl: '{{ route('reports.debtor.search') }}',
        exitUrl: '{{ route('dashboard.index', ['parent' => 'main-menu']) }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="flex-1">
        <!-- Top Filter Bar -->
        <div class="dr-filter-bar flex flex-wrap items-center justify-between gap-3">
            <div class="w-32 hidden md:block"></div>

            <div class="flex items-center gap-3">
                <label class="font-bold text-[12px]">Select Customer:</label>
                <select x-model="filter" class="dr-select w-48">
                    <option value="Local">Local</option>
                    <option value="OutStation">OutStation</option>
                    <option value="Both">Both</option>
                </select>
                <button type="button" @click="search()" :disabled="loading" class="dr-win-btn">
                    <i class="fas fa-binoculars text-blue-700"></i>
                    <span x-text="loading ? 'Searching...' : 'Search'"></span>
                </button>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-lg font-bold text-slate-800">Debtor Report</span>
                <button type="button" @click="window.print()" x-show="searched" class="dr-win-btn">
                    <i class="fas fa-print text-slate-700"></i>
                    <span>Print</span>
                </button>
                <a :href="exitUrl" class="dr-win-btn text-decoration-none">
                    <i class="fas fa-times-circle text-red-600"></i>
                    <span>Exit</span>
                </a>
            </div>
        </div>

        <!-- Debtor Report Table -->
        <div class="dr-sheet p-5" x-show="searched">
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
                        Debtor Report
                    </div>
                    <table class="w-full text-[12px]">
                        <tr>
                            <td class="font-bold w-24 py-0.5">Date &amp; Time:</td>
                            <td>{{ business_now()->format('d-F-Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">User Name:</td>
                            <td class="uppercase">{{ auth()->user()->name ?? 'USER' }}</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">Customer:</td>
                            <td x-text="filter"></td>
                        </tr>
                    </table>
                </div>
            </div>

            <table class="dr-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">ID</th>
                        <th>Customer Name</th>
                        <th class="w-40">City</th>
                        <th class="w-32 text-right">Balance</th>
                        <th class="w-32 text-right">Last Payment</th>
                        <th class="w-28 text-center">Last Date</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-if="rows.length === 0">
                        <tr>
                            <td colspan="6" class="text-center py-4 text-slate-500">No customers found for this filter.</td>
                        </tr>
                    </template>
                    <template x-for="(row, idx) in rows" :key="row.id">
                        <tr :class="rowClass(row, idx)">
                            <td class="text-center font-bold" x-text="row.id"></td>
                            <td class="uppercase" x-text="row.name"></td>
                            <td class="uppercase" x-text="row.city"></td>
                            <td class="text-right" x-text="formatMoney(row.balance)"></td>
                            <td class="text-right" x-text="row.last_payment !== null ? formatMoney(row.last_payment) : ''"></td>
                            <td class="text-center" x-text="row.last_date ? formatDate(row.last_date) : ''"></td>
                        </tr>
                    </template>
                </tbody>
                <tfoot x-show="rows.length > 0">
                    <tr>
                        <td colspan="3" class="text-right uppercase">Total</td>
                        <td class="text-right" x-text="formatMoney(totalBalance)"></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Bottom MDI Status Bar -->
    <div class="dr-statusbar">
        <span>Date: <strong>{{ business_now()->format('l, F d, Y') }}</strong></span>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function debtorReport(config) {
    return {
        searchUrl: config.searchUrl,
        exitUrl: config.exitUrl,
        csrfToken: config.csrfToken,

        filter: 'Local',
        loading: false,
        searched: false,
        rows: [],

        get totalBalance() {
            return this.rows.reduce((sum, row) => sum + (Number(row.balance) || 0), 0);
        },

        rowClass(row, idx) {
            if (Number(row.balance) <= 0 && row.last_payment !== null) {
                return 'dr-row-pink';
            }
            return idx % 2 === 0 ? 'dr-row-green' : 'dr-row-white';
        },

        formatMoney(val) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
        },

        formatDate(dateStr) {
            if (!dateStr) return '';
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Karachi', day: '2-digit', month: '2-digit', year: 'numeric'
            }).formatToParts(new Date(dateStr));
            const get = type => parts.find(p => p.type === type)?.value || '';
            return `${get('day')}-${get('month')}-${get('year')}`;
        },

        async search() {
            this.loading = true;
            try {
                const res = await fetch(this.searchUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({ filter: this.filter })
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
