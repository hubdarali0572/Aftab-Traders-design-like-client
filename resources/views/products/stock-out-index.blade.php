@extends('layout.master')

@section('title', 'Stock-OUT')

@section('content')
    @include('products.partials.styles')

    @php
        $formatQty = static fn ($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.') ?: '0';
        $initialProduct = $productOptions[0] ?? null;
        $oldItems = old('items', []);
        $pendingItems = is_array($oldItems) ? array_values($oldItems) : [];
    @endphp

    <div x-data="{
             headerTab: 'main-menu',
             isMinimized: false,
             historyMode: @js(in_array(request()->query('type'), ['in', 'out'], true) ? request()->query('type') : 'all'),
             historyFilter: @js(in_array(request()->query('type'), ['in', 'out'], true) ? request()->query('type') : 'all'),
             historySearch: '',
             historySelectedPair: null,
             historySuggestionsOpen: false,
             historyFilters: @js($historyFilters),
             historySuggestions: @js($historySuggestions),
             historyProductOptions: @js($historyProducts->map(fn ($p) => ['id' => $p->id, 'name' => $p->name])->values()),
             historySelectedProductId: @js($filters['product_id'] ?? ''),
             historyProductSearch: @js(optional($historyProducts->firstWhere('id', $filters['product_id'] ?? null))->name ?? ''),
             historyProductDropdownOpen: false,
             historyProductHighlightIndex: -1,
             productOptions: @js($productOptions),
             selectedProductId: @js(old('product_id', $initialProduct['id'] ?? null)),
             selectedColourId: @js(old('product_colour_id', $initialProduct['colours'][0]['id'] ?? null)),
             productSearch: @js($initialProduct ? ($initialProduct['name'] ?? '') . (!empty($initialProduct['pcs']) ? ' -[' . $initialProduct['pcs'] . ']' : '') : ''),
             productDropdownOpen: false,
             productHighlightIndex: -1,
             entryQty: '',
             formError: '',
             items: @js($pendingItems),
             currentProduct() {
                 return this.productOptions.find(product => Number(product.id) === Number(this.selectedProductId));
             },
             currentColour() {
                 const product = this.currentProduct();
                 return product ? product.colours.find(colour => Number(colour.id) === Number(this.selectedColourId)) : null;
             },
             findColour(colourId) {
                 for (const product of this.productOptions) {
                     const colour = product.colours.find(item => Number(item.id) === Number(colourId));
                     if (colour) return { product, colour };
                 }
                 return null;
             },
             get filteredProductOptions() {
                 const selected = this.currentProduct();
                 const selectedLabel = selected ? String(selected.name + (selected.pcs ? ' -[' + selected.pcs + ']' : '')).trim().toLowerCase() : '';
                 const term = String(this.productSearch || '').trim().toLowerCase();
                 if (!term || (selected && term === selectedLabel)) return this.productOptions;
                 return this.productOptions.filter(product => String(product.name || '').toLowerCase().includes(term));
             },
             selectProduct(product) {
                 this.selectedProductId = product ? product.id : null;
                 this.productSearch = product ? (product.name + (product.pcs ? ' -[' + product.pcs + ']' : '')) : '';
                 this.productDropdownOpen = false;
                 this.productHighlightIndex = -1;
                 this.changeProduct();
             },
             openProductDropdown() {
                 if (this.productOptions.length === 0) return;
                 this.productDropdownOpen = true;
                 const list = this.filteredProductOptions;
                 const selectedIdx = list.findIndex(product => Number(product.id) === Number(this.selectedProductId));
                 this.productHighlightIndex = selectedIdx >= 0 ? selectedIdx : (list.length > 0 ? 0 : -1);
                 this.$nextTick(() => this.scrollHighlightedProductIntoView());
             },
             toggleProductDropdown() {
                 if (this.productOptions.length === 0) return;
                 if (this.productDropdownOpen) {
                     this.productDropdownOpen = false;
                     this.productHighlightIndex = -1;
                 } else {
                     this.openProductDropdown();
                     this.$nextTick(() => {
                         const input = document.getElementById('stock_out_product');
                         if (input) input.focus();
                     });
                 }
             },
             moveProductHighlight(direction) {
                 if (this.productOptions.length === 0) return;
                 if (!this.productDropdownOpen) {
                     this.openProductDropdown();
                     return;
                 }
                 const total = this.filteredProductOptions.length;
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
                 const container = this.$refs.stockOutProductDropdownList;
                 if (!container || this.productHighlightIndex < 0) return;
                 const option = container.querySelector('[data-product-option-index=\'' + this.productHighlightIndex + '\']');
                 if (option && typeof option.scrollIntoView === 'function') {
                     option.scrollIntoView({ block: 'nearest' });
                 }
             },
             onProductEnterKey() {
                 if (this.productDropdownOpen && this.productHighlightIndex >= 0) {
                     const product = this.filteredProductOptions[this.productHighlightIndex];
                     if (product) {
                         this.selectProduct(product);
                         return;
                     }
                 }
                 this.addItem();
             },
             onProductSearchInput() {
                 this.productDropdownOpen = true;
                 const term = String(this.productSearch || '').trim().toLowerCase();
                 const selected = this.currentProduct();
                 const selectedName = String(selected ? (selected.name + (selected.pcs ? ' -[' + selected.pcs + ']' : '')) : '').trim().toLowerCase();
                 if (!term) {
                     this.selectedProductId = null;
                     this.selectedColourId = null;
                     this.changeProduct();
                 } else if (this.selectedProductId && term !== selectedName) {
                     this.selectedProductId = null;
                     this.selectedColourId = null;
                     this.changeProduct();
                 }
                 this.productHighlightIndex = this.filteredProductOptions.length > 0 ? 0 : -1;
             },
             itemProductName(item) {
                 const match = this.findColour(item.product_colour_id);
                 return match ? match.product.name + (match.product.pcs ? ' -[' + match.product.pcs + ']' : '') : '-';
             },
             itemColourName(item) {
                 const match = this.findColour(item.product_colour_id);
                 return match ? match.colour.name : '-';
             },
             quantityForColour(colourId) {
                 return this.items
                     .filter(item => Number(item.product_colour_id) === Number(colourId))
                     .reduce((total, item) => total + Number(item.qty), 0);
             },
             totalQty() {
                 return Number(this.items.reduce((total, item) => total + Number(item.qty), 0).toFixed(2));
             },
             formatQty(value) {
                 return Number(value || 0).toLocaleString('en-US', { maximumFractionDigits: 2 });
             },
             normalizeHistoryText(value) {
                 return String(value || '').trim().toLocaleLowerCase().replace(/\s+/g, ' ');
             },
             matchesHistory(productName, colour, type) {
                 const search = this.normalizeHistoryText(this.historySearch);
                 const pairMatches = !this.historySelectedPair
                     || (productName === this.historySelectedPair.productName && colour === this.historySelectedPair.colour);
                 const searchMatches = !search || this.normalizeHistoryText(`${productName} ${colour}`).includes(search);
                 const typeMatches = this.historyFilter === 'all' || type === this.historyFilter;
                 return pairMatches && searchMatches && typeMatches;
             },
             filteredHistorySuggestions() {
                 const search = this.normalizeHistoryText(this.historySearch);
                 return this.historySuggestions.filter(option => {
                     const label = this.normalizeHistoryText(`${option.productName} ${option.colour}`);
                     const searchMatches = !search || label.includes(search);
                     const typeMatches = this.historyFilter === 'all' || this.historyFilters.some(entry =>
                         entry.productName === option.productName
                         && entry.colour === option.colour
                         && entry.type === this.historyFilter
                     );
                     return searchMatches && typeMatches;
                 });
             },
             filteredHistoryRecords() {
                 return this.historyFilters.filter(entry => this.matchesHistory(entry.productName, entry.colour, entry.type));
             },
             historyRecordCount() {
                 return this.filteredHistoryRecords().length;
             },
             historyRecordSummary() {
                 const groups = new Map();
                 this.filteredHistoryRecords().forEach(entry => {
                     const key = `${entry.productName}\u0000${entry.colour}\u0000${entry.unit}`;
                     const group = groups.get(key) || {
                         label: `${entry.productName} ${entry.colour}`.trim(),
                         unit: entry.unit,
                         quantity: 0,
                     };
                     group.quantity += Number(entry.qty || 0);
                     groups.set(key, group);
                 });
                 return Array.from(groups.values())
                     .map(group => {
                         const quantity = Number(group.quantity.toFixed(2)).toLocaleString('en-US', { maximumFractionDigits: 2 });
                         return `${group.label} â€” Total Qty: ${quantity} ${group.unit}`;
                     })
                     .join(' | ');
             },
             selectHistorySuggestion(option) {
                 this.historySelectedPair = {
                     productName: option.productName,
                     colour: option.colour,
                 };
                 this.historySearch = `${option.productName} ${option.colour}`.trim();
                 this.historySuggestionsOpen = false;
             },
             get filteredHistoryProducts() {
                 const selected = this.historyProductOptions.find(p => String(p.id) === String(this.historySelectedProductId));
                 const selectedName = selected ? String(selected.name || '').trim().toLowerCase() : '';
                 const term = String(this.historyProductSearch || '').trim().toLowerCase();
                 if (!term || (selected && term === selectedName)) return this.historyProductOptions;
                 return this.historyProductOptions.filter(product => String(product.name || '').toLowerCase().includes(term));
             },
             openHistoryProductDropdown() {
                 this.historyProductDropdownOpen = true;
                 const list = this.filteredHistoryProducts;
                 const selectedIdx = list.findIndex(p => String(p.id) === String(this.historySelectedProductId));
                 this.historyProductHighlightIndex = selectedIdx >= 0 ? selectedIdx : (list.length > 0 ? 0 : -1);
                 this.$nextTick(() => this.scrollHighlightedHistoryProductIntoView());
             },
             toggleHistoryProductDropdown() {
                 if (this.historyProductDropdownOpen) {
                     this.historyProductDropdownOpen = false;
                     this.historyProductHighlightIndex = -1;
                 } else {
                     this.openHistoryProductDropdown();
                     this.$nextTick(() => {
                         const input = document.getElementById('stock_history_product');
                         if (input) input.focus();
                     });
                 }
             },
             moveHistoryProductHighlight(direction) {
                 if (!this.historyProductDropdownOpen) {
                     this.openHistoryProductDropdown();
                     return;
                 }
                 const total = this.filteredHistoryProducts.length;
                 if (total === 0) {
                     this.historyProductHighlightIndex = -1;
                     return;
                 }
                 let next = this.historyProductHighlightIndex + direction;
                 if (next < 0) next = total - 1;
                 if (next >= total) next = 0;
                 this.historyProductHighlightIndex = next;
                 this.$nextTick(() => this.scrollHighlightedHistoryProductIntoView());
             },
             scrollHighlightedHistoryProductIntoView() {
                 const container = this.$refs.stockHistoryProductDropdownList;
                 if (!container || this.historyProductHighlightIndex < 0) return;
                 const option = container.querySelector('[data-history-product-option-index=\'' + this.historyProductHighlightIndex + '\']');
                 if (option && typeof option.scrollIntoView === 'function') {
                     option.scrollIntoView({ block: 'nearest' });
                 }
             },
             onHistoryProductEnterKey() {
                 if (this.historyProductDropdownOpen && this.historyProductHighlightIndex >= 0) {
                     const product = this.filteredHistoryProducts[this.historyProductHighlightIndex];
                     if (product) {
                         this.selectHistoryProduct(product);
                     }
                 }
             },
             selectHistoryProduct(product) {
                 this.historySelectedProductId = product ? String(product.id) : '';
                 this.historyProductSearch = product ? (product.name || '') : '';
                 this.historyProductDropdownOpen = false;
                 this.historyProductHighlightIndex = -1;
             },
             onHistoryProductSearchInput() {
                 this.historyProductDropdownOpen = true;
                 const term = String(this.historyProductSearch || '').trim().toLowerCase();
                 const selected = this.historyProductOptions.find(p => String(p.id) === String(this.historySelectedProductId));
                 const selectedName = String(selected ? (selected.name || '') : '').trim().toLowerCase();
                 if (!term) {
                     this.historySelectedProductId = '';
                 } else if (this.historySelectedProductId && term !== selectedName) {
                     this.historySelectedProductId = '';
                 }
                 this.historyProductHighlightIndex = this.filteredHistoryProducts.length > 0 ? 0 : -1;
             },
             changeProduct() {
                 const product = this.currentProduct();
                 this.selectedColourId = product && product.colours.length ? product.colours[0].id : null;
                 this.entryQty = '';
                 this.formError = '';
             },
             addItem() {
                 const colour = this.currentColour();
                 const qty = Number(this.entryQty);
                 if (!colour) {
                     this.formError = 'Select a product and colour with available stock.';
                     return;
                 }
                 if (!Number.isFinite(qty) || qty <= 0) {
                     this.formError = 'Enter a quantity greater than zero.';
                     return;
                 }
                 const normalizedQty = Number(qty.toFixed(2));
                 if (normalizedQty <= 0) {
                     this.formError = 'Quantity must be at least 0.01.';
                     return;
                 }
                 if (normalizedQty + this.quantityForColour(colour.id) > colour.available) {
                     this.formError = 'The entered quantity is greater than the available stock.';
                     return;
                 }
                 const existing = this.items.find(item => Number(item.product_colour_id) === Number(colour.id));
                 if (existing) {
                     existing.qty = Number((Number(existing.qty) + normalizedQty).toFixed(2));
                 } else {
                     this.items.push({ key: Date.now() + Math.random(), product_colour_id: colour.id, qty: normalizedQty });
                 }
                 this.entryQty = '';
                 this.formError = '';
             },
             editItem(index) {
                 const item = this.items[index];
                 const match = this.findColour(item.product_colour_id);
                 if (match) {
                     this.selectedProductId = match.product.id;
                     this.selectedColourId = match.colour.id;
                     this.entryQty = item.qty;
                 }
                 this.items.splice(index, 1);
                 this.formError = '';
             },
             removeItem(index) {
                 this.items.splice(index, 1);
             }
         }"
         @header-tab-changed.window="headerTab = $event.detail"
         x-show="headerTab === 'main-menu'"
         class="products-window-wrapper">

        <div class="aftab-products-dialog prd-dialog-wide" style="overflow: visible;">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Stock-OUT</span>
                </div>
                <div class="prd-title-controls">
                    <button type="button" @click="isMinimized = !isMinimized" class="prd-ctrl-btn" title="Minimize" aria-label="Minimize">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <a href="{{ route('products.index') }}" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
            </div>

            <div class="prd-dialog-body" x-show="!isMinimized">
                 @include('includes.messages')

                @if ($activeTab === 'form')
                <div>
                    <form action="{{ route('stock-out.store') }}" method="POST" autocomplete="off">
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
                                       :max="currentColour() ? Math.max(0, currentColour().available - quantityForColour(currentColour().id)) : 0"
                                       step="0.01"
                                       class="prd-input prd-input-number"
                                       placeholder="0"
                                       @keydown.enter.prevent="addItem()">
                            </div>
                            <div class="prd-stockout-entry-field product" style="position:relative;" @click.outside="productDropdownOpen=false; productHighlightIndex=-1">
                                <label for="stock_out_product">Product</label>
                                <input id="stock_out_product"
                                       type="text"
                                       class="prd-select"
                                       style="padding-right:26px;"
                                       x-model="productSearch"
                                       @focus="openProductDropdown()"
                                       @click="openProductDropdown()"
                                       @input="onProductSearchInput()"
                                       @keydown.arrow-down.prevent="moveProductHighlight(1)"
                                       @keydown.arrow-up.prevent="moveProductHighlight(-1)"
                                       @keydown.enter.prevent="onProductEnterKey()"
                                       @keydown.escape="productDropdownOpen=false; productHighlightIndex=-1"
                                       placeholder="Search or select product"
                                       autocomplete="off"
                                       :disabled="productOptions.length === 0">
                                <button type="button"
                                        class="absolute text-slate-500"
                                        style="border:0;background:transparent;right:6px;top:50%;transform:translateY(-50%);padding:0 4px;line-height:1;"
                                        @click="toggleProductDropdown()"
                                        aria-label="Toggle product list">
                                    <i class="fas fa-chevron-down" style="font-size:10px;"></i>
                                </button>
                                <div x-show="productDropdownOpen && productOptions.length > 0"
                                     x-transition
                                     x-ref="stockOutProductDropdownList"
                                     class="absolute z-40 w-full bg-white border border-slate-400 max-h-56 overflow-y-auto overscroll-contain shadow"
                                     style="display:none; left:0; top:100%; scrollbar-width:thin;">
                                    <template x-if="filteredProductOptions.length===0">
                                        <div class="px-2 py-2 text-[12px] text-slate-500">No matching product.</div>
                                    </template>
                                    <template x-for="(product, idx) in filteredProductOptions" :key="product.id">
                                        <div :data-product-option-index="idx"
                                             class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                                             :class="productHighlightIndex === idx ? 'bg-amber-100 font-semibold' : (Number(selectedProductId) === Number(product.id) ? 'bg-amber-50 font-semibold' : '')"
                                             @mouseenter="productHighlightIndex = idx"
                                             @mousedown.prevent="selectProduct(product)"
                                             x-text="product.name + (product.pcs ? ' -[' + product.pcs + ']' : '')"></div>
                                    </template>
                                </div>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_ctns">CTNs</label>
                                <input id="stock_out_ctns"
                                       type="text"
                                       :value="currentColour() ? formatQty(currentColour().available) : '0'"
                                       class="prd-input prd-readonly prd-input-number"
                                       readonly>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_pcs">PCS</label>
                                <input id="stock_out_pcs"
                                       type="text"
                                       :value="currentProduct() ? currentProduct().pcs : '0'"
                                       class="prd-input prd-readonly prd-input-number"
                                       readonly>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_colour">Colour</label>
                                <select id="stock_out_colour"
                                        x-model.number="selectedColourId"
                                        class="prd-select"
                                        :disabled="!currentProduct()"
                                        required>
                                    <template x-for="colour in (currentProduct() ? currentProduct().colours : [])" :key="colour.id">
                                        <option :value="colour.id" x-text="colour.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="prd-stockout-entry-field">
                                <label for="stock_out_transfer">Transfer</label>
                                <input id="stock_out_transfer" type="text" value="Shop Store" class="prd-input prd-readonly" readonly>
                            </div>
                            <button type="button" class="prd-bevel-btn prd-stockout-add" @click="addItem()" title="Add quantity">
                                <i class="fa-solid fa-plus prd-icon-add"></i>
                                <span>Add</span>
                            </button>
                        </div>

                        <div class="prd-field-error" x-show="formError" x-text="formError"></div>
                        <div class="prd-stock-history-empty" x-show="productOptions.length === 0">
                            No stock is currently available to remove.
                        </div>
                        <input type="hidden" name="product_id" :value="selectedProductId">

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
                                                <td class="prd-center">
                                                    <input type="hidden" :name="'items[' + index + '][product_colour_id]'" :value="item.product_colour_id">
                                                    <input type="hidden" :name="'items[' + index + '][qty]'" :value="item.qty">
                                                    <span x-text="index + 1"></span>
                                                </td>
                                                <td class="prd-right" x-text="formatQty(item.qty)"></td>
                                                <td x-text="itemProductName(item)"></td>
                                                <td x-text="itemColourName(item)"></td>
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
                                    <a href="{{ route('stock-out.index') }}" class="prd-bevel-btn" title="Refresh">
                                        <i class="fa-solid fa-rotate prd-icon-refresh"></i>
                                        <span>Refresh</span>
                                    </a>
                                    <a href="{{ route('dashboard.index', ['parent' => 'main-menu']) }}" class="prd-bevel-btn" title="Exit">
                                        <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                                        <span>Exit</span>
                                    </a>
                                </div>
                            </aside>
                        </div>
                    </form>
                </div>

                @else
                <div>
                    <fieldset class="prd-fieldset" style="margin-bottom:10px;">
                        <div class="prd-stock-tabs" role="group" aria-label="Filter stock history">
                            @if (request()->query('type') !== 'out')
                            <button type="button"
                                    class="prd-stock-tab"
                                    :class="{ 'is-active': historyFilter === 'all' || historyFilter === 'in' }"
                                    :aria-pressed="historyFilter === 'all' || historyFilter === 'in'"
                                    @click="historyFilter = historyMode === 'all' && historyFilter === 'in' ? 'all' : 'in'">Stock In</button>
                            @endif
                            @if (request()->query('type') !== 'in')
                            <button type="button"
                                    class="prd-stock-tab"
                                    :class="{ 'is-active': historyFilter === 'all' || historyFilter === 'out' }"
                                    :aria-pressed="historyFilter === 'all' || historyFilter === 'out'"
                                    @click="historyFilter = historyMode === 'all' && historyFilter === 'out' ? 'all' : 'out'">Stock Out</button>
                            @endif
                        </div>
                        @if ($stockOutSearch)
                        <form method="GET" action="{{ route('stock-out.index') }}" autocomplete="off" style="margin-bottom:10px;">
                            <input type="hidden" name="tab" value="history">
                            <input type="hidden" name="type" value="out">
                            <div class="prd-history-filter-grid">
                                <div class="prd-history-filter-field prd-history-filter-product" style="position:relative;" @click.outside="historyProductDropdownOpen=false; historyProductHighlightIndex=-1">
                                    <label for="stock_history_product">Product Name :</label>
                                    <input type="hidden" name="product_id" :value="historySelectedProductId">
                                    <div style="position:relative; flex:1 1 auto; min-width:0;">
                                    <input id="stock_history_product"
                                           type="text"
                                           class="prd-select"
                                           style="padding-right:26px;"
                                           x-model="historyProductSearch"
                                           @focus="openHistoryProductDropdown()"
                                           @click="openHistoryProductDropdown()"
                                           @input="onHistoryProductSearchInput()"
                                           @keydown.arrow-down.prevent="moveHistoryProductHighlight(1)"
                                           @keydown.arrow-up.prevent="moveHistoryProductHighlight(-1)"
                                           @keydown.enter.prevent="onHistoryProductEnterKey()"
                                           @keydown.escape="historyProductDropdownOpen=false; historyProductHighlightIndex=-1"
                                           placeholder="Search or select product"
                                           autocomplete="off">
                                    <button type="button"
                                            class="absolute text-slate-500"
                                            style="border:0;background:transparent;right:6px;top:50%;transform:translateY(-50%);padding:0 4px;line-height:1;"
                                            @click="toggleHistoryProductDropdown()"
                                            aria-label="Toggle product list">
                                        <i class="fas fa-chevron-down" style="font-size:10px;"></i>
                                    </button>
                                    <div x-show="historyProductDropdownOpen"
                                         x-transition
                                         x-ref="stockHistoryProductDropdownList"
                                         class="absolute z-40 w-full bg-white border border-slate-400 max-h-56 overflow-y-auto overscroll-contain shadow"
                                         style="display:none; left:0; top:100%; scrollbar-width:thin;">
                                        <template x-if="filteredHistoryProducts.length===0">
                                            <div class="px-2 py-2 text-[12px] text-slate-500">No matching product.</div>
                                        </template>
                                        <template x-for="(product, idx) in filteredHistoryProducts" :key="product.id">
                                            <div :data-history-product-option-index="idx"
                                                 class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                                                 :class="historyProductHighlightIndex === idx ? 'bg-amber-100 font-semibold' : (String(historySelectedProductId) === String(product.id) ? 'bg-amber-50 font-semibold' : '')"
                                                 @mouseenter="historyProductHighlightIndex = idx"
                                                 @mousedown.prevent="selectHistoryProduct(product)"
                                                 x-text="product.name"></div>
                                        </template>
                                    </div>
                                    </div>
                                </div>
                                <div class="prd-history-filter-field">
                                    <label for="stock_history_from">From :</label>
                                    <input id="stock_history_from" type="date" name="from_date" class="prd-input" value="{{ $filters['from_date'] ?? '' }}">
                                </div>
                                <div class="prd-history-filter-field">
                                    <label for="stock_history_to">To :</label>
                                    <input id="stock_history_to" type="date" name="to_date" class="prd-input" value="{{ $filters['to_date'] ?? '' }}">
                                </div>
                                <div class="prd-history-filter-actions">
                                    <button type="submit" class="prd-bevel-btn" title="Search">
                                        <i class="fa-solid fa-magnifying-glass prd-icon-save"></i>
                                        <span>Search</span>
                                    </button>
                                    <a href="{{ route('stock-out.index', ['tab' => 'history', 'type' => 'out']) }}" class="prd-bevel-btn" title="Clear filters">
                                        <i class="fa-solid fa-rotate prd-icon-refresh"></i>
                                        <span>Refresh</span>
                                    </a>
                                </div>
                            </div>
                        </form>
                        @if (!empty($filters['product_id']))
                        <div class="prd-history-summary-panels" style="margin-bottom:10px;">
                            <div class="prd-history-summary-panel">
                                <div class="prd-history-summary-title">Godown Stock Summary (Cartons)</div>
                                <div class="prd-history-summary-row">
                                    <div class="prd-history-summary-item">
                                        <span class="prd-history-summary-label">Total Stock:</span>
                                        <span class="prd-history-summary-value prd-history-stat-in">{{ $formatQty($totalStockIn) }} <small>Cartons</small></span>
                                    </div>
                                    <div class="prd-history-summary-item">
                                        <span class="prd-history-summary-label">Total Stock Out:</span>
                                        <span class="prd-history-summary-value prd-history-stat-out">{{ $formatQty($totalStockOut) }} <small>Cartons</small></span>
                                    </div>
                                    <div class="prd-history-summary-item">
                                        <span class="prd-history-summary-label">Remaining Stock:</span>
                                        <span class="prd-history-summary-value prd-history-stat-remaining">{{ $formatQty($remainingStock) }} <small>Cartons</small></span>
                                    </div>
                                </div>
                            </div>
                            <div class="prd-history-summary-panel">
                                <div class="prd-history-summary-title">Shop Stock Summary (Pieces)</div>
                                <div class="prd-history-summary-row">
                                    <div class="prd-history-summary-item">
                                        <span class="prd-history-summary-label">Total Stock:</span>
                                        <span class="prd-history-summary-value prd-history-stat-in">{{ $formatQty($shopStockIn) }} <small>Pieces</small></span>
                                    </div>
                                    <div class="prd-history-summary-item">
                                        <span class="prd-history-summary-label">Total Stock Out:</span>
                                        <span class="prd-history-summary-value prd-history-stat-out">{{ $formatQty($shopStockOut) }} <small>Pieces</small></span>
                                    </div>
                                    <div class="prd-history-summary-item">
                                        <span class="prd-history-summary-label">Remaining Stock:</span>
                                        <span class="prd-history-summary-value prd-history-stat-remaining">{{ $formatQty($shopRemainingStock) }} <small>Pieces</small></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @else
                        <div class="prd-stock-history-filterbar">
                            <div class="prd-stock-history-filter-fields">
                                <div class="prd-stock-history-filter-field prd-stock-history-search-field"
                                     @click.outside="historySuggestionsOpen = false">
                                    <label for="stock_history_product_search">Search Product or Colour</label>
                                    <input id="stock_history_product_search"
                                           type="search"
                                           class="prd-input"
                                           x-model="historySearch"
                                           @focus="historySuggestionsOpen = true"
                                           @input="historySelectedPair = null; historySuggestionsOpen = true"
                                           @keydown.escape="historySuggestionsOpen = false"
                                           placeholder="Search or select a product and colour">
                                    <div class="prd-stock-history-suggestions"
                                         x-show="historySuggestionsOpen && filteredHistorySuggestions().length"
                                         x-cloak>
                                        <template x-for="option in filteredHistorySuggestions()" :key="option.productName + '|' + option.colour">
                                            <button type="button"
                                                    class="prd-stock-history-suggestion"
                                                    @mousedown.prevent
                                                    @click="selectHistorySuggestion(option)"
                                                    x-text="option.productName + ' â€” ' + option.colour"></button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <strong class="prd-stock-history-filter-total"
                                    x-show="historySearch.trim()"
                                    x-text="historyRecordSummary()"></strong>
                            <div class="prd-stock-history-count" role="status" aria-live="polite">
                                <span x-text="historyRecordCount() + (historyRecordCount() === 1 ? ' Record Found' : ' Records Found')">0 Records Found</span>
                            </div>
                        </div>
                        @endif
                        <div class="prd-stock-history-wrap">
                            <table class="prd-stock-history-table">
                                <thead>
                                    <tr>
                                        <th class="prd-center" style="width:56px;">Sr#</th>
                                        <th>Product Name</th>
                                        <th>Colour</th>
                                        <th>Type</th>
                                        <th>Location</th>
                                        <th class="prd-right">Previous Stock</th>
                                        <th class="prd-right">Qty</th>
                                        <th class="prd-right">Remaining Stock</th>
                                        <th>Date &amp; Time</th>
                                        <th>User</th>
                                        <th>Reason</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($history as $index => $entry)
                                        @php
                                            $isOut = $entry->type === 'out';
                                            $previous = $entry->previous_balance ?? ($isOut
                                                ? (float) $entry->balance_after + (float) $entry->qty
                                                : (float) $entry->balance_after - (float) $entry->qty);
                                            $transferBalance = $transferBalances[$entry->id] ?? null;
                                            if ($transferBalance !== null) {
                                                $previous = $transferBalance['previous'];
                                            }
                                        @endphp
                                        <tr data-product="{{ $entry->product?->name ?? '' }}"
                                            data-colour="{{ $entry->colour?->colour ?? '' }}"
                                            data-type="{{ $entry->type }}"
                                            x-show="matchesHistory($el.dataset.product, $el.dataset.colour, $el.dataset.type)">
                                            <td class="prd-center">{{ $index + 1 }}</td>
                                            <td>{{ $entry->product?->name ?? '-' }}</td>
                                            <td>{{ $entry->colour?->colour ?? '-' }}</td>
                                            <td>{{ $isOut ? 'Stock Out' : 'Stock In' }}</td>
                                            <td>{{ $transferBalance['location'] ?? $entry->location }}</td>
                                            @php $unit = $entry->location === 'Shop' ? 'Pieces' : 'Cartons'; @endphp
                                            <td class="prd-right">{{ $formatQty($previous) }} {{ $unit }}</td>
                                            <td class="prd-right">{{ $formatQty($entry->qty) }} {{ $unit }}</td>
                                            <td class="prd-right {{ ($entry->id === $latestTransferId || $entry->id === $latestShopId) ? 'prd-current-stock-value' : '' }}">{{ $formatQty($transferBalance['remaining'] ?? $entry->balance_after) }} {{ $unit }}</td>
                                            <td>{{ business_datetime($entry->created_at, 'd-F-Y h:i A') }}</td>
                                            <td>{{ $entry->user?->name ?? '-' }}</td>
                                            <td>{{ $entry->reason ?? '-' }}</td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    <tr x-show="historyRecordCount() === 0">
                                        <td colspan="11" class="prd-stock-history-empty">No matching stock history found.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </fieldset>
                    <div class="prd-actions-bar">
                        <a href="{{ route('dashboard.index', ['parent' => 'main-menu']) }}" class="prd-bevel-btn" title="Exit">
                            <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                            <span>Exit</span>
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection



