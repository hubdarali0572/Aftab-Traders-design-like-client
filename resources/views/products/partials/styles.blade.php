<style>
/* Dedicated styles for the Products module (desktop-style UI + responsive layout). */
.products-window-wrapper,
.products-window-wrapper * {
  box-sizing: border-box;
}

.products-window-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
  margin: 6px 0 16px;
}

.aftab-products-dialog {
  width: 100%;
  max-width: 1120px;
  background-color: #eaedf1;
  border: 1px solid #3f444d;
  box-shadow: 0 8px 28px rgba(0, 0, 0, 0.28);
  border-radius: 3px;
  overflow: hidden;
  font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
}

.aftab-products-dialog.prd-dialog-md {
  max-width: 980px;
}

.aftab-products-dialog.prd-dialog-sm {
  max-width: 540px;
}

/* Title bar */
.prd-titlebar {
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

.prd-title-left {
  display: flex;
  align-items: center;
  gap: 7px;
  min-width: 0;
  flex: 1 1 auto;
}

.prd-title-icon {
  color: #f87171;
  font-size: 13px;
  flex-shrink: 0;
  display: inline-flex;
  align-items: center;
}

.prd-title-text {
  color: #f8fafc;
  font-size: 12px;
  font-weight: 500;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.prd-title-controls {
  display: inline-flex;
  align-items: center;
  gap: 2px;
  flex-shrink: 0;
}

.prd-ctrl-btn {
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

.prd-ctrl-btn:hover {
  background: rgba(255, 255, 255, 0.14);
  border-color: rgba(255, 255, 255, 0.2);
}

.prd-ctrl-close:hover {
  background: #dc2626;
  border-color: #b91c1c;
  color: #ffffff;
}

/* Body */
.prd-dialog-body {
  background-color: #eaedf1;
  padding: 10px 14px 14px;
}

.prd-main-heading {
  text-align: center;
  font-size: 20px;
  font-weight: 700;
  color: #4b5563;
  margin: 0 0 8px;
  user-select: none;
}

.prd-product-name {
  margin: 0 0 10px;
  padding: 6px 10px;
  text-align: center;
  font-size: 13px;
  font-weight: 700;
  color: #1f2937;
  background: #f8fafc;
  border: 1px solid #cbd5e1;
  border-radius: 2px;
}

.prd-product-name span {
  color: #1d4ed8;
}

/* Fieldsets */
.prd-fieldset {
  border: 1px solid #cbd5e1;
  background: #f3f4f6;
  padding: 10px 14px 12px;
  margin: 0 0 10px;
  box-shadow: inset 1px 1px 0 #ffffff;
}

.prd-legend {
  width: auto;
  padding: 0 6px;
  margin: 0;
  font-size: 12px;
  font-weight: 500;
  color: #374151;
  float: none;
}

.prd-add-form {
  margin: 0;
}

.prd-add-form-main {
  display: flex;
  flex-direction: column;
  gap: 7px;
  min-width: 0;
}

.prd-form-row {
  display: flex;
  align-items: center;
  gap: 6px;
  width: 100%;
}

.prd-name-wrap {
  max-width: 52%;
}

.prd-inline-fields {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 6px 16px;
}

.prd-inline-field {
  display: flex;
  align-items: center;
  gap: 6px;
}

.prd-input-xs {
  width: 78px;
  flex: 0 0 78px;
  height: 22px;
}

.prd-add-actions {
  justify-content: flex-start;
  margin-top: 10px;
}

.prd-row {
  display: flex;
  align-items: center;
  gap: 8px;
  width: 100%;
}

.prd-row-top {
  align-items: flex-start;
}

.prd-row-top .prd-label {
  padding-top: 4px;
}

.prd-label {
  width: 100px;
  flex-shrink: 0;
  text-align: right;
  font-size: 12px;
  font-weight: 500;
  color: #1f2937;
  margin: 0;
  user-select: none;
}

.prd-label-sm {
  width: 76px;
}

.prd-label-inline {
  width: auto;
  white-space: nowrap;
}

.prd-control-wrap {
  display: flex;
  align-items: center;
  gap: 5px;
  flex: 1 1 auto;
  min-width: 0;
}

.prd-input,
.prd-select {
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

.prd-input:focus,
.prd-select:focus,
.prd-colour-input:focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.25);
}

.prd-input.is-invalid,
.prd-select.is-invalid,
.prd-colour-input.is-invalid {
  border-color: #dc2626;
  box-shadow: 0 0 0 1px rgba(220, 38, 38, 0.22);
  background: #fff7f7;
}

.prd-input.prd-readonly,
.prd-readonly {
  background-color: #e5e7eb;
  color: #374151;
  cursor: default;
}

.prd-input.prd-input-number {
  text-align: right;
  font-variant-numeric: tabular-nums;
}

.prd-req-star {
  color: #dc2626;
  font-weight: 700;
  font-size: 13px;
  flex-shrink: 0;
}

.prd-field-error {
  display: block;
  margin: 2px 0 0 108px;
  font-size: 11px;
  font-weight: 600;
  color: #b91c1c;
}

.prd-checkbox {
  width: 14px;
  height: 14px;
  accent-color: #2563eb;
  margin: 0;
  flex-shrink: 0;
}

/* Bevel action buttons */
.prd-actions-bar {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 10px;
}

.prd-actions-bar.prd-actions-between {
  justify-content: space-between;
}

.prd-bevel-btn {
  min-width: 96px;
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
  text-decoration: none !important;
}

.prd-bevel-btn:hover {
  background: linear-gradient(180deg, #ffffff 0%, #dbeafe 100%);
  border-color: #60a5fa;
}

.prd-bevel-btn:active {
  background: #d1d5db;
  box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.16);
}

.prd-bevel-btn:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}

.prd-icon-save { color: #1d4ed8; font-size: 14px; }
.prd-icon-refresh { color: #1d4ed8; font-size: 13px; }
.prd-icon-exit { color: #dc2626; font-size: 14px; }
.prd-icon-add { color: #15803d; font-size: 13px; }
.prd-icon-remove { color: #dc2626; font-size: 13px; }

/* Data grid */
.prd-table-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-bottom: 6px;
}

.prd-table-toolbar-note {
  font-size: 11px;
  color: #475569;
}

.prd-products-toolbar {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 7px;
  margin: 8px 0 6px;
  font-size: 12px;
}

.prd-products-search-label {
  color: #1f2937;
  font-weight: 600;
}

.prd-products-search {
  width: min(320px, 100%);
}

.prd-products-page-size {
  margin-left: auto;
  color: #475569;
}

.prd-products-pagination {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 7px;
  color: #475569;
  font-size: 12px;
}

.prd-products-pagination-controls {
  display: flex;
  align-items: center;
  gap: 7px;
}

.prd-products-page-button {
  min-width: 68px;
  height: 26px;
  padding: 3px 8px;
  background: linear-gradient(180deg, #ffffff 0%, #e5e7eb 55%, #d1d5db 100%);
  border: 1px solid #9ca3af;
  border-radius: 3px;
  color: #1f2937;
  font-size: 11px;
  font-weight: 600;
  cursor: pointer;
}

.prd-products-page-button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.prd-table-wrap {
  width: 100%;
  height: 360px;
  background-color: #9ca3af;
  border: 2px inset #9ca3af;
  overflow-x: auto;
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}

.prd-table-wrap.prd-table-wrap-tall {
  height: 420px;
}

.prd-table {
  width: 100%;
  min-width: 860px;
  border-collapse: collapse;
  font-size: 11px;
  color: #111827;
  background: #ffffff;
}

.prd-table thead tr {
  background: linear-gradient(180deg, #f8fafc 0%, #e5e7eb 100%);
  color: #1f2937;
  height: 24px;
  position: sticky;
  top: 0;
  z-index: 1;
}

.prd-table th {
  padding: 4px 8px;
  font-weight: 700;
  text-align: left;
  white-space: nowrap;
  border-right: 1px solid #cbd5e1;
  border-bottom: 1px solid #9ca3af;
}

.prd-table th:last-child {
  border-right: none;
}

.prd-table th.prd-center,
.prd-table td.prd-center {
  text-align: center;
}

.prd-table th.prd-right,
.prd-table td.prd-right {
  text-align: right;
}

.prd-table-row {
  height: 22px;
  cursor: pointer;
  background-color: #ffffff;
  border-bottom: 1px solid #d1d5db;
  user-select: none;
}

.prd-table-row.prd-row-alt {
  background-color: #bae6fd;
}

.prd-table-row:hover {
  background-color: #dbeafe;
}

.prd-table-row.prd-row-selected,
.prd-table-row.prd-row-selected:hover {
  background-color: #0078d7;
  color: #ffffff;
  font-weight: 600;
}

.prd-table-row td {
  padding: 3px 8px;
  white-space: nowrap;
  border-right: 1px solid #d1d5db;
}

.prd-table-row td:last-child {
  border-right: none;
}

.prd-table-row.prd-row-selected .prd-icon-btn {
  background: rgba(255, 255, 255, 0.92);
  border-color: #ffffff;
}

.prd-empty-row {
  text-align: center;
  padding: 20px;
  background: #ffffff;
  color: #6b7280;
}

.prd-code {
  font-weight: 700;
  color: #334155;
}

.prd-table-row.prd-row-selected .prd-code {
  color: #ffffff;
}

.prd-qty-cell {
  text-align: right;
  font-variant-numeric: tabular-nums;
  font-weight: 600;
}

/* Small icon buttons inside grids */
.prd-icon-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 22px;
  height: 20px;
  padding: 0;
  border-radius: 3px;
  border: 1px solid #cbd5e1;
  background: #f8fafc;
  color: #334155;
  font-size: 10px;
  cursor: pointer;
  text-decoration: none !important;
  transition: all 0.12s ease;
}

.prd-icon-btn:hover {
  background: #e0f2fe;
  border-color: #38bdf8;
  color: #0369a1;
}

.prd-icon-btn.prd-icon-edit:hover {
  background: #dbeafe;
  border-color: #60a5fa;
  color: #1d4ed8;
}

.prd-icon-btn.prd-icon-detail:hover {
  background: #ede9fe;
  border-color: #a78bfa;
  color: #6d28d9;
}

.prd-icon-btn.prd-icon-in {
  color: #15803d;
  background: #f0fdf4;
  border-color: #86efac;
  font-size: 13px;
  font-weight: 800;
}

.prd-icon-btn.prd-icon-in:hover {
  background: #16a34a;
  border-color: #15803d;
  color: #ffffff;
}

.prd-icon-btn.prd-icon-out {
  color: #dc2626;
  background: #fef2f2;
  border-color: #fca5a5;
  font-size: 14px;
  font-weight: 800;
}

.prd-icon-btn.prd-icon-out:hover {
  background: #dc2626;
  border-color: #b91c1c;
  color: #ffffff;
}

.prd-icon-btn:disabled,
.prd-icon-btn.prd-disabled {
  opacity: 0.4;
  cursor: not-allowed;
  pointer-events: none;
}

/* Editable colour grid cells */
.prd-colour-table {
  min-width: 820px;
}

.prd-colour-table th,
.prd-colour-table td {
  vertical-align: middle;
}

.prd-colour-input {
  width: 100%;
  min-width: 70px;
  height: 22px;
  padding: 1px 5px;
  font-size: 11px;
  color: #111827;
  background: #ffffff;
  border: 1px solid #9ca3af;
  border-radius: 0;
  outline: none;
}

.prd-colour-input.prd-colour-name {
  min-width: 170px;
}

.prd-colour-input.prd-colour-rate {
  min-width: 82px;
  text-align: right;
  font-variant-numeric: tabular-nums;
}

.prd-colour-table .prd-table-row {
  cursor: default;
}

.prd-colour-table .prd-table-row:hover {
  background-color: #f0f9ff;
}

.prd-colour-table .prd-table-row.prd-row-alt:hover {
  background-color: #bae6fd;
}

/* Stock forms */
.prd-stock-fieldset {
  max-width: 470px;
  margin: 0 auto 10px;
}

.prd-stock-form {
  display: flex;
  flex-direction: column;
  gap: 9px;
}

.prd-stock-form .prd-label {
  width: 120px;
}

.prd-stock-hint {
  margin: 2px 0 0 128px;
  font-size: 11px;
  color: #475569;
}

.prd-stock-hint strong {
  color: #1d4ed8;
}

.prd-stock-actions {
  max-width: 470px;
  margin: 0 auto;
}

/* Responsive breakpoints */
@media (max-width: 991px) {
  .prd-label {
    width: 116px;
  }

  .prd-label-inline {
    width: auto;
  }

  .prd-inline-fields {
    gap: 6px 12px;
  }

  .prd-form-row-name .prd-name-wrap {
    max-width: none;
  }

  .prd-field-error {
    margin-left: 124px;
  }

  .prd-stock-form .prd-label {
    width: 112px;
  }

  .prd-stock-hint {
    margin-left: 120px;
  }
}

@media (max-width: 640px) {
  .prd-dialog-body {
    padding: 10px;
  }

  .prd-fieldset {
    padding: 10px;
  }

  .prd-main-heading {
    font-size: 17px;
  }

  .prd-row {
    flex-direction: column;
    align-items: stretch;
    gap: 4px;
  }

  .prd-form-row {
    flex-direction: column;
    align-items: stretch;
    gap: 4px;
  }

  .prd-inline-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 6px 10px;
  }

  .prd-inline-field {
    width: 100%;
  }

  .prd-input-xs {
    width: 100%;
    flex: 1 1 auto;
  }

  .prd-label,
  .prd-label-sm,
  .prd-stock-form .prd-label {
    width: 100%;
    text-align: left;
  }

  .prd-label-inline {
    width: auto;
  }

  .prd-field-error {
    margin-left: 0;
  }

  .prd-input,
  .prd-select {
    height: 30px;
  }

  .prd-actions-bar,
  .prd-actions-bar.prd-actions-between {
    justify-content: stretch;
  }

  .prd-bevel-btn {
    flex: 1 1 auto;
  }

  .prd-table-wrap {
    height: 260px;
  }

  .prd-table {
    min-width: 780px;
  }

  .prd-stock-hint {
    margin-left: 0;
  }

  .prd-stock-actions {
    max-width: 100%;
  }
}
</style>
