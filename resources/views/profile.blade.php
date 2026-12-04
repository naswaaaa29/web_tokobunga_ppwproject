<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Florea - Rangkai Buket Impianmu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400..600,0..1,0" />
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=keyboard_arrow_down,logout,person,shopping_cart"/>

    @vite([
        'resources/css/global.css',
        'resources/css/profile.css',
        'resources/js/global.js',
        'resources/js/profile.js'
    ])
</head>

<body class="profile-body">

    @include('navbarafter')

    <main class="profile-wrapper">
        <div class="profile-container">

            <!-- SIDEBAR KIRI -->
            <aside class="profile-sidebar">
                <div class="sidebar-user">
                    <div class="user-avatar-circle"></div>
                    <h2 class="user-display-name">Nazwa Ismi Z.</h2>
                </div>

                <!-- Accordion: Kotak Masuk -->
                <div class="sidebar-group">
                    <button type="button" class="sidebar-group-header" data-accordion>
                        <span>Kotak Masuk</span>
                        <svg class="chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="18 15 12 9 6 15"></polyline>
                        </svg>
                    </button>
                    <ul class="sidebar-menu">
                        <li><a href="#"><span>Chat</span><span class="badge-notif">1</span></a></li>
                        <li><a href="#"><span>Ulasan</span></a></li>
                        <li><a href="#"><span>Pesan Bantuan</span></a></li>
                        <li><a href="#"><span>Pesanan Dikomplain</span></a></li>
                    </ul>
                </div>

                <!-- Accordion: Pembelian -->
                <div class="sidebar-group">
                    <button type="button" class="sidebar-group-header" data-accordion>
                        <span>Pembelian</span>
                        <svg class="chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="18 15 12 9 6 15"></polyline>
                        </svg>
                    </button>
                    <ul class="sidebar-menu">
                        <li><a href="#"><span>Menunggu Pembayaran</span><span class="badge-notif">1</span></a></li>
                        <li><a href="#"><span>Daftar Transaksi</span></a></li>
                    </ul>
                </div>

                <!-- Accordion: Profil Saya -->
                <div class="sidebar-group">
                    <button type="button" class="sidebar-group-header" data-accordion>
                        <span>Profil Saya</span>
                        <svg class="chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="18 15 12 9 6 15"></polyline>
                        </svg>
                    </button>
                    <ul class="sidebar-menu">
                        <li><a href="#"><span>Wishlist</span><span class="badge-notif">1</span></a></li>
                        <li><a href="#"><span>Toko Favorit</span></a></li>
                        <li><a href="#"><span>Pengaturan</span></a></li>
                    </ul>
                </div>
            </aside>

            <!-- KONTEN UTAMA KANAN -->
            <section class="profile-main-card">
                <!-- Navigasi Tab Utama -->
                <nav class="profile-tabs" role="tablist">
                    <button type="button" class="tab-btn active" data-tab="biodata">Biodata Diri</button>
                    <button type="button" class="tab-btn" data-tab="riwayat">Riwayat Pemesanan</button>
                    <button type="button" class="tab-btn" data-tab="alamat">Daftar Alamat</button>
                    <button type="button" class="tab-btn" data-tab="keamanan">Keamanan</button>
                </nav>

                <!-- ================= TAB 1: BIODATA DIRI ================= -->
                <div class="tab-panel active" id="tab-biodata">
                    <div class="biodata-layout">
                        <!-- Kolom Foto -->
                        <div class="biodata-photo-box">
                            <div class="photo-preview" id="photoPreview"></div>
                            <input type="file" id="photoInput" accept=".jpg,.jpeg,.png" hidden>
                            <button type="button" class="btn-outline-gray" onclick="document.getElementById('photoInput').click()">
                                Pilih Foto
                            </button>
                            <p class="photo-hint">
                                Besar file: maksimum 10.000.000 bytes (10 Megabytes). Ekstensi file yang diperbolehkan: .JPG .JPEG .PNG
                            </p>
                        </div>

                        <!-- Kolom Detail Biodata -->
                        <div class="biodata-info-box">
                            <h3 class="section-subtitle">Ubah Biodata Diri</h3>
                            <div class="info-row" data-type="text" data-raw="Michelle Kezia">
                                <span class="info-label">Nama</span>
                                <span class="info-value">Michelle Kezia</span>
                                <a href="#" class="link-pink btn-inline-edit">Ubah</a>
                            </div>
                            <div class="info-row" data-type="date" data-raw="2007-07-21">
                                <span class="info-label">Tanggal Lahir</span>
                                <span class="info-value">21 Juli 2007</span>
                                <a href="#" class="link-pink btn-inline-edit">Ubah Tanggal Lahir</a>
                            </div>
                            <div class="info-row" data-type="select" data-raw="Wanita">
                                <span class="info-label">Jenis Kelamin</span>
                                <span class="info-value">Wanita</span>
                                <a href="#" class="link-pink btn-inline-edit">Ubah</a>
                            </div>

                            <h3 class="section-subtitle mt-24">Ubah Kontak</h3>
                            <div class="info-row" data-type="email" data-raw="michelle@gmail.com">
                                <span class="info-label">Email</span>
                                <span class="info-value">michelle@gmail.com</span>
                                <a href="#" class="link-pink btn-inline-edit">Ubah</a>
                            </div>
                            <div class="info-row" data-type="tel" data-raw="6283146998877">
                                <span class="info-label">Nomor HP</span>
                                <span class="info-value">6283146998877</span>
                                <a href="#" class="link-pink btn-inline-edit">Ubah</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 2: RIWAYAT PEMESANAN ================= -->
                <div class="tab-panel" id="tab-riwayat">
                    <div class="status-filter-bar">
                        <span class="filter-label">Status</span>
                        <button type="button" class="filter-pill active" data-filter="semua">Semua</button>
                        <button type="button" class="filter-pill" data-filter="berlangsung">Berlangsung</button>
                        <button type="button" class="filter-pill" data-filter="berhasil">Berhasil</button>
                    </div>

                    <div class="order-list">
                        <!-- Card Pesanan 1: Sedang Berlangsung -->
                        <div class="order-card" data-status="berlangsung">
                            <div class="order-card-top">
                                <div class="order-meta">
                                    <span class="status-badge badge-warning">Sedang berlangsung</span>
                                    <span class="order-date">25 Des 2026</span>
                                </div>
                                <span class="order-invoice">IVR/20220926/XXII/IX/1351917796</span>
                            </div>
                            <div class="order-card-body">
                                <div class="order-thumb"></div>
                                <div class="order-product-info">
                                    <h4>Buket Bunga Magnolia - Paket Wisuda</h4>
                                    <p>2 barang x Rp. 4.600</p>
                                </div>
                                <div class="order-price">Rp. 9.200</div>
                            </div>
                            <div class="order-card-actions">
                                <button type="button" class="btn-outline-pink" data-open-modal="modalDetail">Lihat Detail Transaksi</button>
                                <button type="button" class="btn-solid-pink" data-open-modal="modalLacak">Lacak Pesanan</button>
                            </div>
                        </div>

                        <!-- Card Pesanan 2: Berhasil -->
                        <div class="order-card" data-status="berhasil">
                            <div class="order-card-top">
                                <div class="order-meta">
                                    <span class="status-badge badge-success">Berhasil</span>
                                    <span class="order-date">25 Des 2026</span>
                                </div>
                                <span class="order-invoice">IVR/20220926/XXII/IX/1351917796</span>
                            </div>
                            <div class="order-card-body">
                                <div class="order-thumb"></div>
                                <div class="order-product-info">
                                    <h4>Buket Bunga Magnolia - Paket Wisuda</h4>
                                    <p>2 barang x Rp. 4.600</p>
                                </div>
                                <div class="order-price">Rp. 9.200</div>
                            </div>
                            <div class="order-card-actions">
                                <button type="button" class="btn-outline-pink" data-open-modal="modalDetail">Lihat Detail Transaksi</button>
                                <button type="button" class="btn-solid-pink">Beli Lagi</button>
                            </div>
                        </div>

                        <!-- Card Pesanan 3: Gagal -->
                        <div class="order-card" data-status="gagal">
                            <div class="order-card-top">
                                <div class="order-meta">
                                    <span class="status-badge badge-danger">Gagal</span>
                                    <span class="order-date">25 Des 2026</span>
                                </div>
                                <span class="order-invoice">IVR/20220926/XXII/IX/1351917796</span>
                            </div>
                            <div class="order-card-body">
                                <div class="order-thumb"></div>
                                <div class="order-product-info">
                                    <h4>Buket Bunga Magnolia - Paket Wisuda</h4>
                                    <p>2 barang x Rp. 4.600</p>
                                </div>
                                <div class="order-price">Rp. 9.200</div>
                            </div>
                            <div class="order-card-actions">
                                <button type="button" class="btn-outline-pink" data-open-modal="modalDetail">Lihat Detail Transaksi</button>
                                <button type="button" class="btn-solid-pink">Beli Lagi</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 3: DAFTAR ALAMAT ================= -->
                <div class="tab-panel" id="tab-alamat">
                    <div class="address-toolbar">
                        <input type="text" id="addressSearchInput" class="address-search" placeholder="Tulis nama alamat / kota / tujuan pengiriman">
                        <button type="button" class="btn-solid-pink">+ Tambah alamat baru</button>
                    </div>

                    <div class="address-list" id="addressList">
                        <div class="address-card">
                            <span class="status-badge badge-success">Utama</span>
                            <h4 class="address-title">Michelle Rumah</h4>
                            <p class="address-phone">6283146998877</p>
                            <div class="address-bottom-row">
                                <p class="address-detail">Harvest City Cluster orchid F jalan Meranti II blok 22 no. 8</p>
                                <a href="#" class="link-pink">Ubah alamat</a>
                            </div>
                        </div>

                        <div class="address-card">
                            <span class="status-badge badge-success">Utama</span>
                            <h4 class="address-title">Michelle Rumah</h4>
                            <p class="address-phone">6283146998877</p>
                            <div class="address-bottom-row">
                                <p class="address-detail">Harvest City Cluster orchid F jalan Meranti II blok 22 no. 8</p>
                                <a href="#" class="link-pink">Ubah alamat</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 4: KEAMANAN ================= -->
                <div class="tab-panel" id="tab-keamanan">
                    <h3 class="section-subtitle">Aktivitas Login</h3>
                    <div class="security-notice">
                        <svg class="notice-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                            <path d="M9 18h6"></path>
                            <path d="M10 22h4"></path>
                            <path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"></path>
                        </svg>
                        <p>Bila terdapat aktivitas tidak dikenal, segera klik "Keluar" dan ubah kata sandi.</p>
                    </div>

                    <div class="device-list">
                        <div class="device-row">
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                <line x1="12" y1="18" x2="12.01" y2="18"></line>
                            </svg>
                            <div class="device-info">
                                <h4>Redmi 9 di Chrome</h4>
                                <p class="device-ip">111.95.80.100</p>
                                <span class="status-badge badge-muted">Sesi berakhir</span>
                            </div>
                        </div>

                        <div class="device-row">
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="2" y1="20" x2="22" y2="20"></line>
                            </svg>
                            <div class="device-info">
                                <h4>Chrome di Windows 10</h4>
                                <p class="device-ip">111.95.80.100</p>
                                <span class="status-badge badge-success">Sedang aktif</span>
                            </div>
                        </div>
                    </div>

                    <div class="security-footer">
                        <a href="#" class="link-pink">Keluar dari semua perangkat</a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- ================= MODAL 1: LACAK PESANAN ================= -->
    <div class="modal-overlay" id="modalLacak">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Lacak Pesanan</h3>
                <button type="button" class="modal-close" data-close-modal>&times;</button>
            </div>

            <div class="modal-body">
                <span class="status-badge badge-warning">Sedang berlangsung</span>

                <div class="modal-meta-list">
                    <div class="modal-meta-row">
                        <span class="meta-label">No Pesanan</span>
                        <span class="meta-value">IVR/20220926/XXII/IX/1351917796</span>
                    </div>
                    <div class="modal-meta-row">
                        <span class="meta-label">Tanggal pembelian</span>
                        <span class="meta-value">25 November 2026, 11:11 WIB</span>
                    </div>
                </div>

                <hr class="modal-divider">

                <h4 class="modal-section-title">Detail produk</h4>
                <div class="modal-product-row">
                    <div class="order-thumb"></div>
                    <div class="order-product-info">
                        <h4>Buket Bunga Magnolia - Paket Wisuda</h4>
                        <p>2 barang x Rp. 4.600</p>
                    </div>
                </div>

                <div class="progress-header">
                    <h4 class="modal-section-title" style="margin:0;">Progress pesanan</h4>
                    <span class="progress-percent">60%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width: 60%;"></div>
                </div>

                <!-- Timeline Status -->
                <div class="tracking-timeline">
                    <!-- Step 1 -->
                    <div class="timeline-item">
                        <div class="timeline-icon-col">
                            <div class="timeline-circle">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <polyline points="9 15 11 17 15 13"></polyline>
                                </svg>
                            </div>
                            <div class="timeline-line"></div>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title-row">
                                <h5>Pesanan Dikonfirmasi</h5>
                                <span class="timeline-time">26 Nov 2026, 14:20 WIB</span>
                            </div>
                            <p>Pesanan dan pembayaran telah dikonfirmasi.</p>
                        </div>
                        <span class="status-badge badge-success">Selesai</span>
                    </div>

                    <!-- Step 2 -->
                    <div class="timeline-item">
                        <div class="timeline-icon-col">
                            <div class="timeline-circle">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M12 2a4 4 0 0 1 4 4c0 1.5-.8 2.8-2 3.5 1.2.7 2 2 2 3.5a4 4 0 0 1-8 0c0-1.5.8-2.8 2-3.5-1.2-.7-2-2-2-3.5a4 4 0 0 1 4-4z"></path>
                                </svg>
                            </div>
                            <div class="timeline-line"></div>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title-row">
                                <h5>Bunga Sedang Dirangkai</h5>
                                <span class="timeline-time">26 Nov 2026, 14:20 WIB</span>
                            </div>
                            <p>Florist sedang merangkai buket pesananmu.</p>
                        </div>
                        <span class="status-badge badge-warning">Saat ini</span>
                    </div>

                    <!-- Step 3 -->
                    <div class="timeline-item">
                        <div class="timeline-icon-col">
                            <div class="timeline-circle">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="1" y="3" width="15" height="13"></rect>
                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                </svg>
                            </div>
                            <div class="timeline-line"></div>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title-row">
                                <h5>Siap Diambil / Dikirim</h5>
                                <span class="timeline-time">26 Nov 2026, 14:20 WIB</span>
                            </div>
                            <p>Buket siap diserahkan kepada pembeli.</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="timeline-item">
                        <div class="timeline-icon-col">
                            <div class="timeline-circle">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title-row">
                                <h5>Pesanan Selesai</h5>
                                <span class="timeline-time">26 Nov 2026, 14:20 WIB</span>
                            </div>
                            <p>Buket telah diterima oleh pembeli</p>
                        </div>
                    </div>
                </div>

                <!-- Box Estimasi Selesai -->
                <div class="estimation-banner">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D81B60" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <div>
                        <strong>Estimasi selesai</strong>
                        <span>Hari ini, 15:00 - 16:00 WIB</span>
                    </div>
                </div>

                <div class="modal-footer-actions">
                    <button type="button" class="btn-outline-pink" data-switch-modal="modalDetail">Lihat Detail Transaksi</button>
                    <button type="button" class="btn-solid-pink">Chat Penjual</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL 2: DETAIL TRANSAKSI ================= -->
    <div class="modal-overlay" id="modalDetail">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Detail Transaksi</h3>
                <button type="button" class="modal-close" data-close-modal>&times;</button>
            </div>

            <div class="modal-body">
                <span class="status-badge badge-success">Pesanan Selesai</span>

                <div class="modal-meta-list">
                    <div class="modal-meta-row">
                        <span class="meta-label">No Pesanan</span>
                        <span class="meta-value">IVR/20220926/XXII/IX/1351917796</span>
                    </div>
                    <div class="modal-meta-row">
                        <span class="meta-label">Tanggal pembelian</span>
                        <span class="meta-value">25 November 2026, 11:11 WIB</span>
                    </div>
                </div>

                <hr class="modal-divider">

                <h4 class="modal-section-title">Detail produk</h4>
                <div class="modal-product-row">
                    <div class="order-thumb"></div>
                    <div class="order-product-info">
                        <h4>Buket Bunga Magnolia - Paket Wisuda</h4>
                        <p>2 barang x Rp. 4.600</p>
                    </div>
                </div>

                <hr class="modal-divider">

                <h4 class="modal-section-title">Info pengiriman</h4>
                <div class="shipping-grid">
                    <span class="ship-label">Kurir</span>
                    <span class="ship-colon">:</span>
                    <span class="ship-val">SiCepat - Regular Package</span>

                    <span class="ship-label">No Resi</span>
                    <span class="ship-colon">:</span>
                    <span class="ship-val">67676767676</span>

                    <span class="ship-label">Alamat</span>
                    <span class="ship-colon">:</span>
                    <div class="ship-val">
                        <strong>Michelle</strong><br>
                        6283146998877<br>
                        Harvest City Cluster<br>
                        orchid F jalan Meranti III blok 22 no. 8<br>
                        Setu, Kab. Bekasi<br>
                        Jawa Barat 17320
                    </div>
                </div>

                <hr class="modal-divider">

                <h4 class="modal-section-title">Rincian pembayaran</h4>
                <div class="payment-rows">
                    <div class="payment-row">
                        <strong>Metode pembayaran</strong>
                        <span>Mobile Banking</span>
                    </div>
                    <div class="payment-row">
                        <span>Subtotal harga produk</span>
                        <span>Rp. 55.000</span>
                    </div>
                    <div class="payment-row">
                        <span>Ongkos kirim</span>
                        <span>Rp. 10.000</span>
                    </div>
                    <div class="payment-row total">
                        <strong>Total belanja</strong>
                        <strong>Rp. 65.000</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    @include('footer')

</body>
</html>