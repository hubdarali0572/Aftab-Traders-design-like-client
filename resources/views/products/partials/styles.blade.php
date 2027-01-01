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
  min-width: 0;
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
  max-width: min(580px, 100%);
  flex: 1 1 auto;
  min-width: 0;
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
  width: 136px;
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

.prd-label-sm {
  width: 96px;
  min-width: max-content;
}

.prd-label-inline {
  width: auto;
  min-width: max-content;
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
  width: 24px;
  height: 24px;
  accent-color: #2563eb;
  margin: 0;
  flex-shrink: 0;
  vertical-align: middle;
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
.prd-icon-activate { color: #16a34a; }

.prd-status-field {
  min-width: 120px;
}

.prd-status-check {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 24px;
  font-size: 12px;
  color: #1f2937;
  white-space: nowrap;
  cursor: pointer;
  margin: 0;
}

.prd-status-text {
  font-size: 12px;
  font-weight: 700;
  color: #dc2626;
  user-select: none;
}

/* Data grid */
.prd-table-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-bottom: 6px;
}

.prd-table-toolbar-note {
  font-size: 18px;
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
  flex: 1 1 200px;
  width: min(320px, 100%);
  min-width: 0;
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
  font-size: 18px;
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
  width: 30px;
  height: 28px;
  padding: 0;
  border-radius: 3px;
  border: 1px solid #cbd5e1;
  background: #f8fafc;
  color: #334155;
  font-size: 13px;
  cursor: pointer;
  text-decoration: none !important;
  transition: all 0.12s ease;
  vertical-align: middle;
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

/* Activation controls on deactivated products */
.prd-activate-cell {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
}

.prd-activate-form {
  display: inline-block;
  margin: 0;
}

.prd-icon-btn.prd-icon-activate {
  color: #16a34a;
  background: #f0fdf4;
  border-color: #86efac;
}

.prd-icon-btn.prd-icon-activate:hover {
  background: #16a34a;
  border-color: #15803d;
  color: #ffffff;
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

.prd-dialog-wide {
  width: 100%;
  max-width: none;
}

.prd-stockout-entry-strip {
  display: grid;
  grid-template-columns: minmax(74px, 0.6fr) minmax(200px, 2.4fr) minmax(72px, 0.65fr) minmax(64px, 0.55fr) minmax(105px, 0.95fr) minmax(118px, 1fr) auto;
  align-items: end;
  gap: 7px;
  padding: 8px;
  margin-bottom: 8px;
  background: #d7dce3;
  border: 1px solid #9ca3af;
  box-shadow: inset 1px 1px 0 #ffffff;
}

.prd-stockout-entry-field {
  display: flex;
  flex-direction: column;
  gap: 3px;
  min-width: 0;
}

.prd-stockout-entry-field label {
  overflow: hidden;
  color: #1f2937;
  font-size: 11px;
  font-weight: 600;
  text-align: center;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.prd-current-stock-value {
  background: #e5f5e9 !important;
  color: #14532d;
  font-weight: 700;
}

.prd-stockout-entry-field .prd-input,
.prd-stockout-entry-field .prd-select {
  height: 27px;
}

.prd-stockout-add {
  min-width: 66px;
  height: 27px;
}

.prd-stockout-work-area {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 230px;
  align-items: start;
  gap: 12px;
}

.prd-stockout-table-wrap {
  width: 100%;
  height: 330px;
  background: #c5cbd3;
  border: 2px inset #9ca3af;
  overflow: auto;
}

.prd-stockout-pending-table {
  min-width: 520px;
}

.prd-stockout-row-action {
  padding: 1px 5px;
  color: #1d4ed8;
  background: transparent;
  border: 0;
  cursor: pointer;
}

.prd-stockout-row-action.remove {
  color: #dc2626;
}

.prd-stockout-summary {
  display: flex;
  flex-direction: column;
  gap: 10px;
  padding: 8px;
  color: #1f2937;
}

.prd-stockout-total {
  margin: 0 0 4px;
  font-size: 13px;
  font-weight: 700;
  text-align: right;
  white-space: nowrap;
}

.prd-stockout-summary-actions {
  display: flex;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 4px;
}

.prd-stockout-summary-actions .prd-bevel-btn {
  min-width: auto;
  height: 28px;
  padding: 3px 7px;
  gap: 4px;
  font-size: 11px;
}

.prd-stockout-total-preview {
  min-height: 18px;
  margin: 0 2px 6px 0;
  color: #475569;
  font-size: 12px;
  text-align: right;
}

.prd-stock-tabs {
  display: flex;
  gap: 4px;
  padding: 0 4px;
  margin: 0 0 -1px;
  position: relative;
  z-index: 1;
}

.prd-stock-tab {
  padding: 5px 14px;
  font-size: 12px;
  font-weight: 600;
  color: #475569;
  background: linear-gradient(180deg, #f8fafc 0%, #dbe4ee 100%);
  border: 1px solid #9ca3af;
  border-bottom-color: #9ca3af;
  border-radius: 4px 4px 0 0;
  cursor: pointer;
  font-family: inherit;
}

.prd-stock-tab:hover {
  color: #1d4ed8;
  background: linear-gradient(180deg, #ffffff 0%, #e0ecff 100%);
}

.prd-stock-tab.is-active {
  color: #1d4ed8;
  background: #f3f4f6;
  border-bottom-color: #f3f4f6;
}

.prd-stock-history-filterbar {
  display: grid;
  grid-template-columns: minmax(220px, 420px) minmax(0, 1fr) auto;
  align-items: center;
  gap: 12px;
  padding: 10px;
  margin-bottom: 8px;
  border: 1px solid #cbd5e1;
  background: linear-gradient(180deg, #f8fafc 0%, #e8eef5 100%);
}

.prd-stock-history-filter-fields {
  display: flex;
  flex: 1;
  flex-wrap: wrap;
  gap: 10px;
}

.prd-stock-history-filter-field {
  position: relative;
  display: flex;
  flex: 1 1 220px;
  flex-direction: column;
  gap: 4px;
  max-width: 360px;
}

.prd-stock-history-search-field {
  max-width: 420px;
}

.prd-stock-history-suggestions {
  position: absolute;
  top: 100%;
  right: 0;
  left: 0;
  z-index: 20;
  max-height: 240px;
  overflow-y: auto;
  border: 1px solid #94a3b8;
  background: #ffffff;
  box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
}

.prd-stock-history-suggestion {
  display: block;
  width: 100%;
  padding: 8px 10px;
  border: 0;
  border-bottom: 1px solid #e2e8f0;
  background: #ffffff;
  color: #1f2937;
  cursor: pointer;
  font: inherit;
  text-align: left;
}

.prd-stock-history-suggestion:hover,
.prd-stock-history-suggestion:focus {
  background: #e0f2fe;
  color: #075985;
  outline: none;
}

.prd-stock-history-filter-field label {
  color: #334155;
  font-size: 11px;
  font-weight: 700;
}

.prd-stock-history-filter-total {
  justify-self: center;
  max-width: 100%;
  color: #334155;
  font-size: 12px;
  font-weight: 700;
  text-align: center;
}

.prd-stock-history-count {
  justify-self: end;
  flex-shrink: 0;
  padding: 8px 14px;
  border: 1px solid #7dd3fc;
  border-radius: 4px;
  background: #e0f2fe;
  color: #075985;
  font-size: 13px;
  font-weight: 700;
  white-space: nowrap;
}

/* Shared history filter/summary layout (Product History / Stock Out history) */
.prd-history-filter-grid {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: nowrap;
}
.prd-history-filter-field {
  position: relative;
  display: flex;
  min-width: 0;
  align-items: center;
  gap: 6px;
  flex: 0 0 auto;
}
.prd-history-filter-field.prd-history-filter-product {
  flex: 1 1 320px;
  min-width: 220px;
}
.prd-history-filter-field label {
  color: #334155;
  font-size: 11px;
  font-weight: 700;
  white-space: nowrap;
}
.prd-history-filter-field .prd-input,
.prd-history-filter-field .prd-select {
  min-width: 0;
}
.prd-history-filter-field.prd-history-filter-product .prd-input,
.prd-history-filter-field.prd-history-filter-product .prd-select {
  width: 100%;
}
.prd-history-filter-actions {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-left: auto;
  flex: 0 0 auto;
}
.prd-history-summary-panels {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
}
.prd-history-summary-panel {
  border: 1px solid #94a3b8;
  background: #f8fafc;
  padding: 8px 10px;
}
.prd-history-summary-title {
  font-size: 12px;
  font-weight: 800;
  color: #1e3a5f;
  margin-bottom: 8px;
  padding-bottom: 4px;
  border-bottom: 1px solid #cbd5e1;
}
.prd-history-summary-row {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px 14px;
}
.prd-history-summary-item {
  display: flex;
  align-items: baseline;
  gap: 6px;
  min-width: 0;
  white-space: nowrap;
}
.prd-history-summary-label {
  color: #334155;
  font-size: 11px;
  font-weight: 700;
}
.prd-history-summary-value {
  font-size: 13px;
  font-weight: 800;
  font-variant-numeric: tabular-nums;
}
.prd-history-summary-value small {
  color: #475569;
  font-size: 10px;
  font-weight: 700;
}

.prd-stock-history-wrap {
  width: 100%;
  max-height: 520px;
  background-color: #9ca3af;
  border: 2px inset #9ca3af;
  overflow: auto;
  -webkit-overflow-scrolling: touch;
}

.prd-stock-history-table {
  width: 100%;
  min-width: 760px;
  border-collapse: collapse;
  font-size: 11px;
  color: #111827;
  background: #ffffff;
}

.prd-stock-history-table thead tr {
  background: linear-gradient(180deg, #f8fafc 0%, #e5e7eb 100%);
  color: #1f2937;
  height: 24px;
  position: sticky;
  top: 0;
  z-index: 1;
}

.prd-stock-history-table th {
  padding: 4px 8px;
  font-weight: 700;
  text-align: left;
  white-space: nowrap;
  border-right: 1px solid #cbd5e1;
  border-bottom: 1px solid #9ca3af;
}

.prd-stock-history-table th:last-child,
.prd-stock-history-table td:last-child {
  border-right: none;
}

.prd-stock-history-table th.prd-center,
.prd-stock-history-table td.prd-center {
  text-align: center;
}

.prd-stock-history-table th.prd-right,
.prd-stock-history-table td.prd-right {
  text-align: right;
  font-variant-numeric: tabular-nums;
}

.prd-stock-history-table tbody tr {
  height: 22px;
  background-color: #ffffff;
  border-bottom: 1px solid #d1d5db;
}

.prd-stock-history-table tbody tr:nth-child(even) {
  background-color: #bae6fd;
}

.prd-stock-history-table tbody tr:hover {
  background-color: #dbeafe;
}

.prd-stock-history-table td {
  padding: 3px 8px;
  white-space: nowrap;
  border-right: 1px solid #d1d5db;
}

.prd-stock-history-empty {
  text-align: center;
  padding: 20px;
  background: #ffffff;
  color: #6b7280;
}

/* Responsive breakpoints */
@media (max-width: 991px) {
  .prd-stockout-entry-strip {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }

  .prd-stockout-add {
    width: 100%;
  }

  .prd-stockout-work-area {
    grid-template-columns: minmax(0, 1fr) 210px;
  }

  .prd-label {
    width: auto;
    min-width: max-content;
    white-space: nowrap;
  }

  .prd-label-inline {
    width: auto;
    min-width: max-content;
  }

  .prd-inline-fields {
    gap: 6px 12px;
  }

  .prd-form-row-name .prd-name-wrap {
    max-width: none;
  }

  .prd-field-error {
    margin-left: 0;
  }

  .prd-stock-form .prd-label {
    width: 112px;
  }

  .prd-stock-hint {
    margin-left: 120px;
  }

  .prd-stock-history-table {
    min-width: 700px;
  }
}

@media (max-width: 640px) {
  .prd-stock-history-filterbar {
    align-items: stretch;
    grid-template-columns: minmax(0, 1fr);
  }

  .prd-stock-history-filter-fields {
    flex-direction: column;
  }

  .prd-stock-history-filter-field {
    max-width: none;
  }

  .prd-stock-history-filter-total,
  .prd-stock-history-count {
    justify-self: center;
  }

  .prd-stockout-entry-strip {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .prd-stockout-entry-field.product {
    grid-column: span 2;
  }

  .prd-stockout-work-area {
    grid-template-columns: minmax(0, 1fr);
  }

  .prd-stockout-summary {
    padding: 0;
  }

  .prd-stockout-summary-actions {
    justify-content: stretch;
  }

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

  .prd-form-row-name {
    flex-direction: row;
    align-items: center;
    flex-wrap: nowrap;
    gap: 6px;
  }

  .prd-inline-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 6px 10px;
  }

  .prd-inline-field {
    width: 100%;
    min-width: 0;
  }

  .prd-colours-field,
  .prd-status-field {
    grid-column: 1 / -1;
  }

  .prd-input-xs {
    width: 100%;
    flex: 1 1 auto;
    min-width: 0;
  }

  .prd-label,
  .prd-label-sm,
  .prd-stock-form .prd-label {
    width: 100%;
    text-align: left;
  }

  .prd-form-row-name .prd-label {
    width: auto;
    min-width: max-content;
    white-space: nowrap;
    text-align: left;
  }

  .prd-label-inline {
    width: auto;
    min-width: max-content;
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

  .prd-stock-tabs {
    padding: 0;
  }

  .prd-stock-tab {
    flex: 1 1 auto;
    text-align: center;
    padding: 6px 8px;
  }

  .prd-stock-history-wrap {
    max-height: 260px;
  }

  .prd-stock-history-table {
    min-width: 640px;
  }
}

/* Product history (shared by Product History and Customer History pages) */
.prd-history-filter-grid {
  display: grid;
  grid-template-columns: minmax(220px, 1.6fr) minmax(150px, 1fr) minmax(150px, 1fr) auto;
  align-items: end;
  gap: 8px;
}

.prd-history-filter-field {
  position: relative;
  display: flex;
  min-width: 0;
  align-items: center;
  gap: 6px;
  flex-wrap: nowrap;
}

.prd-history-filter-field label {
  color: #334155;
  font-size: 11px;
  font-weight: 700;
  white-space: nowrap;
  flex-shrink: 0;
}

.prd-history-suggestions {
  position: absolute;
  top: 100%;
  right: 0;
  left: 0;
  z-index: 20;
  max-height: 240px;
  overflow-y: auto;
  border: 1px solid #94a3b8;
  background: #ffffff;
  box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
}

.prd-history-suggestion {
  display: block;
  width: 100%;
  padding: 6px 10px;
  border: 0;
  border-bottom: 1px solid #e2e8f0;
  background: #ffffff;
  color: #1f2937;
  cursor: pointer;
  font: inherit;
  font-size: 12px;
  text-align: left;
}

.prd-history-suggestion:hover,
.prd-history-suggestion:focus {
  background: #e0f2fe;
  color: #075985;
  outline: none;
}

.prd-history-filter-actions {
  display: flex;
  align-items: center;
  gap: 8px;
}

.prd-history-summary {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
}

.prd-history-stat {
  display: flex;
  flex-direction: column;
  gap: 6px;
  padding: 10px 12px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 3px;
  box-shadow: inset 1px 1px 0 #ffffff, 0 1px 2px rgba(0, 0, 0, 0.06);
}

.prd-history-stat-label {
  color: #475569;
  font-size: 11px;
  font-weight: 700;
}

.prd-history-stat-value {
  font-size: 20px;
  font-weight: 700;
  line-height: 1.1;
  font-variant-numeric: tabular-nums;
}

.prd-history-stat-value small {
  color: #475569;
  font-size: 11px;
  font-weight: 600;
}

.prd-history-stat-in {
  color: #15803d;
}

.prd-history-stat-out {
  color: #b91c1c;
}

.prd-history-stat-remaining {
  color: #1d4ed8;
}

.prd-history-stat-customer .prd-history-stat-value {
  color: #0f172a;
  font-size: 18px;
  font-weight: 800;
  overflow-wrap: anywhere;
}

.prd-history-customer-name {
  color: #0f172a;
  font-size: 20px;
  font-weight: 800;
  line-height: 1.2;
  overflow-wrap: anywhere;
}

.prd-history-link {
  color: #1d4ed8;
  font-weight: 600;
  text-decoration: underline;
}

.prd-history-link:hover {
  color: #1e40af;
}

.prd-history-customer {
  color: #0f172a;
  font-size: 12px;
  font-weight: 800;
  text-decoration: none;
}

.prd-history-customer i {
  margin-right: 5px;
  color: #1d4ed8;
  font-size: 11px;
}

.prd-history-customer:hover {
  color: #1d4ed8;
  text-decoration: underline;
}

.prd-history-pagination {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 6px;
  margin-top: 8px;
  font-size: 11px;
  color: #475569;
}

.prd-history-pagination nav {
  width: 100%;
}

.prd-history-pagination .pagination {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 4px;
  margin: 0;
  padding: 0;
  list-style: none;
}

.prd-history-pagination .page-item .page-link {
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

.prd-history-pagination .page-item.active .page-link {
  background: #0078d7;
  border-color: #0060ac;
  color: #ffffff;
}

.prd-history-pagination .page-item.disabled .page-link {
  opacity: 0.5;
}

/* Sale invoice details (shared invoice window styling) */
.prd-invoice-status {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 20px;
  padding: 2px 10px;
  border: 1px solid #cbd5e1;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
  white-space: nowrap;
}

.prd-invoice-status.is-paid {
  color: #15803d;
  background: #f0fdf4;
  border-color: #86efac;
}

.prd-invoice-status.is-partial {
  color: #92400e;
  background: #fffbeb;
  border-color: #fcd34d;
}

.prd-invoice-status.is-unpaid {
  color: #b91c1c;
  background: #fef2f2;
  border-color: #fca5a5;
}

.prd-invoice-meta {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 8px 14px;
}

.prd-invoice-meta-item {
  display: flex;
  min-width: 0;
  flex-direction: column;
  gap: 3px;
  padding: 7px 10px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 3px;
}

.prd-invoice-meta-label {
  color: #475569;
  font-size: 11px;
  font-weight: 600;
}

.prd-invoice-meta-value {
  color: #0f172a;
  font-size: 13px;
  font-weight: 700;
  overflow-wrap: anywhere;
}

.prd-invoice-customer {
  display: grid;
  grid-template-columns: minmax(0, 1.4fr) minmax(0, 1.6fr);
  gap: 10px 18px;
  align-items: start;
}

.prd-invoice-customer-main {
  display: flex;
  flex-direction: column;
  gap: 4px;
  padding: 10px 12px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-left: 4px solid #1d4ed8;
  border-radius: 3px;
  box-shadow: inset 1px 1px 0 #ffffff, 0 1px 2px rgba(0, 0, 0, 0.06);
}

.prd-invoice-customer-label {
  color: #475569;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

.prd-invoice-customer-name {
  color: #0f172a;
  font-size: 20px;
  font-weight: 800;
  line-height: 1.2;
  overflow-wrap: anywhere;
}

.prd-invoice-customer-sub {
  color: #334155;
  font-size: 12px;
  font-weight: 600;
}

.prd-invoice-customer-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px 12px;
}

.prd-invoice-detail {
  display: flex;
  min-width: 0;
  flex-direction: column;
  gap: 3px;
  padding: 7px 10px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 3px;
}

.prd-invoice-detail span {
  color: #475569;
  font-size: 11px;
  font-weight: 600;
}

.prd-invoice-detail strong {
  color: #0f172a;
  font-size: 12px;
  font-weight: 700;
  overflow-wrap: anywhere;
}

.prd-invoice-totals {
  display: flex;
  flex-direction: column;
  width: min(100%, 430px);
  margin-left: auto;
  border: 1px solid #cbd5e1;
  background: #ffffff;
}

.prd-invoice-total-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  padding: 6px 10px;
  border-bottom: 1px solid #e5e7eb;
  color: #334155;
  font-size: 12px;
}

.prd-invoice-total-row:last-child {
  border-bottom: 0;
}

.prd-invoice-total-row strong {
  color: #0f172a;
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
}

.prd-invoice-total-row.is-grand {
  background: #f3f4f6;
  font-weight: 700;
}

.prd-invoice-total-row.is-net {
  background: #e0f2fe;
  color: #075985;
  font-weight: 700;
}

.prd-invoice-total-row.is-net strong {
  color: #075985;
}

.prd-invoice-total-row.is-due {
  color: #b91c1c;
  font-weight: 700;
}

.prd-invoice-total-row.is-due strong {
  color: #b91c1c;
}

.prd-invoice-actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 10px;
}

@media (max-width: 991px) {
  .prd-history-filter-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .prd-history-filter-actions {
    grid-column: span 2;
    justify-content: flex-end;
  }

  .prd-invoice-meta {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .prd-invoice-customer {
    grid-template-columns: minmax(0, 1fr);
  }
}

@media (max-width: 640px) {
  .prd-history-filter-grid {
    grid-template-columns: minmax(0, 1fr);
  }

  .prd-history-filter-actions {
    grid-column: auto;
    justify-content: stretch;
  }

  .prd-history-summary {
    grid-template-columns: minmax(0, 1fr);
  }

  .prd-history-pagination .pagination {
    justify-content: center;
  }

  .prd-invoice-meta,
  .prd-invoice-customer-grid {
    grid-template-columns: minmax(0, 1fr);
  }

  .prd-invoice-totals {
    width: 100%;
  }

  .prd-invoice-customer-name {
    font-size: 17px;
  }
}
</style>
