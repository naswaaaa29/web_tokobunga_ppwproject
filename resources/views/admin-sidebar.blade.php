<aside class="florist-sidebar">
    {{-- Header Profil Toko --}}
    <div class="sidebar-store-header">
        <div class="store-avatar">
            {{-- Ganti dengan <img src="{{ asset('images/Florea-logo.png') }}" alt="Florea"> jika ingin pakai logo --}}
        </div>
        <div class="store-info">
            <h2 class="store-name">Nama Toko</h2>
            <p class="store-perf">Performa: <strong>100/100</strong></p>
        </div>
    </div>

    {{-- Navigasi Menu Utama --}}
    <nav class="sidebar-nav">
        <a href="{{ route('admin-dashboard') }}" class="sidebar-link {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}">
            <span class="material-symbols-outlined sidebar-icon">home</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin-catalog') }}" class="sidebar-link {{ request()->routeIs('admin-catalog') ? 'active' : '' }}">
            <span class="material-symbols-outlined sidebar-icon">shopping_basket</span>
            <span>Catalog</span>
        </a>

        <a href="{{ route('admin-inventory') }}" class="sidebar-link {{ request()->routeIs('admin-inventory') ? 'active' : '' }}">
            <span class="material-symbols-outlined sidebar-icon">inventory_2</span>
            <span>Inventory</span>
        </a>

        <a href="{{ route('admin-pricing') }}" class="sidebar-link {{ request()->routeIs('admin-pricing') ? 'active' : '' }}">
            <span class="material-symbols-outlined sidebar-icon">sell</span>
            <span>Pricing</span>
        </a>

        <a href="{{ route('admin-orders') }}" class="sidebar-link {{ request()->routeIs('admin-orders') ? 'active' : '' }}">
            <span class="material-symbols-outlined sidebar-icon">receipt_long</span>
            <span>Orders</span>
        </a>

        <a href="{{ route('admin-statistics') }}" class="sidebar-link {{ request()->routeIs('admin-statistics') ? 'active' : '' }}">
            <span class="material-symbols-outlined sidebar-icon">bar_chart</span>
            <span>Statistics</span>
        </a>
    </nav>
</aside>