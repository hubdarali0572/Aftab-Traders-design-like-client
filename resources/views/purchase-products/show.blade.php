@extends('layout.master')

@section('title', 'Purchase Product Detail')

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
                    <span class="prd-title-text">AFTAB TRADERS | Purchase Product Detail</span>
                </div>
                <div class="prd-title-controls">
                    <a href="{{ route('purchase-products.index') }}" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
            </div>

            <div class="prd-dialog-body">
                <div class="pp-head-row">
                    <h2 class="prd-main-heading">Purchase Product Detail</h2>
                    <span class="prd-code">Code: {{ $purchaseProduct->id }}</span>
                </div>

                @include('includes.messages')

                <div class="pp-detail-grid">
                    <div class="pp-detail-item">
                        <span class="pp-detail-label">Product:</span>
                        <span class="pp-detail-value">{{ $purchaseProduct->product }}</span>
                    </div>
                    <div class="pp-detail-item">
                        <span class="pp-detail-label">Quantity:</span>
                        <span class="pp-detail-value">{{ number_format((float) $purchaseProduct->quantity, 2) }}</span>
                    </div>
                    <div class="pp-detail-item">
                        <span class="pp-detail-label">Cartons:</span>
                        <span class="pp-detail-value">{{ $purchaseProduct->ctns }}</span>
                    </div>
                    <div class="pp-detail-item">
                        <span class="pp-detail-label">Pics:</span>
                        <span class="pp-detail-value">{{ $purchaseProduct->pcs }}</span>
                    </div>
                    <div class="pp-detail-item">
                        <span class="pp-detail-label">Colour:</span>
                        <span class="pp-detail-value">{{ $purchaseProduct->colour ?: '-' }}</span>
                    </div>
                    <div class="pp-detail-item">
                        <span class="pp-detail-label">Status:</span>
                        <span class="pp-detail-value">
                            @if ($purchaseProduct->is_active)
                                <span class="pp-status-active"><i class="fa-solid fa-circle-check"></i><span>Active</span></span>
                            @else
                                <span class="pp-status-deactive"><i class="fa-solid fa-circle-xmark"></i><span>Deactive</span></span>
                            @endif
                        </span>
                    </div>
                    <div class="pp-detail-item">
                        <span class="pp-detail-label">Created:</span>
                        <span class="pp-detail-value">{{ optional($purchaseProduct->created_at)->format('d-m-Y h:i A') ?: '-' }}</span>
                    </div>
                    <div class="pp-detail-item">
                        <span class="pp-detail-label">Updated:</span>
                        <span class="pp-detail-value">{{ optional($purchaseProduct->updated_at)->format('d-m-Y h:i A') ?: '-' }}</span>
                    </div>
                </div>

                <div class="prd-actions-bar prd-add-actions">
                    <a href="{{ route('purchase-products.edit', $purchaseProduct) }}" class="prd-bevel-btn" title="Edit">
                        <i class="fa-solid fa-pen-to-square prd-icon-refresh"></i>
                        <span>Edit</span>
                    </a>
                    <a href="{{ route('purchase-products.index') }}" class="prd-bevel-btn" title="Back">
                        <i class="fa-solid fa-arrow-left prd-icon-refresh"></i>
                        <span>Back</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
