@extends('layout.master')

@section('title', 'Customer Product Transaction History')

@section('content')
    @include('products.partials.styles')
    @include('products.partials.report-styles')

    @php
        $formatQty = static fn ($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.') ?: '0';
        $fromDate = request('from_date') ? \Illuminate\Support\Carbon::parse(request('from_date'))->format('d-F-Y') : 'Any date';
        $toDate = request('to_date') ? \Illuminate\Support\Carbon::parse(request('to_date'))->format('d-F-Y') : 'Any date';
        $backUrl = route('products.history', [
            'product_id' => $product->id,
            'from_date' => request('from_date'),
            'to_date' => request('to_date'),
            'search' => 1,
        ]);
    @endphp

    <div x-data="{ headerTab: 'main-menu' }"
         @header-tab-changed.window="headerTab = $event.detail"
         class="prd-report-window">

        <div class="prd-report-content">
            <div class="prd-report-toolbar prd-report-no-print">
                <div class="prd-report-toolbar-title">Customer Product Transaction History</div>
                <div class="prd-report-toolbar-actions">
                    <button type="button" onclick="window.print()" class="prd-report-btn">
                        <i class="fa-solid fa-print"></i>
                        <span>Print</span>
                    </button>
                    <a href="{{ $backUrl }}" class="prd-report-btn">
                        <i class="fa-solid fa-xmark"></i>
                        <span>Back</span>
                    </a>
                </div>
            </div>

            <div class="prd-report-sheet">
                <div class="prd-report-header">
                    <div class="prd-report-brand">
                        <div class="prd-report-brand-name">AFTAB TRADERS</div>
                        <div class="prd-report-brand-sub">Deals in Whole sales</div>
                    </div>

                    <div class="prd-report-summary">
                        <div class="prd-report-summary-title">Customer History</div>
                        <table class="prd-report-summary-table">
                            <tr>
                                <td>Customer Name:</td>
                                <td>{{ $account->name }}</td>
                            </tr>
                            <tr>
                                <td>Date Range:</td>
                                <td>{{ $fromDate }} &ndash; {{ $toDate }}</td>
                            </tr>
                            <tr>
                                <td>Qty Purchased:</td>
                                <td>{{ $formatQty($totalQuantity) }}</td>
                            </tr>
                            <tr>
                                <td>Total Invoices:</td>
                                <td>{{ $invoiceCount }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="prd-report-section-title">Individual Invoice Transactions &mdash; {{ $product->name }}</div>

                <div class="prd-report-table-wrap">
                    <table class="prd-report-table">
                        <thead>
                            <tr>
                                <th class="prd-center" style="width:56px;">Sr#</th>
                                <th>Date &amp; Time</th>
                                <th>Invoice Number</th>
                                <th>Product</th>
                                <th class="prd-right">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $index => $item)
                                <tr class="{{ $loop->odd ? 'prd-report-row-green' : 'prd-report-row-white' }}">
                                    <td class="prd-center">{{ $transactions->firstItem() + $index }}</td>
                                    <td>{{ business_datetime($item->invoice->created_at, 'd-F-Y h:i A') }}</td>
                                    <td>
                                        <a class="prd-report-link" href="{{ route('sale-invoices.show', $item->invoice) }}">
                                            INV-{{ str_pad((string) $item->sale_invoice_id, 3, '0', STR_PAD_LEFT) }}
                                        </a>
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td class="prd-right">{{ $formatQty($item->qty) }} {{ strtoupper($item->type) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="prd-report-empty">No matching invoice transactions were found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($transactions->count())
                    <div class="prd-report-pagination prd-report-no-print">
                        {{ $transactions->links() }}
                    </div>
                @endif

                <div class="prd-report-bottom">
                    <div class="prd-report-contact">
                        <div>Phone: 042-37376005, 37635891</div>
                        <div>Mobile: 0300-9454729</div>
                        <div>Email: danishaftab2930@gmail.com</div>
                        <div>Web: www.powerlights.com.pk</div>
                        <div>38-B Subhan Allah Market, Pari Mehal, Shah Alam Lhr.</div>
                        <div class="prd-report-signature">Signature</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
