@extends('layout.master')

@section('title', 'Payment Voucher')

@push('style')
<style>
    .pv-canvas {
        background-color: #9aa5b1;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .pv-window {
        background-color: #dce3ec;
        border: 2px solid #334155;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.35);
        width: 100%;
        max-width: 680px;
        margin: 28px auto;
    }

    .pv-titlebar {
        background: linear-gradient(to right, #1f2937, #374151);
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .pv-heading {
        text-align: center;
        font-size: 20px;
        font-weight: 700;
        color: #475569;
        margin: 8px 0 14px;
    }

    .pv-label {
        font-size: 11px;
        font-weight: 700;
        color: #1e293b;
        text-align: right;
        width: 85px;
        flex-shrink: 0;
    }

    .pv-input,
    .pv-select,
    .pv-textarea {
        border: 1px solid #8fa3ba;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 6px;
        outline: none;
    }

    .pv-input {
        height: 24px;
    }

    .pv-select {
        height: 26px;
    }

    .pv-debit-select {
        background-color: #ef4444;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        border: 1px solid #b91c1c;
        height: 28px;
        padding: 2px 8px;
        outline: none;
    }

    .pv-debit-select option {
        background-color: #ffffff;
        color: #111827;
        font-weight: 600;
    }

    .pv-credit-select {
        background-color: #3b82f6;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        border: 1px solid #1d4ed8;
        height: 28px;
        padding: 2px 8px;
        outline: none;
    }

    .pv-credit-select option {
        background-color: #ffffff;
        color: #111827;
        font-weight: 600;
    }

    .pv-win-btn {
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

    .pv-win-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
    }

    .pv-statusbar {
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
        .pv-canvas {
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
        .pv-statusbar,
        .pv-canvas > .pv-main-area,
        .no-print {
            display: none !important;
        }
        .fixed {
            position: static !important;
            background: transparent !important;
            padding: 0 !important;
            display: block !important;
        }
        #pv-print-sheet,
        .print-modal-box {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }
        #pv-print-sheet {
            padding: 8px 12px !important;
            page-break-inside: avoid !important;
        }
    }
</style>
@endpush

@section('content')
<div class="pv-canvas"
     x-data="paymentVoucherForm({
        accounts: @js($accounts),
        vouchers: @js($vouchers),
        currentUserName: '{{ strtoupper(auth()->user()->name ?? 'USER') }}',
        storeUrl: '{{ route('payment-vouchers.store') }}',
        exitUrl: '{{ route('dashboard.index', ['parent' => 'definitions']) }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="pv-main-area px-3 flex-1 flex flex-col items-center">
        <div class="pv-window">
            <!-- Window Title Bar -->
            <div class="pv-titlebar">
                <div class="flex items-center gap-1.5">
                    <i class="fas fa-coins text-amber-400"></i>
                    <span>AFTAB TRADERS | Payment Voucher</span>
                    <span class="text-[10px] font-normal text-white/90">Date &amp; Time: {{ business_now()->format('d M Y, h:i A') }}</span>
                </div>
                <a :href="exitUrl" class="text-white/80 hover:text-white text-decoration-none">
                    <i class="fas fa-times"></i>
                </a>
            </div>

            <!-- Form Body -->
            <div class="p-4 sm:p-5">
                <div class="pv-heading">Payment Voucher</div>

                <!-- Status Banner -->
                <template x-if="statusMessage">
                    <div class="mb-3 px-3 py-1.5 text-xs font-semibold rounded border"
                         :class="statusError ? 'bg-red-100 border-red-400 text-red-800' : 'bg-emerald-100 border-emerald-400 text-emerald-800'"
                         x-text="statusMessage"></div>
                </template>

                <div class="space-y-2.5">
                    <!-- Amount -->
                    <div class="flex items-center gap-2">
                        <label class="pv-label">Amount:</label>
                        <input type="number" step="0.01" min="0" x-model="amount" class="pv-input w-32">
                        <span class="text-red-600 font-bold text-sm">*</span>
                    </div>

                    <!-- Description -->
                    <div class="flex items-start gap-2">
                        <label class="pv-label pt-1">Decscription:</label>
                        <textarea x-model="description" rows="3" class="pv-textarea flex-1 resize-none"></textarea>
                    </div>

                    <!-- Debit Account -->
                    <div class="flex items-center gap-2">
                        <label class="pv-label !text-[#1d4ed8]">Debit:</label>
                        <select x-model="debitAccountId" class="pv-debit-select flex-1">
                            <option value="">Select Debit Account</option>
                            <template x-for="acc in accounts" :key="acc.id">
                                <option :value="acc.id" x-text="acc.name || acc.account_title"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Credit Account -->
                    <div class="flex items-center gap-2">
                        <label class="pv-label !text-[#1d4ed8]">Credit:</label>
                        <select x-model="creditAccountId" class="pv-credit-select flex-1">
                            <option value="">Select Credit Account</option>
                            <template x-for="acc in accounts" :key="acc.id">
                                <option :value="acc.id" x-text="acc.name || acc.account_title"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Payment Mode -->
                    <div class="flex items-center gap-2">
                        <label class="pv-label">Payment Mode:</label>
                        <select x-model="paymentMode" class="pv-select w-64">
                            <option value="Cash">Cash</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Online">Online</option>
                        </select>
                    </div>

                    <!-- Cheque Detail -->
                    <div class="pt-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="pv-label"></span>
                            <span class="text-[11px] font-semibold text-slate-700">Cheque Detail</span>
                        </div>

                        <div class="flex items-center gap-2 mb-2">
                            <span class="pv-label"></span>
                            <div class="flex items-center gap-2 text-[11px] font-bold text-slate-800">
                                <div>
                                    <div class="mb-0.5">DD:</div>
                                    <input type="text" maxlength="2" x-model="chequeDd" class="pv-input w-10 text-center">
                                </div>
                                <div>
                                    <div class="mb-0.5">MM:</div>
                                    <input type="text" maxlength="2" x-model="chequeMm" class="pv-input w-10 text-center">
                                </div>
                                <div>
                                    <div class="mb-0.5">YYYY:</div>
                                    <input type="text" maxlength="4" x-model="chequeYyyy" class="pv-input w-14 text-center">
                                </div>
                            </div>
                        </div>

                        <!-- Details -->
                        <div class="flex items-start gap-2">
                            <label class="pv-label pt-1">Details:</label>
                            <textarea x-model="chequeDetails" rows="3" class="pv-textarea flex-1 resize-none"></textarea>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-2 pt-3">
                        <button type="button" @click="saveVoucher()" :disabled="saving" class="pv-win-btn">
                            <i class="fas fa-save text-slate-600"></i>
                            <span x-text="saving ? 'Saving...' : 'Save'"></span>
                        </button>
                        <button type="button" @click="resetForm()" class="pv-win-btn">
                            <i class="fas fa-sync-alt text-blue-600"></i>
                            <span>Refresh</span>
                        </button>
                        <a :href="exitUrl" class="pv-win-btn text-decoration-none">
                            <i class="fas fa-times-circle text-red-600"></i>
                            <span>Exit</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Generated Payment Vouchers Listing -->
        <div class="w-full max-w-5xl mb-6 border border-[#64748b] bg-white shadow">
            <div class="bg-[#cfdbe8] border-b border-[#8fa3ba] px-3 py-1.5 text-xs font-bold text-slate-800 flex flex-wrap items-center justify-between gap-2">
                <span>Generated Payment Vouchers</span>
                <div class="flex items-center gap-2">
                    <input type="text"
                           x-model="voucherSearch"
                           placeholder="Search by Voucher #, Account, Mode..."
                           class="pv-input w-64 !h-[24px] !text-[11px] font-normal">
                    <span class="text-[11px] font-semibold text-slate-600" x-text="filteredVouchers.length + ' voucher(s)'"></span>
                </div>
            </div>
            <div class="max-h-56 overflow-y-auto">
                <table class="w-full border-collapse text-[12px]">
                    <thead>
                        <tr class="bg-[#e2e8f0] text-slate-800 border-b border-[#94a3b8]">
                            <th class="px-2 py-1 text-center w-16 border-r border-slate-300">Vch #</th>
                            <th class="px-2 py-1 text-left w-28 border-r border-slate-300">Date</th>
                            <th class="px-2 py-1 text-left border-r border-slate-300">Debit Account</th>
                            <th class="px-2 py-1 text-left border-r border-slate-300">Credit Account</th>
                            <th class="px-2 py-1 text-center w-24 border-r border-slate-300">Mode</th>
                            <th class="px-2 py-1 text-right w-28 border-r border-slate-300">Amount</th>
                            <th class="px-2 py-1 text-center w-20">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="filteredVouchers.length === 0">
                            <tr>
                                <td colspan="7" class="text-center py-3 text-slate-500">No payment vouchers found.</td>
                            </tr>
                        </template>
                        <template x-for="v in filteredVouchers" :key="v.id">
                            <tr class="border-b border-slate-200 hover:bg-blue-50">
                                <td class="px-2 py-1 text-center font-bold border-r border-slate-200" x-text="v.id"></td>
                                <td class="px-2 py-1 border-r border-slate-200" x-text="formatDateTime(v.created_at)"></td>
                                <td class="px-2 py-1 font-semibold text-red-700 border-r border-slate-200" x-text="accountName(v.debit_account)"></td>
                                <td class="px-2 py-1 font-semibold text-blue-700 border-r border-slate-200" x-text="accountName(v.credit_account)"></td>
                                <td class="px-2 py-1 text-center border-r border-slate-200" x-text="v.payment_mode"></td>
                                <td class="px-2 py-1 text-right font-bold border-r border-slate-200" x-text="formatMoney(v.amount)"></td>
                                <td class="px-2 py-1 text-center">
                                    <button type="button" @click="printVoucher = v; showPrintPreview = true" class="pv-win-btn !h-[22px] !px-2 !text-[11px]">
                                        <i class="fas fa-eye text-blue-600"></i>
                                        <span>View</span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Payment Voucher Print Preview Modal -->
    <template x-if="showPrintPreview && printVoucher">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 overflow-y-auto" @keydown.escape.window="showPrintPreview = false">
            <div class="print-modal-box w-full max-w-4xl bg-white border-2 border-[#1e3a5f] shadow-2xl">
                <!-- Preview Header -->
                <div class="no-print bg-[#1e3a5f] text-white px-3 py-1.5 flex items-center justify-between text-xs font-bold">
                    <span>Payment Voucher Print Preview — #<span x-text="printVoucher.id"></span></span>
                </div>

                <!-- Printable Sheet -->
                <div id="pv-print-sheet" class="p-6 bg-white text-slate-900 font-sans">
                    <!-- Top Header -->
                    <div class="flex items-start justify-between gap-6 mb-3">
                        <div class="w-1/2">
                            <div class="bg-[#0b3d75] text-white text-center py-2 px-4 text-2xl font-extrabold tracking-wide">
                                AFTAB TRADERS
                            </div>
                            <div class="text-center mt-0.5 text-[28px] leading-none font-black tracking-[0.28em] text-white select-none" style="-webkit-text-stroke: 1.5px #1e293b; transform: scaleX(1.12);">
                                POWER<sup class="text-[11px] font-bold tracking-normal" style="-webkit-text-stroke: 0px #1e293b;">®</sup>
                            </div>
                        </div>

                        <div class="w-1/2">
                            <div class="bg-[#0b3d75] text-white text-center py-1 px-3 text-sm font-bold mb-1.5">
                                Payment Voucher
                            </div>
                            <table class="w-full text-[12px]">
                                <tr>
                                    <td class="font-bold w-28 py-0.5">Voucher No:</td>
                                    <td class="font-semibold" x-text="printVoucher.id"></td>
                                </tr>
                                <tr>
                                    <td class="font-bold py-0.5">Voucher Date &amp; Time:</td>
                                    <td x-text="formatDateTime(printVoucher.created_at)"></td>
                                </tr>
                                <tr>
                                    <td class="font-bold py-0.5">User Name:</td>
                                    <td class="uppercase" x-text="currentUserName"></td>
                                </tr>
                                <tr>
                                    <td class="font-bold py-0.5">Payment Mode:</td>
                                    <td x-text="printVoucher.payment_mode"></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Accounts Table -->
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
                                <td class="border-x border-slate-300 px-2 py-1.5 font-semibold" x-text="accountName(printVoucher.debit_account)"></td>
                                <td class="border-x border-slate-300 px-2 py-1.5 font-semibold" x-text="accountName(printVoucher.credit_account)"></td>
                                <td class="border-x border-slate-300 px-2 py-1.5" x-text="printVoucher.description || '-'"></td>
                                <td class="border-x border-slate-300 px-2 py-1.5 text-right font-bold" x-text="formatMoney(printVoucher.amount)"></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Cheque Detail (if any) -->
                    <template x-if="printVoucher.payment_mode === 'Cheque' || printVoucher.cheque_details || printVoucher.cheque_dd">
                        <div class="mb-4 text-[12px] border border-slate-300 p-2">
                            <span class="font-bold">Cheque Detail:</span>
                            <span x-text="[printVoucher.cheque_dd, printVoucher.cheque_mm, printVoucher.cheque_yyyy].filter(Boolean).join('-') || '-'"></span>
                            <span class="ml-3" x-text="printVoucher.cheque_details || ''"></span>
                        </div>
                    </template>

                    <!-- Footer: Contact (Left) + Net Amount (Right) -->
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

                        <div class="w-64 space-y-1">
                            <div class="flex justify-between font-bold text-[14px] border-t border-b border-slate-400 py-1">
                                <span>Net Amount:</span>
                                <span x-text="formatMoney(printVoucher.amount)"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preview Footer -->
                <div class="no-print bg-[#e2e8f0] border-t border-[#94a3b8] px-4 py-2 flex items-center justify-end gap-2">
                    <button type="button" @click="window.print()" class="pv-win-btn !h-[28px] !px-4">
                        <i class="fas fa-print text-blue-700"></i>
                        <span>Print</span>
                    </button>
                    <button type="button" @click="showPrintPreview = false" class="pv-win-btn !h-[28px] !px-4">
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
function paymentVoucherForm(config) {
    return {
        accounts: config.accounts || [],
        vouchers: config.vouchers || [],
        currentUserName: config.currentUserName || 'USER',
        storeUrl: config.storeUrl,
        exitUrl: config.exitUrl,
        csrfToken: config.csrfToken,

        voucherSearch: '',
        showPrintPreview: false,
        printVoucher: null,

        amount: '0',
        description: '',
        debitAccountId: '',
        creditAccountId: '',
        paymentMode: 'Cash',
        chequeDd: '',
        chequeMm: '',
        chequeYyyy: '',
        chequeDetails: '',

        saving: false,
        statusMessage: '',
        statusError: false,
        statusTimer: null,

        get filteredVouchers() {
            const q = this.voucherSearch.trim().toLowerCase();
            if (!q) return this.vouchers;
            if (/^\d+$/.test(q)) {
                return this.vouchers.filter(v => String(v.id) === q);
            }
            return this.vouchers.filter(v =>
                this.accountName(v.debit_account).toLowerCase().includes(q) ||
                this.accountName(v.credit_account).toLowerCase().includes(q) ||
                (v.payment_mode && v.payment_mode.toLowerCase().includes(q))
            );
        },

        accountName(acc) {
            if (!acc) return '-';
            return acc.name || acc.account_title || '-';
        },

        formatMoney(val) {
            return Number(val || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            return new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Karachi', day: '2-digit', month: 'long', year: 'numeric'
            }).format(new Date(dateStr));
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

        showStatus(msg, isError = false) {
            this.statusMessage = msg;
            this.statusError = isError;
            if (this.statusTimer) clearTimeout(this.statusTimer);
            this.statusTimer = setTimeout(() => {
                this.statusMessage = '';
            }, 3000);
        },

        resetForm() {
            this.amount = '0';
            this.description = '';
            this.debitAccountId = '';
            this.creditAccountId = '';
            this.paymentMode = 'Cash';
            this.chequeDd = '';
            this.chequeMm = '';
            this.chequeYyyy = '';
            this.chequeDetails = '';
            this.statusMessage = '';
        },

        async saveVoucher() {
            if (!this.amount || Number(this.amount) <= 0) {
                this.showStatus('Amount must be greater than zero.', true);
                return;
            }
            if (!this.debitAccountId) {
                this.showStatus('Please select Debit Account.', true);
                return;
            }
            if (!this.creditAccountId) {
                this.showStatus('Please select Credit Account.', true);
                return;
            }
            if (String(this.debitAccountId) === String(this.creditAccountId)) {
                this.showStatus('Debit and Credit accounts cannot be the same.', true);
                return;
            }

            this.saving = true;
            this.statusMessage = '';

            try {
                const res = await fetch(this.storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({
                        amount: this.amount,
                        description: this.description,
                        debit_account_id: this.debitAccountId,
                        credit_account_id: this.creditAccountId,
                        payment_mode: this.paymentMode,
                        cheque_dd: this.chequeDd,
                        cheque_mm: this.chequeMm,
                        cheque_yyyy: this.chequeYyyy,
                        cheque_details: this.chequeDetails
                    })
                });

                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Failed to save voucher.');
                    this.showStatus(firstErr, true);
                    return;
                }

                this.resetForm();
                this.showStatus(data.message || 'Payment Voucher saved successfully.', false);
                if (data.voucher) {
                    this.vouchers.unshift(data.voucher);
                    this.printVoucher = data.voucher;
                    this.showPrintPreview = true;
                }
            } catch (e) {
                this.showStatus('Network error while saving voucher.', true);
            } finally {
                this.saving = false;
            }
        }
    };
}
</script>
@endpush
