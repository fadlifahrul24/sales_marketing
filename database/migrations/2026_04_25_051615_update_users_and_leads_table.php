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
        // 1. Membersihkan dan Mengatur Tabel Users (Role & Approval)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('admin')->after('password');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(false)->after('role');
            }
        });

        // 2. Membersihkan dan Mengatur Tabel Leads (Data Identitas & Profiling Formal)
        Schema::table('leads', function (Blueprint $table) {
            // Data Identitas & Bisnis
            if (!Schema::hasColumn('leads', 'email')) {
                $table->string('email')->unique()->nullable()->after('client_name');
            }
            if (!Schema::hasColumn('leads', 'company_name')) {
                $table->string('company_name')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('leads', 'job_title')) {
                $table->string('job_title')->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('leads', 'budget_range')) {
                $table->string('budget_range')->nullable()->after('job_title');
            }
            
            // Kolom Parameter Profiling (Hasil Penyatuan Form)
            if (!Schema::hasColumn('leads', 'bubur_team')) {
                $table->string('bubur_team')->nullable()->after('budget_range');
            }
            if (!Schema::hasColumn('leads', 'alien_belief')) {
                $table->string('alien_belief')->nullable()->after('bubur_team');
            }
            if (!Schema::hasColumn('leads', 'gabut_level')) {
                $table->integer('gabut_level')->nullable()->after('alien_belief');
            }

            // Detail Kebutuhan
            if (!Schema::hasColumn('leads', 'message_detail')) {
                $table->text('message_detail')->nullable()->after('gabut_level');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus kolom yang ditambahkan jika migrasi di-rollback
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'email', 'company_name', 'job_title', 'budget_range', 
                'bubur_team', 'alien_belief', 'gabut_level', 'message_detail'
            ]);
        });
    }
};