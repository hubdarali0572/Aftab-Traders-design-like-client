@extends('layout.master')

@section('title', 'Purchase Products')

@section('content')
    @include('products.partials.styles')
    @include('purchase-products.partials.styles')

    <div x-data="purchaseProductsManager()"
         x-show="headerTab === 'definitions'"
         @header-tab-changed.window="headerTab = $event.detail; showDetail = false"
         @open-users-modal.window="headerTab = 'users'"
         @open-change-password-modal.window="headerTab = 'users'"
         @open-profile-modal.window="headerTab = 'users'"
         @keydown.escape.window="isMinimized = false"
         class="products-window-wrapper">

        <div class="aftab-products-dialog prd-dialog-wide">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Purchase Products</span>
                </div>
                <div class="prd-title-controls">
                    <button type="button" @click="isMinimized = !isMinimized" class="prd-ctrl-btn" title="Minimize" aria-label="Minimize">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <button type="button" @click="exitToDashboard()" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <div class="prd-dialog-body" x-show="!isMinimized">
                @include('includes.messages')

                {{-- Purchase Out Form (Stock-Out style: entry strip + pending table + summary) --}}
                <div>
                    <h2 class="prd-main-heading" x-text="isEditMode ? 'Edit Purchase Product' : 'Purchase Out Form'">Purchase Out Form</h2>

                    <form id="purchase-products-form" :action="formAction" method="POST" autocomplete="off">
                        @csrf
                        <template x-if="isEditMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>
                        <template x-if="isEditMode">
                            <div>
                                <input type="hidden" name="product" :value="entry.product">
                                <input type="hidden" name="ctns" :value="entry.ctns">
                                <input type="hidden" name="pcs" :value="entry.pcs">
                                <input type="hidden" name="price" :value="entry.price">
                                <input type="hidden" name="total" :value="calculatedTotal(entry)">
                                <input type="hidden" name="colour" :value="entry.colour">
                                <input type="hidden" name="is_active" :value="editIsActive ? 1 : 0">
                            </div>
                        </template>

                        <div class="prd-stockout-total-preview" x-show="!isEditMode">
                            Items to save: <strong x-text="items.length">0</strong>
                        </div>

                        <div class="prd-stockout-entry-strip pp-stockout-entry-strip">
                            <div class="prd-stockout-entry-field product">
                                <label for="pp_entry_product">Items Name</label>
                                <input id="pp_entry_product"
                                       type="text"
                                       x-model="entry.product"
                                       maxlength="255"
                                       class="prd-input"
                                       placeholder="Enter Items Name"
                                       @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="pp_entry_colour">Colour</label>
                                <input id="pp_entry_colour"
                                       type="text"
                                       x-model="entry.colour"
                                       maxlength="100"
                                       class="prd-input"
                                       placeholder="Enter colour"
                                       @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="pp_entry_ctns">CTNs</label>
                                <input id="pp_entry_ctns"
                                       type="number"
                                       x-model="entry.ctns"
                                       min="0"
                                       step="1"
                                       class="prd-input prd-input-number"
                                       placeholder="0"
                                       @input="updateEntryTotal()"
                                       @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="pp_entry_pcs">Pieces</label>
                                <input id="pp_entry_pcs"
                                       type="number"
                                       x-model="entry.pcs"
                                       min="0"
                                       step="1"
                                       class="prd-input prd-input-number"
                                       placeholder="0"
                                       @input="updateEntryTotal()"
                                       @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="pp_entry_price">Price</label>
                                <input id="pp_entry_price"
                                       type="number"
                                       x-model="entry.price"
                                       min="0"
                                       step="0.01"
                                       class="prd-input prd-input-number"
                                       placeholder="0.00"
                                       @input="updateEntryTotal()"
                                       @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="pp_entry_total">Total (Auto)</label>
                                <input id="pp_entry_total"
                                       type="text"
                                       :value="formatMoney(calculatedTotal(entry))"
                                       class="prd-input prd-input-number prd-readonly"
                                       placeholder="0.00"
                                       readonly
                                       tabindex="-1">
                            </div>
                            <button type="button" class="prd-bevel-btn prd-stockout-add" @click="addItem()" title="Add product" x-show="!isEditMode">
                                <i class="fa-solid fa-plus prd-icon-add"></i>
                                <span>Add</span>
                            </button>
                        </div>

                        <div class="pp-edit-status-row" x-show="isEditMode" x-cloak>
                            <label class="prd-status-check">
                                <input type="checkbox" class="prd-checkbox" x-model="editIsActive">
                                <span class="prd-status-text">Active / De-Active</span>
                            </label>
                            <span class="pp-edit-status-note">Edit the fields above, then click Update.</span>
                        </div>

                        <div class="prd-field-error" x-show="formError" x-text="formError"></div>

                        <div class="prd-stockout-work-area">
                            <div class="prd-stockout-table-wrap" x-show="!isEditMode">
                                <table class="prd-stock-history-table prd-stockout-pending-table pp-pending-table">
                                    <thead>
                                        <tr>
                                            <th class="prd-center" style="width:56px;">Sr#</th>
                                            <th>Product Name</th>
                                            <th>Colour</th>
                                            <th class="prd-right">CTNs</th>
                                            <th class="prd-right">Pieces</th>
                                            <th class="prd-right">Price</th>
                                            <th class="prd-right">Total</th>
                                            <th class="prd-center">Action</th>
                                            <th class="prd-center">Edit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="(item, index) in items" :key="item.key || index">
                                            <tr>
                                                <td class="prd-center">
                                                    <input type="hidden" :name="'items[' + index + '][product]'" :value="item.product">
                                                    <input type="hidden" :name="'items[' + index + '][colour]'" :value="item.colour">
                                                    <input type="hidden" :name="'items[' + index + '][ctns]'" :value="item.ctns">
                                                    <input type="hidden" :name="'items[' + index + '][pcs]'" :value="item.pcs">
                                                    <input type="hidden" :name="'items[' + index + '][price]'" :value="item.price">
                                                    <input type="hidden" :name="'items[' + index + '][total]'" :value="calculatedTotal(item)">
                                                    <span x-text="index + 1"></span>
                                                </td>
                                                <td x-text="item.product"></td>
                                                <td x-text="item.colour || '-'"></td>
                                                <td class="prd-right" x-text="formatQty(item.ctns)"></td>
                                                <td class="prd-right" x-text="formatQty(item.pcs)"></td>
                                                <td class="prd-right" x-text="formatMoney(item.price)"></td>
                                                <td class="prd-right" x-text="formatMoney(calculatedTotal(item))"></td>
                                                <td class="prd-center">
                                                    <button type="button" class="prd-stockout-row-action remove" @click="removeItem(index)" title="Remove" aria-label="Remove item">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </td>
                                                <td class="prd-center">
                                                    <button type="button" class="prd-stockout-row-action" @click="editItem(index)" title="Edit" aria-label="Edit item">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="items.length === 0">
                                            <td colspan="9" class="prd-stock-history-empty">Add a product to begin the Purchase-Out transaction.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="pp-edit-note" x-show="isEditMode" x-cloak>
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>Editing record #<strong x-text="editingId"></strong>. Change the fields above and click Update.</span>
                            </div>

                            <aside class="prd-stockout-summary">
                                <p class="prd-stockout-total" x-show="!isEditMode">Total Products: <span x-text="items.length">0</span></p>
                                <p class="prd-stockout-total" x-show="!isEditMode">Total Amount: <span x-text="formatMoney(totalAmount())">0.00</span></p>
                                <p class="prd-stockout-total" x-show="isEditMode">Record #<span x-text="editingId"></span></p>
                                <p class="prd-stockout-total" x-show="isEditMode">Total: <span x-text="formatMoney(calculatedTotal(entry))">0.00</span></p>
                                <div class="prd-stockout-summary-actions">
                                    <button type="button" @click="submitForm()" class="prd-bevel-btn" :title="isEditMode ? 'Update product' : 'Save all products'" :disabled="!isEditMode && items.length === 0">
                                        <i class="fa-solid fa-floppy-disk prd-icon-save"></i>
                                        <span x-text="isEditMode ? 'Update' : 'Save'">Save</span>
                                    </button>
                                    <button type="button" @click="resetForm()" class="prd-bevel-btn" :title="isEditMode ? 'Cancel edit' : 'Refresh'">
                                        <i class="fa-solid fa-rotate prd-icon-refresh"></i>
                                        <span x-text="isEditMode ? 'Cancel' : 'Refresh'">Refresh</span>
                                    </button>
                                    <button type="button" @click="exitToDashboard()" class="prd-bevel-btn" title="Exit">
                                        <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                                        <span>Exit</span>
                                    </button>
                                </div>
                            </aside>
                        </div>
                    </form>
                </div>

                <h2 class="prd-main-heading" style="margin-top:14px;">Saved Purchase Products</h2>
                @include('purchase-products.partials.table')
            </div>
        </div>

    {{-- Delete Confirmation Modal (centered) --}}
    <template x-teleport="body">
        <div x-show="showDeleteModal" x-cloak
             class="pp-modal-overlay"
             @click.self="closeDeleteModal()"
             @keydown.escape.window="if (showDeleteModal) closeDeleteModal()">
            <div class="aftab-products-dialog pp-modal-dialog pp-delete-modal" @click.stop>
                <div class="prd-titlebar">
                    <div class="prd-title-left">
                        <span class="prd-title-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                        <span class="prd-title-text">Confirm Deletion</span>
                    </div>
                    <div class="prd-title-controls">
                        <button type="button" class="prd-ctrl-btn prd-ctrl-close" @click="closeDeleteModal()" title="Close" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <div class="prd-dialog-body pp-delete-body">
                    <div class="pp-delete-icon-wrap">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <div class="pp-delete-copy">
                        <p class="pp-delete-title">Delete Purchase Product?</p>
                        <p class="pp-delete-message">
                            <span x-show="deleteRecordTarget">
                                Are you sure you want to delete
                                <strong x-text="deleteRecordTarget ? (deleteRecordTarget.product || 'this purchase product') : 'this purchase product'"></strong>?
                                This action cannot be undone.
                            </span>
                            <span x-show="!deleteRecordTarget">Are you sure you want to delete this purchase product? This action cannot be undone.</span>
                        </p>
                    </div>
                </div>

                <div class="pp-delete-actions">
                    <button type="button" class="prd-bevel-btn" @click="closeDeleteModal()">Cancel</button>
                    <button type="button" class="prd-bevel-btn pp-delete-confirm-btn" @click="confirmDeleteRecord()">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Delete</span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- Purchase Product Detail Modal (centered, no page navigation) --}}
    <template x-teleport="body">
        <div x-show="showDetail" x-cloak
             class="pp-modal-overlay"
             @click.self="showDetail = false"
             @keydown.escape.window="showDetail = false">
            <div class="aftab-products-dialog pp-modal-dialog">
                <div class="prd-titlebar">
                    <div class="prd-title-left">
                        <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                        <span class="prd-title-text">AFTAB TRADERS | Purchase Product Detail</span>
                    </div>
                    <div class="prd-title-controls">
                        <button type="button" class="prd-ctrl-btn prd-ctrl-close" @click="showDetail = false" title="Close" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <div class="prd-dialog-body">
                    <h2 class="prd-main-heading">Purchase Product Detail</h2>

                    <div class="pp-detail-grid">
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">Code:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? detailRecord.id : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">Items Name:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? detailRecord.product : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">Colour:</span>
                            <span class="pp-detail-value" x-text="detailRecord && detailRecord.colour ? detailRecord.colour : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">CTNs:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? formatQty(detailRecord.ctns) : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">Pieces:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? formatQty(detailRecord.pcs) : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">Price:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? formatMoney(detailRecord.price) : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">Total:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? formatMoney(detailRecord.total ?? calculatedTotal(detailRecord)) : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">Created:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? formatDateTime(detailRecord.created_at) : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">Updated:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? formatDateTime(detailRecord.updated_at) : '-'"></span>
                        </div>
                    </div>

                    <div class="prd-actions-bar prd-add-actions pp-modal-actions">
                        <button type="button" class="prd-bevel-btn" @click="startEdit(detailRecord); showDetail = false;" title="Edit">
                            <i class="fa-solid fa-pen-to-square prd-icon-refresh"></i>
                            <span>Edit</span>
                        </button>
                        <button type="button" class="prd-bevel-btn" @click="showDetail = false" title="Close">
                            <i class="fa-solid fa-xmark prd-icon-exit"></i>
                            <span>Close</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
    </div>

    <script>
        function purchaseProductsManager() {
            const rawRecords = @json($purchaseProducts);
            const oldItems = @json(old('items', []));
            const hasOldItems = Array.isArray(oldItems) && oldItems.length > 0;

            return {
                headerTab: 'definitions',
                isMinimized: false,
                records: rawRecords,
                searchTerm: '',
                currentPage: 1,
                pageSize: 10,
                items: [],
                nextKey: 1,
                formError: '',
                storeAction: '{{ route('purchase-products.store') }}',
                formAction: '{{ route('purchase-products.store') }}',
                isEditMode: false,
                editingId: null,
                editIsActive: true,
                showDetail: false,
                detailRecord: null,
                showDeleteModal: false,
                deleteRecordTarget: null,
                entry: {
                    product: '',
                    colour: '',
                    ctns: '',
                    pcs: '',
                    price: '',
                    total: '',
                },

                init() {
                    if (hasOldItems) {
                        this.items = oldItems.map(item => ({
                            key: this.nextKey++,
                            product: item.product ?? '',
                            colour: item.colour ?? '',
                            ctns: item.ctns ?? '',
                            pcs: item.pcs ?? '',
                            price: item.price ?? '',
                            total: item.total ?? '',
                        }));
                    }
                },

                get filteredRecords() {
                    const query = this.searchTerm.trim().toLowerCase();

                    return this.records.filter(record =>
                        String(record.product || '').toLowerCase().includes(query)
                        || String(record.colour || '').toLowerCase().includes(query)
                    );
                },

                get totalPages() {
                    return Math.max(1, Math.ceil(this.filteredRecords.length / this.pageSize));
                },

                get paginatedRecords() {
                    const start = (this.currentPage - 1) * this.pageSize;
                    return this.filteredRecords.slice(start, start + this.pageSize);
                },

                get firstVisibleRecord() {
                    return this.filteredRecords.length ? (this.currentPage - 1) * this.pageSize + 1 : 0;
                },

                get lastVisibleRecord() {
                    return Math.min(this.currentPage * this.pageSize, this.filteredRecords.length);
                },

                exitToDashboard() {
                    window.location.href = '{{ route("dashboard.index") }}';
                },

                openAddForm() {
                    this.resetForm();
                },

                startEdit(record) {
                    if (!record) {
                        return;
                    }

                    this.isEditMode = true;
                    this.editingId = record.id;
                    this.formAction = this.storeAction + '/' + record.id;
                    this.editIsActive = !!record.is_active;
                    this.items = [];
                    this.entry = {
                        product: record.product ?? '',
                        colour: record.colour ?? '',
                        ctns: record.ctns ?? '',
                        pcs: record.pcs ?? '',
                        price: record.price ?? '',
                        total: record.total ?? '',
                    };
                    this.formError = '';
                    this.showDetail = false;

                    this.$nextTick(() => {
                        const input = document.getElementById('pp_entry_product');

                        if (input) {
                            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            input.focus({ preventScroll: true });
                        }
                    });
                },

                openDetail(record) {
                    if (!record) {
                        return;
                    }

                    this.detailRecord = record;
                    this.showDetail = true;
                },

                formatDateTime(value) {
                    if (!value) {
                        return '-';
                    }

                    const date = new Date(value);

                    if (Number.isNaN(date.getTime())) {
                        return String(value);
                    }

                    return date.toLocaleString('en-GB', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                    });
                },

                normalizeNumber(value) {
                    const number = Number(value);
                    return Number.isFinite(number) ? Number(number.toFixed(2)) : 0;
                },

                normalizeInteger(value) {
                    const number = Number(value);
                    return Number.isFinite(number) ? Math.max(0, Math.round(number)) : 0;
                },

                calculatedTotal(item) {
                    const ctns = this.normalizeInteger(item?.ctns ?? 0);
                    const pcs = this.normalizeInteger(item?.pcs ?? 0);
                    const price = this.normalizeNumber(item?.price ?? 0);
                    return Number((ctns * pcs * price).toFixed(2));
                },

                updateEntryTotal() {
                    this.entry.total = this.calculatedTotal(this.entry);
                },

                totalAmount() {
                    return Number(this.items.reduce((sum, item) => sum + this.calculatedTotal(item), 0).toFixed(2));
                },

                addItem() {
                    const product = String(this.entry.product || '').trim();

                    if (!product) {
                        this.formError = 'Product name is required.';
                        return;
                    }

                    const numericFields = [
                        ['ctns', 'CTNs'],
                        ['pcs', 'Pieces'],
                        ['price', 'Price'],
                    ];

                    for (const [field, label] of numericFields) {
                        const value = this.entry[field];

                        if (value !== '' && value !== null && value !== undefined) {
                            const number = Number(value);

                            if (!Number.isFinite(number) || number < 0) {
                                this.formError = label + ' must be a valid number.';
                                return;
                            }
                        }
                    }

                    const ctns = this.entry.ctns === '' ? 0 : this.normalizeInteger(this.entry.ctns);
                    const pcs = this.entry.pcs === '' ? 0 : this.normalizeInteger(this.entry.pcs);
                    const price = this.entry.price === '' ? 0 : this.normalizeNumber(this.entry.price);

                    this.items.push({
                        key: this.nextKey++,
                        product: product,
                        colour: String(this.entry.colour || '').trim(),
                        ctns,
                        pcs,
                        price,
                        total: Number((ctns * pcs * price).toFixed(2)),
                    });

                    this.entry = {
                        product: '',
                        colour: '',
                        ctns: '',
                        pcs: '',
                        price: '',
                        total: '',
                    };
                    this.formError = '';
                },

                editItem(index) {
                    const item = this.items[index];

                    if (!item) {
                        return;
                    }

                    this.entry = {
                        product: item.product,
                        colour: item.colour,
                        ctns: item.ctns,
                        pcs: item.pcs,
                        price: item.price,
                        total: this.calculatedTotal(item),
                    };
                    this.items.splice(index, 1);
                    this.formError = '';
                },

                removeItem(index) {
                    this.items.splice(index, 1);
                },

                resetForm() {
                    this.isEditMode = false;
                    this.editingId = null;
                    this.formAction = this.storeAction;
                    this.editIsActive = true;
                    this.items = [];
                    this.entry = {
                        product: '',
                        colour: '',
                        ctns: '',
                        pcs: '',
                        price: '',
                        total: '',
                    };
                    this.formError = '';
                },

                submitForm() {
                    if (this.isEditMode) {
                        if (!String(this.entry.product || '').trim()) {
                            this.formError = 'Product is required.';
                            return;
                        }

                        this.formError = '';

                        const editForm = document.getElementById('purchase-products-form');
                        if (editForm) {
                            editForm.requestSubmit ? editForm.requestSubmit() : editForm.submit();
                        }

                        return;
                    }

                    if (this.items.length === 0) {
                        this.formError = 'Add at least one product before saving.';
                        return;
                    }

                    const form = document.getElementById('purchase-products-form');
                    if (form) {
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                },

                editUrl(record) {
                    return '{{ url("purchase-products") }}/' + record.id + '/edit';
                },

                showUrl(record) {
                    return '{{ url("purchase-products") }}/' + record.id;
                },

                deleteUrl(record) {
                    return '{{ url("purchase-products") }}/' + record.id;
                },

                deleteRecord(record) {
                    this.deleteRecordTarget = record;
                    this.showDeleteModal = true;
                },

                closeDeleteModal() {
                    this.showDeleteModal = false;
                    this.deleteRecordTarget = null;
                },

                confirmDeleteRecord() {
                    if (!this.deleteRecordTarget) {
                        return;
                    }

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = this.deleteUrl(this.deleteRecordTarget);

                    const token = document.createElement('input');
                    token.type = 'hidden';
                    token.name = '_token';
                    token.value = '{{ csrf_token() }}';
                    form.appendChild(token);

                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';
                    form.appendChild(method);

                    document.body.appendChild(form);
                    form.submit();
                },

                formatQty(value) {
                    const number = Number(value || 0);
                    return Number.isFinite(number)
                        ? number.toLocaleString('en-US', { maximumFractionDigits: 2 })
                        : '0';
                },

                formatMoney(value) {
                    const number = Number(value || 0);
                    return Number.isFinite(number)
                        ? number.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                        : '0.00';
                },
            };
        }
    </script>
@endsection
