document.addEventListener('DOMContentLoaded', () => {
    // 1. Perpindahan Tab Utama (Biodata, Riwayat, Alamat, Keamanan)
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;

            tabBtns.forEach((b) => b.classList.remove('active'));
            tabPanels.forEach((p) => p.classList.remove('active'));

            btn.classList.add('active');
            document.getElementById(`tab-${target}`).classList.add('active');
        });
    });

    // 2. Accordion Menu Sidebar Kiri
    document.querySelectorAll('[data-accordion]').forEach((header) => {
        header.addEventListener('click', () => {
            header.closest('.sidebar-group').classList.toggle('collapsed');
        });
    });

    // 3. Filter Status Riwayat Pemesanan (Semua / Berlangsung / Berhasil)
    const filterPills = document.querySelectorAll('.filter-pill');
    const orderCards = document.querySelectorAll('.order-card');

    filterPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            const filter = pill.dataset.filter;

            filterPills.forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');

            orderCards.forEach((card) => {
                if (filter === 'semua' || card.dataset.status === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // 4. Live Search Daftar Alamat
    const searchInput = document.getElementById('addressSearchInput');
    const addressCards = document.querySelectorAll('.address-card');

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase();
            addressCards.forEach((card) => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(keyword) ? 'block' : 'none';
            });
        });
    }

    // 5. Preview Foto Profil saat Pilih Foto
    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');

    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    photoPreview.style.backgroundImage = `url('${ev.target.result}')`;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // 6. Buka, Tutup, dan Pindah Antar Modal (Lacak Pesanan & Detail Transaksi)
    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.dataset.openModal);
            if (modal) modal.classList.add('show');
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.modal-overlay').classList.remove('show');
        });
    });

    // Tutup modal jika klik area gelap di luar kotak
    document.querySelectorAll('.modal-overlay').forEach((overlay) => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('show');
            }
        });
    });

    // Pindah dari Modal Lacak Pesanan langsung ke Modal Detail Transaksi
    document.querySelectorAll('[data-switch-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.modal-overlay').classList.remove('show');
            const targetModal = document.getElementById(btn.dataset.switchModal);
            if (targetModal) targetModal.classList.add('show');
        });
    });
});