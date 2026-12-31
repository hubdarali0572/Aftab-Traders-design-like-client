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

    .lr-dropdown-list {
        max-height: 224px;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        z-index: 40;
    }

    .lr-dropdown-list::-webkit-scrollbar {
        width: 8px;
    }

    .lr-dropdown-list::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .lr-dropdown-list::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 4px;
    }

    .lr-dropdown-list::-webkit-scrollbar-thumb:hover {
        background: #64748b;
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
        vertical-align: top;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .lr-table tfoot td {
        padding: 5px 8px;
        border: 1px solid #94a3b8;
        background-color: #e2e8f0;
        color: #0f172a;
        font-weight: 700;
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
            margin: 0;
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
            background-color: #ffffff !important;
            border: none !important;
            box-shadow: none !important;
        }
        .aftab-fixed-header,
        .lr-filter-bar,
        .lr-statusbar,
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
        #ledger-print-sheet,
        .print-modal-box {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
            max-height: none !important;
            overflow: visible !important;
            display: block !important;
        }
        #ledger-print-sheet {
            padding: 5mm !important;
        }
        .lr-sheet {
            margin: 0 !important;
            padding: 8px 12px !important;
            border: none !important;
            box-shadow: none !important;
            max-width: 100% !important;
        }
        .printing-receipt .lr-sheet { display: none !important; }
        .printing-receipt .lr-window > .flex-1 { display: none !important; }
        .printing-receipt .print-modal-box,
        .printing-receipt #ledger-print-sheet { display: block !important; }
    }
</style>
@endpush

@section('content')
<div class="lr-window" :class="showReceiptPreview ? 'printing-receipt' : ''"
     x-data="ledgerReport({
        accounts: @js($accounts),
        searchUrl: '{{ route('reports.ledger.search') }}',
        invoicePreviewSearchUrl: '{{ route('reports.invoice-preview.search') }}',
        exitUrl: '{{ route('dashboard.index', ['parent' => 'main-menu']) }}',
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="flex-1 no-print">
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
                        <div class="flex-1 min-w-0 relative" @click.outside="accountDropdownOpen=false; accountHighlightIndex=-1">
                            <input id="lr_account_input"
                                   type="text"
                                   x-model="accountSearch"
                                   @focus="openAccountDropdown()"
                                   @click="openAccountDropdown()"
                                   @input="onAccountSearchInput()"
                                   @keydown.arrow-down.prevent="moveAccountHighlight(1)"
                                   @keydown.arrow-up.prevent="moveAccountHighlight(-1)"
                                   @keydown.enter.prevent="onAccountEnterKey()"
                                   @keydown.escape="accountDropdownOpen=false; accountHighlightIndex=-1"
                                   class="lr-select w-full"
                                   style="padding-right: 26px;"
                                   placeholder="Search or select customer"
                                   autocomplete="off">
                            <button type="button" class="absolute inset-y-0 right-0 px-2 text-slate-500" style="border:0;background:transparent;"
                                    @click="toggleAccountDropdown()" aria-label="Toggle customer list">
                                <i class="fas fa-chevron-down text-[10px]"></i>
                            </button>
                            <div x-show="accountDropdownOpen" x-transition x-ref="accountDropdownList"
                                 class="lr-dropdown-list absolute w-full bg-white border border-slate-400 shadow" style="display:none;left:0;top:100%;">
                                <template x-if="filteredAccounts.length===0">
                                    <div class="px-2 py-2 text-[12px] text-slate-500">No matching customer.</div>
                                </template>
                                <template x-for="(acc, idx) in filteredAccounts" :key="acc.id">
                                    <div :data-account-option-index="idx"
                                         class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                                         :class="accountHighlightIndex === idx ? 'bg-amber-100 font-semibold' : (String(selectedAccountId) === String(acc.id) ? 'bg-amber-50 font-semibold' : '')"
                                         @mouseenter="accountHighlightIndex = idx"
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
                    <div class="text-[11px] font-semibold text-slate-600">Date &amp; Time: {{ business_now()->format('d M Y, h:i A') }}</div>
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

    </div>

    <!-- Direct Receipt Print Preview (from Invoice/Voucher No.) -->
    <template x-if="showReceiptPreview && receiptRecord">
            <div class="fixed inset-0 z-[1100] flex items-center justify-center bg-slate-900/60 p-4 overflow-y-auto" @keydown.escape.window="showReceiptPreview = false">
                <div class="print-modal-box w-full max-w-4xl bg-white border-2 border-[#1e3a5f] shadow-2xl flex flex-col max-h-[calc(100vh-2rem)] overflow-hidden">
                    <div class="no-print shrink-0 bg-[#1e3a5f] text-white px-3 py-1.5 flex items-center justify-between text-xs font-bold">
                        <span x-text="receiptKind === 'voucher' ? 'Voucher Report — #' + receiptRecord.id : 'Invoice Report — #' + receiptRecord.id"></span>
                        <button type="button" @click="showReceiptPreview = false" class="text-white/80 hover:text-white"><i class="fas fa-times"></i></button>
                    </div>
                    <div id="ledger-print-sheet" class="flex-1 min-h-0 overflow-y-auto p-6 bg-white text-slate-900 font-sans">
                        <div class="flex items-start justify-between gap-6 mb-2">
                            <div class="w-1/2">
                                <div class="bg-[#0b3d75] text-white text-center py-2 px-4 text-2xl font-extrabold tracking-wide">AFTAB TRADERS</div>
                                <div class="text-center mt-0.5 text-[28px] leading-none font-black tracking-[0.28em] text-white select-none" style="-webkit-text-stroke: 1.5px #1e293b; transform: scaleX(1.12);">POWER<sup class="text-[11px] font-bold tracking-normal" style="-webkit-text-stroke: 0px #1e293b;">®</sup></div>
                            </div>
                            <div class="w-1/2">
                                <div class="bg-[#0b3d75] text-white text-center py-1 px-3 text-sm font-bold mb-1.5" x-text="receiptKind === 'voucher' ? 'Payment Voucher' : (receiptReportType === 'retail' ? 'Retail Sale Invoice' : 'Sale Invoice')"></div>
                                <table class="w-full text-[12px]">
                                    <tr><td class="font-bold w-28 py-0.5" x-text="receiptKind === 'voucher' ? 'Voucher No:' : 'Invoice No:'"></td><td class="font-semibold" x-text="receiptRecord.id"></td></tr>
                                    <tr><td class="font-bold py-0.5" x-text="receiptKind === 'voucher' ? 'Date & Time:' : 'Date & Time:'"></td><td x-text="formatDateTime(receiptRecord.created_at)"></td></tr>
                                    <tr><td class="font-bold py-0.5">User Name:</td><td class="uppercase" x-text="currentUserName"></td></tr>
                                    <tr x-show="receiptKind === 'invoice'"><td class="font-bold py-0.5">Teller Name:</td><td x-text="receiptRecord.teller_name || ''"></td></tr>
                                    <tr x-show="receiptKind === 'voucher'"><td class="font-bold py-0.5">Payment Mode:</td><td x-text="receiptRecord.payment_mode || '-'"></td></tr>
                                </table>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 bg-[#6b7280] text-white px-2 py-0.5 text-[12px] font-bold"><div>Customer ID</div><div class="text-center">Customer Name</div><div class="text-right">City</div></div>
                        <div class="grid grid-cols-3 px-2 py-1.5 text-[14px] font-extrabold uppercase tracking-wide mb-3 border-b border-slate-300 text-slate-900">
                            <div x-text="receiptKind === 'voucher' ? (receiptRecord.debit_account?.id || '-') : (receiptRecord.account_id || receiptRecord.account?.id || '-')"></div>
                            <div class="text-center" x-text="receiptKind === 'voucher' ? (receiptRecord.debit_account?.name || receiptRecord.debit_account?.account_title || '-') : (receiptRecord.customer_name || '-')"></div>
                            <div class="text-right" x-text="receiptKind === 'voucher' ? (receiptRecord.debit_account?.city || '-') : (receiptRecord.account?.city || '-')"></div>
                        </div>
                        <template x-if="receiptKind === 'invoice'">
                            <div>
                                <table class="w-full border-collapse text-[12px] mb-3">
                                    <thead><tr class="bg-[#0b3d75] text-white"><th class="border border-[#0b3d75] px-2 py-1 text-center w-12">Sr#</th><th class="border border-[#0b3d75] px-2 py-1 text-center w-16">Qty</th><th class="border border-[#0b3d75] px-2 py-1 text-center w-24">Type</th><th class="border border-[#0b3d75] px-2 py-1 text-left">Product Name</th><th class="border border-[#0b3d75] px-2 py-1 text-right w-24">Rate</th><th class="border border-[#0b3d75] px-2 py-1 text-right w-28">Total Amount</th></tr></thead>
                                    <tbody>
                                        <template x-for="(item, idx) in (receiptRecord.items || [])" :key="item.id || idx">
                                            <tr class="border-b border-slate-300"><td class="border-x border-slate-300 px-2 py-1 text-center font-bold" x-text="idx + 1"></td><td class="border-x border-slate-300 px-2 py-1 text-center" x-text="Number(item.qty)"></td><td class="border-x border-slate-300 px-2 py-1 text-center" x-text="item.type"></td><td class="border-x border-slate-300 px-2 py-1" x-text="item.product_name + (item.colour ? ' - ' + item.colour : '')"></td><td class="border-x border-slate-300 px-2 py-1 text-right" x-text="formatMoney(item.rate)"></td><td class="border-x border-slate-300 px-2 py-1 text-right font-semibold" x-text="formatMoney(item.total)"></td></tr>
                                        </template>
                                    </tbody>
                                </table>
                                <div class="flex items-start justify-between gap-6 text-[12px]">
                                    <div class="space-y-0.5"><div>Phone: 042-37376005, 37635891</div><div>Mobile: 0300-9454729</div><div>Email: danishaftab2930@gmail.com</div><div>Web: www.powerlights.com.pk</div><div class="pt-2 font-bold text-[13px]">Total Packing: CTN:<span x-text="Number(receiptRecord.total_ctns || 0)">0</span> , PCS:<span x-text="Number(receiptRecord.total_pcs || 0)">0</span></div></div>
                                    <div class="w-72 space-y-1">
                                        <div class="flex justify-between"><span class="font-bold">Total Amount:</span><span x-text="formatMoney(receiptRecord.total_amount)"></span></div>
                                        <div class="flex justify-between"><span class="font-bold">Discount:</span><span x-text="formatMoney(receiptRecord.discount)"></span></div>
                                        <div class="flex justify-between"><span class="font-bold">Other Amount:</span><span x-text="formatMoney(receiptRecord.other_expenses)"></span></div>
                                        <div class="flex justify-between"><span class="font-bold">Grand Total:</span><span x-text="formatMoney(receiptRecord.grand_total)"></span></div>
                                        <div class="flex justify-between"><span class="font-bold">Adj. Amount:</span><span x-text="formatMoney(receiptRecord.adj_amount)"></span></div>
                                        <div class="flex justify-between font-bold text-[13px] pt-0.5 border-t border-slate-300"><span>Net Amount:</span><span x-text="formatMoney(receiptRecord.net_amount, 0)"></span></div>
                                        <template x-if="receiptRecord.account_id">
                                            <div class="mt-2 bg-[#0b3d75] text-white px-2.5 py-1.5 text-[12px] font-bold space-y-0.5" style="-webkit-print-color-adjust: exact; print-color-adjust: exact;">
                                                <div class="flex justify-between border-b border-white/40 pb-0.5">
                                                    <span>Previous Balance:</span>
                                                    <span x-text="formatMoney(Math.abs(receiptPreviousBalance), 2) + ' ' + (receiptPreviousBalance >= 0 ? 'Dr' : 'Cr')"></span>
                                                </div>
                                                <div class="flex justify-between pt-0.5">
                                                    <span>Current Balance:</span>
                                                    <span x-text="formatMoney(Math.abs(receiptCurrentBalance), 2) + ' ' + (receiptCurrentBalance >= 0 ? 'Dr' : 'Cr')"></span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-if="receiptKind === 'voucher'">
                            <div>
                                <table class="w-full border-collapse text-[12px] mb-4"><thead><tr class="bg-[#0b3d75] text-white"><th class="border border-[#0b3d75] px-2 py-1 text-left">Debit Account</th><th class="border border-[#0b3d75] px-2 py-1 text-left">Credit Account</th><th class="border border-[#0b3d75] px-2 py-1 text-left">Description</th><th class="border border-[#0b3d75] px-2 py-1 text-right w-28">Amount (Rs)</th></tr></thead><tbody><tr class="border-b border-slate-300"><td class="border-x border-slate-300 px-2 py-1.5 font-semibold" x-text="receiptRecord.debit_account?.name || receiptRecord.debit_account?.account_title || '-'"></td><td class="border-x border-slate-300 px-2 py-1.5 font-semibold" x-text="receiptRecord.credit_account?.name || receiptRecord.credit_account?.account_title || '-'"></td><td class="border-x border-slate-300 px-2 py-1.5" x-text="receiptRecord.description || '-'"></td><td class="border-x border-slate-300 px-2 py-1.5 text-right font-bold" x-text="formatMoney(receiptRecord.amount)"></td></tr></tbody></table>
                                <div class="flex items-start justify-between gap-6 text-[12px]"><div class="space-y-0.5"><div>Phone: 042-37376005, 37635891</div><div>Mobile: 0300-9454729</div><div>Email: danishaftab2930@gmail.com</div><div>Web: www.powerlights.com.pk</div></div><div class="w-64"><div class="flex justify-between font-bold text-[14px] border-t border-b border-slate-400 py-1"><span>Net Amount:</span><span x-text="formatMoney(receiptRecord.amount)"></span></div></div></div>
                            </div>
                        </template>
                    </div>
                    <div class="no-print shrink-0 bg-[#e2e8f0] border-t border-[#94a3b8] px-4 py-2 flex items-center justify-end gap-2">
                        <button type="button" @click="window.print()" class="lr-win-btn !h-[28px] !px-4"><i class="fas fa-print text-blue-700"></i><span>Print</span></button>
                        <button type="button" @click="showReceiptPreview = false" class="lr-win-btn !h-[28px] !px-4"><i class="fas fa-times text-red-600"></i><span>Close</span></button>
                    </div>
                </div>
            </div>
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
                            <td class="font-bold w-24 py-0.5">Date &amp; Time:</td>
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
                <tfoot x-show="rows.length > 0">
                    <tr>
                        <td colspan="3" class="text-right uppercase">Total</td>
                        <td class="text-right" x-text="formatMoney(totalDebit, 0)"></td>
                        <td class="text-right" x-text="formatMoney(totalCredit, 0)"></td>
                        <td></td>
                    </tr>
                </tfoot>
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
        invoicePreviewSearchUrl: config.invoicePreviewSearchUrl,
        exitUrl: config.exitUrl,
        currentUserName: config.currentUserName,
        csrfToken: config.csrfToken,

        applyDate: false,
        fromDate: '{{ business_now()->format('Y-m-d') }}',
        toDate: '{{ business_now()->format('Y-m-d') }}',
        invoicePreviewType: 'invoice',
        invoiceNoFilter: '',
        searchBy: 'name',
        selectedAccountId: '',
        accountSearch: '',
        accountDropdownOpen: false,
        accountHighlightIndex: -1,

        loading: false,
        errorMessage: '',
        account: null,
        rows: [],
        currentBalance: 0,

        get totalDebit() {
            return this.rows.reduce((sum, row) => sum + (Number(row.debit) || 0), 0);
        },

        get totalCredit() {
            return this.rows.reduce((sum, row) => sum + (Number(row.credit) || 0), 0);
        },
        issueDate: '{{ business_now()->format('d-F-Y h:i A') }}',

        showReceiptPreview: false,
        receiptKind: 'invoice',
        receiptRecord: null,
        receiptReportType: 'credit',
        receiptPreviousBalance: 0,
        receiptCurrentBalance: 0,

        formatMoney(val, decimals = 0) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Karachi', day: '2-digit', month: '2-digit', year: 'numeric'
            }).formatToParts(new Date(dateStr));
            const get = type => parts.find(p => p.type === type)?.value || '';
            return `${get('day')}-${get('month')}-${get('year')}`;
        },

        formatDateTime(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            if (Number.isNaN(d.getTime())) return '-';
            const date = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Karachi', day: '2-digit', month: 'long', year: 'numeric'
            }).format(d).replace(/ /g,'-');
            const time = new Intl.DateTimeFormat('en-US', {
                timeZone: 'Asia/Karachi', hour: '2-digit', minute: '2-digit', hour12: true
            }).format(d);
            return date + ' ' + time;
        },

        formatAccountLabel(acc) {
            if (!acc) return '';
            const name = String(acc.name || acc.account_title || '').trim();
            const city = String(acc.city || '').trim();
            return city ? (name + ' - ' + city) : name;
        },
        get filteredAccounts() {
            const selected = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            const selectedLabel = this.formatAccountLabel(selected).toLowerCase();
            const rawTerm = String(this.accountSearch || '').trim().toLowerCase();
            const term = (selected && rawTerm === selectedLabel) ? '' : rawTerm;
            if (!term) return this.accounts;
            return this.accounts.filter(acc => {
                const name = String(acc.name || acc.account_title || '').toLowerCase();
                const city = String(acc.city || '').toLowerCase();
                const label = this.formatAccountLabel(acc).toLowerCase();
                const id = String(acc.id || '');
                return name.includes(term) || city.includes(term) || label.includes(term) || id.includes(term);
            });
        },
        openAccountDropdown() {
            this.accountDropdownOpen = true;
            const list = this.filteredAccounts;
            const selectedIdx = list.findIndex(acc => String(acc.id) === String(this.selectedAccountId));
            this.accountHighlightIndex = selectedIdx >= 0 ? selectedIdx : (list.length > 0 ? 0 : -1);
            this.$nextTick(() => this.scrollHighlightedAccountIntoView());
        },
        toggleAccountDropdown() {
            if (this.accountDropdownOpen) {
                this.accountDropdownOpen = false;
                this.accountHighlightIndex = -1;
            } else {
                this.openAccountDropdown();
                this.$nextTick(() => {
                    const input = document.getElementById('lr_account_input');
                    if (input) input.focus();
                });
            }
        },
        moveAccountHighlight(direction) {
            if (!this.accountDropdownOpen) {
                this.openAccountDropdown();
                return;
            }
            const total = this.filteredAccounts.length;
            if (total === 0) {
                this.accountHighlightIndex = -1;
                return;
            }
            let next = this.accountHighlightIndex + direction;
            if (next < 0) next = total - 1;
            if (next >= total) next = 0;
            this.accountHighlightIndex = next;
            this.$nextTick(() => this.scrollHighlightedAccountIntoView());
        },
        scrollHighlightedAccountIntoView() {
            const container = this.$refs.accountDropdownList;
            if (!container || this.accountHighlightIndex < 0) return;
            const option = container.querySelector('[data-account-option-index="' + this.accountHighlightIndex + '"]');
            if (option && typeof option.scrollIntoView === 'function') {
                option.scrollIntoView({ block: 'nearest' });
            }
        },
        onAccountEnterKey() {
            if (this.accountDropdownOpen && this.accountHighlightIndex >= 0) {
                const acc = this.filteredAccounts[this.accountHighlightIndex];
                if (acc) {
                    this.selectAccount(acc);
                }
            }
        },
        selectAccount(acc) {
            this.selectedAccountId = acc ? String(acc.id) : '';
            this.accountSearch = this.formatAccountLabel(acc);
            this.accountDropdownOpen = false;
            this.accountHighlightIndex = -1;
        },
        onAccountSearchInput() {
            this.accountDropdownOpen = true;
            const term = String(this.accountSearch || '').trim().toLowerCase();
            const selected = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            const selectedLabel = this.formatAccountLabel(selected).toLowerCase();
            if (!term) {
                this.selectedAccountId = '';
            } else if (this.selectedAccountId && term !== selectedLabel) {
                this.selectedAccountId = '';
            }
            this.accountHighlightIndex = this.filteredAccounts.length > 0 ? 0 : -1;
        },
        syncAccountSearchFromId() {
            const selected = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            this.accountSearch = selected ? ((selected.name || selected.account_title || '') + (selected.city ? ' - ' + selected.city : '')) : '';
        },

        async printInvoiceVoucherReceipt() {
            const number = String(this.invoiceNoFilter || '').trim();
            if (!number) return false;

            this.loading = true;
            try {
                const type = this.invoicePreviewType === 'voucher' ? 'voucher' : 'credit';
                let res = await fetch(this.invoicePreviewSearchUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({ type, number })
                });
                let data = await res.json();

                // "Invoice Preview" can be either a credit or retail sale invoice.
                if (!res.ok && this.invoicePreviewType !== 'voucher') {
                    res = await fetch(this.invoicePreviewSearchUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        body: JSON.stringify({ type: 'retail', number })
                    });
                    data = await res.json();
                }

                if (!res.ok) {
                    this.errorMessage = data.message || 'Receipt not found for the entered number.';
                    return true;
                }

                this.receiptKind = data.kind || 'invoice';
                this.receiptRecord = data.record || null;
                this.receiptPreviousBalance = Number(data.previous_balance || 0);
                this.receiptCurrentBalance = Number(data.current_balance || 0);
                this.receiptReportType = this.invoicePreviewType === 'voucher'
                    ? 'voucher'
                    : (this.receiptRecord?.invoice_type === 'retail' ? 'retail' : 'credit');
                this.showReceiptPreview = true;
                return true;
            } catch (e) {
                this.errorMessage = 'Network error while loading receipt.';
                return true;
            } finally {
                this.loading = false;
            }
        },

        async searchLedger() {
            this.errorMessage = '';

            // Direct receipt print when an Invoice/Voucher number is entered.
            if (String(this.invoiceNoFilter || '').trim() !== '') {
                await this.printInvoiceVoucherReceipt();
                return;
            }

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
