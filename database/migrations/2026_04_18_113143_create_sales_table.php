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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            // Tambahan kolom untuk sistem Sales & Marketing
            $table->string('customer_name');
            $table->string('product_name');
            $table->decimal('amount', 15, 2); // Nominal transaksi
            $table->date('sale_date');
            $table->string('status')->default('success'); // misal: success, pending, cancel
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};