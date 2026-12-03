<style>
    /* ============================================================
       Shared report-sheet design
       Used by Customer History and Sale Invoice Details so they
       match the existing Aftab Traders report layout.
       ============================================================ */
    .prd-report-window {
        background-color: #d8e2ee;
        min-height: calc(100vh - 115px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .prd-report-content {
        flex: 1;
    }

    .prd-report-toolbar {
        background-color: #cfdbe8;
        border-bottom: 1px solid #94a3b8;
        padding: 8px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 12px;
        color: #1e293b;
    }

    .prd-report-toolbar-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    .prd-report-toolbar-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .prd-report-btn {
        background: linear-gradient(to bottom, #f8fafc, #dbe4ee);
        border: 1px solid #8fa3ba;
        border-radius: 2px;
        height: 28px;
        padding: 0 14px;
        font-size: 11px;
        font-weight: 600;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
    }

    .prd-report-btn:hover {
        background: linear-gradient(to bottom, #ffffff, #e2e8f0);
        border-color: #64748b;
        color: #1e293b;
        text-decoration: none;
    }

    .prd-report-sheet {
        background-color: #ffffff;
        border: 1px solid #64748b;
        margin: 12px auto;
        width: 100%;
        max-width: 1100px;
        padding: 20px 28px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .prd-report-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 16px;
    }

    .prd-report-brand {
        width: 50%;
    }

    .prd-report-brand-name {
        background-color: #0b3d75;
        color: #ffffff;
        text-align: center;
        padding: 8px 16px;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: 0.025em;
    }

    .prd-report-brand-sub {
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        margin-top: 4px;
    }

    .prd-report-summary {
        width: 42%;
    }

    .prd-report-summary-title {
        background-color: #0b3d75;
        color: #ffffff;
        text-align: center;
        padding: 4px 12px;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .prd-report-summary-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .prd-report-summary-table td {
        padding: 2px 0;
        vertical-align: top;
    }

    .prd-report-summary-table td:first-child {
        width: 38%;
        font-weight: 700;
        white-space: nowrap;
        color: #1e293b;
    }

    .prd-report-summary-table td:last-child {
        font-weight: 600;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .prd-report-customer-head {
        display: grid;
        grid-template-columns: 2fr 7fr 3fr;
        background-color: #6b7280;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 8px;
        margin-top: 4px;
    }

    .prd-report-customer-head > div:nth-child(2) {
        text-align: center;
    }

    .prd-report-customer-head > div:nth-child(3) {
        text-align: right;
    }

    .prd-report-customer-values {
        display: grid;
        grid-template-columns: 2fr 7fr 3fr;
        padding: 4px 8px;
        margin-bottom: 12px;
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
        color: #0f172a;
    }

    .prd-report-customer-values > div {
        overflow-wrap: anywhere;
    }

    .prd-report-customer-values > div:nth-child(2) {
        text-align: center;
    }

    .prd-report-customer-values > div:nth-child(3) {
        text-align: right;
    }

    .prd-report-section-title {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin: 4px 0 6px;
    }

    .prd-report-table-wrap {
        overflow-x: auto;
        margin-bottom: 16px;
    }

    .prd-report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .prd-report-table thead th {
        background-color: #0b3d75;
        color: #ffffff;
        font-weight: 700;
        padding: 5px 8px;
        border: 1px solid #0b3d75;
        text-align: left;
    }

    .prd-report-table tbody td {
        padding: 4px 8px;
        border: 1px solid #475569;
        color: #0f172a;
        font-weight: 500;
    }

    .prd-report-table tbody tr.prd-report-row-green {
        background-color: #4ade80;
    }

    .prd-report-table tbody tr.prd-report-row-white {
        background-color: #ffffff;
    }

    .prd-report-table th.prd-center,
    .prd-report-table td.prd-center {
        text-align: center;
    }

    .prd-report-table th.prd-right,
    .prd-report-table td.prd-right {
        text-align: right;
    }

    .prd-report-table .prd-report-empty {
        text-align: center;
        padding: 14px 8px;
        color: #475569;
        font-weight: 600;
    }

    .prd-report-link {
        color: #0b3d75;
        font-weight: 700;
        text-decoration: underline;
    }

    .prd-report-link:hover {
        color: #1d4ed8;
    }

    .prd-report-bottom {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        font-size: 12px;
    }

    .prd-report-contact {
        display: flex;
        flex-direction: column;
        gap: 1px;
        color: #334155;
    }

    .prd-report-contact .prd-report-packing {
        margin-top: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }

    .prd-report-signature {
        width: 160px;
        border-top: 1px solid #1e293b;
        text-align: center;
        font-size: 11px;
        font-weight: 700;
        padding-top: 2px;
        margin-top: 34px;
    }

    .prd-report-totals {
        width: 260px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 12px;
    }

    .prd-report-total-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        color: #0f172a;
    }

    .prd-report-total-row span:first-child {
        font-weight: 700;
    }

    .prd-report-total-row span:last-child {
        font-variant-numeric: tabular-nums;
    }

    .prd-report-total-row.is-net {
        border-top: 1px solid #94a3b8;
        border-bottom: 1px solid #94a3b8;
        padding: 4px 0;
        font-size: 13px;
        font-weight: 700;
    }

    .prd-report-total-row.is-due span {
        color: #b91c1c;
    }

    .prd-report-pagination {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
        font-size: 11px;
        color: #475569;
    }

    .prd-report-pagination nav {
        width: 100%;
    }

    .prd-report-pagination .pagination {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 4px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .prd-report-pagination .page-item .page-link {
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

    .prd-report-pagination .page-item.active .page-link {
        background: #0b3d75;
        border-color: #082e59;
        color: #ffffff;
    }

    .prd-report-pagination .page-item.disabled .page-link {
        opacity: 0.5;
    }

    @media (max-width: 991px) {
        .prd-report-sheet {
            padding: 16px 18px;
        }
    }

    @media (max-width: 767px) {
        .prd-report-toolbar {
            align-items: flex-start;
        }

        .prd-report-sheet {
            margin: 8px;
            padding: 12px;
        }

        .prd-report-header {
            flex-direction: column;
            gap: 12px;
        }

        .prd-report-brand,
        .prd-report-summary {
            width: 100%;
        }

        .prd-report-customer-head,
        .prd-report-customer-values {
            grid-template-columns: 1fr 1fr;
        }

        .prd-report-customer-head > div:nth-child(3),
        .prd-report-customer-values > div:nth-child(3) {
            display: none;
        }

        .prd-report-customer-head > div:nth-child(2),
        .prd-report-customer-values > div:nth-child(2) {
            text-align: right;
        }

        .prd-report-table {
            min-width: 620px;
        }

        .prd-report-bottom {
            flex-direction: column;
        }

        .prd-report-totals {
            width: 100%;
        }

        .prd-report-pagination .pagination {
            justify-content: center;
        }
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        html,
        body,
        .main-wrapper,
        .page-wrapper,
        .page-content,
        .app-workspace-canvas,
        .prd-report-window {
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            background-color: #ffffff !important;
            border: none !important;
            box-shadow: none !important;
        }

        .aftab-fixed-header,
        .prd-report-toolbar,
        .prd-report-no-print {
            display: none !important;
        }

        .prd-report-sheet {
            margin: 0 !important;
            padding: 8px 12px !important;
            border: none !important;
            box-shadow: none !important;
            max-width: 100% !important;
        }

        .prd-report-table tbody tr.prd-report-row-green {
            background-color: #ffffff !important;
        }
    }
</style>
