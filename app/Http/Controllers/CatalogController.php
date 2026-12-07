<?php
namespace App\Http\Controllers;

use App\Models\Products;

class CatalogController extends Controller
{
    public function index()
    {
        $products = Products::orderBy('name_product')->get();
        return view('katalog', compact('products'));
    }
}