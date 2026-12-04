<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang & Pemesanan - Florea</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite([
        'resources/css/global.css',
        'resources/css/keranjang.css',
        'resources/js/global.js',
        'resources/js/keranjang.js'
    ])
</head>
<body>

    @include('navbarafter')

    <main>

        <div class="page-heading">
            <h1 class="page-title">KERANJANG & PEMESANAN</h1>
            <p class="page-subtitle">Periksa pesananmu dan lengkapi detail pengirimannya!</p>
        </div>

        <div class="checkout-layout">

            <div class="checkout-steps">

                <section class="step-card">
                    <div class="step-header">
                        <span class="step-number">1</span>
                        <h2 class="step-title">KERANJANG</h2>
                    </div>

                    <div class="cart-items">

                        <div class="cart-item" data-price="185000">
                            <div class="item-row">
                                <div class="item-info">
                                    <div class="item-photo"></div>
                                    <div class="item-detail">
                                        <div>
                                            <h3 class="item-name">Buket Mawar Pink</h3>
                                            <p class="item-price">Rp 185.000</p>
                                        </div>
                                        <div class="quantity-picker">
                                            <button type="button" class="quantity-button quantity-minus">
                                                <span class="material-symbols-outlined">remove</span>
                                            </button>
                                            <span class="quantity-number">2</span>
                                            <button type="button" class="quantity-button quantity-plus">
                                                <span class="material-symbols-outlined">add</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-side">
                                    <p class="item-total">Rp. 370.000</p>
                                    <button type="button" class="delete-item">
                                        <span class="material-symbols-outlined">delete</span>
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="gift-card-box">
                                <div class="gift-card-header">
                                    <span class="gift-card-label">
                                        <span class="material-symbols-outlined">redeem</span>
                                        Kartu Ucapan
                                    </span>
                                    <span class="gift-card-note">Opsional · Rp 5.000 per kartu</span>
                                </div>

                                <div class="gift-card-row gift-card-filled">
                                    <div class="gift-card-preview">
                                        <div class="gift-card-thumbnail"></div>
                                        <p class="gift-card-message">Selamat ulang tahun! Semoga sehat, bahagia selalu dan...</p>
                                    </div>
                                    <div class="gift-card-actions">
                                        <button type="button" class="outline-button">Ubah</button>
                                        <button type="button" class="icon-button">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="gift-card-row">
                                    <div class="gift-card-preview">
                                        <div class="gift-card-thumbnail"></div>
                                        <p class="gift-card-message gift-card-empty">Belum ada kartu</p>
                                    </div>
                                    <div class="gift-card-actions">
                                        <button type="button" class="outline-button">Tambah</button>
                                    </div>
                                </div>

                                <label class="same-card-option">
                                    <input type="checkbox" class="same-card-checkbox">
                                    <span>Pakai kartu yang sama untuk semua buket</span>
                                </label>
                            </div>
                        </div>

                        <hr>

                        <div class="cart-item" data-price="220000">
                            <div class="item-row">
                                <div class="item-info">
                                    <div class="item-photo"></div>
                                    <div class="item-detail">
                                        <div>
                                            <h3 class="item-name">Buket Tulip Lilac</h3>
                                            <p class="item-price">Rp 220.000</p>
                                        </div>
                                        <div class="quantity-picker">
                                            <button type="button" class="quantity-button quantity-minus">
                                                <span class="material-symbols-outlined">remove</span>
                                            </button>
                                            <span class="quantity-number">1</span>
                                            <button type="button" class="quantity-button quantity-plus">
                                                <span class="material-symbols-outlined">add</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-side">
                                    <p class="item-total">Rp. 220.000</p>
                                    <button type="button" class="delete-item">
                                        <span class="material-symbols-outlined">delete</span>
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="gift-card-box gift-card-box-compact">
                                <span class="gift-card-label">
                                    <span class="material-symbols-outlined">redeem</span>
                                    Kartu Ucapan
                                </span>
                                <span class="gift-card-note">Opsional · Rp 5.000 per kartu</span>
                                <button type="button" class="outline-button">Tambah</button>
                            </div>
                        </div>

                    </div>
                </section>

                {{-- Langkah 2: Data penerima --}}
                <section class="step-card">
                    <div class="step-header">
                        <span class="step-number">2</span>
                        <h2 class="step-title">DATA PENERIMA</h2>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="recipient-name">NAMA PENERIMA</label>
                            <input type="text" id="recipient-name" class="text-input prefilled" value="Nazwa Ismi">
                        </div>
                        <div class="field">
                            <label for="recipient-phone">NO. HP</label>
                            <input type="tel" id="recipient-phone" class="text-input prefilled" value="081234567890">
                        </div>
                    </div>
                </section>

                {{-- Langkah 3: Antar atau ambil --}}
                <section class="step-card">
                    <div class="step-header">
                        <span class="step-number">3</span>
                        <h2 class="step-title">ANTAR ATAU AMBIL</h2>
                    </div>

                    <div class="field-row">
                        <label class="delivery-option selected">
                            <input type="radio" name="delivery-method" value="delivery" checked>
                            <span class="option-top">
                                <span class="material-symbols-outlined option-icon">local_shipping</span>
                                <span class="material-symbols-outlined option-checked">check_circle</span>
                                <span class="option-unchecked"></span>
                            </span>
                            <span class="option-name">Delivery</span>
                            <span class="option-description">Buketnya dikirimkan ke alamatmu</span>
                        </label>

                        <label class="delivery-option">
                            <input type="radio" name="delivery-method" value="pickup">
                            <span class="option-top">
                                <span class="material-symbols-outlined option-icon">storefront</span>
                                <span class="material-symbols-outlined option-checked">check_circle</span>
                                <span class="option-unchecked"></span>
                            </span>
                            <span class="option-name">Pickup</span>
                            <span class="option-description">Ambil buketnya di toko kami</span>
                        </label>
                    </div>

                    <div class="field delivery-only">
                        <label for="recipient-address">ALAMAT PENERIMA</label>
                        <input type="text" id="recipient-address" class="text-input" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota......">
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="delivery-date" id="delivery-date-label">TANGGAL DIANTAR</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined input-icon-left">calendar_month</span>
                                <input type="date" id="delivery-date" class="text-input date-input">
                            </div>
                        </div>
                        <div class="field">
                            <label for="delivery-time" id="delivery-time-label">JAM DIANTAR</label>
                            <div class="input-with-icon">
                                <select id="delivery-time" class="text-input select-input">
                                    <option value="" selected disabled>Pilih jam</option>
                                    <option>09.00 - 11.00</option>
                                    <option>11.00 - 13.00</option>
                                    <option>13.00 - 15.00</option>
                                    <option>15.00 - 17.00</option>
                                </select>
                                <span class="material-symbols-outlined input-icon-right">keyboard_arrow_down</span>
                            </div>
                        </div>
                    </div>

                    <div class="field delivery-only">
                        <label for="courier-note">CATATAN UNTUK KURIR <span class="optional-label">(OPSIONAL)</span></label>
                        <input type="text" id="courier-note" class="text-input" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota......">
                    </div>
                </section>

            </div>

            {{-- Ringkasan pesanan --}}
            <div class="order-summary">
                <h2 class="summary-title">RINGKASAN PESANAN</h2>
                <hr class="summary-divider">

                <ul class="summary-list summary-items">
                    <li class="summary-row"><span class="summary-label">Buket Mawar Pink × 2</span><strong class="summary-value">Rp. 370.000</strong></li>
                    <li class="summary-row"><span class="summary-label">Buket Tulip Lilac</span><strong class="summary-value">Rp. 220.000</strong></li>
                </ul>
                <hr class="summary-divider">

                <ul class="summary-list">
                    <li class="summary-row"><span class="summary-label">Subtotal</span><strong class="summary-value summary-subtotal">Rp. 590.000</strong></li>
                    <li class="summary-row"><span class="summary-label summary-gift-label">Kartu Ucapan × 1</span><strong class="summary-value summary-gift-total">Rp. 5.000</strong></li>
                    <li class="summary-row"><span class="summary-label">Ongkos Kirim</span><span class="summary-label summary-shipping">Isi Alamat Dahulu</span></li>
                </ul>
                <hr class="summary-divider">

                <div class="summary-total-row">
                    <span>Total</span>
                    <strong class="summary-total">RP. 590.000</strong>
                </div>

                <button type="button" class="primary-button">Lanjut ke Pembayaran</button>

                <p class="summary-note">
                    <span class="material-symbols-outlined">lock</span>
                    Pesanan baru dibuat setelah pembayaran
                </p>
            </div>

        </div>
    </main>

    @include('footer')

</body>
</html>