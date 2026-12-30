@extends('layout.master')

@section('title', 'Stock In History')

@section('content')
    @include('products.partials.styles')
    <style>
        .stock-in-history-filter-grid {
            grid-template-columns: minmax(190px, 1.5fr) minmax(130px, 1fr) minmax(135px, 1fr) minmax(135px, 1fr) auto;
            align-items: end;
        }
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
    @endphp

    <div x-data="{ headerTab: 'main-menu', isMinimized: false }"
         x-show="headerTab === 'main-menu'"
         @header-tab-changed.window="headerTab = $event.detail"
         class="products-window-wrapper">
        <div class="aftab-products-dialog prd-dialog-wide">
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
                            <div class="prd-history-filter-field">
                                <label for="stock_in_product">Product Name :</label>
                                <select id="stock_in_product" name="product_id" class="prd-select">
                                    <option value="">All Products</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" @selected((string) ($filters['product_id'] ?? '') === (string) $product->id)>{{ $product->name }}</option>
                                    @endforeach
                                </select>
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
                    <a href="{{ route('dashboard.index', ['parent' => 'definitions']) }}" class="prd-bevel-btn" title="Exit"><i class="fa-solid fa-square-xmark prd-icon-exit"></i><span>Exit</span></a>
                </div>
            </div>
        </div>
    </div>
@endsection
