@php
    $modalUsers = \App\Models\User::where(function ($q) {
        $q->whereNull('user_type')->orWhere('user_type', '!=', 'SuperAdmin');
    })->orderBy('id', 'asc')->get()->map(function ($u) {
        $data = $u->toArray();
        $data['display_password'] = $u->getDisplayPassword();
        return $data;
    });

    $isPasswordOrProfileOpen = session('status') === 'password-updated'
        || $errors->hasBag('updatePassword')
        || request('open') === 'password'
        || session('status') === 'profile-updated'
        || session('active_form') === 'profile_card'
        || old('active_form') === 'profile_card';

    $canManageUsers = auth()->user()?->hasModule('Add New Users') ?? false;
    $shouldOpenUsersModal = $canManageUsers && (
        session('active_form') === 'users_management'
        || old('active_form') === 'users_management'
        || request('open') === 'users'
        || (request()->routeIs('dashboard.*') && !$isPasswordOrProfileOpen)
    );
    $initialUsersTab = session('active_tab') ?? old('active_tab') ?? 'account';
    if (!in_array($initialUsersTab, ['account', 'personal', 'rights'], true)) {
        $initialUsersTab = 'account';
    }
@endphp

<div x-data="usersManagement()"
     x-show="isOpen"
     x-cloak
     @open-users-modal.window="openModal()"
     @open-change-password-modal.window="closeModal()"
     @open-profile-modal.window="closeModal()"
     @header-tab-changed.window="handleHeaderTab($event.detail)"
     @keydown.escape.window="deleteModalOpen ? closeDeleteModal() : closeModal()"
     class="users-window-wrapper">

    <div class="aftab-users-dialog">
        <!-- Dark metallic title bar -->
        <div class="aftab-dialog-titlebar">
            <div class="title-left">
                <span class="window-icon"><i class="fa-solid fa-circle-dot"></i></span>
                <span class="window-title-text">User Registration Form</span>
            </div>
            <div class="title-controls">
                <button type="button" @click="closeModal()" class="window-ctrl-btn" title="Minimize" aria-label="Minimize">
                    <i class="fa-solid fa-minus"></i>
                </button>
                <button type="button" @click="closeToDashboard()" class="window-ctrl-btn window-ctrl-close" title="Close" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="aftab-dialog-body">
            <h2 class="dialog-main-heading">Users Management</h2>

            @if (session('active_form') === 'users_management' && (session('success') || session('error')))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3500)"
                     x-show="show"
                     class="mb-2 px-3 py-1.5 text-xs font-semibold rounded border {{ session('error') ? 'bg-red-100 border-red-400 text-red-800' : 'bg-emerald-100 border-emerald-400 text-emerald-800' }}">
                    {{ session('error') ?? session('success') }}
                </div>
            @endif

            <form id="users-mgmt-form" :action="formAction" method="POST" enctype="multipart/form-data" class="form-content">
                @csrf
                <template x-if="isEditMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <input type="hidden" name="user_id" x-model="formData.id">
                <input type="hidden" name="active_form" value="users_management">
                <input type="hidden" name="active_tab" :value="innerTab">

                <div class="dialog-tabs-row">
                    <button type="button"
                            @click="innerTab = 'account'"
                            :class="innerTab === 'account' ? 'tab-btn-active' : 'tab-btn-inactive'"
                            class="dialog-tab-button">
                        <i class="fa-solid fa-address-card tab-icon-account"></i>
                        <span>Account Information</span>
                    </button>
                    <button type="button"
                            @click="innerTab = 'personal'"
                            :class="innerTab === 'personal' ? 'tab-btn-active' : 'tab-btn-inactive'"
                            class="dialog-tab-button">
                        <i class="fa-solid fa-user tab-icon-personal"></i>
                        <span>Personal Information</span>
                    </button>
                    <button type="button"
                            @click="innerTab = 'rights'"
                            :class="innerTab === 'rights' ? 'tab-btn-active' : 'tab-btn-inactive'"
                            class="dialog-tab-button">
                        <i class="fa-solid fa-key tab-icon-rights"></i>
                        <span>Module Rights</span>
                    </button>
                </div>

                <div class="dialog-panel">
                    <div class="dialog-panel-subbar">
                        <span x-show="innerTab === 'account'">&gt;&gt; Account Information</span>
                        <span x-show="innerTab === 'personal'" style="display: none;">&gt;&gt; Personal Information</span>
                        <span x-show="innerTab === 'rights'" style="display: none;">&gt;&gt; Security Module</span>
                    </div>

                    <!-- TAB 1: Account Information -->
                    <div x-show="innerTab === 'account'" class="dialog-panel-inner">
                        <div class="dialog-cols-layout">
                            <div class="dialog-left-col">
                                <div class="form-field-row">
                                    <label class="field-label-dark">User Name:</label>
                                    <div class="field-input-wrap">
                                        <input type="text" name="name" x-model="formData.name" required class="field-input-box">
                                        <span class="req-star">*</span>
                                    </div>
                                </div>
                                <div class="form-field-row">
                                    <label class="field-label-dark">Password:</label>
                                    <div class="field-input-wrap">
                                        <input :type="showPassword ? 'text' : 'password'" name="password" x-model="formData.password" :required="!isEditMode" class="field-input-box">
                                        <button type="button" @click="showPassword = !showPassword" class="pw-eye-btn" :title="showPassword ? 'Hide password' : 'Show password'" aria-label="Toggle password visibility">
                                            <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                        <span class="req-star">*</span>
                                    </div>
                                </div>
                                <div class="form-field-row">
                                    <label class="field-label-dark">Confirm Password:</label>
                                    <div class="field-input-wrap">
                                        <input :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" x-model="formData.password_confirmation" :required="!isEditMode" class="field-input-box">
                                        <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="pw-eye-btn" :title="showConfirmPassword ? 'Hide password' : 'Show password'" aria-label="Toggle confirm password visibility">
                                            <i class="fa-solid" :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                        <span class="req-star">*</span>
                                    </div>
                                </div>
                                {{-- <div class="form-field-row">
                                    <label class="field-label-red">Account Type:</label>
                                    <label class="checkbox-label checkbox-label-red">
                                        <input type="checkbox" name="account_type" value="Administrator" x-model="formData.is_admin" class="native-checkbox">
                                        <span>Administrator</span>
                                    </label>
                                </div> --}}
                                <div class="form-field-row">
                                    <label class="field-label-red">Status:</label>
                                    <label class="checkbox-label checkbox-label-red">
                                        <input type="checkbox" name="status" value="active" x-model="formData.is_active" class="native-checkbox">
                                        <span>Is Active/De-Active</span>
                                    </label>
                                </div>
                            </div>

                            <div class="dialog-right-col">
                                <div class="users-list-header">
                                    <div class="users-list-tab">
                                        <i class="fa-solid fa-users users-list-tab-icon"></i>
                                        <span>All Users List</span>
                                    </div>
                                    <div class="search-input-row">
                                        <input type="text" x-model="searchQuery" placeholder="Search users..." class="search-box-input">
                                    </div>
                                </div>

                                <div class="dialog-table-wrap">
                                    <table class="dialog-users-table">
                                        <thead>
                                            <tr>
                                                <th>FullName</th>
                                                <th>LoginName</th>
                                                <th>Password</th>
                                                <th>CreationDate</th>
                                                <th>IsActive</th>
                                                <th>Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template x-for="(user, idx) in filteredUsers" :key="user.id">
                                                <tr @click="selectUser(user)"
                                                    :class="formData.id === user.id ? 'row-selected' : (idx % 2 === 1 ? 'row-alt' : '')"
                                                    class="table-data-row">
                                                    <td x-text="user.full_name"></td>
                                                    <td x-text="user.name"></td>
                                                    <td x-text="user.display_password || '••••••'"></td>
                                                    <td x-text="formatDate(user.created_at)"></td>
                                                    <td style="text-align: center;">
                                                        <input type="checkbox" checked disabled class="native-checkbox">
                                                    </td>
                                                    <td style="text-align: center;" @click.stop>
                                                        <button type="button"
                                                                x-show="user.id !== currentUserId && user.user_type !== 'SuperAdmin'"
                                                                @click="openDeleteModal(user)"
                                                                class="table-delete-btn"
                                                                title="Delete User"
                                                                aria-label="Delete User">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                        <span x-show="user.id === currentUserId || user.user_type === 'SuperAdmin'"
                                                              class="table-delete-disabled"
                                                              title="Protected account">&mdash;</span>
                                                    </td>
                                                </tr>
                                            </template>
                                            <tr x-show="filteredUsers.length === 0">
                                                <td colspan="6" style="text-align: center; padding: 20px; background: #fff; color: #666;">No users found.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: Personal Information -->
                    <div x-show="innerTab === 'personal'" style="display: none;" class="dialog-panel-inner">
                        <div class="personal-layout">
                            <div class="personal-fields-col">
                                <div class="form-field-row">
                                    <label class="field-label-dark">Full Name:</label>
                                    <div class="field-input-wrap">
                                        <input type="text" name="full_name" x-model="formData.full_name" class="field-input-box">
                                        <span class="req-star">*</span>
                                    </div>
                                </div>
                                <div class="form-field-row">
                                    <label class="field-label-dark">Father Name:</label>
                                    <div class="field-input-wrap">
                                        <input type="text" name="father_name" x-model="formData.father_name" class="field-input-box">
                                    </div>
                                </div>
                                <div class="form-field-row">
                                    <label class="field-label-dark">N.I.C</label>
                                    <div class="field-input-wrap">
                                        <input type="text" name="cnic" x-model="formData.cnic" class="field-input-box">
                                    </div>
                                </div>
                                <div class="form-field-row">
                                    <label class="field-label-dark">Phone:</label>
                                    <div class="field-input-wrap">
                                        <input type="text" name="phone" x-model="formData.phone" class="field-input-box">
                                    </div>
                                </div>
                                <div class="form-field-row">
                                    <label class="field-label-dark">Mobile:</label>
                                    <div class="field-input-wrap">
                                        <input type="text" name="mobile" x-model="formData.mobile" class="field-input-box">
                                    </div>
                                </div>
                                <div class="form-field-row form-field-row-top">
                                    <label class="field-label-dark">Address:</label>
                                    <div class="field-input-wrap">
                                        <textarea name="address" x-model="formData.address" rows="4" class="field-textarea-box"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="personal-photo-col">
                                <div class="photo-preview-box">
                                    <img x-show="picturePreview" :src="picturePreview" x-on:error="if (picturePreview) picturePreview = ''" alt="User Picture" class="photo-preview-img" style="display: none;">
                                    <span x-show="!picturePreview" class="photo-placeholder-text">
                                        <i class="fa-solid fa-user" style="font-size: 42px; color: #cbd5e1; display: block; margin-bottom: 4px;"></i>
                                        <span x-text="formData.picture ? formData.picture : 'No Picture'"></span>
                                    </span>
                                </div>
                                <input type="file" name="picture_file" x-ref="pictureInput" accept="image/*" style="display: none;" @change="handlePictureSelect($event)">
                                <input type="hidden" name="picture" x-model="formData.picture">
                                <button type="button" @click="$refs.pictureInput.click()" class="bevel-btn browse-pic-btn">Browse Picture</button>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 3: Module Rights -->
                    <div x-show="innerTab === 'rights'" style="display: none;" class="dialog-panel-inner">
                        <div class="rights-top-grid">
                            <div class="rights-fieldset">
                                <div class="rights-fieldset-title">Users</div>
                                <div class="rights-fieldset-body">
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Add New Users" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Add New Users</span>
                                    </label>
                                </div>
                            </div>

                            <div class="rights-fieldset">
                                <div class="rights-fieldset-title">Definitions</div>
                                <div class="rights-fieldset-body rights-defs-grid">
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Add New Customers" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Add New Customers</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Add New Product" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Add New Product</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Add New Purchase Product" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Add New Purchase Product</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Stock Management" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Stock Management</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Invoice / Voucher Preview" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Invoice / Voucher Preview</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="rights-reports-row">
                            <div class="rights-fieldset">
                                <div class="rights-fieldset-title">Reports</div>
                                <div class="rights-fieldset-body rights-reports-inner-grid">
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Sale Invoice" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Sale Invoice</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Payment Voucher" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Payment Voucher</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Retail Invoice" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Retail Invoice</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Bank Statement Adjustment Form" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Bank Statement Adjustment Form</span>
                                    </label>
                                    <label class="rights-check-label rights-col-offset">
                                        <input type="checkbox" value="Bank Statement Entry" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Bank Statement Entry</span>
                                    </label>
                                </div>
                            </div>

                            <div class="rights-fieldset">
                                <div class="rights-fieldset-title">Reports</div>
                                <div class="rights-fieldset-body rights-reports-inner-grid">
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Ledger Report" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Ledger Report</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="E Day Book Report" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Day Book Report</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Debitors Report" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Debitors Report</span>
                                    </label>
                                    <label class="rights-check-label">
                                        <input type="checkbox" value="Bank Statement Report" name="modules[]" x-model="formData.modules" class="native-checkbox">
                                        <span>Bank Statement Report</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="rights-select-all-wrap">
                            <button type="button"
                                    @click="toggleAllModules(formData.modules.length !== allModules.length)"
                                    class="bevel-btn select-all-btn"
                                    x-text="formData.modules.length === allModules.length ? 'Unselect All' : 'Select All'">
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Action buttons: Save, Refresh, Exit matching reference screenshots -->
            <div class="dialog-footer-actions">
                <button type="button" @click="submitForm()" class="bevel-btn bevel-btn-wide" title="Save">
                    <i class="fa-solid fa-floppy-disk btn-icon-save"></i><span>Save</span>
                </button>
                <button type="button" @click="resetForm()" class="bevel-btn bevel-btn-wide" title="Refresh">
                    <i class="fa-solid fa-rotate btn-icon-refresh"></i><span>Refresh</span>
                </button>
                <button type="button" @click="closeToDashboard()" class="bevel-btn bevel-btn-wide" title="Exit">
                    <i class="fa-solid fa-square-xmark btn-icon-exit"></i><span>Exit</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden delete form -->
    <form id="users-mgmt-delete-form" :action="deleteAction" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
        <input type="hidden" name="active_form" value="users_management">
        <input type="hidden" name="active_tab" :value="innerTab">
    </form>

    <!-- Compact Professional Delete Confirmation Modal (Yes / No) -->
    <div x-show="deleteModalOpen"
         x-cloak
         style="display: none;"
         class="delete-confirm-backdrop"
         role="dialog"
         aria-labelledby="delete-user-modal-title">
        <div class="delete-confirm-card">
            <div class="delete-confirm-header">
                <div class="delete-confirm-title-wrap">
                    <span class="delete-confirm-badge">
                        <i class="fa-solid fa-trash-can"></i>
                    </span>
                    <p id="delete-user-modal-title" class="delete-confirm-title">Are you sure?</p>
                </div>
                <button type="button" @click="closeDeleteModal()" class="delete-confirm-close" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="delete-confirm-body">
                <div class="delete-confirm-user-card" x-show="deleteTarget">
                    <div class="delete-confirm-avatar" x-text="((deleteTarget?.full_name || deleteTarget?.name || 'U').charAt(0)).toUpperCase()"></div>
                    <div class="delete-confirm-user-meta">
                        <div class="delete-confirm-user-name" x-text="deleteTarget?.full_name || deleteTarget?.name || ''"></div>
                        <div class="delete-confirm-user-email" x-text="deleteTarget?.email || deleteTarget?.name || ''"></div>
                    </div>
                </div>
            </div>

            <div class="delete-confirm-footer">
                <button type="button" @click="closeDeleteModal()" class="delete-btn-cancel">
                    No
                </button>
                <button type="button" @click="confirmDeleteUser()" class="delete-btn-confirm">
                    <i class="fa-solid fa-check"></i>
                    <span>Yes</span>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Classic Desktop Window Dialog Styles - 100% Reference Match + Full Responsiveness */
.users-window-wrapper,
.users-window-wrapper * {
  box-sizing: border-box;
}

.users-window-wrapper {
  width: 100% !important;
  display: flex;
  justify-content: center !important;
  margin-top: 10px !important;
  margin-bottom: 20px !important;
}

.aftab-users-dialog {
  width: 100% !important;
  max-width: 1020px !important;
  background-color: #eaedf1 !important;
  border: 1px solid #3f444d !important;
  box-shadow: 0 8px 28px rgba(0, 0, 0, 0.3) !important;
  border-radius: 3px !important;
  overflow: hidden !important;
  font-family: 'Segoe UI', Tahoma, Arial, sans-serif !important;
}

/* Dark Metallic Title Bar */
.aftab-dialog-titlebar {
  background: linear-gradient(180deg, #52565e 0%, #31343a 52%, #26292e 100%) !important;
  min-height: 30px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  gap: 8px !important;
  padding: 4px 8px 4px 10px !important;
  user-select: none !important;
  border-bottom: 1px solid #1c1e22 !important;
}

.aftab-dialog-titlebar .title-left {
  display: flex !important;
  align-items: center !important;
  gap: 7px !important;
  min-width: 0 !important;
  flex: 1 1 auto !important;
}

.aftab-dialog-titlebar .window-icon {
  color: #f87171 !important;
  font-size: 13px !important;
  flex-shrink: 0 !important;
  display: inline-flex !important;
  align-items: center !important;
}

.aftab-dialog-titlebar .window-title-text {
  color: #f8fafc !important;
  font-weight: 500 !important;
  font-size: 12px !important;
  letter-spacing: 0.2px !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  white-space: nowrap !important;
}

.title-controls {
  display: inline-flex !important;
  align-items: center !important;
  gap: 2px !important;
  flex-shrink: 0 !important;
}

.window-ctrl-btn {
  width: 22px !important;
  height: 19px !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  background: transparent !important;
  border: 1px solid transparent !important;
  color: #e5e7eb !important;
  font-size: 11px !important;
  cursor: pointer !important;
  border-radius: 2px !important;
  padding: 0 !important;
}

.window-ctrl-btn:hover {
  background: rgba(255, 255, 255, 0.14) !important;
  border-color: rgba(255, 255, 255, 0.2) !important;
}

.window-ctrl-close:hover {
  background: #dc2626 !important;
  border-color: #b91c1c !important;
  color: #ffffff !important;
}

/* Dialog Body */
.aftab-dialog-body {
  background-color: #e9ecf0 !important;
  padding: 12px 14px 12px 14px !important;
}

.dialog-main-heading {
  text-align: center !important;
  font-size: 20px !important;
  font-weight: 700 !important;
  color: #4b5563 !important;
  text-decoration: none !important;
  margin: 2px 0 14px 0 !important;
  user-select: none !important;
}

.form-content {
  display: flex !important;
  flex-direction: column !important;
  gap: 0 !important;
  margin: 0 !important;
  width: 100% !important;
}

/* Top Tabs Strip */
.dialog-tabs-row {
  display: flex !important;
  align-items: flex-end !important;
  flex-wrap: wrap !important;
  gap: 2px !important;
  user-select: none !important;
  width: 100% !important;
  padding-left: 2px !important;
}

.dialog-tab-button {
  min-height: 29px !important;
  padding: 5px 14px !important;
  font-size: 12px !important;
  line-height: 1.2 !important;
  white-space: nowrap !important;
  text-align: center !important;
  justify-content: center !important;
  border-radius: 4px 4px 0 0 !important;
  cursor: pointer !important;
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
  outline: none !important;
  font-family: inherit !important;
  transition: background 0.15s ease !important;
}

.tab-icon-account { color: #38bdf8 !important; font-size: 13px !important; }
.tab-icon-personal { color: #3b82f6 !important; font-size: 13px !important; }
.tab-icon-rights { color: #f59e0b !important; font-size: 12px !important; }

.tab-btn-active {
  background: linear-gradient(180deg, #ffffff 0%, #f1f3f6 100%) !important;
  color: #1f2937 !important;
  font-weight: 600 !important;
  border: 1px solid #9ca3af !important;
  border-bottom: 1px solid #f1f3f6 !important;
  position: relative !important;
  z-index: 2 !important;
  margin-bottom: -1px !important;
}

.tab-btn-inactive {
  background: linear-gradient(180deg, #717882 0%, #4b515b 100%) !important;
  color: #f8fafc !important;
  font-weight: 500 !important;
  border: 1px solid #434952 !important;
  border-bottom: none !important;
}

.tab-btn-inactive:hover {
  background: linear-gradient(180deg, #7d8590 0%, #565d68 100%) !important;
}

/* Main Tab Panel */
.dialog-panel {
  background-color: #f1f3f6 !important;
  border: 1px solid #9ca3af !important;
  width: 100% !important;
  box-shadow: inset 1px 1px 0 #ffffff !important;
}

.dialog-panel-subbar {
  background: linear-gradient(180deg, #f8fafc 0%, #e5e7eb 100%) !important;
  border-bottom: 1px solid #cbd5e1 !important;
  padding: 5px 12px !important;
  font-size: 12px !important;
  font-weight: 500 !important;
  color: #374151 !important;
}

.dialog-panel-inner {
  padding: 14px 14px 16px !important;
  width: 100% !important;
}

/* Legacy form-box support (used by profile-card) */
.dialog-form-box {
  background-color: #f1f3f6 !important;
  border: 1px solid #9ca3af !important;
  padding: 14px 12px !important;
  width: 100% !important;
}

.wide-form-box {
  min-height: 210px !important;
}

/* Tab 1: Account Information Two-Column Layout */
.dialog-cols-layout {
  display: flex !important;
  flex-direction: row !important;
  gap: 18px !important;
  align-items: flex-start !important;
  width: 100% !important;
}

.dialog-left-col {
  width: 390px !important;
  flex-shrink: 0 !important;
  min-width: 0 !important;
  display: flex !important;
  flex-direction: column !important;
  gap: 10px !important;
  padding-top: 22px !important;
}

.dialog-right-col {
  flex: 1 1 auto !important;
  width: 100% !important;
  min-width: 0 !important;
  display: flex !important;
  flex-direction: column !important;
  gap: 0 !important;
}

/* Form Rows & Inputs */
.form-field-row {
  display: flex !important;
  align-items: center !important;
  gap: 8px !important;
  width: 100% !important;
}

.form-field-row-top {
  align-items: flex-start !important;
}

.form-field-row-top .field-label-dark {
  padding-top: 4px !important;
}

.field-label-dark {
  color: #111827 !important;
  font-weight: 700 !important;
  font-size: 12px !important;
  width: 125px !important;
  text-align: right !important;
  flex-shrink: 0 !important;
  user-select: none !important;
}

.field-label-red {
  color: #dc2626 !important;
  font-weight: 700 !important;
  font-size: 12px !important;
  width: 125px !important;
  text-align: right !important;
  flex-shrink: 0 !important;
  user-select: none !important;
}

.field-input-wrap {
  display: flex !important;
  align-items: center !important;
  gap: 5px !important;
  flex: 1 1 auto !important;
  min-width: 0 !important;
}

.req-star {
  color: #dc2626 !important;
  font-weight: 700 !important;
  font-size: 13px !important;
  line-height: 1 !important;
  flex-shrink: 0 !important;
}

.pw-eye-btn {
  background: #f3f4f6 !important;
  border: 1px solid #9ca3af !important;
  color: #4b5563 !important;
  height: 26px !important;
  width: 26px !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  cursor: pointer !important;
  padding: 0 !important;
  font-size: 11px !important;
  flex-shrink: 0 !important;
}

.pw-eye-btn:hover {
  background: #e5e7eb !important;
  color: #111827 !important;
}

.field-input-box {
  background-color: #ffffff !important;
  border: 1px solid #9ca3af !important;
  height: 26px !important;
  padding: 2px 6px !important;
  font-size: 12px !important;
  color: #111827 !important;
  outline: none !important;
  flex: 1 1 auto !important;
  min-width: 0 !important;
  width: 100% !important;
  border-radius: 0 !important;
  box-shadow: inset 1px 1px 2px rgba(0, 0, 0, 0.06) !important;
}

.field-input-box:focus,
.field-textarea-box:focus {
  border-color: #2563eb !important;
  box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.25) !important;
}

.field-textarea-box {
  background-color: #ffffff !important;
  border: 1px solid #9ca3af !important;
  min-height: 76px !important;
  padding: 4px 6px !important;
  font-size: 12px !important;
  color: #111827 !important;
  outline: none !important;
  flex: 1 1 auto !important;
  min-width: 0 !important;
  width: 100% !important;
  border-radius: 0 !important;
  resize: vertical !important;
  box-shadow: inset 1px 1px 2px rgba(0, 0, 0, 0.06) !important;
}

.wide-input {
  flex: 1 1 auto !important;
  min-width: 0 !important;
  width: 100% !important;
  max-width: 420px !important;
}

.checkbox-label {
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
  font-size: 12px !important;
  color: #1f2937 !important;
  cursor: pointer !important;
  user-select: none !important;
  flex-wrap: wrap !important;
}

.checkbox-label-red {
  color: #dc2626 !important;
  font-weight: 700 !important;
}

.native-checkbox {
  width: 14px !important;
  height: 14px !important;
  accent-color: #2563eb !important;
  margin: 0 !important;
  flex-shrink: 0 !important;
}

/* Right Column: All Users List Tab & Table */
.users-list-header {
  display: flex !important;
  align-items: flex-end !important;
  justify-content: space-between !important;
  flex-wrap: wrap !important;
  gap: 6px !important;
}

.users-list-tab {
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
  background: #ffffff !important;
  border: 1px solid #9ca3af !important;
  border-bottom: 1px solid #ffffff !important;
  padding: 4px 10px !important;
  font-size: 12px !important;
  font-weight: 600 !important;
  color: #1f2937 !important;
  border-radius: 3px 3px 0 0 !important;
  position: relative !important;
  z-index: 2 !important;
  margin-bottom: -1px !important;
}

.users-list-tab-icon {
  color: #d97706 !important;
  font-size: 12px !important;
}

.search-input-row {
  display: flex !important;
  align-items: center !important;
  gap: 6px !important;
  margin-bottom: 3px !important;
}

.search-box-input {
  background-color: #ffffff !important;
  border: 1px solid #9ca3af !important;
  height: 22px !important;
  width: 165px !important;
  min-width: 0 !important;
  padding: 1px 6px !important;
  font-size: 11px !important;
  color: #111827 !important;
  outline: none !important;
  border-radius: 2px !important;
}

.search-box-input:focus {
  border-color: #2563eb !important;
}

.dialog-table-wrap {
  background-color: #9ca3af !important;
  border: 2px inset #9ca3af !important;
  height: 215px !important;
  width: 100% !important;
  overflow-x: auto !important;
  overflow-y: auto !important;
  -webkit-overflow-scrolling: touch !important;
}

.dialog-users-table {
  width: 100% !important;
  min-width: 460px !important;
  border-collapse: collapse !important;
  font-size: 11px !important;
  color: #111827 !important;
  background: #ffffff !important;
}

.dialog-users-table thead tr {
  background: linear-gradient(180deg, #f8fafc 0%, #e5e7eb 100%) !important;
  color: #1f2937 !important;
  height: 24px !important;
  user-select: none !important;
  position: sticky !important;
  top: 0 !important;
  z-index: 1 !important;
}

.dialog-users-table th {
  padding: 4px 8px !important;
  font-weight: 700 !important;
  text-align: left !important;
  white-space: nowrap !important;
  border-right: 1px solid #cbd5e1 !important;
  border-bottom: 1px solid #9ca3af !important;
}

.dialog-users-table th:last-child {
  border-right: none !important;
  text-align: center !important;
}

.table-data-row {
  height: 22px !important;
  cursor: pointer !important;
  background-color: #ffffff !important;
  border-bottom: 1px solid #d1d5db !important;
  user-select: none !important;
}

.table-data-row.row-alt {
  background-color: #bae6fd !important;
}

.table-data-row:hover {
  background-color: #dbeafe !important;
}

.table-data-row.row-selected,
.table-data-row.row-selected:hover {
  background-color: #0078d7 !important;
  color: #ffffff !important;
  font-weight: 600 !important;
}

.table-data-row td {
  padding: 3px 8px !important;
  white-space: nowrap !important;
  border-right: 1px solid #d1d5db !important;
}

.table-data-row td:last-child {
  border-right: none !important;
}

/* Tab 2: Personal Information Layout */
.personal-layout {
  display: flex !important;
  flex-direction: row !important;
  align-items: center !important;
  justify-content: space-between !important;
  gap: 28px !important;
  width: 100% !important;
}

.personal-fields-col {
  flex: 1 1 auto !important;
  max-width: 470px !important;
  min-width: 0 !important;
  display: flex !important;
  flex-direction: column !important;
  gap: 8px !important;
}

.personal-photo-col {
  width: 240px !important;
  flex-shrink: 0 !important;
  display: flex !important;
  flex-direction: column !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 10px !important;
  margin-right: 24px !important;
}

.photo-preview-box {
  width: 145px !important;
  height: 145px !important;
  border: 1px solid #9ca3af !important;
  background: #f8fafc !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  overflow: hidden !important;
  padding: 4px !important;
}

.photo-preview-img {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
}

.photo-placeholder-text {
  font-size: 11px !important;
  color: #6b7280 !important;
  text-align: center !important;
  word-break: break-word !important;
}

.browse-pic-btn {
  min-width: 110px !important;
  padding: 4px 12px !important;
}

/* Tab 3: Module Rights Fieldsets */
.rights-top-grid {
  display: grid !important;
  grid-template-columns: 205px 1fr !important;
  gap: 10px !important;
  margin-bottom: 10px !important;
}

.rights-reports-row {
  display: grid !important;
  grid-template-columns: 1.25fr 1fr !important;
  gap: 10px !important;
  margin-bottom: 12px !important;
}

.rights-fieldset {
  border: 1px solid #cbd5e1 !important;
  background: #f8fafc !important;
  box-shadow: inset 1px 1px 0 #ffffff !important;
}

.rights-fieldset-title {
  background: linear-gradient(180deg, #f3f4f6 0%, #e5e7eb 100%) !important;
  border-bottom: 1px solid #cbd5e1 !important;
  padding: 4px 10px !important;
  font-size: 12px !important;
  font-weight: 500 !important;
  color: #374151 !important;
}

.rights-fieldset-body {
  padding: 10px 12px !important;
  display: flex !important;
  flex-direction: column !important;
  gap: 8px !important;
}

.rights-defs-grid {
  display: grid !important;
  grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
  gap: 8px 14px !important;
}

.rights-reports-inner-grid {
  display: grid !important;
  grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
  gap: 8px 14px !important;
}

.rights-col-offset {
  grid-column: 2 !important;
}

.rights-check-label {
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
  font-size: 12px !important;
  font-weight: 700 !important;
  color: #1d4ed8 !important;
  cursor: pointer !important;
  user-select: none !important;
}

.rights-select-all-wrap {
  display: flex !important;
  justify-content: flex-end !important;
}

.select-all-btn {
  min-width: 96px !important;
  padding: 5px 16px !important;
}

/* Bottom Footer Buttons: Save, Refresh, Exit */
.dialog-footer-actions {
  display: flex !important;
  align-items: center !important;
  justify-content: flex-end !important;
  flex-wrap: wrap !important;
  gap: 10px !important;
  margin-top: 12px !important;
  user-select: none !important;
}

.bevel-btn {
  background: linear-gradient(180deg, #ffffff 0%, #e5e7eb 55%, #d1d5db 100%) !important;
  border: 1px solid #9ca3af !important;
  border-radius: 3px !important;
  padding: 5px 14px !important;
  font-size: 12px !important;
  font-weight: 600 !important;
  color: #1f2937 !important;
  cursor: pointer !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 7px !important;
  box-shadow: inset 1px 1px 0 #ffffff, 0 1px 2px rgba(0, 0, 0, 0.08) !important;
  outline: none !important;
  font-family: inherit !important;
}

.bevel-btn-wide {
  min-width: 94px !important;
  height: 32px !important;
}

.bevel-btn:hover {
  background: linear-gradient(180deg, #ffffff 0%, #dbeafe 100%) !important;
  border-color: #60a5fa !important;
}

.bevel-btn:active {
  background: #d1d5db !important;
  box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.16) !important;
}

.btn-icon-save { color: #1d4ed8 !important; font-size: 14px !important; }
.btn-icon-refresh { color: #1d4ed8 !important; font-size: 13px !important; }
.btn-icon-exit { color: #dc2626 !important; font-size: 14px !important; }

/* Tablet Breakpoint */
@media (max-width: 991px) {
  .dialog-cols-layout {
    flex-direction: column !important;
  }

  .dialog-left-col {
    width: 100% !important;
    padding-top: 4px !important;
  }

  .personal-layout {
    flex-direction: column !important;
    align-items: stretch !important;
  }

  .personal-fields-col {
    max-width: 100% !important;
  }

  .personal-photo-col {
    width: 100% !important;
    margin-right: 0 !important;
  }

  .rights-top-grid,
  .rights-reports-row {
    grid-template-columns: 1fr !important;
  }

  .rights-defs-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
  }
}

/* Mobile Breakpoint */
@media (max-width: 640px) {
  .aftab-dialog-body {
    padding: 10px !important;
  }

  .dialog-main-heading {
    font-size: 17px !important;
    margin-bottom: 10px !important;
  }

  .dialog-tabs-row {
    padding-left: 0 !important;
  }

  .dialog-tab-button {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    padding: 6px 8px !important;
    font-size: 11px !important;
    white-space: normal !important;
  }

  .dialog-panel-inner,
  .dialog-form-box {
    padding: 12px 10px !important;
  }

  .form-field-row {
    flex-direction: column !important;
    align-items: stretch !important;
    gap: 4px !important;
  }

  .field-label-dark,
  .field-label-red {
    width: 100% !important;
    text-align: left !important;
  }

  .field-input-box,
  .wide-input {
    max-width: 100% !important;
    height: 30px !important;
  }

  .pw-eye-btn {
    height: 30px !important;
  }

  .users-list-header {
    align-items: stretch !important;
  }

  .search-input-row {
    flex: 1 1 100% !important;
  }

  .search-box-input {
    width: 100% !important;
    height: 28px !important;
  }

  .rights-defs-grid,
  .rights-reports-inner-grid {
    grid-template-columns: 1fr !important;
  }

  .rights-col-offset {
    grid-column: auto !important;
  }

  .rights-select-all-wrap,
  .dialog-footer-actions {
    justify-content: stretch !important;
  }

  .select-all-btn,
  .dialog-footer-actions .bevel-btn {
    flex: 1 1 auto !important;
  }
}

/* Table Delete Cross Button */
.table-delete-btn {
  display: inline-flex;
  align-items: center !important;
  justify-content: center !important;
  width: 20px !important;
  height: 20px !important;
  border-radius: 3px !important;
  border: 1px solid #fecaca !important;
  background: #fef2f2 !important;
  color: #dc2626 !important;
  font-size: 11px !important;
  cursor: pointer !important;
  padding: 0 !important;
  transition: all 0.15s ease !important;
}

.table-delete-btn:hover {
  background: #dc2626 !important;
  border-color: #b91c1c !important;
  color: #ffffff !important;
}

.table-data-row.row-selected .table-delete-btn {
  background: rgba(255, 255, 255, 0.92) !important;
  border-color: #ffffff !important;
  color: #dc2626 !important;
}

.table-data-row.row-selected .table-delete-btn:hover {
  background: #dc2626 !important;
  color: #ffffff !important;
}

.table-delete-disabled {
  color: #9ca3af !important;
  font-size: 12px !important;
  user-select: none !important;
}

/* Simple, Non-Blocking Delete Confirmation Modal (No blur, no disabled background) */
.delete-confirm-backdrop {
  position: fixed !important;
  inset: 0 !important;
  z-index: 9999 !important;
  background: transparent !important;
  backdrop-filter: none !important;
  -webkit-backdrop-filter: none !important;
  pointer-events: none !important;
  display: flex;
  align-items: center !important;
  justify-content: center !important;
  padding: 16px !important;
}

.delete-confirm-card {
  width: 100% !important;
  max-width: 310px !important;
  background: #ffffff !important;
  border: 1px solid #cbd5e1 !important;
  border-top: 3px solid #dc2626 !important;
  border-radius: 10px !important;
  box-shadow: 0 14px 34px rgba(15, 23, 42, 0.22), 0 4px 10px rgba(15, 23, 42, 0.08) !important;
  overflow: hidden !important;
  pointer-events: auto !important;
  font-family: 'Segoe UI', Tahoma, Arial, sans-serif !important;
}

.delete-confirm-header {
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  gap: 8px !important;
  padding: 10px 14px !important;
  border-bottom: 1px solid #e2e8f0 !important;
  background: #f8fafc !important;
}

.delete-confirm-title-wrap {
  display: flex !important;
  justify-content: center !important;
  align-items: center !important;
  gap: 9px !important;
  min-width: 0 !important;
}

.delete-confirm-badge {
  width: 28px !important;
  height: 28px !important;
  border-radius: 9999px !important;
  background: #fee2e2 !important;
  color: #dc2626 !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-size: 12px !important;
  flex-shrink: 0 !important;
}

.delete-confirm-title {
  margin: 0 !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  color: #0f172a !important;
  line-height: 1.2 !important;
}

.delete-confirm-close {
  background: transparent !important;
  border: none !important;
  color: #64748b !important;
  width: 24px !important;
  height: 24px !important;
  border-radius: 5px !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  cursor: pointer !important;
  flex-shrink: 0 !important;
  font-size: 12px !important;
}

.delete-confirm-close:hover {
  background: #e2e8f0 !important;
  color: #0f172a !important;
}

.delete-confirm-body {
  padding: 12px 14px !important;
}

.delete-confirm-user-card {
  display: flex;
  align-items: center !important;
  gap: 10px !important;
  padding: 9px 10px !important;
  background: #f8fafc !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 8px !important;
}

.delete-confirm-avatar {
  width: 34px !important;
  height: 34px !important;
  border-radius: 9999px !important;
  background: #e0e7ff !important;
  color: #3730a3 !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-weight: 700 !important;
  font-size: 13px !important;
  flex-shrink: 0 !important;
}

.delete-confirm-user-meta {
  min-width: 0 !important;
  flex: 1 1 auto !important;
}

.delete-confirm-user-name {
  font-size: 13px !important;
  font-weight: 700 !important;
  color: #0f172a !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  white-space: nowrap !important;
}

.delete-confirm-user-email {
  font-size: 11.5px !important;
  color: #64748b !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  white-space: nowrap !important;
}

.delete-confirm-footer {
  display: flex !important;
  align-items: center !important;
  justify-content: flex-end !important;
  gap: 8px !important;
  padding: 10px 14px !important;
  background: #f8fafc !important;
  border-top: 1px solid #e2e8f0 !important;
}

.delete-btn-cancel {
  background: #ffffff !important;
  border: 1px solid #cbd5e1 !important;
  color: #334155 !important;
  font-size: 12px !important;
  font-weight: 600 !important;
  flex: 1 1 0 !important;
  padding: 7px 12px !important;
  border-radius: 6px !important;
  cursor: pointer !important;
  transition: all 0.15s ease !important;
}

.delete-btn-cancel:hover {
  background: #f1f5f9 !important;
  color: #0f172a !important;
}

.delete-btn-confirm {
  background: #dc2626 !important;
  border: 1px solid #b91c1c !important;
  color: #ffffff !important;
  font-size: 12px !important;
  font-weight: 600 !important;
  flex: 1 1 0 !important;
  padding: 7px 12px !important;
  border-radius: 6px !important;
  cursor: pointer !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 5px !important;
  box-shadow: 0 2px 6px rgba(220, 38, 38, 0.22) !important;
  transition: all 0.15s ease !important;
}

.delete-btn-confirm:hover {
  background: #b91c1c !important;
}
</style>

<script>
function usersManagement() {
    const rawUsers = @json($modalUsers);

    return {
        isOpen: {{ $shouldOpenUsersModal ? 'true' : 'false' }},
        suspendedByHeaderTab: false,
        innerTab: @json($initialUsersTab),
        searchQuery: '',
        isEditMode: false,
        showPassword: true,
        showConfirmPassword: true,
        picturePreview: '',
        currentUserId: {{ auth()->id() ?? 'null' }},
        deleteModalOpen: false,
        deleteTarget: null,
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
            'Add New Purchase Product',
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
                (u.full_name && u.full_name.toLowerCase().includes(q)) ||
                (u.email && u.email.toLowerCase().includes(q)) ||
                (u.user_type && u.user_type.toLowerCase().includes(q))
            );
        },

        handleHeaderTab(tab) {
            if (tab !== 'users') {
                if (this.isOpen) {
                    this.suspendedByHeaderTab = true;
                    this.deleteModalOpen = false;
                    this.isOpen = false;
                }
            } else if (this.suspendedByHeaderTab) {
                this.suspendedByHeaderTab = false;
                this.isOpen = true;
            }
        },

        openModal() {
            this.isOpen = true;
            this.deleteModalOpen = false;
            this.deleteTarget = null;
            if (this.suspendedByHeaderTab) {
                this.suspendedByHeaderTab = false;
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        closeModal() {
            this.suspendedByHeaderTab = false;
            this.deleteModalOpen = false;
            this.deleteTarget = null;
            this.isOpen = false;
            window.dispatchEvent(new CustomEvent('close-inline-modals'));
        },

        closeToDashboard() {
            const dashboardUrl = '{{ route("dashboard.index") }}';
            const dashboardPath = new URL(dashboardUrl, window.location.origin).pathname;

            if (window.location.pathname !== dashboardPath) {
                window.location.href = dashboardUrl;
                return;
            }

            this.suspendedByHeaderTab = false;
            this.isOpen = false;
            window.dispatchEvent(new CustomEvent('close-inline-modals'));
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

        resetForm() {
            this.isEditMode = false;
            this.showPassword = true;
            this.showConfirmPassword = true;
            this.picturePreview = '';
            if (this.$refs.pictureInput) {
                this.$refs.pictureInput.value = '';
            }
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

        resolvePictureUrl(path) {
            if (!path) {
                return '';
            }
            if (/^(https?:\/\/|data:|blob:|\/)/i.test(path)) {
                return path;
            }
            if (path.includes('/')) {
                return '{{ asset("") }}' + path.replace(/^\/+/, '');
            }
            return '';
        },

        handlePictureSelect(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) {
                return;
            }
            this.formData.picture = file.name;
            if (window.URL && URL.createObjectURL) {
                this.picturePreview = URL.createObjectURL(file);
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                if (e.target && e.target.result) {
                    this.picturePreview = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        },

        selectUser(user) {
            this.isEditMode = true;
            this.picturePreview = this.resolvePictureUrl(user.picture);
            if (this.$refs.pictureInput) {
                this.$refs.pictureInput.value = '';
            }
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
                password: user.display_password || '',
                password_confirmation: user.display_password || '',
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

        openDeleteModal(user) {
            this.deleteTarget = user;
            this.deleteAction = '{{ url("users") }}/' + user.id;
            this.deleteModalOpen = true;
        },

        closeDeleteModal() {
            this.deleteModalOpen = false;
            this.deleteTarget = null;
        },

        confirmDeleteUser() {
            if (!this.deleteTarget) {
                return;
            }
            this.deleteAction = '{{ url("users") }}/' + this.deleteTarget.id;
            this.$nextTick(() => {
                const delForm = document.getElementById('users-mgmt-delete-form');
                if (delForm) {
                    delForm.submit();
                }
            });
        },

        deleteUser() {
            if (!this.formData.id) {
                alert('Please select a user to delete.');
                return;
            }
            this.openDeleteModal(this.formData);
        }
    };
}
</script>
