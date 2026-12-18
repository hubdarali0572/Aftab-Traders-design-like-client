<div class="mt-2">
    <div class="prd-products-toolbar">
        <label for="product-name-search" class="prd-products-search-label">Search by Product Name:</label>
        <input id="product-name-search"
               type="search"
               x-model="searchTerm"
               @input="currentPage = 1"
               class="prd-input prd-products-search"
               placeholder="Enter product name">
        <span class="prd-products-page-size">10 products per page</span>
    </div>

    <div class="prd-table-wrap">
        <table class="prd-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Product Name</th>
                    <th class="prd-right">Qty (Godown, Cartons)</th>
                    <th class="prd-right">Qty (Shop, Pieces)</th>
                    <th class="prd-center">Edit</th>
                    <th class="prd-center">Detail</th>
                    <th class="prd-center">IsActive</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(product, idx) in paginatedProducts" :key="product.id">
                    <tr @click="selectProduct(product)"
                        :class="Number(formData.id) === Number(product.id) ? 'prd-row-selected' : (idx % 2 === 1 ? 'prd-row-alt' : '')"
                        class="prd-table-row">
                        <td><span class="prd-code" x-text="product.id"></span></td>
                        <td x-text="product.name + (product.pcs ? ' -[' + product.pcs + ']' : '')"></td>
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
                        <td class="prd-center" @click.stop>
                            <span class="prd-activate-cell">
                                <input type="checkbox" :checked="Boolean(product.is_active)" disabled class="prd-checkbox" aria-label="Product active status">
                                <form :action="activateUrl(product)" method="POST" class="prd-activate-form" onsubmit="return confirm('Activate this product?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="prd-icon-btn prd-icon-activate"
                                            title="Activate Product"
                                            aria-label="Activate Product">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </button>
                                </form>
                            </span>
                        </td>
                    </tr>
                </template>
                <tr x-show="filteredProducts.length === 0">
                    <td colspan="7"
                        class="prd-empty-row"
                        x-text="searchTerm ? 'No deactive products match your search.' : 'No deactive products found.'"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="prd-products-pagination">
        <span x-text="'Showing ' + firstVisibleProduct + '–' + lastVisibleProduct + ' of ' + filteredProducts.length"></span>
        <div class="prd-products-pagination-controls" x-show="totalPages > 1">
            <button type="button"
                    class="prd-products-page-button"
                    @click="currentPage--"
                    :disabled="currentPage <= 1">
                Previous
            </button>
            <span x-text="'Page ' + currentPage + ' of ' + totalPages"></span>
            <button type="button"
                    class="prd-products-page-button"
                    @click="currentPage++"
                    :disabled="currentPage >= totalPages">
                Next
            </button>
        </div>
    </div>
</div>
