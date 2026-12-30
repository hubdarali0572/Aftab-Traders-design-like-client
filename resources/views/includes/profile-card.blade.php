@php
    $profileUser = auth()->user();
@endphp

<div x-data="profileCard()"
     x-show="isOpen"
     x-cloak
     @open-profile-modal.window="openModal()"
     @open-users-modal.window="closeModal(false)"
     @open-change-password-modal.window="closeModal(false)"
     @header-tab-changed.window="handleHeaderTab($event.detail)"
     @keydown.escape.window="closeModal()"
     class="users-window-wrapper">

    <div class="aftab-users-dialog">
        <!-- Dark metallic title bar -->
        <div class="aftab-dialog-titlebar">
            <div class="title-left">
                <span class="window-icon"><i class="fa-solid fa-circle-dot"></i></span>
                <span class="window-title-text">AFTAB TRADERS | User Profile Form</span>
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
            <h2 class="dialog-main-heading">Profile Information</h2>

            <div class="dialog-tabs-row">
                <button type="button" class="dialog-tab-button tab-btn-active">
                    <i class="fa-solid fa-user tab-icon-personal"></i>
                    <span>Profile Information</span>
                </button>
            </div>

            <div class="dialog-panel">
                <div class="dialog-panel-subbar">&gt;&gt; Profile Information</div>
                <div class="dialog-panel-inner">
                    @if (session('status') === 'profile-updated')
                        <div class="change-password-success">Profile updated successfully.</div>
                    @endif

                    @if ($errors->any())
                        <ul class="change-password-errors">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <form id="profile-card-form" method="POST" action="{{ route('profile.update') }}" class="form-content" style="gap: 8px !important;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="active_form" value="profile_card">

                        <div class="form-field-row">
                            <label class="field-label-dark">User Name:</label>
                            <input type="text" name="name" value="{{ old('name', $profileUser->name) }}" required class="field-input-box wide-input">
                        </div>

                        <div class="form-field-row">
                            <label class="field-label-dark">Full Name:</label>
                            <input type="text" name="full_name" value="{{ old('full_name', $profileUser->full_name ?? $profileUser->name) }}" class="field-input-box wide-input">
                        </div>

                        <div class="form-field-row">
                            <label class="field-label-dark">Father Name:</label>
                            <input type="text" name="father_name" value="{{ old('father_name', $profileUser->father_name) }}" class="field-input-box wide-input">
                        </div>

                        <div class="form-field-row">
                            <label class="field-label-dark">N.I.C</label>
                            <input type="text" name="cnic" value="{{ old('cnic', $profileUser->cnic) }}" class="field-input-box wide-input">
                        </div>

                        <div class="form-field-row">
                            <label class="field-label-dark">Phone:</label>
                            <input type="text" name="phone" value="{{ old('phone', $profileUser->phone) }}" class="field-input-box wide-input">
                        </div>

                        <div class="form-field-row">
                            <label class="field-label-dark">Mobile:</label>
                            <input type="text" name="mobile" value="{{ old('mobile', $profileUser->mobile) }}" class="field-input-box wide-input">
                        </div>

                        <div class="form-field-row">
                            <label class="field-label-dark">Address:</label>
                            <input type="text" name="address" value="{{ old('address', $profileUser->address) }}" class="field-input-box wide-input">
                        </div>

                        <div class="form-field-row">
                            <label class="field-label-dark">Email:</label>
                            <input type="email" name="email" value="{{ old('email', $profileUser->email) }}" required class="field-input-box wide-input">
                        </div>
                    </form>
                </div>
            </div>

            <div class="dialog-footer-actions">
                <button type="button" @click="saveForm()" class="bevel-btn bevel-btn-wide" title="Save">
                    <i class="fa-solid fa-floppy-disk btn-icon-save"></i><span>Save</span>
                </button>
                <button type="button" @click="refreshForm()" class="bevel-btn bevel-btn-wide" title="Refresh">
                    <i class="fa-solid fa-rotate btn-icon-refresh"></i><span>Refresh</span>
                </button>
                <button type="button" @click="closeToDashboard()" class="bevel-btn bevel-btn-wide" title="Exit">
                    <i class="fa-solid fa-square-xmark btn-icon-exit"></i><span>Exit</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function profileCard() {
        return {
            isOpen: {{ (session('status') === 'profile-updated' || old('active_form') === 'profile_card' || session('active_form') === 'profile_card' || request('open') === 'profile') ? 'true' : 'false' }},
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
            },

            closeToDashboard() {
                const dashboardUrl = '{{ route("dashboard.index", ["parent" => "definitions"]) }}';
                const dashboardPath = new URL(dashboardUrl, window.location.origin).pathname;

                if (window.location.pathname !== dashboardPath) {
                    window.location.href = dashboardUrl;
                    return;
                }

                this.suspendedByHeaderTab = false;
                this.isOpen = false;
                window.dispatchEvent(new CustomEvent('close-inline-modals'));
            },

            refreshForm() {
                document.getElementById('profile-card-form').reset();
            },

            saveForm() {
                document.getElementById('profile-card-form').submit();
            }
        };
    }
</script>
