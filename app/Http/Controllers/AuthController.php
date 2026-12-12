<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('daftar'); 
    }

    public function showLogin()
    {
        return view('login');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:50',
            'email'    => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6',
            'terms'    => 'accepted',
        ]);

        $user = Users::create([
            'id_user'  => $this->generateId(),
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'customer',
        ]);

        Auth::login($user); 
        return redirect('/beranda')->with('success', 'Pendaftaran berhasil!');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'florist') {
                return redirect('/admin-dashboard');
            }
            return redirect('/beranda');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/beranda');   
    }

    private function generateId(): string
    {
        $last = Users::orderBy('id_user', 'desc')->first();
        if (!$last) return 'USR001';
        $number = (int) substr($last->id_user, 3);
        return 'USR' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
    }
}