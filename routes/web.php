<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    return view('beranda');
});

Route::get('/signup', [AuthController::class, 'showRegister'])->name('register');
Route::post('/signup', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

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
Route::get('/admin-dashboard', function () {
    return view('admin-dashboard');
})->name('admin-dashboard');

Route::get('/admin-catalog', function () {
    return view('admin-catalog');
})->name('admin-catalog');

Route::get('/admin-inventory', function () {
    return view('admin-inventory');
})->name('admin-inventory');

Route::get('/admin-pricing', function () {
    return view('admin-pricing');
})->name('admin-pricing');

    Route::get('/admin-orders', function () {
        return view('admin-orders');
    })->name('admin-orders');

Route::get('/admin-statistics', function () {
    return view('admin-statistics');
})->name('admin-statistics');