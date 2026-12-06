<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Florea - Selesaikan Pembayaran</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite([
        'resources/css/global.css',
        'resources/css/pembayaran.css',
        'resources/js/global.js',
        'resources/js/pembayaran.js'
    ])
</head>

<body>
    @include('navbarafter')
    
    <main class="pembayaran-main">
        <div class="pembayaran-container">
            <div class="pembayaran-header">
                <h1>Selesaikan Pembayaran</h1>
                <p>Pilih metode pembayaran yang paling nyaman untuk kamu!</p>
            </div>

            <form action="{{ route('pembayaran.store') }}" method="POST" class="pembayaran-grid">
                @csrf
                    <input type="hidden" name="total_price" value="590000">
                    <input type="hidden" name="order_type" value="catalog">
                    <input type="hidden" name="fulfillment_method" value="delivery">
                <div class="pembayaran-left">
                    <!-- Card Detail Pesanan -->
                    <div class="card-box">
                        <h2 class="card-title">DETAIL PESANAN</h2>
                        <div class="card-divider"></div>

                        <div class="detail-item">
                            <div class="detail-thumb">
                                {{-- <img src="{{ asset('images/Magnolia.png') }}" alt="Buket Bunga Magnolia"> --}}
                            </div>
                            <div class="detail-info">
                                <h3>Buket Bunga Magnolia - Paket Wisuda</h3>
                                <p class="detail-price">Rp.17.000</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Pilih Metode Pembayaran -->
                    <div class="card-box">
                        <h2 class="card-title">PILIH METODE PEMBAYARAN</h2>
                        <div class="card-divider"></div>

                        <!-- E-Wallet -->
                        <div class="payment-group">
                            <div class="payment-group-title">
                                <span class="material-symbols-outlined">account_balance_wallet</span>
                                <span>E-Wallet</span>
                            </div>
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="gopay">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('Images/gopay-logo.svg') }}" alt="GoPay" class="logo-gopay">
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="ovo">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('Images/ovo-logo.svg') }}" alt="OVO">
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="dana">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('Images/dana-logo.svg') }}" alt="DANA">
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="spay">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('images/spay-logo.png') }}" alt="ShopeePay" class="logo-spay">
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Virtual Account -->
                        <div class="payment-group">
                            <div class="payment-group-title">
                                <span class="material-symbols-outlined">credit_card</span>
                                <span>Virtual Account</span>
                            </div>
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="bca">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('images/bca-logo.svg') }}" alt="BCA Virtual Account">
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="bri">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('images/bri-logo.svg') }}" alt="BRI Virtual Account">
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="mandiri" checked>
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('images/mandiri-logo.svg') }}" alt="Mandiri Virtual Account">
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="bni">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('images/bni-logo.svg') }}" alt="BNI Virtual Account">
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Metode Lainnya -->
                        <div class="payment-group">
                            <div class="payment-group-title">
                                <span class="material-symbols-outlined">pending</span>
                                <span>Metode lainnya</span>
                            </div>
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="qris">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <img src="{{ asset('images/qris-logo.svg') }}" alt="QRIS">
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="credit_card">
                                    <div class="option-card">
                                        <span class="check-badge"><span class="material-symbols-outlined">check</span></span>
                                        <div class="vector-method">
                                            <span class="material-symbols-outlined">credit_card</span>
                                            <span>Credit Card</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN -->
                <div class="pembayaran-right">
                    <!-- Card Ringkasan Pesanan -->
                    <div class="card-box">
                        <h2 class="card-title highlight-pink">RINGKASAN PESANAN</h2>
                        <div class="card-divider"></div>

                        <div class="summary-list">
                            <div class="summary-row">
                                <span>Buket Mawar Pink &times; 2</span>
                                <strong>Rp. 370.000</strong>
                            </div>
                            <div class="summary-row">
                                <span>Buket Tulip Lilac</span>
                                <strong>Rp. 220.000</strong>
                            </div>
                        </div>

                        <div class="card-divider"></div>

                        <div class="summary-list">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <strong>Rp. 590.000</strong>
                            </div>
                            <div class="summary-row">
                                <span>Kartu Ucapan &times; 1</span>
                                <strong>Rp. 5.000</strong>
                            </div>
                            <div class="summary-row">
                                <span>Ongkos Kirim</span>
                                <span class="text-muted">Isi Alamat Dahulu</span>
                            </div>
                        </div>

                        <div class="card-divider"></div>

                        <div class="summary-total">
                            <span>Total</span>
                            <strong class="total-amount">RP. 590.000</strong>
                        </div>
                    </div>

                    <!-- Card Kode Promo -->
                    <div class="card-box">
                        <div class="promo-title">
                            <span class="material-symbols-outlined">sell</span>
                            <span>Kode Promo (Opsional)</span>
                        </div>
                        <div class="promo-input-group">
                            <input type="text" name="kode_promo" placeholder="Masukkan kode promo">
                            <button type="button" class="btn-gunakan">Gunakan</button>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="action-buttons">
                        <a href="{{ url('/keranjang') }}" class="btn-kembali">&lt; Kembali ke keranjang</a>
                        <button type="submit" class="btn-bayar">Bayar</button>
                    </div>
                </div>

                <div class="mobile-sticky-pay">
                    <div class="sticky-pay-info">
                        <span>Total Pembayaran</span>
                        <strong class="sticky-pay-amount">RP. 590.000</strong>
                    </div>
                    <button type="submit" class="btn-bayar-sticky">Bayar</button>
                </div>
            </form>
        </div>
    </main>

    @include('footer')
</body>
</html>