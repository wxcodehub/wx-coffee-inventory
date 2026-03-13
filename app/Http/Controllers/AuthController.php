<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Menampilkan halaman login
    public function showLoginForm()
    {
        // Jika user sudah login, arahkan langsung ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view('login');
    }

    // 2. Memproses data dari form login
    public function login(Request $request)
    {
        // Validasi inputan form (tidak boleh kosong)
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Coba cocokkan username dan password ke tabel users di database
        $credentials = $request->only('username', 'password');
        $remember = $request->has('remember'); // Mengecek apakah centang "Remember Me" dicentang

        if (Auth::attempt($credentials, $remember)) {
            // Jika cocok, buat sesi login dan arahkan ke dashboard
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'Selamat datang di Sistem Inventaris WX Coffee!');
        }

        // Jika salah, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    // 3. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
