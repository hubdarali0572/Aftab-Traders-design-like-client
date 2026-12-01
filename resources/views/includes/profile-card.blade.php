@php
    $profileUser = auth()->user();
@endphp

<div x-data="profileCard()"
     x-show="isOpen"
     x-cloak
     @open-profile-modal.window="openModal()"
     @open-users-modal.window="closeModal()"
     @open-change-password-modal.window="closeModal()"
     @keydown.escape.window="closeModal()"
     class="users-window-wrapper">

    <div class="aftab-users-dialog">
        <!-- Blue title bar -->
        <div class="aftab-dialog-titlebar">
            <div class="title-left">
                <span class="window-icon">&#9634;</span>
                <span class="window-title-text">AFTAB TRADERS | User Profile Form</span>
            </div>
            <button type="button" @click="closeToDashboard()" class="window-red-close-btn" title="Close">
                &#10005;
            </button>
        </div>

        <div class="aftab-dialog-body">
            <h2 class="dialog-main-heading">Profile Information</h2>

            <div class="dialog-tabs-row">
                <button type="button" class="dialog-tab-button tab-btn-active">
                    <span class="tab-bullet">&#9634;</span> Profile Information
                </button>
            </div>

            <div class="dialog-form-box wide-form-box">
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

                <form id="profile-card-form" method="POST" action="{{ route('profile.update') }}" class="form-content">
                    @csrf
                    @method('PATCH')

                    <div class="form-field-row">
                        <label class="field-label-red">User Name:</label>
                        <input type="text" name="name" value="{{ old('name', $profileUser->name) }}" required class="field-input-box wide-input">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">Full Name:</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $profileUser->full_name ?? $profileUser->name) }}" class="field-input-box wide-input">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">Father Name:</label>
                        <input type="text" name="father_name" value="{{ old('father_name', $profileUser->father_name) }}" class="field-input-box wide-input">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">CNIC:</label>
                        <input type="text" name="cnic" value="{{ old('cnic', $profileUser->cnic) }}" class="field-input-box wide-input">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">Phone:</label>
                        <input type="text" name="phone" value="{{ old('phone', $profileUser->phone) }}" class="field-input-box wide-input">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">Mobile:</label>
                        <input type="text" name="mobile" value="{{ old('mobile', $profileUser->mobile) }}" class="field-input-box wide-input">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">Address:</label>
                        <input type="text" name="address" value="{{ old('address', $profileUser->address) }}" class="field-input-box wide-input">
                    </div>

                    <div class="form-field-row">
                        <label class="field-label-red">Email:</label>
                        <input type="email" name="email" value="{{ old('email', $profileUser->email) }}" required class="field-input-box wide-input">
                    </div>
                </form>
            </div>

            <div class="dialog-footer-actions">
                <button type="button" @click="refreshForm()" class="bevel-btn" title="Refresh">
                    <span class="btn-icon">&#9634;</span><span>Refresh</span>
                </button>
                <button type="button" @click="saveForm()" class="bevel-btn" title="Save">
                    <span class="btn-icon">&#9634;</span><span>Save</span>
                </button>
                <button type="button" @click="closeToDashboard()" class="bevel-btn" title="Exit">
                    <span class="btn-icon">&#9634;</span><span>Exit</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function profileCard() {
        return {
            isOpen: {{ $errors->any() || session('status') === 'profile-updated' ? 'true' : 'false' }},

            openModal() {
                this.isOpen = true;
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

            refreshForm() {
                document.getElementById('profile-card-form').reset();
            },

            saveForm() {
                document.getElementById('profile-card-form').submit();
            }
        };
    }
</script>
