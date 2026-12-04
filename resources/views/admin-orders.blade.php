<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Florist - Florea</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @vite([
        'resources/css/global.css',
        'resources/css/admin.css',
        'resources/css/admin-orders.css',
        'resources/js/global.js',
        'resources/js/admin-orders.js'
    ])
</head>

<body class="admin-body">
    @include('admin-sidebar')

    @php
        $statusTabs = [
            ['key' => 'all', 'label' => 'Semua'],
            ['key' => 'accepted', 'label' => 'Accepted'],
            ['key' => 'arranging', 'label' => 'Arranging'],
            ['key' => 'preparing', 'label' => 'Preparing'],
            ['key' => 'completed', 'label' => 'Completed'],
        ];

        $orders = [
            [
                'id' => '#ORD-145',
                'customer' => 'Nazwa I.',
                'items' => '1× Pink Roses Bouquet',
                'total' => 350000,
                'date' => '14 Des',
                'schedule' => 'Dikirim hari ini',
                'status' => 'preparing',
                'status_label' => 'Preparing',
                'card_msg' => 'Selamat ulang tahun! Semoga sehat dan bahagia selalu.',
                'img' => 'scarlet romance.png',
            ],
            [
                'id' => '#ORD-144',
                'customer' => 'Nazwa I.',
                'items' => '1× White Lily Bundle',
                'total' => 275000,
                'date' => '13 Des',
                'schedule' => 'Selesai diantar 13 Des',
                'status' => 'completed',
                'status_label' => 'Completed',
                'card_msg' => 'Lekas sembuh ya, semangat!',
                'img' => 'meadow fresh.png',
            ],
            [
                'id' => '#ORD-143',
                'customer' => 'Nazwa I.',
                'items' => '1× Sunflower Joy',
                'total' => 220000,
                'date' => '12 Des',
                'schedule' => 'Dikirim besok, 10.00 WIB',
                'status' => 'arranging',
                'status_label' => 'Arranging',
                'card_msg' => 'Happy Graduation! Sukses selalu ke depannya.',
                'img' => 'golden sunshine.png',
            ],
            [
                'id' => '#ORD-142',
                'customer' => 'Nazwa I.',
                'items' => '1× Tulip Garden Mix',
                'total' => 310000,
                'date' => '11 Des',
                'schedule' => 'Dikirim 15 Des, 14.00 WIB',
                'status' => 'accepted',
                'status_label' => 'Accepted',
                'card_msg' => '-',
                'img' => 'sweet spring.png',
            ],
            [
                'id' => '#ORD-141',
                'customer' => 'Nazwa I.',
                'items' => "1× Baby's Breath Vase",
                'total' => 190000,
                'date' => '10 Des',
                'schedule' => 'Dikirim hari ini',
                'status' => 'preparing',
                'status_label' => 'Preparing',
                'card_msg' => 'Terima kasih banyak atas bantuannya!',
                'img' => 'fairy floss.png',
            ],
            [
                'id' => '#ORD-140',
                'customer' => 'Nazwa I.',
                'items' => '1× Red Rose Dozen',
                'total' => 450000,
                'date' => '9 Des',
                'schedule' => 'Selesai diantar 9 Des',
                'status' => 'completed',
                'status_label' => 'Completed',
                'card_msg' => 'Happy Anniversary!',
                'img' => 'scarlet romance.png',
            ],
            [
                'id' => '#ORD-139',
                'customer' => 'Nazwa I.',
                'items' => '1× Lavender Bundle',
                'total' => 180000,
                'date' => '8 Des',
                'schedule' => 'Dikirim besok, 13.00 WIB',
                'status' => 'arranging',
                'status_label' => 'Arranging',
                'card_msg' => 'Semoga harimu menyenangkan.',
                'img' => null,
            ],
            [
                'id' => '#ORD-138',
                'customer' => 'Nazwa I.',
                'items' => '1× Peony Blush Box',
                'total' => 520000,
                'date' => '7 Des',
                'schedule' => 'Dikirim 16 Des, 09.00 WIB',
                'status' => 'accepted',
                'status_label' => 'Accepted',
                'card_msg' => 'Untuk Ibu tersayang.',
                'img' => 'blushing peony.png',
            ],
        ];

        $firstOrder = $orders[0];
    @endphp

    <main class="admin-main">
        {{-- Topbar Judul & Profil --}}
        <div class="dashboard-topbar">
            <div class="greeting-box">
                <h1>Orders</h1>
                <p>Lacak pesanan dari diterima sampai selesai.</p>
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

        {{-- Toolbar Search & Filter Status --}}
        <div class="orders-toolbar">
            <div class="search-box">
                <span class="material-symbols-outlined search-icon">search</span>
                <input type="text" id="orderSearchInput" placeholder="Cari order ID / pelanggan">
            </div>

            <div class="filter-pills" id="orderStatusPills">
                @foreach ($statusTabs as $tab)
                    <button
                        type="button"
                        class="filter-pill {{ $tab['key'] === 'all' ? 'active' : '' }}"
                        data-status="{{ $tab['key'] }}"
                    >
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Layout 2 Kolom: Tabel Pesanan (Kiri) & Detail Pesanan (Kanan) --}}
        <div class="orders-layout">
            {{-- Kolom Kiri: Tabel Daftar Pesanan --}}
            <section class="orders-panel">
                <div class="orders-table-wrap">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                            @foreach ($orders as $index => $order)
                                <tr
                                    class="{{ $index === 0 ? 'selected' : '' }}"
                                    data-index="{{ $index }}"
                                    data-id="{{ $order['id'] }}"
                                    data-customer="{{ $order['customer'] }}"
                                    data-items="{{ $order['items'] }}"
                                    data-total="Rp{{ number_format($order['total'], 0, ',', '.') }}"
                                    data-schedule="{{ $order['schedule'] }}"
                                    data-status="{{ $order['status'] }}"
                                    data-card-msg="{{ $order['card_msg'] }}"
                                    data-img="{{ $order['img'] ? asset('images/' . $order['img']) : '' }}"
                                >
                                    <td class="col-id">{{ $order['id'] }}</td>
                                    <td>{{ $order['customer'] }}</td>
                                    <td class="col-items">{{ $order['items'] }}</td>
                                    <td>Rp{{ number_format($order['total'], 0, ',', '.') }}</td>
                                    <td>{{ $order['date'] }}</td>
                                    <td class="col-status">
                                        <span class="order-status-pill {{ $order['status'] }}">{{ $order['status_label'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="orders-empty-state" id="ordersEmptyState" style="display: none;">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <p>Tidak ada pesanan yang cocok dengan pencarian atau filter ini.</p>
                </div>
            </section>

            {{-- Kolom Kanan: Detail Pesanan Aktif --}}
            <aside class="order-detail-card" id="orderDetailCard" data-active-index="0">
                <h2 class="detail-order-id" id="detailOrderId">Detail {{ $firstOrder['id'] }}</h2>
                <p class="detail-meta" id="detailOrderMeta">{{ $firstOrder['customer'] }} · {{ $firstOrder['schedule'] }}</p>

                <div class="detail-image-box" id="detailImageBox">
                    @if ($firstOrder['img'])
                        <img src="{{ asset('images/' . $firstOrder['img']) }}" alt="{{ $firstOrder['items'] }}" id="detailOrderImg">
                    @else
                        <div class="detail-img-placeholder" id="detailImgPlaceholder">
                            <span class="material-symbols-outlined">local_florist</span>
                        </div>
                    @endif
                </div>

                <div class="detail-item-info">
                    <p class="detail-items-text" id="detailItemsText">{{ $firstOrder['items'] }}</p>
                    <strong class="detail-total-text" id="detailTotalText">Rp{{ number_format($firstOrder['total'], 0, ',', '.') }}</strong>
                </div>

                <p class="detail-card-msg" id="detailCardMsg">Pesan kartu: {{ $firstOrder['card_msg'] }}</p>

                <button type="button" class="btn-update-status" id="openStatusModalBtn">Update status</button>
            </aside>
        </div>
    </main>

    {{-- Modal Update Status Pesanan --}}
    <div class="admin-modal-overlay" id="statusModalOverlay">
        <div class="admin-modal-box">
            <div class="admin-modal-header">
                <h2 id="statusModalTitle">Update Status Pesanan</h2>
                <button type="button" class="modal-close-btn" id="closeStatusModalBtn">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="updateStatusForm" class="admin-modal-form">
                <div class="form-group">
                    <label>Order ID</label>
                    <input type="text" id="modalOrderId" readonly>
                </div>

                <div class="form-group">
                    <label for="modalOrderStatus">Status Pesanan</label>
                    <select id="modalOrderStatus">
                        <option value="accepted">Accepted</option>
                        <option value="arranging">Arranging</option>
                        <option value="preparing">Preparing</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                <div class="admin-modal-actions">
                    <button type="button" class="btn-modal-cancel" id="cancelStatusModalBtn">Batal</button>
                    <button type="submit" class="btn-modal-save">Simpan Status</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>