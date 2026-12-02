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
                <a href='{{url("beranda")}}'class='nav-link active'>Beranda</a>
            </li>

               <li>
                    <a href='#' class='nav-link'>Katalog</a>
                </li>

                <li>
                    <a href="{{ route('custom-buket') }}" class='nav-link'>Custom Buket</a>
                </li>

                <li>
                    <a href='{{ url("/beranda#cara-pesan") }}' class='nav-link'>Cara Pesan</a>
                </li>

            </ul>

            <!--Tombol-tombol-->
            <div class='tombol-navbar'>
                <a href="#" class="cart-btn">
                    <span class="material-symbols-outlined cart-icon"> shopping_cart</span>

                </a>

                <!--Tampilan belum login-->
                <a href='{{url("/login")}}' class='login-btn'>Masuk</a>
                <a href='{{url("/signup")}}' class='daftar-btn'>Daftar</a>

            </div>
        </nav>
    </header>