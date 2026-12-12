<?php

namespace App\Http\Controllers;

use App\Models\Products;

class CatalogController extends Controller
{
    // Halaman Beranda
    public function home()
    {
        $featuredProducts = Products::withCount('orderDetails')
            ->orderByDesc('order_details_count')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('beranda', compact('featuredProducts'));
    }

    // Halaman Katalog
    public function index()
    {
        // Mengambil semua produk Bouquet dari database.
        // Wrapper tidak ditampilkan sebagai produk katalog user.
        $products = Products::where(function ($query) {
            $query->whereNull('category')
                ->orWhere('category', '!=', 'wrapper');
        })
        ->orderByDesc('created_at')
        ->get();

        return view('katalog', compact('products'));
    }
}