document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('inventoryTableBody');
    const restockOverlay = document.getElementById('restockModalOverlay');
    const addStockOverlay = document.getElementById('addStockModalOverlay');

    const restockForm = document.getElementById('restockForm');
    const addStockForm = document.getElementById('addStockForm');

    const summaryTotalEl = document.getElementById('summaryTotal');
    const summaryLowEl = document.getElementById('summaryLow');
    const summaryEmptyEl = document.getElementById('summaryEmpty');
    const summaryRestockEl = document.getElementById('summaryRestock');

    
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

        summaryTotalEl.textContent = rows.length;
        summaryLowEl.textContent = lowCount;
        summaryEmptyEl.textContent = emptyCount;
        summaryRestockEl.textContent = lowCount + emptyCount;
    }

    // Tutup modal lewat tombol batal/X atau klik area gelap
    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-close-modal');
            document.getElementById(targetId)?.classList.remove('open');
        });
    });

    [restockOverlay, addStockOverlay].forEach((overlay) => {
        overlay?.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.classList.remove('open');
        });
    });

    // Klik tombol "Restock" di tabel
    tableBody.addEventListener('click', (e) => {
        const restockBtn = e.target.closest('.btn-restock');
        if (!restockBtn) return;

        const row = restockBtn.closest('tr');

        document.getElementById('restockItemId').value = row.dataset.id;
        document.getElementById('restockItemType').value = row.dataset.type;
        document.getElementById('restockProductName').value = row.dataset.name;
        document.getElementById('restockCurrentQty').value = row.dataset.stock;
        document.getElementById('restockAddQty').value = 10;

        restockOverlay.classList.add('open');
    });

    // Simpan hasil Restock ke database
    restockForm.addEventListener('submit', (e) => {
        const addQty = Number(document.getElementById('restockAddQty').value);

        if (addQty < 1 || !Number.isInteger(addQty)) {
            e.preventDefault();
            alert('Jumlah restock minimal 1.');
        }
    });

    // Klik tombol "+ Tambah stok"
    document.getElementById('openAddStockModalBtn').addEventListener('click', () => {
        addStockForm.reset();
        addStockOverlay.classList.add('open');
    });

    // Simpan item stok baru ke baris paling atas tabel
  
});