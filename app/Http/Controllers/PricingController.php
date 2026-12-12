<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\InventoryItem;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PricingController extends Controller
{
    // ==========================================
    // MENAMPILKAN DATA PRICING
    // ==========================================
    public function index()
    {
        // Bouquet diambil dari products.
        // Produk dengan kategori wrapper tidak diambil dari sini.
        $products = Products::where(function ($query) {
            $query->whereNull('category')
                ->orWhere('category', '!=', 'wrapper');
        })->orderBy('name_product')->get();

        // Flower dan Wrapper diambil dari inventory_items.
        $inventoryItems = InventoryItem::all()
            ->filter(function ($item) {
                return in_array(
                    strtolower($item->category),
                    ['flower', 'wrapper']
                );
            })
            ->sortBy('name')
            ->values();

        // Mengambil promo yang masih aktif berdasarkan tanggal.
        $promotions = Promotion::with('promotionItems')
            ->whereDate('end_date', '>=', now()->toDateString())
            ->orderByDesc('created_at')
            ->get();

        // Mengumpulkan diskon promo berdasarkan ID dan tipe item.
        $promoDiscounts = [];

        foreach ($promotions as $promotion) {
            foreach ($promotion->promotionItems as $promoItem) {
                $key = $promoItem->item_type . ':' . $promoItem->item_id;

                $promoDiscounts[$key] = max(
                    $promoDiscounts[$key] ?? 0,
                    (int) $promotion->discount_percent
                );
            }
        }

        $pricingItems = collect();

        // Data Bouquet dari products.
        foreach ($products as $product) {
            $pricingItems->push([
                'id' => $product->id_product,
                'type' => 'product',
                'name' => $product->name_product,
                'category' => 'Bouquet',
                'cost' => $product->cost_price,
                'price' => $product->product_price,
                'discount' => $product->discount_percent,
            ]);
        }

        // Data Flower dan Wrapper dari inventory_items.
        foreach ($inventoryItems as $item) {
            $category = ucfirst(strtolower($item->category));

            $pricingItems->push([
                'id' => (string) $item->id,
                'type' => 'inventory_item',
                'name' => $item->name,
                'category' => $category,
                'cost' => $item->cost_price,
                'price' => $item->selling_price,
                'discount' => $item->discount_percent,
            ]);
        }

        // Menghitung harga setelah promo.
        $pricingItems = $pricingItems->map(function ($item) use ($promoDiscounts) {
            $key = $item['type'] . ':' . $item['id'];

            $promoDiscount = $promoDiscounts[$key] ?? 0;

            $finalPrice = round(
                $item['price'] * (1 - $promoDiscount / 100)
            );

            $finalMargin = $finalPrice > 0
                ? round(
                    (($finalPrice - $item['cost']) / $finalPrice) * 100
                )
                : 0;

            $item['promo_discount'] = $promoDiscount;
            $item['final_price'] = $finalPrice;
            $item['final_margin'] = $finalMargin;

            return $item;
        });

        return view('admin-pricing', compact(
            'pricingItems',
            'promotions'
        ));
    }


    // ==========================================
    // EDIT HARGA SATUAN
    // ==========================================
    public function updatePrice(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|string|max:10',
            'item_type' => 'required|in:product,inventory_item',
            'cost_price' => 'required|integer|min:0',
            'selling_price' => 'required|integer|min:0',
            'discount_percent' => 'required|integer|min:0|max:90',
        ]);

        if ($validated['item_type'] === 'product') {

            // Update Bouquet di products.
            $item = Products::where(
                'id_product',
                $validated['item_id']
            )->firstOrFail();

            $item->cost_price = $validated['cost_price'];
            $item->product_price = $validated['selling_price'];
            $item->discount_percent = $validated['discount_percent'];

        } else {

            // Update Flower atau Wrapper di inventory_items.
            $item = InventoryItem::findOrFail($validated['item_id']);

            if (!in_array(strtolower($item->category), ['flower', 'wrapper'])) {
                abort(422, 'Kategori item tidak sesuai.');
            }

            $item->cost_price = $validated['cost_price'];
            $item->selling_price = $validated['selling_price'];
            $item->discount_percent = $validated['discount_percent'];
        }

        $item->save();

        return redirect()
            ->route('admin-pricing')
            ->with('success', 'Harga produk berhasil diperbarui!');
    }


    // ==========================================
    // ATUR HARGA MASSAL
    // ==========================================
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:all,Bouquet,Flower,Wrapper',
            'percent' => 'required|numeric|min:-90|max:300|not_in:0',
        ]);

        $category = $validated['category'];
        $percent = $validated['percent'];

        DB::transaction(function () use ($category, $percent) {

            // Perhitungan harga dengan pembulatan Rp1.000.
            $adjustPrice = function ($price) use ($percent) {
                return max(
                    1000,
                    round(
                        ($price * (1 + $percent / 100)) / 1000
                    ) * 1000
                );
            };

            // Update semua Bouquet dari products.
            if (in_array($category, ['all', 'Bouquet'])) {
                $products = Products::where(function ($query) {
                    $query->whereNull('category')
                        ->orWhere('category', '!=', 'wrapper');
                })->get();

                foreach ($products as $product) {
                    $product->product_price = $adjustPrice(
                        $product->product_price
                    );

                    $product->save();
                }
            }

            // Update Flower dan/atau Wrapper dari inventory_items.
            if (in_array($category, ['all', 'Flower', 'Wrapper'])) {

                $items = InventoryItem::all()->filter(function ($item) use ($category) {
                    $itemCategory = strtolower($item->category);

                    if ($category === 'all') {
                        return in_array($itemCategory, ['flower', 'wrapper']);
                    }

                    return $itemCategory === strtolower($category);
                });

                foreach ($items as $item) {
                    $item->selling_price = $adjustPrice(
                        $item->selling_price
                    );

                    $item->save();
                }
            }
        });

        return redirect()
            ->route('admin-pricing')
            ->with('success', 'Harga massal berhasil diperbarui!');
    }


    // ==========================================
    // TAMBAH DAN EDIT PROMO
    // ==========================================
    public function savePromotion(Request $request)
    {
        $validated = $request->validate([
            'promo_id' => 'nullable|integer|exists:promotions,id',
            'name' => 'required|string|max:100',
            'discount_percent' => 'required|integer|min:1|max:90',
            'end_date' => 'required|date|after_or_equal:today',
            'items' => 'required|array|min:1',
            'items.*' => 'required|string',
        ]);

        DB::transaction(function () use ($validated) {

            // Membuat promo baru atau mengedit promo lama.
            if (!empty($validated['promo_id'])) {
                $promotion = Promotion::findOrFail(
                    $validated['promo_id']
                );
            } else {
                $promotion = new Promotion();
            }

            $promotion->name = $validated['name'];
            $promotion->discount_percent = $validated['discount_percent'];
            $promotion->end_date = $validated['end_date'];
            $promotion->save();

            // Menghapus relasi produk lama jika promo diedit.
            $promotion->promotionItems()->delete();

            $savedItems = [];

            foreach ($validated['items'] as $selectedItem) {

                $parts = explode(':', $selectedItem, 2);

                if (count($parts) !== 2) {
                    throw ValidationException::withMessages([
                        'items' => 'Format pilihan produk tidak valid.',
                    ]);
                }

                [$type, $id] = $parts;

                if (isset($savedItems[$selectedItem])) {
                    continue;
                }

                // Validasi sumber produk.
                if ($type === 'product') {

                    $exists = Products::where('id_product', $id)
                        ->where(function ($query) {
                            $query->whereNull('category')
                                ->orWhere('category', '!=', 'wrapper');
                        })
                        ->exists();

                } elseif ($type === 'inventory_item') {

                    $item = InventoryItem::find($id);

                    $exists = $item && in_array(
                        strtolower($item->category),
                        ['flower', 'wrapper']
                    );

                } else {
                    $exists = false;
                }

                if (!$exists) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk yang dipilih tidak ditemukan.',
                    ]);
                }

                $promotion->promotionItems()->create([
                    'item_type' => $type,
                    'item_id' => $id,
                ]);

                $savedItems[$selectedItem] = true;
            }
        });

        return redirect()
            ->route('admin-pricing')
            ->with('success', 'Promo berhasil disimpan!');
    }


    // ==========================================
    // HAPUS PROMO
    // ==========================================
    public function deletePromotion($id)
    {
        $promotion = Promotion::findOrFail($id);

        $promotion->delete();

        return redirect()
            ->route('admin-pricing')
            ->with('success', 'Promo berhasil dihapus!');
    }
}
