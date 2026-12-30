@extends('layout.master')

@section('title', 'Deactive Accounts')

@section('content')
    @include('definitions.accounts.partials.styles')

    @php
        $accountsSuccessMessages = [
            'Account Saved Successfully.',
            'Account Updated Successfully.',
            'Account Activated Successfully.',
            'Account Deleted Successfully.',
        ];
    @endphp
    @if (in_array(session('success'), $accountsSuccessMessages, true))
        <script>
            (function () {
                // Clear cached Alpine/form state after an account save so the
                // freshly loaded database list is never overwritten on restore.
                try {
                    sessionStorage.removeItem('definition_form_state:' + window.location.pathname);
                } catch (e) {}
            })();
        </script>
    @endif

    <div x-data="accountsManager()"
         x-show="headerTab === 'definitions'"
         @header-tab-changed.window="headerTab = $event.detail"
         @open-users-modal.window="headerTab = 'users'"
         @open-change-password-modal.window="headerTab = 'users'"
         @open-profile-modal.window="headerTab = 'users'"
         @open-accounts-window.window="openWindow()"
         @keydown.escape.window="if (deleteModalOpen) closeDeleteModal()"
         class="accounts-window-wrapper">

        <div class="aftab-accounts-dialog">
            <!-- Dark Metallic Title Bar -->
            <div class="acc-titlebar">
                <div class="acc-title-left">
                    <span class="acc-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="acc-title-text">AFTAB TRADERS | Accounts Management</span>
                </div>
                <div class="acc-title-controls">
                    <button type="button" @click="minimizeWindow()" class="acc-ctrl-btn" title="Minimize" aria-label="Minimize">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <button type="button" @click="exitToDashboard()" class="acc-ctrl-btn acc-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <div class="acc-dialog-body" x-show="!isMinimized">
                <h2 class="acc-main-heading">Deactive Accounts</h2>

                @if (session('success') || session('error'))
                    <div x-data="{ show: true }"
                         x-init="setTimeout(() => show = false, 3500)"
                         x-show="show"
                         class="mb-2 px-3 py-1.5 text-xs font-semibold rounded border {{ session('error') ? 'bg-red-100 border-red-400 text-red-800' : 'bg-emerald-100 border-emerald-400 text-emerald-800' }}">
                        {{ session('error') ?? session('success') }}
                    </div>
                @endif

                @include('definitions.accounts.partials.details-form')

                @include('definitions.accounts.partials.deactive-accounts-table')
            </div>
        </div>

        <!-- Hidden Delete Form -->
        <form id="accounts-delete-form" :action="deleteAction" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>

        @include('definitions.accounts.partials.delete-modal')
    </div>

    @if (auth()->user()->hasModule('Add New Users'))
        @include('includes.users-management-modal')
    @endif
    @include('includes.change-password-card')
    @include('includes.profile-card')

    <script>
        function accountsManager() {
            const rawAccounts = @json($accounts);
            let submitting = false;

            return {
                headerTab: @json((session('active_form') === 'users_management' || old('active_form') === 'users_management' || session('status') === 'password-updated' || $errors->hasBag('updatePassword') || session('status') === 'profile-updated' || session('active_form') === 'profile_card' || old('active_form') === 'profile_card') ? 'users' : 'definitions'),
                isMinimized: false,
                searchQuery: '',
                isEditMode: {{ old('editing_account_id') ? 'true' : 'false' }},
                formAction: @json(old('editing_account_id') ? url('accounts/' . old('editing_account_id')) : route('accounts.store')),
                deleteAction: '',
                deleteModalOpen: false,
                deleteTarget: null,
                accountsList: rawAccounts,
                errors: {
                    name: @json($errors->first('name')),
                    mobile_1: @json($errors->first('mobile_1')),
                },
                formData: {
                    id: @json(old('editing_account_id')),
                    account_type: @json(old('account_type', 'Customer')),
                    account_title: @json(old('account_title', '')),
                    name: @json(old('name', '')),
                    email: @json(old('email', '')),
                    phone: @json(old('phone', '')),
                    country: @json(old('country', '')),
                    city_type: @json(old('city_type', 'Local')),
                    city: @json(old('city', '')),
                    address: @json(old('address', '')),
                    comments: @json(old('comments', '')),
                    mobile_1: @json(old('mobile_1', '')),
                    mobile_2: @json(old('mobile_2', '')),
                    mobile_3: @json(old('mobile_3', '')),
                    mobile_4: @json(old('mobile_4', '')),
                    bank_account_title: @json(old('bank_account_title', '')),
                    bank_account_no: @json(old('bank_account_no', '')),
                    bank_name: @json(old('bank_name', '')),
                    fax: @json(old('fax', '')),
                    supplier_email: @json(old('supplier_email', '')),
                    is_active: {{ old('name') !== null ? (old('is_active', '0') == '1' ? 'true' : 'false') : 'true' }},
                },

                get filteredAccounts() {
                    if (!this.searchQuery.trim()) {
                        return this.accountsList;
                    }
                    const q = this.searchQuery.toLowerCase();
                    return this.accountsList.filter(acc =>
                        (acc.name && acc.name.toLowerCase().includes(q)) ||
                        (acc.account_title && acc.account_title.toLowerCase().includes(q)) ||
                        (acc.city && acc.city.toLowerCase().includes(q)) ||
                        (acc.address && acc.address.toLowerCase().includes(q)) ||
                        String(acc.id).includes(q)
                    );
                },

                openWindow() {
                    this.headerTab = 'definitions';
                    this.isMinimized = false;
                },

                minimizeWindow() {
                    this.isMinimized = !this.isMinimized;
                },

                exitToDashboard() {
                    window.location.href = '{{ route("dashboard.index", ["parent" => "definitions"]) }}';
                },

                formatDate(value) {
                    if (!value) {
                        return '';
                    }
                    const date = new Date(value);
                    if (Number.isNaN(date.getTime())) {
                        return '';
                    }
                    return date.toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' });
                },

                activateUrl(acc) {
                    return '{{ url("accounts") }}/' + acc.id + '/activate';
                },

                selectAccount(acc) {
                    this.isEditMode = true;
                    this.formAction = '{{ url("accounts") }}/' + acc.id;
                    this.clearErrors();
                    this.formData = {
                        id: acc.id,
                        account_type: acc.account_type || 'Customer',
                        account_title: acc.account_title || '',
                        name: acc.name || '',
                        email: acc.email || '',
                        phone: acc.phone || '',
                        country: acc.country || '',
                        city_type: acc.city_type || 'Local',
                        city: acc.city || '',
                        address: acc.address || '',
                        comments: acc.comments || '',
                        mobile_1: acc.mobile_1 || '',
                        mobile_2: acc.mobile_2 || '',
                        mobile_3: acc.mobile_3 || '',
                        mobile_4: acc.mobile_4 || '',
                        bank_account_title: acc.bank_account_title || '',
                        bank_account_no: acc.bank_account_no || '',
                        bank_name: acc.bank_name || '',
                        fax: acc.fax || '',
                        supplier_email: acc.supplier_email || '',
                        is_active: Boolean(acc.is_active),
                    };
                },

                resetForm() {
                    this.isEditMode = false;
                    this.formAction = '{{ route("accounts.store") }}';
                    this.clearErrors();
                    this.formData = {
                        id: null,
                        account_type: 'Customer',
                        account_title: '',
                        name: '',
                        email: '',
                        phone: '',
                        country: '',
                        city_type: 'Local',
                        city: '',
                        address: '',
                        comments: '',
                        mobile_1: '',
                        mobile_2: '',
                        mobile_3: '',
                        mobile_4: '',
                        bank_account_title: '',
                        bank_account_no: '',
                        bank_name: '',
                        fax: '',
                        supplier_email: '',
                        is_active: true,
                    };
                },

                clearErrors() {
                    this.errors = { name: '', mobile_1: '' };
                },
                submitForm() {
                    if (submitting) {
                        return;
                    }
                    const form = document.getElementById('accounts-mgmt-form');
                    this.clearErrors();

                    const name = String(this.formData.name || '').trim();
                    const whatsapp = String(this.formData.mobile_1 || '').trim();
                    let firstInvalid = null;

                    if (!name) {
                        this.errors.name = 'The name field is required.';
                        firstInvalid = firstInvalid || document.getElementById('acc_name');
                    }
                    if (!whatsapp) {
                        this.errors.mobile_1 = 'The WhatsApp No field is required.';
                        firstInvalid = firstInvalid || document.getElementById('acc_mobile_1');
                    }

                    if (firstInvalid) {
                        firstInvalid.focus();
                        return;
                    }

                    submitting = true;
                    if (window.DefinitionFormState) {
                        window.DefinitionFormState.clearCurrent();
                    }
                    form.submit();
                },

                openDeleteModal(acc) {
                    this.deleteTarget = acc;
                    this.deleteAction = '{{ url("accounts") }}/' + acc.id;
                    this.deleteModalOpen = true;
                },

                closeDeleteModal() {
                    this.deleteModalOpen = false;
                    this.deleteTarget = null;
                },

                confirmDeleteAccount() {
                    if (!this.deleteTarget) {
                        return;
                    }
                    this.deleteAction = '{{ url("accounts") }}/' + this.deleteTarget.id;
                    this.$nextTick(() => {
                        const delForm = document.getElementById('accounts-delete-form');
                        if (delForm) {
                            delForm.submit();
                        }
                    });
                },
            };
        }
    </script>
@endsection


