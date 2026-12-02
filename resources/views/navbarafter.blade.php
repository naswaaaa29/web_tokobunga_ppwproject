
    <header>
        <nav class='navbar'>
            <!--Logo-->
            <a href="{{ url('/beranda') }}" class="navbar-brand">
                <!-- Ikon Bunga (nanti diubah pake logo)-->
                 <svg class="brand-icon" width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="16" cy="7.5" r="5" fill="#D81B60"/>
                    <circle cx="24" cy="13.5" r="5" fill="#D81B60"/>
                    <circle cx="21" cy="23" r="5" fill="#D81B60"/>
                    <circle cx="11" cy="23" r="5" fill="#D81B60"/>
                    <circle cx="8" cy="13.5" r="5" fill="#D81B60"/>
                    <circle cx="16" cy="16" r="4" fill="#C7D2FE"/>
                </svg>
                
                <span>Florea</span>
            </a>

            <!--Menu Navigasi-->
            <ul class='menu-navbar'>
                <li>
                    <a href="{{ url('/beranda') }}" class="nav-link {{ request()->is('beranda*') ? 'active' : '' }}">Beranda</a>
                </li>

                <li>
                    <a href='#' class='nav-link'>Katalog</a>
                </li>

                <li>
                    <a href="{{ url('/custom-buket') }}" class="nav-link {{ request()->is('custom-buket*') ? 'active' : '' }}" class='nav-link'>Custom Buket</a>
                </li>

                <li>
                    <a href='#' class='nav-link'>Cara Pesan</a>
                </li>

                <!--Tambahan tampilan kalau sudah login-->
                <li>
                    <a href="#" class='nav-link'>Pesananku</a>
                </li>
            </ul>

            <!--Tombol-tombol-->
            <div class='tombol-navbar'>
                <a href="#" class="cart-btn">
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
                    <a href="#" class="dropdown-item">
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