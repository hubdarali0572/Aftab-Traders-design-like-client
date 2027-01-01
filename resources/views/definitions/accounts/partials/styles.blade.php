<style>
/* Dedicated Styles for Accounts Management (100% Reference Match + Fully Responsive) */
.accounts-window-wrapper,
.accounts-window-wrapper * {
  box-sizing: border-box;
}

.accounts-window-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
  margin: 6px 0 16px;
}

.aftab-accounts-dialog {
  width: 100%;
  max-width: none;
  background-color: #eaedf1;
  border: 1px solid #3f444d;
  box-shadow: 0 8px 28px rgba(0, 0, 0, 0.28);
  border-radius: 3px;
  overflow: hidden;
  font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
}

/* Dark Metallic Title Bar */
.acc-titlebar {
  background: linear-gradient(180deg, #52565e 0%, #31343a 52%, #26292e 100%);
  min-height: 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 4px 8px 4px 10px;
  border-bottom: 1px solid #1c1e22;
  user-select: none;
}

.acc-title-left {
  display: flex;
  align-items: center;
  gap: 7px;
  min-width: 0;
  flex: 1 1 auto;
}

.acc-title-icon {
  color: #f87171;
  font-size: 13px;
  flex-shrink: 0;
  display: inline-flex;
  align-items: center;
}

.acc-title-text {
  color: #f8fafc;
  font-size: 25px;
  font-weight: 600;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.acc-title-controls {
  display: inline-flex;
  align-items: center;
  gap: 2px;
  flex-shrink: 0;
}

.acc-ctrl-btn {
  width: 22px;
  height: 19px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: transparent;
  border: 1px solid transparent;
  color: #e5e7eb;
  font-size: 11px;
  cursor: pointer;
  border-radius: 2px;
  padding: 0;
}

.acc-ctrl-btn:hover {
  background: rgba(255, 255, 255, 0.14);
  border-color: rgba(255, 255, 255, 0.2);
}

.acc-ctrl-close:hover {
  background: #dc2626;
  border-color: #b91c1c;
  color: #ffffff;
}

/* Body */
.acc-dialog-body {
  background-color: #eaedf1;
  padding: 10px 14px 14px;
}

.acc-main-heading {
  text-align: center;
  font-size: 25px;
  font-weight: 700;
  color: #4b5563;
  margin: 0 0 8px;
  user-select: none;
}

/* Fieldset */
.acc-fieldset {
  border: 1px solid #cbd5e1;
  background: #f3f4f6;
  padding: 10px 14px 12px;
  margin: 0 0 10px;
  min-width: 0;
  box-shadow: inset 1px 1px 0 #ffffff;
}

.acc-legend {
  width: auto;
  padding: 0 6px;
  margin: 0;
  font-size: 20px;
  font-weight: 600;
  color: #374151;
  float: none;
}

.acc-details-grid {
  display: grid;
  grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
  gap: 18px;
  align-items: start;
}

.acc-left-col,
.acc-right-col {
  display: flex;
  flex-direction: column;
  gap: 5px;
  min-width: 0;
}

.acc-row {
  display: flex;
  align-items: center;
  gap: 8px;
  width: 100%;
}

.acc-row-top {
  align-items: flex-start;
}

.acc-row-top .acc-label {
  padding-top: 4px;
}

.acc-split-row {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 5px 10px;
  width: 100%;
}

.acc-split-half {
  display: flex;
  align-items: center;
  gap: 8px;
  flex: 1 1 240px;
  min-width: 0;
}

.acc-label {
  width: 112px;
  min-width: max-content;
  flex-shrink: 0;
  text-align: right;
  font-size: 12px;
  font-weight: 500;
  color: #1f2937;
  margin: 0;
  user-select: none;
  white-space: nowrap;
}

.acc-label-sm {
  width: 96px;
  min-width: max-content;
}

.acc-label-right-col {
  width: 138px;
  min-width: max-content;
}

.acc-control-wrap {
  display: flex;
  align-items: center;
  gap: 5px;
  flex: 1 1 auto;
  min-width: 0;
  flex-wrap: wrap;
}

.acc-input,
.acc-select {
  flex: 1 1 0%;
  width: 100%;
  min-width: 0;
  height: 24px;
  padding: 2px 6px;
  font-size: 12px;
  color: #111827;
  background-color: #ffffff;
  border: 1px solid #9ca3af;
  border-radius: 0;
  outline: none;
}

.acc-textarea {
  width: 100%;
  min-width: 0;
  min-height: 54px;
  padding: 3px 6px;
  font-size: 12px;
  color: #111827;
  background-color: #ffffff;
  border: 1px solid #9ca3af;
  border-radius: 0;
  outline: none;
  resize: vertical;
}

.acc-input:focus,
.acc-select:focus,
.acc-textarea:focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.25);
}

.acc-req-star {
  color: #dc2626;
  font-weight: 700;
  font-size: 13px;
  flex-shrink: 0;
}

.acc-field-error {
  width: 100%;
  flex-basis: 100%;
  margin-top: 2px;
  padding-left: 2px;
  color: #dc2626;
  font-size: 11px;
  line-height: 1.2;
  font-weight: 600;
}

.acc-input-error {
  border-color: #dc2626 !important;
  box-shadow: 0 0 0 1px rgba(220,38,38,0.15);
}

.acc-status-check {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
  margin: 0;
  user-select: none;
}

.acc-checkbox {
  width: 24px;
  height: 24px;
  accent-color: #2563eb;
  margin: 0;
  flex-shrink: 0;
  vertical-align: middle;
}

.acc-status-text {
  font-size: 12px;
  font-weight: 700;
  color: #dc2626;
}

/* Right Column: Mobile & Supplier Particulars */
.acc-mobile-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.acc-supplier-box {
  display: flex;
  flex-direction: column;
  gap: 5px;
  margin-top: 6px;
}

.acc-supplier-heading {
  font-size: 12px;
  font-weight: 500;
  margin-left: 14px;
  margin-bottom: 1px;
}

.acc-supplier-box.is-supplier-muted .acc-supplier-heading,
.acc-supplier-box.is-supplier-muted .acc-label {
  color: #9ca3af;
}

.acc-supplier-box.is-supplier-muted .acc-input {
  background-color: #f9fafb;
  color: #4b5563;
}

.acc-supplier-box.is-supplier-active .acc-supplier-heading,
.acc-supplier-box.is-supplier-active .acc-label {
  color: #1f2937;
}

/* Action Buttons: Save, Refresh, Exit */
.acc-actions-bar {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 10px;
}

.acc-bevel-btn {
  min-width: 90px;
  height: 30px;
  padding: 4px 12px;
  background: linear-gradient(180deg, #ffffff 0%, #e5e7eb 55%, #d1d5db 100%);
  border: 1px solid #9ca3af;
  border-radius: 3px;
  color: #1f2937;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  box-shadow: inset 1px 1px 0 #ffffff, 0 1px 2px rgba(0, 0, 0, 0.08);
}

.acc-bevel-btn:hover {
  background: linear-gradient(180deg, #ffffff 0%, #dbeafe 100%);
  border-color: #60a5fa;
}

.acc-bevel-btn:active {
  background: #d1d5db;
  box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.16);
}

.acc-icon-save { color: #1d4ed8; font-size: 14px; }
.acc-icon-refresh { color: #1d4ed8; font-size: 13px; }
.acc-icon-exit { color: #dc2626; font-size: 14px; }

/* Search By Name Row */
.acc-search-row {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 6px;
  min-width: 0;
}

.acc-search-label {
  font-size: 12px;
  font-weight: 500;
  color: #1f2937;
  margin: 0;
  flex-shrink: 0;
  white-space: nowrap;
}

.acc-search-input {
  flex: 1 1 auto;
  width: 100%;
  min-width: 0;
  max-width: 440px;
  height: 24px;
  padding: 2px 6px;
  font-size: 12px;
  color: #111827;
  background-color: #ffffff;
  border: 1px solid #9ca3af;
  outline: none;
}

.acc-search-input:focus {
  border-color: #2563eb;
}

/* Accounts Table */
.acc-table-wrap {
  width: 100%;
  height: 195px;
  background-color: #9ca3af;
  border: 2px inset #9ca3af;
  overflow-x: auto;
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}

.acc-table {
  width: 100%;
  min-width: 780px;
  border-collapse: collapse;
  font-size: 18px;
  color: #111827;
  background: #ffffff;
}

.acc-table thead tr {
  background: linear-gradient(180deg, #f8fafc 0%, #e5e7eb 100%);
  color: #1f2937;
  height: 24px;
  position: sticky;
  top: 0;
  z-index: 1;
}

.acc-table th {
  padding: 4px 8px;
  font-weight: 700;
  text-align: left;
  white-space: nowrap;
  border-right: 1px solid #cbd5e1;
  border-bottom: 1px solid #9ca3af;
}

.acc-table th:nth-child(7),
.acc-table th:nth-child(8) {
  text-align: center;
}

.acc-table th:last-child {
  border-right: none;
}

.acc-table-row {
  height: 22px;
  cursor: pointer;
  background-color: #ffffff;
  border-bottom: 1px solid #d1d5db;
  user-select: none;
}

.acc-table-row.acc-row-alt {
  background-color: #bae6fd;
}

.acc-table-row:hover {
  background-color: #dbeafe;
}

.acc-table-row.acc-row-selected,
.acc-table-row.acc-row-selected:hover {
  background-color: #0078d7;
  color: #ffffff;
  font-weight: 600;
}

.acc-table-row td {
  padding: 3px 8px;
  white-space: nowrap;
  border-right: 1px solid #d1d5db;
}

.acc-table-row td:last-child {
  border-right: none;
}

.acc-empty-row {
  text-align: center;
  padding: 20px;
  background: #ffffff;
  color: #6b7280;
}

.acc-row-delete-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 20px;
  height: 20px;
  border-radius: 3px;
  border: 1px solid #fecaca;
  background: #fef2f2;
  color: #dc2626;
  font-size: 25px;
  cursor: pointer;
  padding: 0;
}

.acc-row-delete-btn:hover {
  background: #dc2626;
  border-color: #b91c1c;
  color: #ffffff;
}

.acc-row-activate-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 20px;
  height: 20px;
  border-radius: 3px;
  border: 1px solid #bbf7d0;
  background: #f0fdf4;
  color: #16a34a;
  font-size: 25px;
  cursor: pointer;
  padding: 0;
}

.acc-row-activate-btn:hover {
  background: #16a34a;
  border-color: #15803d;
  color: #ffffff;
}

.acc-row-edit-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 30px;
  height: 25px;
  border-radius: 3px;
  border: 1px solid #bfdbfe;
  background: #eff6ff;
  color: #2563eb;
  font-size: 25px;
  cursor: pointer;
  padding: 0;
}

.acc-row-edit-btn:hover {
  background: #2563eb;
  border-color: #1d4ed8;
  color: #ffffff;
}

.acc-table-row.acc-row-selected .acc-row-edit-btn {
  background: rgba(255, 255, 255, 0.92);
  border-color: #ffffff;
}

.acc-table-row.acc-row-selected .acc-row-edit-btn:hover {
  background: #2563eb;
  color: #ffffff;
}

.acc-table-row.acc-row-selected .acc-row-delete-btn {
  background: rgba(255, 255, 255, 0.92);
  border-color: #ffffff;
}

.acc-table-row.acc-row-selected .acc-row-delete-btn:hover {
  background: #dc2626;
  color: #ffffff;
}

/* Compact Non-Blocking Delete Confirmation Modal */
.acc-delete-backdrop {
  position: fixed;
  inset: 0;
  z-index: 9999;
  background: transparent;
  backdrop-filter: none;
  pointer-events: none;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
}

.acc-delete-card {
  width: 100%;
  max-width: 310px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-top: 3px solid #dc2626;
  border-radius: 10px;
  box-shadow: 0 14px 34px rgba(15, 23, 42, 0.22), 0 4px 10px rgba(15, 23, 42, 0.08);
  overflow: hidden;
  pointer-events: auto;
}

.acc-delete-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 10px 14px;
  border-bottom: 1px solid #e2e8f0;
  background: #f8fafc;
}

.acc-delete-title-wrap {
  display: flex;
  align-items: center;
  gap: 9px;
}

.acc-delete-badge {
  width: 28px;
  height: 28px;
  border-radius: 9999px;
  background: #fee2e2;
  color: #dc2626;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
}

.acc-delete-title {
  margin: 0;
  font-size: 25px;
  font-weight: 700;
  color: #0f172a;
}

.acc-delete-close {
  background: transparent;
  border: none;
  color: #64748b;
  width: 24px;
  height: 24px;
  border-radius: 5px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

.acc-delete-close:hover {
  background: #e2e8f0;
  color: #0f172a;
}

.acc-delete-body {
  padding: 12px 14px;
}

.acc-delete-info-card {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 10px;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
}

.acc-delete-avatar {
  width: 34px;
  height: 34px;
  border-radius: 9999px;
  background: #e0e7ff;
  color: #3730a3;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 13px;
  flex-shrink: 0;
}

.acc-delete-meta {
  min-width: 0;
  flex: 1 1 auto;
}

.acc-delete-name {
  font-size: 13px;
  font-weight: 700;
  color: #0f172a;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.acc-delete-sub {
  font-size: 11.5px;
  color: #64748b;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.acc-delete-footer {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 14px;
  background: #f8fafc;
  border-top: 1px solid #e2e8f0;
}

.acc-delete-btn-no,
.acc-delete-btn-yes {
  flex: 1 1 0;
  padding: 7px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}

.acc-delete-btn-no {
  background: #ffffff;
  border: 1px solid #cbd5e1;
  color: #334155;
}

.acc-delete-btn-no:hover {
  background: #f1f5f9;
}

.acc-delete-btn-yes {
  background: #dc2626;
  border: 1px solid #b91c1c;
  color: #ffffff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
}

.acc-delete-btn-yes:hover {
  background: #b91c1c;
}

/* Responsive Breakpoints */
@media (max-width: 1100px) {
  .acc-details-grid {
    grid-template-columns: minmax(0, 1fr);
    gap: 12px;
  }

  .acc-supplier-heading {
    margin-left: 0;
  }
}

@media (max-width: 991px) {
  .acc-details-grid {
    grid-template-columns: minmax(0, 1fr);
    gap: 12px;
  }

  .acc-label {
    width: 112px;
    min-width: max-content;
  }

  .acc-label-right-col {
    width: 138px;
    min-width: max-content;
  }

  .acc-supplier-heading {
    margin-left: 0;
  }
}

@media (max-width: 640px) {
  .acc-title-text {
    font-size: 16px;
  }

  .acc-main-heading {
    font-size: 20px;
  }

  .acc-legend {
    font-size: 16px;
  }

  .acc-dialog-body {
    padding: 8px;
  }

  .acc-fieldset {
    padding: 8px 10px;
  }

  .acc-row,
  .acc-split-half {
    flex-direction: row;
    align-items: center;
    gap: 6px;
    flex-wrap: nowrap;
    min-width: 0;
  }

  .acc-split-row {
    flex-direction: column;
    align-items: stretch;
    gap: 5px;
  }

  .acc-split-half {
    flex: 1 1 auto;
  }

  .acc-search-row {
    flex-direction: row;
    align-items: center;
    gap: 6px;
  }

  .acc-label,
  .acc-label-sm,
  .acc-label-right-col {
    width: auto;
    min-width: max-content;
    text-align: right;
    white-space: nowrap;
  }

  .acc-input,
  .acc-select,
  .acc-search-input {
    max-width: 100%;
    height: 30px;
  }

  .acc-actions-bar {
    justify-content: stretch;
  }

  .acc-bevel-btn {
    flex: 1 1 auto;
  }
}
</style>


