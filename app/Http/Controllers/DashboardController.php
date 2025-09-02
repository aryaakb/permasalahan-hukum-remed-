<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        $user = auth()->user();
        
        // Base query - semua user bisa lihat kasus hukum (bukan perikatan)
        $baseQuery = LegalCase::whereHas('caseType', function ($q) {
            $q->where('category', 'hukum');
        });

        // Hitung statistik dengan query terpisah untuk menghindari conflict
        $totalKasus = (clone $baseQuery)->count(); // Total legal cases only
        $kasusAktif = (clone $baseQuery)->where('status', 'sedang_diproses')->count();
        $kasusSelesai = (clone $baseQuery)->where('status', 'selesai')->count();
        
        // Hitung statistik perikatan terpisah
        $totalPerikatan = LegalCase::whereHas('caseType', function ($q) {
            $q->where('category', 'perikatan');
        })->count();
        
        // Total semua kasus untuk perhitungan persentase status
        $totalSemuaKasus = LegalCase::count();
        

        // Kasus terbaru - tampilkan semua kasus (hukum + perikatan)
        $recentCases = LegalCase::with(['assignedUser', 'creator', 'caseType'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Statistik status dengan query sederhana - tampilkan semua kasus (hukum + perikatan)
        $statusStats = [];
        foreach (['belum_diproses', 'sedang_diproses', 'selesai'] as $status) {
            $statusStats[$status] = LegalCase::where('status', $status)->count();
        }

        // Statistik jenis sengketa - ambil dari database untuk semua kategori (hukum + perikatan)
        $caseTypeStats = [];
        $allCaseTypes = \App\Models\CaseType::where('is_active', true)
            ->orderBy('category', 'asc') // hukum first, then perikatan
            ->orderBy('sort_order', 'asc')
            ->get();
            
        foreach ($allCaseTypes as $caseType) {
            $count = LegalCase::whereHas('caseType', function ($q) use ($caseType) {
                $q->where('id', $caseType->id);
            })->count();
            
            // Add category prefix to distinguish case types
            $categoryPrefix = $caseType->category === 'perikatan' ? '📄 ' : '⚖️ ';
            $caseTypeStats[$categoryPrefix . $caseType->name] = $count;
        }

        // Statistik prioritas
        $priorityStats = [];
        foreach (['rendah', 'sedang', 'tinggi', 'kritis'] as $priority) {
            $priorityStats[$priority] = (clone $baseQuery)->where('priority', $priority)->count();
        }

        $data = [
            'user' => $user,
            'totalKasus' => $totalKasus,
            'kasusAktif' => $kasusAktif,
            'kasusSelesai' => $kasusSelesai,
            'totalPerikatan' => $totalPerikatan,
            'totalSemuaKasus' => $totalSemuaKasus,
            'recentCases' => $recentCases,
            'statusStats' => $statusStats,
            'caseTypeStats' => $caseTypeStats,
            'priorityStats' => $priorityStats
        ];

        return view('dashboard', $data);
    }
}
