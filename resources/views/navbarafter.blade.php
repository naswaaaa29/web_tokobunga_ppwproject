<header>
    <nav class='navbar'>
        <a href="{{ url('/beranda') }}" class="navbar-brand">
            <img src='{{ asset("images/Florea-logo.png") }}' alt='Florea'>
            <span>Florea</span>
        </a>

        <ul class='menu-navbar'>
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
                <a href='{{ url("/beranda#cara-pesan") }}' class='nav-link'>Cara Pesan</a>
            </li>
            <li>
                <a href="#" class='nav-link'>Pesananku</a>
            </li>
        </ul>

        <div class='tombol-navbar'>
            <a href="{{ url('/keranjang') }}" class="cart-btn {{ request()->is('keranjang*') ? 'active' : '' }}">
                <span class="material-symbols-outlined cart-icon">shopping_cart</span>
                <span class="cart-badge">2</span>
            </a>

            <div class="user-dropdown" id='userDropdown'>
                <button type="button" class="dropdown-btn" id='userDropdownBtn'>
                    <span class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <span class="material-symbols-outlined arrow-down">keyboard_arrow_down</span>
                </button>

                <div class="dropdown-menu" id='userDropdownMenu'>
                    <a href="{{ url('/profile') }}" class="dropdown-item">
                        <span class="material-symbols-outlined dropdown-icon">person</span>
                        <span>Profil</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item logout">
                            <span class="material-symbols-outlined dropdown-icon">logout</span>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
</header>