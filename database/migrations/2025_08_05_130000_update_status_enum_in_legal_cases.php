<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First change column to VARCHAR to allow longer values
        DB::statement("ALTER TABLE legal_cases MODIFY COLUMN status VARCHAR(20) DEFAULT 'belum_diproses'");
        
        // Then update existing data
        DB::statement("UPDATE legal_cases SET status = 'belum_diproses' WHERE status = 'aktif'");
        DB::statement("UPDATE legal_cases SET status = 'selesai' WHERE status = 'ditutup'");
        DB::statement("UPDATE legal_cases SET status = 'belum_diproses' WHERE status = 'ditangguhkan'");
        DB::statement("UPDATE legal_cases SET status = 'belum_diproses' WHERE status = 'menunggu_dokumen'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to old enum
        DB::statement("ALTER TABLE legal_cases MODIFY COLUMN status ENUM('aktif', 'ditutup', 'ditangguhkan', 'menunggu_dokumen') DEFAULT 'aktif'");
    }
};