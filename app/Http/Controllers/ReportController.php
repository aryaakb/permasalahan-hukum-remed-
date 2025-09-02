<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LegalCase;
use App\Models\CaseType;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function exportLegalCasesPdf(Request $request)
    {
        $query = LegalCase::with(['caseType', 'creator', 'statusLogs.user', 'parties', 'documents'])
            ->whereHas('caseType', function ($q) {
                $q->whereNotIn('code', ['MOU', 'KONTRAK']);
            });

        // Apply filters - fix case_type filtering
        if ($request->filled('case_type')) {
            if ($request->case_type !== 'SEMUA' && $request->case_type !== '') {
                $query->whereHas('caseType', function ($q) use ($request) {
                    $q->where('code', $request->case_type);
                });
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('case_code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by Month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // Filter by Year
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $cases = $query->orderBy('created_at', 'desc')->get();
        
        $categoryName = 'Semua Kategori';
        if ($request->filled('case_type') && $request->case_type !== 'SEMUA') {
            $caseType = CaseType::where('code', $request->case_type)->first();
            $categoryName = $caseType ? $caseType->name : $request->case_type;
        }
        
        // Debug log
        \Log::info('Legal Cases PDF Export:', [
            'case_type' => $request->case_type,
            'categoryName' => $categoryName,
            'all_params' => $request->all()
        ]);

        $data = [
            'cases' => $cases,
            'categoryName' => $categoryName,
            'dateFrom' => $request->date_from,
            'dateTo' => $request->date_to,
            'status' => $request->status,
            'month' => $request->month,
            'year' => $request->year,
            'generatedAt' => Carbon::now()->format('d/m/Y H:i:s'),
            'generatedBy' => auth()->user()->name
        ];

        $pdf = Pdf::loadView('reports.legal-cases-pdf', $data);
        $filename = 'Laporan_Kasus_Hukum_' . str_replace(' ', '_', $categoryName) . '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function exportPerikatanPdf(Request $request)
    {
        // First debug - log all request data
        \Log::info('=== PERIKATAN PDF EXPORT START ===');
        \Log::info('Request method: ' . $request->method());
        \Log::info('Request URL: ' . $request->fullUrl());
        \Log::info('All request data:', $request->all());
        \Log::info('case_type value: ' . $request->input('case_type', 'NOT_SET'));
        \Log::info('case_type filled: ' . ($request->filled('case_type') ? 'YES' : 'NO'));
        
        $query = LegalCase::with(['caseType', 'creator', 'statusLogs.user', 'parties', 'documents'])
            ->whereHas('caseType', function ($q) {
                $q->whereIn('code', ['MOU', 'KONTRAK']);
            });

        // Apply filters - fix case_type filtering for perikatan
        if ($request->filled('case_type')) {
            if ($request->case_type !== 'SEMUA' && $request->case_type !== '') {
                $query->whereHas('caseType', function ($q) use ($request) {
                    $q->where('code', $request->case_type);
                });
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('case_code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by Month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // Filter by Year
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $cases = $query->orderBy('created_at', 'desc')->get();
        
        
        // Fix categoryName logic for perikatan
        $categoryName = 'Semua Perikatan (MOU & Kontrak)';
        if ($request->filled('case_type') && $request->case_type !== 'SEMUA' && $request->case_type !== '') {
            $caseType = CaseType::where('code', $request->case_type)->first();
            $categoryName = $caseType ? $caseType->name : $request->case_type;
        }
        
        // Debug log
        \Log::info('Perikatan PDF Export:', [
            'case_type' => $request->case_type,
            'case_type_filled' => $request->filled('case_type'),
            'categoryName' => $categoryName,
            'cases_count' => $cases->count(),
            'all_params' => $request->all()
        ]);

        $data = [
            'cases' => $cases,
            'categoryName' => $categoryName,
            'dateFrom' => $request->date_from,
            'dateTo' => $request->date_to,
            'status' => $request->status,
            'month' => $request->month,
            'year' => $request->year,
            'generatedAt' => Carbon::now()->format('d/m/Y H:i:s'),
            'generatedBy' => auth()->user()->name
        ];

        $pdf = Pdf::loadView('reports.perikatan-pdf', $data);
        $filename = 'Laporan_Perikatan_' . str_replace(' ', '_', $categoryName) . '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function exportSingleLegalCasePdf(LegalCase $legalCase)
    {
        // Redirect MOU and KONTRAK cases to perikatan export
        if ($legalCase->caseType && in_array($legalCase->caseType->code, ['MOU', 'KONTRAK'])) {
            return $this->exportSinglePerikatanPdf($legalCase);
        }

        $legalCase->load(['caseType', 'creator', 'statusLogs.user', 'parties', 'documents.uploader', 'feedbacks.user']);

        $data = [
            'case' => $legalCase,
            'generatedAt' => Carbon::now()->format('d/m/Y H:i:s'),
            'generatedBy' => auth()->user()->name
        ];

        $pdf = Pdf::loadView('reports.single-legal-case-pdf', $data);
        $filename = 'Kasus_' . $legalCase->case_code . '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function exportSinglePerikatanPdf(LegalCase $legalCase)
    {
        // Only allow MOU and KONTRAK cases
        if (!$legalCase->caseType || !in_array($legalCase->caseType->code, ['MOU', 'KONTRAK'])) {
            abort(404, 'Kasus ini bukan perikatan.');
        }

        $legalCase->load(['caseType', 'creator', 'statusLogs.user', 'parties', 'documents.uploader', 'feedbacks.user']);

        $data = [
            'case' => $legalCase,
            'generatedAt' => Carbon::now()->format('d/m/Y H:i:s'),
            'generatedBy' => auth()->user()->name
        ];

        $pdf = Pdf::loadView('reports.single-perikatan-pdf', $data);
        $filename = 'Perikatan_' . $legalCase->case_code . '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
}