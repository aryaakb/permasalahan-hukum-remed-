<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\CaseParty;
use App\Models\CaseType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatabaseMaintenanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin');
    }

    public function index()
    {
        $stats = [
            'active_cases' => LegalCase::count(),
            'deleted_cases' => LegalCase::onlyTrashed()->count(),
            'total_parties' => CaseParty::count(),
            'total_users' => User::count(),
            'case_types' => CaseType::count(),
            'deleted_case_types' => CaseType::onlyTrashed()->count(),
            'database_size' => $this->getDatabaseSize(),
        ];

        return view('admin.database-maintenance.index', compact('stats'));
    }

    public function deletedRecords()
    {
        $deletedCases = LegalCase::onlyTrashed()
            ->with(['caseType', 'creator', 'parties'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        $deletedCaseTypes = CaseType::onlyTrashed()
            ->with(['creator', 'updater'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('admin.database-maintenance.deleted-records', compact('deletedCases', 'deletedCaseTypes'));
    }

    public function restore(Request $request, $id)
    {
        $case = LegalCase::onlyTrashed()->findOrFail($id);
        $case->restore();

        return redirect()->back()
            ->with('success', "Sengketa {$case->case_code} berhasil direstore.");
    }

    public function restoreCaseType(Request $request, $id)
    {
        $caseType = CaseType::onlyTrashed()->findOrFail($id);
        $caseType->restore();

        return redirect()->back()
            ->with('success', "Jenis sengketa {$caseType->name} berhasil direstore.");
    }

    public function forceDelete(Request $request, $id)
    {
        if (app()->environment('production')) {
            return redirect()->back()
                ->with('error', 'Force delete tidak diizinkan di production.');
        }

        $case = LegalCase::onlyTrashed()->findOrFail($id);
        $caseCode = $case->case_code;
        
        // Delete related data first
        $case->parties()->forceDelete();
        $case->documents()->forceDelete();
        $case->feedbacks()->forceDelete();
        
        // Force delete the case
        $case->forceDelete();

        return redirect()->back()
            ->with('success', "Sengketa {$caseCode} berhasil dihapus permanen.");
    }

    public function forceDeleteCaseType(Request $request, $id)
    {
        if (app()->environment('production')) {
            return redirect()->back()
                ->with('error', 'Force delete tidak diizinkan di production.');
        }

        $caseType = CaseType::onlyTrashed()->findOrFail($id);
        $name = $caseType->name;
        
        // Check if case type is used by any legal cases (including trashed ones)
        $usedCount = LegalCase::withTrashed()->where('case_type', $caseType->id)->count();
        
        if ($usedCount > 0) {
            return redirect()->back()
                ->with('error', "Jenis sengketa {$name} tidak dapat dihapus permanen karena masih digunakan oleh {$usedCount} sengketa.");
        }
        
        // Force delete the case type
        $caseType->forceDelete();

        return redirect()->back()
            ->with('success', "Jenis sengketa {$name} berhasil dihapus permanen.");
    }

    public function cleanupTestData(Request $request)
    {
        if (app()->environment('production')) {
            return redirect()->back()
                ->with('error', 'Cleanup tidak diizinkan di production.');
        }

        DB::beginTransaction();
        
        try {
            $deletedCount = 0;
            
            // Force delete all trashed cases
            $trashedCases = LegalCase::onlyTrashed()->get();
            foreach ($trashedCases as $case) {
                $case->parties()->forceDelete();
                $case->documents()->forceDelete();
                $case->feedbacks()->forceDelete();
                $case->forceDelete();
                $deletedCount++;
            }

            DB::commit();

            return redirect()->back()
                ->with('success', "Berhasil membersihkan {$deletedCount} data test yang dihapus.");

        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Gagal membersihkan data: ' . $e->getMessage());
        }
    }

    public function optimizeDatabase()
    {
        try {
            // Get all tables
            $tables = DB::select('SHOW TABLES');
            $database = config('database.connections.mysql.database');
            
            foreach ($tables as $table) {
                $tableName = $table->{"Tables_in_{$database}"};
                DB::statement("OPTIMIZE TABLE {$tableName}");
            }

            return redirect()->back()
                ->with('success', 'Database berhasil dioptimasi.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengoptimasi database: ' . $e->getMessage());
        }
    }

    public function resetAutoIncrement()
    {
        if (app()->environment('production')) {
            return redirect()->back()
                ->with('error', 'Reset auto increment tidak diizinkan di production.');
        }

        try {
            $tables = ['legal_cases', 'case_parties', 'case_documents', 'case_feedback'];
            
            foreach ($tables as $table) {
                $maxId = DB::table($table)->max('id') ?? 0;
                $nextId = $maxId + 1;
                DB::statement("ALTER TABLE {$table} AUTO_INCREMENT = {$nextId}");
            }

            return redirect()->back()
                ->with('success', 'Auto increment berhasil direset.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal reset auto increment: ' . $e->getMessage());
        }
    }

    private function getDatabaseSize()
    {
        try {
            $database = config('database.connections.mysql.database');
            $size = DB::selectOne("
                SELECT 
                    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                FROM information_schema.tables 
                WHERE table_schema = ?
            ", [$database]);
            
            return $size->size_mb ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}