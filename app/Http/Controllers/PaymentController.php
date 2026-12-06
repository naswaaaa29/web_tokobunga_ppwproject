<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\order_details;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class PaymentController extends Controller
{
    public function index()
    {
        $cart = Cart::where('id_user', Auth::id())->get();
        if ($cart->isEmpty()) return redirect('/keranjang')->with('success', 'Keranjang masih kosong.');
        $subtotal = $cart->sum(fn($i) => $i->price * $i->qty);
        return view('pembayaran', compact('cart', 'subtotal'));
    }

    public function store(Request $request)
    {
        $uid = Auth::id();
        $cart = Cart::where('id_user', $uid)->get();
        if ($cart->isEmpty()) return redirect('/keranjang')->with('success', 'Keranjang kosong.');

        $validated = $request->validate([
            'metode_pembayaran' => 'required|string|max:50',
        ]);

        $user = Auth::user();
        $subtotal = $cart->sum(fn($i) => $i->price * $i->qty);
        $hasCustom = $cart->contains(fn($i) => $i->item_type === 'custom');

        $order = Orders::create([
            'id_order'           => $this->generateOrderId(),
            'id_user'            => $user->id_user,
            'order_type'         => $hasCustom ? 'custom' : 'catalog',
            'fulfillment_method' => 'delivery',
            'delivery_address'   => $user->address,
            'status'             => 'diterima',
            'payment_status'     => 'paid',
            'payment_method'     => $validated['metode_pembayaran'],
            'total_price'        => $subtotal,
            'order_date'         => now(),
        ]);

        foreach ($cart as $item) {
            order_details::create([
                'id_detail'    => $this->generateDetailId(),
                'id_order'     => $order->id_order,
                'id_product'   => $item->item_type === 'catalog' ? $item->id_product : null,
                'id_custom'    => null,
                'item_qty'     => $item->qty,
                'item_price'   => $item->price,
                'custom_notes' => $item->item_type === 'custom' ? $item->notes : null,
            ]);
        }

        Cart::where('id_user', $uid)->delete(); // kosongkan keranjang
        return redirect()->route('pembayaran.success', $order->id_order);
    }
    
    public function success(string $id)
    {
        $order = Orders::with('details.product')->findOrFail($id);

        if ($order->id_user !== Auth::user()->id_user) {
            abort(403);
        }

        return view('pembayaran-berhasil', compact('order'));
    }

    private function generateOrderId(): string
    {
        $last = Orders::orderBy('id_order', 'desc')->first();
        if (!$last) return 'ORD001';
        $n = (int) substr($last->id_order, 3);
        return 'ORD' . str_pad($n + 1, 3, '0', STR_PAD_LEFT);
    }

    private function generateDetailId(): string
    {
        $last = order_details::orderBy('id_detail', 'desc')->first();
        if (!$last) return 'DTL001';
        $n = (int) substr($last->id_detail, 3);
        return 'DTL' . str_pad($n + 1, 3, '0', STR_PAD_LEFT);
    }
}