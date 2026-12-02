@extends('layout.master')

@section('title', 'Stock-OUT')

@section('content')
    @include('products.partials.styles')

    <div x-data="{ headerTab: 'definitions', isMinimized: false }"
         @header-tab-changed.window="if ($event.detail !== 'definitions') { window.location.href = '{{ route('products.index') }}'; }"
         x-show="headerTab === 'definitions'"
         class="products-window-wrapper">

        <div class="aftab-products-dialog prd-dialog-sm">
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
                <h2 class="prd-main-heading">Stock-OUT</h2>
                @include('includes.messages')

                <form action="{{ route('products.stock-out.store', [$product, $colour]) }}"
                      method="POST"
                      autocomplete="off">
                    @csrf

                    <fieldset class="prd-fieldset prd-stock-fieldset">
                        <legend class="prd-legend">Stock-OUT Details</legend>

                        <div class="prd-stock-form">
                            <div class="prd-row">
                                <label for="stock_out_product" class="prd-label">Product Name:</label>
                                <div class="prd-control-wrap">
                                    <input id="stock_out_product"
                                           type="text"
                                           value="{{ $product->name }}"
                                           class="prd-input prd-readonly"
                                           readonly
                                           tabindex="-1">
                                </div>
                            </div>

                            <div class="prd-row">
                                <label for="stock_out_colour" class="prd-label">Colour Name:</label>
                                <div class="prd-control-wrap">
                                    <input id="stock_out_colour"
                                           type="text"
                                           value="{{ $colour->colour }}"
                                           class="prd-input prd-readonly"
                                           readonly
                                           tabindex="-1">
                                </div>
                            </div>

                            <div class="prd-row">
                                <label for="stock_out_location" class="prd-label">Location:</label>
                                <div class="prd-control-wrap">
                                    <select id="stock_out_location"
                                            name="location"
                                            class="prd-select @error('location') is-invalid @enderror"
                                            required>
                                        <option value="Godown" @selected(old('location', 'Godown') === 'Godown')>Godown</option>
                                        <option value="Shop" @selected(old('location') === 'Shop')>Shop</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <div class="prd-row">
                                    <label for="stock_out_qty" class="prd-label">Stock-OUT Qty:</label>
                                    <div class="prd-control-wrap">
                                        <input id="stock_out_qty"
                                               type="number"
                                               name="qty"
                                               min="0.01"
                                               step="0.01"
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

                            <div>
                                <div class="prd-row">
                                    <label for="stock_out_reason" class="prd-label">Reason:</label>
                                    <div class="prd-control-wrap">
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
                                </div>
                                @error('reason')
                                    <span class="prd-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <p class="prd-stock-hint">
                                Available &mdash; Godown: <strong>{{ rtrim(rtrim(number_format((float) $colour->qty_godown, 2, '.', ''), '0'), '.') ?: '0' }}</strong>,
                                Shop: <strong>{{ rtrim(rtrim(number_format((float) $colour->qty_shop, 2, '.', ''), '0'), '.') ?: '0' }}</strong>
                            </p>
                        </div>
                    </fieldset>

                    <div class="prd-actions-bar prd-stock-actions">
                        <button type="submit" class="prd-bevel-btn" title="Remove Stock">
                            <i class="fa-solid fa-circle-minus prd-icon-remove"></i>
                            <span>Remove Stock</span>
                        </button>
                        <a href="{{ route('products.detail', $product) }}" class="prd-bevel-btn" title="Exit">
                            <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                            <span>Exit</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
