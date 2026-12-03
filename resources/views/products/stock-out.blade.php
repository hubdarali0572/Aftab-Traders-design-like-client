@extends('layout.master')

@section('title', 'Stock-OUT')

@section('content')
    @include('products.partials.styles')

    @php
        $availableStock = (float) $colour->qty_godown + (float) $colour->qty_shop;
        $formatQty = static fn ($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.') ?: '0';
        $pendingItems = old('qty') ? [['qty' => (float) old('qty')]] : [];
    @endphp

    <div x-data="{
             headerTab: 'main-menu',
             isMinimized: false,
             availableStock: @js($availableStock),
             entryQty: '',
             formError: '',
             items: @js($pendingItems),
             totalQty() {
                 return Number(this.items.reduce((total, item) => total + Number(item.qty), 0).toFixed(2));
             },
             formatQty(value) {
                 return Number(value || 0).toLocaleString('en-US', { maximumFractionDigits: 2 });
             },
             addItem() {
                 const qty = Number(this.entryQty);
                 if (!Number.isFinite(qty) || qty <= 0) {
                     this.formError = 'Enter a quantity greater than zero.';
                     return;
                 }
                 const normalizedQty = Number(qty.toFixed(2));
                 if (normalizedQty <= 0) {
                     this.formError = 'Quantity must be at least 0.01.';
                     return;
                 }
                 if (normalizedQty + this.totalQty() > this.availableStock) {
                     this.formError = 'The entered quantity is greater than the available stock.';
                     return;
                 }
                 this.items.push({ key: Date.now() + Math.random(), qty: normalizedQty });
                 this.entryQty = '';
                 this.formError = '';
             },
             editItem(index) {
                 this.entryQty = this.items[index].qty;
                 this.items.splice(index, 1);
                 this.formError = '';
             },
             removeItem(index) {
                 this.items.splice(index, 1);
             }
         }"
         @header-tab-changed.window="if ($event.detail !== 'main-menu') { window.location.href = '{{ route('products.index') }}'; }"
         x-show="headerTab === 'main-menu'"
         class="products-window-wrapper">

        <div class="aftab-products-dialog prd-dialog-wide">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Stock-OUT</span>
                </div>
                <div class="prd-title-controls">
                    <button type="button" @click="isMinimized = !isMinimized" class="prd-ctrl-btn" title="Minimize" aria-label="Minimize">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <a href="{{ route('products.detail', $product) }}" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
            </div>

            <div class="prd-dialog-body" x-show="!isMinimized">
                <h2 class="prd-main-heading">Stock-OUT Form</h2>
                @include('includes.messages')

                <div>
                    <form action="{{ route('products.stock-out.store', [$product, $colour]) }}"
                          method="POST"
                          autocomplete="off">
                        @csrf

                        <div class="prd-stockout-total-preview">
                            CTNs to deduct: <strong x-text="formatQty(totalQty())">0</strong>
                        </div>

                        <div class="prd-stockout-entry-strip">
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_qty">Quantity</label>
                                <input id="stock_out_qty"
                                       type="number"
                                       x-model="entryQty"
                                       min="0.01"
                                       :max="Math.max(0, availableStock - totalQty())"
                                       step="0.01"
                                       class="prd-input prd-input-number @error('qty') is-invalid @enderror"
                                       placeholder="0"
                                       @keydown.enter.prevent="addItem()">
                            </div>
                            <div class="prd-stockout-entry-field product">
                                <label for="stock_out_product">Product</label>
                                <input id="stock_out_product"
                                       type="text"
                                       value="{{ $product->name }}"
                                       class="prd-input prd-readonly"
                                       readonly>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_available">CTNs</label>
                                <input id="stock_out_available"
                                       type="text"
                                       value="{{ $formatQty($availableStock) }}"
                                       class="prd-input prd-readonly prd-input-number"
                                       readonly>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_pcs">PCS</label>
                                <input id="stock_out_pcs"
                                       type="text"
                                       value="{{ $product->pcs }}"
                                       class="prd-input prd-readonly prd-input-number"
                                       readonly>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_colour">Colour</label>
                                <input id="stock_out_colour"
                                       type="text"
                                       value="{{ $colour->colour }}"
                                       class="prd-input prd-readonly"
                                       readonly>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_reason">Reason</label>
                                <select id="stock_out_reason"
                                        name="reason"
                                        class="prd-select @error('reason') is-invalid @enderror"
                                        required>
                                    <option value="" disabled @selected(old('reason') === null)>Select reason</option>
                                    <option value="Sale" @selected(old('reason') === 'Sale')>Sale</option>
                                    <option value="Transfer" @selected(old('reason') === 'Transfer')>Transfer</option>
                                    <option value="Damage" @selected(old('reason') === 'Damage')>Damage</option>
                                    <option value="Return" @selected(old('reason') === 'Return')>Return</option>
                                </select>
                            </div>
                            <button type="button" class="prd-bevel-btn prd-stockout-add" @click="addItem()" title="Add quantity">
                                <i class="fa-solid fa-plus prd-icon-add"></i>
                                <span>Add</span>
                            </button>
                        </div>

                        @error('qty')
                            <span class="prd-field-error">{{ $message }}</span>
                        @enderror
                        @error('reason')
                            <span class="prd-field-error">{{ $message }}</span>
                        @enderror
                        <div class="prd-field-error" x-show="formError" x-text="formError"></div>
                        <input type="hidden" name="qty" :value="totalQty()">

                        <div class="prd-stockout-work-area">
                            <div class="prd-stockout-table-wrap">
                                <table class="prd-stock-history-table prd-stockout-pending-table">
                                    <thead>
                                        <tr>
                                            <th class="prd-center" style="width:56px;">Sr#</th>
                                            <th class="prd-right">Qty</th>
                                            <th>Product Name</th>
                                            <th>Colour</th>
                                            <th class="prd-center">Action</th>
                                            <th class="prd-center">Edit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="(item, index) in items" :key="item.key || index">
                                            <tr>
                                                <td class="prd-center" x-text="index + 1"></td>
                                                <td class="prd-right" x-text="formatQty(item.qty)"></td>
                                                <td>{{ $product->name }}</td>
                                                <td>{{ $colour->colour }}</td>
                                                <td class="prd-center">
                                                    <button type="button" class="prd-stockout-row-action remove" @click="removeItem(index)" title="Remove" aria-label="Remove item">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </td>
                                                <td class="prd-center">
                                                    <button type="button" class="prd-stockout-row-action" @click="editItem(index)" title="Edit" aria-label="Edit quantity">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="items.length === 0">
                                            <td colspan="6" class="prd-stock-history-empty">Add a quantity to begin the Stock-OUT transaction.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <aside class="prd-stockout-summary">
                                <p class="prd-stockout-total">Total CTNs: <span x-text="formatQty(totalQty())">0</span></p>
                                <div class="prd-stockout-summary-actions">
                                    <button type="submit" class="prd-bevel-btn" title="Save stock out" :disabled="items.length === 0">
                                        <i class="fa-solid fa-floppy-disk prd-icon-save"></i>
                                        <span>Save</span>
                                    </button>
                                    <a href="{{ route('products.stock-out.create', [$product, $colour]) }}" class="prd-bevel-btn" title="Refresh">
                                        <i class="fa-solid fa-rotate prd-icon-refresh"></i>
                                        <span>Refresh</span>
                                    </a>
                                    <a href="{{ route('products.detail', $product) }}" class="prd-bevel-btn" title="Exit">
                                        <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                                        <span>Exit</span>
                                    </a>
                                </div>
                            </aside>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection