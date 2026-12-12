<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rangkai Buket - Florea</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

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

<body data-logged-in="{{ auth()->check() ? 'true' : 'false' }}">
    @auth
        @include('navbarafter')
    @else
        @include('navbarbefore')
    @endauth

    <!-- Data Dummy -->
    @php
        $sizes = [
            ['name' => 'Kecil', 'data_size' => 'Buket Kecil', 'max' => 10, 'price' => 100000, 'img' => 'size-small.jpeg', 'best' => false, 'selected' => false],
            ['name' => 'Sedang', 'data_size' => 'Buket Sedang', 'max' => 15, 'price' => 150000, 'img' => 'size-medium.jpeg', 'best' => true, 'selected' => true],
            ['name' => 'Besar', 'data_size' => 'Buket Besar', 'max' => 20, 'price' => 200000, 'img' => 'size-large.jpg', 'best' => false, 'selected' => false],
        ];

        $flowerCategories = [
            'all' => 'Semua',
            'mawar' => 'Mawar',
            'tulip' => 'Tulip',
            'lilies' => 'Lili',
            'anyelir' => 'Anyelir',
            'gerbera' => 'Gerbera',
            'daisy-krisan' => 'Aster & Krisan',
            'hortensia' => 'Hortensia',
            'anggrek' => 'Anggrek',
            'peony' => 'Peoni',
            'filler' => 'Bunga Pengisi',
            'specialty' => 'Bunga Spesial',
            'daun-hias' => 'Daun Hias',
        ];

        $flowers = [
            // 1. Mawar
            ['name' => 'Mawar Merah', 'category' => 'mawar', 'desc' => 'Melambangkan cinta dan gairah dengan warna merah yang klasik.', 'img' => 'flower-mawar-merah.png'],
            ['name' => 'Mawar Merah Muda', 'category' => 'mawar', 'desc' => 'Memberikan kesan lembut, manis, dan penuh kasih sayang.', 'img' => 'flower-mawar-pink.png'],
            ['name' => 'Mawar Putih', 'category' => 'mawar', 'desc' => 'Melambangkan ketulusan, kemurnian, dan awal yang baru.', 'img' => 'flower-mawar-putih.png'],
            ['name' => 'Mawar Kuning', 'category' => 'mawar', 'desc' => 'Menghadirkan kesan ceria, hangat, dan penuh persahabatan.', 'img' => 'flower-mawar-kuning.png'],
            ['name' => 'Mawar Persik', 'category' => 'mawar', 'desc' => 'Memiliki warna hangat yang melambangkan apresiasi dan ketulusan.', 'img' => 'flower-mawar-peach.png'],
            ['name' => 'Mawar Ungu Muda', 'category' => 'mawar', 'desc' => 'Memberikan kesan unik, elegan, dan penuh pesona.', 'img' => 'flower-mawar-lavender.png'],

            // 2. Tulip
            ['name' => 'Tulip Merah Muda', 'category' => 'tulip', 'desc' => 'Memberikan kesan manis, lembut, dan penuh kasih sayang.', 'img' => 'flower-tulip-pink.png'],
            ['name' => 'Tulip Putih', 'category' => 'tulip', 'desc' => 'Melambangkan ketulusan, kedamaian, dan kesederhanaan.', 'img' => 'flower-tulip-putih.png'],
            ['name' => 'Tulip Kuning', 'category' => 'tulip', 'desc' => 'Menghadirkan suasana ceria dan penuh kebahagiaan.', 'img' => 'flower-tulip-kuning.png'],
            ['name' => 'Tulip Merah', 'category' => 'tulip', 'desc' => 'Melambangkan cinta dan perasaan yang mendalam.', 'img' => 'flower-tulip-merah.png'],
            ['name' => 'Tulip Ungu', 'category' => 'tulip', 'desc' => 'Memberikan kesan anggun, elegan, dan mewah.', 'img' => 'flower-tulip-ungu.png'],
            ['name' => 'Tulip Oranye', 'category' => 'tulip', 'desc' => 'Memiliki warna cerah yang melambangkan semangat dan antusiasme.', 'img' => 'flower-tulip-oranye.png'],

            // 3. Lilies
            ['name' => 'Lili Putih', 'category' => 'lilies', 'desc' => 'Memberikan kesan anggun, bersih, dan elegan.', 'img' => 'flower-lili-putih.png'],
            ['name' => 'Lili Merah Muda', 'category' => 'lilies', 'desc' => 'Memiliki tampilan lembut yang melambangkan kasih sayang.', 'img' => 'flower-lili-pink.png'],
            ['name' => 'Lili Stargazer', 'category' => 'lilies', 'desc' => 'Memiliki kelopak mencolok dengan tampilan mewah dan romantis.', 'img' => 'flower-lili-stargazer.png'],
            ['name' => 'Lili Kuning', 'category' => 'lilies', 'desc' => 'Menghadirkan kesan ceria dan penuh kehangatan.', 'img' => 'flower-lili-kuning.png'],
            ['name' => 'Lili Oranye', 'category' => 'lilies', 'desc' => 'Memberikan sentuhan warna berani dan penuh energi.', 'img' => 'flower-lili-oranye.png'],
            ['name' => 'Lili Kala', 'category' => 'lilies', 'desc' => 'Memiliki bentuk menyerupai terompet yang terlihat minimalis dan elegan.', 'img' => 'flower-lili-calla.png'],

            // 4. Anyelir
            ['name' => 'Anyelir Merah Muda', 'category' => 'anyelir', 'desc' => 'Melambangkan kasih sayang, kekaguman, dan rasa terima kasih.', 'img' => 'flower-anyelir-pink.png'],
            ['name' => 'Anyelir Putih', 'category' => 'anyelir', 'desc' => 'Memberikan kesan tulus, sederhana, dan anggun.', 'img' => 'flower-anyelir-putih.png'],
            ['name' => 'Anyelir Merah', 'category' => 'anyelir', 'desc' => 'Menggambarkan cinta dan kekaguman yang mendalam.', 'img' => 'flower-anyelir-merah.png'],
            ['name' => 'Anyelir Kuning', 'category' => 'anyelir', 'desc' => 'Menghadirkan warna cerah yang menyenangkan.', 'img' => 'flower-anyelir-kuning.png'],
            ['name' => 'Anyelir Ungu', 'category' => 'anyelir', 'desc' => 'Memberikan kesan unik dan penuh karakter.', 'img' => 'flower-anyelir-ungu.png'],
            ['name' => 'Anyelir Persik', 'category' => 'anyelir', 'desc' => 'Memiliki warna hangat yang memberikan sentuhan manis.', 'img' => 'flower-anyelir-peach.png'],

            // 5. Gerbera
            ['name' => 'Gerbera Merah Muda', 'category' => 'gerbera', 'desc' => 'Memberikan kesan ceria sekaligus manis dan feminin.', 'img' => 'flower-gerbera-pink.png'],
            ['name' => 'Gerbera Putih', 'category' => 'gerbera', 'desc' => 'Memiliki tampilan sederhana yang melambangkan ketulusan.', 'img' => 'flower-gerbera-putih.png'],
            ['name' => 'Gerbera Merah', 'category' => 'gerbera', 'desc' => 'Menghadirkan warna berani yang penuh energi.', 'img' => 'flower-gerbera-merah.png'],
            ['name' => 'Gerbera Kuning', 'category' => 'gerbera', 'desc' => 'Melambangkan kebahagiaan dan keceriaan.', 'img' => 'flower-gerbera-kuning.png'],
            ['name' => 'Gerbera Oranye', 'category' => 'gerbera', 'desc' => 'Memberikan sentuhan hangat dan penuh semangat.', 'img' => 'flower-gerbera-oranye.png'],
            ['name' => 'Gerbera Persik', 'category' => 'gerbera', 'desc' => 'Memiliki warna lembut yang memberikan kesan manis.', 'img' => 'flower-gerbera-peach.png'],

            // 6. Daisy & Krisan
            ['name' => 'Aster Putih', 'category' => 'daisy-krisan', 'desc' => 'Bunga sederhana yang memberikan kesan segar dan natural.', 'img' => 'flower-daisy-putih.png'],
            ['name' => 'Kamomil', 'category' => 'daisy-krisan', 'desc' => 'Bunga kecil menyerupai aster dengan tampilan manis dan alami.', 'img' => 'flower-chamomile.png'],
            ['name' => 'Krisan Merah Muda', 'category' => 'daisy-krisan', 'desc' => 'Memiliki kelopak berlapis yang memberikan kesan lembut.', 'img' => 'flower-krisan-pink.png'],
            ['name' => 'Krisan Putih', 'category' => 'daisy-krisan', 'desc' => 'Memberikan tampilan bersih dan elegan dengan kelopak yang rimbun.', 'img' => 'flower-krisan-putih.png'],
            ['name' => 'Krisan Kuning', 'category' => 'daisy-krisan', 'desc' => 'Menghadirkan warna cerah yang memberikan kesan ceria.', 'img' => 'flower-krisan-kuning.png'],
            ['name' => 'Krisan Kancing', 'category' => 'daisy-krisan', 'desc' => 'Krisan berukuran kecil berbentuk bulat yang menambah tekstur buket.', 'img' => 'flower-button-mum.png'],

            // 7. Hortensia
            ['name' => 'Hortensia Biru', 'category' => 'hortensia', 'desc' => 'Memberikan kesan tenang, lembut, dan menawan.', 'img' => 'flower-hortensia-biru.png'],
            ['name' => 'Hortensia Merah Muda', 'category' => 'hortensia', 'desc' => 'Memiliki tampilan romantis dengan kumpulan bunga yang rimbun.', 'img' => 'flower-hortensia-pink.png'],
            ['name' => 'Hortensia Putih', 'category' => 'hortensia', 'desc' => 'Memberikan kesan bersih, elegan, dan mewah.', 'img' => 'flower-hortensia-putih.png'],
            ['name' => 'Hortensia Ungu', 'category' => 'hortensia', 'desc' => 'Menghadirkan warna anggun dengan sentuhan unik.', 'img' => 'flower-hortensia-ungu.png'],
            ['name' => 'Hortensia Hijau', 'category' => 'hortensia', 'desc' => 'Memberikan kesan segar dan natural.', 'img' => 'flower-hortensia-hijau.png'],

            // 8. Anggrek
            ['name' => 'Anggrek Bulan', 'category' => 'anggrek', 'desc' => 'Memiliki kelopak lebar menyerupai kupu-kupu dengan tampilan elegan.', 'img' => 'flower-anggrek-bulan.png'],
            ['name' => 'Anggrek Dendrobium', 'category' => 'anggrek', 'desc' => 'Memiliki banyak bunga kecil dalam satu tangkai yang terlihat anggun.', 'img' => 'flower-anggrek-dendrobium.png'],
            ['name' => 'Anggrek Cymbidium', 'category' => 'anggrek', 'desc' => 'Memberikan kesan mewah dengan bentuk bunga yang khas.', 'img' => 'flower-anggrek-cymbidium.png'],
            ['name' => 'Anggrek Vanda', 'category' => 'anggrek', 'desc' => 'Memiliki warna mencolok dengan pola kelopak yang unik.', 'img' => 'flower-anggrek-vanda.png'],
            ['name' => 'Anggrek Ungu', 'category' => 'anggrek', 'desc' => 'Memberikan sentuhan warna elegan dan eksotis.', 'img' => 'flower-anggrek-ungu.png'],
            ['name' => 'Anggrek Putih', 'category' => 'anggrek', 'desc' => 'Memiliki tampilan sederhana yang melambangkan keanggunan.', 'img' => 'flower-anggrek-putih.png'],

            // 9. Peony
            ['name' => 'Peoni Merah Muda', 'category' => 'peony', 'desc' => 'Memiliki kelopak berlapis yang memberikan kesan romantis dan mewah.', 'img' => 'flower-peony-pink.png'],
            ['name' => 'Peoni Putih', 'category' => 'peony', 'desc' => 'Memberikan tampilan lembut dengan bentuk bunga yang penuh.', 'img' => 'flower-peony-putih.png'],
            ['name' => 'Peoni Merah', 'category' => 'peony', 'desc' => 'Menghadirkan warna kuat yang memberikan kesan dramatis.', 'img' => 'flower-peony-merah.png'],
            ['name' => 'Peoni Koral', 'category' => 'peony', 'desc' => 'Memiliki perpaduan warna hangat yang terlihat manis dan unik.', 'img' => 'flower-peony-coral.png'],
            ['name' => 'Peoni Persik', 'category' => 'peony', 'desc' => 'Memberikan sentuhan lembut dengan tampilan yang elegan.', 'img' => 'flower-peony-peach.png'],

            // 10. Filler Flowers
            ['name' => 'Bunga Napas Bayi', 'category' => 'filler', 'desc' => 'Bunga kecil berwarna putih yang memberikan kesan ringan dan romantis.', 'img' => 'flower-babys-breath.png'],
            ['name' => 'Bunga Lilin', 'category' => 'filler', 'desc' => 'Bunga mungil dengan kelopak menyerupai lilin yang menambah tekstur buket.', 'img' => 'flower-wax-flower.png'],
            ['name' => 'Statice', 'category' => 'filler', 'desc' => 'Bunga berukuran kecil yang memberikan warna dan volume tambahan.', 'img' => 'flower-statice.png'],
            ['name' => 'Limonium', 'category' => 'filler', 'desc' => 'Bunga mungil bercabang yang menciptakan tampilan buket lebih bervolume.', 'img' => 'flower-limonium.png'],
            ['name' => 'Feverfew', 'category' => 'filler', 'desc' => 'Bunga kecil menyerupai aster yang memberikan kesan natural.', 'img' => 'flower-feverfew.png'],
            ['name' => 'Solidago', 'category' => 'filler', 'desc' => 'Bunga kuning kecil yang memberikan aksen cerah pada buket.', 'img' => 'flower-solidago.png'],

            // 11. Specialty Flowers
            ['name' => 'Bunga Matahari', 'category' => 'specialty', 'desc' => 'Memiliki tampilan mencolok yang melambangkan kebahagiaan dan optimisme.', 'img' => 'flower-bunga-matahari.png'],
            ['name' => 'Ranunkulus', 'category' => 'specialty', 'desc' => 'Memiliki kelopak berlapis tipis yang memberikan kesan romantis.', 'img' => 'flower-ranunculus.png'],
            ['name' => 'Anemon', 'category' => 'specialty', 'desc' => 'Bunga dengan bagian tengah berwarna kontras yang terlihat unik.', 'img' => 'flower-anemone.png'],
            ['name' => 'Lisianthus', 'category' => 'specialty', 'desc' => 'Memiliki kelopak lembut menyerupai mawar dengan tampilan elegan.', 'img' => 'flower-lisianthus.png'],
            ['name' => 'Delphinium', 'category' => 'specialty', 'desc' => 'Bunga bertangkai tinggi dengan susunan bunga kecil yang anggun.', 'img' => 'flower-delphinium.png'],
            ['name' => 'Bunga Mulut Naga', 'category' => 'specialty', 'desc' => 'Memiliki bentuk bunga bertingkat yang memberikan dimensi pada buket.', 'img' => 'flower-snapdragon.png'],

            // 12. Daun Hias
            ['name' => 'Ekaliptus', 'category' => 'daun-hias', 'desc' => 'Daun berwarna hijau keabu-abuan yang memberikan kesan modern dan natural.', 'img' => 'flower-eucalyptus.png'],
            ['name' => 'Ekaliptus Mini', 'category' => 'daun-hias', 'desc' => 'Memiliki daun kecil yang memberikan tampilan lembut dan ringan.', 'img' => 'flower-baby-eucalyptus.png'],
            ['name' => 'Ruskus Italia', 'category' => 'daun-hias', 'desc' => 'Daun memanjang berwarna hijau tua yang menambah volume buket.', 'img' => 'flower-italian-ruscus.png'],
            ['name' => 'Pakis Kulit', 'category' => 'daun-hias', 'desc' => 'Daun pakis yang rimbun untuk memberikan tekstur alami.', 'img' => 'flower-leather-fern.png'],
            ['name' => 'Monstera', 'category' => 'daun-hias', 'desc' => 'Daun tropis dengan bentuk khas yang memberikan kesan unik.', 'img' => 'flower-monstera.png'],
            ['name' => 'Ranting Zaitun', 'category' => 'daun-hias', 'desc' => 'Daun berwarna hijau keabu-abuan yang memberikan sentuhan rustic dan elegan.', 'img' => 'flower-olive-branch.png'],
        ];

        $wrappers = [
            ['label' => 'Pembungkus<br>Gaya Korea', 'value' => 'Pembungkus Gaya Korea', 'price' => 0, 'img' => 'wrap-korean.png', 'selected' => true],
            ['label' => 'Pembungkus<br>Plastik Bening', 'value' => 'Pembungkus Plastik Bening', 'price' => 0, 'img' => 'wrap-cellophane.png', 'selected' => false],
            ['label' => 'Pembungkus<br>Kertas Kraft', 'value' => 'Pembungkus Kertas Kraft', 'price' => 0, 'img' => 'wrap-kraft.png', 'selected' => false],
            ['label' => 'Pembungkus<br>Kain', 'value' => 'Pembungkus Kain', 'price' => 10000, 'img' => 'wrap-fabric.png', 'selected' => false],
            ['label' => 'Pembungkus<br>Kertas Koran', 'value' => 'Pembungkus Kertas Koran', 'price' => 0, 'img' => 'wrap-newspaper.png', 'selected' => false],
        ];

        $wrapperColors = [
            ['name' => 'Putih', 'hex' => '#FFFFFF', 'border' => '#D1D5DB', 'selected' => true],
            ['name' => 'Biru', 'hex' => '#93C5FD', 'border' => null, 'selected' => false],
            ['name' => 'Cokelat', 'hex' => '#A47551', 'border' => null, 'selected' => false],
            ['name' => 'Hijau', 'hex' => '#86EFAC', 'border' => null, 'selected' => false],
            ['name' => 'Merah Muda', 'hex' => '#F9A8D4', 'border' => null, 'selected' => false],
            ['name' => 'Krem', 'hex' => '#FDF3DC', 'border' => '#E5D5B5', 'selected' => false],
            ['name' => 'Ungu Muda', 'hex' => '#D8B4FE', 'border' => null, 'selected' => false],
        ];

        $addons = [
            ['name' => 'Pita', 'price' => 5000, 'img' => 'addon-ribbon.png'],
            ['name' => 'Untaian Mutiara', 'price' => 8000, 'img' => 'addon-pearl-string.png'],
            ['name' => 'Kupu-kupu Buatan', 'price' => 10000, 'img' => 'addon-butterflies.png'],
            ['name' => 'Serbuk Kilau', 'price' => 5000, 'img' => 'addon-glitter.png'],
        ];
    @endphp

    <!-- Landing Custom Buket -->
    <section class="cb-hero-section" id="cbHeroView">
        <div class="cb-hero-container">
            <div class="cb-hero-image-slot">
                <img src="{{ asset('images/custom-hero-bouquet.png') }}"
                     alt="Buket Bunga Custom Florea"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="photo-placeholder-box hero-placeholder" style="display:none;">
                    <img src="/Images/Garden Grace.png" style="width: 150%; height: 150%; object-fit: cover;">
                </div>
            </div>

            <div class="cb-hero-content">
                <p class="cb-hero-tagline">Pilih bunga favoritmu &bull; Sesuaikan desainnya &bull; Buat momen lebih spesial</p>
                <h1 class="cb-hero-title">
                    Lebih dari sekedar bunga,<br>
                    <span>ini adalah ungkapan rasa!</span>
                </h1>
                <p class="cb-hero-desc">
                    Rayakan setiap momen spesial dengan buket bunga terbaik dari Florea. Pilih bunga, wrapping, hingga pita sesuai selera dan momen spesialmu!
                </p>
                <button type="button" class="cb-btn-solid" id="btnStartCustom">
                    Mulai Rangkai Sekarang &rsaquo;
                </button>
            </div>
        </div>
    </section>

    <!-- Menu Utama Custom Buket -->
    <main class="cb-wizard-wrapper" id="cbWizardView" style="display: none;">
        <div class="cb-container">

            <!-- Header Judul & Stepper -->
            <div class="cb-header">
                <h1 class="cb-main-title">Rangkai Buket Bunga</h1>
                <p class="cb-main-subtitle">Rangkai buket impianmu dengan mudah dan buat setiap momen lebih spesial</p>

                <div class="cb-stepper">
                    <div class="step-item active" data-step-indicator="1">
                        <div class="step-circle">1</div>
                        <span class="step-label">Ukuran</span>
                    </div>
                    <div class="step-line" data-line="1"></div>
                    <div class="step-item" data-step-indicator="2">
                        <div class="step-circle">2</div>
                        <span class="step-label">Pilih Bunga</span>
                    </div>
                    <div class="step-line" data-line="2"></div>
                    <div class="step-item" data-step-indicator="3">
                        <div class="step-circle">3</div>
                        <span class="step-label">Pembungkus</span>
                    </div>
                    <div class="step-line" data-line="3"></div>
                    <div class="step-item" data-step-indicator="4">
                        <div class="step-circle">4</div>
                        <span class="step-label">Pesan</span>
                    </div>
                </div>
            </div>

            <!-- Menu 1: Ukuran -->
            <div class="cb-step-panel active" id="step-1">
                <div class="step-center-heading">
                    <h2>Pilih ukuran buket</h2>
                    <p>Pilih ukuran buket untuk menentukan jumlah bunga yang bisa kamu pilih.</p>
                </div>

                <div class="size-grid">
                    @foreach ($sizes as $size)
                        <div class="size-card {{ $size['selected'] ? 'selected' : '' }}"
                             data-size="{{ $size['data_size'] }}"
                             data-max="{{ $size['max'] }}"
                             data-price="{{ $size['price'] }}">
                            @if ($size['best'])
                                <span class="badge-bestseller">Terlaris</span>
                            @endif
                            <div class="size-photo-slot">
                                <img src="{{ asset('images/img_custom/' . $size['img']) }}" alt="{{ $size['data_size'] }}" onerror="this.style.display='none';">
                            </div>
                            <div class="size-card-info">
                                <h3>{{ $size['name'] }}</h3>
                                <span class="size-count">({{ $size['max'] }} bunga)</span>
                                <p class="size-price">Start from Rp.{{ number_format($size['price'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="step-actions-center">
                    <button type="button" class="cb-btn-solid" onclick="goToStep(2)">Next: Pilih Bunga favoritmu!</button>
                </div>
            </div>

            <!-- Menu 2: Bunga -->
            <div class="cb-step-panel" id="step-2">
                <div class="two-col-workspace">
                    <!-- Kiri: Pilihan Bunga -->
                    <div class="white-panel">
                        <h2 class="panel-title">Tambahkan bungamu!</h2>
                        <p class="panel-subtitle">Pilih bunga favoritmu, dengan maksimum sesuai ukuran buket yang dipilih.</p>
                        <hr class="panel-divider">

                        <!-- Filter 12 Kategori -->
                        <div class="category-pills">
                            @foreach ($flowerCategories as $slug => $label)
                                <button type="button"
                                        class="cat-pill {{ $slug === 'all' ? 'active' : '' }}"
                                        data-cat="{{ $slug }}">
                                    {{ $label }}
                                </button>
                            @endforeach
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
                            @foreach ($flowers as $flower)
                                @php
                                    $keyword = match ($flower['category']) {
                                        'mawar'        => 'rose',
                                        'tulip'        => 'tulip',
                                        'lilies'       => 'lily',
                                        'anyelir'      => 'carnation',
                                        'gerbera'      => 'gerbera',
                                        'daisy-krisan' => 'chrysanthemum',
                                        'hortensia'    => 'hydrangea',
                                        'anggrek'      => 'orchid',
                                        'peony'        => 'peony',
                                        'filler'       => 'flower',
                                        'specialty'    => 'flower',
                                        'daun-hias'    => 'leaf',
                                        default        => 'flower',
                                    };
                                    // lock = biar gambar tiap kartu konsisten, nggak berubah pas refresh
                                    $imgUrl = 'https://loremflickr.com/320/320/' . $keyword . ',flower?lock=' . ($loop->index + 1);
                                @endphp
                                <div class="flower-card"
                                    data-category="{{ $flower['category'] }}"
                                    data-flower-name="{{ $flower['name'] }}"
                                    data-flower-img="{{ $imgUrl }}"
                                    data-price="15000">
                                    <div class="flower-photo-slot">
                                        <img src="{{ $imgUrl }}" alt="{{ $flower['name'] }}" loading="lazy" onerror="this.style.display='none';">
                                    </div>
                                    <div class="flower-card-body">
                                        <h4>{{ $flower['name'] }}</h4>
                                        <p>{{ $flower['desc'] }}</p>
                                        <div class="qty-control">
                                            <button type="button" class="qty-btn minus">&minus;</button>
                                            <span class="qty-val">0</span>
                                            <button type="button" class="qty-btn plus">+</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Kanan: Live Preview Buket -->
                    <div class="preview-canvas-box">
                        <div class="flower-counter-pill">
                            <span id="currentFlowerCount">0</span> / <span id="maxFlowerCount">15</span><br>bunga
                        </div>

                        <div class="preview-stage" id="bouquetPreviewStage">
                            <img src="{{ asset('images/preview-base.png') }}" alt="Preview Buket" class="preview-img" onerror="this.style.display='none';">
                        </div>

                        <button type="button" class="canvas-btn reset-btn" id="btnResetFlowers">Atur ulang</button>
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

            <!-- Menu 3: Wrapper -->
            <div class="cb-step-panel" id="step-3">
                <div class="two-col-workspace">
                    <!-- Kiri: Pilihan Wrapper, Warna & Add-ons -->
                    <div class="white-panel">
                        <h2 class="panel-title">Pilih jenis pembungkus</h2>
                        <p class="panel-subtitle">Pilih jenis pembungkus, warna kertas, serta aksesoris tambahan untuk mempercantik buketmu!</p>
                        <hr class="panel-divider">

                        <!-- 1. Jenis Wrapping -->
                        <h3 class="sub-section-title">1. Jenis Wrapping</h3>
                        <div class="wrapper-grid">
                            @foreach ($wrappers as $wrap)
                                <div class="wrapper-card {{ $wrap['selected'] ? 'selected' : '' }}"
                                     data-wrapper="{{ $wrap['value'] }}"
                                     data-wrapper-price="{{ $wrap['price'] }}">
                                    <div class="check-badge">&#10003;</div>
                                    <div class="wrapper-photo-slot">
                                        <img src="{{ asset('images/' . $wrap['img']) }}" alt="{{ $wrap['value'] }}" onerror="this.style.display='none';">
                                    </div>
                                    <h4>{!! $wrap['label'] !!}</h4>
                                </div>
                            @endforeach
                        </div>

                        <hr class="panel-divider">

                        <!-- 2. Pilih Warna -->
                        <h3 class="sub-section-title">2. Pilih Warna</h3>
                        <div class="color-swatch-grid">
                            @foreach ($wrapperColors as $color)
                                <button type="button"
                                        class="color-chip {{ $color['selected'] ? 'selected' : '' }}"
                                        data-color="{{ $color['name'] }}">
                                    <span class="swatch-dot"
                                          style="background-color: {{ $color['hex'] }}; {{ $color['border'] ? 'border: 1px solid ' . $color['border'] . ';' : '' }}">
                                    </span>
                                    <span>{{ $color['name'] }}</span>
                                </button>
                            @endforeach
                        </div>

                        <hr class="panel-divider">

                        <!-- 3. Add-ons (Bisa pilih lebih dari 1) -->
                        <h3 class="sub-section-title">3. Add-ons <span class="optional-tag">(Opsional, bisa pilih lebih dari satu)</span></h3>
                        <div class="addons-grid">
                            @foreach ($addons as $addon)
                                <label class="addon-card">
                                    <input type="checkbox"
                                           class="addon-checkbox"
                                           value="{{ $addon['name'] }}"
                                           data-addon-price="{{ $addon['price'] }}">
                                    <div class="addon-photo-slot">
                                        <img src="{{ asset('images/' . $addon['img']) }}" alt="{{ $addon['name'] }}" onerror="this.style.display='none';">
                                    </div>
                                    <div class="addon-info">
                                        <h4>{{ $addon['name'] }}</h4>
                                        <span class="addon-price">+Rp{{ number_format($addon['price'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="addon-check">&#10003;</div>
                                </label>
                            @endforeach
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
                    <button type="button" class="cb-btn-solid" onclick="goToStep(4)">Lanjut: Selesaikan Pesanan</button>
                </div>
            </div>

            <!-- Menu 4: Ringkasan Order -->
            <div class="cb-step-panel" id="step-4">
                <div class="order-workspace">
                    <div class="white-panel">
                        <h2 class="panel-title">Hampir selesai!</h2>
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

                    <div class="summary-card">
                        <h3 class="summary-heading">RINGKASAN PESANAN</h3>

                        <div class="summary-product">
                            <div class="summary-thumb">
                                <img src="{{ asset('images/summary-thumb.png') }}" alt="Ringkasan Buket" onerror="this.style.display='none';">
                            </div>
                            <div class="summary-product-detail">
                                <h4 id="summarySizeName">Sedang Bouquet</h4>
                                <span id="summaryFlowerCount">15 bunga</span>
                            </div>
                            <span class="summary-product-price" id="summaryBasePrice">Rp.150.000</span>
                        </div>

                        <hr class="panel-divider">

                        <div class="summary-breakdown">
                            <div class="breakdown-row">
                                <div>
                                    <strong>Wrapping</strong>
                                    <span class="sub-text" id="summaryWrapperName">Korean Style Wrapping (White)</span>
                                </div>
                                <span id="summaryWrapperPrice">Rp0</span>
                            </div>
                            <div class="breakdown-row">
                                <div>
                                    <strong>Add-ons</strong>
                                    <span class="sub-text" id="summaryAddonsName">Tidak ada</span>
                                </div>
                                <span id="summaryAddonsPrice">Rp0</span>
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

    <style>
        #bouquetPreviewStage { position: relative; overflow: hidden; }
        #bouquetPreviewStage .preview-stem {
            position: absolute;
            top: 50%; left: 50%;
            width: 90px; height: 90px;
            object-fit: contain;
            transform-origin: center bottom;
            transition: transform .15s ease;
            pointer-events: none;
        }
    </style>

    <script>
        function renderBouquetPreview() {
            const stage = document.getElementById('bouquetPreviewStage');
            if (!stage) return;

            const stems = [];
            document.querySelectorAll('#step-2 .flower-card').forEach(card => {
                const qty = parseInt(card.querySelector('.qty-val')?.textContent || '0', 10) || 0;
                const img = card.dataset.flowerImg;
                if (img) for (let i = 0; i < qty; i++) stems.push(img);
            });

            stage.querySelectorAll('.preview-stem').forEach(e => e.remove());

            const n = stems.length;
            stems.forEach((src, i) => {
                const el = document.createElement('img');
                el.src = src;
                el.className = 'preview-stem';
                const angle  = n > 1 ? (i / n) * 360 : 0;
                const radius = n > 1 ? 60 : 0;
                const x = Math.cos(angle * Math.PI / 180) * radius - 45;
                const y = Math.sin(angle * Math.PI / 180) * radius - 45;
                el.style.transform = `translate(${x}px, ${y}px) rotate(${(angle - 90) / 4}deg)`;
                stage.appendChild(el);
            });

            const counter = document.getElementById('currentFlowerCount');
            if (counter) counter.textContent = n;
        }

        document.querySelector('#step-2 .flower-grid')
            ?.addEventListener('click', () => setTimeout(renderBouquetPreview, 0));
        document.getElementById('btnResetFlowers')
            ?.addEventListener('click', () => setTimeout(renderBouquetPreview, 0));
    </script>
    @include('footer')
</body>
</html>