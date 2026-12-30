@extends('layout.master')

@section('title', 'CBM Report')

@push('style')
<style>
    .cbm-window {
        background-color: #d8e2ee;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .cbm-filter-bar {
        background-color: #cfdbe8;
        border-bottom: 1px solid #94a3b8;
        padding: 8px 16px;
        font-size: 12px;
        color: #1e293b;
    }

    .cbm-input {
        height: 24px;
        border: 1px solid #8fa3ba;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 12px;
        font-weight: 600;
        padding: 1px 6px;
        outline: none;
    }

    .cbm-win-btn {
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

    .cbm-win-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
    }

    .cbm-sheet {
        background-color: #ffffff;
        border: 1px solid #64748b;
        margin: 12px auto;
        width: 100%;
        max-width: 1100px;
        padding: 20px 28px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .cbm-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .cbm-table thead th {
        background-color: #0b3d75;
        color: #ffffff;
        font-weight: 700;
        padding: 5px 8px;
        border: 1px solid #0b3d75;
        text-align: left;
        white-space: nowrap;
        vertical-align: middle;
    }

    .cbm-table tbody td {
        padding: 4px 8px;
        border: 1px solid #475569;
        color: #0f172a;
        font-weight: 500;
        white-space: nowrap;
        vertical-align: middle;
    }

    .cbm-row-green {
        background-color: #4ade80;
    }

    .cbm-row-white {
        background-color: #ffffff;
    }

    .cbm-statusbar {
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
        .cbm-window {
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
        .cbm-filter-bar,
        .cbm-statusbar,
        .no-print {
            display: none !important;
        }
        .cbm-sheet {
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
<div class="cbm-window"
     x-data="cbmReport({
        searchUrl: '{{ route('reports.cbm.search') }}',
        exitUrl: '{{ route('dashboard.index', ['parent' => 'definitions']) }}',
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="flex-1">
        <!-- Top Filter Bar -->
        <div class="cbm-filter-bar flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-lg font-bold text-slate-800 mr-2">CBM Report</span>

                <div class="flex items-center gap-1.5">
                    <label class="font-bold">Search:</label>
                    <input type="text" x-model="search" @keydown.enter.prevent="getReport()" class="cbm-input w-52">
                </div>

                <div class="flex items-center gap-1.5">
                    <label class="font-bold">CBM Rate:</label>
                    <input type="number" step="0.01" x-model="cbmRate" @keydown.enter.prevent="getReport()" class="cbm-input w-24">
                </div>

                <div class="flex items-center gap-1.5">
                    <label class="font-bold">Currency Rate:</label>
                    <input type="number" step="0.01" x-model="currencyRate" @keydown.enter.prevent="getReport()" class="cbm-input w-24">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" @click="getReport()" :disabled="loading" class="cbm-win-btn">
                    <i class="fas fa-binoculars text-blue-700"></i>
                    <span x-text="loading ? 'Loading...' : 'Get Report'"></span>
                </button>
                <button type="button" @click="window.print()" x-show="searched" class="cbm-win-btn">
                    <i class="fas fa-print text-slate-700"></i>
                    <span>Print</span>
                </button>
                <a :href="exitUrl" class="cbm-win-btn text-decoration-none">
                    <i class="fas fa-times-circle text-red-600"></i>
                    <span>Exit</span>
                </a>
            </div>
        </div>

        <!-- CBM Report Sheet -->
        <div class="cbm-sheet" x-show="searched">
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
                        CBM Report
                    </div>
                    <table class="w-full text-[12px]">
                        <tr>
                            <td class="font-bold w-28 py-0.5">Date &amp; Time:</td>
                            <td>{{ business_now()->format('d-F-Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">User Name:</td>
                            <td class="uppercase" x-text="currentUserName"></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Table -->
            <table class="cbm-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">Sr#</th>
                        <th>Product Name</th>
                        <th class="w-24 text-right">CTN</th>
                        <th class="w-16 text-right">PCS</th>
                        <th class="w-16 text-right">KG</th>
                        <th class="w-20 text-right">Rate</th>
                        <th class="w-24 text-right">Total(CTN)</th>
                        <th class="w-28 text-right">KG (CTN)</th>
                        <th class="w-28 text-right">Total KG</th>
                        <th class="w-24 text-right">Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-if="rows.length === 0">
                        <tr>
                            <td colspan="10" class="text-center py-4 text-slate-500">No products found.</td>
                        </tr>
                    </template>
                    <template x-for="(row, idx) in rows" :key="row.id">
                        <tr :class="idx % 2 === 0 ? 'cbm-row-green' : 'cbm-row-white'">
                            <td class="text-center font-bold" x-text="idx + 1"></td>
                            <td class="font-semibold" x-text="row.name"></td>
                            <td class="text-right font-bold" x-text="formatQty(row.total_cartons)"></td>
                            <td class="text-right" x-text="formatQty(row.pcs)"></td>
                            <td class="text-right" x-text="formatQty(row.kg)"></td>
                            <td class="text-right" x-text="formatMoney(row.rate_kg)"></td>
                            <td class="text-right" x-text="formatMoney(row.total)"></td>
                            <td class="text-right font-bold" x-text="formatMoney(row.kg_per_ctn)"></td>
                            <td class="text-right font-bold" x-text="formatMoney(row.total_kg_amount)"></td>
                            <td class="text-right" x-text="formatMoney((Number(currencyRate || 0) * Number(row.product_rate || 0)) + Number(row.rate_per_piece || 0))"></td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <!-- Footer Totals (same row) -->
            <div class="mt-4 grid grid-cols-3 gap-6 text-[12px] items-start">
                <div class="space-y-1 text-slate-700">
                    <div><span class="font-bold">Phone:</span> 042-37376005, 37635891</div>
                    <div><span class="font-bold">Mobile:</span> 0300-9454729</div>
                    <div><span class="font-bold">Email:</span> danishaftab2930@gmail.com</div>
                    <div class="pt-8">
                        <div class="w-40 border-t border-slate-800 text-center text-[11px] font-bold pt-1">
                            Signature
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-start gap-3">
                        <span class="font-bold text-slate-800 min-w-[125px]">Total KG (CTN)</span>
                        <span class="font-semibold text-slate-900" x-text="formatMoney(summary.total_kg_ctn)"></span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="font-bold text-slate-800 min-w-[125px]">Total Qty in Shop</span>
                        <span class="font-semibold text-slate-900" x-text="formatQty(summary.total_qty_shop)"></span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="font-bold text-slate-800 min-w-[125px]">Total Amount (Shop)</span>
                        <span class="font-semibold text-slate-900" x-text="formatMoney(summary.total_amount_shop)"></span>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-start justify-between gap-4">
                        <span class="font-bold text-slate-800">Total CTN</span>
                        <span class="font-semibold text-slate-900 text-right" x-text="formatQty(summary.total_ctn)"></span>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <span class="font-bold text-slate-800">Total Amount</span>
                        <span class="font-semibold text-slate-900 text-right" x-text="formatMoney(summary.total_amount)"></span>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <span class="font-bold text-slate-800">Grand Total</span>
                        <span class="font-semibold text-slate-900 text-right" x-text="formatMoney(summary.grand_total_cbm)"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function cbmReport(config) {
    return {
        searchUrl: config.searchUrl,
        exitUrl: config.exitUrl,
        currentUserName: config.currentUserName,
        csrfToken: config.csrfToken,

        search: '',
        cbmRate: '',
        currencyRate: '',

        loading: false,
        searched: false,
        rows: [],
        summary: {
            total_ctn: 0,
            total_amount: 0,
            total_kg_ctn: 0,
            grand_total_cbm: 0,
            total_qty_shop: 0,
            total_amount_shop: 0,
        },

        formatMoney(val) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        formatQty(val) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            });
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
                        search: this.search,
                        cbm_rate: this.cbmRate || 0,
                        currency_rate: this.currencyRate || 1
                    })
                });
                const data = await res.json();
                this.rows = data.rows || [];
                this.summary = Object.assign({
                    total_ctn: 0,
                    total_amount: 0,
                    total_kg_ctn: 0,
                    grand_total_cbm: 0,
                    total_qty_shop: 0,
                    total_amount_shop: 0,
                }, data.summary || {});
                this.searched = true;
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
