@extends('layout.master')

@section('title', 'Sale Invoice Details')

@section('content')
    @include('products.partials.styles')
    @include('products.partials.report-styles')
    <style>
        .si-show-window .prd-report-brand-sub { display:none; }
        .si-show-power {
            text-align:center;
            margin-top:2px;
            font-size:24px;
            line-height:1;
            font-weight:900;
            letter-spacing:0.24em;
            color:#fff;
            -webkit-text-stroke:1.5px #1e293b;
            transform:scaleX(1.08);
            user-select:none;
        }
        .si-show-power-ar {
            font-size:10px;
            font-weight:700;
            letter-spacing:normal;
            -webkit-text-stroke:0 #1e293b;
        }
        .si-show-window .prd-report-summary-table td:first-child { width: 34%; }
    </style>

    @php
        $formatQty = static fn ($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.') ?: '0';
        $money = static fn ($value) => number_format((float) $value, 2);
        $status = $due <= 0 ? 'Paid' : ($paid > 0 ? 'Partially Paid' : 'Unpaid');
        $invoiceLabel = $saleInvoice->invoice_type === 'retail' ? 'Retail Sale Invoice' : 'Sale Invoice';
        $backUrl = url()->previous();
    @endphp

    <div x-data="{ headerTab: 'main-menu' }"
         @header-tab-changed.window="headerTab = $event.detail"
         class="prd-report-window si-show-window">

        <div class="prd-report-content">
            <div class="prd-report-toolbar prd-report-no-print">
                <div class="prd-report-toolbar-title">{{ $invoiceLabel }} Details</div>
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
                        <div class="si-show-power">
                            POWER<sup class="si-show-power-ar">Ar</sup>
                        </div>
                    </div>

                    <div class="prd-report-summary">
                        <div class="prd-report-summary-title">{{ $invoiceLabel }}</div>
                        <table class="prd-report-summary-table">
                            <tr>
                                <td>Invoice No:</td>
                                <td>{{ $saleInvoice->id }}</td>
                            </tr>
                            <tr>
                                <td>Date &amp; Time:</td>
                                <td>{{ business_datetime($saleInvoice->created_at, 'd-F-Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <td>User Name:</td>
                                <td>{{ strtoupper($saleInvoice->user?->name ?? 'N/A') }}</td>
                            </tr>
                            <tr>
                                <td>Teller Name:</td>
                                <td>{{ $saleInvoice->teller_name ?: '' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="prd-report-customer-head">
                    <div>Customer ID</div>
                    <div>Customer Name</div>
                    <div>City</div>
                </div>
                <div class="prd-report-customer-values">
                    <div>{{ $saleInvoice->retail_customer_id ?: $saleInvoice->account_id ?: '-' }}</div>
                    <div>{{ $saleInvoice->customer_name }}</div>
                    <div>{{ $saleInvoice->account?->city ?: '-' }}</div>
                </div>

                <div class="prd-report-table-wrap">
                    <table class="prd-report-table">
                        <thead>
                            <tr>
                                <th class="prd-center" style="width:48px;">Sr#</th>
                                <th class="prd-center" style="width:64px;">Qty</th>
                                <th class="prd-center" style="width:90px;">Type</th>
                                <th>Product Name</th>
                                <th>Colour</th>
                                <th class="prd-right" style="width:100px;">Rate</th>
                                <th class="prd-right" style="width:120px;">T.Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($saleInvoice->items as $index => $item)
                                <tr class="{{ $loop->odd ? 'prd-report-row-green' : 'prd-report-row-white' }}">
                                    <td class="prd-center">{{ $index + 1 }}</td>
                                    <td class="prd-center">{{ $formatQty($item->qty) }}</td>
                                    <td class="prd-center">{{ strtoupper($item->type) }}</td>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->colour ?: '—' }}</td>
                                    <td class="prd-right">{{ $money($item->rate) }}</td>
                                    <td class="prd-right">{{ $money($item->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="prd-report-empty">No products were added to this invoice.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="prd-report-bottom">
                    <div class="prd-report-contact">
                        <div>Phone: 042-37376005, 37635891</div>
                        <div>Mobile: 0300-9454729</div>
                        <div>Email: danishaftab2930@gmail.com</div>
                        <div>Web: www.powerlights.com.pk</div>
                        <div>38-B Subhan Allah Market, Pari Mehal, Shah Alam Lhr.</div>
                        <div class="prd-report-packing">
                            Total Packing: CTN: {{ $formatQty($saleInvoice->total_ctns) }} , PCS: {{ $formatQty($saleInvoice->total_pcs) }}
                        </div>
                        <div class="prd-report-signature">Signature</div>
                    </div>

                    <div class="prd-report-totals">
                        <div class="prd-report-total-row">
                            <span>Total Amount:</span>
                            <span>{{ $money($saleInvoice->total_amount) }}</span>
                        </div>
                        <div class="prd-report-total-row">
                            <span>Discount:</span>
                            <span>{{ $money($saleInvoice->discount) }}</span>
                        </div>
                        <div class="prd-report-total-row">
                            <span>Tax:</span>
                            <span>0.00</span>
                        </div>
                        <div class="prd-report-total-row">
                            <span>Other Amount:</span>
                            <span>{{ $money($saleInvoice->other_expenses) }}</span>
                        </div>
                        <div class="prd-report-total-row">
                            <span>Grand Total:</span>
                            <span>{{ $money($saleInvoice->grand_total) }}</span>
                        </div>
                        <div class="prd-report-total-row">
                            <span>Adj. Amount:</span>
                            <span>{{ $money($saleInvoice->adj_amount) }}</span>
                        </div>
                        <div class="prd-report-total-row is-net">
                            <span>Net Amount:</span>
                            <span>{{ $money($saleInvoice->net_amount) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
