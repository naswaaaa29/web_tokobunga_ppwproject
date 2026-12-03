<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Products::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_product'  => 'required|string|max:50',
            'description'   => 'nullable|string',
            'product_price' => 'required|integer|min:0',
            'img_product'   => 'nullable|string|max:255',
            'is_available'  => 'required|boolean',
        ]);

        $validated['id_product'] = $this->generateId();
        Products::create($validated);

        return redirect()->route('products.index')
        ->with('success', 'Produk berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $product = Products::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Products::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, string $id)
    {
        $product = Products::findOrFail($id);

        $validated = $request->validate([
            'name_product'  => 'required|string|max:50',
            'description'   => 'nullable|string',
            'product_price' => 'required|integer|min:0',
            'img_product'   => 'nullable|string|max:255',
            'is_available'  => 'required|boolean',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
        ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $product = Products::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
        ->with('success', 'Produk berhasil dihapus');
    }

    private function generateId(): string
    {
        $last = Products::orderBy('id_product', 'desc')->first();
        if (!$last) {
            return 'PRD001';
        }
        $number = (int) substr($last->id_product, 3); 
        return 'PRD' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
    }
}