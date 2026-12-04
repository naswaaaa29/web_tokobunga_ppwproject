<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    return view('beranda');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/signup', function () {
    return view('daftar');
});
Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/custom-buket', function () {
    return view('custom-buket');
})->name('custom-buket');

Route::get('/catalogue', function () {
    return view('katalog');
});

Route::get('/keranjang', function () {
    return view('keranjang');
})->name('checkout');

Route::get('/pembayaran', function () {
    return view('pembayaran');
});

Route::get('/keranjang', function () {
    return view('keranjang');
});

Route::get('/kartu', function () {
    return view('kartu');
});
