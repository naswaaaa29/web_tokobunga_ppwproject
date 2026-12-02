<header>
    <nav class='navbar'>
        <!--Logo-->
        <a href="{{ url('/beranda') }}" class="navbar-brand">
            <!-- Ikon Bunga (nanti diubah pake logo)-->
             <svg class="brand-icon" width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
               <circle cx="16" cy="7.5" r="5" fill="#D81B60"/>
                <circle cx="24" cy="13.5" r="5" fill="#D81B60"/>
                <circle cx="21" cy="23" r="5"fill="#D81B60"/>
                <circle cx="11" cy="23" r="5"fill="#D81B60"/>
                <circle cx="8" cy="13.5" r="5"fill="#D81B60"/>
                <circle cx="16" cy="16" r="4"fill="#C7D2FE"/>
             </svg>
                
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
                    <a href='#' class='nav-link'>Cara Pesan</a>
                </li>

            </ul>

            <!--Tombol-tombol-->
            <div class='tombol-navbar'>
                <a href="#" class="cart-btn">
                    <span class="material-symbols-outlined cart-icon"> shopping_cart</span>

                </a>

                <!--Tampilan belum login-->
                <a href="#" class='login-btn'>Masuk</a>
                <a href="#" class='daftar-btn'>Daftar</a>

        
            </div>
        </nav>
    </header>