
    <header>
        <nav class='navbar'>
            <!--Logo-->
            <a href="{{ url('/beranda') }}" class="navbar-brand">
                <img src='{{ asset ("images/Florea-logo.png")}}' alt='Florea'>
                
                <span>Florea</span>
            </a>

            <!--Menu Navigasi-->
            <ul class='menu-navbar'>
                <li>
                    <a href="{{ url('/beranda') }}" class="nav-link {{ request()->is('beranda*') ? 'active' : '' }}">Beranda</a>
                </li>

                <li>
                    <a href="{{ url('/catalogue') }}" class="nav-link {{ request()->is('catalogue*') ? 'active' : '' }}">Katalog</a>
                </li>

                <li>
                    <a href="{{ url('/custom-buket') }}" class="nav-link {{ request()->is('custom-buket*') ? 'active' : '' }}" class='nav-link'>Custom Buket</a>
                </li>

                <li>
                    <a href='{{ url("/beranda#cara-pesan") }}' class='nav-link'>Cara Pesan</a>
                </li>

                <!--Tambahan tampilan kalau sudah login-->
                
                <li>
                    <a href="{{ url('/profile') }}#tab-riwayat" class="nav-link" id="navPesananku">Pesananku</a>
                </li>
            </ul>

            <!--Tombol-tombol-->
            <div class='tombol-navbar'>
                <a href="{{ url('/keranjang') }}" class="cart-btn {{ request()->is('keranjang*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined cart-icon"> shopping_cart</span>

                    <!--Tambahan tampilan kalau sudah login-->
                    <span class="cart-badge">2</span>
                </a>
                
                <div class="user-dropdown" id='userDropdown'>
                    <button type="button" class="dropdown-btn" id='userDropdownBtn'>
                    <span class="user-avatar">N</span>
                    <span class="user-name">Nama</span>
                    <span class="material-symbols-outlined arrow-down">keyboard_arrow_down</span>
                    </button>

                    <div class="dropdown-menu" id='userDropdownMenu'>
                    <a href="{{ url('/profile') }}" class="dropdown-item">
                        <span class="material-symbols-outlined dropdown-icon">person</span>
                        <span>Profil</span>
                    </a>

                    <button type="button" class="dropdown-item logout">
                        <span class="material-symbols-outlined dropdown-icon">logout</span>
                        <span>Logout</span>
                    </button>
                    </div>
                </div>

            </div>
        </nav>
    </header>