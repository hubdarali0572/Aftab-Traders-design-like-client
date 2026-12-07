<div class="mt-2">
    <div class="prd-products-toolbar">
        <label for="purchase-product-search" class="prd-products-search-label">Search by Product / Colour:</label>
        <input id="purchase-product-search"
               type="search"
               x-model="searchTerm"
               @input="currentPage = 1"
               class="prd-input prd-products-search"
               placeholder="Enter product or colour">
        <span class="prd-products-page-size">10 products per page</span>
    </div>

    <div class="prd-table-wrap">
        <table class="prd-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Product</th>
                    <th class="prd-right">Quantity</th>
                    <th class="prd-right">Cartons</th>
                    <th class="prd-right">Pics</th>
                    <th>Colour</th>
                    <th class="prd-center">Status</th>
                    <th class="prd-center">Edit</th>
                    <th class="prd-center">View</th>
                    <th class="prd-center">Delete</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(record, idx) in paginatedRecords" :key="record.id">
                    <tr :class="idx % 2 === 1 ? 'prd-row-alt' : ''" class="prd-table-row">
                        <td><span class="prd-code" x-text="record.id"></span></td>
                        <td x-text="record.product"></td>
                        <td class="prd-right prd-qty-cell" x-text="formatQty(record.quantity)"></td>
                        <td class="prd-right prd-qty-cell" x-text="formatQty(record.ctns)"></td>
                        <td class="prd-right prd-qty-cell" x-text="formatQty(record.pcs)"></td>
                        <td x-text="record.colour || '-'"></td>
                        <td class="prd-center">
                            <span x-show="record.is_active" class="pp-status-active">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Active</span>
                            </span>
                            <span x-show="!record.is_active" class="pp-status-deactive">
                                <i class="fa-solid fa-circle-xmark"></i>
                                <span>Deactive</span>
                            </span>
                        </td>
                        <td class="prd-center" @click.stop>
                            <button type="button"
                                    @click="startEdit(record)"
                                    class="prd-icon-btn prd-icon-edit"
                                    title="Edit Purchase Product"
                                    aria-label="Edit Purchase Product">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </td>
                        <td class="prd-center" @click.stop>
                            <button type="button"
                                    @click="openDetail(record)"
                                    class="prd-icon-btn prd-icon-detail"
                                    title="View Purchase Product"
                                    aria-label="View Purchase Product">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </td>
                        <td class="prd-center" @click.stop>
                            <button type="button"
                                    @click="deleteRecord(record)"
                                    class="prd-icon-btn pp-icon-delete"
                                    title="Delete Purchase Product"
                                    aria-label="Delete Purchase Product">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                </template>
                <tr x-show="filteredRecords.length === 0">
                    <td colspan="10"
                        class="prd-empty-row"
                        x-text="searchTerm ? 'No purchase products match your search.' : 'No purchase products found.'"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="prd-products-pagination">
        <span x-text="'Showing ' + firstVisibleRecord + ' - ' + lastVisibleRecord + ' of ' + filteredRecords.length"></span>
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
