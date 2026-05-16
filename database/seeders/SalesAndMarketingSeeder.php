<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Lead;
use Carbon\Carbon;

class SalesAndMarketingSeeder extends Seeder
{
    public function run(): void
    {
        // Data Sales (Transaksi Sukses)
        Sale::create([
            'customer_name' => 'Bang Dom',
            'product_name' => 'Meffa Suite Pro',
            'amount' => 15000000,
            'sale_date' => Carbon::now(),
            'status' => 'success'
        ]);

        Sale::create([
            'customer_name' => 'HIMTI Developer',
            'product_name' => 'Website Company Profile',
            'amount' => 7500000,
            'sale_date' => Carbon::now()->subDays(2),
            'status' => 'success'
        ]);

        // Data Leads (Calon Pelanggan Marketing)
        Lead::create([
            'client_name' => 'Andi Marketing',
            'email' => 'andi@example.com',
            'phone' => '08123456789',
            'source' => 'Instagram Ads',
            'status' => 'new'
        ]);

        Lead::create([
            'client_name' => 'Sari Property',
            'email' => 'sari@gmail.com',
            'phone' => '08571234567',
            'source' => 'WhatsApp Blast',
            'status' => 'new'
        ]);
    }
}