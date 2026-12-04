document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('orderSearchInput');
    const filterPills = document.querySelectorAll('#orderStatusPills .filter-pill');
    const tableBody = document.getElementById('ordersTableBody');
    const emptyState = document.getElementById('ordersEmptyState');

    const detailCard = document.getElementById('orderDetailCard');
    const detailOrderId = document.getElementById('detailOrderId');
    const detailOrderMeta = document.getElementById('detailOrderMeta');
    const detailImageBox = document.getElementById('detailImageBox');
    const detailItemsText = document.getElementById('detailItemsText');
    const detailTotalText = document.getElementById('detailTotalText');
    const detailCardMsg = document.getElementById('detailCardMsg');

    const statusModalOverlay = document.getElementById('statusModalOverlay');
    const modalOrderId = document.getElementById('modalOrderId');
    const modalOrderStatus = document.getElementById('modalOrderStatus');

    const statusLabelMap = {
        accepted: 'Accepted',
        arranging: 'Arranging',
        preparing: 'Preparing',
        completed: 'Completed',
    };

    let activeStatusFilter = 'all';

    function selectOrderRow(row) {
        if (!row) return;
        tableBody.querySelectorAll('tr').forEach((tr) => tr.classList.remove('selected'));
        row.classList.add('selected');

        detailCard.dataset.activeIndex = row.dataset.index;
        detailOrderId.textContent = `Detail ${row.dataset.id}`;
        detailOrderMeta.textContent = `${row.dataset.customer} · ${row.dataset.schedule}`;
        detailItemsText.textContent = row.dataset.items;
        detailTotalText.textContent = row.dataset.total;
        detailCardMsg.textContent = `Pesan kartu: ${row.dataset.cardMsg}`;

        const imgUrl = row.dataset.img;
        if (imgUrl) {
            detailImageBox.innerHTML = `<img src="${imgUrl}" alt="${row.dataset.items}">`;
        } else {
            detailImageBox.innerHTML = `
                <div class="detail-img-placeholder">
                    <span class="material-symbols-outlined">local_florist</span>
                </div>
            `;
        }
    }

    function filterOrders() {
        const keyword = searchInput.value.toLowerCase().trim();
        const rows = Array.from(tableBody.querySelectorAll('tr'));
        let visibleCount = 0;

        rows.forEach((row) => {
            const idText = row.dataset.id.toLowerCase();
            const customerText = row.dataset.customer.toLowerCase();
            const itemsText = row.dataset.items.toLowerCase();
            const status = row.dataset.status;

            const matchSearch = idText.includes(keyword) || customerText.includes(keyword) || itemsText.includes(keyword);
            const matchStatus = activeStatusFilter === 'all' || status === activeStatusFilter;

            if (matchSearch && matchStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        emptyState.style.display = visibleCount === 0 ? 'flex' : 'none';
    }

    searchInput.addEventListener('input', filterOrders);

    filterPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            filterPills.forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');
            activeStatusFilter = pill.dataset.status;
            filterOrders();
        });
    });

    // Klik baris pesanan untuk menampilkan detail di panel kanan
    tableBody.addEventListener('click', (e) => {
        const row = e.target.closest('tr');
        if (row) selectOrderRow(row);
    });

    // Buka modal Update status
    document.getElementById('openStatusModalBtn').addEventListener('click', () => {
        const activeIndex = detailCard.dataset.activeIndex;
        const activeRow = tableBody.querySelector(`tr[data-index="${activeIndex}"]`);
        if (!activeRow) return;

        modalOrderId.value = activeRow.dataset.id;
        modalOrderStatus.value = activeRow.dataset.status;
        statusModalOverlay.classList.add('open');
    });

    function closeStatusModal() {
        statusModalOverlay.classList.remove('open');
    }

    document.getElementById('closeStatusModalBtn').addEventListener('click', closeStatusModal);
    document.getElementById('cancelStatusModalBtn').addEventListener('click', closeStatusModal);
    statusModalOverlay.addEventListener('click', (e) => {
        if (e.target === statusModalOverlay) closeStatusModal();
    });

    // Simpan perubahan status
    document.getElementById('updateStatusForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const activeIndex = detailCard.dataset.activeIndex;
        const activeRow = tableBody.querySelector(`tr[data-index="${activeIndex}"]`);
        const newStatus = modalOrderStatus.value;

        if (activeRow) {
            activeRow.dataset.status = newStatus;
            const pill = activeRow.querySelector('.order-status-pill');
            pill.className = `order-status-pill ${newStatus}`;
            pill.textContent = statusLabelMap[newStatus];
            filterOrders();
        }

        closeStatusModal();
    });
});