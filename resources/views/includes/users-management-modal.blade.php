@php
    $modalUsers = \App\Models\User::orderBy('id', 'asc')->get();
@endphp

<div x-data="usersManagement()"
     x-show="isOpen"
     x-cloak
     @open-users-modal.window="openModal()"
     @open-change-password-modal.window="closeModal()"
     @open-profile-modal.window="closeModal()"
     @keydown.escape.window="closeModal()"
     class="users-window-wrapper">

    <div class="aftab-users-dialog">
        <!-- Blue title bar -->
        <div class="aftab-dialog-titlebar">
            <div class="title-left">
                <span class="window-icon">&#9634;</span>
                <span class="window-title-text">User Registration Form</span>
            </div>
            <button type="button" @click="closeToDashboard()" class="window-red-close-btn" title="Close">
                &#10005;
            </button>
        </div>

        <div class="aftab-dialog-body">
            <h2 class="dialog-main-heading">Users Management</h2>

            <div class="dialog-cols-layout">
                <!-- LEFT: tabbed registration form -->
                <div class="dialog-left-col" :style="innerTab === 'account' ? '' : 'width: 100% !important;'">
                    <form id="users-mgmt-form" :action="formAction" method="POST" class="form-content">
                        @csrf
                        <template x-if="isEditMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>
                        <input type="hidden" name="user_id" x-model="formData.id">

                        <div class="dialog-tabs-row">
                            <button type="button"
                                    @click="innerTab = 'account'"
                                    :class="innerTab === 'account' ? 'tab-btn-active' : 'tab-btn-inactive'"
                                    class="dialog-tab-button">
                                <span class="tab-bullet">&#9634;</span> Account Information
                            </button>
                            <button type="button"
                                    @click="innerTab = 'personal'"
                                    :class="innerTab === 'personal' ? 'tab-btn-active' : 'tab-btn-inactive'"
                                    class="dialog-tab-button">
                                <span class="tab-bullet">&#9634;</span> Personal Information
                            </button>
                            <button type="button"
                                    @click="innerTab = 'rights'"
                                    :class="innerTab === 'rights' ? 'tab-btn-active' : 'tab-btn-inactive'"
                                    class="dialog-tab-button">
                                <span class="tab-bullet">&#9634;</span> Module Rights
                            </button>
                        </div>

                        <!-- Account Information -->
                        <div x-show="innerTab === 'account'" class="dialog-form-box">
                            <div class="form-field-row">
                                <label class="field-label-red">User Name:</label>
                                <input type="text" name="name" x-model="formData.name" required class="field-input-box active-input">
                            </div>
                            <div class="form-field-row">
                                <label class="field-label-red">Password:</label>
                                <input type="password" name="password" x-model="formData.password" :required="!isEditMode" class="field-input-box">
                            </div>
                            <div class="form-field-row">
                                <label class="field-label-red">Confirm Password:</label>
                                <input type="password" name="password_confirmation" x-model="formData.password_confirmation" :required="!isEditMode" class="field-input-box">
                            </div>
                            <div class="form-field-row">
                                <label class="field-label-red">Account Type:</label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="account_type" value="Administrator" x-model="formData.is_admin" class="native-checkbox">
                                    <span>Administrator</span>
                                </label>
                            </div>
                            <div class="form-field-row">
                                <label class="field-label-red">Status:</label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="status" value="active" x-model="formData.is_active" class="native-checkbox">
                                    <span>Is Active / De-Active</span>
                                </label>
                            </div>
                        </div>

                        <!-- Personal Information -->
                        <div x-show="innerTab === 'personal'" style="display: none;" class="dialog-form-box wide-form-box">
                            <div class="form-field-row">
                                <label class="field-label-red">Full Name:</label>
                                <input type="text" name="full_name" x-model="formData.full_name" class="field-input-box wide-input">
                            </div>
                            <div class="form-field-row">
                                <label class="field-label-red">Father Name:</label>
                                <input type="text" name="father_name" x-model="formData.father_name" class="field-input-box wide-input">
                            </div>
                            <div class="form-field-row">
                                <label class="field-label-red">CNIC:</label>
                                <input type="text" name="cnic" x-model="formData.cnic" class="field-input-box wide-input">
                            </div>
                            <div class="form-field-row">
                                <label class="field-label-red">Phone:</label>
                                <input type="text" name="phone" x-model="formData.phone" class="field-input-box wide-input">
                            </div>
                            <div class="form-field-row">
                                <label class="field-label-red">Mobile:</label>
                                <input type="text" name="mobile" x-model="formData.mobile" class="field-input-box wide-input">
                            </div>
                            <div class="form-field-row address-row">
                                <label class="field-label-red">Address:</label>
                                <input type="text" name="address" x-model="formData.address" class="field-input-box wide-input">
                                <button type="button" class="bevel-btn browse-btn">Browse Picture</button>
                            </div>
                            <input type="hidden" name="picture" x-model="formData.picture">
                        </div>

                        <!-- Module Rights -->
                        <div x-show="innerTab === 'rights'" style="display: none;" class="dialog-form-box wide-form-box">
                            <div class="module-rights-head">Security Module</div>
                            <div class="form-field-row select-all-row">
                                <label class="checkbox-label">
                                    <input type="checkbox" class="native-checkbox" :checked="formData.modules.length === allModules.length" @change="toggleAllModules($event.target.checked)">
                                    <span>Select All</span>
                                </label>
                            </div>
                            <div class="module-rights-grid">
                                <div class="module-group">
                                    <div class="module-group-title">Users</div>
                                    <label><input type="checkbox" value="Add New Users" name="modules[]" x-model="formData.modules" class="native-checkbox"> Add New Users</label>
                                    <label><input type="checkbox" value="Add New Customers" name="modules[]" x-model="formData.modules" class="native-checkbox"> Add New Customers</label>
                                </div>
                                <div class="module-group">
                                    <div class="module-group-title">Definitions</div>
                                    <label><input type="checkbox" value="Add New Product" name="modules[]" x-model="formData.modules" class="native-checkbox"> Add New Product</label>
                                </div>
                                <div class="module-group">
                                    <div class="module-group-title">Stock Management</div>
                                    <label><input type="checkbox" value="Stock Management" name="modules[]" x-model="formData.modules" class="native-checkbox"> Stock Management</label>
                                </div>
                                <div class="module-group">
                                    <div class="module-group-title">Invoice / Voucher Preview</div>
                                    <label><input type="checkbox" value="Invoice / Voucher Preview" name="modules[]" x-model="formData.modules" class="native-checkbox"> Invoice / Voucher Preview</label>
                                </div>
                                <div class="module-group module-group-reports">
                                    <div class="module-group-title">Reports</div>
                                    <div class="reports-grid">
                                        <template x-for="module in reportModules" :key="module">
                                            <label><input type="checkbox" :value="module" name="modules[]" x-model="formData.modules" class="native-checkbox"> <span x-text="module"></span></label>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- RIGHT: users list (account tab only) -->
                <div class="dialog-right-col" x-show="innerTab === 'account'">
                    <div class="search-input-row">
                        <label class="field-label-red">Search:</label>
                        <input type="text" x-model="searchQuery" class="search-box-input">
                    </div>

                    <div class="dialog-table-wrap">
                        <table class="dialog-users-table">
                            <thead>
                                <tr>
                                    <th>User Name</th>
                                    <th>Login Name</th>
                                    <th>Password</th>
                                    <th>Create Date</th>
                                    <th>IsActive</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="user in filteredUsers" :key="user.id">
                                    <tr @click="selectUser(user)"
                                        :class="formData.id === user.id ? 'row-selected' : ''"
                                        class="table-data-row">
                                        <td style="font-weight: 600; color: #222;" x-text="user.name"></td>
                                        <td x-text="user.email"></td>
                                        <td x-text="'••••••'"></td>
                                        <td x-text="formatDate(user.created_at)"></td>
                                        <td style="text-align: center;">Active</td>
                                    </tr>
                                </template>
                                <tr x-show="filteredUsers.length === 0">
                                    <td colspan="5" style="text-align: center; padding: 20px; color: #888;">No users found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Action buttons: Refresh, Save, Exit only -->
            <div class="dialog-footer-actions">
                <button type="button" @click="resetForm()" class="bevel-btn" title="Refresh">
                    <span class="btn-icon">&#9634;</span><span>Refresh</span>
                </button>
                <button type="button" @click="submitForm()" class="bevel-btn" title="Save">
                    <span class="btn-icon">&#9634;</span><span>Save</span>
                </button>
                <button type="button" @click="closeToDashboard()" class="bevel-btn" title="Exit">
                    <span class="btn-icon">&#9634;</span><span>Exit</span>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Embedded Desktop Dialog Styles - Guaranteeing 100% Match to Reference Image */
.users-window-wrapper {
  width: 100% !important;
  display: flex;
  justify-content: center !important;
  margin-top: 10px !important;
  margin-bottom: 20px !important;
}

.aftab-users-dialog {
  width: 100% !important;
  max-width: 1150px !important;
  background-color: #cbd2e0 !important;
  border: 2px solid #6f86ad !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.28) !important;
  border-radius: 4px !important;
  overflow: hidden !important;
  font-family: Arial, Tahoma, Segoe UI, sans-serif !important;
}

/* Blue Title Bar */
.aftab-dialog-titlebar {
  background: linear-gradient(180deg, #34405a 0%, #222b3d 100%) !important;
  height: 28px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  padding: 0 8px 0 10px !important;
  user-select: none !important;
  border-bottom: 1px solid #1b2233 !important;
}

.aftab-dialog-titlebar .title-left {
  display: flex !important;
  align-items: center !important;
  gap: 6px !important;
}

.aftab-dialog-titlebar .window-icon {
  color: #ffffff !important;
  font-size: 13px !important;
  font-weight: bold !important;
}

.aftab-dialog-titlebar .window-title-text {
  color: #ffffff !important;
  font-weight: bold !important;
  font-size: 12px !important;
  letter-spacing: 0.3px !important;
}

.aftab-dialog-titlebar .window-red-close-btn {
  background-color: #d32f2f !important;
  color: #ffffff !important;
  width: 20px !important;
  height: 18px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-size: 11px !important;
  font-weight: bold !important;
  cursor: pointer !important;
  border: 1px solid #b71c1c !important;
  border-radius: 2px !important;
  line-height: 1 !important;
  padding: 0 !important;
}

.aftab-dialog-titlebar .window-red-close-btn:hover {
  background-color: #b71c1c !important;
}

/* Dialog Body */
.aftab-dialog-body {
  background-color: #cbd2e0 !important;
  padding: 14px 18px 14px 18px !important;
}

.dialog-main-heading {
  text-align: center !important;
  font-size: 19px !important;
  font-weight: bold !important;
  color: #1f2a3d !important;
  text-decoration: underline !important;
  margin: 0 0 14px 0 !important;
  user-select: none !important;
}

/* Two Columns Layout */
.dialog-cols-layout {
  display: flex !important;
  flex-direction: row !important;
  gap: 16px !important;
  align-items: flex-start !important;
}

@media (max-width: 768px) {
  .dialog-cols-layout {
    flex-direction: column !important;
  }
}

.dialog-left-col {
  width: 500px !important;
  flex-shrink: 0 !important;
}

@media (max-width: 768px) {
  .dialog-left-col {
    width: 100% !important;
  }
}

.dialog-right-col {
  flex: 1 !important;
  min-width: 0 !important;
  display: flex;
  flex-direction: column !important;
  gap: 6px !important;
}

/* Tabs Header */
.dialog-tabs-row {
  display: flex !important;
  align-items: flex-end !important;
  gap: 2px !important;
  user-select: none !important;
}

.dialog-tab-button {
  width: 170px !important;
  min-height: 42px !important;
  padding: 5px 12px !important;
  font-size: 12px !important;
  line-height: 1.15 !important;
  white-space: normal !important;
  text-align: center !important;
  justify-content: center !important;
  border-radius: 3px 3px 0 0 !important;
  border: 1px solid #8ea2bd !important;
  border-bottom: none !important;
  cursor: pointer !important;
  display: inline-flex !important;
  align-items: center !important;
  gap: 5px !important;
  outline: none !important;
  font-family: inherit !important;
}

.dialog-tab-button .tab-bullet {
  font-size: 11px !important;
}

/* Open tab: outlined and highlighted exactly like the system theme */
.tab-btn-active {
  background-color: #8f9cac !important;
  color: #172033 !important;
  font-weight: bold !important;
  border-color: #5f6f82 !important;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25) !important;
}

.tab-btn-inactive {
  background-color: #b8c5d4 !important;
  color: #243247 !important;
  font-weight: normal !important;
}

.tab-btn-inactive:hover {
  background-color: #aebdcf !important;
}

/* Form Box */
.dialog-form-box {
  background-color: #cbd2e0 !important;
  border: 1px solid #8ea2bd !important;
  padding: 14px 12px !important;
}

.wide-form-box {
  min-height: 210px !important;
}

.wide-input {
  width: 420px !important;
  max-width: calc(100% - 170px) !important;
}

.address-row .browse-btn {
  margin-left: 2px !important;
  white-space: nowrap !important;
}

.form-content {
  display: flex !important;
  flex-direction: column !important;
  gap: 10px !important;
  margin: 0 !important;
}

.form-field-row {
  display: flex !important;
  align-items: center !important;
  gap: 8px !important;
}

.field-label-red {
  color: #2b3648 !important;
  font-weight: bold !important;
  font-size: 12px !important;
  width: 150px !important;
  text-align: right !important;
  flex-shrink: 0 !important;
  user-select: none !important;
}

.field-input-box {
  background-color: #f4f7fa !important;
  border: 1px solid #8ea2bd !important;
  height: 25px !important;
  padding: 2px 6px !important;
  font-size: 12px !important;
  color: #111827 !important;
  outline: none !important;
  width: 250px !important;
  border-radius: 0 !important;
}

.field-input-box.active-input {
  border: 2px solid #5f6f82 !important;
}

.field-input-box:focus {
  border: 2px solid #34405a !important;
}

.checkbox-label {
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
  font-size: 12px !important;
  color: #222222 !important;
  cursor: pointer !important;
  user-select: none !important;
}

.native-checkbox {
  width: 14px !important;
  height: 14px !important;
  accent-color: #34405a !important;
  margin: 0 !important;
}

/* Search Row */
.search-input-row {
  display: flex !important;
  align-items: center !important;
  gap: 6px !important;
  user-select: none !important;
}

.search-box-input {
  background-color: #f4f7fa !important;
  border: 1px solid #8ea2bd !important;
  height: 24px !important;
  width: 180px !important;
  padding: 2px 6px !important;
  font-size: 12px !important;
  color: #111827 !important;
  outline: none !important;
  border-radius: 0 !important;
}

.search-box-input:focus {
  border-color: #34405a !important;
}

/* Users Table */
.dialog-table-wrap {
  background-color: #cbd2e0 !important;
  border: 1px solid #8ea2bd !important;
  height: 190px !important;
  overflow-y: auto !important;
  margin-top: 4px !important;
}

.dialog-users-table {
  width: 100% !important;
  border-collapse: collapse !important;
  font-size: 11px !important;
  color: #222222 !important;
}

.dialog-users-table thead tr {
  background: linear-gradient(180deg, #34405a 0%, #222b3d 100%) !important;
  color: #ffffff !important;
  height: 24px !important;
  user-select: none !important;
  position: sticky !important;
  top: 0 !important;
}

.dialog-users-table th {
  padding: 3px 8px !important;
  font-weight: bold !important;
  border-right: 1px solid rgba(255, 255, 255, 0.25) !important;
}

.dialog-users-table th:last-child {
  border-right: none !important;
}

.table-data-row {
  height: 22px !important;
  cursor: pointer !important;
  border-bottom: 1px solid #cbd2e0 !important;
  user-select: none !important;
}

.table-data-row:hover {
  background-color: #e8edf5 !important;
}

.table-data-row.row-selected {
  background-color: #aebdcf !important;
  font-weight: bold !important;
}

.table-data-row td {
  padding: 3px 8px !important;
  border-right: 1px solid #cbd2e0 !important;
}

.table-data-row td:last-child {
  border-right: none !important;
}

/* Module Rights */
.module-rights-head {
  color: #1f2a3d !important;
  font-size: 12px !important;
  font-weight: bold !important;
  margin-bottom: 8px !important;
}

.select-all-row {
  margin-bottom: 8px !important;
}

.module-rights-grid {
  display: grid !important;
  grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
  gap: 10px 14px !important;
}

.module-group {
  display: flex !important;
  flex-direction: column !important;
  gap: 4px !important;
  font-size: 12px !important;
  color: #243247 !important;
}

.module-group-title {
  font-weight: bold !important;
  color: #1f2a3d !important;
  margin-bottom: 2px !important;
}

.module-group-reports {
  grid-column: 1 / -1 !important;
}

.reports-grid {
  display: grid !important;
  grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
  gap: 4px 14px !important;
}

.module-group label,
.reports-grid label {
  display: flex !important;
  align-items: center !important;
  gap: 5px !important;
  font-size: 12px !important;
  color: #243247 !important;
  cursor: pointer !important;
}

/* Bottom Action Buttons */
.dialog-footer-actions {
  display: flex !important;
  align-items: center !important;
  justify-content: flex-end !important;
  gap: 8px !important;
  margin-top: 14px !important;
  user-select: none !important;
}

.bevel-btn {
  background: linear-gradient(180deg, #f8fafc 0%, #d7dee9 100%) !important;
  border: 1px solid #7a889b !important;
  border-radius: 3px !important;
  padding: 3px 14px !important;
  font-size: 12px !important;
  font-weight: 500 !important;
  color: #1c2838 !important;
  cursor: pointer !important;
  display: inline-flex !important;
  align-items: center !important;
  gap: 5px !important;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1) !important;
  outline: none !important;
  font-family: inherit !important;
}

.bevel-btn:hover {
  background: linear-gradient(180deg, #f1f5f9 0%, #c9d3e0 100%) !important;
  border-color: #5b6c82 !important;
}

.bevel-btn:active {
  background: #cbd2e0 !important;
  box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.15) !important;
}

.bevel-btn .btn-icon {
  font-size: 11px !important;
  color: #444 !important;
}
</style>

<script>
function usersManagement() {
    const rawUsers = @json($modalUsers);

    return {
        isOpen: false,
        innerTab: 'account',
        searchQuery: '',
        isEditMode: false,
        formAction: '{{ route("users.store") }}',
        deleteAction: '',
        usersList: rawUsers,
        reportModules: [
            'Sale Invoice',
            'Retail Invoice',
            'Payment Voucher',
            'Bank Statement Adjustment Form',
            'Bank Statement Entry',
            'Ledger Report',
            'Debitors Report',
            'E Day Book Report',
            'Bank Statement Report'
        ],
        allModules: [
            'Add New Users',
            'Add New Customers',
            'Add New Product',
            'Stock Management',
            'Invoice / Voucher Preview',
            'Sale Invoice',
            'Retail Invoice',
            'Payment Voucher',
            'Bank Statement Adjustment Form',
            'Bank Statement Entry',
            'Ledger Report',
            'Debitors Report',
            'E Day Book Report',
            'Bank Statement Report'
        ],
        formData: {
            id: null,
            name: '',
            full_name: '',
            father_name: '',
            cnic: '',
            phone: '',
            mobile: '',
            address: '',
            picture: '',
            modules: [],
            password: '',
            password_confirmation: '',
            is_admin: false,
            is_active: true
        },

        get filteredUsers() {
            if (!this.searchQuery.trim()) {
                return this.usersList;
            }
            const q = this.searchQuery.toLowerCase();
            return this.usersList.filter(u => 
                (u.name && u.name.toLowerCase().includes(q)) || 
                (u.user_type && u.user_type.toLowerCase().includes(q))
            );
        },

        openModal() {
            this.isOpen = true;
            this.resetForm();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        closeModal() {
            this.isOpen = false;
        },

        closeToDashboard() {
            const dashboardUrl = '{{ route("dashboard.index") }}';
            const dashboardPath = new URL(dashboardUrl, window.location.origin).pathname;

            if (window.location.pathname !== dashboardPath) {
                window.location.href = dashboardUrl;
                return;
            }

            this.isOpen = false;
        },

        formatDate(value) {
            if (!value) {
                return '';
            }

            const date = new Date(value);
            if (Number.isNaN(date.getTime())) {
                return '';
            }

            return date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        },

        resetForm() {
            this.isEditMode = false;
            this.formAction = '{{ route("users.store") }}';
            this.deleteAction = '';
            this.formData = {
                id: null,
                name: '',
                full_name: '',
                father_name: '',
                cnic: '',
                phone: '',
                mobile: '',
                address: '',
                picture: '',
                modules: [],
                password: '',
                password_confirmation: '',
                is_admin: false,
                is_active: true
            };
        },

        selectUser(user) {
            this.isEditMode = true;
            this.formAction = '{{ url("users") }}/' + user.id;
            this.deleteAction = '{{ url("users") }}/' + user.id;
            this.formData = {
                id: user.id,
                name: user.name || '',
                full_name: user.full_name || user.name || '',
                father_name: user.father_name || '',
                cnic: user.cnic || '',
                phone: user.phone || '',
                mobile: user.mobile || '',
                address: user.address || '',
                picture: user.picture || '',
                modules: user.modules || [],
                password: '',
                password_confirmation: '',
                is_admin: (user.user_type === 'SuperAdmin' || user.user_type === 'Administrator'),
                is_active: true
            };
        },

        toggleAllModules(checked) {
            this.formData.modules = checked ? [...this.allModules] : [];
        },

        submitForm() {
            const form = document.getElementById('users-mgmt-form');
            if (!this.formData.name.trim()) {
                alert('Please enter a User Name.');
                return;
            }
            if (!this.isEditMode && !this.formData.password) {
                alert('Please enter a Password.');
                return;
            }
            if (this.formData.password && this.formData.password !== this.formData.password_confirmation) {
                alert('Password and Confirm Password do not match.');
                return;
            }
            form.submit();
        },

        deleteUser() {
            if (!this.formData.id) {
                alert('Please select a user to delete.');
                return;
            }
            if (confirm('Are you sure you want to delete user "' + this.formData.name + '"?')) {
                const delForm = document.getElementById('users-mgmt-delete-form');
                delForm.submit();
            }
        }
    };
}
</script>
