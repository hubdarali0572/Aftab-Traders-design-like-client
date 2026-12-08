@extends('layout.master')

@section('title', 'Edit Purchase Product')

@section('content')
    @include('products.partials.styles')
    @include('purchase-products.partials.styles')

    <div x-data="{ headerTab: 'definitions', isMinimized: false }"
         x-show="headerTab === 'definitions'"
         @header-tab-changed.window="headerTab = $event.detail"
         class="products-window-wrapper">

        <div class="aftab-products-dialog prd-dialog-md">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Edit Purchase Product</span>
                </div>
                <div class="prd-title-controls">
                    <a href="{{ route('purchase-products.index') }}" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
            </div>

            <div class="prd-dialog-body">
                <div class="pp-head-row">
                    <h2 class="prd-main-heading">Edit Purchase Product</h2>
                </div>

                @include('includes.messages')

                <div class="pp-form-panel">
                    <h3 class="pp-form-title">Purchase Out Form</h3>

                    <form action="{{ route('purchase-products.update', $purchaseProduct) }}" method="POST" autocomplete="off">
                        @csrf
                        @method('PUT')

                        <div class="prd-add-form">
                            <div class="prd-add-form-main">
                                <div>
                                    <div class="prd-form-row prd-form-row-name">
                                        <label for="pp_product" class="prd-label">Items Name:</label>
                                        <div class="prd-control-wrap prd-name-wrap">
                                            <input id="pp_product"
                                                   type="text"
                                                   name="product"
                                                   value="{{ old('product', $purchaseProduct->product) }}"
                                                   class="prd-input @error('product') is-invalid @enderror"
                                                   maxlength="255"
                                                   required>
                                            <span class="prd-req-star">*</span>
                                        </div>
                                    </div>
                                    @error('product')
                                        <span class="prd-field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="prd-inline-fields">
                                    <div class="prd-inline-field">
                                        <label for="pp_quantity" class="prd-label prd-label-inline">Quantity:</label>
                                        <input id="pp_quantity"
                                               type="number"
                                               name="quantity"
                                               min="0"
                                               step="0.01"
                                               value="{{ old('quantity', $purchaseProduct->quantity) }}"
                                               class="prd-input prd-input-number prd-input-xs @error('quantity') is-invalid @enderror">
                                    </div>

                                    <div class="prd-inline-field">
                                        <label for="pp_ctns" class="prd-label prd-label-inline">Cartons:</label>
                                        <input id="pp_ctns"
                                               type="number"
                                               name="ctns"
                                               min="0"
                                               step="1"
                                               value="{{ old('ctns', $purchaseProduct->ctns) }}"
                                               class="prd-input prd-input-number prd-input-xs @error('ctns') is-invalid @enderror">
                                    </div>

                                    <div class="prd-inline-field">
                                        <label for="pp_pcs" class="prd-label prd-label-inline">Pics:</label>
                                        <input id="pp_pcs"
                                               type="number"
                                               name="pcs"
                                               min="0"
                                               step="1"
                                               value="{{ old('pcs', $purchaseProduct->pcs) }}"
                                               class="prd-input prd-input-number prd-input-xs @error('pcs') is-invalid @enderror">
                                    </div>

                                    <div class="prd-inline-field">
                                        <label for="pp_colour" class="prd-label prd-label-inline">Colour:</label>
                                        <input id="pp_colour"
                                               type="text"
                                               name="colour"
                                               maxlength="100"
                                               value="{{ old('colour', $purchaseProduct->colour) }}"
                                               class="prd-input prd-input-xs pp-input-colour @error('colour') is-invalid @enderror">
                                    </div>
                                </div>

                                <div class="prd-inline-fields">
                                    <div class="prd-inline-field prd-status-field">
                                        <label class="prd-label prd-label-inline">Status:</label>
                                        <label class="prd-status-check">
                                            <input type="hidden" name="is_active" value="0">
                                            <input id="pp_is_active"
                                                   type="checkbox"
                                                   name="is_active"
                                                   value="1"
                                                   class="prd-checkbox"
                                                   {{ old('is_active', $purchaseProduct->is_active ? '1' : '0') == '1' ? 'checked' : '' }}>
                                            <span class="prd-status-text">Active / De-Active</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="prd-actions-bar prd-add-actions">
                                <button type="submit" class="prd-bevel-btn" title="Update">
                                    <i class="fa-solid fa-floppy-disk prd-icon-save"></i>
                                    <span>Update</span>
                                </button>
                                <a href="{{ route('purchase-products.index') }}" class="prd-bevel-btn" title="Cancel">
                                    <i class="fa-solid fa-rotate-left prd-icon-refresh"></i>
                                    <span>Cancel</span>
                                </a>
                                <a href="{{ route('purchase-products.show', $purchaseProduct) }}" class="prd-bevel-btn" title="View">
                                    <i class="fa-solid fa-eye prd-icon-refresh"></i>
                                    <span>View</span>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
