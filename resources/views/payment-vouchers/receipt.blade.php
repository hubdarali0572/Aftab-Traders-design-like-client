@extends('layout.master')

@section('title', 'Receipt Voucher')

@section('content')
<style>
    .rv-window{max-width:1050px;margin:22px auto;background:#dbe4ef;border:1px solid #64748b;box-shadow:0 14px 30px #0f172a33;color:#1e293b}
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
    .rv-table{width:100%;border-collapse:collapse;font-size:12px}.rv-table th,.rv-table td{border:1px solid #cbd5e1;padding:6px 8px}.rv-table th{background:#e2e8f0;text-align:left}
    @media(max-width:700px){.rv-grid{grid-template-columns:1fr}.rv-label{text-align:left}.rv-body{padding:14px}}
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
            <select id="rv-customer" class="rv-select" x-model="customerId" @change="loadBalance()">
                <option value="">Select Customer</option>
                <template x-for="account in customers" :key="account.id"><option :value="account.id" x-text="account.name || account.account_title"></option></template>
            </select>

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
            <div class="flex gap-2">
                <button type="button" class="rv-btn rv-plus" @click="openAdjustment('plus')" :disabled="!customerId">+ Increase</button>
                <button type="button" class="rv-btn rv-minus" @click="openAdjustment('minus')" :disabled="!customerId">− Decrease</button>
            </div>
        </div>

        <div class="flex justify-end gap-2 mt-4">
            <button class="rv-btn" type="button" @click="saveReceipt()" :disabled="saving" x-text="saving?'Saving...':'Save Receipt'"></button>
            <button class="rv-btn" type="button" @click="resetForm()">Refresh</button>
            <a class="rv-btn no-underline" href="{{ route('dashboard.index') }}">Exit</a>
        </div>

        <div class="mt-6 border border-slate-400 bg-white">
            <div class="bg-slate-200 px-3 py-2 text-sm font-bold">Receipt Vouchers</div>
            <div class="max-h-64 overflow-auto">
                <table class="rv-table">
                    <thead><tr><th>No.</th><th>Date</th><th>Customer</th><th>Mode</th><th>Description</th><th class="text-right">Amount</th></tr></thead>
                    <tbody>
                        <template x-if="vouchers.length===0"><tr><td colspan="6" class="text-center">No receipts recorded.</td></tr></template>
                        <template x-for="voucher in vouchers" :key="voucher.id"><tr>
                            <td x-text="voucher.id"></td><td x-text="formatDate(voucher.created_at)"></td>
                            <td x-text="accountName(voucher.credit_account)"></td><td x-text="voucher.payment_mode"></td>
                            <td x-text="voucher.description || '-'"></td>
                            <td class="text-right" x-text="formatMoney(voucher.amount)"></td>
                        </tr></template>
                    </tbody>
                </table>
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
        customerId:'', amount:'', description:'', mode:'Cash',
        balance:0, balanceSide:'Dr', balanceLoading:false,
        saving:false, message:'', isError:false, showAdjustment:false, adjustmentDirection:'plus',
        adjustmentAmount:'', adjustmentDescription:'',
        accountName(account){return account?(account.name||account.account_title||'-'):'-';},
        selectedCustomerName(){const c=this.customers.find(a=>String(a.id)===String(this.customerId));return this.accountName(c);},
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
            try{const data=await this.post(this.storeUrl,{customer_account_id:this.customerId,amount:this.amount,description:this.description,payment_mode:this.mode});this.vouchers.unshift(data.voucher);this.balance=Number(data.balance||0);this.balanceSide=data.balance_side;this.notify(data.message);this.amount='';this.description='';}
            catch(error){this.notify(error.message,true);}finally{this.saving=false;}
        },
        openAdjustment(direction){this.adjustmentDirection=direction;this.adjustmentAmount='';this.adjustmentDescription='';this.showAdjustment=true;},
        async saveAdjustment(){
            if(!this.customerId)return this.notify('Select a customer.',true);
            if(!this.adjustmentAmount||Number(this.adjustmentAmount)<=0)return this.notify('Amount must be greater than zero.',true);
            if(!this.adjustmentDescription.trim())return this.notify('Description is required.',true);
            this.saving=true;
            try{const data=await this.post(this.adjustmentUrl,{customer_account_id:this.customerId,direction:this.adjustmentDirection,amount:this.adjustmentAmount,description:this.adjustmentDescription});this.balance=Number(data.balance||0);this.balanceSide=data.balance_side;this.notify(data.message);this.showAdjustment=false;}
            catch(error){this.notify(error.message,true);}finally{this.saving=false;}
        },
        resetForm(){this.customerId='';this.amount='';this.description='';this.mode='Cash';this.balance=0;this.balanceSide='Dr';this.message='';}
    };
}
</script>
@endpush
