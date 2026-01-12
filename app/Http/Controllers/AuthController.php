<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan Form Login
    public function showLogin() {
        return view('auth.login');
    }

    // Tampilkan Form Register
    public function showRegister() {
        return view('auth.register');
    }

    // Proses Pendaftaran
    public function register(Request $request) {
        $request->validate([
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:pembeli,penjual'
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan masuk.');
    }

    // Proses Masuk
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // AMBIL DATA USER YANG LOGIN
            $user = Auth::user();

            // LOGIKA PENGALIHAN (REDIRECT) BERDASARKAN ROLE
            if ($user->role === 'penjual') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->role === 'pembeli') {
                return redirect()->intended('/home');
            }

            // Default jika role tidak dikenali
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.']);
    }

    // Proses Keluar (Logout)
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}