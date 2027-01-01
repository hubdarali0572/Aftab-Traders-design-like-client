@extends('layout.master')

@section('title', 'Product History')

@push('style')
<style>
    .prd-history-filter-grid {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: nowrap;
    }

    .prd-history-filter-field {
        position: relative;
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 6px;
        flex: 0 0 auto;
    }

    .prd-history-filter-field.prd-history-filter-product {
        flex: 1 1 320px;
        min-width: 220px;
    }

    .prd-history-filter-field label {
        color: #334155;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .prd-history-filter-field .prd-input {
        min-width: 0;
    }

    .prd-history-filter-field.prd-history-filter-product .prd-input {
        width: 100%;
    }

    .prd-history-suggestions {
        position: absolute;
        top: 100%;
        right: 0;
        left: 0;
        z-index: 60;
        max-height: 224px;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        border: 1px solid #94a3b8;
        background: #ffffff;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
    }

    .prd-history-suggestions::-webkit-scrollbar {
        width: 8px;
    }

    .prd-history-suggestions::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .prd-history-suggestions::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 4px;
    }

    .prd-history-suggestions::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    .prd-history-suggestion {
        display: block;
        width: 100%;
        padding: 6px 10px;
        border: 0;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        color: #1f2937;
        cursor: pointer;
        font: inherit;
        font-size: 12px;
        text-align: left;
    }

    .prd-history-suggestion:hover,
    .prd-history-suggestion:focus {
        background: #e0f2fe;
        color: #075985;
        outline: none;
    }

    .prd-history-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-left: auto;
        flex: 0 0 auto;
    }

    .prd-history-summary-panels {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .prd-history-summary-panel {
        border: 1px solid #94a3b8;
        background: #f8fafc;
        padding: 8px 10px;
    }

    .prd-history-summary-title {
        font-size: 12px;
        font-weight: 800;
        color: #1e3a5f;
        margin-bottom: 8px;
        padding-bottom: 4px;
        border-bottom: 1px solid #cbd5e1;
    }

    .prd-history-summary-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px 14px;
    }

    .prd-history-summary-item {
        display: flex;
        align-items: baseline;
        gap: 6px;
        min-width: 0;
        white-space: nowrap;
    }

    .prd-history-summary-label {
        color: #334155;
        font-size: 11px;
        font-weight: 700;
    }

    .prd-history-summary-value {
        font-size: 13px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .prd-history-summary-value small {
        color: #475569;
        font-size: 10px;
        font-weight: 700;
    }

    .prd-history-stat-in {
        color: #15803d;
    }

    .prd-history-stat-out {
        color: #b91c1c;
    }

    .prd-history-stat-remaining {
        color: #1d4ed8;
    }

    .prd-history-link {
        color: #1d4ed8;
        font-weight: 600;
        text-decoration: underline;
    }

    .prd-history-link:hover {
        color: #1e40af;
    }

    .prd-history-pagination {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
        font-size: 11px;
        color: #475569;
    }

    .prd-history-pagination nav {
        width: 100%;
    }

    .prd-history-pagination .pagination {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 4px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .prd-history-pagination .page-item .page-link {
        min-width: 26px;
        height: 24px;
        padding: 2px 8px;
        background: linear-gradient(180deg, #ffffff 0%, #e5e7eb 55%, #d1d5db 100%);
        border: 1px solid #9ca3af;
        border-radius: 3px;
        color: #1f2937;
        font-size: 11px;
        font-weight: 600;
        line-height: 18px;
        text-align: center;
        text-decoration: none;
    }

    .prd-history-pagination .page-item.active .page-link {
        background: #0078d7;
        border-color: #0060ac;
        color: #ffffff;
    }

    .prd-history-pagination .page-item.disabled .page-link {
        opacity: 0.5;
    }

    @media (max-width: 1100px) {
        .prd-history-filter-grid {
            flex-wrap: wrap;
        }

        .prd-history-filter-actions {
            margin-left: 0;
        }

        .prd-history-summary-panels {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .prd-history-filter-field {
            width: 100%;
        }

        .prd-history-filter-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .prd-history-summary-row {
            grid-template-columns: 1fr;
        }

        .prd-history-pagination .pagination {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
    @include('products.partials.styles')

    @php
        $formatQty = static fn ($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.') ?: '0';
        $productOptions = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name . (($p->pcs ?? null) ? ' -[' . $p->pcs . ']' : ''),
        ])->values();
        $selectedProductName = $product
            ? ($product->name . (($product->pcs ?? null) ? ' -[' . $product->pcs . ']' : ''))
            : '';
    @endphp

    <div x-data="{ headerTab: 'main-menu', isMinimized: false }"
         @header-tab-changed.window="headerTab = $event.detail"
         x-show="headerTab === 'main-menu'"
         class="products-window-wrapper">

        <div class="aftab-products-dialog" style="overflow: visible;">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Product History</span>
                </div>
                <div class="prd-title-controls">
                    <button type="button" @click="isMinimized = !isMinimized" class="prd-ctrl-btn" title="Minimize" aria-label="Minimize">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <a href="{{ route('dashboard.index') }}" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
            </div>

            <div class="prd-dialog-body" x-show="!isMinimized">
                <h2 class="prd-main-heading">Product History Report</h2>
                @include('includes.messages')

                <form method="GET" action="{{ route('products.history') }}" autocomplete="off">
                    <fieldset class="prd-fieldset">
                        <legend class="prd-legend">Search Filters</legend>

                        <div class="prd-history-filter-grid">
                            <div class="prd-history-filter-field prd-history-filter-product"
                                 x-data="{
                                     open: false,
                                     highlightIndex: -1,
                                     query: @js($selectedProductName),
                                     selected: @js($product?->id),
                                     options: @js($productOptions),
                                     filteredOptions() {
                                         const term = String(this.query || '').trim().toLowerCase();
                                         const selectedName = this.selected
                                             ? String((this.options.find(o => String(o.id) === String(this.selected)) || {}).name || '').trim().toLowerCase()
                                             : '';
                                         // When input shows the currently selected product, show all products (like Sale Invoice dropdown).
                                         if (!term || (this.selected && term === selectedName)) {
                                             return this.options;
                                         }
                                         return this.options.filter(item => String(item.name || '').toLowerCase().includes(term));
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
                                                 const input = document.getElementById('product_search');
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
                                         const container = this.$refs.historyProductList;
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
                                                 return;
                                             }
                                         }
                                     },
                                     selectOption(option) {
                                         this.selected = option.id;
                                         this.query = option.name;
                                         this.open = false;
                                         this.highlightIndex = -1;
                                     },
                                     onInput() {
                                         this.open = true;
                                         const term = String(this.query || '').trim().toLowerCase();
                                         const selectedName = this.selected
                                             ? String((this.options.find(o => String(o.id) === String(this.selected)) || {}).name || '').trim().toLowerCase()
                                             : '';
                                         if (!this.selected || term !== selectedName) {
                                             this.selected = null;
                                         }
                                         this.highlightIndex = this.filteredOptions().length > 0 ? 0 : -1;
                                     }
                                 }"
                                 @click.outside="open = false; highlightIndex = -1">
                                <label for="product_search">Product Name :</label>
                                <div class="relative" style="position:relative; flex:1 1 auto; min-width:0; width:auto; display:block;">
                                    <input id="product_search"
                                           type="text"
                                           x-model="query"
                                           @focus="openDropdown()"
                                           @click="openDropdown()"
                                           @input="onInput()"
                                           @keydown.arrow-down.prevent="moveHighlight(1)"
                                           @keydown.arrow-up.prevent="moveHighlight(-1)"
                                           @keydown.enter.prevent="onEnterKey()"
                                           @keydown.escape="open = false; highlightIndex = -1"
                                           placeholder="Search product name..."
                                           autocomplete="off"
                                           class="prd-input"
                                           style="width:100%; padding-right:28px;">
                                    <button type="button" @click="toggleDropdown()" class="absolute inset-y-0 right-0 px-2 text-slate-500" tabindex="-1" aria-label="Toggle products">
                                        <i class="fas fa-chevron-down text-[10px]"></i>
                                    </button>
                                    <div x-show="open" x-cloak x-ref="historyProductList" class="prd-history-suggestions" style="z-index:60;">
                                        <template x-if="filteredOptions().length === 0">
                                            <div class="px-2 py-2 text-[12px] text-slate-500">No matching product.</div>
                                        </template>
                                        <template x-for="(option, idx) in filteredOptions()" :key="option.id">
                                            <div :data-product-option-index="idx"
                                                 @mouseenter="highlightIndex = idx"
                                                 @mousedown.prevent="selectOption(option)"
                                                 class="prd-history-suggestion"
                                                 :class="highlightIndex === idx ? 'bg-amber-100 font-semibold' : (String(selected) === String(option.id) ? 'bg-amber-50 font-semibold' : '')"
                                                 x-text="option.name"></div>
                                        </template>
                                    </div>
                                </div>
                                <input type="hidden" name="product_id" :value="selected || ''">
                            </div>

                            <div class="prd-history-filter-field">
                                <label for="from_date">From :</label>
                                <input id="from_date" name="from_date" type="date" value="{{ request('from_date') }}" class="prd-input">
                            </div>

                            <div class="prd-history-filter-field">
                                <label for="to_date">To :</label>
                                <input id="to_date" name="to_date" type="date" value="{{ request('to_date') }}" class="prd-input">
                            </div>

                            <div class="prd-history-filter-actions">
                                <button type="submit" name="search" value="1" class="prd-bevel-btn" title="Search">
                                    <i class="fa-solid fa-magnifying-glass prd-icon-save"></i>
                                    <span>Search</span>
                                </button>
                                <a href="{{ route('products.history') }}" class="prd-bevel-btn" title="Reset">
                                    <i class="fa-solid fa-rotate prd-icon-refresh"></i>
                                    <span>Refresh</span>
                                </a>
                            </div>
                        </div>
                    </fieldset>
                </form>

                @if($searched)
                    <fieldset class="prd-fieldset">
                        <legend class="prd-legend">Stock Summary</legend>

                        @if($product->colours->isNotEmpty())
                            <div class="prd-history-summary-panels">
                                <div class="prd-history-summary-panel">
                                    <div class="prd-history-summary-title">Godown Stock Summary (Cartons)</div>
                                    <div class="prd-history-summary-row">
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Total Stock In:</span>
                                            <span class="prd-history-summary-value prd-history-stat-in">{{ $formatQty($totalInGodown) }} <small>Cartons</small></span>
                                        </div>
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Total Stock Out:</span>
                                            <span class="prd-history-summary-value prd-history-stat-out">{{ $formatQty($totalOutGodown) }} <small>Cartons</small></span>
                                        </div>
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Remaining Stock:</span>
                                            <span class="prd-history-summary-value prd-history-stat-remaining">{{ $formatQty($remainingGodown) }} <small>Cartons</small></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="prd-history-summary-panel">
                                    <div class="prd-history-summary-title">Shop Stock Summary (Pieces)</div>
                                    <div class="prd-history-summary-row">
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Total Stock:</span>
                                            <span class="prd-history-summary-value prd-history-stat-in">{{ $formatQty($totalInShop) }} <small>Pieces</small></span>
                                        </div>
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Total Stock Out:</span>
                                            <span class="prd-history-summary-value prd-history-stat-out">{{ $formatQty($totalOutShop) }} <small>Pieces</small></span>
                                        </div>
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Remaining Stock:</span>
                                            <span class="prd-history-summary-value prd-history-stat-remaining">{{ $formatQty($remainingShop) }} <small>Pieces</small></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="prd-history-summary-panels">
                                <div class="prd-history-summary-panel" style="grid-column: 1 / -1;">
                                    <div class="prd-history-summary-title">Stock Summary ({{ $unit }})</div>
                                    <div class="prd-history-summary-row">
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Total Stock:</span>
                                            <span class="prd-history-summary-value prd-history-stat-in">{{ $formatQty($totalIn) }} <small>{{ $unit }}</small></span>
                                        </div>
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Total Stock Out:</span>
                                            <span class="prd-history-summary-value prd-history-stat-out">{{ $formatQty($totalOut) }} <small>{{ $unit }}</small></span>
                                        </div>
                                        <div class="prd-history-summary-item">
                                            <span class="prd-history-summary-label">Remaining Stock:</span>
                                            <span class="prd-history-summary-value prd-history-stat-remaining">{{ $formatQty($remaining) }} <small>{{ $unit }}</small></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </fieldset>

                    <fieldset class="prd-fieldset" style="margin-bottom:10px;">
                        <legend class="prd-legend">Sales Transaction History &mdash; {{ $product->name }}{{ $product->pcs ? ' -[' . $product->pcs . ']' : '' }}</legend>

                        <div class="prd-stock-history-wrap">
                            <table class="prd-stock-history-table">
                                <thead>
                                    <tr>
                                        <th style="width:56px;" class="prd-center">Sr#</th>
                                        <th>Date &amp; Time</th>
                                        <th>Customer</th>
                                        <th class="prd-right">Total Quantity</th>
                                        <th class="prd-right">Total Invoices</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transactions as $index => $item)
                                        <tr>
                                            <td class="prd-center">{{ $transactions->firstItem() + $index }}</td>
                                            <td>{{ business_datetime($item->latest_at, 'd-F-Y h:i A') }}</td>
                                            <td>
                                                @if($item->account_id)
                                                    <a class="prd-history-link" href="{{ route('products.history.customer', ['account' => $item->account_id, 'product_id' => $product->id, 'from_date' => request('from_date'), 'to_date' => request('to_date')]) }}">{{ $item->customer_name }}</a>
                                                @else
                                                    {{ $item->customer_name }}
                                                @endif
                                            </td>
                                            <td class="prd-right">{{ $formatQty($item->quantity) }} {{ $unit }}</td>
                                            <td class="prd-right">{{ $item->invoice_count }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="prd-stock-history-empty">No sales for {{ $product->name }} match the selected date range.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($transactions->count())
                            <div class="prd-history-pagination">
                                {{ $transactions->links() }}
                            </div>
                        @endif
                    </fieldset>
                @else
                    <div class="prd-stock-history-empty" style="margin-top:6px;">Choose a product and date range, then select Search to generate its report.</div>
                @endif
            </div>
        </div>
    </div>

@endsection

