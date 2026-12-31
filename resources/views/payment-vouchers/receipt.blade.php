@extends('layout.master')

@section('title', 'Receipt Voucher')

@section('content')
<style>
    .rv-window{max-width:1320px;width:calc(100% - 32px);margin:22px auto;background:#dbe4ef;border:1px solid #64748b;box-shadow:0 14px 30px #0f172a33;color:#1e293b}
    .rv-title{background:#263548;color:white;padding:8px 12px;font-size:13px;font-weight:700}
    .rv-body{padding:20px 24px}
    .rv-heading{text-align:center;font-size:22px;font-weight:800;color:#475569;margin-bottom:18px}
    .rv-grid{display:grid;grid-template-columns:140px 1fr;gap:10px;align-items:center}
    .rv-label{text-align:right;font-size:12px;font-weight:700}
    .rv-input,.rv-select,.rv-textarea{border:1px solid #94a3b8;background:white;padding:6px 8px;min-height:34px;width:100%;font-size:13px;color:#0f172a}
    .rv-dropdown-list{max-height:224px;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;z-index:40}
    .rv-dropdown-list::-webkit-scrollbar{width:8px}
    .rv-dropdown-list::-webkit-scrollbar-track{background:#f1f5f9}
    .rv-dropdown-list::-webkit-scrollbar-thumb{background:#94a3b8;border-radius:4px}
    .rv-dropdown-list::-webkit-scrollbar-thumb:hover{background:#64748b}
    .rv-textarea{resize:vertical}
    .rv-balance{background:#eff6ff;border:1px solid #93c5fd;padding:9px 12px;font-weight:700;color:#1e3a8a}
    .rv-btn{border:1px solid #94a3b8;background:linear-gradient(#fff,#e2e8f0);padding:7px 14px;font-size:12px;font-weight:700;color:#1e293b}
    .rv-btn:hover{background:#dbeafe}.rv-plus{color:#047857}.rv-minus{color:#b91c1c}
    .rv-table{width:100%;border-collapse:collapse;font-size:12px;table-layout:fixed}.rv-table th,.rv-table td{border:1px solid #cbd5e1;padding:6px 8px}.rv-table th{background:#e2e8f0;text-align:left}
    .rv-table td{vertical-align:top;word-break:break-word}
    .rv-col-no{width:56px}.rv-col-date{width:92px}.rv-col-customer{width:160px}.rv-col-mode{width:74px}.rv-col-amount{width:88px}.rv-col-remaining{width:150px}
    .rv-table th:last-child,.rv-table td:last-child{text-align:left;white-space:nowrap}
    .rv-filterbar{display:flex;align-items:center;gap:8px;padding:8px 10px;background:#eef2f7;border-bottom:1px solid #cbd5e1;flex-wrap:wrap}
    .rv-filterbar label{font-size:12px;font-weight:700;color:#334155;white-space:nowrap}
    .rv-filter-input{max-width:260px;min-height:30px}
    .rv-voucher-count{margin-left:auto;font-size:11px;font-weight:600;color:#475569}
    .rv-pagination{display:flex;align-items:center;justify-content:flex-end;gap:4px;padding:8px 10px;border-top:1px solid #cbd5e1;background:#f8fafc;flex-wrap:wrap}
    .rv-page-btn{min-width:26px;height:24px;padding:2px 8px;border:1px solid #9ca3af;border-radius:3px;background:linear-gradient(180deg,#ffffff 0%,#e5e7eb 55%,#d1d5db 100%);color:#1f2937;font-size:11px;font-weight:600;line-height:18px;cursor:pointer}
    .rv-page-btn:hover{background:#dbeafe}
    .rv-page-btn.is-active{background:#0078d7;border-color:#0060ac;color:#ffffff}
    .rv-page-btn:disabled{opacity:.5;cursor:not-allowed}
    @media(max-width:700px){.rv-grid{grid-template-columns:1fr}.rv-label{text-align:left}.rv-body{padding:14px}.rv-voucher-count{margin-left:0;width:100%}}
    .rv-print-modal-box{max-width:896px}
    .rv-receipt-copy-sheet{background:#fff}
    .rv-receipt-copy-inner{min-height:120mm; margin:0 auto;}
    @page { size: A4 portrait; margin: 0; }
    @media print {
        html, body { background: #fff !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
        body * { visibility: hidden !important; }
        .fixed {
            position: static !important;
            display: block !important;
            max-height: none !important;
            overflow: visible !important;
            padding: 0 !important;
        }
        #receipt-print-sheet, #receipt-print-sheet * { visibility: visible !important; }
        #receipt-print-sheet {
            position: absolute !important;
            left: 0 !important;
            right: 0 !important;
            top: 0 !important;
            width: 210mm !important;
            max-width: 210mm !important;
            min-height: 297mm !important;
            padding: 5mm !important;
            margin: 0 auto !important;
            background: #fff !important;
            box-shadow: none !important;
            box-sizing: border-box !important;
        }
        .no-print { display: none !important; }
        .rv-print-modal-box {
            position: static !important;
            width: 100% !important;
            max-width: 100% !important;
            max-height: none !important;
            overflow: visible !important;
            display: block !important;
            border: 0 !important;
            box-shadow: none !important;
            background: #fff !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        #receipt-print-sheet {
            max-height: none !important;
            overflow: visible !important;
        }
        .rv-receipt-copy-sheet { page-break-after: auto; break-after: auto; padding: 0 !important; margin: 0 !important; width: 100% !important; min-height: auto !important; }
        .rv-receipt-copy-inner { min-height: auto !important; height: auto !important; box-sizing: border-box !important; border: 0 !important; padding: 4mm !important; margin: 0 !important; width: 100% !important; }
    }
</style>
<div class="rv-window" x-data="receiptVoucherForm({
    customers:@js($customers), vouchers:@js($vouchers),
    storeUrl:'{{ route('receipt-vouchers.store') }}',
    balanceUrl:'{{ route('receipt-vouchers.customer-balance', ['account' => '__ACCOUNT__']) }}',
    adjustmentUrl:'{{ route('receipt-vouchers.adjustments.store') }}',
    verifyPasswordUrl:'{{ route('receipt-vouchers.verify-password') }}',
    csrfToken:'{{ csrf_token() }}'
})">
    <div class="rv-title flex items-center justify-between gap-3">
        <span>AFTAB TRADERS | Receipt Voucher</span>
        <span class="text-[10px] font-normal">Date &amp; Time: {{ business_now()->format('d M Y, h:i A') }}</span>
    </div>
    <div class="rv-body">
        <div class="rv-heading">Customer Receipt Voucher</div>
        <template x-if="message"><div class="mb-3 border px-3 py-2 text-sm font-semibold" :class="isError?'bg-red-100 border-red-400 text-red-800':'bg-emerald-100 border-emerald-400 text-emerald-800'" x-text="message"></div></template>

        <div class="rv-grid">
            <label class="rv-label" for="rv-customer">Customer:</label>
            <div class="relative" @click.outside="customerOpen=false; customerHighlightIndex=-1">
                <input id="rv-customer"
                       class="rv-select"
                       style="padding-right:26px;"
                       type="text"
                       x-model="customerSearch"
                       @focus="openCustomerDropdown()"
                       @click="openCustomerDropdown()"
                       @input="onCustomerSearchInput()"
                       @keydown.arrow-down.prevent="moveCustomerHighlight(1)"
                       @keydown.arrow-up.prevent="moveCustomerHighlight(-1)"
                       @keydown.enter.prevent="onCustomerEnterKey()"
                       @keydown.escape="customerOpen=false; customerHighlightIndex=-1"
                       placeholder="Search or select customer"
                       autocomplete="off">
                <button type="button"
                        class="absolute inset-y-0 right-0 px-2 text-slate-500"
                        style="border:0;background:transparent;"
                        @click="toggleCustomerDropdown()"
                        aria-label="Toggle customer list">
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </button>
                <div x-show="customerOpen"
                     x-transition
                     x-ref="customerDropdownList"
                     class="rv-dropdown-list absolute w-full bg-white border border-slate-400 shadow"
                     style="display:none;left:0;top:100%;">
                    <template x-if="filteredCustomers.length===0">
                        <div class="px-2 py-2 text-xs text-slate-500">No matching customer.</div>
                    </template>
                    <template x-for="(account, idx) in filteredCustomers" :key="account.id">
                        <div :data-customer-option-index="idx"
                             class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                             :class="customerHighlightIndex === idx ? 'bg-amber-100 font-semibold' : (String(customerId) === String(account.id) ? 'bg-amber-50 font-semibold' : '')"
                             @mouseenter="customerHighlightIndex = idx"
                             @mousedown.prevent="selectCustomer(account)"
                             x-text="account.name || account.account_title"></div>
                    </template>
                </div>
            </div>

            <span class="rv-label">Previous Balance:</span>
            <div class="rv-balance" x-text="balanceLoading ? 'Loading...' : formatMoney(balance) + ' ' + balanceSide"></div>


            <label class="rv-label" for="rv-amount">Amount:</label>
            <input id="rv-amount" class="rv-input" type="number" min="0.01" step="0.01" x-model="amount">

            <label class="rv-label" for="rv-description">Description: <span style="color:#dc2626;font-weight:900;font-size:14px;line-height:1;">*</span></label>
            <textarea id="rv-description" class="rv-textarea" rows="2" x-model="description" placeholder="Payment against outstanding credit sale" required></textarea>

            <label class="rv-label" for="rv-mode">Mode:</label>
            <select id="rv-mode" class="rv-select" x-model="mode">
                <option value="Cash">Cash</option><option value="Bank">Bank</option><option value="Cheque">Cheque</option>
            </select>

            
            <span class="rv-label">Adjust Balance:</span>
            <div class="flex items-center gap-3">
                <label class="inline-flex items-center gap-2 text-[12px] select-none" style="white-space:nowrap;">
                    <input type="checkbox" x-model="adjustBalanceEnabled" style="width:14px;height:14px;accent-color:#2563eb;margin:0;">
                    <span style="font-weight:700;color:#dc2626;">Active / Deactive</span>
                </label>
                <button type="button" class="rv-btn rv-plus" @click="openAdjustment('plus')" :disabled="!customerId || !adjustBalanceEnabled">+ Add</button>
            </div>
        </div>

        <div class="flex justify-end gap-2 mt-4">
            <button class="rv-btn" type="button" @click="confirmSaveReceipt()" :disabled="saving || verifyingPassword" x-text="saving?'Saving...':'Save Receipt'"></button>
            <button class="rv-btn" type="button" @click="resetForm()">Refresh</button>
            <a class="rv-btn no-underline" href="{{ route('dashboard.index', ['parent' => 'main-menu']) }}">Exit</a>
        </div>

        {{-- <div class="mt-6 border border-slate-400 bg-white">
            <div class="bg-slate-200 px-3 py-2 text-sm font-bold">Receipt Vouchers</div>

            <div class="rv-filterbar">
                <label for="rv-voucher-search">Search Customer / Receipt No:</label>
                <input id="rv-voucher-search"
                       type="search"
                       class="rv-input rv-filter-input"
                       x-model="voucherSearch"
                       placeholder="Search by customer name or receipt no...">
                                <span class="rv-voucher-count"
                      x-text="'Showing ' + (filteredVouchers.length ? ((voucherPage - 1) * voucherPerPage + 1) : 0) + '-' + Math.min(voucherPage * voucherPerPage, filteredVouchers.length) + ' of ' + filteredVouchers.length"></span>
            </div>

            <div class="max-h-64 overflow-auto">
                <table class="rv-table">
                    <colgroup>
                        <col class="rv-col-no">
                        <col class="rv-col-date">
                        <col class="rv-col-customer">
                        <col class="rv-col-mode">
                        <col>
                        <col class="rv-col-amount">
                        <col class="rv-col-remaining">
                    </colgroup>
                    <thead><tr><th>No.</th><th>Date &amp; Time</th><th>Customer</th><th>Mode</th><th>Description</th><th class="text-right">Amount</th><th>Remaining Amount</th></tr></thead>
                    <tbody>
                        <template x-if="filteredVouchers.length===0"><tr><td colspan="7" class="text-center" x-text="vouchers.length===0 ? 'No receipts recorded.' : 'No matching receipts.'"></td></tr></template>
                        <template x-for="voucher in paginatedVouchers" :key="voucher.id"><tr>
                            <td x-text="voucher.id"></td><td x-text="formatDateTime(voucher.created_at)"></td>
                            <td x-text="accountName(voucher.credit_account)"></td><td x-text="voucher.payment_mode"></td>
                            <td x-text="voucher.description || '-'"></td>
                            <td class="text-right" x-text="formatMoney(voucher.amount)"></td>
                            <td x-text="formatMoney(voucher.remaining || 0) + ' ' + (voucher.remaining_side || 'Dr')"></td>
                        </tr></template>
                    </tbody>
                </table>
            </div>

                        <div class="rv-pagination" x-show="filteredVouchers.length > voucherPerPage">
                <button type="button" class="rv-page-btn" @click="voucherPage = Math.max(1, voucherPage - 1)" :disabled="voucherPage === 1">Prev</button>
                <span class="rv-page-info" x-text="'Page ' + voucherPage + ' of ' + voucherTotalPages"></span>
                <button type="button" class="rv-page-btn" @click="voucherPage = Math.min(voucherTotalPages, voucherPage + 1)" :disabled="voucherPage === voucherTotalPages">Next</button>
            </div>
        </div> --}}
    </div>

    <!-- Confirm Save Modal -->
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
                        <div class="text-[12px] font-medium text-slate-900">
                            Are you sure you want to add the Payment Receipt?
                        </div>
                    </div>
                    <div class="flex items-center justify-center gap-3">
                        <button type="button" @click="proceedToPasswordConfirmation()" class="rv-btn w-20" style="min-width:80px;">
                            Yes
                        </button>
                        <button type="button" @click="showConfirmSave = false" class="rv-btn w-20" style="min-width:80px; border-color:#38bdf8; background:linear-gradient(#e0f2fe,#bae6fd);">
                            No
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Password Confirmation Modal -->
    <template x-if="showPasswordModal">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45" @keydown.escape.window="showPasswordModal = false; confirmPassword=''; passwordError='';">
            <div class="w-[360px] bg-[#eceef1] border-2 border-[#334155] shadow-2xl">
                <div class="bg-gradient-to-r from-[#1f2937] to-[#374151] text-white px-2.5 py-1 flex items-center justify-between text-[11px] font-semibold">
                    <div class="flex items-center gap-1.5">
                        <i class="fas fa-lock text-amber-400"></i>
                        <span>ReceiptVoucherForm</span>
                    </div>
                    <button type="button" @click="showPasswordModal = false; confirmPassword=''; passwordError='';" class="text-white/80 hover:text-white cursor-pointer">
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
                               class="rv-input flex-1"
                               style="min-height:26px;"
                               autofocus>
                        <span class="text-red-600 font-bold text-sm">*</span>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" @click="submitPasswordConfirmation()" :disabled="verifyingPassword || saving" class="rv-btn w-24" style="min-width:96px;">
                            <i class="fas fa-check text-emerald-600"></i>
                            <span x-text="verifyingPassword ? 'Checking...' : 'Confirm'"></span>
                        </button>
                        <button type="button" @click="showPasswordModal = false; confirmPassword=''; passwordError='';" class="rv-btn w-24" style="min-width:96px;">
                            <i class="fas fa-times-circle text-red-600"></i>
                            <span>Cancel</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <template x-if="showAdjustment">
        <div class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/50 p-4" @click.self="showAdjustment=false">
            <div class="w-full max-w-xl border border-slate-500 bg-[#dbe4ef] shadow-2xl">
                <div class="rv-title" x-text="adjustmentDirection==='plus'?'Increase Customer Balance':'Decrease Customer Balance'"></div>
                <div class="p-5 space-y-3">
                    <div class="rv-grid">
                        <span class="rv-label">Customer:</span><div class="rv-balance" x-text="selectedCustomerName()"></div>
                        <label class="rv-label" for="adj-amount">Amount:</label><input id="adj-amount" class="rv-input" type="number" min="0.01" step="0.01" x-model="adjustmentAmount">
                        <label class="rv-label" for="adj-desc">Description:</label><textarea id="adj-desc" class="rv-textarea" rows="2" x-model="adjustmentDescription" required></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2"><button class="rv-btn" type="button" @click="saveAdjustment()" :disabled="saving">Save Adjustment</button><button class="rv-btn" type="button" @click="showAdjustment=false">Cancel</button></div>
                </div>
            </div>
        </div>
    </template>

    <!-- Receipt Print Preview Modal -->
    <template x-if="showPrintPreview && printReceipt">
        <div class="fixed inset-0 z-[1100] flex items-center justify-center bg-slate-900/60 p-4 overflow-y-auto" @keydown.escape.window="showPrintPreview = false">
            <div class="rv-print-modal-box w-full max-w-4xl bg-white border-2 border-[#1e3a5f] shadow-2xl flex flex-col max-h-[calc(100vh-2rem)] overflow-hidden">
                <div class="no-print shrink-0 bg-[#1e3a5f] text-white px-3 py-1.5 flex items-center justify-between text-xs font-bold">
                    <span>Receipt Print Preview - #<span x-text="printReceipt.id"></span></span>
                    <button type="button" @click="showPrintPreview = false" class="text-white/80 hover:text-white"><i class="fas fa-times"></i></button>
                </div>

                <div id="receipt-print-sheet" class="flex-1 min-h-0 overflow-y-auto bg-white text-slate-900 font-sans" style="padding:12mm;">
                    <div class="rv-receipt-copy-sheet">
                        <div class="rv-receipt-copy-inner" style="padding:4mm;">
                            <div class="flex items-start justify-between gap-6 mb-2">
                                <div class="w-1/2">
                                    <div class="bg-[#0b3d75] text-white text-center py-2 px-4 text-2xl font-extrabold tracking-wide">AFTAB TRADERS</div>
                                    <div class="text-center mt-0.5 text-[24px] leading-none font-black tracking-[0.24em] text-white select-none" style="-webkit-text-stroke: 1.5px #1e293b; transform: scaleX(1.08);">
                                        POWER<sup class="text-[10px] font-bold tracking-normal" style="-webkit-text-stroke: 0px #1e293b;">Ar</sup>
                                    </div>
                                    <div class="mt-1 text-center text-[11px] font-bold text-slate-700 uppercase">Customer Receipt</div>
                                </div>

                                <div class="w-1/2">
                                    <div class="bg-[#0b3d75] text-white text-center py-1 px-3 text-sm font-bold mb-1.5">Receipt Voucher</div>
                                    <table class="w-full text-[12px]">
                                        <tr>
                                            <td class="font-bold w-28 py-0.5">Receipt No:</td>
                                            <td class="font-semibold" x-text="printReceipt.id"></td>
                                        </tr>
                                        <tr>
                                            <td class="font-bold py-0.5">Date &amp; Time:</td>
                                            <td x-text="formatDateTime(printReceipt.created_at)"></td>
                                        </tr>
                                        <tr>
                                            <td class="font-bold py-0.5">User Name:</td>
                                            <td class="uppercase" x-text="currentUserName"></td>
                                        </tr>
                                        <tr>
                                            <td class="font-bold py-0.5">Payment Mode:</td>
                                            <td x-text="printReceipt.payment_mode || '-'"></td>
                                        </tr>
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
                                <div class="text-center" x-text="printMeta.customer_name || selectedCustomerName() || '-'"></div>
                                <div class="text-right" x-text="printMeta.customer_city || '-'"></div>
                            </div>

                            <div class="mb-3 border border-slate-500">
                                <div class="bg-[#0b3d75] text-white px-3 py-1 text-[12px] font-bold tracking-wide">Receipt Details</div>
                                <div class="px-4 py-3 text-[13px]">
                                    <div class="space-y-1.5">
                                        <div class="flex items-baseline gap-2"><span class="font-bold w-32 shrink-0">Receipt No:</span><span class="font-semibold" x-text="printReceipt.id"></span></div>
                                        <div class="flex items-baseline gap-2"><span class="font-bold w-32 shrink-0">Date &amp; Time:</span><span x-text="formatDateTime(printReceipt.created_at)"></span></div>
                                        <div class="flex items-baseline gap-2"><span class="font-bold w-32 shrink-0">Customer:</span><span class="uppercase font-semibold" x-text="printMeta.customer_name || selectedCustomerName() || '-'"></span></div>
                                        <div class="flex items-baseline gap-2"><span class="font-bold w-32 shrink-0">City:</span><span x-text="printMeta.customer_city || '-'"></span></div>
                                        <div class="flex items-baseline gap-2"><span class="font-bold w-32 shrink-0">Payment Mode:</span><span x-text="printReceipt.payment_mode || '-'"></span></div>
                                        <div class="flex items-baseline gap-2"><span class="font-bold w-32 shrink-0">Amount:</span><span class="font-semibold" x-text="formatMoney(printReceipt.amount)"></span></div>
                                        <div class="flex items-start gap-2 pt-2 mt-2 border-t border-slate-300">
                                            <span class="font-bold w-32 shrink-0">Description:</span>
                                            <span class="min-w-0 flex-1 break-words whitespace-pre-wrap" x-text="printReceipt.description || '-'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-start justify-between gap-6 text-[12px]">
                                <div class="space-y-0.5 min-w-0 flex-1">
                                    <div>Phone: 042-37376005, 37635891</div>
                                    <div>Mobile: 0300-9454729</div>
                                    <div>Email: danishaftab2930@gmail.com</div>
                                    <div>Web: www.powerlights.com.pk</div>
                                    <div class="pt-2"><span class="font-bold">Description:</span> <span x-text="printReceipt.description || '-'"></span></div>
                                    <div class="pt-8"><div class="w-40 border-t border-slate-800 text-center text-[11px] font-bold pt-0.5">Signature</div></div>
                                </div>

                                <div class="w-[320px]">
                                    <div class="border-2 border-[#0b3d75]">
                                        <div class="bg-[#0b3d75] text-white text-center py-0.5 text-[12px] font-bold">Receipt Summary</div>
                                        <div class="p-2 text-[12px] space-y-1">
                                            <div class="flex justify-between gap-3"><span class="font-bold">Received Amount:</span><span x-text="formatMoney(printReceipt.amount)"></span></div>
                                            <div class="flex justify-between gap-3"><span class="font-bold">Previous Balance:</span><span x-text="formatMoney(printMeta.previous_balance) + ' ' + (printMeta.previous_side || 'Dr')"></span></div>
                                            <div class="flex justify-between gap-3 font-bold text-[13px] pt-0.5 border-t border-slate-300"><span>Current Balance:</span><span x-text="formatMoney(printMeta.current_balance) + ' ' + (printMeta.current_side || 'Dr')"></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="no-print shrink-0 bg-[#e2e8f0] border-t border-[#94a3b8] px-4 py-2 flex items-center justify-end gap-2">
                    <button type="button" @click="window.print()" class="rv-btn" style="min-width:96px; height:28px;">
                        <i class="fas fa-print text-blue-700"></i>
                        <span>Print</span>
                    </button>
                    <button type="button" @click="showPrintPreview = false" class="rv-btn" style="min-width:96px; height:28px;">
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
function receiptVoucherForm(config) {
    return {
        customers:config.customers||[], vouchers:config.vouchers||[],
        storeUrl:config.storeUrl, balanceUrl:config.balanceUrl, adjustmentUrl:config.adjustmentUrl, verifyPasswordUrl:config.verifyPasswordUrl, csrfToken:config.csrfToken,
        customerId:'', customerSearch:'', customerOpen:false, customerHighlightIndex:-1,
        amount:'', description:'', mode:'Cash',
        balance:0, balanceSide:'Dr', balanceLoading:false,
        saving:false, message:'', isError:false, showAdjustment:false, adjustmentDirection:'plus',
        adjustmentAmount:'', adjustmentDescription:'',
        adjustBalanceEnabled:false,
        voucherSearch:'', voucherPage:1, voucherPerPage:10,
        showConfirmSave:false, showPasswordModal:false, confirmPassword:'', passwordError:'', verifyingPassword:false,
        showPrintPreview:false, printReceipt:null, printMeta:{customer_id:'',customer_name:'',customer_city:'',previous_balance:0,previous_side:'Dr',current_balance:0,current_side:'Dr'}, currentUserName:@js($currentUserName ?? strtoupper(auth()->user()->name ?? 'USER')),
        accountName(account){return account?(account.name||account.account_title||'-'):'-';},
        syncCustomerRemaining(accountId, balance, side){
            this.vouchers.forEach(voucher => {
                const voucherAccountId = voucher.credit_account ? voucher.credit_account.id : voucher.credit_account_id;
                if (String(voucherAccountId) === String(accountId)) {
                    voucher.remaining = Number(balance || 0);
                    voucher.remaining_side = side || 'Dr';
                }
            });
        },
        init(){this.$watch('voucherSearch', () => { this.voucherPage = 1; });},
        get filteredVouchers(){
            const term = this.voucherSearch.trim().toLowerCase();
            if (!term) return this.vouchers;
            return this.vouchers.filter(voucher => {
                const customer = this.accountName(voucher.credit_account).toLowerCase();
                const receiptNo = String(voucher.id ?? '');
                return customer.includes(term) || receiptNo.includes(term);
            });
        },
        get voucherTotalPages(){
            return Math.max(1, Math.ceil(this.filteredVouchers.length / this.voucherPerPage));
        },
        get paginatedVouchers(){
            const page = Math.min(this.voucherPage, this.voucherTotalPages);
            const start = (page - 1) * this.voucherPerPage;
            return this.filteredVouchers.slice(start, start + this.voucherPerPage);
        },
        get voucherPageNumbers(){
            const total = this.voucherTotalPages;
            const current = Math.min(this.voucherPage, total);
            const windowSize = 7;
            if (total <= windowSize) return Array.from({ length: total }, (_, index) => index + 1);
            let start = Math.max(1, current - Math.floor(windowSize / 2));
            let end = Math.min(total, start + windowSize - 1);
            start = Math.max(1, end - windowSize + 1);
            return Array.from({ length: end - start + 1 }, (_, index) => start + index);
        },
        selectedCustomerName(){const c=this.customers.find(a=>String(a.id)===String(this.customerId));return this.accountName(c);},
        get filteredCustomers(){
            const selected = this.customers.find(a => String(a.id) === String(this.customerId));
            const selectedName = selected ? this.accountName(selected).toLowerCase() : '';
            const rawTerm = String(this.customerSearch || '').trim().toLowerCase();
            // While the input shows the selected customer, list all customers so users can scroll and pick another.
            const term = (selected && rawTerm === selectedName) ? '' : rawTerm;
            if (!term) return this.customers;
            return this.customers.filter(account => {
                const name = String(account.name || account.account_title || '').toLowerCase();
                return name.includes(term);
            });
        },
        openCustomerDropdown(){
            this.customerOpen = true;
            const list = this.filteredCustomers;
            const selectedIdx = list.findIndex(account => String(account.id) === String(this.customerId));
            this.customerHighlightIndex = selectedIdx >= 0 ? selectedIdx : (list.length > 0 ? 0 : -1);
            this.$nextTick(() => this.scrollHighlightedCustomerIntoView());
        },
        toggleCustomerDropdown(){
            if (this.customerOpen) {
                this.customerOpen = false;
                this.customerHighlightIndex = -1;
            } else {
                this.openCustomerDropdown();
                this.$nextTick(() => {
                    const input = document.getElementById('rv-customer');
                    if (input) input.focus();
                });
            }
        },
        moveCustomerHighlight(direction){
            if (!this.customerOpen) {
                this.openCustomerDropdown();
                return;
            }
            const total = this.filteredCustomers.length;
            if (total === 0) {
                this.customerHighlightIndex = -1;
                return;
            }
            let next = this.customerHighlightIndex + direction;
            if (next < 0) next = total - 1;
            if (next >= total) next = 0;
            this.customerHighlightIndex = next;
            this.$nextTick(() => this.scrollHighlightedCustomerIntoView());
        },
        scrollHighlightedCustomerIntoView(){
            const container = this.$refs.customerDropdownList;
            if (!container || this.customerHighlightIndex < 0) {
                return;
            }
            const option = container.querySelector('[data-customer-option-index="' + this.customerHighlightIndex + '"]');
            if (option && typeof option.scrollIntoView === 'function') {
                option.scrollIntoView({ block: 'nearest' });
            }
        },
        onCustomerEnterKey(){
            if (this.customerOpen && this.customerHighlightIndex >= 0) {
                const account = this.filteredCustomers[this.customerHighlightIndex];
                if (account) {
                    this.selectCustomer(account);
                }
            }
        },
        selectCustomer(account){
            this.customerId = account ? String(account.id) : '';
            this.customerSearch = this.accountName(account);
            this.customerOpen = false;
            this.customerHighlightIndex = -1;
            this.loadBalance();
        },
        onCustomerSearchInput(){
            this.customerOpen = true;
            const term = String(this.customerSearch || '').trim().toLowerCase();
            const selected = this.customers.find(a => String(a.id) === String(this.customerId));
            const selectedName = this.accountName(selected).toLowerCase();

            // If user edits/clears the input, clear selection (so they must pick a real customer)
            if (!term) {
                if (this.customerId) { this.customerId=''; this.balance=0; this.balanceSide='Dr'; }
            } else if (this.customerId && term !== selectedName) {
                this.customerId=''; this.balance=0; this.balanceSide='Dr';
            }
            this.customerHighlightIndex = this.filteredCustomers.length > 0 ? 0 : -1;
        },
        formatMoney(value){return Number(value||0).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});},
        formatDate(value){return value?new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Karachi',day:'2-digit',month:'long',year:'numeric'}).format(new Date(value)):'-';},
        formatDateTime(value){
            if(!value) return '-';
            const d = new Date(value);
            if(Number.isNaN(d.getTime())) return '-';
            const date = new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Karachi',day:'2-digit',month:'long',year:'numeric'}).format(d).replace(/ /g,'-');
            const time = new Intl.DateTimeFormat('en-US',{timeZone:'Asia/Karachi',hour:'2-digit',minute:'2-digit',hour12:true}).format(d);
            return date + ' ' + time;
        },
        messageTimer:null,
        notify(text,error=false){
            this.message=text;
            this.isError=error;
            if(this.messageTimer){ clearTimeout(this.messageTimer); this.messageTimer=null; }
            if(text){
                this.messageTimer = setTimeout(() => { this.message=''; this.isError=false; this.messageTimer=null; }, 3000);
            }
        },
        async loadBalance(){
            this.balance=0;this.balanceSide='Dr';if(!this.customerId)return;
            this.balanceLoading=true;
            try{const url=this.balanceUrl.replace('__ACCOUNT__',encodeURIComponent(this.customerId));const response=await fetch(url,{headers:{Accept:'application/json'}});const data=await response.json();if(!response.ok)throw new Error(data.message||'Could not load customer balance.');this.balance=Number(data.balance||0);this.balanceSide=data.side||'Dr';}
            catch(error){this.notify(error.message,true);}finally{this.balanceLoading=false;}
        },
        async post(url,payload){const response=await fetch(url,{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':this.csrfToken},body:JSON.stringify(payload)});const data=await response.json();if(!response.ok){const errors=data.errors?Object.values(data.errors)[0][0]:data.message||'Unable to save.';throw new Error(errors);}return data;},
        confirmSaveReceipt(){
            if(this.saving || this.verifyingPassword) return;
            if(!this.customerId)return this.notify('Select a customer.',true);
            if(!this.amount||Number(this.amount)<=0)return this.notify('Amount must be greater than zero.',true);
            if(!this.description.trim())return this.notify('Description is required.',true);
            this.showConfirmSave = true;
        },
        proceedToPasswordConfirmation(){
            this.showConfirmSave = false;
            this.confirmPassword = '';
            this.passwordError = '';
            this.showPasswordModal = true;
        },
        async submitPasswordConfirmation(){
            if(this.verifyingPassword || this.saving) return;
            this.passwordError = '';
            if(!this.confirmPassword){
                this.passwordError = 'Password is required.';
                return;
            }
            this.verifyingPassword = true;
            try{
                const response = await fetch(this.verifyPasswordUrl,{
                    method:'POST',
                    headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':this.csrfToken},
                    body: JSON.stringify({ password: this.confirmPassword })
                });
                const data = await response.json();
                if(!response.ok){
                    this.passwordError = data.message || 'Invalid password. Please try again.';
                    return;
                }
                this.showPasswordModal = false;
                this.confirmPassword = '';
                await this.saveReceipt();
            }catch(error){
                this.passwordError = error.message || 'Could not verify password.';
            }finally{
                this.verifyingPassword = false;
            }
        },
        async saveReceipt(){
            if(this.saving) return;
            if(!this.customerId)return this.notify('Select a customer.',true);
            if(!this.amount||Number(this.amount)<=0)return this.notify('Amount must be greater than zero.',true);
            if(!this.description.trim())return this.notify('Description is required.',true);
            this.saving=true;
            try{
                const data=await this.post(this.storeUrl,{customer_account_id:this.customerId,amount:this.amount,description:this.description,payment_mode:this.mode});
                this.vouchers.unshift(data.voucher);this.voucherPage=1;
                this.balance=Number(data.balance||0);this.balanceSide=data.balance_side;
                this.syncCustomerRemaining(this.customerId, data.balance, data.balance_side);
                this.notify(data.message);
                this.printReceipt = data.voucher || null;
                const prevBal = Number(data.previous_balance || 0);
                const currBal = Number(data.current_balance || 0);
                this.printMeta = {
                    customer_id: data.customer?.id ?? this.customerId,
                    customer_name: data.customer?.name ?? this.selectedCustomerName(),
                    customer_city: data.customer?.city ?? '',
                    previous_balance: Math.abs(prevBal),
                    previous_side: prevBal >= 0 ? 'Dr' : 'Cr',
                    current_balance: Math.abs(currBal),
                    current_side: data.balance_side || (currBal >= 0 ? 'Dr' : 'Cr'),
                };
                this.amount='';this.description='';
                this.showPrintPreview = true;
            }
            catch(error){this.notify(error.message,true);}finally{this.saving=false;}
        },
        openAdjustment(direction){
            if(!this.adjustBalanceEnabled) return;
            this.adjustmentDirection=direction;this.adjustmentAmount='';this.adjustmentDescription='';this.showAdjustment=true;
        },
        async saveAdjustment(){
            if(!this.adjustBalanceEnabled)return this.notify('Adjust Balance is disabled.',true);
            if(!this.customerId)return this.notify('Select a customer.',true);
            if(!this.adjustmentAmount||Number(this.adjustmentAmount)<=0)return this.notify('Amount must be greater than zero.',true);
            if(!this.adjustmentDescription.trim())return this.notify('Description is required.',true);
            this.saving=true;
            try{const data=await this.post(this.adjustmentUrl,{customer_account_id:this.customerId,direction:this.adjustmentDirection,amount:this.adjustmentAmount,description:this.adjustmentDescription});this.balance=Number(data.balance||0);this.balanceSide=data.balance_side;this.syncCustomerRemaining(this.customerId, data.balance, data.balance_side);this.notify(data.message);this.showAdjustment=false;}
            catch(error){this.notify(error.message,true);}finally{this.saving=false;}
        },
        resetForm(){this.customerId='';this.customerSearch='';this.customerOpen=false;this.customerHighlightIndex=-1;this.amount='';this.description='';this.mode='Cash';this.balance=0;this.balanceSide='Dr';this.message='';}
    };
}
</script>
@endpush

























