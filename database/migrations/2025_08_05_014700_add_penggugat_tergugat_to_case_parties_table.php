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
        // Drop existing enum constraint and add new one with penggugat and tergugat
        DB::statement("ALTER TABLE case_parties MODIFY COLUMN party_type ENUM('penggugat', 'tergugat', 'debitor', 'penjamin', 'saksi', 'ahli_waris', 'kuasa_hukum', 'pihak_ketiga', 'lainnya') DEFAULT 'debitor'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE case_parties MODIFY COLUMN party_type ENUM('debitor', 'penjamin', 'saksi', 'ahli_waris', 'kuasa_hukum', 'pihak_ketiga', 'lainnya') DEFAULT 'debitor'");
    }
};
