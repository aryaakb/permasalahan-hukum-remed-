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
        // Simply change case_type from enum to string without foreign key for now
        DB::statement("ALTER TABLE legal_cases MODIFY COLUMN case_type VARCHAR(20)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to enum
        DB::statement("ALTER TABLE legal_cases MODIFY COLUMN case_type ENUM('PIDANA', 'LELANG', 'AYDA', 'LAINNYA')");
    }
};
