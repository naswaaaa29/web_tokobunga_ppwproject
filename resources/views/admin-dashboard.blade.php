<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Florist - Florea</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @vite([
        'resources/css/global.css',
        'resources/css/admin.css',
        'resources/js/global.js',
        'resources/css/admin-dashboard.css'
    ])
</head>

<body class="admin-body">
    @include('admin-sidebar')

    @php

        $salesOverviewData = [
        '7d' => [
            'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            'values' => [1200000, 2100000, 1750000, 3200000, 2650000, 4100000, 4800000],
        ],
        '30d' => [
            'labels' => ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            'values' => [11500000, 14200000, 12800000, 18900000],
        ],
        '90d' => [
            'labels' => ['Oktober', 'November', 'Desember'],
            'values' => [34000000, 42500000, 50000000],
        ],
    ];
        $statsCards = [
            [
                'icon' => 'assignment',
                'label' => 'Total orders',
                'value' => '13',
                'trend' => null,
                'trend_type' => null,
            ],
            [
                'icon' => 'account_balance_wallet',
                'label' => 'Total revenue',
                'value' => 'Rp50.000.000',
                'trend' => '↑ 12%',
                'trend_type' => 'up',
            ],
            [
                'icon' => 'inventory_2',
                'label' => 'Low stock',
                'value' => '3',
                'trend' => '↓ 5%',
                'trend_type' => 'down',
            ],
            [
                'icon' => 'receipt_long',
                'label' => 'New orders',
                'value' => '30',
                'trend' => '↑ 67%',
                'trend_type' => 'up',
            ],
        ];

        $salesDays = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

        $recentOrders = [
            ['id' => '#ORD-145', 'customer' => 'Nazwa I.', 'items' => '1× Pink Roses Bouquet', 'total' => 'Rp350.000', 'date' => '14 Des', 'status' => 'Preparing', 'status_class' => 'preparing'],
            ['id' => '#ORD-144', 'customer' => 'Nazwa I.', 'items' => '1× White Lily Bundle', 'total' => 'Rp275.000', 'date' => '13 Des', 'status' => 'Completed', 'status_class' => 'completed'],
            ['id' => '#ORD-143', 'customer' => 'Nazwa I.', 'items' => '1× Sunflower Joy', 'total' => 'Rp220.000', 'date' => '12 Des', 'status' => 'Arranging', 'status_class' => 'arranging'],
            ['id' => '#ORD-142', 'customer' => 'Nazwa I.', 'items' => '1× Tulip Garden Mix', 'total' => 'Rp310.000', 'date' => '11 Des', 'status' => 'Accepted', 'status_class' => 'accepted'],
            ['id' => '#ORD-141', 'customer' => 'Nazwa I.', 'items' => "1× Baby's Breath Vase", 'total' => 'Rp190.000', 'date' => '10 Des', 'status' => 'Preparing', 'status_class' => 'preparing'],
            ['id' => '#ORD-140', 'customer' => 'Nazwa I.', 'items' => '1× Red Rose Dozen', 'total' => 'Rp450.000', 'date' => '9 Des', 'status' => 'Completed', 'status_class' => 'completed'],
            ['id' => '#ORD-139', 'customer' => 'Nazwa I.', 'items' => '1× Lavender Bundle', 'total' => 'Rp180.000', 'date' => '8 Des', 'status' => 'Arranging', 'status_class' => 'arranging'],
            ['id' => '#ORD-138', 'customer' => 'Nazwa I.', 'items' => '1× Peony Blush Box', 'total' => 'Rp520.000', 'date' => '7 Des', 'status' => 'Accepted', 'status_class' => 'accepted'],
        ];

        $topSelling = [
            ['name' => 'Pink Roses Bouquet', 'sold' => 42, 'percent' => 82, 'img' => 'Scarlet Romance.png'],
            ['name' => 'Pink Roses Bouquet', 'sold' => 42, 'percent' => 82, 'img' => 'Meadow Fresh.png'],
            ['name' => 'Pink Roses Bouquet', 'sold' => 42, 'percent' => 82, 'img' => 'Golden Sunshine.png'],
            ['name' => 'Pink Roses Bouquet', 'sold' => 42, 'percent' => 82, 'img' => 'Rustic Memories.png'],
        ];

        $inventoryAlerts = [
            ['name' => 'Pink Roses', 'left' => '5 items left'],
            ['name' => 'Pink Roses', 'left' => '5 items left'],
            ['name' => 'Pink Roses', 'left' => '5 items left'],
        ];
    @endphp

    <main class="admin-main">
        {{-- Header Sapaan & Profil Florist --}}
        <div class="dashboard-topbar">
            <div class="greeting-box">
                <h1>Selamat sore, Florist!</h1>
                <p>Here's what's happening in your store today.</p>
            </div>

            <div class="user-dropdown" id="adminProfileDropdown">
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

        {{-- 4 Kartu Ringkasan Atas --}}
        <section class="stats-grid">
            @foreach ($statsCards as $stat)
                <div class="stat-card">
                    <div class="stat-icon-circle">
                        <span class="material-symbols-outlined">{{ $stat['icon'] }}</span>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">{{ $stat['label'] }}</span>
                        <div class="stat-value-row">
                            <span class="stat-value">{{ $stat['value'] }}</span>
                            @if ($stat['trend'])
                                <span class="stat-trend {{ $stat['trend_type'] }}">{{ $stat['trend'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Grid Utama 2 Kolom (Kiri Lebih Lebar, Kanan Sidebar Widget) --}}
        <div class="dashboard-content-grid">
            {{-- Kolom Kiri --}}
            <div class="dashboard-left-col">
                {{-- Sales Overview --}}
                <section class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <span class="material-symbols-outlined">bar_chart</span>
                            <h2>Sales Overview</h2>
                        </div>

                        <div class="period-select-wrap">
                            <select id="salesPeriodSelect" class="period-select" aria-label="Pilih periode penjualan">
                                <option value="7d" selected>7 hari</option>
                                <option value="30d">30 hari</option>
                                <option value="90d">90 hari</option>
                            </select>
                            <span class="material-symbols-outlined period-arrow">keyboard_arrow_down</span>
                        </div>
                    </div>

                    <div class="sales-chart-wrapper">
                        <div class="sales-svg-container">
                            <svg viewBox="0 0 600 140" class="sales-svg" id="salesSvg" preserveAspectRatio="none">
                                <polyline
                                    id="salesLine"
                                    fill="none"
                                    stroke="#D91B5B"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    points=""
                                />
                                <g id="salesDots"></g>
                            </svg>
                            <div id="salesTooltip" class="sales-tooltip"></div>
                        </div>

                        <div class="sales-days-row" id="salesDaysRow"></div>
                    </div>
                </section>

                {{-- Recent Orders --}}
                <section class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <span class="material-symbols-outlined">assignment</span>
                            <h2>Recent Orders</h2>
                        </div>
                        <a href="{{ url('/admin-orders') }}" class="lihat-semua">Lihat semua &rarr;</a>
                    </div>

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
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr>
                                        <td class="order-id">{{ $order['id'] }}</td>
                                        <td>{{ $order['customer'] }}</td>
                                        <td>{{ $order['items'] }}</td>
                                        <td class="order-total">{{ $order['total'] }}</td>
                                        <td>{{ $order['date'] }}</td>
                                        <td>
                                            <span class="status-badge {{ $order['status_class'] }}">
                                                {{ $order['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan --}}
            <div class="dashboard-right-col">
                {{-- Top Selling --}}
                <section class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <span class="material-symbols-outlined">emoji_events</span>
                            <h2>Top Selling</h2>
                        </div>
                        <a href="{{ url('/admin-catalog') }}" class="lihat-semua">Lihat semua &rarr;</a>
                    </div>

                    <div class="top-selling-list">
                        @foreach ($topSelling as $item)
                            <div class="top-selling-item">
                                <div class="item-thumb">
                                    {{-- Nanti bisa diganti <img src="{{ asset('images/' . $item['img']) }}" alt="{{ $item['name'] }}"> --}}
                                </div>
                                <div class="top-selling-info">
                                    <h3>{{ $item['name'] }}</h3>
                                    <p>{{ $item['sold'] }} terjual</p>
                                    <div class="progress-track">
                                        <div class="progress-fill" style="width: {{ $item['percent'] }}%;"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Inventory Alert --}}
                <section class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <span class="material-symbols-outlined">inventory_2</span>
                            <h2>Inventory Alert</h2>
                        </div>
                    </div>

                    <div class="inventory-alert-list">
                        @foreach ($inventoryAlerts as $alert)
                            <div class="inventory-alert-item">
                                <div class="alert-left">
                                    <div class="item-thumb small"></div>
                                    <div class="alert-info">
                                        <h3>{{ $alert['name'] }}</h3>
                                        <p>{{ $alert['left'] }}</p>
                                    </div>
                                </div>
                                <a href="{{ url('/admin-inventory') }}" class="btn-restock">Restock</a>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script>
        const salesData = @json($salesOverviewData);

        const periodSelect = document.getElementById('salesPeriodSelect');
        const salesLine = document.getElementById('salesLine');
        const salesDots = document.getElementById('salesDots');
        const salesDaysRow = document.getElementById('salesDaysRow');
        const salesTooltip = document.getElementById('salesTooltip');

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function renderSalesChart(periodKey) {
            const dataset = salesData[periodKey];
            if (!dataset) return;

            const { labels, values } = dataset;
            const svgWidth = 600;
            const svgHeight = 140;
            const padX = 28;
            const padTop = 20;
            const padBottom = 16;

            const minVal = Math.min(...values);
            const maxVal = Math.max(...values);
            const range = maxVal - minVal || 1;

            const points = values.map((val, idx) => {
                const x = labels.length === 1
                    ? svgWidth / 2
                    : padX + (idx / (labels.length - 1)) * (svgWidth - padX * 2);

                const normalized = (val - minVal) / range;
                const y = (svgHeight - padBottom) - normalized * (svgHeight - padTop - padBottom);

                return { x, y, val, label: labels[idx] };
            });

            // Gambar garis polyline
            salesLine.setAttribute('points', points.map(p => `${p.x},${p.y}`).join(' '));

            // Gambar titik lingkaran & hover tooltip
            salesDots.innerHTML = '';
            points.forEach(p => {
                const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                circle.setAttribute('cx', p.x);
                circle.setAttribute('cy', p.y);
                circle.setAttribute('r', '4.5');
                circle.setAttribute('fill', '#D91B5B');
                circle.classList.add('sales-dot');

                circle.addEventListener('mouseenter', () => {
                    salesTooltip.textContent = `${p.label}: ${formatRupiah(p.val)}`;
                    salesTooltip.style.left = `${(p.x / svgWidth) * 100}%`;
                    salesTooltip.style.top = `${(p.y / svgHeight) * 100}%`;
                    salesTooltip.classList.add('visible');
                });

                circle.addEventListener('mouseleave', () => {
                    salesTooltip.classList.remove('visible');
                });

                salesDots.appendChild(circle);
            });

            // Render label hari/minggu/bulan di bawah grafik
            salesDaysRow.innerHTML = labels.map(label => `<span>${label}</span>`).join('');
        }

        periodSelect.addEventListener('change', (e) => {
            renderSalesChart(e.target.value);
        });

        // Render tampilan awal (7 hari)
        renderSalesChart('7d');
    </script>
</body>
</html>