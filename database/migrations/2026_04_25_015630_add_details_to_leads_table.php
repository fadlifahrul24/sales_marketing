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
        Schema::table('leads', function (Blueprint $table) {
            // Cek dulu sebelum nambahin kolom email
            if (!Schema::hasColumn('leads', 'email')) {
                $table->string('email')->unique()->after('client_name')->nullable();
            }

            // Tambahkan kolom lainnya (dengan cek satu per satu agar aman)
            if (!Schema::hasColumn('leads', 'company_name')) {
                $table->string('company_name')->after('phone')->nullable();
            }
            if (!Schema::hasColumn('leads', 'job_title')) {
                $table->string('job_title')->after('company_name')->nullable();
            }
            if (!Schema::hasColumn('leads', 'budget_range')) {
                $table->string('budget_range')->after('job_title')->nullable();
            }
            if (!Schema::hasColumn('leads', 'discovery_source')) {
                $table->string('discovery_source')->after('budget_range')->nullable();
            }
            if (!Schema::hasColumn('leads', 'message_detail')) {
                $table->text('message_detail')->after('discovery_source')->nullable();
            }

            // Kolom GABUT
            if (!Schema::hasColumn('leads', 'bubur_team')) {
                $table->string('bubur_team')->after('message_detail')->nullable();
            }
            if (!Schema::hasColumn('leads', 'alien_belief')) {
                $table->string('alien_belief')->after('bubur_team')->nullable();
            }
            if (!Schema::hasColumn('leads', 'gabut_level')) {
                $table->integer('gabut_level')->after('alien_belief')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'email', 'company_name', 'job_title', 'budget_range', 
                'discovery_source', 'message_detail', 'bubur_team', 
                'alien_belief', 'gabut_level'
            ]);
        });
    }
};