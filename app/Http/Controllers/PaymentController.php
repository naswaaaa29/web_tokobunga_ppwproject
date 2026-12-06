<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\order_details;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        return view('pembayaran');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'metode_pembayaran'  => 'required|string|max:50',
            'total_price'        => 'required|integer|min:0',
            'order_type'         => 'nullable|string|max:50',
            'fulfillment_method' => 'nullable|string|max:50',
        ]);

        $user = Auth::user();

        $order = Orders::create([
            'id_order'           => $this->generateOrderId(),
            'id_user'            => $user->id_user,
            'order_type'         => $validated['order_type'] ?? 'catalog',
            'fulfillment_method' => $validated['fulfillment_method'] ?? 'delivery',
            'delivery_address'   => $user->address,
            'status'             => 'diterima',
            'payment_status'     => 'paid',
            'payment_method'     => $validated['metode_pembayaran'],
            'total_price'        => $validated['total_price'],
            'order_date'         => now(),
        ]);

        $products = Products::where('is_available', true)->take(2)->get();
        foreach ($products as $p) {
            order_details::create([
                'id_detail'  => $this->generateDetailId(),
                'id_order'   => $order->id_order,
                'id_product' => $p->id_product,
                'id_custom'  => null,
                'item_qty'   => 1,
                'item_price' => $p->product_price,
            ]);
        }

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