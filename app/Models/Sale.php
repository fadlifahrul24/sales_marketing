<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     * Ini harus mencakup semua kolom yang kita gunakan di Controller dan Modal.
     */
    protected $fillable = [
        'customer_name', 
        'product_name', 
        'amount', 
        'sale_date', 
        'status'
    ];

    /**
     * Opsional: Memastikan sale_date diperlakukan sebagai objek tanggal (Carbon)
     */
    protected $casts = [
        'sale_date' => 'date',
    ];
}