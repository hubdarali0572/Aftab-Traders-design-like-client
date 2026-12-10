@extends('layout.master')

@section('title', 'Purchase History')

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

    .rsr-select-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .rsr-select-wrap .rsr-input {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 24px;
        cursor: pointer;
    }

    .rsr-select-arrow {
        position: absolute;
        right: 7px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10px;
        color: #1e293b;
        pointer-events: none;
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

    .rsr-group-row {
        background-color: #dbeafe;
        cursor: pointer;
        user-select: none;
    }

    .rsr-group-row:hover {
        background-color: #bfdbfe;
    }

    .rsr-group-row td {
        font-weight: 700;
        border-color: #0b3d75;
    }

    .rsr-invoice-row {
        background-color: #f8fafc;
    }

    .rsr-invoice-row:hover {
        background-color: #eff6ff;
    }

    .rsr-detail-row {
        background-color: #ffffff;
    }

    .rsr-detail-row td {
        font-size: 11px;
        color: #334155;
    }

    .rsr-plus {
        width: 18px;
        height: 18px;
        border: 1px solid #1d4ed8;
        background: #ffffff;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 800;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
    }

    .rsr-plus:hover {
        background: #dbeafe;
    }

    .rsr-tree-cell {
        text-align: left;
        white-space: nowrap;
    }

    .rsr-tree-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .rsr-tree-invoice {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding-left: 24px;
    }

    .rsr-tree-elbow {
        display: inline-block;
        width: 10px;
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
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
        .rsr-group-row {
            background: #e2e8f0 !important;
        }
        .rsr-invoice-row {
            background: #ffffff !important;
        }
    }
</style>
@endpush

@section('content')
<div class="rsr-window"
     x-data="purchaseHistoryReport({
        searchUrl: '{{ route('reports.purchase-history.search') }}',
        invoiceShowUrl: '{{ route('reports.purchase-history.invoice', ['purchaseProduct' => '__ID__']) }}',
        exitUrl: '{{ route('dashboard.index') }}',
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        csrfToken: '{{ csrf_token() }}',
        businessTimezone: '{{ config('app.business_timezone', 'Asia/Karachi') }}'
     })">

    <div class="flex-1">
        <!-- Top Filter Bar -->
        <div class="rsr-filter-bar flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-lg font-bold text-slate-800 mr-2">Purchase History</span>

                <div class="flex items-center gap-1.5">
                    <span class="font-bold">From:</span>
                    <input type="date" x-model="fromDate" class="rsr-input">
                </div>

                <div class="flex items-center gap-1.5">
                    <span class="font-bold">To:</span>
                    <input type="date" x-model="toDate" class="rsr-input">
                </div>

                <div class="flex items-center gap-1.5">
                    <span class="font-bold">Enter Purchase No:</span>
                    <input type="number" min="1" x-model="invoiceNo" @keydown.enter.prevent="getReport()" class="rsr-input w-28">
                </div>

                <div class="flex items-center gap-1.5">
                    <span class="font-bold">Select Report:</span>
                    <div class="rsr-select-wrap">
                        <select x-model="reportType" class="rsr-input">
                            <option value="purchase">Purchase History</option>
                            <option value="invoice">Invoice Detail</option>
                        </select>
                        <i class="fas fa-caret-down rsr-select-arrow"></i>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" @click="getReport()" :disabled="loading" class="rsr-win-btn">
                    <i class="fas fa-binoculars text-blue-700"></i>
                    <span x-text="loading ? 'Loading...' : 'Get Report'"></span>
                </button>
                <button type="button" @click="printReport()" x-show="searched && rows.length > 0" class="rsr-win-btn">
                    <i class="fas fa-print text-slate-700"></i>
                    <span>Print</span>
                </button>
                <a :href="exitUrl" class="rsr-win-btn text-decoration-none">
                    <i class="fas fa-times-circle text-red-600"></i>
                    <span>Exit</span>
                </a>
            </div>
        </div>

        <!-- Error Banner -->
        <template x-if="errorMessage">
            <div class="mx-4 mt-2 px-3 py-1.5 text-xs font-semibold bg-red-100 border border-red-400 text-red-700" x-text="errorMessage"></div>
        </template>

        <!-- Purchase History Sheet -->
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
                        <span x-text="reportType === 'invoice' ? 'Purchase Invoice Detail' : 'Purchase History'"></span>
                    </div>
                    <table class="w-full text-[12px]">
                        <tr>
                            <td class="font-bold w-24 py-0.5">Issue Date:</td>
                            <td>{{ now(config('app.business_timezone', 'Asia/Karachi'))->format('d-F-Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">User Name:</td>
                            <td class="uppercase" x-text="currentUserName"></td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">From:</td>
                            <td x-text="fromDate ? formatDate(fromDate) : '---'"></td>
                        </tr>
                        <tr>
                            <td class="font-bold py-0.5">To:</td>
                            <td x-text="toDate ? formatDate(toDate) : '---'"></td>
                        </tr>
                        <tr x-show="invoiceNo !== ''">
                            <td class="font-bold py-0.5">Purchase No:</td>
                            <td x-text="invoiceNo"></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Table -->
            <table class="rsr-table">
                <thead>
                    <tr>
                        <th class="text-left" style="width: 14%;">Purchase #</th>
                        <th>Product Name</th>
                        <th style="width: 12%;">Colour</th>
                        <th class="w-20 text-center">Location</th>
                        <th class="w-14 text-center">Unit</th>
                        <th class="w-20 text-right">Prev. Qty</th>
                        <th class="w-20 text-right">Added Qty</th>
                        <th class="w-20 text-right">Total Qty</th>
                        <th class="w-20 text-right">Current Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-if="searched && rows.length === 0">
                        <tr>
                            <td colspan="9" class="text-center py-4 text-slate-500">No purchase records found.</td>
                        </tr>
                    </template>
                                        <template x-for="entry in displayRows" :key="entry.key">
                        <tr :class="entry.kind === 'group' ? 'rsr-group-row' : (entry.kind === 'purchase' ? 'rsr-invoice-row' : 'rsr-detail-row')"
                            @click="entry.kind === 'group' && toggleGroup(entry.dateKey)">
                            <td class="rsr-tree-cell">
                                <template x-if="entry.kind === 'group'">
                                    <span class="rsr-tree-group">
                                        <button type="button" class="rsr-plus"
                                                @click.stop="toggleGroup(entry.dateKey)"
                                                x-text="isExpanded(entry.dateKey) ? '−' : '+'"></button>
                                        <span x-text="formatDate(entry.date)"></span>
                                    </span>
                                </template>
                                <template x-if="entry.kind === 'purchase'">
                                    <span class="rsr-tree-invoice">
                                        <span class="rsr-tree-elbow">└</span>
                                        <span class="font-bold" x-text="'#' + entry.row.id"></span>
                                    </span>
                                </template>
                                <template x-if="entry.kind === 'line'">
                                    <span style="padding-left:42px; color:#64748b; font-size:11px;" x-text="''"></span>
                                </template>
                            </td>
                            <td class="uppercase font-semibold" x-text="entry.kind === 'group' ? (entry.countLabel) : (entry.kind === 'purchase' ? (entry.row.product || '-') : '')"></td>
                            <td x-text="entry.kind === 'purchase' ? (entry.row.colour || '-') : ''"></td>
                            <td class="text-center" x-text="entry.kind === 'line' ? (entry.line.location === 'Godown' ? 'Godown (Cartons)' : 'Shop (PCS)') : ''"></td>
                            <td class="text-center font-semibold" x-text="entry.kind === 'line' ? (entry.line.unit || '-') : ''"></td>
                            <td class="text-right" x-text="entry.kind === 'line' ? (formatQty(entry.line.previous_qty) + (entry.line.previous_qty === null || entry.line.previous_qty === undefined || entry.line.previous_qty === '' ? '' : ' ' + (entry.line.unit || ''))) : ''"></td>
                            <td class="text-right font-semibold" x-text="entry.kind === 'line' ? (formatQty(entry.line.added_qty) + ' ' + (entry.line.unit || '')) : (entry.kind === 'purchase' ? (formatQty(Number(entry.row.ctns||0)) + ' Cartons / ' + formatQty(Number(entry.row.pcs||0)) + ' PCS') : (entry.kind === 'group' ? (formatQty(entry.total_ctns) + ' Cartons / ' + formatQty(entry.total_pcs) + ' PCS') : ''))"></td>
                            <td class="text-right" x-text="entry.kind === 'line' ? (formatQty(entry.line.total_qty) + (entry.line.total_qty === null || entry.line.total_qty === undefined || entry.line.total_qty === '' ? '' : ' ' + (entry.line.unit || ''))) : ''"></td>
                            <td class="text-right font-bold" x-text="entry.kind === 'line' ? (formatQty(entry.line.current_qty) + (entry.line.current_qty === null || entry.line.current_qty === undefined || entry.line.current_qty === '' ? '' : ' ' + (entry.line.unit || ''))) : ''"></td>
                        </tr>
                    </template>
</tbody>
                <tfoot x-show="rows.length > 0">
                    <tr class="bg-[#e2e8f0] font-bold">
                        <td colspan="5" class="text-right">Grand Total (Added Qty):</td>
                        <td class="text-right"></td>
                        <td class="text-right" x-text="formatQty(grandTotals.total_added)"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    <tr class="bg-[#f8fafc] font-semibold text-[11px]">
                        <td colspan="9" class="text-left text-slate-600">
                            Godown (Cartons) Added: <span class="font-bold text-slate-900" x-text="formatQty(grandTotals.total_ctns)"></span>
                            &nbsp; | &nbsp;
                            Shop (PCS) Added: <span class="font-bold text-slate-900" x-text="formatQty(grandTotals.total_pcs)"></span>
                        </td>
                    </tr>
                </tfoot>
            </table>

            <div class="text-[12px] text-slate-700 mt-3 space-y-0.5">
                <div>Phone: 042-37376005, 37635891</div>
                <div>Mobile: 0300-9454729</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function purchaseHistoryReport(config) {
    return {
        searchUrl: config.searchUrl,
        invoiceShowUrl: config.invoiceShowUrl,
        exitUrl: config.exitUrl,
        currentUserName: config.currentUserName,
        csrfToken: config.csrfToken,
        businessTimezone: config.businessTimezone,

        fromDate: '{{ now(config('app.business_timezone', 'Asia/Karachi'))->format('Y-m-d') }}',
        toDate: '{{ now(config('app.business_timezone', 'Asia/Karachi'))->format('Y-m-d') }}',
        invoiceNo: '',
        reportType: 'purchase',

        loading: false,
        searched: false,
        errorMessage: '',
        rows: [],
        expanded: {},

        get groupedRows() {
            const groups = new Map();

            this.rows.forEach(row => {
                const dateKey = this.localDateKey(row.created_at);
                const group = groups.get(dateKey) || {
                    key: dateKey,
                    date: row.created_at,
                    rows: [],
                    total_ctns: 0,
                    total_pcs: 0,
                    total_amount: 0,
                    other_expenses: 0,
                    adj_amount: 0,
                    net_amount: 0,
                };

                group.rows.push(row);
                group.total_ctns += Number(row.ctns || 0);
                group.total_pcs += Number(row.pcs || 0);
                group.total_added += Number(row.ctns || 0) + Number(row.pcs || 0);

                groups.set(dateKey, group);
            });

            return Array.from(groups.values());
        },

        get displayRows() {
            const entries = [];

            this.groupedRows.forEach(group => {
                entries.push({
                    kind: 'group',
                    key: 'group-' + group.key,
                    dateKey: group.key,
                    date: group.date,
                    countLabel: group.rows.length + (group.rows.length === 1 ? ' Purchase' : ' Purchases'),
                    total_ctns: group.total_ctns,
                    total_pcs: group.total_pcs,
                    total_added: group.total_added,
                });

                if (this.isExpanded(group.key)) {
                    group.rows.forEach(row => {
                        entries.push({
                            kind: 'purchase',
                            key: 'purchase-' + row.id,
                            dateKey: group.key,
                            row: row,
                        });
                        (row.lines || []).forEach((line, idx) => {
                            entries.push({
                                kind: 'line',
                                key: 'line-' + row.id + '-' + idx,
                                dateKey: group.key,
                                row: row,
                                line: line,
                            });
                        });
                    });
                }
            });

            return entries;
        },

        get grandTotals() {
            return this.rows.reduce((totals, row) => {
                totals.total_ctns += Number(row.ctns || 0);
                totals.total_pcs += Number(row.pcs || 0);
                totals.total_added += Number(row.ctns || 0) + Number(row.pcs || 0);
                return totals;
            }, {
                total_ctns: 0,
                total_pcs: 0,
                total_added: 0,
            });
        },

        isExpanded(dateKey) {
            return !!this.expanded[dateKey];
        },

        toggleGroup(dateKey) {
            this.expanded = {
                ...this.expanded,
                [dateKey]: !this.expanded[dateKey],
            };
        },

        expandAll() {
            this.expanded = Object.fromEntries(this.groupedRows.map(group => [group.key, true]));
        },

        formatMoney(val) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
        },

        formatQty(val) {
            const number = Number(val || 0);
            return Number.isInteger(number)
                ? number.toLocaleString('en-US')
                : number.toLocaleString('en-US', { maximumFractionDigits: 2 });
        },

        localDateKey(value) {
            if (!value) return 'unknown';
            const raw = String(value);
            if (/^\d{4}-\d{2}-\d{2}$/.test(raw)) return raw;

            const date = new Date(raw);
            if (Number.isNaN(date.getTime())) {
                const match = /^(\d{4}-\d{2}-\d{2})/.exec(raw);
                return match ? match[1] : 'unknown';
            }

            try {
                const parts = new Intl.DateTimeFormat('en-CA', {
                    timeZone: this.businessTimezone,
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                }).formatToParts(date);
                const part = (type) => parts.find(p => p.type === type)?.value;
                return `${part('year')}-${part('month')}-${part('day')}`;
            } catch (e) {
                return raw.slice(0, 10);
            }
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            const key = this.localDateKey(dateStr);
            const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(key);
            if (!match) return String(dateStr);
            return `${match[3]}-${match[2]}-${match[1]}`;
        },

        formatDateTime(value) {
            if (!value) return '-';
            const d = new Date(value);
            if (Number.isNaN(d.getTime())) return this.formatDate(value);
            try {
                return new Intl.DateTimeFormat('en-GB', {
                    timeZone: this.businessTimezone,
                    day: '2-digit', month: '2-digit', year: 'numeric',
                    hour: '2-digit', minute: '2-digit', hour12: true
                }).format(d);
            } catch (e) {
                return this.formatDate(value);
            }
        },

        parseDate(value) {
            const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(String(value || ''));
            if (!match) return null;
            return new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
        },

        normalizeInvoiceNo() {
            const value = String(this.invoiceNo ?? '').trim();
            if (value === '') return '';
            const digits = value.replace(/[^0-9]/g, '');
            return digits === '' ? '' : digits;
        },

        async postReport(payload) {
            const res = await fetch(this.searchUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken
                },
                body: JSON.stringify(payload)
            });

            let data = {};
            try {
                data = await res.json();
            } catch (e) {
                data = {};
            }

            if (!res.ok) {
                throw new Error(data.message || 'Unable to load the report. Please try again.');
            }

            return data;
        },

        async getReport() {
            this.errorMessage = '';
            const invoiceNo = this.normalizeInvoiceNo();

            // An invoice number is an exact request for that invoice's detail
            // report, even if the report dropdown is still on the date summary.
            // The retail summary remains available when no invoice number is entered.
            if (this.reportType === 'invoice' || invoiceNo !== '') {
                return this.openInvoiceReport(invoiceNo);
            }

            if (invoiceNo !== '' && Number(invoiceNo) < 1) {
                this.errorMessage = 'Please enter a valid purchase number.';
                return;
            }

            if (invoiceNo === '') {
                const from = this.parseDate(this.fromDate);
                const to = this.parseDate(this.toDate);
                if (from && to && from > to) {
                    this.errorMessage = 'From date cannot be greater than To date.';
                    return;
                }
            }

            this.loading = true;
            try {
                const data = await this.postReport({
                    // An invoice number is an exact lookup, so the date range is
                    // not applied in that case (this also works with empty dates).
                    apply_date: invoiceNo === '',
                    from_date: this.fromDate || null,
                    to_date: this.toDate || null,
                    invoice_no: invoiceNo === '' ? null : invoiceNo,
                    search: ''
                });

                this.rows = Array.isArray(data.rows) ? data.rows : [];
                this.searched = true;

                const shouldExpand = invoiceNo !== '';
                this.expanded = Object.fromEntries(
                    this.groupedRows.map(group => [group.key, shouldExpand])
                );

                if (shouldExpand && this.rows.length === 0) {
                    this.errorMessage = 'No purchase record found with this purchase number.';
                }
            } catch (e) {
                this.rows = [];
                this.searched = true;
                this.errorMessage = e && e.message ? e.message : 'Network error while loading the report.';
            } finally {
                this.loading = false;
            }
        },

        async openInvoiceReport(invoiceNo = this.normalizeInvoiceNo()) {
            if (invoiceNo === '' || Number(invoiceNo) < 1) {
                this.errorMessage = 'Please enter a valid purchase number.';
                return;
            }

            this.loading = true;
            try {
                const data = await this.postReport({
                    apply_date: false,
                    invoice_no: invoiceNo,
                    search: ''
                });

                if (!Array.isArray(data.rows) || data.rows.length === 0) {
                    this.errorMessage = 'No purchase record found with this purchase number.';
                    return;
                }

                const invoiceId = data.rows[0].id ?? invoiceNo;
                window.open(this.invoiceShowUrl.replace('__ID__', invoiceId), '_blank');
            } catch (e) {
                this.errorMessage = e && e.message ? e.message : 'Network error while loading the invoice.';
            } finally {
                this.loading = false;
            }
        },

        printReport() {
            if (!this.searched || this.rows.length === 0) {
                return;
            }

            this.expandAll();
            this.$nextTick(() => window.print());
        }
    };
}
</script>
@endpush



