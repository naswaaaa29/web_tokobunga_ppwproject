<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Products::orderBy('id_product')->get();
        return view('admin-catalog', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_product'  => 'required|string|max:50',
            'product_price' => 'required|integer|min:0',
            'category'      => 'required|string|max:50',
            'status'        => 'required|in:available,best,low,out',
            'description'   => 'nullable|string',
            'img_product'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $validated;
        $data['id_product']   = $this->generateId();
        $data['is_available'] = $validated['status'] !== 'out';

        if ($request->hasFile('img_product')) {
            $data['img_product'] = $this->uploadImage($request->file('img_product'));
        } else {
            $data['img_product'] = null;
        }

        Products::create($data);

        return redirect()->route('admin-catalog')->with('success', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, string $id)
    {
        $product = Products::findOrFail($id);

        $validated = $request->validate([
            'name_product'  => 'required|string|max:50',
            'product_price' => 'required|integer|min:0',
            'category'      => 'required|string|max:50',
            'status'        => 'required|in:available,best,low,out',
            'description'   => 'nullable|string',
            'img_product'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $validated;
        $data['is_available'] = $validated['status'] !== 'out';

        if ($request->hasFile('img_product')) {
            if ($product->img_product && file_exists(public_path('images/' . $product->img_product))) {
                @unlink(public_path('images/' . $product->img_product));
            }
            $data['img_product'] = $this->uploadImage($request->file('img_product'));
        } else {
            unset($data['img_product']); 
        }

        $product->update($data);

        return redirect()->route('admin-catalog')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $product = Products::findOrFail($id);

        if ($product->img_product && file_exists(public_path('images/' . $product->img_product))) {
            @unlink(public_path('images/' . $product->img_product));
        }

        $product->delete();
        return redirect()->route('admin-catalog')->with('success', 'Produk berhasil dihapus');
    }

    private function generateId(): string
    {
        $last = Products::orderBy('id_product', 'desc')->first();
        if (!$last) return 'PRD001';
        $number = (int) substr($last->id_product, 3);
        return 'PRD' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
    }

    private function uploadImage($file): string
    {
        $filename = 'produk_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $filename);
        return $filename;
    }
}