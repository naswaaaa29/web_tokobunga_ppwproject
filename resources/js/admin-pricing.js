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
    const deletePromoForm = document.getElementById('deletePromoForm');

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
        document.getElementById('editPriceItemId').value = row.dataset.id;
        document.getElementById('editPriceItemType').value = row.dataset.type;

        editCostInput.value = row.dataset.cost;
        editSellInput.value = row.dataset.price;
        editDiscountInput.value = row.dataset.discount;
        syncMarginPreview();

        editOverlay.classList.add('open');
    });


    // ================= TAMBAH & EDIT PROMO =================

    // Membuat checklist produk dari database
    function renderProductChecklist(selectedItems = []) {
        const rows = Array.from(tableBody.querySelectorAll('tr'));

        promoProductChecklist.innerHTML = '';

        rows.forEach((row) => {
            const id = row.dataset.id;
            const type = row.dataset.type;
            const name = row.dataset.name;
            const price = Number(row.dataset.price);

            const itemValue = `${type}:${id}`;
            const isChecked = selectedItems.includes(itemValue);

            const label = document.createElement('label');
            label.className = 'promo-check-item';

            const left = document.createElement('span');
            left.className = 'promo-check-left';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'items[]';
            checkbox.value = itemValue;
            checkbox.checked = isChecked;

            const nameText = document.createElement('span');
            nameText.textContent = name;

            const priceText = document.createElement('span');
            priceText.className = 'promo-check-price';
            priceText.textContent = formatRupiah(price);

            left.appendChild(checkbox);
            left.appendChild(nameText);

            label.appendChild(left);
            label.appendChild(priceText);

            promoProductChecklist.appendChild(label);
        });
    }

    // Buka modal Tambah Promo
    document.getElementById('openAddPromoBtn').addEventListener('click', () => {
        promoForm.reset();

        promoModalTitle.textContent = 'Tambah Promo';
        editPromoIdInput.value = '';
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

        promoForm.reset();

        promoModalTitle.textContent = 'Ubah Promo';

        editPromoIdInput.value = promoItem.dataset.promoId;
        promoNameInput.value = promoItem.dataset.title;
        promoDiscountInput.value = promoItem.dataset.discount;
        promoEndInput.value = promoItem.dataset.end;

        deletePromoBtn.style.display = 'inline-flex';

        renderProductChecklist(selectedProducts);

        promoOverlay.classList.add('open');
    });

    // Validasi sebelum menyimpan Promo ke Laravel
    promoForm.addEventListener('submit', (e) => {
        const checkedBoxes = promoProductChecklist.querySelectorAll(
            'input[type="checkbox"]:checked'
        );

        if (checkedBoxes.length === 0) {
            e.preventDefault();
            alert('Pilih minimal satu produk untuk promo.');
        }

        // Jika valid, form otomatis dikirim ke Laravel.
        // Tidak menggunakan preventDefault().
    });

    // Hapus Promo dari database
    deletePromoBtn.addEventListener('click', () => {
        const existingId = editPromoIdInput.value;

        if (!existingId) return;

        const promoItem = promoList.querySelector(
            `.promo-item[data-promo-id="${existingId}"]`
        );

        if (!promoItem) return;

        if (!confirm('Apakah kamu yakin ingin menghapus promo ini?')) {
            return;
        }

        deletePromoForm.action = promoItem.dataset.deleteUrl;
        deletePromoForm.submit();
    });
});