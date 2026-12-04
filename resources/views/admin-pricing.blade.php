<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing Florist - Florea</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @vite([
        'resources/css/global.css',
        'resources/css/admin.css',
        'resources/css/admin-pricing.css',
        'resources/js/global.js',
        'resources/js/admin-pricing.js'
    ])
</head>

<body class="admin-body">
    @include('admin-sidebar')

    @php
        $pricingItems = [
            ['name' => 'Pink Roses Bouquet', 'category' => 'Bouquet', 'cost' => 210000, 'price' => 350000, 'discount' => 0],
            ['name' => 'White Lily Bundle', 'category' => 'Bouquet', 'cost' => 165000, 'price' => 275000, 'discount' => 10],
            ['name' => 'Sunflower Joy', 'category' => 'Bouquet', 'cost' => 132000, 'price' => 220000, 'discount' => 0],
            ['name' => 'Tulip Garden Mix', 'category' => 'Bouquet', 'cost' => 186000, 'price' => 310000, 'discount' => 0],
            ['name' => "Baby's Breath Vase", 'category' => 'Flower', 'cost' => 114000, 'price' => 190000, 'discount' => 15],
            ['name' => 'Red Rose Dozen', 'category' => 'Flower', 'cost' => 270000, 'price' => 450000, 'discount' => 0],
            ['name' => 'Lavender Bundle', 'category' => 'Wrapper', 'cost' => 108000, 'price' => 180000, 'discount' => 0],
            ['name' => 'Peony Blush Box', 'category' => 'Wrapper', 'cost' => 312000, 'price' => 520000, 'discount' => 5],
        ];
    @endphp

    <main class="admin-main">
        {{-- Topbar Judul & Profil --}}
        <div class="dashboard-topbar">
            <div class="greeting-box">
                <h1>Pricing</h1>
                <p>Atur harga jual, margin, dan diskon produk</p>
            </div>

            <div class="user-dropdown">
                <button type="button" class="dropdown-btn" onclick="this.parentElement.classList.toggle('open')">
                    <span class="user-avatar">N</span>
                    <span>Nazwa Ismi Z.</span>
                    <span class="material-symbols-outlined arrow-down">keyboard_arrow_down</span>
                </button>
                <div class="dropdown-menu">
                    <a href="{{ url('/profile') }}" class="dropdown-item">
                        <span class="material-symbols-outlined dropdown-icon">person</span>
                        <span>Profil Toko</span>
                    </a>
                    <a href="{{ url('/') }}" class="dropdown-item logout">
                        <span class="material-symbols-outlined dropdown-icon">logout</span>
                        <span>Keluar</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Layout 2 Kolom --}}
        <div class="pricing-layout">
            {{-- Kolom Kiri: Tabel Harga Produk --}}
            <section class="pricing-panel">
                <div class="pricing-panel-header">
                    <h2>Harga Produk</h2>
                </div>

                <div class="pricing-table-wrap">
                    <table class="pricing-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga modal</th>
                                <th>Harga jual</th>
                                <th>Margin</th>
                                <th>Diskon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="pricingTableBody">
                            @foreach ($pricingItems as $index => $item)
                                @php
                                    $margin = $item['price'] > 0
                                        ? round((($item['price'] - $item['cost']) / $item['price']) * 100)
                                        : 0;
                                @endphp
                                <tr
                                    data-index="{{ $index }}"
                                    data-name="{{ $item['name'] }}"
                                    data-category="{{ $item['category'] }}"
                                    data-cost="{{ $item['cost'] }}"
                                    data-price="{{ $item['price'] }}"
                                    data-discount="{{ $item['discount'] }}"
                                >
                                    <td class="col-product">{{ $item['name'] }}</td>
                                    <td class="col-cost">Rp{{ number_format($item['cost'], 0, ',', '.') }}</td>
                                    <td class="col-price">Rp{{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td class="col-margin">{{ $margin }}%</td>
                                    <td class="col-discount">{{ $item['discount'] > 0 ? $item['discount'] . '%' : '-' }}</td>
                                    <td class="col-action">
                                        <button type="button" class="btn-edit-price" title="Ubah harga">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Kolom Kanan: Atur Harga Massal & Promo Aktif --}}
            <aside class="pricing-side">
                <section class="pricing-side-card">
                    <h2>Atur harga massal</h2>
                    <p class="side-card-desc">Naikkan atau turunkan harga untuk satu kategori sekaligus.</p>

                    <form id="bulkPriceForm" class="bulk-price-form">
                        <div class="bulk-field">
                            <select id="bulkCategory" required>
                                <option value="" selected disabled>Kategori</option>
                                <option value="all">Semua Kategori</option>
                                <option value="Bouquet">Bouquet</option>
                                <option value="Flower">Flower</option>
                                <option value="Wrapper">Wrapper</option>
                            </select>
                            <span class="material-symbols-outlined select-arrow">keyboard_arrow_down</span>
                        </div>

                        <div class="bulk-field">
                            <input
                                type="number"
                                id="bulkPercent"
                                placeholder="Perubahan (%)"
                                step="1"
                                min="-90"
                                max="300"
                                required
                            >
                        </div>

                        <button type="submit" class="btn-apply-bulk">Terapkan</button>
                        <p class="bulk-feedback" id="bulkFeedback"></p>
                    </form>
                </section>

                {{-- Kartu Promo Aktif --}}
                <section class="pricing-side-card">
                    <div class="side-card-header">
                        <h2>Promo aktif</h2>
                        <button type="button" class="btn-add-promo" id="openAddPromoBtn">
                            <span class="material-symbols-outlined">add</span>
                            <span>Tambah</span>
                        </button>
                    </div>

                    <div class="promo-list" id="promoList">
                        <div
                            class="promo-item"
                            data-promo-id="promo-1"
                            data-title="Diskon Hari Ibu"
                            data-discount="10"
                            data-end="2026-12-22"
                            data-products="1,4,7"
                        >
                            <div class="promo-item-info">
                                <strong class="promo-name">Diskon Hari Ibu</strong>
                                <p class="promo-meta">10% · 3 produk · berakhir 22 Des</p>
                            </div>
                            <button type="button" class="btn-edit-promo" title="Ubah promo">
                                <span class="material-symbols-outlined">edit</span>
                            </button>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </main>

    {{-- Modal Ubah Harga Satuan --}}
    <div class="admin-modal-overlay" id="editPriceModalOverlay">
        <div class="admin-modal-box">
            <div class="admin-modal-header">
                <h2>Ubah Harga Produk</h2>
                <button type="button" class="modal-close-btn" data-close-modal="editPriceModalOverlay">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="editPriceForm" class="admin-modal-form">
                <input type="hidden" id="editPriceRowIndex">

                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" id="editPriceProductName" readonly>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="editCostInput">Harga Modal (Rp)</label>
                        <input type="number" id="editCostInput" min="0" step="1000" required>
                    </div>
                    <div class="form-group">
                        <label for="editSellInput">Harga Jual (Rp)</label>
                        <input type="number" id="editSellInput" min="0" step="1000" required>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label>Estimasi Margin</label>
                        <input type="text" id="editMarginPreview" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editDiscountInput">Diskon (%)</label>
                        <input type="number" id="editDiscountInput" min="0" max="90" value="0" required>
                    </div>
                </div>

                <div class="admin-modal-actions">
                    <button type="button" class="btn-modal-cancel" data-close-modal="editPriceModalOverlay">Batal</button>
                    <button type="submit" class="btn-modal-save">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Kelola Promo --}}
    {{-- Modal Tambah / Edit Promo --}}
    <div class="admin-modal-overlay" id="promoModalOverlay">
        <div class="admin-modal-box">
            <div class="admin-modal-header">
                <h2 id="promoModalTitle">Tambah Promo</h2>
                <button type="button" class="modal-close-btn" data-close-modal="promoModalOverlay">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="promoForm" class="admin-modal-form">
                <input type="hidden" id="editPromoId">

                <div class="form-group">
                    <label for="promoNameInput">Nama Promo</label>
                    <input type="text" id="promoNameInput" placeholder="Contoh: Diskon Akhir Tahun" required>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="promoDiscountInput">Diskon (%)</label>
                        <input type="number" id="promoDiscountInput" min="1" max="90" value="10" required>
                    </div>
                    <div class="form-group">
                        <label for="promoEndInput">Tanggal Berakhir</label>
                        <input type="date" id="promoEndInput" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Pilih Produk yang Mendapat Promo</label>
                    <div class="promo-product-checklist" id="promoProductChecklist"></div>
                </div>

                <div class="admin-modal-actions promo-modal-footer">
                    <button type="button" class="btn-modal-delete" id="deletePromoBtn" style="display: none;">Hapus Promo</button>
                    <div class="modal-actions-right">
                        <button type="button" class="btn-modal-cancel" data-close-modal="promoModalOverlay">Batal</button>
                        <button type="submit" class="btn-modal-save">Simpan Promo</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>