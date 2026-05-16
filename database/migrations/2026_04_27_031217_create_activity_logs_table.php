<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel users (siapa pelakunya)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            // Kolom untuk judul aksi (Contoh: Menghapus Transaksi)
            $table->string('action'); 
            
            // Kolom untuk detail teks (Contoh: Menghapus data Budi senilai 10jt)
            $table->text('description'); 
            
            // Kolom untuk mencatat alamat IP pelaku
            $table->string('ip_address')->nullable(); 
            
            $table->timestamps(); // Mencatat waktu kejadian (created_at)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};