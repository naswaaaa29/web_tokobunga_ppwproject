<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog Florist - Florea</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @vite([
        'resources/css/global.css',
        'resources/css/admin.css',
        'resources/css/admin-catalog.css',
        'resources/js/global.js'
    ])
</head>

<body class="admin-body">
    @include('admin-sidebar')

    @php
        $categories = [
            ['key' => 'all', 'label' => 'Semua'],
            ['key' => 'anniversary', 'label' => 'Anniversary'],
            ['key' => 'ulang-tahun', 'label' => 'Ulang Tahun'],
            ['key' => 'wisuda', 'label' => 'Wisuda'],
            ['key' => 'terimakasih', 'label' => 'Terima Kasih'],
        ];

        $bouquets = [
            // Halaman 1 (1 - 8)
            ['name' => 'Scarlet Romance Bouquet', 'price' => 150000, 'desc' => 'Rangkaian mawar merah segar dan daun eucalyptus yang harum dalam balutan wrapping klasik nan elegan. Pilihan abadi untuk menyampaikan rasa cinta.', 'badge' => 'Stok habis', 'badge_type' => 'out', 'category' => 'anniversary', 'img' => 'scarlet romance.png'],
            ['name' => 'Meadow Fresh Bouquet', 'price' => 185000, 'desc' => "Keharuman lembut bunga lily putih yang berpadu ceria dengan daisy kuning dan putih di tengah balutan mesh hijau sejuk. Hadir membawa suasana segar yang menenangkan.", 'badge' => 'Stok terbatas', 'badge_type' => 'low', 'category' => 'ulang-tahun', 'img' => 'meadow fresh.png'],
            ['name' => 'Sweet Spring Bouquet', 'price' => 420000, 'desc' => 'Kelopak anggun tulip pink, kuning, dan ungu dalam balutan wrapping pink lembut. Memancarkan kesan manis dan penuh harapan.', 'badge' => 'Stok Tersedia', 'badge_type' => 'available', 'category' => 'wisuda', 'img' => 'sweet spring.png'],
            ['name' => 'Golden Sunshine Bouquet', 'price' => 220000, 'desc' => "Matahari cerah yang berpadu manis dengan baby's breath. Buket penuh energi positif untuk penyemangat hari.", 'badge' => 'Best seller', 'badge_type' => 'best', 'category' => 'anniversary', 'img' => 'golden sunshine.png'],
            ['name' => 'Rustic Memories Bouquet', 'price' => 210000, 'desc' => "Perpaduan estetik bernuansa earth tone dari mawar kering, bulu pampas lembut, bunny tails, dan baby's breath. Keindahan abadi yang tidak pernah layu.", 'badge' => 'Stok Habis', 'badge_type' => 'out', 'category' => 'ulang-tahun', 'img' => 'rustic memories.png'],
            ['name' => 'Blushing Peony', 'price' => 520000, 'desc' => "Kemewahan kelopak peony pink yang lembut berpadu dengan mawar soft peach dan daun eucalyptus dalam balutan wrapping feminim. Pilihan istimewa yang memancarkan keanggunan", 'badge' => 'Stok terbatas', 'badge_type' => 'low', 'category' => 'anniversary', 'img' => 'blushing peony.png'],
            ['name' => 'Blue Ocean Bouquet', 'price' => 275000, 'desc' => 'Rangkaian bunga hydrangea biru dan ungu yang rimbun dalam balutan wrapping biru langit, mesh putih, dan pita satin senada. Memberikan kesan teduh sekaligus mewah', 'badge' => 'Best seller', 'badge_type' => 'best', 'category' => 'wisuda', 'img' => 'blue ocean.png'],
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

    <main class="admin-main">
        {{-- Topbar Judul & Profil --}}
        <div class="dashboard-topbar">
            <div class="greeting-box">
                <h1>Catalog</h1>
                <p>Kelola semua produk bunga di tokomu.</p>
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

        {{-- Toolbar: Search, Filter Kategori, & Tombol Tambah --}}
        <div class="catalog-toolbar">
            <div class="toolbar-left">
                <div class="search-box">
                    <span class="material-symbols-outlined search-icon">search</span>
                    <input type="text" id="catalogSearchInput" placeholder="Cari produk..." aria-label="Cari produk">
                </div>

                <div class="filter-pills" id="categoryFilterPills">
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            class="filter-pill {{ $cat['key'] === 'all' ? 'active' : '' }}"
                            data-category="{{ $cat['key'] }}"
                        >
                            {{ $cat['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <button type="button" class="btn-add-product" id="openAddModalBtn">
                <span class="material-symbols-outlined">add</span>
                <span>Tambah produk</span>
            </button>
        </div>

        {{-- Grid Produk Katalog (4 Kolom) --}}
        <section class="admin-catalog-grid" id="adminCatalogGrid">
            @foreach ($bouquets as $index => $item)
                @php
                    $statusLabel = match ($item['badge_type']) {
                        'out' => 'Habis',
                        'low' => 'Stok tipis',
                        'best' => 'Best seller',
                        default => 'Tersedia',
                    };
                @endphp

                <article
                    class="admin-product-card"
                    data-index="{{ $index }}"
                    data-name="{{ strtolower($item['name']) }}"
                    data-category="{{ $item['category'] }}"
                    data-raw-name="{{ $item['name'] }}"
                    data-raw-price="{{ $item['price'] }}"
                    data-raw-desc="{{ $item['desc'] }}"
                    data-raw-status="{{ $item['badge_type'] }}"
                >
                    <div class="admin-product-img">
                        @if ($item['img'])
                            <img src="{{ asset('images/' . $item['img']) }}" alt="{{ $item['name'] }}">
                        @else
                            <div class="img-placeholder-icon">
                                <span class="material-symbols-outlined">local_florist</span>
                            </div>
                        @endif
                    </div>

                    <div class="admin-product-body">
                        <h3 class="admin-product-title">{{ $item['name'] }}</h3>
                        <p class="admin-product-price">Rp{{ number_format($item['price'], 0, ',', '.') }}</p>
                    </div>

                    <div class="admin-product-footer">
                        <span class="stock-pill {{ $item['badge_type'] }}">{{ $statusLabel }}</span>
                        <button type="button" class="btn-edit-product">Edit</button>
                    </div>
                </article>
            @endforeach
        </section>

        {{-- Empty State jika pencarian tidak ditemukan --}}
        <div class="catalog-empty-state" id="catalogEmptyState" style="display: none;">
            <span class="material-symbols-outlined">search_off</span>
            <p>Produk tidak ditemukan untuk kata kunci atau kategori ini.</p>
        </div>
    </main>

    {{-- Modal Tambah / Edit Produk --}}
    <div class="admin-modal-overlay" id="productModalOverlay">
        <div class="admin-modal-box">
            <div class="admin-modal-header">
                <h2 id="productModalTitle">Tambah Produk</h2>
                <button type="button" class="modal-close-btn" id="closeProductModalBtn">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="productModalForm" class="admin-modal-form">
                <input type="hidden" id="editCardIndex" value="">

                <div class="form-group">
                    <label for="prodName">Nama Buket</label>
                    <input type="text" id="prodName" placeholder="Contoh: Scarlet Romance Bouquet" required>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="prodPrice">Harga (Rp)</label>
                        <input type="number" id="prodPrice" placeholder="150000" min="0" step="1000" required>
                    </div>

                    <div class="form-group">
                        <label for="prodCategory">Kategori</label>
                        <select id="prodCategory">
                            <option value="anniversary">Anniversary</option>
                            <option value="ulang-tahun">Ulang Tahun</option>
                            <option value="wisuda">Wisuda</option>
                            <option value="terimakasih">Terima Kasih</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="prodStatus">Status Stok</label>
                    <select id="prodStatus">
                        <option value="available">Tersedia</option>
                        <option value="best">Best seller</option>
                        <option value="low">Stok tipis</option>
                        <option value="out">Habis</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="prodDesc">Deskripsi Buket</label>
                    <textarea id="prodDesc" rows="3" placeholder="Tuliskan detail bunga dan wrapping..."></textarea>
                </div>

                <div class="admin-modal-actions">
                    <button type="button" class="btn-modal-cancel" id="cancelProductModalBtn">Batal</button>
                    <button type="submit" class="btn-modal-save">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('catalogSearchInput');
        const filterButtons = document.querySelectorAll('.filter-pill');
        const catalogGrid = document.getElementById('adminCatalogGrid');
        const emptyState = document.getElementById('catalogEmptyState');

        let activeCategory = 'all';

        function filterCatalog() {
            const keyword = searchInput.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.admin-product-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const name = card.dataset.name;
                const category = card.dataset.category;
                const matchesSearch = name.includes(keyword);
                const matchesCategory = activeCategory === 'all' || category === activeCategory;

                if (matchesSearch && matchesCategory) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            emptyState.style.display = visibleCount === 0 ? 'flex' : 'none';
        }

        searchInput.addEventListener('input', filterCatalog);

        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeCategory = btn.dataset.category;
                filterCatalog();
            });
        });

        // ================= MODAL TAMBAH / EDIT =================
        const modalOverlay = document.getElementById('productModalOverlay');
        const modalTitle = document.getElementById('productModalTitle');
        const productForm = document.getElementById('productModalForm');
        const editCardIndexInput = document.getElementById('editCardIndex');
        const prodNameInput = document.getElementById('prodName');
        const prodPriceInput = document.getElementById('prodPrice');
        const prodCategoryInput = document.getElementById('prodCategory');
        const prodStatusInput = document.getElementById('prodStatus');
        const prodDescInput = document.getElementById('prodDesc');

        const statusMap = {
            available: 'Tersedia',
            best: 'Best seller',
            low: 'Stok tipis',
            out: 'Habis'
        };

        function openModal(mode, card = null) {
            if (mode === 'edit' && card) {
                modalTitle.textContent = 'Edit Produk';
                editCardIndexInput.value = card.dataset.index;
                prodNameInput.value = card.dataset.rawName;
                prodPriceInput.value = card.dataset.rawPrice;
                prodCategoryInput.value = card.dataset.category;
                prodStatusInput.value = card.dataset.rawStatus;
                prodDescInput.value = card.dataset.rawDesc;
            } else {
                modalTitle.textContent = 'Tambah Produk Baru';
                editCardIndexInput.value = '';
                productForm.reset();
            }
            modalOverlay.classList.add('open');
        }

        function closeModal() {
            modalOverlay.classList.remove('open');
        }

        document.getElementById('openAddModalBtn').addEventListener('click', () => openModal('add'));
        document.getElementById('closeProductModalBtn').addEventListener('click', closeModal);
        document.getElementById('cancelProductModalBtn').addEventListener('click', closeModal);
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) closeModal();
        });

        catalogGrid.addEventListener('click', (e) => {
            if (e.target.classList.contains('btn-edit-product')) {
                const card = e.target.closest('.admin-product-card');
                openModal('edit', card);
            }
        });

        productForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const idx = editCardIndexInput.value;
            const name = prodNameInput.value.trim();
            const price = Number(prodPriceInput.value);
            const category = prodCategoryInput.value;
            const status = prodStatusInput.value;
            const desc = prodDescInput.value.trim();
            const formattedPrice = 'Rp' + price.toLocaleString('id-ID');

            if (idx !== '') {
                const card = document.querySelector(`.admin-product-card[data-index="${idx}"]`);
                if (card) {
                    card.dataset.name = name.toLowerCase();
                    card.dataset.category = category;
                    card.dataset.rawName = name;
                    card.dataset.rawPrice = price;
                    card.dataset.rawStatus = status;
                    card.dataset.rawDesc = desc;

                    card.querySelector('.admin-product-title').textContent = name;
                    card.querySelector('.admin-product-price').textContent = formattedPrice;

                    const badge = card.querySelector('.stock-pill');
                    badge.className = `stock-pill ${status}`;
                    badge.textContent = statusMap[status];
                }
            } else {
                const newIndex = document.querySelectorAll('.admin-product-card').length;
                const article = document.createElement('article');
                article.className = 'admin-product-card';
                article.dataset.index = newIndex;
                article.dataset.name = name.toLowerCase();
                article.dataset.category = category;
                article.dataset.rawName = name;
                article.dataset.rawPrice = price;
                article.dataset.rawStatus = status;
                article.dataset.rawDesc = desc;

                article.innerHTML = `
                    <div class="admin-product-img">
                        <div class="img-placeholder-icon">
                            <span class="material-symbols-outlined">local_florist</span>
                        </div>
                    </div>
                    <div class="admin-product-body">
                        <h3 class="admin-product-title">${name}</h3>
                        <p class="admin-product-price">${formattedPrice}</p>
                    </div>
                    <div class="admin-product-footer">
                        <span class="stock-pill ${status}">${statusMap[status]}</span>
                        <button type="button" class="btn-edit-product">Edit</button>
                    </div>
                `;
                catalogGrid.prepend(article);
            }

            closeModal();
            filterCatalog();
        });
    </script>
</body>
</html>