<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function caseCodes(Request $request)
    {
        // Only admin can access this
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $query = LegalCase::with(['assignedUser', 'creator'])
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('case_code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('case_type', 'like', "%{$search}%");
            });
        }

        // Filter by case type
        if ($request->filled('case_type') && $request->case_type !== 'ALL') {
            $query->where('case_type', $request->case_type);
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== 'ALL') {
            $query->where('status', $request->status);
        }

        // Filter by year
        if ($request->filled('year') && $request->year !== 'ALL') {
            $query->whereYear('created_at', $request->year);
        }

        $cases = $query->paginate(20);
        
        // Get available years for filter
        $years = LegalCase::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('admin.case-codes', compact('cases', 'years'));
    }

    public function generateCaseCode(Request $request)
    {
        // Only admin can access this
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'case_type' => 'required|in:PIDANA,LELANG,AYDA,LAINNYA'
        ]);

        $tempCase = new LegalCase(['case_type' => $request->case_type]);
        $generatedCode = $tempCase->generateCaseCode();

        return response()->json([
            'success' => true,
            'case_code' => $generatedCode,
            'message' => "Kode sengketa {$generatedCode} berhasil digenerate"
        ]);
    }

    public function updateCaseCode(Request $request, LegalCase $legalCase)
    {
        // Only admin can access this
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'case_code' => [
                'required',
                'string',
                'max:50',
                \Illuminate\Validation\Rule::unique('legal_cases', 'case_code')->ignore($legalCase->id)
            ]
        ]);

        $oldCode = $legalCase->case_code;
        $legalCase->update(['case_code' => $request->case_code]);

        return redirect()->route('admin.case-codes')
            ->with('success', "Kode sengketa berhasil diubah dari {$oldCode} menjadi {$request->case_code}");
    }
}
