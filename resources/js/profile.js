document.addEventListener('DOMContentLoaded', () => {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');
    const navPesananku = document.getElementById('navPesananku');

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;

            tabBtns.forEach((b) => b.classList.remove('active'));
            tabPanels.forEach((p) => p.classList.remove('active'));

            btn.classList.add('active');
            document.getElementById(`tab-${target}`).classList.add('active');

            if (navPesananku) {
                navPesananku.classList.toggle('active', target === 'riwayat');
            }
        });
    });

    function activateTabFromHash() {
        const hash = window.location.hash;
        if (!hash) return;

        const tabName = hash.replace('#tab-', '');
        const targetBtn = document.querySelector(`.tab-btn[data-tab="${tabName}"]`);

        if (targetBtn) {
            targetBtn.click();
        }
    }

    activateTabFromHash();
    window.addEventListener('hashchange', activateTabFromHash);

    document.querySelectorAll('[data-accordion]').forEach((header) => {
        header.addEventListener('click', () => {
            header.closest('.sidebar-group').classList.toggle('collapsed');
        });
    });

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

    document.querySelectorAll('.modal-overlay').forEach((overlay) => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('show');
            }
        });
    });

    document.querySelectorAll('[data-switch-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.modal-overlay').classList.remove('show');
            const targetModal = document.getElementById(btn.dataset.switchModal);
            if (targetModal) targetModal.classList.add('show');
        });
    });

    // 7. Inline Editing Biodata Diri & Kontak
    const bulanIndo = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    const formatTanggalIndo = (isoDate) => {
        if (!isoDate) return '';
        const [year, month, day] = isoDate.split('-');
        return `${parseInt(day, 10)} ${bulanIndo[parseInt(month, 10) - 1]} ${year}`;
    };

    document.querySelectorAll('.btn-inline-edit').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();

            const row = btn.closest('.info-row');
            const valueSpan = row.querySelector('.info-value');
            const type = row.dataset.type || 'text';
            const rawValue = row.dataset.raw || valueSpan.textContent.trim();

            // Sembunyikan teks lama & tombol Ubah
            valueSpan.style.display = 'none';
            btn.style.display = 'none';

            // Buat input sesuai tipe field
            let inputEl;
            if (type === 'select') {
                inputEl = document.createElement('select');
                ['Wanita', 'Pria'].forEach((opsi) => {
                    const option = document.createElement('option');
                    option.value = opsi;
                    option.textContent = opsi;
                    if (opsi === rawValue) option.selected = true;
                    inputEl.appendChild(option);
                });
            } else {
                inputEl = document.createElement('input');
                inputEl.type = type;
                inputEl.value = rawValue;
            }

            inputEl.className = 'inline-edit-input';
            row.insertBefore(inputEl, btn);
            inputEl.focus();

            let finished = false;
            const finishEdit = (save) => {
                if (finished) return;
                finished = true;

                const newVal = inputEl.value.trim();

                if (save && newVal !== '') {
                    row.dataset.raw = newVal;
                    valueSpan.textContent = (type === 'date')
                        ? formatTanggalIndo(newVal)
                        : newVal;

                    // Jika yang diubah adalah Nama, ikut update nama di sidebar kiri
                    if (row.querySelector('.info-label').textContent.trim() === 'Nama') {
                        const sidebarName = document.querySelector('.user-display-name');
                        if (sidebarName) sidebarName.textContent = newVal;
                    }
                }

                inputEl.remove();
                valueSpan.style.display = '';
                btn.style.display = '';
            };

            // Enter untuk simpan, Escape untuk batal
            inputEl.addEventListener('keydown', (ev) => {
                if (ev.key === 'Enter') {
                    ev.preventDefault();
                    finishEdit(true);
                } else if (ev.key === 'Escape') {
                    finishEdit(false);
                }
            });

            // Simpan otomatis saat klik di luar kolom atau ganti dropdown
            inputEl.addEventListener('blur', () => finishEdit(true));
            if (type === 'select') {
                inputEl.addEventListener('change', () => finishEdit(true));
            }
        });
    });
});