document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('inventoryTableBody');
    const restockOverlay = document.getElementById('restockModalOverlay');
    const addStockOverlay = document.getElementById('addStockModalOverlay');

    const restockForm = document.getElementById('restockForm');
    const addStockForm = document.getElementById('addStockForm');

    const productCombobox = document.getElementById('productCombobox');
    const newStockNameInput = document.getElementById('newStockName');
    const newStockProductIdInput = document.getElementById('newStockProductId');
    const newStockCategorySelect = document.getElementById('newStockCategory');
    const comboboxToggleBtn = document.getElementById('comboboxToggleBtn');
    const comboboxList = document.getElementById('productComboboxList');
    const comboboxEmptyMsg = document.getElementById('comboboxEmptyMsg');

    const summaryTotalEl = document.getElementById('summaryTotal');
    const summaryLowEl = document.getElementById('summaryLow');
    const summaryEmptyEl = document.getElementById('summaryEmpty');
    const summaryRestockEl = document.getElementById('summaryRestock');

    const baseExtraProducts = 40;

    function getStatusInfo(stock, minStock) {
        if (stock === 0) return { cls: 'out', text: 'Habis' };
        if (stock <= minStock) return { cls: 'low', text: 'Stok tipis' };
        return { cls: 'available', text: 'Tersedia' };
    }

    function recalculateSummary() {
        const rows = Array.from(tableBody.querySelectorAll('tr'));
        let lowCount = 0;
        let emptyCount = 0;

        rows.forEach((row) => {
            const stock = Number(row.dataset.stock);
            const min = Number(row.dataset.min);
            if (stock === 0) {
                emptyCount++;
            } else if (stock <= min) {
                lowCount++;
            }
        });

        summaryTotalEl.textContent = baseExtraProducts + rows.length;
        summaryLowEl.textContent = lowCount + 1;
        summaryEmptyEl.textContent = emptyCount;
        summaryRestockEl.textContent = lowCount + emptyCount + 1;
    }

    // --- Logika Searchable Dropdown Produk ---
    const optionItems = comboboxList ? Array.from(comboboxList.querySelectorAll('.combobox-option')) : [];

    function openCombobox() {
        productCombobox?.classList.add('open');
    }

    function closeCombobox() {
        productCombobox?.classList.remove('open');
    }

    function filterComboboxOptions(keyword = '') {
        const query = keyword.trim().toLowerCase();
        let visibleCount = 0;

        optionItems.forEach((opt) => {
            const name = (opt.dataset.name || '').toLowerCase();
            const match = name.includes(query);
            opt.style.display = match ? 'block' : 'none';
            if (match) visibleCount++;
        });

        if (comboboxEmptyMsg) {
            comboboxEmptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    function selectComboboxOption(opt) {
        newStockNameInput.value = opt.dataset.name || '';
        newStockProductIdInput.value = opt.dataset.id || '';
        newStockNameInput.setCustomValidity('');
        optionItems.forEach((item) => item.classList.toggle('selected', item === opt));
        closeCombobox();
    }

    function matchExactOption() {
        const typed = newStockNameInput.value.trim().toLowerCase();
        const matched = optionItems.find((opt) => (opt.dataset.name || '').trim().toLowerCase() === typed);

        if (matched) {
            newStockProductIdInput.value = matched.dataset.id || '';
            newStockNameInput.setCustomValidity('');
            optionItems.forEach((item) => item.classList.toggle('selected', item === matched));
            return matched;
        }

        newStockProductIdInput.value = '';
        optionItems.forEach((item) => item.classList.remove('selected'));
        return null;
    }

    newStockNameInput?.addEventListener('focus', () => {
        filterComboboxOptions(newStockNameInput.value);
        openCombobox();
    });

    newStockNameInput?.addEventListener('input', () => {
        filterComboboxOptions(newStockNameInput.value);
        matchExactOption();
        openCombobox();
    });

    comboboxToggleBtn?.addEventListener('click', () => {
        if (productCombobox?.classList.contains('open')) {
            closeCombobox();
        } else {
            filterComboboxOptions('');
            openCombobox();
            newStockNameInput?.focus();
        }
    });

    comboboxList?.addEventListener('click', (e) => {
        const opt = e.target.closest('.combobox-option');
        if (!opt) return;
        selectComboboxOption(opt);
    });

    document.addEventListener('click', (e) => {
        if (productCombobox && !productCombobox.contains(e.target)) {
            closeCombobox();
        }
    });

    // Tutup modal lewat tombol batal/X atau klik area gelap
    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-close-modal');
            document.getElementById(targetId)?.classList.remove('open');
            closeCombobox();
        });
    });

    [restockOverlay, addStockOverlay].forEach((overlay) => {
        overlay?.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('open');
                closeCombobox();
            }
        });
    });

    // Klik tombol "Restock" di tabel
    tableBody.addEventListener('click', (e) => {
        const restockBtn = e.target.closest('.btn-restock');
        if (!restockBtn) return;

        const row = restockBtn.closest('tr');
        document.getElementById('restockRowIndex').value = row.dataset.index;
        document.getElementById('restockProductName').value = row.dataset.name;
        document.getElementById('restockCurrentQty').value = row.dataset.stock;
        document.getElementById('restockAddQty').value = 10;

        restockOverlay.classList.add('open');
    });

    // Simpan hasil Restock
    restockForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const idx = document.getElementById('restockRowIndex').value;
        const addQty = Number(document.getElementById('restockAddQty').value) || 0;
        const row = tableBody.querySelector(`tr[data-index="${idx}"]`);

        if (row && addQty > 0) {
            const newStock = Number(row.dataset.stock) + addQty;
            const minStock = Number(row.dataset.min);
            const status = getStatusInfo(newStock, minStock);

            row.dataset.stock = newStock;
            row.querySelector('.col-stock').textContent = newStock;

            const badge = row.querySelector('.stock-pill');
            badge.className = `stock-pill ${status.cls}`;
            badge.textContent = status.text;

            recalculateSummary();
        }

        restockOverlay.classList.remove('open');
    });

    // Klik tombol "+ Tambah stok"
    document.getElementById('openAddStockModalBtn').addEventListener('click', () => {
        addStockForm.reset();
        newStockProductIdInput.value = '';
        newStockCategorySelect.value = '';
        newStockNameInput.setCustomValidity('');
        optionItems.forEach((item) => {
            item.classList.remove('selected');
            item.style.display = 'block';
        });
        if (comboboxEmptyMsg) comboboxEmptyMsg.style.display = 'none';
        closeCombobox();
        addStockOverlay.classList.add('open');
    });

    // Simpan item stok baru ke baris paling atas tabel
    addStockForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const matched = matchExactOption();
        if (!matched) {
            newStockNameInput.setCustomValidity('Pilih nama produk yang tersedia di daftar.');
            newStockNameInput.reportValidity();
            openCombobox();
            return;
        }

        const productId = matched.dataset.id;
        const name = matched.dataset.name.trim();
        const category = newStockCategorySelect.value;
        const stock = Number(document.getElementById('newStockQty').value);
        const minStock = Number(document.getElementById('newStockMin').value);
        const status = getStatusInfo(stock, minStock);
        const newIndex = tableBody.querySelectorAll('tr').length;

        const tr = document.createElement('tr');
        tr.dataset.index = newIndex;
        tr.dataset.productId = productId;
        tr.dataset.name = name;
        tr.dataset.category = category;
        tr.dataset.stock = stock;
        tr.dataset.min = minStock;

        tr.innerHTML = `
            <td class="col-product">${name}</td>
            <td>${category}</td>
            <td class="col-stock">${stock}</td>
            <td class="col-min">${minStock}</td>
            <td class="col-status"><span class="stock-pill ${status.cls}">${status.text}</span></td>
            <td class="col-action"><button type="button" class="btn-restock">Restock</button></td>
        `;

        tableBody.prepend(tr);
        recalculateSummary();
        closeCombobox();
        addStockOverlay.classList.remove('open');
    });
});