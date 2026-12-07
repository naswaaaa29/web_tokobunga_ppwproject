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

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase();
            document.querySelectorAll('#addressList .address-card').forEach((card) => {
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
    // ================= CRUD DAFTAR ALAMAT =================
    // const modalAlamat = document.getElementById('modalAlamat');
    const modalAlamatTitle = document.getElementById('modalAlamatTitle');
    const formAlamat = document.getElementById('formAlamat');
    const btnAddAddress = document.getElementById('btnAddAddress');
    const addressList = document.getElementById('addressList');

    const inputAlamatId = document.getElementById('alamatId');
    const inputAlamatLabel = document.getElementById('alamatLabel');
    const inputAlamatPhone = document.getElementById('alamatPhone');
    const inputAlamatDetail = document.getElementById('alamatDetail');
    const inputAlamatUtama = document.getElementById('alamatUtama');

    function openAlamatModal(mode, card = null) {
        formAlamat.reset();
        if (mode === 'add') {
            modalAlamatTitle.textContent = 'Tambah Alamat Baru';
            inputAlamatId.value = '';
            inputAlamatUtama.checked = addressList.children.length === 0;
        } else if (mode === 'edit' && card) {
            modalAlamatTitle.textContent = 'Ubah Alamat';
            inputAlamatId.value = card.dataset.id;
            inputAlamatLabel.value = card.querySelector('.address-title').textContent.trim();
            inputAlamatPhone.value = card.querySelector('.address-phone').textContent.trim();
            inputAlamatDetail.value = card.querySelector('.address-detail').textContent.trim();
            inputAlamatUtama.checked = card.dataset.utama === 'true';
        }
        modalAlamat.classList.add('show');
    }

    // Buka modal tambah
    if (btnAddAddress) {
        btnAddAddress.addEventListener('click', () => openAlamatModal('add'));
    }

    // Event delegation untuk Ubah & Hapus pada card alamat
    if (addressList) {
        addressList.addEventListener('click', (e) => {
            const editBtn = e.target.closest('.btn-edit-address');
            const deleteBtn = e.target.closest('.btn-delete-address');

            if (editBtn) {
                e.preventDefault();
                const card = editBtn.closest('.address-card');
                openAlamatModal('edit', card);
            }

            if (deleteBtn) {
                e.preventDefault();
                const card = deleteBtn.closest('.address-card');
                const title = card.querySelector('.address-title').textContent;
                if (confirm(`Hapus alamat "${title}"?`)) {
                    card.remove();
                }
            }
        });
    }

    // Simpan alamat baru atau hasil edit
    // if (formAlamat) {
    //     formAlamat.addEventListener('submit', (e) => {
    //         e.preventDefault();

    //         const id = inputAlamatId.value;
    //         const label = inputAlamatLabel.value.trim();
    //         const phone = inputAlamatPhone.value.trim();
    //         const detail = inputAlamatDetail.value.trim();
    //         const isUtama = inputAlamatUtama.checked;

    //         // Jika dijadikan utama, hapus badge "Utama" dari card lain
    //         if (isUtama) {
    //             addressList.querySelectorAll('.address-card').forEach((c) => {
    //                 c.dataset.utama = 'false';
    //                 const badge = c.querySelector('.badge-success');
    //                 if (badge) badge.remove();
    //             });
    //         }

    //         const badgeHTML = isUtama ? `<span class="status-badge badge-success">Utama</span>` : '';

    //         if (id) {
    //             // Update card yang sudah ada
    //             const existingCard = addressList.querySelector(`.address-card[data-id="${id}"]`);
    //             if (existingCard) {
    //                 existingCard.dataset.utama = isUtama ? 'true' : 'false';
    //                 existingCard.innerHTML = `
    //                     ${badgeHTML}
    //                     <h4 class="address-title">${label}</h4>
    //                     <p class="address-phone">${phone}</p>
    //                     <div class="address-bottom-row">
    //                         <p class="address-detail">${detail}</p>
    //                         <div class="address-actions">
    //                             <a href="#" class="link-pink btn-edit-address">Ubah alamat</a>
    //                             <span class="action-sep">|</span>
    //                             <a href="#" class="link-danger btn-delete-address">Hapus</a>
    //                         </div>
    //                     </div>
    //                 `;
    //                 if (isUtama) addressList.prepend(existingCard);
    //             }
    //         } else {
    //             // Tambah card baru
    //             const newId = Date.now().toString();
    //             const newCard = document.createElement('div');
    //             newCard.className = 'address-card';
    //             newCard.dataset.id = newId;
    //             newCard.dataset.utama = isUtama ? 'true' : 'false';
    //             newCard.innerHTML = `
    //                 ${badgeHTML}
    //                 <h4 class="address-title">${label}</h4>
    //                 <p class="address-phone">${phone}</p>
    //                 <div class="address-bottom-row">
    //                     <p class="address-detail">${detail}</p>
    //                     <div class="address-actions">
    //                         <a href="#" class="link-pink btn-edit-address">Ubah alamat</a>
    //                         <span class="action-sep">|</span>
    //                         <a href="#" class="link-danger btn-delete-address">Hapus</a>
    //                     </div>
    //                 </div>
    //             `;

    //             if (isUtama) {
    //                 addressList.prepend(newCard);
    //             } else {
    //                 addressList.appendChild(newCard);
    //             }
    //         }

    //         modalAlamat.classList.remove('show');
    //     });
    // }

    // Otomatis buka tab sesuai query parameter di URL (misal: /profile?tab=riwayat)
    const urlParams = new URLSearchParams(window.location.search);
    const activeTabParam = urlParams.get('tab');

    if (activeTabParam) {
        const targetBtn = document.querySelector(`.tab-btn[data-tab="${activeTabParam}"]`);
        const targetPanel = document.getElementById(`tab-${activeTabParam}`);

        if (targetBtn && targetPanel) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(panel => panel.classList.remove('active'));

            targetBtn.classList.add('active');
            targetPanel.classList.add('active');
        }
    }
});