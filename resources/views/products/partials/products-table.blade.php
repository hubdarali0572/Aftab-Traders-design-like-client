<div class="prd-table-wrap mt-2">
    <table class="prd-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Product Name</th>
                <th class="prd-right">Qty (Godown)</th>
                <th class="prd-right">Qty (Shop)</th>
                <th class="prd-center">Edit</th>
                <th class="prd-center">Detail</th>
                <th class="prd-center">IsActive</th>
            </tr>
        </thead>
        <tbody>
            <template x-for="(product, idx) in productsList" :key="product.id">
                <tr @click="selectProduct(product)"
                    :class="Number(formData.id) === Number(product.id) ? 'prd-row-selected' : (idx % 2 === 1 ? 'prd-row-alt' : '')"
                    class="prd-table-row">
                    <td><span class="prd-code" x-text="product.id"></span></td>
                    <td x-text="product.name"></td>
                    <td class="prd-right prd-qty-cell" x-text="formatQty(product.qty_godown_total)"></td>
                    <td class="prd-right prd-qty-cell" x-text="formatQty(product.qty_shop_total)"></td>
                    <td class="prd-center" @click.stop>
                        <button type="button"
                                @click="selectProduct(product)"
                                class="prd-icon-btn prd-icon-edit"
                                title="Edit Product"
                                aria-label="Edit Product">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </td>
                    <td class="prd-center" @click.stop>
                        <a :href="detailUrl(product)"
                           class="prd-icon-btn prd-icon-detail"
                           title="Product Detail"
                           aria-label="Product Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                    <td class="prd-center">
                        <input type="checkbox" :checked="Boolean(product.is_active)" disabled class="prd-checkbox" aria-label="Product active status">
                    </td>
                </tr>
            </template>
            <tr x-show="productsList.length === 0">
                <td colspan="7" class="prd-empty-row">No products found. Add your first product using the form above.</td>
            </tr>
        </tbody>
    </table>
</div>
