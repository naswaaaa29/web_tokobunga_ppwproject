<header>
    <nav class="navbar">
        <div class="navbar-left">
            <button type="button" class="hamburger-btn" id="mobileMenuBtn">
                <span class="material-symbols-outlined">menu</span>
            </button>

        <ul class='menu-navbar'>
            <li><a href="{{ url('/beranda') }}" class="nav-link {{ request()->is('beranda*') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ url('/catalogue') }}" class="nav-link {{ request()->is('catalogue*') ? 'active' : '' }}">Katalog</a></li>
            <li><a href="{{ url('/custom-buket') }}" class="nav-link {{ request()->is('custom-buket*') ? 'active' : '' }}">Custom Buket</a></li>
            <li><a href='{{ url("/beranda#cara-pesan") }}' class='nav-link'>Cara Pesan</a></li>
            <li><a href="#" class='nav-link'>Pesananku</a></li>
        </ul>
            <a href="{{ url('/beranda') }}" class="navbar-brand">
                <img src="{{ asset('images/Florea-logo.png') }}" alt="Florea">
                <span>Florea</span>
            </a>
        </div>

        <div class="nav-drawer" id="navDrawer">
            <!-- Header Profil Khusus Mobile -->
            <div class="mobile-user-header">
                <span class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'N', 0, 1)) }}
                </span>
                <div class="mobile-user-info">
                    <span class="mobile-user-name">{{ Auth::user()->name ?? 'Nama' }}</span>
                    <span class="mobile-user-email">{{ Auth::user()->email ?? 'email@email.com' }}</span>
                </div>
            </div>

            <!--Menu Navigasi-->
            <ul class="menu-navbar">
                <li>
                    <a href="{{ url('/beranda') }}" class="nav-link {{ request()->is('beranda*') ? 'active' : '' }}">Beranda</a>
                </li>
                <li>
                    <a href="{{ url('/catalogue') }}" class="nav-link {{ request()->is('catalogue*') ? 'active' : '' }}">Katalog</a>
                </li>
                <li>
                    <a href="{{ url('/custom-buket') }}" class="nav-link {{ request()->is('custom-buket*') ? 'active' : '' }}">Custom Buket</a>
                </li>
                <li>
                    <a href="{{ url('/beranda#cara-pesan') }}" class="nav-link">Cara Pesan</a>
                </li>
                <li class="mobile-only-item">
                    <a href="{{ url('/profile') }}" class="nav-link {{ request()->is('profile') ? 'active' : '' }}">Profil</a>
                </li>
                <li>
                    <a href="#" class="nav-link">Pesananku</a>
                </li>
                <li class="mobile-only-item">
                    <a href="{{ route('logout') }}" class="nav-link mobile-logout-link dropdown-item logout"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Keluar
                    </a>
                </li>
            </ul>
        </div>

        <div class="tombol-navbar">
            <a href="{{ url('/keranjang') }}" class="cart-btn {{ request()->is('keranjang*') ? 'active' : '' }}">
                <span class="material-symbols-outlined cart-icon">shopping_cart</span>
                <span class="cart-badge">2</span>
            </a>

            <div class="user-dropdown" id="userDropdown">
                <button type="button" class="dropdown-btn" id="userDropdownBtn">
                    <span class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'N', 0, 1)) }}
                    </span>
                    <span class="user-name">{{ Auth::user()->name ?? 'Nama' }}</span>
                    <span class="material-symbols-outlined arrow-down">keyboard_arrow_down</span>
                </button>

                <div class="dropdown-menu" id="userDropdownMenu">
                    <a href="{{ url('/profile') }}" class="dropdown-item">
                        <span class="material-symbols-outlined dropdown-icon">person</span>
                        <span>Profil</span>
                    </a>

                    <a href="{{ route('logout') }}" class="dropdown-item logout">
                        <span class="material-symbols-outlined dropdown-icon">logout</span>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</header>