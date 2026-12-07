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
                <th>WhatsApp No</th>
                <th>CreationDate</th>
                <th>Status</th>
                <th>Edit</th>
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
                    <td x-text="acc.mobile_1 || ''"></td>
                    <td x-text="formatDate(acc.created_at)"></td>
                    <td style="text-align: center;">
                        <span title="Deactive" aria-label="Deactive" style="display:inline-flex; align-items:center; gap:4px; color:#dc2626; font-size:11px; font-weight:700;">
                            <i class="fa-solid fa-circle-xmark"></i>
                            <span>Deactive</span>
                        </span>
                    </td>
                    <td style="text-align: center;" @click.stop>
                        <button type="button"
                                @click="selectAccount(acc)"
                                class="acc-row-edit-btn"
                                title="Edit Account"
                                aria-label="Edit Account">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </td>
                </tr>
            </template>
            <tr x-show="filteredAccounts.length === 0">
                <td colspan="8" class="acc-empty-row">No accounts found.</td>
            </tr>
        </tbody>
    </table>
</div>
