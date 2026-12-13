<div x-data="changePasswordCard()"
     x-show="isOpen"
     x-cloak
     @open-change-password-modal.window="openModal()"
     @open-users-modal.window="closeModal(false)"
     @open-profile-modal.window="closeModal(false)"
     @header-tab-changed.window="handleHeaderTab($event.detail)"
     @keydown.escape.window="closeModal()"
     class="users-window-wrapper">

    <div class="change-password-dialog">
        <!-- Dark metallic title bar -->
        <div class="aftab-dialog-titlebar">
            <div class="title-left">
                <span class="window-icon"><i class="fa-solid fa-circle-dot"></i></span>
                <span class="window-title-text">AFTAB TRADERS | User Change Password Form</span>
            </div>
            <div class="title-controls">
                <button type="button" @click="closeModal()" class="window-ctrl-btn" title="Minimize" aria-label="Minimize">
                    <i class="fa-solid fa-minus"></i>
                </button>
                <button type="button" @click="closeModal()" class="window-ctrl-btn window-ctrl-close" title="Close" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="aftab-dialog-body" style="padding: 12px 14px !important;">
            <h2 class="dialog-main-heading">Change Password</h2>

            <!-- Open-tab indicator -->
            <div class="change-password-tabs">
                <button type="button" class="change-password-tab active">
                    <i class="fa-solid fa-key" style="color: #f59e0b;"></i> Change Password
                </button>
            </div>

            <div class="change-password-form-box">
                <div class="dialog-panel-subbar" style="margin: -14px -16px 12px !important;">&gt;&gt; Password Security</div>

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
                        <button type="submit" class="bevel-btn bevel-btn-wide"><i class="fa-solid fa-floppy-disk btn-icon-save"></i><span>Update</span></button>
                        <button type="button" @click="closeModal()" class="bevel-btn bevel-btn-wide"><i class="fa-solid fa-square-xmark btn-icon-exit"></i><span>Exit</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .change-password-dialog,
    .change-password-dialog * {
        box-sizing: border-box;
    }

    .change-password-dialog {
        width: 100% !important;
        max-width: 660px !important;
        background-color: #eaedf1 !important;
        border: 1px solid #3f444d !important;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.3) !important;
        border-radius: 3px !important;
        overflow: hidden !important;
        font-family: 'Segoe UI', Tahoma, Arial, sans-serif !important;
    }

    .change-password-dialog .aftab-dialog-titlebar {
        background: linear-gradient(180deg, #52565e 0%, #31343a 52%, #26292e 100%) !important;
        min-height: 30px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        padding: 4px 8px 4px 10px !important;
        border-bottom: 1px solid #1c1e22 !important;
    }

    .change-password-dialog .aftab-dialog-titlebar .title-left {
        display: flex !important;
        align-items: center !important;
        gap: 7px !important;
        min-width: 0 !important;
        flex: 1 1 auto !important;
    }

    .change-password-dialog .window-icon {
        color: #f87171 !important;
        font-size: 13px !important;
        flex-shrink: 0 !important;
    }

    .change-password-dialog .window-title-text {
        color: #f8fafc !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        letter-spacing: .2px !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
    }

    .change-password-tabs {
        display: flex !important;
        align-items: flex-end !important;
        flex-wrap: wrap !important;
        gap: 2px !important;
        padding: 0 0 0 2px !important;
    }

    .change-password-tab {
        background: linear-gradient(180deg, #ffffff 0%, #f1f3f6 100%) !important;
        color: #1f2937 !important;
        border: 1px solid #9ca3af !important;
        border-bottom: 1px solid #f1f3f6 !important;
        border-radius: 4px 4px 0 0 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        padding: 5px 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        cursor: default !important;
        max-width: 100% !important;
        position: relative !important;
        z-index: 2 !important;
        margin-bottom: -1px !important;
    }

    .change-password-form-box {
        background-color: #f1f3f6 !important;
        border: 1px solid #9ca3af !important;
        margin: 0 !important;
        padding: 14px 16px !important;
        box-shadow: inset 1px 1px 0 #ffffff !important;
    }

    .change-password-form {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        margin: 0 !important;
        width: 100% !important;
    }

    .change-password-dialog .form-field-row {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        width: 100% !important;
    }

    .change-password-dialog .field-label-red {
        color: #111827 !important;
        font-weight: 700 !important;
        font-size: 12px !important;
        width: 150px !important;
        min-width: 150px !important;
        text-align: right !important;
        flex-shrink: 0 !important;
    }

    .change-password-dialog .field-input-box {
        background: #ffffff !important;
        border: 1px solid #9ca3af !important;
        height: 26px !important;
        padding: 2px 6px !important;
        font-size: 12px !important;
        color: #111827 !important;
        outline: none !important;
        border-radius: 0 !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        box-shadow: inset 1px 1px 2px rgba(0, 0, 0, 0.06) !important;
    }

    .change-password-dialog .field-input-box:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.25) !important;
    }

    .change-password-actions {
        display: flex !important;
        justify-content: flex-end !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
        margin-top: 6px !important;
    }

    .change-password-dialog .bevel-btn {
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

    @media (max-width: 640px) {
        .change-password-tabs {
            padding: 4px 0 0 !important;
        }

        .change-password-form-box {
            margin: 0 !important;
            padding: 12px 10px !important;
        }

        .change-password-form-box .dialog-panel-subbar {
            margin: -12px -10px 10px !important;
        }

        .change-password-dialog .form-field-row {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 4px !important;
        }

        .change-password-dialog .field-label-red {
            width: 100% !important;
            min-width: 0 !important;
            text-align: left !important;
        }

        .change-password-dialog .field-input-box {
            height: 30px !important;
        }

        .change-password-actions {
            justify-content: stretch !important;
        }

        .change-password-actions .bevel-btn {
            flex: 1 1 auto !important;
        }
    }
</style>

<script>
    function changePasswordCard() {
        return {
            isOpen: {{ ($errors->hasBag('updatePassword') || session('status') === 'password-updated' || request('open') === 'password') ? 'true' : 'false' }},
            suspendedByHeaderTab: false,

            handleHeaderTab(tab) {
                if (tab !== 'users') {
                    if (this.isOpen) {
                        this.suspendedByHeaderTab = true;
                        this.isOpen = false;
                    }
                } else if (this.suspendedByHeaderTab) {
                    this.suspendedByHeaderTab = false;
                    this.isOpen = true;
                }
            },

            openModal() {
                this.suspendedByHeaderTab = false;
                this.isOpen = true;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },

            closeModal(notifyHeader = true) {
                this.suspendedByHeaderTab = false;
                this.isOpen = false;
                if (notifyHeader) {
                    window.dispatchEvent(new CustomEvent('close-inline-modals'));
                }
            }
        };
    }
</script>
