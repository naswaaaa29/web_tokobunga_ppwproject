<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Florea - Katalog</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite([
        'resources/css/global.css',
        'resources/css/katalog.css',
        'resources/js/global.js',
        'resources/js/katalog.js'
    ])
</head>
<body>
    @auth 
        @include('navbarafter')
    @else
        @include('navbarbefore')
    @endauth

    <main>
        <div class='katalog-header'>
            <h2>BUKET BUNGA</h2>
            <h1>KATALOG</h1>
        </div>

        <div class="toolbar">
            <div class="toolbar-left">
                <div class="search-box">
                    <span class="material-symbols-outlined">search</span>
                    <input type="text" id="search-bouquet" placeholder="Cari buket atau bunga...">
                    </div>

                <div class="sort-box">
                    <select id="sort-bouquet">
                        <option value="newest">Terbaru</option>
                        <option value="price-asc">Harga Terendah</option>
                        <option value="price-desc">Harga Tertinggi</option>
                    </select>
                    <span class="material-symbols-outlined">expand_more</span>
                </div>
            </div>

            <p class="katalog-count" id="katalog-count">Menampilkan 8 dari 16 buket</p>
        </div>

        <div class="category-bar">
            <button type="button" class="category-tab active" data-category="semua">Semua</button>
            <button type="button" class="category-tab" data-category="ulang-tahun">Ulang Tahun</button>
            <button type="button" class="category-tab" data-category="wisuda">Wisuda</button>
            <button type="button" class="category-tab" data-category="anniversary">Anniversary</button>
            <button type="button" class="category-tab" data-category="terimakasih">Terimakasih</button>
        </div>

        <!--Data Dummy-->
        @php
            $bouquets = [
                // Halaman 1 (1 - 8)
                ['name' => 'Scarlet Romance Bouquet', 'price' => 150000, 'desc' => 'Rangkaian mawar merah segar dan daun eucalyptus yang harum dalam balutan wrapping klasik nan elegan. Pilihan abadi untuk menyampaikan rasa cinta.', 'badge' => 'Stok habis', 'badge_type' => 'out', 'category' => 'anniversary', 'img' => 'scarlet romance.png'],
                ['name' => 'Meadow Fresh Bouquet', 'price' => 185000, 'desc' => "Keharuman lembut bunga lily putih yang berpadu ceria dengan daisy kuning dan putih di tengah balutan mesh hijau sejuk. Hadir membawa suasana segar yang menenangkan.", 'badge' => 'Stok terbatas', 'badge_type' => 'low', 'category' => 'ulang-tahun', 'img' => 'meadow fresh.png'],
                ['name' => 'Sweet Spring Bouquet', 'price' => 420000, 'desc' => 'Kelopak anggun tulip pink, kuning, dan ungu dalam balutan wrapping pink lembut. Memancarkan kesan manis dan penuh harapan.', 'badge' => 'Stok Tersedia', 'badge_type' => 'available', 'category' => 'wisuda', 'img' => 'sweet spring.png'],
                ['name' => 'Golden Sunshine Bouquet', 'price' => 220000, 'desc' => "Matahari cerah yang berpadu manis dengan baby's breath. Buket penuh energi positif untuk penyemangat hari.", 'badge' => 'Best seller', 'badge_type' => 'best', 'category' => 'anniversary', 'img' => 'golden sunshine.png'],
                ['name' => 'Rustic Memories Bouquet', 'price' => 210000, 'desc' => "Perpaduan estetik bernuansa earth tone dari mawar kering, bulu pampas lembut, bunny tails, dan baby's breath. Keindahan abadi yang tidak pernah layu.", 'badge' => 'Stok Habis', 'badge_type' => 'out', 'category' => 'ulang-tahun', 'img' => 'rustic memories.png'],
                ['name' => 'Blushing Peony', 'price' => 520000, 'desc' => "Kemewahan kelopak peony pink yang lembut berpadu dengan mawar soft peach dan daun eucalyptus dalam balutan wrapping feminim. Pilihan istimewa yang memancarkan keanggunan", 'badge' => 'Stok terbatas', 'badge_type' => 'low', 'category' => 'anniversary', 'img' => 'blushing peony.png'],
                ['name' => 'Blue Ocean Bouquet', 'price' => 275000, 'desc' => 'TRangkaian bunga hydrangea biru dan ungu yang rimbun dalam balutan wrapping biru langit, mesh putih, dan pita satin senada. Memberikan kesan teduh sekaligus mewah', 'badge' => 'Best seller', 'badge_type' => 'best', 'category' => 'wisuda', 'img' => 'blue ocean.png'],
                ['name' => 'Fairy Floss Bouquet', 'price' => 175000, 'desc' => "Gumpalan manis baby's breath dengan gradasi warna pink dan putih yang dibungkus kertas kraft natural serta ikatan tali goni. Tampil ringan, romantis, dan menggemaskan.", 'badge' => 'Stok Tersedia', 'badge_type' => 'available', 'category' => 'anniversary', 'img' => 'fairy floss.png'],

                // Halaman 2 (9 - 16)
                ['name' => 'Sunny Day Bouquet', 'price' => 150000, 'desc' => "Perpaduan warna-warni cerah dari bunga gerbera oranye, kuning, dan pink dengan daun hijau segar dalam balutan wrapping kuning hangat. Buket penuh keceriaan yang tahan lama", 'badge' => 'Best seller', 'badge_type' => 'best', 'category' => 'terimakasih', 'img' => 'sunny day.png'],
                ['name' => 'Garden Grace Bouquet', 'price' => 225000, 'desc' => 'Harmoni antara anyelir pink dan lisianthus putih bersih dalam balutan wrapping hijau emerald serta pita merah marun. Memancarkan rasa hangat dan kasih sayang', 'badge' => 'Stok terbatas', 'badge_type' => 'low', 'category' => 'anniversary', 'img' => 'garden grace.png'],
                ['name' => 'Royal Orchid Bouquet', 'price' => 480000, 'desc' => 'Kesan eksklusif dan berkelas dari anggrek bulan ungu, lily putih harum, serta dedaunan palem tropis dalam balutan wrapping gelap beraksen pita ungu-emas', 'badge' => 'Best seller', 'badge_type' => 'best', 'category' => 'wisuda', 'img' => 'royal orchid.png'],
                ['name' => 'Graceful Lily Bouquet', 'price' => 390000, 'desc' => 'Keanggunan alami dari bunga calla lily putih yang ramping dan berkelas, dipadu dengan dedaunan hijau gelap dalam balutan wrapping abu-abu dan mesh putih', 'badge' => 'Stok terbatas', 'badge_type' => 'low', 'category' => 'terimakasih', 'img' => null],
                ['name' => 'Purple Breeze Bouquet', 'price' => 215000, 'desc' => 'Keharuman alami dari kumpulan bunga lavender ungu yang menenangkan, dipadukan dengan bunga-bunga kecil dalam balutan kertas craft cokelat natural dan ungu pastel.', 'badge' => 'Stok Tersedia', 'badge_type' => 'available', 'category' => 'ulang-tahun', 'img' => null],
                ['name' => 'Sapphire Night Bouquet', 'price' => 320000, 'desc' => "Pesona mawar biru yang unik dan misterius, dipadukan dengan rimbunnya baby's breath putih dan daun eucalyptus dalam balutan wrapping navy gelap beraksen perak.", 'badge' => 'Stok terbatas', 'badge_type' => 'low', 'category' => 'terimakasih', 'img' => null],
                ['name' => 'Pure Elegance Bouquet', 'price' => 245000, 'desc' => 'Keindahan suci dari mawar putih pilihan yang berpadu dengan segarnya daun eucalyptus perak dalam balutan kertas wrapping abu-abu dan putih yang lembut.', 'badge' => 'Stok Habis', 'badge_type' => 'out', 'category' => 'terimakasih', 'img' => null],
                ['name' => 'Pastel Meadow Bouquet', 'price' => 255000, 'desc' => 'Keindahan unik dari bunga snapdragon yang tinggi dan penuh warna dengan balutan wrapping merah muda lembut dan hijau sage.', 'badge' => 'Stok habis', 'badge_type' => 'out', 'category' => 'ulang-tahun', 'img' => null],
                ];
            @endphp

        <div class="bouquet-grid" id="bouquet-list">
            @foreach ($bouquets as $item)
                @php 
                    $isOut = $item['badge_type'] === 'out'; 
                @endphp
                <article
                    class="bouquet-card {{ $isOut ? 'is-out' : '' }}"
                    data-name="{{ strtolower($item['name']) }}"
                    data-desc="{{ strtolower($item['desc']) }}"
                    data-category="{{ $item['category'] }}"
                    data-price="{{ $item['price'] }}">
                    
                    <div class="card-image-box">
                        <span class="stock-badge badge-{{ $item['badge_type'] }}">{{ $item['badge'] }}</span>
                        @if ($item['img'])
                            <img src="{{ asset('images/' . $item['img']) }}" alt="{{ $item['name'] }}">
                        @endif
                    </div>

                    <div class="card-body">
                        <h2 class="card-title">{{ $item['name'] }}</h2>
                        <p class="card-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        <p class="card-desc">{{ $item['desc'] }}</p>

                        <div class="card-actions">
                            <div class="qty-control">
                                <button type="button" class="qty-btn minus" {{ $isOut ? 'disabled' : '' }}>
                                    <span class="material-symbols-outlined">remove</span>
                                </button>
                                
                                <span class='qty-nilai'>1</span>
                                <button type="button" class="qty-btn plus" {{ $isOut ? 'disabled' : '' }}>
                                    <span class="material-symbols-outlined">add</span>
                                </button>
                            </div>
                            
                            <button type="button" class="btn-add-cart" {{ $isOut ? 'disabled' : '' }}>
                                <span class="material-symbols-outlined">shopping_cart</span>
                            </button>
                        </div>
                        
                    </div>
                </article>
            @endforeach
        </div>

        <div class="empty-search-state" id="empty-state" style="display: none;">
            <div class="empty-icon-circle">
                <span class="material-symbols-outlined">search</span>
            </div>

            <h2 class="empty-title">Buket tidak ditemukan</h2>
            <p class="empty-desc" id="empty-desc">
                Tidak ada hasil untuk "<span id="empty-keyword"></span>". Coba kata kunci lain atau hapus filter yang aktif.
            </p>

            <div class="empty-actions">
                <button type="button" class="btn-empty-outline" id="btn-clear-search">Hapus Pencarian</button>
                <button type="button" class="btn-empty-text" id="btn-reset-all">Lihat semua buket</button>
            </div>
        </div>

        <nav class="pagination-bar" id="pagination-bar"></nav>
    </main>

    @include('footer')
</body>
</html>