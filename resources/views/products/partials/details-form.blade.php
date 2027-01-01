<form id="products-mgmt-form" action="{{ route('products.store') }}" :action="formAction" method="POST" autocomplete="off">
    @csrf
    <template x-if="isEditMode">
        <input type="hidden" name="_method" value="PUT">
    </template>
    <input type="hidden" name="editing_product_id" :value="isEditMode ? formData.id : ''">

    <div class="prd-add-form">
        <div class="prd-add-form-main">
            <div>
                <div class="prd-form-row prd-form-row-name">
                    <label for="prd_name" class="prd-label">Product Name:</label>
                    <div class="prd-control-wrap prd-name-wrap">
                        <input id="prd_name"
                               type="text"
                               name="name"
                               x-model="formData.name"
                               @input="validateName()"
                               class="prd-input @error('name') is-invalid @enderror"
                               :class="nameError ? 'is-invalid' : ''"
                               maxlength="255"
                               required>
                        <span class="prd-req-star">*</span>
                    </div>
                </div>
                <span class="prd-field-error" x-show="nameError" x-text="nameError"></span>
                @error('name')
                    <span class="prd-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="prd-inline-fields">
                <div class="prd-inline-field">
                    <label for="prd_pcs" class="prd-label prd-label-inline">PCS:</label>
                    <input id="prd_pcs"
                           type="number"
                           name="pcs"
                           min="0"
                           step="1"
                           x-model="formData.pcs"
                           class="prd-input prd-input-number prd-input-xs @error('pcs') is-invalid @enderror">
                </div>

                <div class="prd-inline-field">
                    <label for="prd_c" class="prd-label prd-label-inline">C:</label>
                    <input id="prd_c" type="text" name="c" maxlength="50" x-model="formData.c"
                           class="prd-input prd-input-xs @error('c') is-invalid @enderror">
                </div>

                <div class="prd-inline-field">
                    <label for="prd_b" class="prd-label prd-label-inline">B:</label>
                    <input id="prd_b" type="text" name="b" maxlength="50" x-model="formData.b"
                           class="prd-input prd-input-xs @error('b') is-invalid @enderror">
                </div>

                <div class="prd-inline-field">
                    <label for="prd_m" class="prd-label prd-label-inline">M:</label>
                    <input id="prd_m" type="text" name="m" maxlength="50" x-model="formData.m"
                           class="prd-input prd-input-xs @error('m') is-invalid @enderror">
                </div>
            </div>

            <div class="prd-inline-fields">
                <div class="prd-inline-field">
                    <label for="prd_kg" class="prd-label prd-label-inline">KG:</label>
                    <input id="prd_kg" type="text" name="kg" maxlength="50" x-model="formData.kg"
                           class="prd-input prd-input-xs @error('kg') is-invalid @enderror">
                </div>

                <div class="prd-inline-field">
                    <label for="prd_rate" class="prd-label prd-label-inline">Rate (KG):</label>
                    <input id="prd_rate"
                           type="number"
                           name="rate"
                           min="0"
                           step="0.01"
                           x-model="formData.rate"
                           class="prd-input prd-input-number prd-input-xs @error('rate') is-invalid @enderror">
                </div>
            </div>

            <div class="prd-inline-fields">
                <div class="prd-inline-field prd-status-field">
                    <label class="prd-label prd-label-inline">Status:</label>
                    <label class="prd-status-check">
                        <input type="hidden" name="is_active" value="0">
                        <input id="prd_is_active" type="checkbox" name="is_active" value="1" x-model="formData.is_active" class="prd-checkbox">
                        <span class="prd-status-text">Active / De-Active</span>
                    </label>
                </div>
            </div>

            <div class="prd-inline-fields" style="align-items: center; gap: 6px 12px;">
                <div class="prd-inline-field">
                    <label for="prd_detail_rate" class="prd-label prd-label-inline">RMB:</label>
                    <input id="prd_detail_rate"
                           type="number"
                           name="detail_rate"
                           min="0"
                           step="0.01"
                           x-model="formData.detail_rate"
                           class="prd-input prd-input-number prd-input-xs @error('detail_rate') is-invalid @enderror">
                </div>

                <div class="prd-inline-field prd-colours-field" style="flex-wrap: wrap; gap: 4px 10px;">
                    <label class="prd-label prd-label-inline">Colours:</label>
                    @foreach (['BLUE', 'GREEN', 'MULTI', 'NEON', 'PINK', 'PURPLE', 'RED', 'RGB', 'WHITE', 'YELLOW'] as $colourName)
                        <label class="prd-status-check" style="margin: 0; gap: 3px;">
                            <input type="checkbox"
                                   name="selected_colours[]"
                                   value="{{ $colourName }}"
                                   :checked="formData.selected_colours.includes('{{ $colourName }}')"
                                   @change="toggleColour('{{ $colourName }}', $event.target.checked)"
                                   class="prd-checkbox">
                            <span class="prd-status-text" style="font-size: 11px; color: #1f2937;">{{ $colourName }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            @error('detail_rate')
                <span class="prd-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="prd-actions-bar prd-add-actions">
            <button type="button" @click="submitForm()" class="prd-bevel-btn" :title="isEditMode ? 'Update' : 'Save'">
                <i class="fa-solid fa-floppy-disk prd-icon-save"></i>
                <span x-text="isEditMode ? 'Update' : 'Save'">Save</span>
            </button>
            <button type="button" @click="resetForm()" class="prd-bevel-btn" title="Refresh">
                <i class="fa-solid fa-rotate prd-icon-refresh"></i>
                <span>Refresh</span>
            </button>
            <button type="button" @click="exitToDashboard()" class="prd-bevel-btn" title="Exit">
                <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                <span>Exit</span>
            </button>
        </div>
    </div>
</form>
