@extends('layout.master')

@section('title', 'Purchase Invoice')

@push('style')
<style>
    .phi-window { background:#d8e2ee; min-height:calc(100vh - 115px); padding:16px; font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; }
    .phi-sheet { max-width:1000px; margin:0 auto; background:#fff; border:1px solid #64748b; box-shadow:0 4px 12px rgba(15,23,42,.12); padding:20px 28px; color:#0f172a; }
    .phi-btn { background:linear-gradient(to bottom,#f8fafc,#dbe4ee); border:1px solid #8fa3ba; border-radius:2px; height:28px; padding:0 14px; font-size:11px; font-weight:600; color:#1e293b; display:inline-flex; align-items:center; gap:6px; cursor:pointer; text-decoration:none; }
    .phi-btn:hover { background:linear-gradient(to bottom,#fff,#e2e8f0); }
    .phi-table { width:100%; border-collapse:collapse; font-size:12px; }
    .phi-table th { background:#0b3d75; color:#fff; font-weight:700; padding:5px 8px; border:1px solid #0b3d75; text-align:left; }
    .phi-table td { padding:5px 8px; border:1px solid #475569; color:#0f172a; }
    @media print {
        @page { size:A4 portrait; margin:8mm; }
        html,body,.main-wrapper,.page-wrapper,.page-content,.app-workspace-canvas,.phi-window { height:auto !important; min-height:0 !important; overflow:visible !important; margin:0 !important; padding:0 !important; background:#fff !important; border:none !important; box-shadow:none !important; }
        .aftab-fixed-header,.no-print { display:none !important; }
        .phi-sheet { margin:0 !important; padding:8px 12px !important; border:none !important; box-shadow:none !important; max-width:100% !important; }
    }
</style>
@endpush

@section('content')
<div class="phi-window">
    <div class="no-print" style="max-width:1000px;margin:0 auto 10px;display:flex;justify-content:flex-end;gap:8px;">
        <button type="button" class="phi-btn" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
        <a href="{{ route('reports.purchase-history') }}" class="phi-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="phi-sheet">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:24px;margin-bottom:16px;">
            <div style="width:50%;">
                <div style="background:#0b3d75;color:#fff;text-align:center;padding:10px 16px;font-size:28px;font-weight:800;letter-spacing:.02em;">AFTAB TRADERS</div>
                <div style="text-align:center;margin-top:2px;font-size:24px;line-height:1;font-weight:900;letter-spacing:.24em;color:#fff;-webkit-text-stroke:1.5px #1e293b;transform:scaleX(1.08);">POWER<sup style="font-size:10px;font-weight:700;letter-spacing:normal;-webkit-text-stroke:0 #1e293b;">Ar</sup></div>
                <div style="margin-top:4px;text-align:center;font-size:11px;font-weight:700;color:#334155;text-transform:uppercase;">Stock Receiving / Purchase Record</div>
            </div>
            <div style="width:42%;">
                <div style="background:#0b3d75;color:#fff;text-align:center;padding:4px 12px;font-size:14px;font-weight:700;margin-bottom:6px;">Purchase Invoice</div>
                <table style="width:100%;font-size:12px;border-collapse:collapse;">
                    <tr><td style="font-weight:700;width:110px;padding:2px 0;">Purchase No:</td><td style="font-weight:700;">#{{ $purchase->id }}</td></tr>
                    <tr><td style="font-weight:700;padding:2px 0;">Date:</td><td>{{ optional($purchase->created_at)->timezone(config('app.business_timezone', 'Asia/Karachi'))->format('d-m-Y h:i A') }}</td></tr>
                    <tr><td style="font-weight:700;padding:2px 0;">Entered By:</td><td style="text-transform:uppercase;">{{ $purchase->user->name ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;background:#6b7280;color:#fff;padding:4px 8px;font-size:12px;font-weight:700;margin-bottom:2px;">
            <div>Product</div>
            <div style="text-align:center;">Colour</div>
            <div style="text-align:right;">Purchase Qty</div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;padding:8px 8px;font-size:14px;font-weight:800;text-transform:uppercase;border-bottom:1px solid #cbd5e1;margin-bottom:14px;color:#0f172a;">
            <div>{{ $purchase->product }}</div>
            <div style="text-align:center;">{{ $purchase->colour ?: '-' }}</div>
            <div style="text-align:right;">{{ number_format((float)$purchase->ctns, 0) }} CTN / {{ number_format((float)$purchase->pcs, 0) }} PCS</div>
        </div>

        <table class="phi-table">
            <thead>
                <tr>
                    <th style="width:50px;text-align:center;">Sr#</th>
                    <th>Location</th>
                    <th style="width:80px;text-align:center;">Unit</th>
                    <th style="width:130px;text-align:right;">Previous Qty</th>
                    <th style="width:120px;text-align:right;">Added Qty</th>
                    <th style="width:120px;text-align:right;">Total Qty</th>
                    <th style="width:130px;text-align:right;">Current Qty</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lines as $index => $line)
                    <tr>
                        <td style="text-align:center;font-weight:700;">{{ $index + 1 }}</td>
                        <td style="font-weight:600;">{{ $line['location'] === 'Godown' ? 'Godown (Cartons)' : 'Shop (PCS)' }}</td>
                        <td style="text-align:center;font-weight:700;">{{ $line['unit'] }}</td>
                        <td style="text-align:right;">{{ $line['previous_qty'] !== null ? number_format((float)$line['previous_qty'], 2) . ' ' . $line['unit'] : '-' }}</td>
                        <td style="text-align:right;font-weight:700;">{{ number_format((float)$line['added_qty'], 2) }} {{ $line['unit'] }}</td>
                        <td style="text-align:right;">{{ $line['total_qty'] !== null ? number_format((float)$line['total_qty'], 2) . ' ' . $line['unit'] : '-' }}</td>
                        <td style="text-align:right;font-weight:700;">{{ $line['current_qty'] !== null ? number_format((float)$line['current_qty'], 2) . ' ' . $line['unit'] : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;padding:16px;color:#64748b;">No stock movement lines found for this purchase.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-top:18px;font-size:12px;">
            <div style="color:#475569;">
                <div style="font-weight:700;color:#0f172a;">AFTAB TRADERS</div>
                <div>Purchase stock entry record</div>
                <div style="font-size:11px;margin-top:2px;">Godown stock in <strong>Cartons</strong>, Shop stock in <strong>PCS</strong>.</div>
                <div style="font-size:11px;margin-top:2px;">Previous/Total show stock at the time of this purchase. Current shows latest available stock.</div>
            </div>
            <div style="text-align:right;">
                <div style="margin-bottom:30px;font-size:11px;color:#475569;">
                    Total Added (Godown/Cartons): <strong style="color:#0f172a;">{{ number_format((float)$purchase->ctns, 2) }}</strong><br>
                    Total Added (Shop/PCS): <strong style="color:#0f172a;">{{ number_format((float)$purchase->pcs, 2) }}</strong>
                </div>
                <div style="width:180px;border-top:1px solid #1e293b;text-align:center;padding-top:4px;font-weight:700;font-size:11px;">Authorized Signature</div>
            </div>
        </div>
    </div>
</div>
@endsection

