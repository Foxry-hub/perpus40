<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // MENAMPILKAN FORM REGISTRASI
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // MEMPROSES DATA REGISTRASI
    public function register(Request $request)
    {
        // 1. Validasi data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Buat user baru dengan role default 'peminjam'
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
            'role' => 'peminjam', // Set role default
        ]);

        // Create empty profile
        $user->profile()->create([
            'is_complete' => false
        ]);

        // 3. Login user secara otomatis
        Auth::login($user);

        // 4. Redirect ke halaman dashboard
        return redirect('/dashboard');
    }

    // MENAMPILKAN FORM LOGIN
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // MEMPROSES DATA LOGIN
    public function login(Request $request)
    {
        // 1. Validasi data
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Coba untuk mengautentikasi user
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Regenerate session untuk keamanan
            return redirect()->intended('dashboard'); // Redirect ke dashboard atau halaman tujuan
        }

        // 3. Jika gagal, kembali ke form login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // MEMPROSES LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // Redirect ke halaman utama
    }
}