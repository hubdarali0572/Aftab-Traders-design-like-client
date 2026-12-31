@extends('layout.master')

@section('title', 'Products Management')

@section('content')
    @include('products.partials.styles')

    @php
        $productsSuccessMessages = [
            'Product Saved Successfully.',
            'Product Updated Successfully.',
            'Product Activated Successfully.',
        ];
    @endphp
    @if (in_array(session('success'), $productsSuccessMessages, true))
        <script>
            (function () {
                // Clear cached Alpine/form state after a product save so the
                // freshly loaded database list is never overwritten on restore.
                try {
                    sessionStorage.removeItem('definition_form_state:' + window.location.pathname);
                } catch (e) {}
            })();
        </script>
    @endif

    <div x-data="productsManager()"
         x-show="headerTab === 'definitions'"
         @header-tab-changed.window="headerTab = $event.detail"
         @open-users-modal.window="headerTab = 'users'"
         @open-change-password-modal.window="headerTab = 'users'"
         @open-profile-modal.window="headerTab = 'users'"
         @keydown.escape.window="isMinimized = false"
         class="products-window-wrapper">

        <div class="aftab-products-dialog prd-dialog-wide">
            <div class="prd-titlebar">
                <div class="prd-title-left">
                    <span class="prd-title-icon"><i class="fa-solid fa-circle-dot"></i></span>
                    <span class="prd-title-text">AFTAB TRADERS | Products Management</span>
                </div>
                <div class="prd-title-controls">
                    <button type="button" @click="isMinimized = !isMinimized" class="prd-ctrl-btn" title="Minimize" aria-label="Minimize">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <button type="button" @click="exitToDashboard()" class="prd-ctrl-btn prd-ctrl-close" title="Close" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <div class="prd-dialog-body" x-show="!isMinimized">
                <h2 class="prd-main-heading">Products Management</h2>
                @include('includes.messages')

                @include('products.partials.details-form')

                @include('products.partials.products-table')
            </div>
        </div>
    </div>

    <script>
        function productsManager() {
            const rawProducts = @json($products);
            let submitting = false;

            return {
                headerTab: 'definitions',
                isMinimized: false,
                isEditMode: {{ old('editing_product_id') ? 'true' : 'false' }},
                formAction: @json(old('editing_product_id') ? url('products/' . old('editing_product_id')) : route('products.store')),
                productsList: rawProducts,
                searchTerm: '',
                currentPage: 1,
                pageSize: 50,
                nameError: '',
                defaultColours: [
                    'BLUE',
                    'GREEN',
                    'MULTI',
                    'NEON',
                    'PINK',
                    'PURPLE',
                    'RED',
                    'RGB',
                    'WHITE',
                    'YELLOW',
                ],
                formData: {
                    id: @json(old('editing_product_id')),
                    name: @json(old('name', '')),
                    pcs: @json(old('pcs',)),
                    c: @json(old('c', '')),
                    b: @json(old('b', '')),
                    m: @json(old('m', '')),
                    kg: @json(old('kg', '')),
                    rate: @json(old('rate',)),
                    detail_rate: @json(old('detail_rate', '')),
                    selected_colours: @json(old('selected_colours', [])),
                    is_active: {{ old('name') !== null ? (old('is_active', '0') == '1' ? 'true' : 'false') : 'true' }},
                },

                get filteredProducts() {
                    const query = this.searchTerm.trim().toLowerCase();

                    return this.productsList.filter(product =>
                        String(product.name || '').toLowerCase().includes(query)
                    );
                },

                get totalPages() {
                    return Math.max(1, Math.ceil(this.filteredProducts.length / this.pageSize));
                },

                get paginatedProducts() {
                    const start = (this.currentPage - 1) * this.pageSize;
                    return this.filteredProducts.slice(start, start + this.pageSize);
                },

                get firstVisibleProduct() {
                    return this.filteredProducts.length ? (this.currentPage - 1) * this.pageSize + 1 : 0;
                },

                get lastVisibleProduct() {
                    return Math.min(this.currentPage * this.pageSize, this.filteredProducts.length);
                },

                exitToDashboard() {
                    window.location.href = '{{ route("dashboard.index", ["parent" => "definitions"]) }}';
                },

                detailUrl(product) {
                    return '{{ url("products") }}/' + product.id + '/detail';
                },

                formatQty(value) {
                    const number = Number(value || 0);
                    return Number.isFinite(number)
                        ? number.toLocaleString('en-US', { maximumFractionDigits: 2 })
                        : '0';
                },

                validateName() {
                    const name = String(this.formData.name || '').trim();

                    if (!name) {
                        this.nameError = 'Product Name is required.';
                        return false;
                    }

                    const duplicate = this.productsList.some(product =>
                        String(product.id) !== String(this.formData.id) &&
                        String(product.name || '').trim().toLowerCase() === name.toLowerCase()
                    );

                    if (duplicate) {
                        this.nameError = 'This Product Name already exists.';
                        return false;
                    }

                    this.nameError = '';
                    return true;
                },

                toggleColour(colourName, isChecked) {
                    const name = String(colourName || '').trim().toUpperCase();
                    const current = Array.isArray(this.formData.selected_colours)
                        ? this.formData.selected_colours.map(c => String(c || '').trim().toUpperCase())
                        : [];

                    if (isChecked) {
                        if (!current.includes(name)) {
                            current.push(name);
                        }
                    } else {
                        const idx = current.indexOf(name);
                        if (idx !== -1) {
                            current.splice(idx, 1);
                        }
                    }

                    this.formData.selected_colours = current;
                },

                selectProduct(product) {
                    const activeColours = Array.isArray(product.colours)
                        ? product.colours.filter(c => Boolean(c.is_active))
                        : [];
                    const selectedColours = activeColours
                        .map(c => String(c.colour || '').trim().toUpperCase())
                        .filter(name => this.defaultColours.includes(name));
                    const rateColour = activeColours.find(c => {
                        const num = Number(c.rate);
                        return Number.isFinite(num) && num !== 0;
                    });

                    this.isEditMode = true;
                    this.formAction = '{{ url("products") }}/' + product.id;
                    this.formData = {
                        id: product.id,
                        name: product.name || '',
                        pcs: product.pcs ?? '',
                        c: product.c || '',
                        b: product.b || '',
                        m: product.m || '',
                        kg: product.kg || '',
                        rate: product.rate ?? '',
                        detail_rate: rateColour ? String(Number(rateColour.rate)) : '',
                        selected_colours: [...new Set(selectedColours)],
                        is_active: Boolean(product.is_active),
                    };
                    this.nameError = '';
                },

                resetForm() {
                    this.isEditMode = false;
                    this.formAction = '{{ route("products.store") }}';
                    this.formData = {
                        id: null,
                        name: '',
                        pcs: '',
                        c: '',
                        b: '',
                        m: '',
                        kg: '',
                        rate: '',
                        detail_rate: '',
                        selected_colours: [],
                        is_active: true,
                    };
                    this.nameError = '';
                },

                submitForm() {
                    if (submitting) {
                        return;
                    }
                    if (!this.validateName()) {
                        return;
                    }

                    const form = document.getElementById('products-mgmt-form');
                    if (form) {
                        submitting = true;
                        if (window.DefinitionFormState) {
                            window.DefinitionFormState.clearCurrent();
                        }
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                },
            };
        }
    </script>
@endsection
