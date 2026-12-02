<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Florea - Rangkai Buket Impianmu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite([
        'resources/css/global.css',
        'resources/css/beranda.css',
        'resources/js/global.js'
    ])
</head>

<body>
    @auth 
        @include('navbarafter')
    @else
        @include('navbarbefore')
    @endauth

    <main>
    <section class='hero-section'>
        <div class='hero-container'>
            <div class='hero-content'>
                <h2>FLOWERSHOP</h2>
                <h1>Rangkai buket impianmu, <span class='highlight'>pantau sampai tiba</span></h1>

                <p>Pilih dari katalog atau rancang sendiri buketmu dengan preview langsung. Status pesanan bisa dicek kapan saja, tanpa menunggu balasan chat.</p>

                <div class='hero-btn'>
                    <a href='#' class='katalog-btn'>Lihat katalog</a>
                    <a href='#' class='custom-btn'>Rancang Buket</a>
                </div>
            </div>

            <div class='hero-image'>
                <img src="{{asset ('images/Scarlet Romance.png')}}" alt='Scarlet Romance Bouquet'>
            </div>
        </div>
    </section>

    <section class='katalog-section'>
        <div class='katalog-header'>
            <div>
                <h2>KATALOG</h2>
                <h3>Paling Banyak Dipesan</h3>
            </div>
            <a href='#' class='lihat-semua'>Lihat Semua &rarr;</a>
        </div>

        <div class='produk-grid'>
            <div class='produk-card'>
                <div class='produk-img'>
                    <span class='badge bestseller'>Best Seller</span>
                    <img src='{{ asset ("images/Meadow Fresh.png")}}' alt='Meadow Fresh Bouquet'>
                </div>

                <div class='produk-detail'>
                    <h3 class='nama-produk'>Meadow Fresh Bouquet</h3>
                    <p class='harga-produk'>Rp 185.000</p>
                    <p class='deskripsi-produk'>Keharuman lembut bunga lily putih yang berpadu ceria dengan daisy kuning dan putih di tengah balutan mesh hijau sejuk. Hadir membawa suasana segar yang menenangkan untuk kado ulang tahun atau ucapan lekas sembuh.</p>
                </div>

                <div class='produk-btn'>
                    <div class='qty-control'>
                        <button type='button' class='qty-btn minus'>-<button>
                        <span class='qty-nilai'>0</span>
                        <button type='button' class='qty-btn plus'>+</button>
                    </div>

                    <button type='button' class='btn-tambah'>Tambah</button>
                </div>
            </div>

            <div class='produk-card'>
                <div class='produk-img'>
                    <span class='badge stok-terbatas'>Stok Terbatas</span>
                    <img src='{{ asset ("images/Golden Sunshine.png")}}' alt='Golden Sunshine Bouquet'>
                </div>

                <div class='produk-detail'>
                    <h3 class='nama-produk'>Golden Sunshine Bouquet</h3>
                    <p class='harga-produk'>Rp Rp 220.000</p>
                    <p class='deskripsi-produk'>Kehangatan empat bunga matahari yang mekar cerah berpadu manis dengan baby's breath dan aksen pita goni natural. Buket penuh energi positif untuk menyemangati hari atau merayakan kelulusan sahabat.</p>
                </div>

                <div class='produk-btn'>
                    <div class='qty-control'>
                        <button type='button' class='qty-btn minus'>-<button>
                        <span class='qty-nilai'>0</span>
                        <button type='button' class='qty-btn plus'>+</button>
                    </div>

                    <button type='button' class='btn-tambah'>Tambah</button>
                </div>
            </div>

            <div class='produk-card'>
                <div class='produk-img'>
                    <span class='badge stok-habis'>Stok Habis</span>
                    <img src='{{ asset ("images/Rustic Memories.png")}}' alt='Rustic Memories Bouquet'>
                </div>

                <div class='produk-detail'>
                    <h3 class='nama-produk'>Rustic Memories Bouquet</h3>
                    <p class='harga-produk'>Rp 150.000</p>
                    <p class='deskripsi-produk'>Perpaduan estetik bernuansa earth tone dari mawar kering, bulu pampas lembut, bunny tails, dan baby's breath. Keindahan abadi yang tidak pernah layu, sempurna sebagai dekorasi ruang maupun kado berkesan.</p>
                </div>

                <div class='produk-btn'>
                    <div class='qty-control'>
                        <button type='button' class='qty-btn minus'>-<button>
                        <span class='qty-nilai'>0</span>
                        <button type='button' class='qty-btn plus'>+</button>
                    </div>

                    <button type='button' class='btn-tambah'>Tambah</button>
                </div>
            </div>
        </div>        
    </section>
    </main>

    @include('footer')
</body>
</html>