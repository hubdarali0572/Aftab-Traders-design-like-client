@extends('layout.master')

@section('title', 'Stock In History')

@section('content')
    @include('products.partials.styles')
    <style>
        .stock-in-history-filter-grid {
            grid-template-columns: minmax(190px, 1.5fr) minmax(130px, 1fr) minmax(135px, 1fr) minmax(135px, 1fr) auto;
            align-items: end;
        }
        .sih-dropdown-list {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 60;
            max-height: 224px;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            background: #ffffff;
            border: 1px solid #94a3b8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
        }
        .sih-dropdown-list::-webkit-scrollbar { width: 8px; }
        .sih-dropdown-list::-webkit-scrollbar-track { background: #f1f5f9; }
        .sih-dropdown-list::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 4px; }
        .sih-dropdown-list::-webkit-scrollbar-thumb:hover { background: #64748b; }
        @media (max-width: 991px) {
            .stock-in-history-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .stock-in-history-filter-grid .prd-history-filter-actions { grid-column: span 2; justify-content: flex-end; }
        }
        @media (max-width: 640px) {
            .stock-in-history-filter-grid { grid-template-columns: minmax(0, 1fr); }
            .stock-in-history-filter-grid .prd-history-filter-actions { grid-column: auto; justify-content: stretch; }
        }
    </style>

    @php
        $formatQty = static fn ($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.') ?: '0';
        $stockInProductOptions = $products->map(fn ($p) => ['id' => (string) $p->id, 'name' => $p->name])->values();
        $selectedStockInProductId = (string) ($filters['product_id'] ?? '');
        $selectedStockInProductName = $selectedStockInProductId
            ? (optional($products->firstWhere('id', $selectedStockInProductId))->name ?? '')
            : '';
    @endphp

    <div x-data="{ headerTab: 'main-menu', isMinimized: false }"
         x-show="headerTab === 'main-menu'"
         @header-tab-changed.window="headerTab = $event.detail"
         class="products-window-wrapper">
        <div class="aftab-products-dialog prd-dialog-wide" style="overflow: visible;">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Stock In History</span>
                </div>
                <div class="prd-title-controls">
                    <button type="button" @click="isMinimized = !isMinimized" class="prd-ctrl-btn" title="Minimize" aria-label="Minimize"><i class="fa-solid fa-minus"></i></button>
                    <button type="button" onclick="window.location.href='{{ route('dashboard.index') }}'" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>

            <div class="prd-dialog-body" x-show="!isMinimized">
                @include('includes.messages')
                <h2 class="prd-main-heading">Stock In History</h2>

                <fieldset class="prd-fieldset" style="margin-bottom:10px;">
                    <div class="prd-stock-tabs" role="group" aria-label="Stock history pages">
                        <a class="prd-stock-tab" href="{{ route('stock-out.index', ['tab' => 'history', 'type' => 'out']) }}">Stock Out</a>
                        <span class="prd-stock-tab is-active" aria-current="page">Stock In</span>
                    </div>

                    <form method="GET" action="{{ route('stock-in-history.index') }}" autocomplete="off" style="margin-bottom:10px;">
                        <div class="prd-history-filter-grid stock-in-history-filter-grid">
                            <div class="prd-history-filter-field"
                                 style="position:relative;"
                                 x-data="{
                                     open: false,
                                     highlightIndex: -1,
                                     query: @js($selectedStockInProductName),
                                     selected: @js($selectedStockInProductId),
                                     options: @js($stockInProductOptions),
                                     filteredOptions() {
                                         const selected = this.options.find(o => String(o.id) === String(this.selected));
                                         const selectedName = selected ? String(selected.name || '').trim().toLowerCase() : '';
                                         const term = String(this.query || '').trim().toLowerCase();
                                         if (!term || (selected && term === selectedName)) {
                                             return this.options;
                                         }
                                         return this.options.filter(o => String(o.name || '').toLowerCase().includes(term));
                                     },
                                     openDropdown() {
                                         this.open = true;
                                         const list = this.filteredOptions();
                                         const selectedIdx = list.findIndex(o => String(o.id) === String(this.selected));
                                         this.highlightIndex = selectedIdx >= 0 ? selectedIdx : (list.length > 0 ? 0 : -1);
                                         this.$nextTick(() => this.scrollHighlightedIntoView());
                                     },
                                     toggleDropdown() {
                                         if (this.open) {
                                             this.open = false;
                                             this.highlightIndex = -1;
                                         } else {
                                             this.openDropdown();
                                             this.$nextTick(() => {
                                                 const input = document.getElementById('stock_in_product');
                                                 if (input) input.focus();
                                             });
                                         }
                                     },
                                     moveHighlight(direction) {
                                         if (!this.open) {
                                             this.openDropdown();
                                             return;
                                         }
                                         const total = this.filteredOptions().length;
                                         if (total === 0) {
                                             this.highlightIndex = -1;
                                             return;
                                         }
                                         let next = this.highlightIndex + direction;
                                         if (next < 0) next = total - 1;
                                         if (next >= total) next = 0;
                                         this.highlightIndex = next;
                                         this.$nextTick(() => this.scrollHighlightedIntoView());
                                     },
                                     scrollHighlightedIntoView() {
                                         const container = this.$refs.stockInProductList;
                                         if (!container || this.highlightIndex < 0) return;
                                         const option = container.querySelector('[data-product-option-index=\'' + this.highlightIndex + '\']');
                                         if (option && typeof option.scrollIntoView === 'function') {
                                             option.scrollIntoView({ block: 'nearest' });
                                         }
                                     },
                                     onEnterKey() {
                                         if (this.open && this.highlightIndex >= 0) {
                                             const opt = this.filteredOptions()[this.highlightIndex];
                                             if (opt) {
                                                 this.selectOption(opt);
                                             }
                                         }
                                     },
                                     selectOption(option) {
                                         this.selected = option ? String(option.id) : '';
                                         this.query = option ? option.name : '';
                                         this.open = false;
                                         this.highlightIndex = -1;
                                     },
                                     onInput() {
                                         this.open = true;
                                         const term = String(this.query || '').trim().toLowerCase();
                                         const selected = this.options.find(o => String(o.id) === String(this.selected));
                                         const selectedName = selected ? String(selected.name || '').trim().toLowerCase() : '';
                                         if (!term) {
                                             this.selected = '';
                                         } else if (this.selected && term !== selectedName) {
                                             this.selected = '';
                                         }
                                         this.highlightIndex = this.filteredOptions().length > 0 ? 0 : -1;
                                     }
                                 }"
                                 @click.outside="open = false; highlightIndex = -1">
                                <label for="stock_in_product">Product Name :</label>
                                <input type="hidden" name="product_id" :value="selected || ''">
                                <div class="relative" style="width:100%;">
                                    <input id="stock_in_product"
                                           type="text"
                                           class="prd-select"
                                           style="width:100%; padding-right:26px;"
                                           x-model="query"
                                           @focus="openDropdown()"
                                           @click="openDropdown()"
                                           @input="onInput()"
                                           @keydown.arrow-down.prevent="moveHighlight(1)"
                                           @keydown.arrow-up.prevent="moveHighlight(-1)"
                                           @keydown.enter.prevent="onEnterKey()"
                                           @keydown.escape="open = false; highlightIndex = -1"
                                           placeholder="All Products (search name...)"
                                           autocomplete="off">
                                    <button type="button"
                                            class="absolute inset-y-0 right-0 px-2 text-slate-500"
                                            style="border:0;background:transparent;"
                                            @click="toggleDropdown()"
                                            aria-label="Toggle product list">
                                        <i class="fas fa-chevron-down" style="font-size:10px;"></i>
                                    </button>
                                    <div x-show="open" x-cloak x-ref="stockInProductList" class="sih-dropdown-list">
                                        <div class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100 border-b border-slate-200 text-slate-700"
                                             :class="!selected && highlightIndex === -1 ? 'bg-amber-50 font-semibold' : ''"
                                             @mousedown.prevent="selectOption(null)">All Products</div>
                                        <template x-if="filteredOptions().length === 0">
                                            <div class="px-2 py-2 text-[12px] text-slate-500">No matching product.</div>
                                        </template>
                                        <template x-for="(option, idx) in filteredOptions()" :key="option.id">
                                            <div :data-product-option-index="idx"
                                                 class="px-2 py-2 text-[12px] cursor-pointer hover:bg-amber-100"
                                                 :class="highlightIndex === idx ? 'bg-amber-100 font-semibold' : (String(selected) === String(option.id) ? 'bg-amber-50 font-semibold' : '')"
                                                 @mouseenter="highlightIndex = idx"
                                                 @mousedown.prevent="selectOption(option)"
                                                 x-text="option.name"></div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div class="prd-history-filter-field">
                                <label for="stock_in_colour">Colour :</label>
                                <select id="stock_in_colour" name="colour" class="prd-select">
                                    <option value="">All Colours</option>
                                    @foreach ($colours as $colour)
                                        <option value="{{ $colour }}" @selected(($filters['colour'] ?? '') === $colour)>{{ $colour }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="prd-history-filter-field">
                                <label for="stock_in_from">From :</label>
                                <input id="stock_in_from" type="date" name="from_date" class="prd-input" value="{{ $filters['from_date'] ?? '' }}">
                            </div>
                            <div class="prd-history-filter-field">
                                <label for="stock_in_to">To :</label>
                                <input id="stock_in_to" type="date" name="to_date" class="prd-input" value="{{ $filters['to_date'] ?? '' }}">
                            </div>
                            <div class="prd-history-filter-actions">
                                <button type="submit" class="prd-bevel-btn"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span></button>
                                <a href="{{ route('stock-in-history.index') }}" class="prd-bevel-btn"><i class="fa-solid fa-rotate prd-icon-refresh"></i><span>Refresh</span></a>
                            </div>
                        </div>
                    </form>

                    <div class="prd-stock-history-wrap">
                        <table class="prd-stock-history-table">
                            <thead>
                                <tr>
                                    <th class="prd-center" style="width:56px;">Sr#</th>
                                    <th>Date &amp; Time</th>
                                    <th>Product Name</th>
                                    <th>Colour</th>
                                    <th>Stock Location</th>
                                    <th class="prd-right">Previous Stock</th>
                                    <th class="prd-right">Stock In</th>
                                    <th class="prd-right">Current Stock</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($history as $index => $entry)
                                    @php
                                        $previous = $entry->previous_balance ?? ((float) $entry->balance_after - (float) $entry->qty);
                                        $unit = $entry->location === 'Shop' ? 'Pieces' : 'Cartons';
                                    @endphp
                                    <tr>
                                        <td class="prd-center">{{ $history->firstItem() + $index }}</td>
                                        <td>{{ business_datetime($entry->created_at, 'd-F-Y h:i A') }}</td>
                                        <td>{{ $entry->product?->name ?? '-' }}</td>
                                        <td>{{ $entry->colour?->colour ?? '-' }}</td>
                                        <td>{{ $entry->location }}</td>
                                        <td class="prd-right">{{ $formatQty($previous) }} {{ $unit }}</td>
                                        <td class="prd-right prd-history-stat-in">+{{ $formatQty($entry->qty) }} {{ $unit }}</td>
                                        <td class="prd-right prd-current-stock-value">{{ $formatQty($entry->balance_after) }} {{ $unit }}</td>
                                        <td>{{ $entry->user?->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="prd-stock-history-empty">No stock-in history found for the selected filters.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="prd-products-pagination">
                        <span>Showing {{ $history->firstItem() ?? 0 }} - {{ $history->lastItem() ?? 0 }} of {{ $history->total() }}</span>
                        <div class="prd-products-pagination-controls">{{ $history->links() }}</div>
                    </div>
                </fieldset>
                <div class="prd-actions-bar">
                    <a href="{{ route('dashboard.index', ['parent' => 'main-menu']) }}" class="prd-bevel-btn" title="Exit"><i class="fa-solid fa-square-xmark prd-icon-exit"></i><span>Exit</span></a>
                </div>
            </div>
        </div>
    </div>
@endsection
