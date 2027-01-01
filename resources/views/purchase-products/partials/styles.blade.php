<style>
/* Extra styles for the Purchase Products module (reuses Products / Stock-Out base styles). */
.pp-head-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 6px;
}

.pp-head-row .prd-main-heading {
  margin: 0;
}

.pp-add-btn {
  min-width: 170px;
}

.pp-status-active {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: #16a34a;
  font-size: 11px;
  font-weight: 700;
}

.pp-status-deactive {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: #dc2626;
  font-size: 11px;
  font-weight: 700;
}

.prd-icon-btn.pp-icon-delete:hover {
  background: #fee2e2;
  border-color: #f87171;
  color: #b91c1c;
}

.pp-input-colour {
  width: 130px;
  flex: 0 0 130px;
}

/* Inline edit helpers */
.pp-edit-status-row {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin: 2px 0 8px;
  padding: 6px 10px;
  background: #f3f4f6;
  border: 1px solid #cbd5e1;
  box-shadow: inset 1px 1px 0 #ffffff;
}

.pp-edit-status-note {
  color: #6b7280;
  font-size: 11px;
}

.pp-edit-note {
  display: flex;
  align-items: center;
  gap: 8px;
  align-self: start;
  padding: 12px 14px;
  background: #eef2ff;
  border: 1px solid #c7d2fe;
  color: #3730a3;
  font-size: 12px;
}

/* Centered detail modal */
.pp-modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 1300;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 18px;
  background: rgba(15, 23, 42, 0.55);
  overflow-y: auto;
}

.pp-modal-dialog {
  width: 100%;
  max-width: 660px;
  margin: auto;
  box-shadow: 0 18px 45px rgba(0, 0, 0, 0.42);
}

.pp-modal-actions {
  justify-content: flex-end;
}

.pp-modal-dialog .pp-detail-grid {
  max-width: none;
}

/* Delete confirmation modal */
.pp-delete-modal {
  max-width: 470px;
}

.pp-delete-body {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 18px 18px 10px;
}

.pp-delete-icon-wrap {
  width: 46px;
  height: 46px;
  flex: 0 0 46px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: #fee2e2;
  color: #dc2626;
  font-size: 20px;
  border: 1px solid #fecaca;
}

.pp-delete-copy {
  min-width: 0;
}

.pp-delete-title {
  margin: 0 0 6px;
  font-size: 16px;
  font-weight: 700;
  color: #1f2937;
}

.pp-delete-message {
  margin: 0;
  font-size: 13px;
  line-height: 1.55;
  color: #4b5563;
}

.pp-delete-actions {
  display: flex;
  justify-content: flex-end;
  gap: 8px;
  padding: 0 18px 18px;
}

.pp-delete-confirm-btn {
  background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);
  border-color: #b91c1c;
  color: #ffffff;
}

.pp-delete-confirm-btn:hover {
  background: linear-gradient(180deg, #f87171 0%, #dc2626 100%);
  border-color: #991b1b;
  color: #ffffff;
}

/* Purchase entry strip: Product, Colour, CTNs, Pieces, Price, Total(Auto) + Add. */
.pp-stockout-entry-strip {
  grid-template-columns: minmax(220px, 2.2fr) minmax(120px, 1fr) minmax(80px, 0.6fr) minmax(80px, 0.6fr) minmax(100px, 0.8fr) minmax(120px, 0.9fr) auto;
}

.pp-stockout-entry-strip .prd-stockout-entry-field label {
  font-weight: 700;
}

.pp-pending-table td:nth-child(2) {
  font-size: 18px !important;
  font-weight: 700 !important;
}

/* Purchase Item Name (Product Name) field: large, bold, clear selected & dropdown text */
.pp-stockout-entry-strip .prd-stockout-entry-field.product label,
#pp_entry_product,
#pp_entry_product ~ div[x-show] > div {
  font-size: 20px !important;
  font-weight: 700 !important;
}

#pp_entry_product {
  height: 42px !important;
  line-height: 1.25 !important;
  padding: 6px 32px 6px 10px !important;
  color: #0f172a !important;
  letter-spacing: 0.01em;
}

.pp-stockout-entry-strip .prd-stockout-entry-field.product button[aria-label="Show product options"] {
  top: 47px !important;
  bottom: auto !important;
  height: 14px !important;
  min-height: 14px !important;
  right: 9px !important;
  font-size: 13px !important;
  line-height: 14px !important;
  color: #1e293b !important;
}

#pp_entry_product ~ div[x-show] {
  max-height: 320px !important;
  border-color: #64748b !important;
  box-shadow: 0 10px 24px rgba(15, 23, 42, 0.2) !important;
}

#pp_entry_product ~ div[x-show] > div {
  padding: 10px 12px !important;
  color: #0f172a !important;
  line-height: 1.3 !important;
  border-bottom: 1px solid #e2e8f0;
}

#pp_entry_product ~ div[x-show] > div:hover,
#pp_entry_product ~ div[x-show] > div.bg-amber-100 {
  background-color: #fde68a !important;
  color: #0f172a !important;
}

#pp_entry_product ~ div[x-show] > div.bg-amber-50 {
  background-color: #fef3c7 !important;
  color: #0f172a !important;
}

#pp_entry_product ~ div[x-show] > div.text-blue-700 {
  color: #1d4ed8 !important;
}

/* Pending table needs width for CTNs/Pieces/Price/Total columns. */
.prd-stockout-pending-table.pp-pending-table {
  min-width: 760px;
}

.pp-detail-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px 18px;
  margin: 10px 0 14px;
  max-width: 620px;
}

.pp-detail-item {
  display: flex;
  align-items: baseline;
  gap: 8px;
  font-size: 12px;
  border-bottom: 1px dotted #cbd5e1;
  padding: 4px 0;
}

.pp-detail-label {
  width: 110px;
  flex-shrink: 0;
  font-weight: 700;
  color: #374151;
}

.pp-detail-value {
  color: #111827;
  word-break: break-word;
}

@media (max-width: 991px) {
  .pp-stockout-entry-strip {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }
}

/* Save / password / print modals (match sale invoice look) */
.pp-save-modal,.pp-pw-modal{width:340px;background:#eceef1;border:2px solid #334155;box-shadow:0 20px 45px rgba(15,23,42,.35)}
.pp-pw-modal{width:360px}
.pp-save-modal-head{background:linear-gradient(90deg,#1f2937,#374151);color:#fff;padding:6px 10px;display:flex;align-items:center;justify-content:space-between;font-size:11px;font-weight:700}
.pp-save-modal-close{background:none;border:none;color:rgba(255,255,255,.8);cursor:pointer;padding:0 2px}
.pp-save-modal-close:hover{color:#fff}
.pp-save-modal-body{padding:20px}
.pp-save-modal-msg{display:flex;align-items:flex-start;gap:14px;margin-bottom:18px}
.pp-save-modal-icon{width:40px;height:40px;border:2px solid #15803d;border-radius:999px;display:flex;align-items:center;justify-content:center;color:#15803d;font-size:20px;flex-shrink:0;background:#f0fdf4}
.pp-save-modal-text{font-size:13px;font-weight:600;color:#0f172a;line-height:1.45;padding-top:2px}
.pp-save-modal-actions{display:flex;align-items:center;justify-content:center;gap:12px}
.pp-save-btn{min-width:80px;height:28px;padding:0 14px;border:1px solid #9ca3af;background:linear-gradient(180deg,#ffffff 0%,#e5e7eb 100%);font-size:12px;font-weight:600;color:#1f2937;border-radius:2px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px}
.pp-save-btn:hover{background:linear-gradient(180deg,#f8fafc 0%,#dbe4ee 100%)}
.pp-save-btn-no{border-color:#38bdf8;background:linear-gradient(180deg,#e0f2fe 0%,#bae6fd 100%)}
.pp-save-btn-wide{min-width:96px}
.pp-pw-modal-body{padding:16px}
.pp-pw-title{text-align:center;font-size:20px;font-weight:800;color:#334155;margin-bottom:12px;letter-spacing:-0.01em}
.pp-pw-error{margin-bottom:8px;padding:4px 8px;font-size:11px;font-weight:600;background:#fee2e2;border:1px solid #f87171;color:#b91c1c}
.pp-pw-row{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.pp-pw-label{font-size:12px;font-weight:700;color:#1e293b;white-space:nowrap}
.pp-pw-input{flex:1;min-width:0;height:28px;border:1px solid #7a8ea5;background:#fff;padding:0 8px;font-size:12px;color:#111827}
.pp-pw-input:focus{outline:none;border-color:#4b7bec;box-shadow:0 0 0 2px rgba(75,123,236,.15)}
.pp-pw-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px}

/* Purchase print preview (same professional style as sale invoice) */
.pp-print-overlay{align-items:flex-start;overflow-y:auto;padding:16px}
.pp-print-modal{width:100%;max-width:1100px;background:#fff;border:2px solid #1e3a5f;box-shadow:0 20px 50px rgba(15,23,42,.4);margin:auto}
.pp-print-head{background:#1e3a5f;color:#fff;padding:6px 12px;display:flex;align-items:center;justify-content:space-between;font-size:12px;font-weight:700}
.pp-print-sheet{background:#fff;color:#0f172a}
.pp-print-actions{display:flex;justify-content:flex-end;gap:8px;padding:10px 16px;border-top:1px solid #cbd5e1;background:#f8fafc}

@media print {
  @page { size: A4 portrait; margin: 8mm; }
  html, body {
    height: auto !important; min-height: 0 !important; overflow: visible !important;
    margin: 0 !important; padding: 0 !important; background: #fff !important;
  }
  .main-wrapper, .aftab-fixed-header, .no-print { display: none !important; }
  .pp-modal-overlay { display: none !important; }
  .pp-print-overlay {
    display: block !important; position: static !important; inset: auto !important;
    background: transparent !important; padding: 0 !important; margin: 0 !important;
    overflow: visible !important; height: auto !important; width: 100% !important;
  }
  .pp-print-modal { max-width: 100% !important; width: 100% !important; border: none !important; box-shadow: none !important; margin: 0 !important; }
  #purchase-print-sheet { padding: 0 !important; }
}

@media (max-width: 640px) {
  .pp-stockout-entry-strip {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .pp-stockout-entry-strip .prd-stockout-entry-field.product {
    grid-column: span 2;
  }

  .pp-detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
