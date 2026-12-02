document.addEventListener('DOMContentLoaded', () => {
    // State pilihan user (Default: Medium Bouquet)
    const state = {
        sizeName: 'Medium Bouquet',
        maxFlowers: 15,
        basePrice: 150000,
        totalFlowers: 0,
        wrapperName: 'Kraft / Matte Paper',
        zoomScale: 1
    };

    const formatRupiah = (num) => 'Rp' + num.toLocaleString('id-ID');

    // 1. Tombol "Mulai Custom Sekarang >" dari Hero ke Step 1
    const btnStartCustom = document.getElementById('btnStartCustom');
    const cbHeroView = document.getElementById('cbHeroView');
    const cbWizardView = document.getElementById('cbWizardView');

    if (btnStartCustom) {
        btnStartCustom.addEventListener('click', () => {
            cbHeroView.style.display = 'none';
            cbWizardView.style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 2. Fungsi Perpindahan Step (1 - 4) + Update Stepper
    window.goToStep = function (targetStep) {
        document.querySelectorAll('.cb-step-panel').forEach((panel) => {
            panel.classList.remove('active');
        });
        document.getElementById(`step-${targetStep}`).classList.add('active');

        // Update lingkaran & garis stepper
        document.querySelectorAll('[data-step-indicator]').forEach((item) => {
            const stepNum = parseInt(item.dataset.stepIndicator, 10);
            item.classList.remove('active', 'completed');
            if (stepNum < targetStep) {
                item.classList.add('completed');
            } else if (stepNum === targetStep) {
                item.classList.add('active');
            }
        });

        document.querySelectorAll('[data-line]').forEach((line) => {
            const lineNum = parseInt(line.dataset.line, 10);
            line.classList.toggle('completed', lineNum < targetStep);
        });

        // Update Ringkasan jika masuk Step 4
        if (targetStep === 4) {
            document.getElementById('summarySizeName').textContent = state.sizeName;
            document.getElementById('summaryFlowerCount').textContent = `${state.totalFlowers} bunga`;
            document.getElementById('summaryBasePrice').textContent = 'Rp.' + state.basePrice.toLocaleString('id-ID');
            document.getElementById('summaryWrapperName').textContent = state.wrapperName;
            document.getElementById('summarySubtotal').textContent = formatRupiah(state.basePrice);
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    // 3. Step 1: Pilih Ukuran Buket (Small / Medium / Large)
    document.querySelectorAll('.size-card').forEach((card) => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.size-card').forEach((c) => c.classList.remove('selected'));
            card.classList.add('selected');

            state.sizeName = card.dataset.size;
            state.maxFlowers = parseInt(card.dataset.max, 10);
            state.basePrice = parseInt(card.dataset.price, 10);

            // Reset hitungan bunga jika melebihi kapasitas ukuran baru
            if (state.totalFlowers > state.maxFlowers) {
                resetAllFlowers();
            }
            document.getElementById('maxFlowerCount').textContent = state.maxFlowers;
        });
    });

    // 4. Step 2: Tambah / Kurang Bunga & Validasi
    const alertBox = document.getElementById('flowerAlert');

    function updateFlowerCounter() {
        let sum = 0;
        document.querySelectorAll('.flower-card .qty-val').forEach((el) => {
            sum += parseInt(el.textContent, 10);
        });
        state.totalFlowers = sum;
        document.getElementById('currentFlowerCount').textContent = sum;

        if (sum > 0 && alertBox) {
            alertBox.style.display = 'none';
        }
    }

    document.querySelectorAll('.flower-card:not(.out-of-stock)').forEach((card) => {
        const minusBtn = card.querySelector('.minus');
        const plusBtn = card.querySelector('.plus');
        const valEl = card.querySelector('.qty-val');

        plusBtn.addEventListener('click', () => {
            if (state.totalFlowers >= state.maxFlowers) {
                alert(`Maksimal ${state.maxFlowers} bunga untuk ukuran ${state.sizeName}.`);
                return;
            }
            valEl.textContent = parseInt(valEl.textContent, 10) + 1;
            updateFlowerCounter();
        });

        minusBtn.addEventListener('click', () => {
            const current = parseInt(valEl.textContent, 10);
            if (current > 0) {
                valEl.textContent = current - 1;
                updateFlowerCounter();
            }
        });
    });

    // Filter Kategori Bunga
    document.querySelectorAll('.cat-pill').forEach((pill) => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('.cat-pill').forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');

            const selectedCat = pill.dataset.cat;
            document.querySelectorAll('.flower-card').forEach((card) => {
                if (selectedCat === 'all' || card.dataset.category === selectedCat) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // Validasi tombol Next: Wrapper
    document.getElementById('btnToWrapper').addEventListener('click', () => {
        if (state.totalFlowers < 1) {
            alertBox.style.display = 'flex';
            return;
        }
        goToStep(3);
    });

    // Reset Bunga
    function resetAllFlowers() {
        document.querySelectorAll('.flower-card .qty-val').forEach((el) => {
            el.textContent = '0';
        });
        updateFlowerCounter();
    }
    document.getElementById('btnResetFlowers').addEventListener('click', resetAllFlowers);

    // 5. Step 3: Pilih Wrapper
    document.querySelectorAll('.wrapper-card').forEach((card) => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.wrapper-card').forEach((c) => c.classList.remove('selected'));
            card.classList.add('selected');
            state.wrapperName = card.dataset.wrapper;
        });
    });

    // 6. Zoom Preview Canvas (+ / -)
    const applyZoom = (stageId, delta) => {
        state.zoomScale = Math.min(1.4, Math.max(0.7, state.zoomScale + delta));
        const stage = document.getElementById(stageId);
        if (stage) stage.style.transform = `scale(${state.zoomScale})`;
    };

    document.getElementById('zoomInBtn').addEventListener('click', () => applyZoom('bouquetPreviewStage', 0.1));
    document.getElementById('zoomOutBtn').addEventListener('click', () => applyZoom('bouquetPreviewStage', -0.1));
    document.getElementById('zoomInWrapBtn').addEventListener('click', () => applyZoom('wrapperPreviewStage', 0.1));
    document.getElementById('zoomOutWrapBtn').addEventListener('click', () => applyZoom('wrapperPreviewStage', -0.1));

    // 7. Tombol Masukkan ke Keranjang
    document.getElementById('btnAddToCart').addEventListener('click', () => {
        alert(`Custom ${state.sizeName} (${state.totalFlowers} bunga, ${state.wrapperName}) berhasil ditambahkan ke keranjang!`);
    });
});