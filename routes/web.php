<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    return view('beranda');
});

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/custom-buket', function () {
    return view('custom-buket');
})->name('custom-buket');