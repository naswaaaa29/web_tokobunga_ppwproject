<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Florea - Rangkai Buket Impianmu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=keyboard_arrow_down,logout,person,shopping_cart"/>

    @vite([
        'resources/css/global.css'
    ])
</head>
<body>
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
                    <a href='{{url("beranda")}}' class='nav-link active'>Beranda</a>
                </li>

                <li>
                    <a href='#' class='nav-link'>Katalog</a>
                </li>

                <li>
                    <a href='#' class='nav-link'>Custom Buket</a>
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
</body>
</html>