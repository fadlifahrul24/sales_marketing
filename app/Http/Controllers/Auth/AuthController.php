<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan Halaman Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses Masuk
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cek User ada atau tidak
        $user = User::where('email', $request->email)->first();

        // Logika Approval: Cek is_active
        if ($user && $user->is_active == false) {
            return back()->withErrors([
                'email' => 'Akun Anda menunggu verifikasi Super Admin.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        }

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ])->onlyInput('email');
    }

    // Menampilkan Halaman Registrasi Admin
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses Daftar Admin Baru
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',     // Default pendaftar adalah Admin
            'is_active' => false,  // Wajib nunggu Super Admin approve
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan hubungi Super Admin untuk aktivasi akun.');
    }

    // Keluar Sistem
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}