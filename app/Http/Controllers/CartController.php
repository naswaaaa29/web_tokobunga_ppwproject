<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;

class CartController extends Controller
{
    public function index()
    {
        $uid = Auth::id();
        $cart = Cart::where('id_user', $uid)->get();
        $subtotal = $cart->sum(fn($i) => $i->price * $i->qty);
        $addresses = Address::where('id_user', $uid)->orderByDesc('is_primary')->get();
        return view('keranjang', compact('cart', 'subtotal', 'addresses'));
    }

    public function add(Request $request, string $id_product)
    {
        $product = Products::findOrFail($id_product);
        $qty = max(1, (int) $request->input('qty', 1));
        $uid = Auth::id();

        $item = Cart::where('id_user', $uid)
            ->where('item_type', 'catalog')
            ->where('id_product', $id_product)->first();

        if ($item) {
            $item->qty += $qty;
            $item->save();
        } else {
            Cart::create([
                'id_user' => $uid, 'item_type' => 'catalog', 'id_product' => $product->id_product,
                'name' => $product->name_product, 'price' => $product->product_price,
                'img' => $product->img_product, 'qty' => $qty,
            ]);
        }

        return response()->json(['ok' => true, 'count' => Cart::where('id_user', $uid)->count()]);
    }

    public function addCustom(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);
        $uid = Auth::id();

        Cart::create([
            'id_user' => $uid, 'item_type' => 'custom', 'id_product' => null,
            'name' => $validated['name'], 'price' => $validated['price'],
            'img' => null, 'qty' => 1, 'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json(['ok' => true, 'count' => Cart::where('id_user', $uid)->count()]);
    }

    public function checkout(Request $request)
    {
        $cartIds = $request->input('cart_id', []);
        $qtys    = $request->input('qty', []);
        $uid = Auth::id();

        foreach ($cartIds as $i => $cid) {
            $item = Cart::where('id_user', $uid)->where('id', $cid)->first();
            if (!$item) continue;
            $item->qty = max(1, (int) ($qtys[$i] ?? 1));
            $item->save();
        }
        Cart::where('id_user', $uid)->whereNotIn('id', $cartIds ?: ['0'])->delete();

        return redirect()->route('pembayaran');
    }

    public function remove(string $id)
    {
        $uid = Auth::id();
        Cart::where('id_user', $uid)->where('id', $id)->delete();

        return response()->json(['ok' => true, 'count' => Cart::where('id_user', $uid)->count()]);
    }

}