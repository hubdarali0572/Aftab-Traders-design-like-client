<!-- Compact Non-Blocking Delete Confirmation Modal (Yes / No) -->
<div x-show="deleteModalOpen"
     x-cloak
     style="display: none;"
     class="acc-delete-backdrop"
     role="dialog"
     aria-labelledby="delete-account-modal-title">
    <div class="acc-delete-card">
        <div class="acc-delete-header">
            <div class="acc-delete-title-wrap">
                <span class="acc-delete-badge">
                    <i class="fa-solid fa-trash-can"></i>
                </span>
                <h3 id="delete-account-modal-title" class="acc-delete-title">Delete Account?</h3>
            </div>
            <button type="button" @click="closeDeleteModal()" class="acc-delete-close" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="acc-delete-body">
            <div class="acc-delete-info-card" x-show="deleteTarget">
                <div class="acc-delete-avatar" x-text="((deleteTarget?.name || 'A').charAt(0)).toUpperCase()"></div>
                <div class="acc-delete-meta">
                    <div class="acc-delete-name" x-text="deleteTarget?.name || ''"></div>
                    <div class="acc-delete-sub" x-text="(deleteTarget?.account_type || 'Customer') + (deleteTarget?.city ? ' • ' + deleteTarget.city : '')"></div>
                </div>
            </div>
        </div>

        <div class="acc-delete-footer">
            <button type="button" @click="closeDeleteModal()" class="acc-delete-btn-no">
                No
            </button>
            <button type="button" @click="confirmDeleteAccount()" class="acc-delete-btn-yes">
                <i class="fa-solid fa-check"></i>
                <span>Yes</span>
            </button>
        </div>
    </div>
</div>
