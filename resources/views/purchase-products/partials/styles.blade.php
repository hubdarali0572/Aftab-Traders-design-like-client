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
