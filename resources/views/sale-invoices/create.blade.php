@extends('layout.master')

@section('title', $invoiceTitle ?? 'Sale Invoice Form')

@push('style')
<style>
    .csi-window {
        background-color: #d8e2ee;
        border: 1px solid #9db0c7;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #1e293b;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .csi-title {
        text-align: center;
        font-size: 16px;
        font-weight: 700;
        color: #475569;
        padding: 6px 0 8px;
        letter-spacing: 0.2px;
    }

    .csi-customer-select {
        background-color: #2f6fed;
        color: #ffffff;
        font-weight: 700;
        font-size: 15px;
        border: 1px solid #1d4ed8;
        height: 30px;
        padding: 2px 8px;
        outline: none;
    }

    .csi-customer-select option {
        background-color: #ffffff;
        color: #111827;
        font-weight: 600;
    }

    .csi-entry-bar {
        background-color: #cfdbe8;
        border-top: 1px solid #a8b9cd;
        border-bottom: 1px solid #a8b9cd;
        padding: 6px 10px;
    }

    .csi-label {
        font-size: 11px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 2px;
        display: block;
    }

    .csi-input,
    .csi-select {
        height: 26px;
        border: 1px solid #8fa3ba;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 12px;
        font-weight: 600;
        padding: 2px 6px;
        outline: none;
    }

    .csi-input:focus,
    .csi-select:focus {
        border-color: #2563eb;
    }

    .csi-dropdown-list {
        max-height: 224px;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        z-index: 40;
    }

    .csi-dropdown-list::-webkit-scrollbar {
        width: 8px;
    }

    .csi-dropdown-list::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .csi-dropdown-list::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 4px;
    }

    .csi-dropdown-list::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    .csi-grid-wrap {
        background-color: #9aa5b1;
        border: 1px solid #7b8a9b;
        height: 360px;
        overflow-y: auto;
    }

    .csi-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .csi-table thead th {
        background: linear-gradient(to bottom, #f1f5f9, #dbe3ec);
        color: #1e293b;
        font-weight: 600;
        font-size: 11px;
        border-bottom: 1px solid #94a3b8;
        border-right: 1px solid #cbd5e1;
        padding: 4px 6px;
        text-align: left;
        position: sticky;
        top: 0;
        z-index: 2;
    }

    .csi-table tbody tr {
        background-color: #ffffff;
        border-bottom: 1px solid #cbd5e1;
    }

    .csi-table tbody tr:hover {
        background-color: #eff6ff;
    }

    .csi-table tbody td {
        padding: 4px 6px;
        border-right: 1px solid #e2e8f0;
        font-size: 12px;
        font-weight: 500;
        color: #0f172a;
    }

    .csi-sr-cell {
        background-color: #1d70b8;
        color: #ffffff !important;
        font-weight: 700 !important;
        text-align: center;
        width: 36px;
    }

    .csi-summary-input {
        height: 26px;
        width: 125px;
        border: 1px solid #8fa3ba;
        background-color: #eef2f6;
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        text-align: right;
        padding: 2px 6px;
        outline: none;
    }

    .csi-summary-input.editable {
        background-color: #ffffff;
    }

    .csi-win-btn {
        background: linear-gradient(to bottom, #f8fafc, #dbe4ee);
        border: 1px solid #8fa3ba;
        border-radius: 2px;
        height: 30px;
        padding: 0 12px;
        font-size: 11px;
        font-weight: 600;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
    }

    .csi-win-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
    }

    .csi-statusbar {
        background-color: #1e3a5f;
        color: #e2e8f0;
        font-size: 11px;
        padding: 3px 12px;
        display: flex;
        align-items: center;
        gap: 24px;
        border-top: 1px solid #0f172a;
    }

    .invoice-copy-sheet.copy-shop {
        display: none;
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
        .app-workspace-canvas {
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
        .csi-statusbar,
        .csi-window > .flex-1,
        .no-print {
            display: none !important;
        }
        .csi-window {
            min-height: 0 !important;
            border: none !important;
            background: #ffffff !important;
        }
        .fixed {
            position: static !important;
            background: transparent !important;
            padding: 0 !important;
            display: block !important;
            max-height: none !important;
            overflow: visible !important;
        }
        #invoice-print-sheet,
        .print-modal-box {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }
        #invoice-print-sheet {
            padding: 0 !important;
        }
        .print-modal-box {
            display: block !important;
            max-height: none !important;
            overflow: visible !important;
        }
        #invoice-print-sheet {
            max-height: none !important;
            overflow: visible !important;
        }
        .invoice-copy-sheet { margin: 0 !important; }
        .invoice-copy-sheet.copy-customer { page-break-after: always; break-after: page; }
        .invoice-copy-sheet.copy-shop { display: block !important; page-break-after: auto; break-after: auto; }
        .invoice-copy-inner { min-height: 120mm; border: 1px solid #64748b !important; }
    }
</style>
@endpush

@section('content')
<div class="csi-window"
     x-data="creditSaleInvoice({
        accounts: @js($accounts),
        retailCustomers: @js($retailCustomers ?? []),
        products: @js($products),
        storeUrl: '{{ route('sale-invoices.store') }}',
        customerInvoicesUrlBase: '{{ url('sale-invoices/customer') }}',
        retailCustomerInvoicesUrlBase: '{{ url('retail-invoices/customers') }}',
        verifyPasswordUrl: '{{ route('sale-invoices.verify-password') }}',
        saleInvoicePdfUrlBase: '{{ url('sale-invoices') }}',
        invoiceType: '{{ $invoiceType ?? 'credit' }}',
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        exitUrl: '{{ route('dashboard.index', ['parent' => 'definitions']) }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="p-2 sm:p-3 flex-1">
        <!-- Form Title -->
        <div class="csi-title flex items-center justify-between gap-3">
            <span>{{ $invoiceTitle ?? 'Sale Invoice Form' }}</span>
            <span class="text-xs font-semibold text-slate-600">Date &amp; Time: {{ business_now()->format('d M Y, h:i A') }}</span>
        </div>

        <!-- Status / Error Banner -->
        <template x-if="statusMessage">
            <div class="mb-2 px-3 py-1.5 text-xs font-semibold rounded border"
                 :class="statusError ? 'bg-red-100 border-red-400 text-red-800' : 'bg-emerald-100 border-emerald-400 text-emerald-800'"
                 x-text="statusMessage"></div>
        </template>

        <!-- Top Customer & Teller Row -->
        <div class="flex flex-wrap items-start gap-4 mb-2 px-1">
            <div class="flex items-center gap-2 flex-1 min-w-[320px] max-w-[680px]">
                <label class="text-[13px] font-bold text-[#1d4ed8] whitespace-nowrap">Select Customer:</label>
                <template x-if="invoiceType === 'retail'">
                    <div class="flex-1 min-w-0 relative" @click.outside="retailCustomerDropdownOpen=false; retailCustomerHighlightIndex=-1">
                        <input id="csi_retail_customer_input" type="text" x-model="retailCustomerName"
                               @focus="openRetailCustomerDropdown()"
                               @click="openRetailCustomerDropdown()"
                               @input="onRetailCustomerSearchInput()"
                               @change="loadCustomerInvoices()"
                               @keydown.arrow-down.prevent="moveRetailCustomerHighlight(1)"
                               @keydown.arrow-up.prevent="moveRetailCustomerHighlight(-1)"
                               @keydown.enter.prevent="onRetailCustomerEnterKey()"
                               @keydown.escape="retailCustomerDropdownOpen=false; retailCustomerHighlightIndex=-1"
                               class="csi-customer-select w-full" style="padding-right: 26px;" placeholder="Search or enter walking customer name" autocomplete="off">
                        <button type="button" class="absolute inset-y-0 right-0 px-2 text-white/90" style="border:0;background:transparent;"
                                @click="toggleRetailCustomerDropdown()" aria-label="Toggle customer list">
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>
                        <div x-show="retailCustomerDropdownOpen" x-transition x-ref="retailCustomerDropdownList"
                             class="csi-dropdown-list absolute w-full bg-white border border-slate-400 shadow" style="display:none;left:0;top:100%;">
                            <template x-if="filteredRetailCustomers.length===0">
                                <div class="px-2 py-2 text-[12px] text-slate-500">No matching customer.</div>
                            </template>
                            <template x-for="(customer, idx) in filteredRetailCustomers" :key="customer.id">
                                <div :data-retail-customer-option-index="idx"
                                     class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                                     :class="retailCustomerHighlightIndex === idx ? 'bg-amber-100 font-semibold' : (String(selectedRetailCustomerId) === String(customer.id) ? 'bg-amber-50 font-semibold' : '')"
                                     @mouseenter="retailCustomerHighlightIndex = idx"
                                     @mousedown.prevent="selectRetailCustomer(customer)"
                                     x-text="formatRetailCustomerLabel(customer)"></div>
                            </template>
                        </div>
                    </div>
                </template>
                <template x-if="invoiceType !== 'retail'">
                    <div class="flex-1 min-w-0 relative" @click.outside="accountDropdownOpen=false; accountHighlightIndex=-1">
                        <input id="csi_account_input" type="text" x-model="accountSearch"
                               @focus="openAccountDropdown()"
                               @click="openAccountDropdown()"
                               @input="onAccountSearchInput()"
                               @keydown.arrow-down.prevent="moveAccountHighlight(1)"
                               @keydown.arrow-up.prevent="moveAccountHighlight(-1)"
                               @keydown.enter.prevent="onAccountEnterKey()"
                               @keydown.escape="accountDropdownOpen=false; accountHighlightIndex=-1"
                               class="csi-customer-select w-full" style="padding-right: 26px;" placeholder="Search or select customer" autocomplete="off">
                        <button type="button" class="absolute inset-y-0 right-0 px-2 text-white/90" style="border:0;background:transparent;"
                                @click="toggleAccountDropdown()" aria-label="Toggle customer list">
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>
                        <div x-show="accountDropdownOpen" x-transition x-ref="accountDropdownList"
                             class="csi-dropdown-list absolute w-full bg-white border border-slate-400 shadow" style="display:none;left:0;top:100%;">
                            <template x-if="filteredAccounts.length===0">
                                <div class="px-2 py-2 text-[12px] text-slate-500">No matching customer.</div>
                            </template>
                            <template x-for="(acc, idx) in filteredAccounts" :key="acc.id">
                                <div :data-account-option-index="idx"
                                     class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                                     :class="accountHighlightIndex === idx ? 'bg-amber-100 font-semibold' : (String(selectedAccountId) === String(acc.id) ? 'bg-amber-50 font-semibold' : '')"
                                     @mouseenter="accountHighlightIndex = idx"
                                     @mousedown.prevent="selectAccount(acc)"
                                     x-text="formatAccountLabel(acc)"></div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex items-start gap-2">
                <label class="text-[11px] font-bold text-slate-800 mt-1 whitespace-nowrap">Teller Name:</label>
                <div>
                    <input type="text" x-model="tellerName" class="csi-input w-40" placeholder="">
                    <div class="text-[13px] font-bold text-slate-900 mt-0.5" x-text="tellerBalance">0.00000</div>
                </div>
            </div>
        </div>

        <!-- Entry Row -->
        <div class="csi-entry-bar mb-2">
            <div class="flex flex-wrap items-end gap-2">
                <!-- Quantity -->
                <div class="w-20">
                    <label class="csi-label">Quantity</label>
                    <input type="number" :step="invoiceType === 'retail' ? 1 : 0.01" :min="invoiceType === 'retail' ? 1 : 0" x-model="entry.qty" @keydown.enter.prevent="addItem()" class="csi-input w-full text-center">
                </div>

                <!-- Type -->
                <div class="w-24">
                    <label class="csi-label">Type</label>
                    <select x-show="invoiceType !== 'retail'" x-model="entry.type" class="csi-select w-full">
                        <option value="CARTON" selected>CARTON</option>
                        <option value="PCS">PCS</option>
                    </select>
                    <div x-show="invoiceType === 'retail'" class="csi-select w-full flex items-center px-2">PCS</div>
                </div>

                <!-- Product -->
                <div class="flex-1 min-w-[280px]">
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-800 mb-0.5">
                        <span>Product:</span>
                        <span class="text-slate-600" x-text="invoiceType === 'retail' || entry.type === 'PCS' ? 'Qty (Shop, PCS): ' + selectedShopPcs : 'Qty (Godown): ' + selectedGodownCtns">Qty (Godown): 0</span>
                        <span x-show="invoiceType !== 'retail' && entry.type === 'CARTON'" class="text-slate-600">Shop PCS: <span x-text="selectedShopPcs">0</span></span>
                    </div>
                    <div class="relative" @click.outside="entry.productDropdownOpen=false; productHighlightIndex=-1">
                        <input id="csi_product_input"
                               type="text"
                               x-model="entry.productSearch"
                               @focus="openProductDropdown()"
                               @click="openProductDropdown()"
                               @input="onProductSearchInput()"
                               @keydown.arrow-down.prevent="moveProductHighlight(1)"
                               @keydown.arrow-up.prevent="moveProductHighlight(-1)"
                               @keydown.enter.prevent="onProductEnterKey()"
                               @keydown.escape="entry.productDropdownOpen=false; productHighlightIndex=-1"
                               class="csi-select w-full"
                               style="padding-right: 26px;"
                               placeholder="Search or select product"
                               autocomplete="off">
                        <button type="button" class="absolute inset-y-0 right-0 px-2 text-slate-500" style="border:0;background:transparent;"
                                @click="toggleProductDropdown()" aria-label="Toggle product list">
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>
                        <div x-show="entry.productDropdownOpen" x-transition x-ref="productDropdownList"
                             class="csi-dropdown-list absolute w-full bg-white border border-slate-400 shadow" style="display:none;left:0;top:100%;">
                            <template x-if="filteredProducts.length===0">
                                <div class="px-2 py-2 text-[12px] text-slate-500">No matching product.</div>
                            </template>
                            <template x-for="(prod, idx) in filteredProducts" :key="prod.id">
                                <div :data-product-option-index="idx"
                                     class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                                     :class="productHighlightIndex === idx ? 'bg-amber-100 font-semibold' : (String(entry.productId) === String(prod.id) ? 'bg-amber-50 font-semibold' : '')"
                                     @mouseenter="productHighlightIndex = idx"
                                     @mousedown.prevent="selectProduct(prod)"
                                     x-text="prod.name + (prod.pcs ? ' -[' + prod.pcs + ']' : '')"></div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Colour -->
                <div class="w-28">
                    <label class="csi-label">Colour</label>
                    <select x-model="entry.colourId" @change="onColourChange()" class="csi-select w-full">
                        <option value="">-- Colour --</option>
                        <template x-for="col in availableColours" :key="col.id">
                            <option :value="col.id" x-text="col.colour"></option>
                        </template>
                    </select>
                </div>

                <!-- Rate -->
                <div class="w-24">
                    <label class="csi-label text-center">Rate</label>
                    <input type="number" step="0.01" min="0" x-model="entry.rate" @keydown.enter.prevent="addItem()" class="csi-input w-full text-right">
                </div>

                <!-- Add Button -->
                <div>
                    <button type="button" @click="addItem()" class="csi-win-btn h-[26px] px-3">
                        <i class="fas fa-plus text-emerald-600 text-xs"></i>
                        <span>Add</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Body: Items Grid (Left) + Summary & Buttons (Right) -->
        <div class="flex flex-col lg:flex-row gap-3 items-stretch">
            <!-- Left: Items Grid -->
            <div class="flex-1 min-w-0 csi-grid-wrap">
                <table class="csi-table">
                    <thead>
                        <tr>
                            <th class="w-10 text-center">Sr#</th>
                            <th class="w-16">Qty</th>
                            <th class="w-24">Type</th>
                            <th>Product Name</th>
                            <th class="w-24">Colour</th>
                            <th class="w-20 text-right">Rate</th>
                            <th class="w-24 text-right">Total(Rs)</th>
                            <th class="w-16 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr>
                                <td class="csi-sr-cell" x-text="index + 1"></td>
                                <td x-text="item.qty"></td>
                                <td x-text="item.type"></td>
                                <td x-text="item.productName"></td>
                                <td x-text="item.colour"></td>
                                <td class="text-right" x-text="Number(item.rate).toFixed(0)"></td>
                                <td class="text-right font-semibold" x-text="Number(item.total).toFixed(0)"></td>
                                <td class="text-center">
                                    <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-800 font-bold text-xs cursor-pointer" title="Remove">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Right: Summary & Actions -->
            <div class="w-full lg:w-[350px] lg:flex-shrink-0 flex flex-col justify-start py-1">
                <div class="space-y-2">
                    <div class="flex items-center justify-end gap-2">
                        <label class="text-[12px] font-bold text-slate-900 whitespace-nowrap">Total Amount:</label>
                        <input type="text" readonly :value="formatMoney(totalAmount)" class="csi-summary-input">
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <label class="text-[12px] font-bold text-slate-900 whitespace-nowrap">Discount:</label>
                        <input type="number" step="0.01" min="0" :max="totalAmount" x-model="discount" @input="clampDiscount()" class="csi-summary-input editable">
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <label class="text-[12px] font-bold text-slate-900 whitespace-nowrap">Other Expenses:</label>
                        <input type="number" step="0.01" min="0" x-model="otherExpenses" @input="clampOtherExpenses()" class="csi-summary-input editable">
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <label class="text-[12px] font-bold text-slate-900 whitespace-nowrap">Grand Total:</label>
                        <input type="text" readonly :value="formatMoney(grandTotal)" class="csi-summary-input">
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <label class="text-[12px] font-bold text-slate-900 whitespace-nowrap">Adj. Amount:</label>
                        <input type="number" step="0.01" min="0" :max="grandTotal" x-model="adjAmount" @input="clampAdjAmount()" class="csi-summary-input editable">
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <label class="text-[12px] font-bold text-slate-900 whitespace-nowrap">Net Amount:</label>
                        <input type="text" readonly :value="formatMoney(netAmount, 0)" class="csi-summary-input font-extrabold">
                    </div>
                </div>

                <div class="mt-3 space-y-2.5">
                    <div class="flex items-center justify-around text-[12px] font-bold text-slate-900">
                        <span>CTNs: <span x-text="totalCtns">0</span></span>
                        <span>PCs: <span x-text="totalPcs">0</span></span>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2">
                        <button type="button" @click="confirmSave()" :disabled="saving" class="csi-win-btn">
                            <i class="fas fa-save text-slate-600"></i>
                            <span x-text="saving ? 'Saving...' : 'Save'"></span>
                        </button>
                        <button type="button" @click="resetForm()" class="csi-win-btn">
                            <i class="fas fa-sync-alt text-blue-600"></i>
                            <span>Refresh</span>
                        </button>
                        <a :href="exitUrl" class="csi-win-btn text-decoration-none">
                            <i class="fas fa-times-circle text-red-600"></i>
                            <span>Exit</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Detail Modal (Same Sale Invoice Design) -->
    <template x-if="viewingInvoice">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-3" @keydown.escape.window="viewingInvoice = null">
            <div class="w-full max-w-5xl bg-[#d8e2ee] border-2 border-[#64748b] shadow-2xl">
                <!-- Title Bar -->
                <div class="bg-[#1e3a5f] text-white px-3 py-1.5 flex items-center justify-between text-xs font-bold">
                    <span>Sale Invoice Detail — Inv #<span x-text="viewingInvoice.id"></span></span>
                    <button type="button" @click="viewingInvoice = null" class="text-white/80 hover:text-white cursor-pointer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-3">
                    <!-- Top Info Row -->
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
                        <div class="flex items-center gap-2 flex-1 min-w-[260px]">
                            <span class="text-[12px] font-bold text-[#1d4ed8] whitespace-nowrap">Customer:</span>
                            <div class="csi-customer-select flex-1 flex items-center" x-text="viewingInvoice.customer_name"></div>
                        </div>
                        <div class="flex items-center gap-4 text-[12px] font-bold text-slate-800">
                            <span>Teller: <span class="font-semibold" x-text="viewingInvoice.teller_name || '-'"></span></span>
                            <span>Date &amp; Time: <span class="font-semibold" x-text="formatDateTime(viewingInvoice.created_at)"></span></span>
                        </div>
                    </div>

                    <!-- Body: Items Grid + Summary -->
                    <div class="flex flex-col lg:flex-row gap-3 items-stretch">
                        <div class="flex-1 min-w-0 csi-grid-wrap !h-72">
                            <table class="csi-table">
                                <thead>
                                    <tr>
                                        <th class="w-10 text-center">Sr#</th>
                                        <th class="w-16">Qty</th>
                                        <th class="w-24">Type</th>
                                        <th>Product Name</th>
                                        <th class="w-24">Colour</th>
                                        <th class="w-20 text-right">Rate</th>
                                        <th class="w-24 text-right">Total(Rs)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item, idx) in (viewingInvoice.items || [])" :key="item.id || idx">
                                        <tr>
                                            <td class="csi-sr-cell" x-text="idx + 1"></td>
                                            <td x-text="Number(item.qty)"></td>
                                            <td x-text="item.type"></td>
                                            <td x-text="item.product_name"></td>
                                            <td x-text="item.colour || '-'"></td>
                                            <td class="text-right" x-text="Number(item.rate).toFixed(0)"></td>
                                            <td class="text-right font-semibold" x-text="Number(item.total).toFixed(0)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="w-full lg:w-[330px] lg:flex-shrink-0 flex flex-col justify-between py-1">
                            <div class="space-y-2">
                                <div class="flex items-center justify-end gap-2">
                                    <label class="text-[12px] font-bold text-slate-900">Total Amount:</label>
                                    <input type="text" readonly :value="formatMoney(viewingInvoice.total_amount)" class="csi-summary-input">
                                </div>
                                <div class="flex items-center justify-end gap-2">
                                    <label class="text-[12px] font-bold text-slate-900">Discount:</label>
                                    <input type="text" readonly :value="formatMoney(viewingInvoice.discount)" class="csi-summary-input">
                                </div>
                                <div class="flex items-center justify-end gap-2">
                                    <label class="text-[12px] font-bold text-slate-900">Other Expenses:</label>
                                    <input type="text" readonly :value="formatMoney(viewingInvoice.other_expenses)" class="csi-summary-input">
                                </div>
                                <div class="flex items-center justify-end gap-2">
                                    <label class="text-[12px] font-bold text-slate-900">Grand Total:</label>
                                    <input type="text" readonly :value="formatMoney(viewingInvoice.grand_total)" class="csi-summary-input">
                                </div>
                                <div class="flex items-center justify-end gap-2">
                                    <label class="text-[12px] font-bold text-slate-900">Adj. Amount:</label>
                                    <input type="text" readonly :value="formatMoney(viewingInvoice.adj_amount)" class="csi-summary-input">
                                </div>
                                <div class="flex items-center justify-end gap-2">
                                    <label class="text-[12px] font-bold text-slate-900">Net Amount:</label>
                                    <input type="text" readonly :value="formatMoney(viewingInvoice.net_amount, 0)" class="csi-summary-input font-extrabold">
                                </div>
                            </div>

                            <div class="mt-1 space-y-3">
                                <div class="flex items-center justify-around text-[12px] font-bold text-slate-900">
                                    <span>CTNs: <span x-text="Number(viewingInvoice.total_ctns || 0)">0</span></span>
                                    <span>PCs: <span x-text="Number(viewingInvoice.total_pcs || 0)">0</span></span>
                                </div>
                                <div class="flex justify-end">
                                    <button type="button" @click="viewingInvoice = null" class="csi-win-btn">
                                        <i class="fas fa-times-circle text-red-600"></i>
                                        <span>Close</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preview Footer -->
                <div class="no-print bg-[#e2e8f0] border-t border-[#94a3b8] px-4 py-2 flex items-center justify-end gap-2">
                    <button type="button" @click="window.print()" class="csi-win-btn !h-[28px] !px-4">
                        <i class="fas fa-print text-blue-700"></i>
                        <span>Print</span>
                    </button>
                    <button type="button" @click="showPrintPreview = false" class="csi-win-btn !h-[28px] !px-4">
                        <i class="fas fa-times text-red-600"></i>
                        <span>Close</span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- Confirm Save Modal (AFTAB TRADERS) -->
    <template x-if="showConfirmSave">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40" @keydown.escape.window="showConfirmSave = false">
            <div class="w-[330px] bg-[#eceef1] border-2 border-[#334155] shadow-2xl">
                <div class="bg-[#1f2937] text-white px-2.5 py-1 text-[11px] font-semibold tracking-wide">
                    AFTAB TRADERS
                </div>
                <div class="p-4">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 rounded-full bg-[#1d63b8] text-white flex items-center justify-center text-lg font-bold shrink-0 shadow-inner border border-[#60a5fa]">
                            ?
                        </div>
                        <div class="text-[12px] font-medium text-slate-900"
                             x-text="invoiceType === 'retail' ? 'Are you sure to Add Retail Invoice ?' : 'Are you sure to Add Sale Invoice ?'">
                        </div>
                    </div>
                    <div class="flex items-center justify-center gap-3">
                        <button type="button" @click="showConfirmSave = false; saveInvoice()" class="csi-win-btn w-20 !h-[26px]">
                            Yes
                        </button>
                        <button type="button" @click="showConfirmSave = false" class="csi-win-btn w-20 !h-[26px] !border-[#38bdf8] !bg-gradient-to-b !from-[#e0f2fe] !to-[#bae6fd]">
                            No
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Password Confirmation Modal (InvoicePreviewForm) -->
    <template x-if="showPasswordModal">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45" @keydown.escape.window="showPasswordModal = false">
            <div class="w-[360px] bg-[#eceef1] border-2 border-[#334155] shadow-2xl">
                <div class="bg-gradient-to-r from-[#1f2937] to-[#374151] text-white px-2.5 py-1 flex items-center justify-between text-[11px] font-semibold">
                    <div class="flex items-center gap-1.5">
                        <i class="fas fa-lock text-amber-400"></i>
                        <span>InvoicePreviewForm</span>
                    </div>
                    <button type="button" @click="showPasswordModal = false" class="text-white/80 hover:text-white cursor-pointer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-4">
                    <div class="text-center text-[20px] font-bold text-[#334155] mb-3 tracking-tight">
                        Password Confirmation
                    </div>

                    <template x-if="passwordError">
                        <div class="mb-2 px-2 py-1 text-[11px] font-semibold bg-red-100 border border-red-400 text-red-700" x-text="passwordError"></div>
                    </template>

                    <div class="flex items-center gap-2 mb-4">
                        <label class="text-[12px] font-bold text-slate-800 whitespace-nowrap">Enter Password:</label>
                        <input type="password"
                               x-model="confirmPassword"
                               @keydown.enter.prevent="submitPasswordConfirmation()"
                               class="csi-input flex-1 !h-[26px]"
                               autofocus>
                        <span class="text-red-600 font-bold text-sm">*</span>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" @click="submitPasswordConfirmation()" :disabled="verifyingPassword" class="csi-win-btn w-24 !h-[28px]">
                            <i class="fas fa-check text-emerald-600"></i>
                            <span x-text="verifyingPassword ? 'Checking...' : 'OK'"></span>
                        </button>
                        <button type="button" @click="showPasswordModal = false" class="csi-win-btn w-24 !h-[28px]">
                            <i class="fas fa-times-circle text-red-600"></i>
                            <span>Exit</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Invoice Print Preview Modal -->
    <template x-if="showPrintPreview && printInvoice">
        <div class="fixed inset-0 z-[1100] flex items-center justify-center bg-slate-900/60 p-4 overflow-y-auto" @keydown.escape.window="showPrintPreview = false">
            <div class="print-modal-box w-full max-w-4xl bg-white border-2 border-[#1e3a5f] shadow-2xl flex flex-col max-h-[calc(100vh-2rem)] overflow-hidden">
                <div class="no-print shrink-0 bg-[#1e3a5f] text-white px-3 py-1.5 flex items-center justify-between text-xs font-bold">
                    <span>Invoice Print Preview — #<span x-text="printInvoice.id"></span> (2 Copies)</span>
                    <button type="button" @click="showPrintPreview = false" class="text-white/80 hover:text-white"><i class="fas fa-times"></i></button>
                </div>

                <div id="invoice-print-sheet" class="flex-1 min-h-0 overflow-y-auto p-4 bg-white text-slate-900 font-sans">
                    <template x-for="copyType in ['customer','shop']" :key="copyType">
                        <div class="invoice-copy-sheet" :class="copyType === 'customer' ? 'copy-customer' : 'copy-shop'">
                            <div class="invoice-copy-inner border border-slate-500 p-4">
                                <div class="flex items-start justify-between gap-6 mb-2">
                                    <div class="w-1/2">
                                        <div class="bg-[#0b3d75] text-white text-center py-2 px-4 text-2xl font-extrabold tracking-wide">AFTAB TRADERS</div>
                                        <div class="text-center mt-0.5 text-[24px] leading-none font-black tracking-[0.24em] text-white select-none" style="-webkit-text-stroke: 1.5px #1e293b; transform: scaleX(1.08);">
                                            POWER<sup class="text-[10px] font-bold tracking-normal" style="-webkit-text-stroke: 0px #1e293b;">Ar</sup>
                                        </div>
                                        <div class="mt-1 text-center text-[11px] font-bold text-slate-700 uppercase" x-text="copyType === 'customer' ? 'Customer Invoice' : ''"></div>
                                    </div>

                                    <div class="w-1/2">
                                        <div class="bg-[#0b3d75] text-white text-center py-1 px-3 text-sm font-bold mb-1.5">{{ $printTitle ?? 'Sale Invoice' }}</div>
                                        <table class="w-full text-[12px]">
                                            <tr><td class="font-bold w-28 py-0.5">Invoice No:</td><td class="font-semibold" x-text="printInvoice.id"></td></tr>
                                            <tr><td class="font-bold py-0.5">Date &amp; Time:</td><td x-text="formatDateTime(printInvoice.created_at)"></td></tr>
                                            <tr><td class="font-bold py-0.5">User Name:</td><td class="uppercase" x-text="currentUserName"></td></tr>
                                            <tr><td class="font-bold py-0.5">Teller Name:</td><td x-text="printInvoice.teller_name || ''"></td></tr>
                                        </table>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 bg-[#6b7280] text-white px-2 py-0.5 text-[12px] font-bold">
                                    <div>Customer ID</div>
                                    <div class="text-center">Customer Name</div>
                                    <div class="text-right">City</div>
                                </div>
                                <div class="grid grid-cols-3 px-2 py-1.5 text-[14px] font-extrabold uppercase tracking-wide mb-2 border-b border-slate-300 text-slate-900">
                                    <div x-text="printMeta.customer_id || '-'"></div>
                                    <div class="text-center" x-text="printInvoice.customer_name"></div>
                                    <div class="text-right" x-text="printMeta.customer_city || '-'"></div>
                                </div>

                                <table class="w-full border-collapse text-[12px] mb-3">
                                    <thead>
                                        <tr class="bg-[#0b3d75] text-white">
                                            <th class="border border-[#0b3d75] px-2 py-1 text-center w-12">Sr#</th>
                                            <th class="border border-[#0b3d75] px-2 py-1 text-center w-16">Qty</th>
                                            <th class="border border-[#0b3d75] px-2 py-1 text-center w-24">Type</th>
                                            <th class="border border-[#0b3d75] px-2 py-1 text-left">Product Name</th>
                                            <th class="border border-[#0b3d75] px-2 py-1 text-right w-24" x-show="copyType === 'customer'">Rate</th>
                                            <th class="border border-[#0b3d75] px-2 py-1 text-right w-28" x-show="copyType === 'customer'">Total Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="(item, idx) in (printInvoice.items || [])" :key="copyType + '-' + (item.id || idx)">
                                            <tr class="border-b border-slate-300">
                                                <td class="border-x border-slate-300 px-2 py-1 text-center font-bold" x-text="idx + 1"></td>
                                                <td class="border-x border-slate-300 px-2 py-1 text-center" x-text="Number(item.qty)"></td>
                                                <td class="border-x border-slate-300 px-2 py-1 text-center" x-text="item.type"></td>
                                                <td class="border-x border-slate-300 px-2 py-1" x-text="item.product_name + (item.colour ? ' - ' + item.colour : '')"></td>
                                                <td class="border-x border-slate-300 px-2 py-1 text-right" x-show="copyType === 'customer'" x-text="formatMoney(item.rate)"></td>
                                                <td class="border-x border-slate-300 px-2 py-1 text-right font-semibold" x-show="copyType === 'customer'" x-text="formatMoney(item.total)"></td>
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
                                        <div class="pt-2 font-bold text-[13px]">Total Packing: CTN:<span x-text="Number(printInvoice.total_ctns || 0)">0</span> , PCS:<span x-text="Number(printInvoice.total_pcs || 0)">0</span></div>
                                        <div class="pt-8"><div class="w-40 border-t border-slate-800 text-center text-[11px] font-bold pt-0.5">Signature</div></div>
                                    </div>

                                    <div class="w-72">
                                        <template x-if="copyType === 'customer'">
                                            <div class="space-y-1">
                                                <div class="flex justify-between"><span class="font-bold">Total Amount:</span><span x-text="formatMoney(printInvoice.total_amount)"></span></div>
                                                <div class="flex justify-between"><span class="font-bold">Discount:</span><span x-text="formatMoney(printInvoice.discount)"></span></div>
                                                <div class="flex justify-between"><span class="font-bold">Other Amount:</span><span x-text="formatMoney(printInvoice.other_expenses)"></span></div>
                                                <div class="flex justify-between"><span class="font-bold">Grand Total:</span><span x-text="formatMoney(printInvoice.grand_total)"></span></div>
                                                <div class="flex justify-between"><span class="font-bold">Adj. Amount:</span><span x-text="formatMoney(printInvoice.adj_amount)"></span></div>
                                                <div class="flex justify-between font-bold text-[13px] pt-0.5 border-t border-slate-300"><span>Net Amount:</span><span x-text="formatMoney(printInvoice.net_amount, 0)"></span></div>
                                                <div class="mt-2 border-t border-slate-500 pt-2 space-y-1">
                                                    <div class="flex justify-between"><span class="font-bold">Previous Balance:</span><span x-text="formatMoney(printMeta.previous_balance)"></span></div>
                                                    <div class="flex justify-between font-bold"><span>Current Balance:</span><span x-text="formatMoney(printMeta.current_balance)"></span></div>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="copyType === 'shop'">
                                            <div class="pt-1 text-[11px] font-bold text-slate-500 uppercase"></div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="no-print shrink-0 bg-[#e2e8f0] border-t border-[#94a3b8] px-4 py-2 flex items-center justify-end gap-2">
                    <button type="button" x-show="invoiceType === 'credit'" @click="sendSaleInvoiceToWhatsApp()" :disabled="sendingWhatsApp" class="csi-win-btn !h-[28px] !px-4 disabled:opacity-60"><i class="fab fa-whatsapp text-green-700"></i><span x-text="sendingWhatsApp ? 'Sending…' : 'Send Sale Invoice to WhatsApp'"></span></button>
                    <button type="button" @click="window.print()" class="csi-win-btn !h-[28px] !px-4"><i class="fas fa-print text-blue-700"></i><span>Print</span></button>
                    <button type="button" @click="showPrintPreview = false" class="csi-win-btn !h-[28px] !px-4"><i class="fas fa-times text-red-600"></i><span>Close</span></button>
                </div>
            </div>
        </div>
    </template>
</div></div>
@endsection

@push('custom-scripts')
<script>
function creditSaleInvoice(config) {
    return {
        accounts: config.accounts || [],
        retailCustomers: config.retailCustomers || [],
        products: config.products || [],
        storeUrl: config.storeUrl,
        customerInvoicesUrlBase: config.customerInvoicesUrlBase,
        retailCustomerInvoicesUrlBase: config.retailCustomerInvoicesUrlBase,
        verifyPasswordUrl: config.verifyPasswordUrl,
        saleInvoicePdfUrlBase: config.saleInvoicePdfUrlBase,
        invoiceType: config.invoiceType || 'credit',
        currentUserName: config.currentUserName,
        exitUrl: config.exitUrl,
        csrfToken: config.csrfToken,

        selectedAccountId: '',
        accountSearch: '',
        accountDropdownOpen: false,
        accountHighlightIndex: -1,
        selectedRetailCustomerId: '',
        retailCustomerName: '',
        retailCustomerDropdownOpen: false,
        retailCustomerHighlightIndex: -1,
        productHighlightIndex: -1,
        customerInvoices: [],
        invoiceSearch: '',
        loadingInvoices: false,
        viewingInvoice: null,
        showConfirmSave: false,
        showPasswordModal: false,
        confirmPassword: '',
        passwordError: '',
        verifyingPassword: false,
        lastSavedInvoice: null,
        showPrintPreview: false,
        printInvoice: null,
        printMeta: { customer_id: '', customer_city: '', previous_balance: 0, current_balance: 0, whatsapp_number: '' },
        tellerName: '',
        tellerBalance: '0.00000',
        discount: '',
        otherExpenses: '',
        adjAmount: '0.00',
        items: [],
        saving: false,
        statusMessage: '',
        statusError: false,
        statusTimer: null,
        sendingWhatsApp: false,

        entry: {
            qty: '',
            type: config.invoiceType === 'retail' ? 'PCS' : 'CARTON',
            productId: '',
            productSearch: '',
            productDropdownOpen: false,
            colourId: '',
            rate: ''
        },

        get filteredCustomerInvoices() {
            const q = this.invoiceSearch.trim().toLowerCase();
            if (!q) return this.customerInvoices;
            if (/^\d+$/.test(q)) {
                return this.customerInvoices.filter(inv => String(inv.id) === q);
            }
            return this.customerInvoices.filter(inv =>
                (inv.items || []).some(item =>
                    (item.product_name && item.product_name.toLowerCase().includes(q)) ||
                    (item.colour && item.colour.toLowerCase().includes(q))
                )
            );
        },

        get selectedProduct() {
            return this.products.find(p => String(p.id) === String(this.entry.productId)) || null;
        },

        get filteredProducts() {
            const selected = this.selectedProduct;
            const selectedLabel = selected ? String(selected.name + (selected.pcs ? ' -[' + selected.pcs + ']' : '')).trim().toLowerCase() : '';
            const rawTerm = String(this.entry.productSearch || '').trim().toLowerCase();
            // The input keeps the selected product visible. While it is showing
            // that label, list every product instead of filtering by it.
            const term = (selected && rawTerm === selectedLabel) ? '' : rawTerm;

            return this.products.filter(prod => {
                if (!term) return true;
                const name = String(prod.name || '').toLowerCase();
                const pcs = String(prod.pcs ?? '').toLowerCase();
                return name.includes(term) || pcs.includes(term);
            });
        },

        selectProduct(prod) {
            this.entry.productId = prod ? String(prod.id) : '';
            this.entry.productSearch = prod ? (prod.name + (prod.pcs ? ' -[' + prod.pcs + ']' : '')) : '';
            this.entry.productDropdownOpen = false;
            this.productHighlightIndex = -1;
            this.onProductChange();
        },

        openProductDropdown() {
            this.entry.productDropdownOpen = true;
            const list = this.filteredProducts;
            const selectedIdx = list.findIndex(prod => String(prod.id) === String(this.entry.productId));
            this.productHighlightIndex = selectedIdx >= 0 ? selectedIdx : (list.length > 0 ? 0 : -1);
            this.$nextTick(() => this.scrollHighlightedOptionIntoView(this.$refs.productDropdownList, 'data-product-option-index', this.productHighlightIndex));
        },

        toggleProductDropdown() {
            if (this.entry.productDropdownOpen) {
                this.entry.productDropdownOpen = false;
                this.productHighlightIndex = -1;
            } else {
                this.openProductDropdown();
                this.$nextTick(() => {
                    const input = document.getElementById('csi_product_input');
                    if (input) input.focus();
                });
            }
        },

        moveProductHighlight(direction) {
            if (!this.entry.productDropdownOpen) {
                this.openProductDropdown();
                return;
            }
            const total = this.filteredProducts.length;
            if (total === 0) {
                this.productHighlightIndex = -1;
                return;
            }
            let next = this.productHighlightIndex + direction;
            if (next < 0) next = total - 1;
            if (next >= total) next = 0;
            this.productHighlightIndex = next;
            this.$nextTick(() => this.scrollHighlightedOptionIntoView(this.$refs.productDropdownList, 'data-product-option-index', this.productHighlightIndex));
        },

        onProductEnterKey() {
            if (this.entry.productDropdownOpen && this.productHighlightIndex >= 0) {
                const prod = this.filteredProducts[this.productHighlightIndex];
                if (prod) {
                    this.selectProduct(prod);
                    return;
                }
            }
            this.addItem();
        },

        scrollHighlightedOptionIntoView(container, attrName, index) {
            if (!container || index < 0) {
                return;
            }
            const option = container.querySelector('[' + attrName + '="' + index + '"]');
            if (option && typeof option.scrollIntoView === 'function') {
                option.scrollIntoView({ block: 'nearest' });
            }
        },

        onProductSearchInput() {
            this.entry.productDropdownOpen = true;
            const term = String(this.entry.productSearch || '').trim().toLowerCase();
            const selected = this.selectedProduct;
            const selectedLabel = selected ? String(selected.name + (selected.pcs ? ' -[' + selected.pcs + ']' : '')) : '';
            if (!term) {
                this.entry.productId = '';
                this.entry.colourId = '';
                this.entry.rate = '';
            } else if (this.entry.productId && term.toLowerCase() !== selectedLabel.toLowerCase()) {
                this.entry.productId = '';
                this.entry.colourId = '';
                this.entry.rate = '';
            }
            this.productHighlightIndex = this.filteredProducts.length > 0 ? 0 : -1;
        },

        get availableColours() {
            return this.selectedProduct ? (this.selectedProduct.colours || []) : [];
        },

        get selectedGodownCtns() {
            if (!this.selectedProduct) return 0;
            const col = this.availableColours.find(c => String(c.id) === String(this.entry.colourId));
            return col ? Number(col.qty_godown || 0) : 0;
        },
        get selectedShopPcs() {
            if (!this.selectedProduct) return 0;
            const col = this.availableColours.find(c => String(c.id) === String(this.entry.colourId));
            return col ? Math.floor(Number(col.qty_shop || 0) + 0.000001) : 0;
        },
        cartonsUsed(colourId) {
            return this.items
                .filter(i => i.type === 'CARTON' && String(i.product_colour_id) === String(colourId))
                .reduce((sum, i) => sum + Number(i.qty || 0), 0);
        },

        pcsUsed(colourId) {
            return this.items
                .filter(i => i.type !== 'CARTON' && String(i.product_colour_id) === String(colourId))
                .reduce((sum, i) => sum + Number(i.qty || 0), 0);
        },

        get totalAmount() {
            return this.items.reduce((sum, item) => sum + Number(item.total || 0), 0);
        },

        get grandTotal() {
            return Math.max(0, this.totalAmount - Number(this.discount || 0) + Number(this.otherExpenses || 0));
        },

        get netAmount() {
            return Math.max(0, this.grandTotal - Number(this.adjAmount || 0));
        },

        roundAmount(value) {
            const number = Number(value || 0);
            return Number.isFinite(number) ? Math.round(number * 100) / 100 : 0;
        },

        clampDiscount() {
            if (this.discount === '' || this.discount === null) {
                this.clampAdjAmount();
                return;
            }
            const max = Math.max(0, this.roundAmount(this.totalAmount));
            let value = this.roundAmount(this.discount);
            if (value < 0) value = 0;
            if (value > max) value = max;
            this.discount = value;
            this.clampAdjAmount();
        },

        clampOtherExpenses() {
            if (this.otherExpenses === '' || this.otherExpenses === null) {
                this.clampAdjAmount();
                return;
            }
            this.otherExpenses = Math.max(0, this.roundAmount(this.otherExpenses));
            this.clampAdjAmount();
        },

        clampAdjAmount() {
            if (this.adjAmount === '' || this.adjAmount === null) {
                return;
            }
            const max = Math.max(0, this.roundAmount(this.grandTotal));
            let value = this.roundAmount(this.adjAmount);
            if (value < 0) value = 0;
            if (value > max) value = max;
            this.adjAmount = value;
        },

        get totalCtns() {
            return this.items
                .filter(i => i.type === 'CARTON')
                .reduce((sum, i) => sum + Number(i.qty || 0), 0);
        },

        get totalPcs() {
            return this.items
                .filter(i => i.type !== 'CARTON')
                .reduce((sum, i) => sum + Number(i.qty || 0), 0);
        },

        onProductChange() {
            this.entry.colourId = '';
            // Rate is always entered manually by the user for each invoice item.
            this.entry.rate = '';
            if (this.selectedProduct && this.availableColours.length > 0) {
                this.entry.colourId = String(this.availableColours[0].id);
            }
        },

        onColourChange() {
            // Selecting a colour never auto-fills the rate.
        },

        addItem() {
            this.statusMessage = '';
            const qty = Number(this.entry.qty);
            const rate = Number(this.entry.rate);

            if (!qty || qty <= 0) {
                this.showStatus('Please enter a valid Quantity.', true);
                return;
            }
            if (this.invoiceType === 'retail' && !Number.isInteger(qty)) {
                this.showStatus('Retail invoice quantity must be a whole number of PCS.', true);
                return;
            }
            if (!this.selectedProduct) {
                this.showStatus('Please select a Product.', true);
                return;
            }
            if (isNaN(rate) || rate < 0) {
                this.showStatus('Please enter a valid Rate.', true);
                return;
            }

            const col = this.availableColours.find(c => String(c.id) === String(this.entry.colourId));

            if (this.entry.type === 'CARTON') {
                if (!col) {
                    this.showStatus('Insufficient carton stock. Please add stock before generating the invoice.', true);
                    return;
                }
                const availableCartons = Math.max(0, this.selectedGodownCtns - this.cartonsUsed(col.id));
                if (qty > availableCartons) {
                    this.showStatus('Insufficient carton stock. Please add stock before generating the invoice.', true);
                    return;
                }
            } else {
                if (this.invoiceType === 'retail' && !col) {
                    this.showStatus('Select a colour with Shop stock for a retail invoice.', true);
                    return;
                }
                const availablePcs = Math.max(0, this.selectedShopPcs - this.pcsUsed(col.id));
                if (qty > availablePcs) {
                    this.showStatus(`Insufficient Shop PCS stock. Available quantity is ${availablePcs}.`, true);
                    return;
                }
            }

            // Total = Qty x Product PCS x Rate (PCS is saved on the product record).
            const productPcs = Number(this.selectedProduct.pcs || 0);
            const total = qty * productPcs * rate;

            this.items.push({
                product_id: this.selectedProduct.id,
                product_colour_id: col ? col.id : null,
                qty: qty,
                type: this.entry.type,
                productName: this.selectedProduct.name + (this.selectedProduct.pcs ? ' -[' + this.selectedProduct.pcs + ']' : ''),
                colour: col ? col.colour : '',
                rate: rate,
                total: total
            });

            // Reset all entry fields after a successful add.
            this.entry.qty = '';
            this.entry.type = this.invoiceType === 'retail' ? 'PCS' : 'CARTON';
            this.entry.productId = '';
            this.entry.productSearch = '';
            this.entry.productDropdownOpen = false;
            this.productHighlightIndex = -1;
            this.entry.colourId = '';
            this.entry.rate = '';
        },

        removeItem(index) {
            this.items.splice(index, 1);
            this.clampDiscount();
            this.clampAdjAmount();
        },

        formatMoney(val, decimals = 2) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        },

        showStatus(msg, isError = false) {
            this.statusMessage = msg;
            this.statusError = isError;
            if (this.statusTimer) {
                clearTimeout(this.statusTimer);
            }
            this.statusTimer = setTimeout(() => {
                this.statusMessage = '';
            }, 3000);
        },

        pakistanWhatsAppNumber(value) {
            let digits = String(value || '').replace(/\D/g, '');
            if (digits.startsWith('0092')) digits = digits.slice(2);
            else if (digits.startsWith('0')) digits = '92' + digits.slice(1);
            else if (!digits.startsWith('92')) digits = '92' + digits;
            return /^923\d{9}$/.test(digits) ? digits : '';
        },

        sendSaleInvoiceToWhatsApp() {
            if (this.invoiceType !== 'credit' || !this.printInvoice?.id) return;
            if (!this.pakistanWhatsAppNumber(this.printMeta.whatsapp_number)) {
                this.showStatus('This customer has no valid Pakistan WhatsApp number in their account record.', true);
                return;
            }

            this.sendingWhatsApp = true;
            try {
                const whatsappNumber = this.pakistanWhatsAppNumber(this.printMeta.whatsapp_number);
                const customerName = String(this.printInvoice.customer_name || 'Customer').trim();
                const message = `Dear *${customerName},*\nGreetings from *AFTAB TRADERS – Decorations & Made in China Lights!*\nThank you for choosing *AFTAB TRADERS*. We truly value your trust and support.\n\nWe sincerely appreciate your business and look forward to serving you with quality products and reliable service in the future.\n\nWith Best Regards,\n*Danish Aftab*`;
                window.open('https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(message), '_blank', 'noopener');

                const download = document.createElement('a');
                download.href = this.saleInvoicePdfUrlBase + '/' + encodeURIComponent(this.printInvoice.id) + '/pdf';
                document.body.appendChild(download);
                download.click();
                download.remove();
                this.showStatus('Invoice PDF downloaded. Select it from Downloads to attach and send in WhatsApp.', false);
            } finally {
                this.sendingWhatsApp = false;
            }
        },

        resetForm() {
            this.selectedAccountId = '';
            this.accountSearch = '';
            this.accountDropdownOpen = false;
            this.accountHighlightIndex = -1;
            this.selectedRetailCustomerId = '';
            this.retailCustomerName = '';
            this.retailCustomerDropdownOpen = false;
            this.retailCustomerHighlightIndex = -1;
            this.productHighlightIndex = -1;
            this.customerInvoices = [];
            this.tellerName = '';
            this.discount = '';
            this.otherExpenses = '';
            this.adjAmount = '0.00';
            this.items = [];
            this.entry = { qty: '', type: this.invoiceType === 'retail' ? 'PCS' : 'CARTON', productId: '', productSearch: '', productDropdownOpen: false, colourId: '', rate: '' };
            this.statusMessage = '';
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            return new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Karachi', day: '2-digit', month: 'long', year: 'numeric'
            }).format(new Date(dateStr)).replace(/ /g,'-');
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

        formatAccountLabel(acc) {
            if (!acc) return '';
            const name = String(acc.name || acc.account_title || '').trim();
            const city = String(acc.city || '').trim();
            return city ? (name + ' - ' + city) : name;
        },

        formatRetailCustomerLabel(customer) {
            if (!customer) return '';
            const name = String(customer.name || '').trim();
            const city = String(customer.city || '').trim();
            return city ? (name + ' - ' + city) : name;
        },

        get filteredAccounts() {
            const selected = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            const selectedLabel = this.formatAccountLabel(selected).toLowerCase();
            const rawTerm = String(this.accountSearch || '').trim().toLowerCase();
            // Keep the selected "Customer Name - City" label visible. While it is
            // showing that label, list all customers instead of filtering by it.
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
            this.$nextTick(() => this.scrollHighlightedOptionIntoView(this.$refs.accountDropdownList, 'data-account-option-index', this.accountHighlightIndex));
        },
        toggleAccountDropdown() {
            if (this.accountDropdownOpen) {
                this.accountDropdownOpen = false;
                this.accountHighlightIndex = -1;
            } else {
                this.openAccountDropdown();
                this.$nextTick(() => {
                    const input = document.getElementById('csi_account_input');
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
            this.$nextTick(() => this.scrollHighlightedOptionIntoView(this.$refs.accountDropdownList, 'data-account-option-index', this.accountHighlightIndex));
        },
        onAccountEnterKey() {
            if (this.accountDropdownOpen && this.accountHighlightIndex >= 0) {
                const acc = this.filteredAccounts[this.accountHighlightIndex];
                if (acc) {
                    this.selectAccount(acc);
                    return;
                }
            }
        },
        selectAccount(acc) {
            this.selectedAccountId = acc ? String(acc.id) : '';
            this.accountSearch = this.formatAccountLabel(acc);
            this.accountDropdownOpen = false;
            this.accountHighlightIndex = -1;
            this.loadCustomerInvoices();
        },
        onAccountSearchInput() {
            this.accountDropdownOpen = true;
            const term = String(this.accountSearch || '').trim().toLowerCase();
            const selected = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            const selectedLabel = this.formatAccountLabel(selected).toLowerCase();
            if (!term) {
                if (this.selectedAccountId) {
                    this.selectedAccountId = '';
                    this.customerInvoices = [];
                }
            } else if (this.selectedAccountId && term !== selectedLabel) {
                this.selectedAccountId = '';
                this.customerInvoices = [];
            }
            this.accountHighlightIndex = this.filteredAccounts.length > 0 ? 0 : -1;
        },
        get filteredRetailCustomers() {
            const selected = this.retailCustomers.find(c => String(c.id) === String(this.selectedRetailCustomerId));
            const selectedLabel = this.formatRetailCustomerLabel(selected).toLowerCase();
            const rawTerm = String(this.retailCustomerName || '').trim().toLowerCase();
            const term = (selected && rawTerm === selectedLabel) ? '' : rawTerm;
            if (!term) return this.retailCustomers;
            return this.retailCustomers.filter(customer =>
                this.formatRetailCustomerLabel(customer).toLowerCase().includes(term)
            );
        },
        openRetailCustomerDropdown() {
            this.retailCustomerDropdownOpen = true;
            const list = this.filteredRetailCustomers;
            const selectedIdx = list.findIndex(c => String(c.id) === String(this.selectedRetailCustomerId));
            this.retailCustomerHighlightIndex = selectedIdx >= 0 ? selectedIdx : (list.length > 0 ? 0 : -1);
            this.$nextTick(() => this.scrollHighlightedOptionIntoView(this.$refs.retailCustomerDropdownList, 'data-retail-customer-option-index', this.retailCustomerHighlightIndex));
        },
        toggleRetailCustomerDropdown() {
            if (this.retailCustomerDropdownOpen) {
                this.retailCustomerDropdownOpen = false;
                this.retailCustomerHighlightIndex = -1;
            } else {
                this.openRetailCustomerDropdown();
                this.$nextTick(() => {
                    const input = document.getElementById('csi_retail_customer_input');
                    if (input) input.focus();
                });
            }
        },
        moveRetailCustomerHighlight(direction) {
            if (!this.retailCustomerDropdownOpen) {
                this.openRetailCustomerDropdown();
                return;
            }
            const total = this.filteredRetailCustomers.length;
            if (total === 0) {
                this.retailCustomerHighlightIndex = -1;
                return;
            }
            let next = this.retailCustomerHighlightIndex + direction;
            if (next < 0) next = total - 1;
            if (next >= total) next = 0;
            this.retailCustomerHighlightIndex = next;
            this.$nextTick(() => this.scrollHighlightedOptionIntoView(this.$refs.retailCustomerDropdownList, 'data-retail-customer-option-index', this.retailCustomerHighlightIndex));
        },
        onRetailCustomerEnterKey() {
            if (this.retailCustomerDropdownOpen && this.retailCustomerHighlightIndex >= 0) {
                const customer = this.filteredRetailCustomers[this.retailCustomerHighlightIndex];
                if (customer) {
                    this.selectRetailCustomer(customer);
                    return;
                }
            }
        },
        selectRetailCustomer(customer) {
            this.retailCustomerName = this.formatRetailCustomerLabel(customer);
            this.selectedRetailCustomerId = customer ? String(customer.id) : '';
            this.retailCustomerDropdownOpen = false;
            this.retailCustomerHighlightIndex = -1;
            this.loadCustomerInvoices();
        },
        onRetailCustomerSearchInput() {
            this.retailCustomerDropdownOpen = true;
            this.matchRetailCustomer();
            const match = this.retailCustomers.find(customer =>
                this.formatRetailCustomerLabel(customer).toLowerCase() === this.retailCustomerName.trim().toLowerCase()
            );
            if (!match) {
                this.selectedRetailCustomerId = '';
                this.customerInvoices = [];
            }
            this.retailCustomerHighlightIndex = this.filteredRetailCustomers.length > 0 ? 0 : -1;
        },
        matchRetailCustomer() {
            const match = this.retailCustomers.find(customer =>
                this.formatRetailCustomerLabel(customer).toLowerCase() === this.retailCustomerName.trim().toLowerCase()
                || customer.name.trim().toLowerCase() === this.retailCustomerName.trim().toLowerCase()
            );
            this.selectedRetailCustomerId = match ? String(match.id) : '';
        },

        async loadCustomerInvoices() {
            const customerId = this.invoiceType === 'retail' ? this.selectedRetailCustomerId : this.selectedAccountId;
            if (!customerId) {
                this.customerInvoices = [];
                return;
            }
            this.loadingInvoices = true;
            try {
                const url = this.invoiceType === 'retail'
                    ? `${this.retailCustomerInvoicesUrlBase}/${customerId}/invoices`
                    : `${this.customerInvoicesUrlBase}/${customerId}?type=${this.invoiceType}`;
                const res = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                this.customerInvoices = data.invoices || [];
            } catch (e) {
                this.customerInvoices = [];
            } finally {
                this.loadingInvoices = false;
            }
        },

        confirmSave() {
            this.clampDiscount();
            this.clampOtherExpenses();
            this.clampAdjAmount();

            const acc = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            if (this.invoiceType === 'retail' ? !this.retailCustomerName.trim() : !acc) {
                this.showStatus('Please select a customer.', true);
                return;
            }
            if (this.items.length === 0) {
                this.showStatus('Please add at least one item.', true);
                return;
            }
            this.showConfirmSave = true;
        },

        async saveInvoice() {
            this.clampDiscount();
            this.clampOtherExpenses();
            this.clampAdjAmount();

            const acc = this.accounts.find(a => String(a.id) === String(this.selectedAccountId));
            if (this.invoiceType === 'retail' ? !this.retailCustomerName.trim() : !acc) {
                this.showStatus('Please select a customer.', true);
                return;
            }
            if (this.items.length === 0) {
                this.showStatus('Please add at least one item.', true);
                return;
            }

            this.saving = true;
            this.statusMessage = '';

            try {
                if (this.invoiceType === 'retail') this.matchRetailCustomer();

                const res = await fetch(this.storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({
                        account_id: this.invoiceType === 'retail' ? null : acc.id,
                        retail_customer_id: this.invoiceType === 'retail' ? this.selectedRetailCustomerId : null,
                        invoice_type: this.invoiceType,
                        customer_name: this.invoiceType === 'retail' ? this.retailCustomerName.trim() : (acc.name || acc.account_title),
                        teller_name: this.tellerName,
                        discount: this.discount || 0,
                        other_expenses: this.otherExpenses || 0,
                        adj_amount: this.adjAmount || 0,
                        items: this.items.map(i => ({
                            product_id: i.product_id,
                            product_colour_id: i.product_colour_id,
                            qty: i.qty,
                            type: i.type,
                            colour: i.colour,
                            rate: i.rate
                        }))
                    })
                });

                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Failed to save invoice.');
                    this.showStatus(firstErr, true);
                    return;
                }

                this.showStatus(data.message || 'Sale Invoice saved successfully.', false);
                if (this.invoiceType === 'retail' && data.customer?.id) {
                    const customerName = data.invoice?.customer_name || this.retailCustomerName.trim();
                    if (!this.retailCustomers.some(customer => String(customer.id) === String(data.customer.id))) {
                        this.retailCustomers.push({ id: data.customer.id, name: customerName });
                    }
                    this.retailCustomerName = customerName;
                    this.selectedRetailCustomerId = String(data.customer.id);
                }
                this.items = [];
                this.discount = '';
                this.otherExpenses = '';
                this.adjAmount = '0.00';
                this.loadCustomerInvoices();

                if (data.invoice) {
                    this.lastSavedInvoice = data.invoice;
                    this.printMeta = {
                        customer_id: data.customer?.id ?? (this.invoiceType === 'retail' ? this.selectedRetailCustomerId : this.selectedAccountId || ''),
                        customer_city: data.customer?.city ?? (acc?.city || ''),
                        previous_balance: Number(data.previous_balance || 0),
                        current_balance: Number(data.current_balance || 0),
                        whatsapp_number: data.customer?.whatsapp_number || '',
                    };
                    this.confirmPassword = '';
                    this.passwordError = '';
                    this.showPasswordModal = true;
                }
            } catch (err) {
                this.showStatus('Network error while saving invoice.', true);
            } finally {
                this.saving = false;
            }
        },

        async submitPasswordConfirmation() {
            if (!this.confirmPassword) {
                this.passwordError = 'Please enter your password.';
                return;
            }
            this.verifyingPassword = true;
            this.passwordError = '';
            try {
                const res = await fetch(this.verifyPasswordUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({ password: this.confirmPassword })
                });
                const data = await res.json();
                if (!res.ok) {
                    this.passwordError = data.message || 'Invalid password.';
                    return;
                }
                this.showPasswordModal = false;
                this.printInvoice = this.lastSavedInvoice;
                this.showPrintPreview = true;
            } catch (e) {
                this.passwordError = 'Network error while verifying password.';
            } finally {
                this.verifyingPassword = false;
            }
        }
    };
}
</script>
@endpush
