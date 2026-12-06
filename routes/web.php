<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;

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

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/biodata', [ProfileController::class, 'updateBiodata'])->name('profile.biodata');
});

Route::get('/custom-buket', function () {
    return view('custom-buket');
})->name('custom-buket');

Route::get('/catalogue', function () {
    return view('katalog');
});

Route::get('/keranjang', function () {
    return view('keranjang');
})->name('checkout');

// Route::get('/pembayaran', function () {
//     return view('pembayaran');
// });

Route::middleware('auth')->group(function () {
    Route::get('/pembayaran', [PaymentController::class, 'index'])->name('pembayaran');
    Route::post('/pembayaran', [PaymentController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/berhasil/{id}', [PaymentController::class, 'success'])->name('pembayaran.success');
});

Route::get('/keranjang', function () {
    return view('keranjang');
});

Route::get('/kartu', function () {
    return view('kartu');
});

Route::middleware('admin')->group(function () {
    Route::get('/admin-dashboard', function () {
        return view('admin-dashboard');
    })->name('admin-dashboard');

    Route::get('/admin-catalog', [ProductsController::class, 'index'])->name('admin-catalog');
    Route::post('/admin-catalog', [ProductsController::class, 'store'])->name('products.store');
    Route::put('/admin-catalog/{id}', [ProductsController::class, 'update'])->name('products.update');
    Route::delete('/admin-catalog/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');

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
});