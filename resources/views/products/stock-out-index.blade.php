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
             productOptions: @js($productOptions),
             selectedProductId: @js(old('product_id', $initialProduct['id'] ?? null)),
             selectedColourId: @js(old('product_colour_id', $initialProduct['colours'][0]['id'] ?? null)),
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
             itemProductName(item) {
                 const match = this.findColour(item.product_colour_id);
                 return match ? match.product.name : '-';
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
                     const key = `${entry.productName}\u0000${entry.colour}`;
                     const group = groups.get(key) || {
                         label: `${entry.productName} ${entry.colour}`.trim(),
                         quantity: 0,
                     };
                     group.quantity += Number(entry.qty || 0);
                     groups.set(key, group);
                 });
                 return Array.from(groups.values())
                     .map(group => {
                         const quantity = Number(group.quantity.toFixed(2)).toLocaleString('en-US', { maximumFractionDigits: 2 });
                         return `${group.label} — Total Qty: ${quantity} CTNs`;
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
                            <div class="prd-stockout-entry-field product">
                                <label for="stock_out_product">Product</label>
                                <select id="stock_out_product"
                                        x-model.number="selectedProductId"
                                        @change="changeProduct()"
                                        class="prd-select"
                                        :disabled="productOptions.length === 0"
                                        required>
                                    <option value="">Select product</option>
                                    <template x-for="product in productOptions" :key="product.id">
                                        <option :value="product.id" x-text="product.name"></option>
                                    </template>
                                </select>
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
                                    <option value="">Select colour</option>
                                    <template x-for="colour in (currentProduct() ? currentProduct().colours : [])" :key="colour.id">
                                        <option :value="colour.id" x-text="colour.name"></option>
                                    </template>
                                </select>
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
                                    <a href="{{ route('products.index') }}" class="prd-bevel-btn" title="Exit">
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
                                                    x-text="option.productName + ' — ' + option.colour"></button>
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
                                        @endphp
                                        <tr data-product="{{ $entry->product?->name ?? '' }}"
                                            data-colour="{{ $entry->colour?->colour ?? '' }}"
                                            data-type="{{ $entry->type }}"
                                            x-show="matchesHistory($el.dataset.product, $el.dataset.colour, $el.dataset.type)">
                                            <td class="prd-center">{{ $index + 1 }}</td>
                                            <td>{{ $entry->product?->name ?? '-' }}</td>
                                            <td>{{ $entry->colour?->colour ?? '-' }}</td>
                                            <td>{{ $isOut ? 'Stock Out' : 'Stock In' }}</td>
                                            <td>{{ $entry->location }}</td>
                                            <td class="prd-right">{{ $formatQty($previous) }}</td>
                                            <td class="prd-right">{{ $formatQty($entry->qty) }}</td>
                                            <td class="prd-right">{{ $formatQty($entry->balance_after) }}</td>
                                            <td>{{ $entry->created_at?->format('d-F-Y h:i A') }}</td>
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
                        <a href="{{ route('products.index') }}" class="prd-bevel-btn" title="Exit">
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
