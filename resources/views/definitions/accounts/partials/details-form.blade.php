<form id="accounts-mgmt-form" :action="formAction" method="POST" class="acc-form" novalidate @submit.prevent="submitForm()">
    @csrf
    <template x-if="isEditMode">
        <input type="hidden" name="_method" value="PUT">
    </template>
    <input type="hidden" name="editing_account_id" :value="isEditMode ? formData.id : ''">

    <fieldset class="acc-fieldset">
        <legend class="acc-legend">Supplier / Customer Details</legend>

        <div class="acc-details-grid">
            <!-- LEFT COLUMN: Core Supplier / Customer Fields -->
            <div class="acc-left-col">
                <div class="acc-row">
                    <label for="acc_type" class="acc-label">Select Type:</label>
                    <div class="acc-control-wrap">
                        <select id="acc_type" name="account_type" x-model="formData.account_type" class="acc-select">
                            <option value="Customer">Customer</option>
                            <option value="Supplier">Supplier</option>
                        </select>
                    </div>
                </div>

                <div class="acc-row">
                    <label for="acc_title" class="acc-label">A/C Title:</label>
                    <div class="acc-control-wrap">
                        <input id="acc_title" type="text" name="account_title" x-model="formData.account_title" class="acc-input">
                    </div>
                </div>

                <div class="acc-row">
                    <label for="acc_name" class="acc-label">Name:</label>
                    <div class="acc-control-wrap">
                        <input id="acc_name" type="text" name="name" x-model="formData.name" @input="errors.name=''" class="acc-input" :class="errors.name ? 'acc-input-error' : ''">
                        <span class="acc-req-star">*</span>
                        <div class="acc-field-error" x-show="errors.name" x-text="errors.name" style="display:none;"></div>
                        @error('name')
                            <div class="acc-field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="acc-split-row">
                    <div class="acc-split-half">
                        <label for="acc_email" class="acc-label">Email:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_email" type="email" name="email" x-model="formData.email" class="acc-input">
                        </div>
                    </div>
                    <div class="acc-split-half acc-split-secondary">
                        <label for="acc_phone" class="acc-label acc-label-sm">Phone:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_phone" type="text" name="phone" x-model="formData.phone" class="acc-input">
                        </div>
                    </div>
                </div>

                <div class="acc-split-row">
                    <div class="acc-split-half">
                        <label for="acc_country" class="acc-label">Country:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_country" type="text" name="country" x-model="formData.country" class="acc-input">
                        </div>
                    </div>
                    <div class="acc-split-half acc-split-secondary">
                        <label for="acc_city_type" class="acc-label acc-label-sm">City Type:</label>
                        <div class="acc-control-wrap">
                            <select id="acc_city_type" name="city_type" x-model="formData.city_type" class="acc-select">
                                <option value="Local">Local</option>
                                <option value="Outstation">Outstation</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="acc-row">
                    <label for="acc_city" class="acc-label">City:</label>
                    <div class="acc-control-wrap">
                        <input id="acc_city" type="text" name="city" x-model="formData.city" class="acc-input">
                    </div>
                </div>

                <div class="acc-row acc-row-top">
                    <label for="acc_address" class="acc-label">Address:</label>
                    <div class="acc-control-wrap">
                        <textarea id="acc_address" name="address" x-model="formData.address" rows="3" class="acc-textarea"></textarea>
                    </div>
                </div>

                <div class="acc-row acc-row-top">
                    <label for="acc_comments" class="acc-label">Comments:</label>
                    <div class="acc-control-wrap">
                        <textarea id="acc_comments" name="comments" x-model="formData.comments" rows="3" class="acc-textarea"></textarea>
                    </div>
                </div>

                <div class="acc-row">
                    <label class="acc-label">Status:</label>
                    <label class="acc-status-check">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" x-model="formData.is_active" class="acc-checkbox">
                        <span class="acc-status-text">Active / De-Active</span>
                    </label>
                </div>
            </div>

            <!-- RIGHT COLUMN: Mobile Numbers, Supplier Particulars & Actions -->
            <div class="acc-right-col">
                <div class="acc-mobile-group">
                    <div class="acc-row">
                        <label for="acc_mobile_1" class="acc-label acc-label-right-col">WhatsApp No:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_mobile_1" type="text" name="mobile_1" x-model="formData.mobile_1" @input="errors.mobile_1=''" class="acc-input" :class="errors.mobile_1 ? 'acc-input-error' : ''">
                            <span class="acc-req-star">*</span>
                            <div class="acc-field-error" x-show="errors.mobile_1" x-text="errors.mobile_1" style="display:none;"></div>
                            @error('mobile_1')
                                <div class="acc-field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="acc-row">
                        <label for="acc_mobile_2" class="acc-label acc-label-right-col">Mobile 2:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_mobile_2" type="text" name="mobile_2" x-model="formData.mobile_2" class="acc-input">
                        </div>
                    </div>
                    <div class="acc-row">
                        <label for="acc_mobile_3" class="acc-label acc-label-right-col">Mobile 3:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_mobile_3" type="text" name="mobile_3" x-model="formData.mobile_3" class="acc-input">
                        </div>
                    </div>
                    <div class="acc-row">
                        <label for="acc_mobile_4" class="acc-label acc-label-right-col">Mobile 4:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_mobile_4" type="text" name="mobile_4" x-model="formData.mobile_4" class="acc-input">
                        </div>
                    </div>
                </div>

                <div class="acc-supplier-box" :class="formData.account_type === 'Supplier' ? 'is-supplier-active' : 'is-supplier-muted'">
                    <div class="acc-supplier-heading">Supplier Particulars</div>

                    <div class="acc-row">
                        <label for="acc_bank_title" class="acc-label acc-label-right-col">Bank A/C Title:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_bank_title" type="text" name="bank_account_title" x-model="formData.bank_account_title" class="acc-input">
                        </div>
                    </div>
                    <div class="acc-row">
                        <label for="acc_bank_no" class="acc-label acc-label-right-col">Bank A/C No:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_bank_no" type="text" name="bank_account_no" x-model="formData.bank_account_no" class="acc-input">
                        </div>
                    </div>
                    <div class="acc-row">
                        <label for="acc_bank_name" class="acc-label acc-label-right-col">Bank Name:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_bank_name" type="text" name="bank_name" x-model="formData.bank_name" class="acc-input">
                        </div>
                    </div>
                    <div class="acc-row">
                        <label for="acc_fax" class="acc-label acc-label-right-col">Fax:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_fax" type="text" name="fax" x-model="formData.fax" class="acc-input">
                        </div>
                    </div>
                    <div class="acc-row">
                        <label for="acc_supplier_email" class="acc-label acc-label-right-col">Email:</label>
                        <div class="acc-control-wrap">
                            <input id="acc_supplier_email" type="email" name="supplier_email" x-model="formData.supplier_email" class="acc-input">
                        </div>
                    </div>
                </div>

                <div class="acc-actions-bar">
                    <button type="button" @click="submitForm()" class="acc-bevel-btn" :title="isEditMode ? 'Update' : 'Save'">
                        <i class="fa-solid fa-floppy-disk acc-icon-save"></i>
                        <span x-text="isEditMode ? 'Update' : 'Save'">Save</span>
                    </button>
                    <button type="button" @click="resetForm()" class="acc-bevel-btn" title="Refresh">
                        <i class="fa-solid fa-rotate acc-icon-refresh"></i>
                        <span>Refresh</span>
                    </button>
                    <button type="button" @click="exitToDashboard()" class="acc-bevel-btn" title="Exit">
                        <i class="fa-solid fa-square-xmark acc-icon-exit"></i>
                        <span>Exit</span>
                    </button>
                </div>
            </div>
        </div>
    </fieldset>
</form>




