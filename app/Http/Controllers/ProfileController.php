<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;

class ProfileController extends Controller
{
    public function index()
    {
        $uid = Auth::id();
        $orders = Orders::with('details.product')->where('id_user', $uid)->orderByDesc('order_date')->get();
        $addresses = Address::where('id_user', $uid)->orderByDesc('is_primary')->get();
        return view('profile', compact('orders', 'addresses'));
    }

    public function updateBiodata(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'birth_date' => 'nullable|date',
            'gender'     => 'nullable|in:Pria,Wanita',
            'no_phone'   => 'nullable|string|max:20',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $user->birth_date = $validated['birth_date'] ?? null;
        $user->gender     = $validated['gender'] ?? null;
        $user->no_phone   = $validated['no_phone'] ?? null;

        if ($request->hasFile('photo')) {
            if ($user->photo && file_exists(public_path('images/' . $user->photo))) {
                @unlink(public_path('images/' . $user->photo));
            }
            $file = $request->file('photo');
            $filename = 'profil_' . $user->id_user . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $user->photo = $filename;
        }

        $user->save();

        return back()->with('success', 'Biodata berhasil disimpan.');
    }
}