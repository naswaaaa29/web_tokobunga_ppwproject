<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Buket - Florea</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite([
        'resources/css/global.css',
        'resources/css/custom-buket.css',
        'resources/js/global.js',
        'resources/js/custom-buket.js'
    ])
</head>

<body>
    @include('navbarafter')
<!-- ==================== VIEW 0: LANDING HERO CUSTOM BUKET ==================== -->
    <section class="cb-hero-section" id="cbHeroView">
        <div class="cb-hero-container">
            <!-- Slot Foto Hero Buket (Ganti src dengan foto PNG transparanmu) -->
            <div class="cb-hero-image-slot">
                <img src="{{ asset('images/custom-hero-bouquet.png') }}" 
                     alt="Buket Bunga Custom Florea" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="photo-placeholder-box hero-placeholder" style="display:none;">
                    <span>[Masukkan Foto Buket Hero di sini:<br>public/images/custom-hero-bouquet.png]</span>
                </div>
            </div>

            <!-- Teks Kanan -->
            <div class="cb-hero-content">
                <p class="cb-hero-tagline">Pilih bunga favoritmu &bull; Sesuaikan desainnya &bull; Buat momen lebih spesial</p>
                <h1 class="cb-hero-title">
                    More than flowers,<br>
                    <span>it's a feeling!</span>
                </h1>
                <p class="cb-hero-desc">
                    Rayakan setiap momen spesial dengan buket bunga terbaik dari Florea. Pilih bunga, wrapping, hingga pita sesuai selera dan momen spesialmu!
                </p>
                <button type="button" class="cb-btn-solid" id="btnStartCustom">
                    Mulai Custom Sekarang &rsaquo;
                </button>
            </div>
        </div>
    </section>

    <!-- ==================== VIEW 1-4: WIZARD CUSTOM BUKET ==================== -->
    <main class="cb-wizard-wrapper" id="cbWizardView" style="display: none;">
        <div class="cb-container">

            <!-- Header Judul & Stepper -->
            <div class="cb-header">
                <h1 class="cb-main-title">Buket Bunga Custom</h1>
                <p class="cb-main-subtitle">Rangkai buket impianmu dengan mudah dan buat setiap momen lebih spesial</p>

                <!-- Stepper 1 - 4 -->
                <div class="cb-stepper">
                    <div class="step-item active" data-step-indicator="1">
                        <div class="step-circle">1</div>
                        <span class="step-label">Size</span>
                    </div>
                    <div class="step-line" data-line="1"></div>
                    <div class="step-item" data-step-indicator="2">
                        <div class="step-circle">2</div>
                        <span class="step-label">Customize</span>
                    </div>
                    <div class="step-line" data-line="2"></div>
                    <div class="step-item" data-step-indicator="3">
                        <div class="step-circle">3</div>
                        <span class="step-label">Wrapper</span>
                    </div>
                    <div class="step-line" data-line="3"></div>
                    <div class="step-item" data-step-indicator="4">
                        <div class="step-circle">4</div>
                        <span class="step-label">Order</span>
                    </div>
                </div>
            </div>

            <!-- ================= STEP 1: SIZE ================= -->
            <div class="cb-step-panel active" id="step-1">
                <div class="step-center-heading">
                    <h2>Pilih ukuran buket</h2>
                    <p>Pilih ukuran buket untuk menentukan jumlah bunga yang bisa kamu pilih.</p>
                </div>

                <div class="size-grid">
                    <!-- Small -->
                    <div class="size-card" data-size="Small Bouquet" data-max="10" data-price="100000">
                        <div class="size-photo-slot">
                            <!-- Ganti src dengan foto ukuran Small -->
                            <img src="{{ asset('images/size-small.png') }}" alt="Small Bouquet" onerror="this.style.display='none';">
                        </div>
                        <div class="size-card-info">
                            <h3>Small</h3>
                            <span class="size-count">(10 bunga)</span>
                            <p class="size-price">Start from Rp.100.000</p>
                        </div>
                    </div>

                    <!-- Medium (Default Active) -->
                    <div class="size-card selected" data-size="Medium Bouquet" data-max="15" data-price="150000">
                        <span class="badge-bestseller">Best seller</span>
                        <div class="size-photo-slot">
                            <!-- Ganti src dengan foto ukuran Medium -->
                            <img src="{{ asset('images/size-medium.png') }}" alt="Medium Bouquet" onerror="this.style.display='none';">
                        </div>
                        <div class="size-card-info">
                            <h3>Medium</h3>
                            <span class="size-count">(15 bunga)</span>
                            <p class="size-price">Start from Rp.150.000</p>
                        </div>
                    </div>

                    <!-- Large -->
                    <div class="size-card" data-size="Large Bouquet" data-max="20" data-price="200000">
                        <div class="size-photo-slot">
                            <!-- Ganti src dengan foto ukuran Large -->
                            <img src="{{ asset('images/size-large.png') }}" alt="Large Bouquet" onerror="this.style.display='none';">
                        </div>
                        <div class="size-card-info">
                            <h3>Large</h3>
                            <span class="size-count">(20 bunga)</span>
                            <p class="size-price">Start from Rp.200.000</p>
                        </div>
                    </div>
                </div>

                <div class="step-actions-center">
                    <button type="button" class="cb-btn-solid" onclick="goToStep(2)">Next: Customize</button>
                </div>
            </div>

            <!-- ================= STEP 2: CUSTOMIZE FLOWERS ================= -->
            <div class="cb-step-panel" id="step-2">
                <div class="two-col-workspace">
                    <!-- Kiri: Pilihan Bunga -->
                    <div class="white-panel">
                        <h2 class="panel-title">Add your flowers</h2>
                        <p class="panel-subtitle">Pilih bunga favoritmu, dengan maksimum sesuai ukuran buket yang dipilih.</p>
                        <hr class="panel-divider">

                        <!-- Filter Kategori -->
                        <div class="category-pills">
                            <button type="button" class="cat-pill active" data-cat="all">Semua</button>
                            <button type="button" class="cat-pill" data-cat="rose">Rose</button>
                            <button type="button" class="cat-pill" data-cat="babys-breath">Baby's Breath</button>
                            <button type="button" class="cat-pill" data-cat="sunflower">Sunflower</button>
                            <button type="button" class="cat-pill" data-cat="hydrangea">Hydrangea</button>
                            <button type="button" class="cat-pill" data-cat="greeneries">Greeneries</button>
                        </div>

                        <!-- Alert Validasi -->
                        <div class="cb-alert-box" id="flowerAlert">
                            <div class="alert-left">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <span><strong>Ups!</strong> Pilih minimal 1 bunga dulu sebelum lanjut ke buket</span>
                            </div>
                            <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">&times;</button>
                        </div>

                        <!-- Grid Kartu Bunga -->
                        <div class="flower-grid">
                            <!-- Item Bunga 1 -->
                            <div class="flower-card" data-category="rose" data-flower-name="Mawar Pink">
                                <span class="stock-badge badge-limited">Stok terbatas</span>
                                <div class="flower-photo-slot">
                                    <!-- Ganti src dengan foto bunga -->
                                    <img src="{{ asset('images/flower-mawar-pink.png') }}" alt="Mawar Pink" onerror="this.style.display='none';">
                                </div>
                                <div class="flower-card-body">
                                    <h4>Mawar Pink</h4>
                                    <p>Mawar warnanya pink hehe</p>
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn minus">&minus;</button>
                                        <span class="qty-val">0</span>
                                        <button type="button" class="qty-btn plus">+</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Item Bunga 2 (Stok Habis) -->
                            <div class="flower-card out-of-stock" data-category="rose" data-flower-name="Mawar Putih">
                                <span class="stock-badge badge-empty">Stok habis</span>
                                <div class="flower-photo-slot">
                                    <!-- Ganti src dengan foto bunga -->
                                    <img src="{{ asset('images/flower-mawar-putih.png') }}" alt="Mawar Putih" onerror="this.style.display='none';">
                                </div>
                                <div class="flower-card-body">
                                    <h4>Mawar Pink</h4>
                                    <p>Mawar warnanya pink hehe</p>
                                    <div class="qty-control disabled">
                                        <button type="button" class="qty-btn" disabled>&minus;</button>
                                        <span class="qty-val">0</span>
                                        <button type="button" class="qty-btn" disabled>+</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Item Bunga 3 (Tambahan siap diisi foto) -->
                            <div class="flower-card" data-category="sunflower" data-flower-name="Sunflower">
                                <div class="flower-photo-slot">
                                    <img src="{{ asset('images/flower-sunflower.png') }}" alt="Sunflower" onerror="this.style.display='none';">
                                </div>
                                <div class="flower-card-body">
                                    <h4>Sunflower</h4>
                                    <p>Bunga matahari cerah</p>
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn minus">&minus;</button>
                                        <span class="qty-val">0</span>
                                        <button type="button" class="qty-btn plus">+</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Item Bunga 4 (Tambahan siap diisi foto) -->
                            <div class="flower-card" data-category="greeneries" data-flower-name="Eucalyptus">
                                <div class="flower-photo-slot">
                                    <img src="{{ asset('images/flower-eucalyptus.png') }}" alt="Eucalyptus" onerror="this.style.display='none';">
                                </div>
                                <div class="flower-card-body">
                                    <h4>Eucalyptus</h4>
                                    <p>Daun pelengkap buket</p>
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn minus">&minus;</button>
                                        <span class="qty-val">0</span>
                                        <button type="button" class="qty-btn plus">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Live Preview Buket -->
                    <div class="preview-canvas-box">
                        <div class="flower-counter-pill">
                            <span id="currentFlowerCount">0</span> / <span id="maxFlowerCount">15</span><br>bunga
                        </div>

                        <!-- Tempat Foto/Layer Preview Buket -->
                        <div class="preview-stage" id="bouquetPreviewStage">
                            <img src="{{ asset('images/preview-base.png') }}" alt="Preview Buket" class="preview-img" onerror="this.style.display='none';">
                        </div>

                        <button type="button" class="canvas-btn reset-btn" id="btnResetFlowers">Reset</button>
                        <div class="zoom-controls">
                            <button type="button" class="zoom-btn" id="zoomInBtn">+</button>
                            <button type="button" class="zoom-btn" id="zoomOutBtn">&minus;</button>
                        </div>
                    </div>
                </div>

                <div class="step-actions-between">
                    <button type="button" class="cb-btn-outline" onclick="goToStep(1)">&lsaquo; Kembali</button>
                    <button type="button" class="cb-btn-solid" id="btnToWrapper">Next: Wrapper</button>
                </div>
            </div>

            <!-- ================= STEP 3: WRAPPER ================= -->
            <div class="cb-step-panel" id="step-3">
                <div class="two-col-workspace">
                    <!-- Kiri: Pilihan Wrapper -->
                    <div class="white-panel">
                        <h2 class="panel-title">Choose Your Wrapper</h2>
                        <p class="panel-subtitle">Pilih warna dan jenis wrapping, dan kartu ucapan untuk melengkapi buketmu!</p>
                        <hr class="panel-divider">

                        <div class="wrapper-grid">
                            <!-- Wrapper 1 -->
                            <div class="wrapper-card" data-wrapper="Korean Wrapping" data-wrapper-price="0">
                                <div class="check-badge">&#10003;</div>
                                <div class="wrapper-photo-slot">
                                    <img src="{{ asset('images/wrap-korean-1.png') }}" alt="Korean Wrapping" onerror="this.style.display='none';">
                                </div>
                                <h4>Korean<br>Wrapping</h4>
                            </div>

                            <!-- Wrapper 2 -->
                            <div class="wrapper-card" data-wrapper="Transparent Wrap" data-wrapper-price="0">
                                <div class="check-badge">&#10003;</div>
                                <div class="wrapper-photo-slot">
                                    <img src="{{ asset('images/wrap-transparent-1.png') }}" alt="Transparent Wrap" onerror="this.style.display='none';">
                                </div>
                                <h4>Transparent<br>Wrap</h4>
                            </div>

                            <!-- Wrapper 3 (Default Selected) -->
                            <div class="wrapper-card selected" data-wrapper="Kraft / Matte Paper" data-wrapper-price="0">
                                <div class="check-badge">&#10003;</div>
                                <div class="wrapper-photo-slot">
                                    <img src="{{ asset('images/wrap-kraft-1.png') }}" alt="Kraft / Matte Paper" onerror="this.style.display='none';">
                                </div>
                                <h4>Kraft / Matte<br>Paper</h4>
                            </div>

                            <!-- Wrapper 4 -->
                            <div class="wrapper-card" data-wrapper="Korean Wrapping Pastel" data-wrapper-price="0">
                                <div class="check-badge">&#10003;</div>
                                <div class="wrapper-photo-slot">
                                    <img src="{{ asset('images/wrap-korean-2.png') }}" alt="Korean Wrapping Pastel" onerror="this.style.display='none';">
                                </div>
                                <h4>Korean<br>Wrapping</h4>
                            </div>

                            <!-- Wrapper 5 -->
                            <div class="wrapper-card" data-wrapper="Transparent Wrap Gold" data-wrapper-price="0">
                                <div class="check-badge">&#10003;</div>
                                <div class="wrapper-photo-slot">
                                    <img src="{{ asset('images/wrap-transparent-2.png') }}" alt="Transparent Wrap Gold" onerror="this.style.display='none';">
                                </div>
                                <h4>Transparent<br>Wrap</h4>
                            </div>

                            <!-- Wrapper 6 -->
                            <div class="wrapper-card" data-wrapper="Kraft / Matte Dark" data-wrapper-price="0">
                                <div class="check-badge">&#10003;</div>
                                <div class="wrapper-photo-slot">
                                    <img src="{{ asset('images/wrap-kraft-2.png') }}" alt="Kraft / Matte Dark" onerror="this.style.display='none';">
                                </div>
                                <h4>Kraft / Matte<br>Paper</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Live Preview Buket -->
                    <div class="preview-canvas-box">
                        <div class="preview-stage" id="wrapperPreviewStage">
                            <img src="{{ asset('images/preview-base.png') }}" alt="Preview Buket" class="preview-img" onerror="this.style.display='none';">
                        </div>

                        <button type="button" class="canvas-btn reset-btn" id="btnResetWrapper">Reset</button>
                        <div class="zoom-controls">
                            <button type="button" class="zoom-btn" id="zoomInWrapBtn">+</button>
                            <button type="button" class="zoom-btn" id="zoomOutWrapBtn">&minus;</button>
                        </div>
                    </div>
                </div>

                <div class="step-actions-between">
                    <button type="button" class="cb-btn-outline" onclick="goToStep(2)">&lsaquo; Kembali</button>
                    <button type="button" class="cb-btn-solid" onclick="goToStep(4)">Next: Complete Order</button>
                </div>
            </div>

            <!-- ================= STEP 4: ORDER & RINGKASAN ================= -->
            <div class="cb-step-panel" id="step-4">
                <div class="order-workspace">
                    <!-- Kiri: Form Catatan -->
                    <div class="white-panel">
                        <h2 class="panel-title">Almost done!</h2>
                        <p class="panel-subtitle">Tulis catatan untuk florist jika kamu ada permintaan khusus.</p>
                        <hr class="panel-divider">

                        <label for="floristNote" class="note-label">Catatan</label>
                        <textarea id="floristNote" class="note-textarea" rows="4" placeholder="Tolong gunakan bunga segar, warna lebih soft, atau tanpa duri <3"></textarea>

                        <div class="note-info-banner">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <span>Kami akan berusaha memenuhi permintaanmu sebaik mungkin!</span>
                        </div>
                    </div>

                    <!-- Kanan: Ringkasan Pesanan -->
                    <div class="summary-card">
                        <h3 class="summary-heading">RINGKASAN PESANAN</h3>

                        <div class="summary-product">
                            <div class="summary-thumb">
                                <!-- Slot Thumbnail Buket di Ringkasan -->
                                <img src="{{ asset('images/summary-thumb.png') }}" alt="Ringkasan Buket" onerror="this.style.display='none';">
                            </div>
                            <div class="summary-product-detail">
                                <h4 id="summarySizeName">Medium Bouquet</h4>
                                <span id="summaryFlowerCount">15 bunga</span>
                            </div>
                            <span class="summary-product-price" id="summaryBasePrice">Rp.150.000</span>
                        </div>

                        <hr class="panel-divider">

                        <div class="summary-breakdown">
                            <div class="breakdown-row">
                                <div>
                                    <strong>Wrapping</strong>
                                    <span class="sub-text" id="summaryWrapperName">Kraft / Matte Paper</span>
                                </div>
                                <span>Rp0</span>
                            </div>
                            <div class="breakdown-row">
                                <span>Kartu Ucapan &times; 1</span>
                                <span>Rp0</span>
                            </div>
                        </div>

                        <hr class="panel-divider">

                        <div class="summary-subtotal">
                            <strong>Subtotal</strong>
                            <span class="subtotal-amount" id="summarySubtotal">Rp150.000</span>
                        </div>

                        <button type="button" class="cb-btn-solid btn-full" id="btnAddToCart">
                            Masukkan ke Keranjang
                        </button>

                        <p class="summary-footnote">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            Pesanan baru dibuat setelah pembayaran
                        </p>
                    </div>
                </div>

                <div class="step-actions-between">
                    <button type="button" class="cb-btn-outline" onclick="goToStep(3)">&lsaquo; Kembali</button>
                </div>
            </div>

        </div>
    </main>

    @include('footer')
</body>
</html>