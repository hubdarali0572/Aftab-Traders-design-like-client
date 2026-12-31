@extends('layout.master')

@section('title', 'Product Detail Form')

@section('content')
    @include('products.partials.styles')

    <div x-data="productDetailForm()"
         @header-tab-changed.window="if ($event.detail !== 'definitions') { window.location.href = '{{ route('products.index') }}'; }"
         x-show="headerTab === 'definitions'"
         class="products-window-wrapper">

        <div class="aftab-products-dialog prd-dialog-md">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Product Detail Form</span>
                </div>
                <div class="prd-title-controls">
                    <button type="button" @click="isMinimized = !isMinimized" class="prd-ctrl-btn" title="Minimize" aria-label="Minimize">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <a href="{{ route('products.index') }}" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
            </div>

            <div class="prd-dialog-body" x-show="!isMinimized">
                <h2 class="prd-main-heading">Product Detail Form</h2>
                @include('includes.messages')

                <p class="prd-product-name">Product Name: <span>{{ $product->name }}{{ $product->pcs ? ' -[' . $product->pcs . ']' : '' }}</span></p>

                <form id="product-detail-form"
                      action="{{ route('products.colours.save', $product) }}"
                      method="POST"
                      autocomplete="off">
                    @csrf
                    @method('PUT')

                    <fieldset class="prd-fieldset">
                        <legend class="prd-legend">Colour Details</legend>

                        <div class="prd-table-toolbar">
                            <span class="prd-table-toolbar-note">
                                Tick Status to keep a colour active. Use + / &minus; to move stock.
                            </span>
                            <button type="button" @click="addRow()" class="prd-bevel-btn" title="Add Colour">
                                <i class="fa-solid fa-plus prd-icon-add"></i>
                                <span>Add Colour</span>
                            </button>
                        </div>

                        <div class="prd-field-error" style="margin: 0 0 6px;" x-show="formError" x-text="formError"></div>

                        <div class="prd-table-wrap prd-table-wrap-tall">
                            <table class="prd-table prd-colour-table">
                                <thead>
                                    <tr>
                                        <th class="prd-center">Status</th>
                                        <th>Colour</th>
                                        <th class="prd-right">Qty (Godown , Cartons)</th>
                                        <th class="prd-right">Qty (Shop, Pieces)</th>
                                        <th class="prd-right">Rate</th>
                                        <th class="prd-center">Stock In</th>
                                        {{-- <th class="prd-center">Stock Out</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, idx) in rows" :key="row.key">
                                        <tr :class="idx % 2 === 1 ? 'prd-row-alt' : ''" class="prd-table-row">
                                            <td class="prd-center">
                                                <input type="checkbox"
                                                       value="1"
                                                       :name="'colours[' + idx + '][is_active]'"
                                                       x-model="row.is_active"
                                                       class="prd-checkbox"
                                                       aria-label="Colour active status">
                                            </td>
                                            <td>
                                                <input type="hidden" :name="'colours[' + idx + '][id]'" :value="row.id || ''">
                                                <div style="display:flex; align-items:center; gap:6px;">
                                                    <button type="button"
                                                            x-show="!row.id"
                                                            @click="removeRow(idx)"
                                                            title="Remove row"
                                                            aria-label="Remove row"
                                                            style="color:#dc2626; font-weight:900; font-size:14px; line-height:1; background:none; border:0; cursor:pointer; padding:0 2px; flex:0 0 auto;">&times;</button>
                                                    <input type="text"
                                                           :name="'colours[' + idx + '][colour]'"
                                                           x-model="row.colour"
                                                           @input="row.error = ''; formError = ''"
                                                           class="prd-colour-input prd-colour-name"
                                                           :class="row.error ? 'is-invalid' : ''"
                                                           maxlength="255"
                                                           placeholder="Colour name"
                                                           aria-label="Colour name"
                                                           style="flex:1 1 auto;">
                                                </div>
                                                <span class="prd-field-error" style="margin-left: 0;" x-show="row.error" x-text="row.error"></span>
                                            </td>
                                            <td class="prd-right prd-qty-cell" x-text="formatQty(row.qty_godown)"></td>
                                            <td class="prd-right prd-qty-cell" x-text="formatQty(row.qty_shop)"></td>
                                            <td class="prd-right">
                                                <template x-if="row.is_active">
                                                    <input type="number"
                                                           min="0"
                                                           step="0.01"
                                                           :name="'colours[' + idx + '][rate]'"
                                                           x-model="row.rate"
                                                           class="prd-colour-input prd-colour-rate"
                                                           placeholder=""
                                                           aria-label="Colour rate">
                                                </template>
                                                <template x-if="!row.is_active">
                                                    <span>
                                                        <input type="text"
                                                               value=""
                                                               readonly
                                                               class="prd-colour-input prd-colour-rate"
                                                               placeholder=""
                                                               aria-label="Colour rate">
                                                        <input type="hidden"
                                                               :name="'colours[' + idx + '][rate]'"
                                                               :value="row.rate ?? ''">
                                                    </span>
                                                </template>
                                            </td>
                                            <td class="prd-center">
                                                <template x-if="row.id">
                                                    <a :href="stockInUrl(row)" class="prd-icon-btn prd-icon-in" title="Stock In" aria-label="Stock In">+</a>
                                                </template>
                                                <template x-if="!row.id">
                                                    <button type="button" class="prd-icon-btn prd-icon-in prd-disabled" title="Save the colour before adding stock" aria-label="Stock In" disabled>+</button>
                                                </template>
                                            </td>
                                            {{-- <td class="prd-center">
                                                <template x-if="row.id">
                                                    <a :href="stockOutUrl(row)" class="prd-icon-btn prd-icon-out" title="Stock Out" aria-label="Stock Out">&minus;</a>
                                                </template>
                                                <template x-if="!row.id">
                                                    <button type="button" class="prd-icon-btn prd-icon-out prd-disabled" title="Save the colour before removing stock" aria-label="Stock Out" disabled>&minus;</button>
                                                </template>
                                            </td> --}}
                                        </tr>
                                    </template>
                                    <tr x-show="rows.length === 0">
                                        <td colspan="7" class="prd-empty-row">
                                            No colours added yet. Click <strong>Add Colour</strong> to create the first colour for this product.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="prd-actions-bar">
                            <button type="button" @click="submitForm()" class="prd-bevel-btn" title="Save">
                                <i class="fa-solid fa-floppy-disk prd-icon-save"></i>
                                <span>Save</span>
                            </button>
                            <a href="{{ route('dashboard.index', ['parent' => 'definitions']) }}" class="prd-bevel-btn" title="Exit">
                                <i class="fa-solid fa-square-xmark prd-icon-exit"></i>
                                <span>Exit</span>
                            </a>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>

    <script>
        function productDetailForm() {
            const initialRows = @json($product->colours);
            const defaultColours = [
                'BLACK',
                'BLUE',
                'GREEN',
                'MULTI',
                'NEON',
                'NoColour',
                'PINK',
                'PURPLE',
                'RED',
                'RGB',
                'WHITE',
                'YELLOW',
            ];
            const productId = {{ $product->id }};
            let newRowCounter = 1;
            const usedColourIds = new Set();

            // Display saved rates without trailing .00 (e.g. 2.00 -> 2),
            // while keeping zero/empty rates blank for manual entry.
            const formatRate = value => {
                if (value === null || value === undefined || value === '') {
                    return '';
                }

                const number = Number(value);
                return Number.isFinite(number) && number !== 0 ? String(number) : '';
            };

            const savedColourRow = colour => ({
                key: 'colour-' + colour.id,
                id: colour.id,
                colour: colour.colour || '',
                qty_godown: Number(colour.qty_godown || 0),
                qty_shop: Number(colour.qty_shop || 0),
                rate: formatRate(colour.rate),
                is_active: Boolean(colour.is_active),
                error: '',
            });

            const rows = defaultColours.map((name, idx) => {
                const savedColour = initialRows.find(colour =>
                    !usedColourIds.has(colour.id) &&
                    String(colour.colour || '').trim().toLowerCase() === name.toLowerCase()
                );

                if (savedColour) {
                    usedColourIds.add(savedColour.id);
                    return savedColourRow(savedColour);
                }

                return {
                    key: 'default-colour-' + idx,
                    id: null,
                    colour: name,
                    qty_godown: 0,
                    qty_shop: 0,
                    rate: '',
                    is_active: false,
                    error: '',
                };
            });

            initialRows.forEach(colour => {
                if (!usedColourIds.has(colour.id)) {
                    rows.push(savedColourRow(colour));
                }
            });

            return {
                headerTab: 'definitions',
                isMinimized: false,
                formError: '',
                rows,

                formatQty(value) {
                    const number = Number(value || 0);
                    return Number.isFinite(number)
                        ? number.toLocaleString('en-US', { maximumFractionDigits: 2 })
                        : '0';
                },

                addRow() {
                    this.rows.push({
                        key: 'new-colour-' + newRowCounter++,
                        id: null,
                        colour: '',
                        qty_godown: 0,
                        qty_shop: 0,
                        rate: '',
                        is_active: false,
                        error: '',
                    });
                    this.formError = '';

                    this.$nextTick(() => {
                        const inputs = document.querySelectorAll('.prd-colour-name');
                        const lastInput = inputs[inputs.length - 1];
                        if (lastInput) {
                            lastInput.focus();
                        }
                    });
                },

                removeRow(index) {
                    const row = this.rows[index];
                    if (!row || row.id) {
                        return;
                    }
                    this.rows.splice(index, 1);
                    this.formError = '';
                },

                removeRow(index) {
                    const row = this.rows[index];
                    if (!row || row.id) {
                        return;
                    }
                    this.rows.splice(index, 1);
                    this.formError = '';
                },

                stockInUrl(row) {
                    return '{{ url("products") }}/' + productId + '/colours/' + row.id + '/stock-in';
                },

                stockOutUrl(row) {
                    return '{{ url("products") }}/' + productId + '/colours/' + row.id + '/stock-out';
                },

                submitForm() {
                    let hasError = false;
                    const seen = {};

                    this.rows.forEach(row => {
                        const name = String(row.colour || '').trim().toLowerCase();
                        row.error = '';

                        if (!name) {
                            row.error = 'Colour name is required.';
                            hasError = true;
                            return;
                        }

                        if (seen[name]) {
                            row.error = 'Duplicate colour name.';
                            hasError = true;
                            return;
                        }

                        seen[name] = true;
                    });

                    if (hasError) {
                        this.formError = 'Please fix the highlighted colour rows before saving.';
                        return;
                    }

                    this.formError = '';
                    const form = document.getElementById('product-detail-form');
                    if (form) {
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                },
            };
        }
    </script>
@endsection
