<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes - Pro Sales Panel
|--------------------------------------------------------------------------
| Seluruh fitur Marketing, Sales, dan Dashboard terpusat di sini.
*/

// Halaman Depan (Public Landing Page) dengan Statistik Real-time
Route::get('/', [WelcomeController::class, 'index']);

// Memproses pendaftaran lead otomatis dari form Landing Page (Client Side)
Route::post('/leads/store', [WelcomeController::class, 'store'])->name('leads.store');

// --- SISTEM OTENTIKASI (GUEST) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- AREA TERPROTEKSI (WAJIB LOGIN & SUDAH DI-APPROVE) ---
Route::middleware(['auth', 'active_user'])->group(function () {

    // Fitur Keluar Sistem
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- FITUR MAGIC SEARCH (SPOTLIGHT) ---
    // Ditambahkan untuk mendukung pencarian cepat real-time
    Route::get('/admin/global-search', [DashboardController::class, 'globalSearch'])->name('admin.search');

    // --- BAGIAN SALES (ADMIN) ---
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/sales/create', [DashboardController::class, 'createSale']);
    Route::post('/admin/sales', [DashboardController::class, 'storeSale']);
    Route::put('/admin/sales/{id}', [DashboardController::class, 'updateSale']);
    Route::delete('/admin/sales/{id}', [DashboardController::class, 'destroySale']);

    // --- BAGIAN LAPORAN ---
    Route::get('/admin/laporan', [DashboardController::class, 'salesReport']);

    // --- BAGIAN KLIEN PROSPEK (LEADS CRM) ---
    Route::get('/admin/leads', [DashboardController::class, 'leads']);
    Route::post('/admin/leads', [DashboardController::class, 'storeLead']);
    Route::put('/admin/leads/{id}', [DashboardController::class, 'updateLead']);
    Route::delete('/admin/leads/{id}', [DashboardController::class, 'destroyLead']);
    Route::post('/admin/leads/convert/{id}', [DashboardController::class, 'convertLead']);

    // --- BAGIAN PENGATURAN PANEL ---
    Route::get('/admin/pengaturan', [DashboardController::class, 'settings']);
    Route::put('/admin/pengaturan/update', [DashboardController::class, 'updateSettings'])->name('admin.settings.update');

    // --- KHUSUS SUPER ADMIN (MANAJEMEN AKUN, APPROVAL, & AUDIT TRAIL) ---
    Route::middleware(['can:superadmin-only'])->group(function () {
        Route::get('/admin/users', [DashboardController::class, 'manageUsers'])->name('admin.users');
        Route::post('/admin/users/approve/{id}', [DashboardController::class, 'approveUser'])->name('admin.users.approve');

        // ROUTE BARU: AUDIT TRAIL (LOG AKTIVITAS)
        Route::get('/admin/logs', [DashboardController::class, 'showLogs'])->name('admin.logs');

        // ROUTE BARU: UPLOAD FOTO UNTUK SUPER ADMIN
        Route::post('/admin/superadmin-photos', [DashboardController::class, 'storeSuperadminPhoto'])
            ->name('admin.superadmin-photos.store');
    });
});