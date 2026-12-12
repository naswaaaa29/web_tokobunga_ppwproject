<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        // Mengambil data produk buket
        $products = Products::all();

        // Mengambil data bahan baku
        $inventoryItems = InventoryItem::all();

        // Menggabungkan produk dan bahan baku
        $stockItems = collect();

        foreach ($products as $product) {
            $stockItems->push([
                'id' => $product->id_product,
                'type' => 'product',
                'name' => $product->name_product,
                'category' => 'Bouquet',
                'stock' => $product->stock,
                'min_stock' => $product->min_stock,
                'unit' => 'Produk',
            ]);
        }

        foreach ($inventoryItems as $item) {
            $stockItems->push([
                'id' => $item->id,
                'type' => 'material',
                'name' => $item->name,
                'category' => $item->category,
                'stock' => $item->stock,
                'min_stock' => $item->min_stock,
                'unit' => $item->unit,
            ]);
        }

        // Menghitung ringkasan stok
        $totalStock = $stockItems->count();

        $lowStock = $stockItems->filter(function ($item) {
            return $item['stock'] > 0
                && $item['stock'] <= $item['min_stock'];
        })->count();

        $emptyStock = $stockItems->filter(function ($item) {
            return $item['stock'] == 0;
        })->count();

        $restockStock = $lowStock + $emptyStock;

        $stockSummary = [
            ['id' => 'summaryTotal', 'label' => 'Total produk', 'value' => $totalStock],
            ['id' => 'summaryLow', 'label' => 'Stok rendah', 'value' => $lowStock],
            ['id' => 'summaryEmpty', 'label' => 'Stok habis', 'value' => $emptyStock],
            ['id' => 'summaryRestock', 'label' => 'Perlu restock', 'value' => $restockStock],
        ];

        return view('admin-inventory', compact(
            'stockItems',
            'stockSummary',
            'products',
            'inventoryItems'
        ));
    }
   public function addStock(Request $request)
        {
            $validated = $request->validate([
                'category' => 'required|in:Bouquet,Flower,Wrapper',
                'stock' => 'required|integer|min:0',
                'min_stock' => 'required|integer|min:0',
            ]);

            if ($validated['category'] === 'Bouquet') {

                // Mengambil produk berdasarkan ID dari searchable dropdown
                $request->validate([
                    'product_id' => 'required|exists:products,id_product',
                ]);

                $item = Products::where(
                    'id_product',
                    $request->product_id
                )->firstOrFail();

                $item->stock = $validated['stock'];
                $item->min_stock = $validated['min_stock'];
                $item->save();

            } else {

                // Menambahkan Flower atau Wrapper baru
                $request->validate([
                    'name' => 'required|string|max:100',
                ]);

                InventoryItem::create([
                    'name' => $request->name,
                    'category' => $validated['category'],
                    'stock' => $validated['stock'],
                    'min_stock' => $validated['min_stock'],
                    'unit' => 'pcs',
                ]);
            }

            return redirect()
                ->route('admin-inventory')
                ->with('success', 'Stok berhasil disimpan!');
        }
    public function restock(Request $request)
        {
            $request->validate([
                'id' => 'required',
                'type' => 'required|in:product,material',
                'quantity' => 'required|integer|min:1',
            ]);

            if ($request->type === 'product') {
                $item = Products::where('id_product', $request->id)->firstOrFail();
            } else {
                $item = InventoryItem::findOrFail($request->id);
            }

            $item->stock += $request->quantity;
            $item->save();

            return redirect()
                ->route('admin-inventory')
                ->with('success', 'Stok berhasil ditambahkan!');
        }
}
