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

            </ul>

            <!--Tombol-tombol-->
            <div class='tombol-navbar'>
                <a href="{{ url('/keranjang') }}" class="cart-btn {{ request()->is('keranjang*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined cart-icon"> shopping_cart</span>

                </a>

                <!--Tampilan belum login-->
                <a href='{{url("/login")}}' class='login-btn'>Masuk</a>
                <a href='{{url("/signup")}}' class='daftar-btn'>Daftar</a>

            </div>
        </nav>
    </header>