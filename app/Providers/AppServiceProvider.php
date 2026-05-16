<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // Import Gate
use App\Models\User; // Import Model User

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /**
         * Mendefinisikan hak akses khusus Super Admin
         * Digunakan untuk proteksi Route dan elemen UI
         */
        Gate::define('superadmin-only', function (User $user) {
            return $user->role === 'superadmin';
        });
    }
}