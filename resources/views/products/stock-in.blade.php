@extends('layout.master')

@section('title', 'Stock-IN')

@section('content')
    @include('products.partials.styles')

    @php
        $availableGodown = (float) $colour->qty_godown;
        $availableShop = (float) $colour->qty_shop;
        $formatQty = static fn ($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.') ?: '0';
        $activeTab = $activeTab ?? 'form';
    @endphp

    <div x-data="{ headerTab: 'definitions', isMinimized: false, activeTab: @js($activeTab), stockLocation: @js(old('location', 'Godown')), qtyGodown: @js($availableGodown), qtyShop: @js($availableShop), formatQty(value) { return Number(value || 0).toLocaleString('en-US', { maximumFractionDigits: 2 }); } }"
         @header-tab-changed.window="if ($event.detail !== 'definitions') { window.location.href = '{{ route('products.index') }}'; }"
         x-show="headerTab === 'definitions'"
         class="products-window-wrapper">

        <div class="aftab-products-dialog {{ $activeTab === 'history' ? 'prd-dialog-md' : 'prd-dialog-sm' }}">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Stock-IN</span>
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
                <h2 class="prd-main-heading">Stock-IN</h2>
                @include('includes.messages')

                <p class="prd-product-name">
                    Product Name: <span>{{ $product->name }}</span>
                    <span style="color:#475569; font-weight:600;"> | Colour: {{ $colour->colour }} | Godown: {{ $formatQty($availableGodown) }} Cartons | Shop: {{ $formatQty($availableShop) }} Pieces</span>
                </p>

                <div class="prd-stock-tabs">
                    <button type="button"
                            class="prd-stock-tab"
                            :class="activeTab === 'form' ? 'is-active' : ''"
                            @click="activeTab = 'form'">
                        Stock In Form
                    </button>
                    <button type="button"
                            class="prd-stock-tab"
                            :class="activeTab === 'history' ? 'is-active' : ''"
                            @click="activeTab = 'history'">
                        Stock History (In &amp; Out)
                    </button>
                </div>

                <div x-show="activeTab === 'form'" @if($activeTab !== 'form') x-cloak @endif>
                    <form action="{{ route('products.stock-in.store', [$product, $colour]) }}"
                          method="POST"
                          autocomplete="off">
                        @csrf

                        <fieldset class="prd-fieldset prd-stock-fieldset">
                            <legend class="prd-legend">Stock-IN Details</legend>

                            <div class="prd-stock-form">
                                <div class="prd-row">
                                    <label for="stock_in_product" class="prd-label">Product Name:</label>
                                    <div class="prd-control-wrap">
                                        <input id="stock_in_product"
                                               type="text"
                                               value="{{ $product->name }}"
                                               class="prd-input prd-readonly"
                                               readonly
                                               tabindex="-1">
                                    </div>
                                </div>

                                <div class="prd-row">
                                    <label for="stock_in_colour" class="prd-label">Colour Name:</label>
                                    <div class="prd-control-wrap">
                                        <input id="stock_in_colour"
                                               type="text"
                                               value="{{ $colour->colour }}"
                                               class="prd-input prd-readonly"
                                               readonly
                                               tabindex="-1">
                                    </div>
                                </div>

                                <div class="prd-row">
                                    <label for="stock_in_location" class="prd-label">Stock Location:</label>
                                    <div class="prd-control-wrap">
                                        <select id="stock_in_location" name="location" x-model="stockLocation" class="prd-select">
                                            <option value="Godown">Godown (Cartons)</option>
                                            <option value="Shop">Shop (Pieces)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="prd-row">
                                    <label for="stock_in_available" class="prd-label">Available Stock:</label>
                                    <div class="prd-control-wrap">
                                        <input id="stock_in_available"
                                               type="text"
                                               :value="stockLocation === 'Shop' ? formatQty(qtyShop) + ' Pieces' : formatQty(qtyGodown) + ' Cartons'"
                                               class="prd-input prd-readonly prd-input-number"
                                               readonly
                                               tabindex="-1">
                                    </div>
                                </div>

                                <div>
                                    <div class="prd-row">
                                        <label for="stock_in_qty" class="prd-label" x-text="stockLocation === 'Shop' ? 'Stock-IN Qty (Pieces):' : 'Stock-IN Qty (Cartons):'">Stock-IN Qty (Cartons):</label>
                                        <div class="prd-control-wrap">
                                            <input id="stock_in_qty"
                                                   type="number"
                                                   name="qty"
                                                   :min="stockLocation === 'Shop' ? 1 : 0.01"
                                                   :step="stockLocation === 'Shop' ? 1 : 0.01"
                                                   value="{{ old('qty') }}"
                                                   class="prd-input prd-input-number @error('qty') is-invalid @enderror"
                                                   placeholder="0"
                                                   required>
                                            <span class="prd-req-star">*</span>
                                        </div>
                                    </div>
                                    @error('qty')
                                        <span class="prd-field-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </fieldset>

                        <div class="prd-actions-bar prd-stock-actions">
                            <button type="submit" class="prd-bevel-btn" title="Add Stock">
                                <i class="fa-solid fa-circle-plus prd-icon-add"></i>
                                <span>Add Stock</span>
                            </button>
                            <a href="{{ route('dashboard.index', ['parent' => 'definitions']) }}" class="prd-bevel-btn" title="Exit">
                                <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                                <span>Exit</span>
                            </a>
                        </div>
                    </form>
                </div>

                <div x-show="activeTab === 'history'" @if($activeTab !== 'history') x-cloak @endif>
                    <fieldset class="prd-fieldset" style="margin-bottom:10px;">
                        <legend class="prd-legend">Stock History (In &amp; Out)</legend>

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
                                            $unit = $entry->location === 'Shop' ? 'Pieces' : 'Cartons';
                                        @endphp
                                        <tr>
                                            <td class="prd-center">{{ $index + 1 }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $colour->colour }}</td>
                                            <td>{{ $isOut ? 'Stock Out' : 'Stock In' }}</td>
                                            <td>{{ $entry->location }}</td>
                                            <td class="prd-right">{{ $formatQty($previous) }} {{ $unit }}</td>
                                            <td class="prd-right">{{ $formatQty($entry->qty) }} {{ $unit }}</td>
                                            <td class="prd-right">{{ $formatQty($entry->balance_after) }} {{ $unit }}</td>
                                            <td>{{ business_datetime($entry->created_at, 'd-F-Y h:i A') }}</td>
                                            <td>{{ $entry->user?->name ?? '-' }}</td>
                                            <td>{{ $entry->reason ?? ($isOut ? '-' : 'Stock In') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="prd-stock-history-empty">No stock history found for this colour.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </fieldset>

                    <div class="prd-actions-bar">
                        <a href="{{ route('dashboard.index', ['parent' => 'definitions']) }}" class="prd-bevel-btn" title="Exit">
                            <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                            <span>Exit</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
