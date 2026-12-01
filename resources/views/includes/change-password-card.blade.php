<div x-data="changePasswordCard()"
     x-show="isOpen"
     x-cloak
     @open-change-password-modal.window="openModal()"
     @open-users-modal.window="closeModal()"
     @open-profile-modal.window="closeModal()"
     @keydown.escape.window="closeModal()"
     class="users-window-wrapper">

    <div class="change-password-dialog">
        <!-- Blue gradient title bar: clearly identifies the open form -->
        <div class="aftab-dialog-titlebar">
            <div class="title-left">
                <span class="window-icon">&#9634;</span>
                <span class="window-title-text">AFTAB TRADERS | User Change Password Form</span>
            </div>
            <button type="button" @click="closeModal()" class="window-red-close-btn" title="Close">
                &#10005;
            </button>
        </div>

        <div class="aftab-dialog-body">
            <!-- Open-tab indicator -->
            <div class="change-password-tabs">
                <button type="button" class="change-password-tab active">
                    <span class="tab-bullet">&#9634;</span> Change Password
                </button>
            </div>

            <div class="change-password-form-box">
                @if (session('status') === 'password-updated')
                    <div class="change-password-success">Password updated successfully.</div>
                @endif

                @if ($errors->hasBag('updatePassword'))
                    <ul class="change-password-errors">
                        @foreach ($errors->getBag('updatePassword')->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="change-password-form">
                    @csrf
                    @method('PUT')

                    <div class="form-field-row">
                        <label class="field-label-red">FullName:</label>
                        <input type="text" value="{{ auth()->user()->name }}" class="field-input-box" readonly>
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">UserName:</label>
                        <input type="text" value="{{ auth()->user()->email }}" class="field-input-box" readonly>
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">Current Password:</label>
                        <input type="password" name="current_password" autocomplete="current-password" required class="field-input-box">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">New Password:</label>
                        <input type="password" name="password" autocomplete="new-password" required class="field-input-box">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">Confirm New Password:</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password" required class="field-input-box">
                    </div>

                    <div class="change-password-actions">
                        <button type="submit" class="bevel-btn"><span class="btn-icon">&#9634;</span> Update</button>
                        <button type="button" @click="closeModal()" class="bevel-btn"><span class="btn-icon">&#9634;</span> Exit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .change-password-dialog {
        width: 100% !important;
        max-width: 640px !important;
        background-color: #cbd2e0 !important;
        border: 2px solid #6f86ad !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.28) !important;
        border-radius: 4px !important;
        overflow: hidden !important;
        font-family: Arial, Tahoma, 'Segoe UI', sans-serif !important;
    }

    .change-password-dialog .aftab-dialog-titlebar {
        background: linear-gradient(180deg, #34405a 0%, #222b3d 100%) !important;
        height: 28px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 0 8px 0 10px !important;
        border-bottom: 1px solid #1b2233 !important;
    }

    .change-password-dialog .aftab-dialog-titlebar .title-left {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
    }

    .change-password-dialog .window-icon {
        color: #ffffff !important;
        font-size: 12px !important;
    }

    .change-password-dialog .window-title-text {
        color: #ffffff !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        letter-spacing: .2px !important;
    }

    .change-password-dialog .window-red-close-btn {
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

    .change-password-tabs {
        display: flex !important;
        align-items: flex-end !important;
        gap: 2px !important;
        padding: 8px 14px 0 !important;
    }

    .change-password-tab {
        background: #8f9cac !important;
        color: #172033 !important;
        border: 1px solid #5f6f82 !important;
        border-bottom-color: #5f6f82 !important;
        border-radius: 3px 3px 0 0 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        padding: 4px 16px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        cursor: default !important;
    }

    .change-password-form-box {
        background-color: #cbd2e0 !important;
        border: 1px solid #b8b19d !important;
        margin: 0 14px 14px !important;
        padding: 14px 16px !important;
    }

    .change-password-form {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        margin: 0 !important;
    }

    .change-password-dialog .form-field-row {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
    }

    .change-password-dialog .field-label-red {
        color: #2b3648 !important;
        font-weight: 700 !important;
        font-size: 12px !important;
        min-width: 150px !important;
        text-align: right !important;
    }

    .change-password-dialog .field-input-box {
        background: #f4f7fa !important;
        border: 1px solid #8ea2bd !important;
        height: 26px !important;
        padding: 2px 6px !important;
        font-size: 12px !important;
        color: #1e293b !important;
        outline: none !important;
        border-radius: 2px !important;
        flex: 1 !important;
    }

    .change-password-dialog .field-input-box:focus {
        border-color: #34405a !important;
        box-shadow: 0 0 0 1px #34405a !important;
    }

    .change-password-actions {
        display: flex !important;
        justify-content: flex-end !important;
        gap: 8px !important;
        margin-top: 4px !important;
    }

    .change-password-dialog .bevel-btn {
        border: 1px solid #7a8a9e !important;
        background: linear-gradient(180deg, #f8fafc 0%, #d7dee9 100%) !important;
        color: #1e293b !important;
        padding: 4px 18px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        border-radius: 3px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        cursor: pointer !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06) !important;
    }

    .change-password-success {
        background: #e7f4e4 !important;
        border: 1px solid #8fbf86 !important;
        color: #256029 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        padding: 6px 10px !important;
        margin-bottom: 10px !important;
        border-radius: 2px !important;
    }

    .change-password-errors {
        background: #fdecea !important;
        border: 1px solid #e4a9a3 !important;
        color: #8b1e14 !important;
        font-size: 12px !important;
        margin: 0 0 10px !important;
        padding: 6px 10px 6px 26px !important;
        border-radius: 2px !important;
    }
</style>

<script>
    function changePasswordCard() {
        return {
            isOpen: {{ ($errors->hasBag('updatePassword') || session('status') === 'password-updated') ? 'true' : 'false' }},

            openModal() {
                this.isOpen = true;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },

            closeModal() {
                this.isOpen = false;
            }
        };
    }
</script>
