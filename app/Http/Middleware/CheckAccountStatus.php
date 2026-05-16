<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login
        if (Auth::check()) {
            // Cek apakah status user TIDAK aktif (is_active == false)
            if (!Auth::user()->is_active) {
                // Paksa logout agar tidak bisa mengakses area admin
                Auth::logout();

                // Bersihkan session
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Lempar balik ke halaman login dengan pesan error
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda sedang dalam tahap verifikasi oleh Super Admin. Harap tunggu persetujuan.'
                ]);
            }
        }

        return $next($request);
    }
}