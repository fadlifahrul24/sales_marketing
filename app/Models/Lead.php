<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi secara massal (Mass Assignment).
     * Pastikan nama kolom di sini sama persis dengan yang ada di database.
     */
    protected $fillable = [
        // Fitur Lama (Jangan dihapus)
        'client_name',
        'source',
        'phone',
        'status',

        // Fitur Baru: Data Profesional Wajib
        'email',
        'company_name',
        'job_title',
        'budget_range',
        'discovery_source',
        'message_detail',

        // Fitur Baru: Data Gabut Wajib
        'bubur_team',
        'alien_belief',
        'gabut_level',
    ];
}