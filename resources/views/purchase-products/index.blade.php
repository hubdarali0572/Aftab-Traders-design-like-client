@extends('layout.master')

@section('title', 'Purchase Products')

@section('content')
    @include('products.partials.styles')
    @include('purchase-products.partials.styles')

    @php
        $purchaseProductOptions = $productOptions->map(fn ($product) => [
            'id' => $product->id,
            'name' => $product->name,
            'colours' => $product->colours->map(fn ($colour) => ['id' => $colour->id, 'name' => $colour->colour])->values(),
        ])->values();
    @endphp

    @if (session()->has('purchase_print') || session('success') === 'Purchase Product Saved Successfully.' || (session('success') && preg_match('/^\d+ Purchase Products Saved Successfully\.$/', session('success'))))
        <script>
            (function () {
                // Clear cached Alpine/form state after a successful purchase save so
                // the freshly flashed print preview is never overwritten on restore.
                try {
                    sessionStorage.removeItem('definition_form_state:' + window.location.pathname);
                } catch (e) {}
            })();
        </script>
    @endif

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
                    <span class="text-[10px] font-normal text-slate-300">Date &amp; Time: {{ business_now()->format('d M Y, h:i A') }}</span>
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
                                <input type="hidden" name="colour" :value="entry.colour">
                                <input type="hidden" name="is_active" :value="editIsActive ? 1 : 0">
                            </div>
                        </template>

                        <div class="prd-stockout-total-preview" x-show="!isEditMode">
                            Items to save: <strong x-text="items.length">0</strong>
                        </div>

                        <div class="prd-stockout-entry-strip pp-stockout-entry-strip">
                            <div class="prd-stockout-entry-field product" style="position:relative;" @click.outside="productDropdownOpen = false; productHighlightIndex = -1">
                                <label for="pp_entry_product">Items Name</label>
                                <input id="pp_entry_product"
                                       type="text"
                                       x-model="entry.product"
                                       maxlength="255"
                                       class="prd-input"
                                       style="padding-right:24px;"
                                       placeholder="Search or select product"
                                       autocomplete="off"
                                       @focus="openProductDropdown()"
                                       @click="openProductDropdown()"
                                       @input="onPurchaseProductInput()"
                                       @keydown.arrow-down.prevent="moveProductHighlight(1)"
                                       @keydown.arrow-up.prevent="moveProductHighlight(-1)"
                                       @keydown.escape="productDropdownOpen = false; productHighlightIndex = -1"
                                       @keydown.enter.prevent="onProductEnterKey()">
                                <button type="button"
                                        class="absolute text-slate-500"
                                        style="border:0;background:transparent;right:7px;top:27px;padding:0 4px;line-height:1;"
                                        @click="toggleProductDropdown()"
                                        aria-label="Show product options">
                                    <i class="fas fa-chevron-down" style="font-size:10px;"></i>
                                </button>
                                <div x-show="productDropdownOpen" x-transition x-ref="productDropdownList"
                                     class="absolute z-30 w-full bg-white border border-slate-400 max-h-56 overflow-auto shadow"
                                     style="display:none;left:0;top:100%;">
                                    <template x-if="filteredPurchaseProducts.length === 0 && !entry.product.trim()">
                                        <div class="px-2 py-2 text-[18px] font-bold text-slate-500">No products have been added yet.</div>
                                    </template>
                                    <template x-if="filteredPurchaseProducts.length === 0 && entry.product.trim() && !canAddPurchaseProduct">
                                        <div class="px-2 py-2 text-[18px] font-bold text-slate-500">No matching product.</div>
                                    </template>
                                    <template x-for="(product, idx) in filteredPurchaseProducts" :key="product.id">
                                        <div :data-product-option-index="idx"
                                             class="px-2 py-2 text-[18px] font-bold text-left cursor-pointer hover:bg-amber-100"
                                             :class="productHighlightIndex === idx ? 'bg-amber-100 font-bold' : (isProductSelected(product) ? 'bg-amber-50 font-bold' : '')"
                                             @mouseenter="productHighlightIndex = idx"
                                             @mousedown.prevent="selectPurchaseProduct(product)"
                                             x-text="product.name"></div>
                                    </template>
                                    <template x-if="canAddPurchaseProduct">
                                        <div :data-product-option-index="filteredPurchaseProducts.length"
                                             class="px-2 py-2 text-[18px] font-bold text-left cursor-pointer text-blue-700 hover:bg-amber-100"
                                             :class="productHighlightIndex === filteredPurchaseProducts.length ? 'bg-amber-100 font-bold' : ''"
                                             @mouseenter="productHighlightIndex = filteredPurchaseProducts.length"
                                             @mousedown.prevent="useNewPurchaseProduct()">
                                            <i class="fa-solid fa-plus"></i>
                                            <span x-text="'Add new product: ' + entry.product.trim()"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="pp_entry_colour">Colour</label>
                                <template x-if="purchaseColourOptions.length > 0">
                                    <select id="pp_entry_colour"
                                            x-model="entry.colour"
                                            class="prd-input"
                                            @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
                                        <template x-if="isEditMode && entry.colour && !isCurrentColourAvailable">
                                            <option :value="entry.colour" x-text="entry.colour"></option>
                                        </template>
                                        <template x-for="colour in purchaseColourOptions" :key="colour.id">
                                            <option :value="colour.name" x-text="colour.name"></option>
                                        </template>
                                    </select>
                                </template>
                                <template x-if="purchaseColourOptions.length === 0">
                                    <input id="pp_entry_colour"
                                           type="text"
                                           x-model="entry.colour"
                                           maxlength="100"
                                           class="prd-input"
                                           placeholder="Enter colour"
                                           @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
                                </template>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="pp_entry_ctns">Cartons</label>
                                <input id="pp_entry_ctns"
                                       type="number"
                                       x-model="entry.ctns"
                                       min="0"
                                       step="1"
                                       class="prd-input prd-input-number"
                                       placeholder="0"
                                       @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="pp_entry_pcs">PCS</label>
                                <input id="pp_entry_pcs"
                                       type="number"
                                       x-model="entry.pcs"
                                       min="0"
                                       step="1"
                                       class="prd-input prd-input-number"
                                       placeholder="0"
                                       @keydown.enter.prevent="isEditMode ? submitForm() : addItem()">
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
                                            <th class="prd-right">Cartons</th>
                                            <th class="prd-right">PCS</th>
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
                                                    <span x-text="index + 1"></span>
                                                </td>
                                                <td x-text="item.product"></td>
                                                <td x-text="item.colour || '-'"></td>
                                                <td class="prd-right" x-text="formatQty(item.ctns)"></td>
                                                <td class="prd-right" x-text="formatQty(item.pcs)"></td>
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
                                <p class="prd-stockout-total" x-show="isEditMode">Record #<span x-text="editingId"></span></p>
                                <div class="prd-stockout-summary-actions">
                                    <button type="button" @click="submitForm()" class="prd-bevel-btn" :title="isEditMode ? 'Update product' : 'Save all products'" :disabled="saving || (!isEditMode && items.length === 0)">
                                        <i class="fa-solid fa-floppy-disk prd-icon-save"></i>
                                        <span x-text="saving ? 'Saving...' : (isEditMode ? 'Update' : 'Save')">Save</span>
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

                {{-- <h2 class="prd-main-heading" style="margin-top:14px;">Saved Purchase Products</h2>
                @include('purchase-products.partials.table') --}}
            </div>
        </div>

    {{-- Save Confirmation Modal --}}
    <template x-teleport="body">
        <div x-show="showConfirmSave" x-cloak
             class="pp-modal-overlay"
             @keydown.escape.window="showConfirmSave = false">
            <div class="pp-save-modal" @click.stop>
                <div class="pp-save-modal-head">
                    <span>Save Confirmation</span>
                    <button type="button" @click="showConfirmSave = false" class="pp-save-modal-close"><i class="fas fa-times"></i></button>
                </div>
                <div class="pp-save-modal-body">
                    <div class="pp-save-modal-msg">
                        <div class="pp-save-modal-icon"><i class="fas fa-check"></i></div>
                        <div class="pp-save-modal-text">Are you sure to Add Purchase Product ?</div>
                    </div>
                    <div class="pp-save-modal-actions">
                        <button type="button" @click="proceedAfterConfirm()" class="pp-save-btn">Yes</button>
                        <button type="button" @click="showConfirmSave = false" class="pp-save-btn pp-save-btn-no">No</button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- Password Confirmation Modal --}}
    <template x-teleport="body">
        <div x-show="showPasswordModal" x-cloak
             class="pp-modal-overlay"
             @keydown.escape.window="showPasswordModal = false">
            <div class="pp-pw-modal" @click.stop>
                <div class="pp-save-modal-head">
                    <div class="flex items-center gap-1.5">
                        <i class="fas fa-lock text-amber-400"></i>
                        <span>PurchasePreviewForm</span>
                    </div>
                    <button type="button" @click="showPasswordModal = false" class="pp-save-modal-close"><i class="fas fa-times"></i></button>
                </div>
                <div class="pp-pw-modal-body">
                    <div class="pp-pw-title">Password Confirmation</div>
                    <template x-if="passwordError">
                        <div class="pp-pw-error" x-text="passwordError"></div>
                    </template>
                    <div class="pp-pw-row">
                        <label class="pp-pw-label">Enter Password:</label>
                        <input type="password"
                               x-model="confirmPassword"
                               @keydown.enter.prevent="submitPasswordConfirmation()"
                               class="pp-pw-input"
                               autofocus>
                        <span class="text-red-600 font-bold text-sm">*</span>
                    </div>
                    <div class="pp-pw-actions">
                        <button type="button" @click="submitPasswordConfirmation()" :disabled="verifyingPassword" class="pp-save-btn pp-save-btn-wide">
                            <i class="fas fa-check text-emerald-600"></i>
                            <span x-text="verifyingPassword ? 'Checking...' : 'OK'"></span>
                        </button>
                        <button type="button" @click="showPasswordModal = false" class="pp-save-btn pp-save-btn-wide">
                            <i class="fas fa-times-circle text-red-600"></i>
                            <span>Exit</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- Purchase Print Preview Modal --}}
    <template x-teleport="body">
        <div x-show="showPrintPreview && printData" x-cloak
             class="pp-modal-overlay pp-print-overlay"
             @keydown.escape.window="showPrintPreview = false">
            <div class="pp-print-modal" @click.stop>
                <div class="no-print pp-print-head">
                    <span>Purchase Products Print Preview</span>
                    <button type="button" @click="showPrintPreview = false" class="pp-save-modal-close"><i class="fas fa-times"></i></button>
                </div>
                <div id="purchase-print-sheet" class="p-4 bg-white text-slate-900 font-sans">
                    <div class="border border-slate-500 p-4">
                        <div class="flex items-start justify-between gap-6 mb-3">
                            <div class="w-1/2">
                                <div class="bg-[#0b3d75] text-white text-center py-2 px-4 text-2xl font-extrabold tracking-wide">AFTAB TRADERS</div>
                                <div class="text-center mt-0.5 text-[24px] leading-none font-black tracking-[0.24em] text-white select-none" style="-webkit-text-stroke: 1.5px #1e293b; transform: scaleX(1.08);">
                                    POWER<sup class="text-[10px] font-bold tracking-normal" style="-webkit-text-stroke: 0px #1e293b;">Ar</sup>
                                </div>
                                <div class="mt-1 text-center text-[11px] font-bold text-slate-700 uppercase">Stock Receiving Voucher</div>
                            </div>

                            <div class="w-1/2">
                                <div class="bg-[#0b3d75] text-white text-center py-1 px-3 text-sm font-bold mb-1.5">Purchase Products Entry</div>
                                <table class="w-full text-[12px]">
                                    <tr>
                                        <td class="font-bold w-28 py-0.5">Date &amp; Time:</td>
                                        <td x-text="printData ? (printData.saved_at || '-') : '-'"></td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold py-0.5">Entered By:</td>
                                        <td class="uppercase" x-text="printData ? (printData.saved_by || '-') : '-'"></td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold py-0.5">Total Items:</td>
                                        <td x-text="(printData?.items || []).length"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <table class="w-full border-collapse text-[12px] mb-3">
                            <thead>
                                <tr class="bg-[#0b3d75] text-white">
                                    <th class="border border-[#0b3d75] px-2 py-1 text-center" style="width:42px">Sr#</th>
                                    <th class="border border-[#0b3d75] px-2 py-1 text-left">Product Name</th>
                                    <th class="border border-[#0b3d75] px-2 py-1 text-left" style="width:130px">Colour</th>
                                    <th class="border border-[#0b3d75] px-2 py-1 text-center" style="width:110px">Location</th>
                                    <th class="border border-[#0b3d75] px-2 py-1 text-center" style="width:60px">Unit</th>
                                    <th class="border border-[#0b3d75] px-2 py-1 text-right" style="width:100px">Previous Qty</th>
                                    <th class="border border-[#0b3d75] px-2 py-1 text-right" style="width:85px">Add Qty</th>
                                    <th class="border border-[#0b3d75] px-2 py-1 text-right" style="width:95px">Total Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(line, index) in (printData?.items || [])" :key="index">
                                    <tr class="border-b border-slate-300">
                                        <td class="border-x border-slate-300 px-2 py-1 text-center font-bold" x-text="index + 1"></td>
                                        <td class="border-x border-slate-300 px-2 py-1" x-text="line.product || '-'"></td>
                                        <td class="border-x border-slate-300 px-2 py-1" x-text="line.colour || '-'"></td>
                                        <td class="border-x border-slate-300 px-2 py-1 text-center font-semibold"
                                            x-text="line.location === 'Godown' ? 'Godown (Cartons)' : (line.location === 'Shop' ? 'Shop (PCS)' : (line.location || '-'))"></td>
                                        <td class="border-x border-slate-300 px-2 py-1 text-center font-semibold"
                                            x-text="line.location === 'Godown' ? 'Cartons' : (line.location === 'Shop' ? 'PCS' : '-')"></td>
                                        <td class="border-x border-slate-300 px-2 py-1 text-right"
                                            x-text="line.location === 'Godown' ? formatQty(line.previous_qty) + ' Cartons' : (line.location === 'Shop' ? formatQty(line.previous_qty) + ' PCS' : '-')"></td>
                                        <td class="border-x border-slate-300 px-2 py-1 text-right font-semibold"
                                            x-text="line.location === 'Godown' ? formatQty(line.add_qty) + ' Cartons' : (line.location === 'Shop' ? formatQty(line.add_qty) + ' PCS' : '0')"></td>
                                        <td class="border-x border-slate-300 px-2 py-1 text-right font-bold"
                                            x-text="line.location === 'Godown' ? formatQty(line.total_qty) + ' Cartons' : (line.location === 'Shop' ? formatQty(line.total_qty) + ' PCS' : '-')"></td>
                                    </tr>
                                </template>
                                <tr x-show="!(printData?.items || []).length">
                                    <td colspan="8" class="border border-slate-300 px-2 py-3 text-center text-slate-500">No items.</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="flex items-end justify-between gap-6 text-[12px] mt-4">
                            <div class="space-y-0.5 text-slate-700">
                                <div class="font-bold text-slate-900">AFTAB TRADERS</div>
                                <div>Purchase stock entry record</div>
                                <div class="text-[11px]">Godown stock shown in <strong>Cartons</strong>, Shop stock shown in <strong>PCS</strong>.</div>
                            </div>
                            <div class="text-right">
                                <div class="mb-1 text-[11px] text-slate-700">
                                    Total Added (Godown / Cartons):
                                    <span class="font-bold text-slate-900" x-text="formatQty((printData?.items || []).filter(l => l.location === 'Godown').reduce((sum, l) => sum + Number(l.add_qty || 0), 0))"></span>
                                </div>
                                <div class="mb-8 text-[11px] text-slate-700">
                                    Total Added (Shop / PCS):
                                    <span class="font-bold text-slate-900" x-text="formatQty((printData?.items || []).filter(l => l.location === 'Shop').reduce((sum, l) => sum + Number(l.add_qty || 0), 0))"></span>
                                </div>
                                <div class="w-44 border-t border-slate-800 text-center text-[11px] font-bold pt-1">Authorized Signature</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="no-print pp-print-actions">
                    <button type="button" @click="window.print()" class="pp-save-btn pp-save-btn-wide">
                        <i class="fas fa-print"></i>
                        <span>Print</span>
                    </button>
                    <button type="button" @click="showPrintPreview = false; printData = null;" class="pp-save-btn pp-save-btn-wide">
                        <i class="fas fa-times-circle text-red-600"></i>
                        <span>Close</span>
                    </button>
                </div>
            </div>
        </div>
    </template>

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
                            <span class="pp-detail-label">Cartons:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? formatQty(detailRecord.ctns) : '-'"></span>
                        </div>
                        <div class="pp-detail-item">
                            <span class="pp-detail-label">PCS:</span>
                            <span class="pp-detail-value" x-text="detailRecord ? formatQty(detailRecord.pcs) : '-'"></span>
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
                productOptions: @json($purchaseProductOptions),
                productDropdownOpen: false,
                productHighlightIndex: -1,
                searchTerm: '',
                currentPage: 1,
                pageSize: 10,
                items: [],
                nextKey: 1,
                formError: '',
                storeAction: '{{ route('purchase-products.store') }}',
                formAction: '{{ route('purchase-products.store') }}',
                verifyPasswordUrl: '{{ route('purchase-products.verify-password') }}',
                csrfToken: '{{ csrf_token() }}',
                isEditMode: false,
                editingId: null,
                editIsActive: true,
                showDetail: false,
                detailRecord: null,
                showDeleteModal: false,
                deleteRecordTarget: null,
                showConfirmSave: false,
                showPasswordModal: false,
                confirmPassword: '',
                passwordError: '',
                verifyingPassword: false,
                saving: false,
                showPrintPreview: {{ session()->has('purchase_print') ? 'true' : 'false' }},
                printData: @json(session('purchase_print')),
                entry: {
                    product: '',
                    colour: '',
                    ctns: '',
                    pcs: '',
                },

                init() {
                    if (hasOldItems) {
                        this.items = oldItems.map(item => ({
                            key: this.nextKey++,
                            product: item.product ?? '',
                            colour: item.colour ?? '',
                            ctns: item.ctns ?? '',
                            pcs: item.pcs ?? '',
                        }));
                    }

                    if (this.printData && typeof this.printData === 'object') {
                        this.showPrintPreview = true;
                    }
                },

                get filteredRecords() {
                    const query = this.searchTerm.trim().toLowerCase();

                    return this.records.filter(record =>
                        String(record.product || '').toLowerCase().includes(query)
                        || String(record.colour || '').toLowerCase().includes(query)
                    );
                },

                get filteredPurchaseProducts() {
                    const selected = this.selectedPurchaseProduct;
                    const rawTerm = String(this.entry.product || '').trim().toLocaleLowerCase();
                    // Keep the selected product name visible in the input. While it is
                    // showing that name, list all available products instead of filtering by it.
                    const term = (selected && rawTerm === String(selected.name || '').trim().toLocaleLowerCase())
                        ? ''
                        : rawTerm;

                    return term
                        ? this.productOptions.filter(product => String(product.name || '').toLocaleLowerCase().includes(term))
                        : this.productOptions;
                },

                get totalProductOptionCount() {
                    return this.filteredPurchaseProducts.length + (this.canAddPurchaseProduct ? 1 : 0);
                },

                isProductSelected(product) {
                    const name = String(this.entry.product || '').trim().toLocaleLowerCase();
                    return name !== '' && String(product.name || '').trim().toLocaleLowerCase() === name;
                },

                openProductDropdown() {
                    this.productDropdownOpen = true;
                    const list = this.filteredPurchaseProducts;
                    const selectedIdx = list.findIndex(product => this.isProductSelected(product));
                    if (selectedIdx >= 0) {
                        this.productHighlightIndex = selectedIdx;
                    } else if (this.totalProductOptionCount > 0) {
                        this.productHighlightIndex = 0;
                    } else {
                        this.productHighlightIndex = -1;
                    }
                    this.$nextTick(() => this.scrollHighlightedProductIntoView());
                },

                toggleProductDropdown() {
                    if (this.productDropdownOpen) {
                        this.productDropdownOpen = false;
                        this.productHighlightIndex = -1;
                    } else {
                        this.openProductDropdown();
                        this.$nextTick(() => {
                            const input = document.getElementById('pp_entry_product');
                            if (input) input.focus();
                        });
                    }
                },

                moveProductHighlight(direction) {
                    if (!this.productDropdownOpen) {
                        this.openProductDropdown();
                        return;
                    }
                    const total = this.totalProductOptionCount;
                    if (total === 0) {
                        this.productHighlightIndex = -1;
                        return;
                    }
                    let next = this.productHighlightIndex + direction;
                    if (next < 0) next = total - 1;
                    if (next >= total) next = 0;
                    this.productHighlightIndex = next;
                    this.$nextTick(() => this.scrollHighlightedProductIntoView());
                },

                scrollHighlightedProductIntoView() {
                    const container = this.$refs.productDropdownList;
                    if (!container || this.productHighlightIndex < 0) {
                        return;
                    }
                    const option = container.querySelector('[data-product-option-index="' + this.productHighlightIndex + '"]');
                    if (option && typeof option.scrollIntoView === 'function') {
                        option.scrollIntoView({ block: 'nearest' });
                    }
                },

                onProductEnterKey() {
                    if (this.productDropdownOpen && this.productHighlightIndex >= 0) {
                        const list = this.filteredPurchaseProducts;
                        if (this.productHighlightIndex < list.length) {
                            this.selectPurchaseProduct(list[this.productHighlightIndex]);
                            return;
                        }
                        if (this.canAddPurchaseProduct && this.productHighlightIndex === list.length) {
                            this.useNewPurchaseProduct();
                            return;
                        }
                    }
                    this.isEditMode ? this.submitForm() : this.addItem();
                },

                get selectedPurchaseProduct() {
                    const name = String(this.entry.product || '').trim().toLocaleLowerCase();
                    return name ? this.productOptions.find(product =>
                        String(product.name || '').trim().toLocaleLowerCase() === name
                    ) || null : null;
                },

                get purchaseColourOptions() {
                    return this.selectedPurchaseProduct ? this.selectedPurchaseProduct.colours : [];
                },

                get isCurrentColourAvailable() {
                    const colour = String(this.entry.colour || '').trim().toLocaleLowerCase();
                    return this.purchaseColourOptions.some(option =>
                        String(option.name || '').trim().toLocaleLowerCase() === colour
                    );
                },

                get canAddPurchaseProduct() {
                    const name = String(this.entry.product || '').trim();
                    return name !== '' && !this.productOptions.some(product =>
                        String(product.name || '').trim().toLocaleLowerCase() === name.toLocaleLowerCase()
                    );
                },

                selectPurchaseProduct(product) {
                    const currentColour = String(this.entry.colour || '').trim().toLocaleLowerCase();
                    const colourBelongsToProduct = product.colours.some(colour =>
                        String(colour.name || '').trim().toLocaleLowerCase() === currentColour
                    );
                    if (!colourBelongsToProduct) {
                        this.entry.colour = product.colours.length ? product.colours[0].name : '';
                    }
                    this.entry.product = product.name;
                    this.productDropdownOpen = false;
                    this.productHighlightIndex = -1;
                },

                useNewPurchaseProduct() {
                    this.entry.product = String(this.entry.product || '').trim();
                    this.entry.colour = '';
                    this.productDropdownOpen = false;
                    this.productHighlightIndex = -1;
                },

                onPurchaseProductInput() {
                    this.entry.colour = this.purchaseColourOptions.length ? this.purchaseColourOptions[0].name : '';
                    this.productDropdownOpen = true;
                    this.productHighlightIndex = this.totalProductOptionCount > 0 ? 0 : -1;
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
                    window.location.href = '{{ route("dashboard.index", ["parent" => "definitions"]) }}';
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

                    const formattedDate = new Intl.DateTimeFormat('en-GB', {
                        timeZone: 'Asia/Karachi', day: '2-digit', month: 'long', year: 'numeric'
                    }).format(date).replace(/ /g, '-');
                    const formattedTime = new Intl.DateTimeFormat('en-US', {
                        timeZone: 'Asia/Karachi', hour: '2-digit', minute: '2-digit', hour12: true
                    }).format(date);
                    return formattedDate + ' ' + formattedTime;
                },

                normalizeInteger(value) {
                    const number = Number(value);
                    return Number.isFinite(number) ? Math.max(0, Math.round(number)) : 0;
                },
                addItem() {
                    const enteredProduct = String(this.entry.product || '').trim();
                    const existingProduct = this.productOptions.find(product =>
                        String(product.name || '').trim().toLocaleLowerCase() === enteredProduct.toLocaleLowerCase()
                    );
                    const product = existingProduct ? existingProduct.name : enteredProduct;

                    if (!product) {
                        this.formError = 'Product name is required.';
                        return;
                    }

                    if (!String(this.entry.colour || '').trim()) {
                        this.formError = 'Colour is required.';
                        return;
                    }

                    const numericFields = [
                        ['ctns', 'Cartons'],
                        ['pcs', 'PCS'],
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

                    this.items.push({
                        key: this.nextKey++,
                        product: product,
                        colour: String(this.entry.colour || '').trim(),
                        ctns,
                        pcs,
                    });

                    this.entry = {
                        product: product,
                        colour: this.entry.colour,
                        ctns: '',
                        pcs: '',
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
                    this.productDropdownOpen = false;
                    this.productHighlightIndex = -1;
                    this.entry = {
                        product: '',
                        colour: '',
                        ctns: '',
                        pcs: '',
                    };
                    this.formError = '';
                },

                confirmSave() {
                    if (this.isEditMode) {
                        this.submitFormDirect();
                        return;
                    }
                    if (this.items.length === 0) {
                        this.formError = 'Add at least one product before saving.';
                        return;
                    }
                    this.formError = '';
                    this.showConfirmSave = true;
                },

                proceedAfterConfirm() {
                    this.showConfirmSave = false;
                    this.confirmPassword = '';
                    this.passwordError = '';
                    this.showPasswordModal = true;
                },

                async submitPasswordConfirmation() {
                    if (!this.confirmPassword) {
                        this.passwordError = 'Please enter your password.';
                        return;
                    }
                    this.verifyingPassword = true;
                    this.passwordError = '';
                    try {
                        const res = await fetch(this.verifyPasswordUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken
                            },
                            body: JSON.stringify({ password: this.confirmPassword })
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.passwordError = data.message || 'Invalid password.';
                            return;
                        }
                        this.showPasswordModal = false;
                        this.submitFormDirect();
                    } catch (e) {
                        this.passwordError = 'Network error while verifying password.';
                    } finally {
                        this.verifyingPassword = false;
                    }
                },

                submitFormDirect() {
                    if (this.isEditMode) {
                        if (!String(this.entry.product || '').trim()) {
                            this.formError = 'Product is required.';
                            return;
                        }
                        this.formError = '';
                        const editForm = document.getElementById('purchase-products-form');
                        if (editForm) {
                            this.saving = true;
                            editForm.requestSubmit ? editForm.requestSubmit() : editForm.submit();
                        }
                        return;
                    }

                    if (this.items.length === 0) {
                        this.formError = 'Add at least one product before saving.';
                        return;
                    }
                    this.formError = '';
                    const form = document.getElementById('purchase-products-form');
                    if (form) {
                        this.saving = true;
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                },

                submitForm() {
                    this.confirmSave();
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

            };
        }
    </script>
@endsection
