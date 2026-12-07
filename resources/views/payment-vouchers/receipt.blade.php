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
</style>
<div class="rv-window" x-data="receiptVoucherForm({
    customers:@js($customers), vouchers:@js($vouchers),
    storeUrl:'{{ route('receipt-vouchers.store') }}',
    balanceUrl:'{{ route('receipt-vouchers.customer-balance', ['account' => '__ACCOUNT__']) }}',
    adjustmentUrl:'{{ route('receipt-vouchers.adjustments.store') }}', csrfToken:'{{ csrf_token() }}'
})">
    <div class="rv-title">AFTAB TRADERS | Receipt Voucher</div>
    <div class="rv-body">
        <div class="rv-heading">Customer Receipt Voucher</div>
        <template x-if="message"><div class="mb-3 border px-3 py-2 text-sm font-semibold" :class="isError?'bg-red-100 border-red-400 text-red-800':'bg-emerald-100 border-emerald-400 text-emerald-800'" x-text="message"></div></template>

        <div class="rv-grid">
            <label class="rv-label" for="rv-customer">Customer:</label>
            <div class="relative" @click.outside="customerOpen=false">
                <input id="rv-customer"
                       class="rv-select"
                       type="text"
                       x-model="customerSearch"
                       @focus="customerOpen=true"
                       @input="customerOpen=true; onCustomerSearchInput()"
                       @keydown.escape="customerOpen=false"
                       placeholder="Search or select customer"
                       autocomplete="off">
                <button type="button"
                        class="absolute inset-y-0 right-0 px-2 text-slate-500"
                        style="border:0;background:transparent;"
                        @click="customerOpen=!customerOpen; $nextTick(() => document.getElementById('rv-customer').focus())"
                        aria-label="Toggle customer list">
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </button>
                <div x-show="customerOpen"
                     x-transition
                     class="absolute z-20 w-full bg-white border border-slate-400 max-h-56 overflow-auto shadow"
                     style="display:none;">
                    <template x-if="filteredCustomers.length===0">
                        <div class="px-2 py-2 text-xs text-slate-500">No matching customer.</div>
                    </template>
                    <template x-for="account in filteredCustomers" :key="account.id">
                        <div class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                             :class="String(customerId) === String(account.id) ? 'bg-amber-50 font-semibold' : ''"
                             @mousedown.prevent="selectCustomer(account)"
                             x-text="account.name || account.account_title"></div>
                    </template>
                </div>
            </div>

            <span class="rv-label">Previous Balance:</span>
            <div class="rv-balance" x-text="balanceLoading ? 'Loading...' : formatMoney(balance) + ' ' + balanceSide"></div>


            <label class="rv-label" for="rv-amount">Amount:</label>
            <input id="rv-amount" class="rv-input" type="number" min="0.01" step="0.01" x-model="amount">

            <label class="rv-label" for="rv-description">Description:</label>
            <textarea id="rv-description" class="rv-textarea" rows="2" x-model="description" placeholder="Payment against outstanding credit sale"></textarea>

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
            <button class="rv-btn" type="button" @click="saveReceipt()" :disabled="saving" x-text="saving?'Saving...':'Save Receipt'"></button>
            <button class="rv-btn" type="button" @click="resetForm()">Refresh</button>
            <a class="rv-btn no-underline" href="{{ route('dashboard.index') }}">Exit</a>
        </div>

        <div class="mt-6 border border-slate-400 bg-white">
            <div class="bg-slate-200 px-3 py-2 text-sm font-bold">Receipt Vouchers</div>

            <div class="rv-filterbar">
                <label for="rv-voucher-search">Search Customer / Receipt No:</label>
                <input id="rv-voucher-search"
                       type="search"
                       class="rv-input rv-filter-input"
                       x-model="voucherSearch"
                       placeholder="Search by customer name or receipt no...">
                <span class="rv-voucher-count"
                      x-text="'Showing ' + (filteredVouchers.length ? ((voucherPage - 1) * voucherPerPage + 1) : 0) + '–' + Math.min(voucherPage * voucherPerPage, filteredVouchers.length) + ' of ' + filteredVouchers.length"></span>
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
                    <thead><tr><th>No.</th><th>Date</th><th>Customer</th><th>Mode</th><th>Description</th><th class="text-right">Amount</th><th>Remaining Amount</th></tr></thead>
                    <tbody>
                        <template x-if="filteredVouchers.length===0"><tr><td colspan="7" class="text-center" x-text="vouchers.length===0 ? 'No receipts recorded.' : 'No matching receipts.'"></td></tr></template>
                        <template x-for="voucher in paginatedVouchers" :key="voucher.id"><tr>
                            <td x-text="voucher.id"></td><td x-text="formatDate(voucher.created_at)"></td>
                            <td x-text="accountName(voucher.credit_account)"></td><td x-text="voucher.payment_mode"></td>
                            <td x-text="voucher.description || '-'"></td>
                            <td class="text-right" x-text="formatMoney(voucher.amount)"></td>
                            <td x-text="formatMoney(voucher.remaining || 0) + ' ' + (voucher.remaining_side || 'Dr')"></td>
                        </tr></template>
                    </tbody>
                </table>
            </div>

            <div class="rv-pagination" x-show="filteredVouchers.length > voucherPerPage">
                <button type="button" class="rv-page-btn" @click="voucherPage = 1" :disabled="voucherPage === 1">«</button>
                <button type="button" class="rv-page-btn" @click="voucherPage = Math.max(1, voucherPage - 1)" :disabled="voucherPage === 1">‹ Prev</button>
                <template x-for="page in voucherPageNumbers" :key="page">
                    <button type="button"
                            class="rv-page-btn"
                            :class="{ 'is-active': voucherPage === page }"
                            @click="voucherPage = page"
                            x-text="page"></button>
                </template>
                <button type="button" class="rv-page-btn" @click="voucherPage = Math.min(voucherTotalPages, voucherPage + 1)" :disabled="voucherPage === voucherTotalPages">Next ›</button>
                <button type="button" class="rv-page-btn" @click="voucherPage = voucherTotalPages" :disabled="voucherPage === voucherTotalPages">»</button>
            </div>
        </div>
    </div>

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
</div>
@endsection

@push('custom-scripts')
<script>
function receiptVoucherForm(config) {
    return {
        customers:config.customers||[], vouchers:config.vouchers||[],
        storeUrl:config.storeUrl, balanceUrl:config.balanceUrl, adjustmentUrl:config.adjustmentUrl, csrfToken:config.csrfToken,
        customerId:'', customerSearch:'', customerOpen:false,
        amount:'', description:'', mode:'Cash',
        balance:0, balanceSide:'Dr', balanceLoading:false,
        saving:false, message:'', isError:false, showAdjustment:false, adjustmentDirection:'plus',
        adjustmentAmount:'', adjustmentDescription:'',
        adjustBalanceEnabled:false,
        voucherSearch:'', voucherPage:1, voucherPerPage:10,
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
            const term = String(this.customerSearch || '').trim().toLowerCase();
            if (!term) return this.customers;
            return this.customers.filter(account => {
                const name = String(account.name || account.account_title || '').toLowerCase();
                return name.includes(term);
            });
        },
        selectCustomer(account){
            this.customerId = account ? String(account.id) : '';
            this.customerSearch = this.accountName(account);
            this.customerOpen = false;
            this.loadBalance();
        },
        onCustomerSearchInput(){
            const term = String(this.customerSearch || '').trim().toLowerCase();
            const selected = this.customers.find(a => String(a.id) === String(this.customerId));
            const selectedName = this.accountName(selected).toLowerCase();

            // If user edits/clears the input, clear selection (so they must pick a real customer)
            if (!term) {
                if (this.customerId) { this.customerId=''; this.balance=0; this.balanceSide='Dr'; }
                return;
            }
            if (this.customerId && term !== selectedName) {
                this.customerId=''; this.balance=0; this.balanceSide='Dr';
            }
        },
        formatMoney(value){return Number(value||0).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});},
        formatDate(value){return value?new Date(value).toLocaleDateString('en-GB'):'-';},
        notify(text,error=false){this.message=text;this.isError=error;},
        async loadBalance(){
            this.balance=0;this.balanceSide='Dr';if(!this.customerId)return;
            this.balanceLoading=true;
            try{const url=this.balanceUrl.replace('__ACCOUNT__',encodeURIComponent(this.customerId));const response=await fetch(url,{headers:{Accept:'application/json'}});const data=await response.json();if(!response.ok)throw new Error(data.message||'Could not load customer balance.');this.balance=Number(data.balance||0);this.balanceSide=data.side||'Dr';}
            catch(error){this.notify(error.message,true);}finally{this.balanceLoading=false;}
        },
        async post(url,payload){const response=await fetch(url,{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':this.csrfToken},body:JSON.stringify(payload)});const data=await response.json();if(!response.ok){const errors=data.errors?Object.values(data.errors)[0][0]:data.message||'Unable to save.';throw new Error(errors);}return data;},
        async saveReceipt(){
            if(!this.customerId)return this.notify('Select a customer.',true);
            if(!this.amount||Number(this.amount)<=0)return this.notify('Amount must be greater than zero.',true);
            if(!this.description.trim())return this.notify('Description is required.',true);
            this.saving=true;
            try{const data=await this.post(this.storeUrl,{customer_account_id:this.customerId,amount:this.amount,description:this.description,payment_mode:this.mode});this.vouchers.unshift(data.voucher);this.voucherPage=1;this.balance=Number(data.balance||0);this.balanceSide=data.balance_side;this.syncCustomerRemaining(this.customerId, data.balance, data.balance_side);this.notify(data.message);this.amount='';this.description='';}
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
        resetForm(){this.customerId='';this.customerSearch='';this.customerOpen=false;this.amount='';this.description='';this.mode='Cash';this.balance=0;this.balanceSide='Dr';this.message='';}
    };
}
</script>
@endpush
