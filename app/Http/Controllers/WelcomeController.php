<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class WelcomeController extends Controller
{
    /**
     * Menampilkan halaman Landing Page dengan data statistik real-time.
     * Fokus pada performa Marketing & Sales.
     */
    public function index(): View
    {
        // 1. Menghitung total pendapatan dari semua transaksi sukses
        $totalSales = Sale::where('status', 'success')->sum('amount');

        // 2. Menghitung total volume transaksi yang terjadi
        $totalTransactions = Sale::count();

        // 3. Menghitung total klien prospek (leads) yang terdaftar
        $totalLeads = Lead::count();

        // Mengirimkan data ke view welcome.blade.php
        return view('welcome', compact(
            'totalSales', 
            'totalTransactions', 
            'totalLeads'
        ));
    }

    /**
     * Menangani pendaftaran Prospek (Leads) otomatis dari User.
     * Meliputi validasi data profesional dan data kualifikasi gabut.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. VALIDASI KETAT (WAJIB DIISI)
        $validated = $request->validate([
            // Data Profesional
            'client_name'      => 'required|string|min:3|max:255',
            'email'            => 'required|email|unique:leads,email',
            'phone'            => 'required|numeric|digits_between:10,15',
            'company_name'     => 'required|string|max:255',
            'job_title'        => 'required|string',
            'budget_range'     => 'required|string',
            'discovery_source' => 'required|string',
            'message_detail'   => 'required|string|min:20',

            // Data Gabut (Tetap Wajib!)
            'bubur_team'       => 'required|string',
            'alien_belief'     => 'required|string',
            'gabut_level'      => 'required|numeric|min:1|max:10',
        ], [
            // Pesan Error Custom
            'required'           => 'Kolom :attribute wajib diisi, tidak boleh kosong.',
            'email.unique'       => 'Email ini sudah pernah terdaftar di sistem kami.',
            'message_detail.min' => 'Mohon berikan detail minimal 20 karakter agar admin faham.',
            'gabut_level.required' => 'Kejujuran adalah kunci, seberapa gabut Anda saat ini?',
        ]);

        // 2. SIMPAN KE DATABASE
        // Menambahkan status 'New' dan source 'Landing Page' secara otomatis
        Lead::create(array_merge($validated, [
            'status' => 'New',
            'source' => 'Landing Page',
        ]));

        // 3. KEMBALI DENGAN NOTIFIKASI SUKSES
        return redirect()->back()->with('success', 'Data Anda berhasil dikirim! Tim Admin akan segera mereview profil dan tim bubur Anda.');
    }
}