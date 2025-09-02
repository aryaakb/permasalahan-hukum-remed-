<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\CaseType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerikatanController extends Controller
{
    public function index(Request $request)
    {
        // Get available case types for filter with case counts
        $caseTypes = CaseType::where('category', 'perikatan')
            ->where('is_active', true)
            ->withCount(['legalCases' => function ($query) {
                // Only count non-deleted cases
                $query->whereNull('deleted_at');
            }])
            ->orderBy('sort_order')
            ->get();

        // Start with empty query if no filter applied
        if (!$request->filled('case_type') && !$request->filled('search') && !$request->filled('status') &&
            !$request->filled('month') && !$request->filled('year')) {
            // Return empty collection when no filters applied
            $cases = LegalCase::whereNull('id')->paginate(15);
            // Get total count for "Semua Kasus" option
        $totalCasesCount = LegalCase::whereHas('caseType', function ($q) {
                $q->where('category', 'perikatan');
            })
            ->whereNull('deleted_at')
            ->count();

        return view('perikatan.index', compact('cases', 'caseTypes', 'totalCasesCount'));
        }

        $query = LegalCase::with(['caseType', 'documents', 'feedbacks'])
            ->whereHas('caseType', function ($q) {
                $q->where('category', 'perikatan');
            });

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('case_code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('case_type')) {
            // Special case: "SEMUA" shows all cases, other types filter normally
            if ($request->case_type !== 'SEMUA') {
                $query->whereHas('caseType', function ($q) use ($request) {
                    $q->where('code', $request->case_type);
                });
            }
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by Month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // Filter by Year
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $cases = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get total count for "Semua Kasus" option
        $totalCasesCount = LegalCase::whereHas('caseType', function ($q) {
                $q->where('category', 'perikatan');
            })
            ->whereNull('deleted_at')
            ->count();

        return view('perikatan.index', compact('cases', 'caseTypes', 'totalCasesCount'));
    }

    public function create()
    {
        // Get only perikatan case types
        $caseTypes = CaseType::where('category', 'perikatan')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('perikatan.create', compact('caseTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'case_type' => 'required|exists:case_types,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            
            // Penggugat data
            'penggugat_name' => 'required|string|max:255',
            'penggugat_phone' => 'nullable|string|max:20',
            'penggugat_address' => 'nullable|string',
            
            // Tergugat data
            'tergugat_name' => 'required|string|max:255',
            'tergugat_phone' => 'nullable|string|max:20',
            'tergugat_address' => 'nullable|string',
            
            'notes' => 'nullable|string',
            
            // Document upload
            'document' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'document_type' => 'nullable|required_with:document|string',
            'document_description' => 'nullable|string'
        ]);

        DB::beginTransaction();
        
        try {
            // Get case type to generate code
            $caseType = CaseType::findOrFail($request->case_type);
            
            // Generate case code
            $prefix = $caseType->code;
            $year = date('Y');
            $month = date('m');
            
            // Find the next sequence number for this type and month
            $lastCase = LegalCase::whereHas('caseType', function ($q) use ($caseType) {
                    $q->where('code', $caseType->code);
                })
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->orderBy('case_code', 'desc')
                ->first();
            
            $sequence = 1;
            if ($lastCase && preg_match('/' . $prefix . '-' . $year . '-' . $month . '-(\d+)/', $lastCase->case_code, $matches)) {
                $sequence = intval($matches[1]) + 1;
            }
            
            $caseCode = sprintf('%s-%s-%s-%03d', $prefix, $year, $month, $sequence);

            // Create the legal case
            $legalCase = LegalCase::create([
                'case_code' => $caseCode,
                'case_type' => $caseType->id,
                'title' => $request->title,
                'description' => $request->description,
                'status' => 'belum_diproses',
                'created_by' => auth()->id(),
                'notes' => $request->notes,
            ]);

            // Create case parties
            if ($request->filled('penggugat_name')) {
                $legalCase->parties()->create([
                    'party_type' => 'penggugat',
                    'name' => $request->penggugat_name,
                    'phone' => $request->penggugat_phone ?: '',
                    'address' => $request->penggugat_address ?: '',
                    'created_by' => auth()->id(),
                ]);
            }

            if ($request->filled('tergugat_name')) {
                $legalCase->parties()->create([
                    'party_type' => 'tergugat',
                    'name' => $request->tergugat_name,
                    'phone' => $request->tergugat_phone ?: '',
                    'address' => $request->tergugat_address ?: '',
                    'created_by' => auth()->id(),
                ]);
            }

            // Handle document upload if provided
            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('case-documents', $fileName, 'public');

                $legalCase->documents()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'document_type' => $request->document_type,
                    'description' => $request->document_description,
                    'uploaded_by' => auth()->id(),
                ]);
            }

            DB::commit();

            return redirect()->route('perikatan.index')
                ->with('success', 'Perikatan berhasil ditambahkan dengan kode: ' . $caseCode);

        } catch (\Exception $e) {
            DB::rollback();
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(LegalCase $legalCase)
    {
        // Only allow perikatan cases
        if (!$legalCase->caseType || $legalCase->caseType->category !== 'perikatan') {
            return redirect()->route('legal-cases.index')
                ->with('error', 'Sengketa ini bukan merupakan perikatan.');
        }

        $legalCase->load(['caseType', 'documents.uploader', 'parties.creator', 'feedbacks.user', 'creator']);

        return view('perikatan.show', compact('legalCase'));
    }

    public function edit(LegalCase $legalCase)
    {
        // Only allow perikatan cases
        if (!$legalCase->caseType || $legalCase->caseType->category !== 'perikatan') {
            return redirect()->route('legal-cases.index')
                ->with('error', 'Sengketa ini bukan merupakan perikatan.');
        }

        // Get only perikatan case types
        $caseTypes = CaseType::where('category', 'perikatan')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('perikatan.edit', compact('legalCase', 'caseTypes'));
    }

    public function update(Request $request, LegalCase $legalCase)
    {
        // Only allow perikatan cases
        if (!$legalCase->caseType || $legalCase->caseType->category !== 'perikatan') {
            return redirect()->route('legal-cases.index')
                ->with('error', 'Sengketa ini bukan merupakan perikatan.');
        }

        // Check if this is a full edit or just status/document update
        if ($request->filled('case_type') && $request->filled('title')) {
            // Full edit form
            $request->validate([
                'case_type' => 'required|exists:case_types,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                
                // Penggugat data
                'penggugat_name' => 'required|string|max:255',
                'penggugat_phone' => 'nullable|string|max:20',
                'penggugat_address' => 'nullable|string',
                
                // Tergugat data
                'tergugat_name' => 'required|string|max:255',
                'tergugat_phone' => 'nullable|string|max:20',
                'tergugat_address' => 'nullable|string',
                
                'notes' => 'nullable|string',
            ]);

            DB::beginTransaction();
            
            try {
                // Update the legal case
                $legalCase->update([
                    'case_type' => $request->case_type,
                    'title' => $request->title,
                    'description' => $request->description,
                    'notes' => $request->notes,
                ]);

                // Update case parties
                $penggugat = $legalCase->parties->where('party_type', 'penggugat')->first();
                if ($penggugat) {
                    $penggugat->update([
                        'name' => $request->penggugat_name,
                        'phone' => $request->penggugat_phone ?: '',
                        'address' => $request->penggugat_address ?: '',
                    ]);
                }

                $tergugat = $legalCase->parties->where('party_type', 'tergugat')->first();
                if ($tergugat) {
                    $tergugat->update([
                        'name' => $request->tergugat_name,
                        'phone' => $request->tergugat_phone ?: '',
                        'address' => $request->tergugat_address ?: '',
                    ]);
                }

                DB::commit();

                return redirect()->route('perikatan.show', $legalCase)
                    ->with('success', 'Perikatan berhasil diperbarui.');

            } catch (\Exception $e) {
                DB::rollback();
                
                return back()
                    ->withInput()
                    ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        } else {
            // Status and document update form (same as legal cases)
            $validated = $request->validate([
                'status' => 'nullable|string|in:belum_diproses,sedang_diproses,selesai',
                'document' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
                'document_name' => 'nullable|string',
                'process' => 'nullable|string',
                'notes' => 'nullable|string'
            ]);

            DB::beginTransaction();
            
            try {
                // Update status if provided
                $updateData = [];
                if ($request->filled('status')) $updateData['status'] = $validated['status'];
                
                // Update case data if there are changes
                if (!empty($updateData)) {
                    $legalCase->update($updateData);
                }
                
                // Create manual log with process and notes
                if ($request->filled('process') || $request->filled('notes')) {
                    $legalCase->statusLogs()->create([
                        'user_id' => auth()->id(),
                        'field_name' => 'manual_update',
                        'old_value' => $validated['process'],  // Store process name
                        'new_value' => $validated['notes'],   // Store notes/tahapan
                        'notes' => $validated['process']
                    ]);
                }

                // Handle document upload
                if ($request->hasFile('document')) {
                    $document = $request->file('document');
                    $documentName = $request->document_name ?: $document->getClientOriginalName();
                    
                    // Store file
                    $filePath = $document->store('legal-documents', 'public');
                    
                    // Create document record
                    $legalCase->documents()->create([
                        'document_name' => $documentName,
                        'filename' => $documentName,
                        'original_filename' => $document->getClientOriginalName(),
                        'file_path' => $filePath,
                        'file_size' => $document->getSize(),
                        'mime_type' => $document->getMimeType(),
                        'document_type' => 'other',
                        'description' => $validated['notes'],
                        'uploaded_by' => auth()->id(),
                    ]);
                }

                DB::commit();

                return redirect()->route('perikatan.show', $legalCase)
                    ->with('success', 'Status dan dokumen perikatan berhasil diperbarui');

            } catch (\Exception $e) {
                DB::rollback();
                
                return back()
                    ->withInput()
                    ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }
    }

    public function destroy(LegalCase $legalCase)
    {
        // Only allow perikatan cases
        if (!$legalCase->caseType || $legalCase->caseType->category !== 'perikatan') {
            return redirect()->route('perikatan.index')
                ->with('error', 'Sengketa ini bukan merupakan perikatan.');
        }

        $this->authorize('delete', $legalCase);

        DB::beginTransaction();
        
        try {
            // Delete related records first
            $legalCase->documents()->delete();
            $legalCase->parties()->delete();
            $legalCase->statusLogs()->delete();
            $legalCase->feedbacks()->delete();
            
            // Delete the case itself
            $legalCase->delete();
            
            DB::commit();
            
            return redirect()->route('perikatan.index')
                ->with('success', 'Perikatan berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->route('perikatan.index')
                ->with('error', 'Terjadi kesalahan saat menghapus perikatan: ' . $e->getMessage());
        }
    }

    public function updateStatusForm(LegalCase $legalCase)
    {
        // Only allow perikatan cases
        if (!$legalCase->caseType || $legalCase->caseType->category !== 'perikatan') {
            return redirect()->route('legal-cases.index')
                ->with('error', 'Sengketa ini bukan merupakan perikatan.');
        }

        $this->authorize('update', $legalCase);
        
        return view('perikatan.update-status', compact('legalCase'));
    }

    public function updateStatus(Request $request, LegalCase $legalCase)
    {
        // Only allow perikatan cases
        if (!$legalCase->caseType || $legalCase->caseType->category !== 'perikatan') {
            return redirect()->route('legal-cases.index')
                ->with('error', 'Sengketa ini bukan merupakan perikatan.');
        }

        $this->authorize('update', $legalCase);
        
        // Status and document update form (same as legal cases)
        $validated = $request->validate([
            'status' => 'nullable|string|in:belum_diproses,sedang_diproses,selesai',
            'document' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'document_name' => 'nullable|string',
            'process' => 'required|string',
            'notes' => 'required|string'
        ]);

        DB::beginTransaction();
        
        try {
            // Update status if provided
            $updateData = [];
            if ($request->filled('status')) $updateData['status'] = $validated['status'];
            
            // Update case data if there are changes
            if (!empty($updateData)) {
                $legalCase->update($updateData);
            }
            
            // Create manual log with process and notes
            $legalCase->statusLogs()->create([
                'user_id' => auth()->id(),
                'field_name' => 'manual_update',
                'old_value' => $validated['process'],  // Store process name
                'new_value' => $validated['notes'],   // Store notes/tahapan
                'notes' => $validated['process']
            ]);

            // Handle document upload
            if ($request->hasFile('document')) {
                $document = $request->file('document');
                $documentName = $request->document_name ?: $document->getClientOriginalName();
                
                // Store file
                $filePath = $document->store('legal-documents', 'public');
                
                // Create document record
                $legalCase->documents()->create([
                    'document_name' => $documentName,
                    'filename' => $documentName,
                    'original_filename' => $document->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_size' => $document->getSize(),
                    'mime_type' => $document->getMimeType(),
                    'document_type' => 'other',
                    'description' => $validated['notes'],
                    'uploaded_by' => auth()->id(),
                ]);
            }

            DB::commit();

            return redirect()->route('perikatan.show', $legalCase)
                ->with('success', 'Status dan dokumen perikatan berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollback();
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}