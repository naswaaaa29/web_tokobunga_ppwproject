document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('pricingTableBody');
    const editOverlay = document.getElementById('editPriceModalOverlay');
    const promoOverlay = document.getElementById('promoModalOverlay');

    const editForm = document.getElementById('editPriceForm');
    const editCostInput = document.getElementById('editCostInput');
    const editSellInput = document.getElementById('editSellInput');
    const editMarginPreview = document.getElementById('editMarginPreview');
    const editDiscountInput = document.getElementById('editDiscountInput');

    const promoList = document.getElementById('promoList');
    const promoForm = document.getElementById('promoForm');
    const promoModalTitle = document.getElementById('promoModalTitle');
    const editPromoIdInput = document.getElementById('editPromoId');
    const promoNameInput = document.getElementById('promoNameInput');
    const promoDiscountInput = document.getElementById('promoDiscountInput');
    const promoEndInput = document.getElementById('promoEndInput');
    const promoProductChecklist = document.getElementById('promoProductChecklist');
    const deletePromoBtn = document.getElementById('deletePromoBtn');

    function formatRupiah(num) {
        return 'Rp' + Math.round(num).toLocaleString('id-ID');
    }

    function calcMargin(cost, sell) {
        if (sell <= 0) return 0;
        return Math.round(((sell - cost) / sell) * 100);
    }

    function formatShortDate(isoDate) {
        if (!isoDate) return '-';
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const parts = isoDate.split('-');
        if (parts.length !== 3) return isoDate;
        return `${Number(parts[2])} ${months[Number(parts[1]) - 1]}`;
    }

    // Tutup semua modal
    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-close-modal');
            document.getElementById(targetId)?.classList.remove('open');
        });
    });

    [editOverlay, promoOverlay].forEach((overlay) => {
        overlay?.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.classList.remove('open');
        });
    });

    // ================= UBAH HARGA SATUAN =================
    function syncMarginPreview() {
        const cost = Number(editCostInput.value) || 0;
        const sell = Number(editSellInput.value) || 0;
        editMarginPreview.value = `${calcMargin(cost, sell)}%`;
    }

    editCostInput.addEventListener('input', syncMarginPreview);
    editSellInput.addEventListener('input', syncMarginPreview);

    tableBody.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-edit-price');
        if (!btn) return;

        const row = btn.closest('tr');
        document.getElementById('editPriceRowIndex').value = row.dataset.index;
        document.getElementById('editPriceProductName').value = row.dataset.name;
        editCostInput.value = row.dataset.cost;
        editSellInput.value = row.dataset.price;
        editDiscountInput.value = row.dataset.discount;
        syncMarginPreview();

        editOverlay.classList.add('open');
    });

    editForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const idx = document.getElementById('editPriceRowIndex').value;
        const row = tableBody.querySelector(`tr[data-index="${idx}"]`);

        if (row) {
            const newCost = Number(editCostInput.value) || 0;
            const newPrice = Number(editSellInput.value) || 0;
            const newDiscount = Number(editDiscountInput.value) || 0;
            const newMargin = calcMargin(newCost, newPrice);

            row.dataset.cost = newCost;
            row.dataset.price = newPrice;
            row.dataset.discount = newDiscount;

            row.querySelector('.col-cost').textContent = formatRupiah(newCost);
            row.querySelector('.col-price').textContent = formatRupiah(newPrice);
            row.querySelector('.col-margin').textContent = `${newMargin}%`;
            row.querySelector('.col-discount').textContent = newDiscount > 0 ? `${newDiscount}%` : '-';
        }

        editOverlay.classList.remove('open');
    });

    // ================= ATUR HARGA MASSAL =================
    const bulkForm = document.getElementById('bulkPriceForm');
    const bulkFeedback = document.getElementById('bulkFeedback');

    bulkForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const selectedCategory = document.getElementById('bulkCategory').value;
        const percent = Number(document.getElementById('bulkPercent').value);

        if (!selectedCategory || isNaN(percent) || percent === 0) return;

        const rows = Array.from(tableBody.querySelectorAll('tr'));
        let updatedCount = 0;

        rows.forEach((row) => {
            if (selectedCategory === 'all' || row.dataset.category === selectedCategory) {
                const cost = Number(row.dataset.cost);
                const oldPrice = Number(row.dataset.price);
                const newPrice = Math.max(1000, Math.round((oldPrice * (1 + percent / 100)) / 1000) * 1000);
                const newMargin = calcMargin(cost, newPrice);

                row.dataset.price = newPrice;
                row.querySelector('.col-price').textContent = formatRupiah(newPrice);
                row.querySelector('.col-margin').textContent = `${newMargin}%`;
                updatedCount++;
            }
        });

        const sign = percent > 0 ? `+${percent}%` : `${percent}%`;
        bulkFeedback.textContent = `Harga ${updatedCount} produk diperbarui (${sign}).`;
        document.getElementById('bulkPercent').value = '';
    });

    // ================= TAMBAH & EDIT PROMO =================
    function renderProductChecklist(selectedIndices = []) {
        const rows = Array.from(tableBody.querySelectorAll('tr'));
        promoProductChecklist.innerHTML = '';

        rows.forEach((row) => {
            const idx = row.dataset.index;
            const name = row.dataset.name;
            const price = Number(row.dataset.price);
            const isChecked = selectedIndices.includes(idx);

            const label = document.createElement('label');
            label.className = 'promo-check-item';
            label.innerHTML = `
                <span class="promo-check-left">
                    <input type="checkbox" value="${idx}" ${isChecked ? 'checked' : ''}>
                    <span>${name}</span>
                </span>
                <span class="promo-check-price">${formatRupiah(price)}</span>
            `;
            promoProductChecklist.appendChild(label);
        });
    }

    function applyPromoToTable(selectedIndices, discountPercent, prevIndices = []) {
        // Reset diskon pada produk yang dihapus dari promo ini
        prevIndices.forEach((idx) => {
            if (!selectedIndices.includes(idx)) {
                const row = tableBody.querySelector(`tr[data-index="${idx}"]`);
                if (row) {
                    row.dataset.discount = 0;
                    row.querySelector('.col-discount').textContent = '-';
                }
            }
        });

        // Terapkan diskon baru ke produk yang dicentang
        selectedIndices.forEach((idx) => {
            const row = tableBody.querySelector(`tr[data-index="${idx}"]`);
            if (row) {
                row.dataset.discount = discountPercent;
                row.querySelector('.col-discount').textContent = discountPercent > 0 ? `${discountPercent}%` : '-';
            }
        });
    }

    // Buka modal Tambah Promo
    document.getElementById('openAddPromoBtn').addEventListener('click', () => {
        promoModalTitle.textContent = 'Tambah Promo';
        editPromoIdInput.value = '';
        promoForm.reset();
        promoDiscountInput.value = 10;
        deletePromoBtn.style.display = 'none';
        renderProductChecklist([]);
        promoOverlay.classList.add('open');
    });

    // Buka modal Edit Promo
    promoList.addEventListener('click', (e) => {
        const editBtn = e.target.closest('.btn-edit-promo');
        if (!editBtn) return;

        const promoItem = editBtn.closest('.promo-item');
        const selectedProducts = promoItem.dataset.products
            ? promoItem.dataset.products.split(',').filter(Boolean)
            : [];

        promoModalTitle.textContent = 'Ubah Promo';
        editPromoIdInput.value = promoItem.dataset.promoId;
        promoNameInput.value = promoItem.dataset.title;
        promoDiscountInput.value = promoItem.dataset.discount;
        promoEndInput.value = promoItem.dataset.end;
        deletePromoBtn.style.display = 'inline-flex';

        renderProductChecklist(selectedProducts);
        promoOverlay.classList.add('open');
    });

    // Simpan Promo (Tambah baru atau Update promo lama)
    promoForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const existingId = editPromoIdInput.value;
        const title = promoNameInput.value.trim();
        const discount = Number(promoDiscountInput.value) || 0;
        const endDate = promoEndInput.value;
        const checkedBoxes = Array.from(promoProductChecklist.querySelectorAll('input[type="checkbox"]:checked'));
        const selectedIndices = checkedBoxes.map((cb) => cb.value);

        const metaText = `${discount}% · ${selectedIndices.length} produk · berakhir ${formatShortDate(endDate)}`;

        if (existingId) {
            const promoItem = promoList.querySelector(`.promo-item[data-promo-id="${existingId}"]`);
            if (promoItem) {
                const prevIndices = promoItem.dataset.products
                    ? promoItem.dataset.products.split(',').filter(Boolean)
                    : [];

                promoItem.dataset.title = title;
                promoItem.dataset.discount = discount;
                promoItem.dataset.end = endDate;
                promoItem.dataset.products = selectedIndices.join(',');

                promoItem.querySelector('.promo-name').textContent = title;
                promoItem.querySelector('.promo-meta').textContent = metaText;

                applyPromoToTable(selectedIndices, discount, prevIndices);
            }
        } else {
            const newId = 'promo-' + Date.now();
            const div = document.createElement('div');
            div.className = 'promo-item';
            div.dataset.promoId = newId;
            div.dataset.title = title;
            div.dataset.discount = discount;
            div.dataset.end = endDate;
            div.dataset.products = selectedIndices.join(',');

            div.innerHTML = `
                <div class="promo-item-info">
                    <strong class="promo-name">${title}</strong>
                    <p class="promo-meta">${metaText}</p>
                </div>
                <button type="button" class="btn-edit-promo" title="Ubah promo">
                    <span class="material-symbols-outlined">edit</span>
                </button>
            `;
            promoList.appendChild(div);
            applyPromoToTable(selectedIndices, discount, []);
        }

        promoOverlay.classList.remove('open');
    });

    // Hapus Promo
    deletePromoBtn.addEventListener('click', () => {
        const existingId = editPromoIdInput.value;
        const promoItem = promoList.querySelector(`.promo-item[data-promo-id="${existingId}"]`);
        if (promoItem) {
            const prevIndices = promoItem.dataset.products
                ? promoItem.dataset.products.split(',').filter(Boolean)
                : [];
            applyPromoToTable([], 0, prevIndices);
            promoItem.remove();
        }
        promoOverlay.classList.remove('open');
    });
});