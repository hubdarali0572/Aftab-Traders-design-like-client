@extends('layout.master')

@section('title', 'Invoice/Voucher Preview Form')

@push('style')
<style>
    .ipf-canvas {
        background-color: #9aa5b1;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .ipf-window {
        background-color: #eceef1;
        border: 2px solid #334155;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.35);
        width: 100%;
        max-width: 520px;
        margin: 36px auto;
    }

    .ipf-titlebar {
        background: linear-gradient(to right, #1f2937, #374151);
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .ipf-win-btn {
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

    .ipf-win-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
    }

    .ipf-statusbar {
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
        .ipf-canvas {
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            background-color: #ffffff !important;
            border: none !important;
            box-shadow: none !important;
        }
        .aftab-fixed-header,
        .ipf-statusbar,
        .ipf-canvas > .ipf-main-area,
        .no-print {
            display: none !important;
        }
        .fixed:not(.aftab-fixed-header) {
            position: static !important;
            background: transparent !important;
            padding: 0 !important;
            display: block !important;
            max-height: none !important;
            overflow: visible !important;
        }
        #ipf-print-sheet,
        .print-modal-box {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }
        #ipf-print-sheet {
            padding: 8px 12px !important;
            page-break-inside: avoid !important;
            max-height: none !important;
            overflow: visible !important;
        }
        .print-modal-box {
            max-height: none !important;
            overflow: visible !important;
            display: block !important;
        }
    }
</style>
@endpush

@section('content')
<div class="ipf-canvas"
     x-data="invoicePreviewReport({
        searchUrl: '{{ route('reports.invoice-preview.search') }}',
        exitUrl: '{{ route('dashboard.index', ['parent' => 'main-menu']) }}',
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="ipf-main-area px-3 flex-1 flex items-start justify-center">
        <div class="ipf-window">
            <!-- Title Bar -->
            <div class="ipf-titlebar">
                <div class="flex items-center gap-1.5">
                    <i class="fas fa-file-invoice text-sky-400"></i>
                    <span>InvoicePreviewForm</span>
                </div>
                <a :href="exitUrl" class="text-white/80 hover:text-white text-decoration-none">
                    <i class="fas fa-times"></i>
                </a>
            </div>

            <!-- Body -->
            <div class="p-5">
                <div class="text-center text-[22px] font-bold text-[#334155] mb-4">
                    Invoice/Voucher Preview Form
                </div>

                <!-- Radio Options -->
                <div class="border border-[#cbd5e1] bg-[#f8fafc] px-3 py-2 mb-4 flex flex-wrap items-center justify-between gap-3 text-[12px] font-semibold text-slate-800">
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" x-model="reportType" value="credit">
                        <span>Credit Invoice</span>
                    </label>
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" x-model="reportType" value="retail">
                        <span>Retail Invoice</span>
                    </label>
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" x-model="reportType" value="voucher">
                        <span>Voucher Preview</span>
                    </label>
                    <label class="flex items-center gap-1.5 cursor-not-allowed opacity-60">
                        <input type="radio" disabled>
                        <span>Stock-Out Slip</span>
                    </label>
                </div>

                <!-- Error Banner -->
                <template x-if="errorMessage">
                    <div class="mb-3 px-3 py-1.5 text-xs font-semibold bg-red-100 border border-red-400 text-red-700" x-text="errorMessage"></div>
                </template>

                <!-- Number Input -->
                <div class="flex items-center justify-center gap-2 mb-5">
                    <label class="text-[12px] font-bold text-slate-800"
                           x-text="reportType === 'voucher' ? 'Enter Voucher No. :' : 'Enter Invoice No. :'"></label>
                    <input type="number"
                           min="1"
                           x-model="searchNumber"
                           @keydown.enter.prevent="searchReport()"
                           class="h-[26px] w-40 border border-[#8fa3ba] bg-white px-2 text-xs font-bold text-slate-900 outline-none">
                    <span class="text-red-600 font-bold text-sm">*</span>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-center gap-3">
                    <button type="button" @click="searchReport()" :disabled="searching" class="ipf-win-btn w-24">
                        <i class="fas fa-binoculars text-blue-700"></i>
                        <span x-text="searching ? 'Searching...' : 'Search'"></span>
                    </button>
                    <a :href="exitUrl" class="ipf-win-btn w-24 text-decoration-none">
                        <i class="fas fa-times-circle text-red-600"></i>
                        <span>Exit</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Preview Modal -->
    <template x-if="showPreview && record">
        <div class="fixed inset-0 z-[1100] flex items-center justify-center bg-slate-900/60 p-4 overflow-y-auto" @keydown.escape.window="showPreview = false">
            <div class="print-modal-box w-full max-w-4xl bg-white border-2 border-[#1e3a5f] shadow-2xl flex flex-col max-h-[calc(100vh-2rem)] overflow-hidden">
                <div class="no-print shrink-0 bg-[#1e3a5f] text-white px-3 py-1.5 flex items-center justify-between text-xs font-bold">
                    <span x-text="recordKind === 'voucher' ? 'Voucher Report — #' + record.id : 'Invoice Report — #' + record.id"></span>
                </div>

                <div id="ipf-print-sheet" class="flex-1 min-h-0 overflow-y-auto p-6 bg-white text-slate-900 font-sans">
                    <!-- Top Header -->
                    <div class="flex items-start justify-between gap-6 mb-2">
                        <div class="w-1/2">
                            <div class="bg-[#0b3d75] text-white text-center py-2 px-4 text-2xl font-extrabold tracking-wide">
                                AFTAB TRADERS
                            </div>
                            <div class="text-center mt-0.5 text-[28px] leading-none font-black tracking-[0.28em] text-white select-none" style="-webkit-text-stroke: 1.5px #1e293b; transform: scaleX(1.12);">
                                POWER<sup class="text-[11px] font-bold tracking-normal" style="-webkit-text-stroke: 0px #1e293b;">®</sup>
                            </div>
                            <div class="text-xs font-extrabold tracking-wide text-slate-900 mt-1">DUPLICATE !</div>
                        </div>

                        <div class="w-1/2">
                            <div class="bg-[#0b3d75] text-white text-center py-1 px-3 text-sm font-bold mb-1.5"
                                 x-text="recordKind === 'voucher' ? 'Payment Voucher' : (reportType === 'retail' ? 'Retail Sale Invoice' : 'Sale Invoice')">
                            </div>
                            <table class="w-full text-[12px]">
                                <tr>
                                    <td class="font-bold w-28 py-0.5" x-text="recordKind === 'voucher' ? 'Voucher No:' : 'Invoice No:'"></td>
                                    <td class="font-semibold" x-text="record.id"></td>
                                </tr>
                                <tr>
                                    <td class="font-bold py-0.5" x-text="recordKind === 'voucher' ? 'Date & Time:' : 'Date & Time:'"></td>
                                    <td x-text="formatDateTime(record.created_at)"></td>
                                </tr>
                                <tr>
                                    <td class="font-bold py-0.5">User Name:</td>
                                    <td class="uppercase" x-text="currentUserName"></td>
                                </tr>
                                <tr x-show="recordKind === 'invoice'">
                                    <td class="font-bold py-0.5">Teller Name:</td>
                                    <td x-text="record.teller_name || ''"></td>
                                </tr>
                                <tr x-show="recordKind === 'voucher'">
                                    <td class="font-bold py-0.5">Payment Mode:</td>
                                    <td x-text="record.payment_mode"></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- INVOICE BODY -->
                    <template x-if="recordKind === 'invoice'">
                        <div>
                            <div class="grid grid-cols-12 bg-[#6b7280] text-white text-xs font-bold px-2 py-0.5">
                                <div class="col-span-2">Customer ID</div>
                                <div class="col-span-7 text-center">Customer Name</div>
                                <div class="col-span-3 text-right">City</div>
                            </div>
                            <div class="grid grid-cols-12 text-sm font-extrabold uppercase px-2 py-1 mb-2">
                                <div class="col-span-2" x-text="record.account_id || '-'"></div>
                                <div class="col-span-7 text-center" x-text="record.customer_name"></div>
                                <div class="col-span-3 text-right" x-text="record.account?.city || '-'"></div>
                            </div>

                            <table class="w-full border-collapse text-[12px] mb-4">
                                <thead>
                                    <tr class="bg-[#0b3d75] text-white">
                                        <th class="border border-[#0b3d75] px-2 py-1 text-center w-12">Sr#</th>
                                        <th class="border border-[#0b3d75] px-2 py-1 text-center w-16">Qty</th>
                                        <th class="border border-[#0b3d75] px-2 py-1 text-center w-24">Type</th>
                                        <th class="border border-[#0b3d75] px-2 py-1 text-left">Product Name</th>
                                        <th class="border border-[#0b3d75] px-2 py-1 text-right w-24">Rate</th>
                                        <th class="border border-[#0b3d75] px-2 py-1 text-right w-28">T.Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item, idx) in (record.items || [])" :key="item.id || idx">
                                        <tr class="border-b border-slate-300">
                                            <td class="border-x border-slate-300 px-2 py-1 text-center font-bold" x-text="idx + 1"></td>
                                            <td class="border-x border-slate-300 px-2 py-1 text-center" x-text="Number(item.qty)"></td>
                                            <td class="border-x border-slate-300 px-2 py-1 text-center" x-text="item.type"></td>
                                            <td class="border-x border-slate-300 px-2 py-1" x-text="item.product_name + (item.colour ? ' - ' + item.colour : '')"></td>
                                            <td class="border-x border-slate-300 px-2 py-1 text-right" x-text="formatMoney(item.rate)"></td>
                                            <td class="border-x border-slate-300 px-2 py-1 text-right font-semibold" x-text="formatMoney(item.total)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>

                            <div class="flex items-start justify-between gap-6 text-[12px]">
                                <div class="space-y-0.5">
                                    <div>Phone: 042-37376005, 37635891</div>
                                    <div>Mobile: 0300-9454729</div>
                                    <div>Email: danishaftab2930@gmail.com</div>
                                    <div>Web: www.powerlights.com.pk</div>
                                    <div class="pt-2 font-bold text-[13px]">
                                        Total Packing: CTN:<span x-text="Number(record.total_ctns || 0)">0</span> , PCS:<span x-text="Number(record.total_pcs || 0)">0</span>
                                    </div>
                                    <div class="pt-8">
                                        <div class="w-40 border-t border-slate-800 text-center text-[11px] font-bold pt-0.5">
                                            Signature
                                        </div>
                                    </div>
                                </div>

                                <div class="w-64 space-y-1">
                                    <div class="flex justify-between">
                                        <span class="font-bold">Total Amount:</span>
                                        <span x-text="formatMoney(record.total_amount)"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-bold">Discount:</span>
                                        <span x-text="formatMoney(record.discount)"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-bold">Other Amount:</span>
                                        <span x-text="formatMoney(record.other_expenses)"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-bold">Grand Total:</span>
                                        <span x-text="formatMoney(record.grand_total)"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-bold">Adj. Amount:</span>
                                        <span x-text="formatMoney(record.adj_amount)"></span>
                                    </div>
                                    <div class="flex justify-between font-bold text-[13px] pt-0.5">
                                        <span>Net Amount:</span>
                                        <span x-text="formatMoney(record.net_amount, 0)"></span>
                                    </div>
                                    <template x-if="record.account_id">
                                        <div class="mt-2 bg-[#0b3d75] text-white px-2.5 py-1.5 text-[12px] font-bold space-y-0.5" style="-webkit-print-color-adjust: exact; print-color-adjust: exact;">
                                            <div class="flex justify-between border-b border-white/40 pb-0.5">
                                                <span>Previous Balance:</span>
                                                <span x-text="formatMoney(Math.abs(previousBalance)) + ' ' + (previousBalance >= 0 ? 'Dr' : 'Cr')"></span>
                                            </div>
                                            <div class="flex justify-between pt-0.5">
                                                <span>Current Balance:</span>
                                                <span x-text="formatMoney(Math.abs(currentBalance)) + ' ' + (currentBalance >= 0 ? 'Dr' : 'Cr')"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- VOUCHER BODY -->
                    <template x-if="recordKind === 'voucher'">
                        <div>
                            <table class="w-full border-collapse text-[12px] mb-4">
                                <thead>
                                    <tr class="bg-[#0b3d75] text-white">
                                        <th class="border border-[#0b3d75] px-2 py-1 text-left">Debit Account</th>
                                        <th class="border border-[#0b3d75] px-2 py-1 text-left">Credit Account</th>
                                        <th class="border border-[#0b3d75] px-2 py-1 text-left">Description</th>
                                        <th class="border border-[#0b3d75] px-2 py-1 text-right w-28">Amount (Rs)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b border-slate-300">
                                        <td class="border-x border-slate-300 px-2 py-1.5 font-semibold" x-text="record.debit_account?.name || record.debit_account?.account_title || '-'"></td>
                                        <td class="border-x border-slate-300 px-2 py-1.5 font-semibold" x-text="record.credit_account?.name || record.credit_account?.account_title || '-'"></td>
                                        <td class="border-x border-slate-300 px-2 py-1.5" x-text="record.description || '-'"></td>
                                        <td class="border-x border-slate-300 px-2 py-1.5 text-right font-bold" x-text="formatMoney(record.amount)"></td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="flex items-start justify-between gap-6 text-[12px]">
                                <div class="space-y-0.5">
                                    <div>Phone: 042-37376005, 37635891</div>
                                    <div>Mobile: 0300-9454729</div>
                                    <div>Email: danishaftab2930@gmail.com</div>
                                    <div>Web: www.powerlights.com.pk</div>
                                    <div class="pt-8">
                                        <div class="w-40 border-t border-slate-800 text-center text-[11px] font-bold pt-0.5">
                                            Signature
                                        </div>
                                    </div>
                                </div>
                                <div class="w-64">
                                    <div class="flex justify-between font-bold text-[14px] border-t border-b border-slate-400 py-1">
                                        <span>Net Amount:</span>
                                        <span x-text="formatMoney(record.amount)"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Preview Footer -->
                <div class="no-print shrink-0 bg-[#e2e8f0] border-t border-[#94a3b8] px-4 py-2 flex items-center justify-end gap-2">
                    <button type="button" @click="window.print()" class="ipf-win-btn !px-4">
                        <i class="fas fa-print text-blue-700"></i>
                        <span>Print</span>
                    </button>
                    <button type="button" @click="showPreview = false" class="ipf-win-btn !px-4">
                        <i class="fas fa-times text-red-600"></i>
                        <span>Close</span>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection

@push('custom-scripts')
<script>
function invoicePreviewReport(config) {
    return {
        searchUrl: config.searchUrl,
        exitUrl: config.exitUrl,
        currentUserName: config.currentUserName,
        csrfToken: config.csrfToken,

        reportType: 'credit',
        searchNumber: '',
        searching: false,
        errorMessage: '',
        showPreview: false,
        recordKind: 'invoice',
        record: null,
        previousBalance: 0,
        currentBalance: 0,

        formatMoney(val, decimals = 2) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        },

        formatDateTime(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            const date = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Karachi', day: '2-digit', month: 'long', year: 'numeric'
            }).format(d).replace(/ /g,'-');
            const time = new Intl.DateTimeFormat('en-US', {
                timeZone: 'Asia/Karachi', hour: '2-digit', minute: '2-digit', hour12: true
            }).format(d);
            return date + ' ' + time;
        },

        async searchReport() {
            this.errorMessage = '';
            if (!this.searchNumber || Number(this.searchNumber) < 1) {
                this.errorMessage = 'Please enter a valid number.';
                return;
            }
            this.searching = true;
            try {
                const res = await fetch(this.searchUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({
                        type: this.reportType,
                        number: Number(this.searchNumber)
                    })
                });
                const data = await res.json();
                if (!res.ok) {
                    this.errorMessage = data.message || 'Record not found.';
                    return;
                }
                this.recordKind = data.kind;
                this.record = data.record;
                this.previousBalance = Number(data.previous_balance || 0);
                this.currentBalance = Number(data.current_balance || 0);
                this.showPreview = true;
            } catch (e) {
                this.errorMessage = 'Network error while searching.';
            } finally {
                this.searching = false;
            }
        }
    };
}
</script>
@endpush
