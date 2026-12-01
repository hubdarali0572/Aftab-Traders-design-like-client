<div class="acc-search-row">
    <label for="acc_search_name" class="acc-search-label">Search By Name:</label>
    <input id="acc_search_name" type="text" x-model="searchQuery" class="acc-search-input">
</div>

<div class="acc-table-wrap">
    <table class="acc-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>SupplierName</th>
                <th>SupplierAddress</th>
                <th>City</th>
                <th>CreationDate</th>
                <th>Status</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <template x-for="(acc, idx) in filteredAccounts" :key="acc.id">
                <tr @click="selectAccount(acc)"
                    :class="Number(formData.id) === Number(acc.id) ? 'acc-row-selected' : (idx % 2 === 1 ? 'acc-row-alt' : '')"
                    class="acc-table-row">
                    <td x-text="acc.id"></td>
                    <td x-text="acc.name"></td>
                    <td x-text="acc.address || ''"></td>
                    <td x-text="acc.city || ''"></td>
                    <td x-text="formatDate(acc.created_at)"></td>
                    <td style="text-align: center;">
                        <input type="checkbox" :checked="Boolean(acc.is_active)" disabled class="acc-checkbox">
                    </td>
                    <td style="text-align: center;" @click.stop>
                        <button type="button"
                                @click="openDeleteModal(acc)"
                                class="acc-row-delete-btn"
                                title="Delete Account"
                                aria-label="Delete Account">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </td>
                </tr>
            </template>
            <tr x-show="filteredAccounts.length === 0">
                <td colspan="7" class="acc-empty-row">No accounts found.</td>
            </tr>
        </tbody>
    </table>
</div>
