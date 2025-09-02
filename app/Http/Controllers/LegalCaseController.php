<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\User;
use App\Models\CaseParty;
use App\Models\CaseType;
use App\Models\CaseStatusLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class LegalCaseController extends Controller
{
    // Removed constructor - middleware handled in routes

    public function index(Request $request)
    {
        // If only searching (no case_type filter), show search results
        if ($request->filled('search') && !$request->filled('case_type')) {
            $query = LegalCase::with(['assignedUser', 'creator', 'parties'])
                ->whereHas('caseType', function ($q) {
                    $q->where('category', 'hukum');
                })
                ->orderBy('created_at', 'desc');

            // Removed user restriction - all users can see all cases

            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('case_code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });

            // Apply month filter for search only
            if ($request->filled('month')) {
                $query->whereMonth('created_at', $request->month);
            }

            // Apply year filter for search only
            if ($request->filled('year')) {
                $query->whereYear('created_at', $request->year);
            }

            // Apply status filter for search only
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $cases = $query->paginate(15);
            
            // Get case types for dropdown
            $caseTypes = CaseType::where('category', 'hukum')
                ->where('is_active', true)
                ->withCount(['legalCases' => function ($query) {
                    $query->whereNull('deleted_at');
                }])
                ->ordered()
                ->get();
                
            // Get total count for "Semua Kasus" option
            $totalCasesCount = LegalCase::whereHas('caseType', function ($q) {
                    $q->where('category', 'hukum');
                })
                ->whereNull('deleted_at')
                ->count();
                
            return view('legal-cases.index', compact('cases', 'caseTypes', 'totalCasesCount'));
        }

        // Only show cases if case_type filter is selected (except for search only or other filters)
        if (!$request->filled('case_type') && !$request->filled('search') && 
            !$request->filled('month') && !$request->filled('year') && !$request->filled('status')) {
            $cases = collect(); // Empty collection
            $cases = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                15,
                1,
                ['path' => request()->url(), 'pageName' => 'page']
            );
            
            // Get case types for dropdown
            $caseTypes = CaseType::where('category', 'hukum')
                ->where('is_active', true)
                ->withCount(['legalCases' => function ($query) {
                    $query->whereNull('deleted_at');
                }])
                ->ordered()
                ->get();
                
            // Get total count for "Semua Kasus" option
            $totalCasesCount = LegalCase::whereHas('caseType', function ($q) {
                    $q->where('category', 'hukum');
                })
                ->whereNull('deleted_at')
                ->count();
                
            return view('legal-cases.index', compact('cases', 'caseTypes', 'totalCasesCount'));
        }

        $query = LegalCase::with(['assignedUser', 'creator', 'parties'])
            ->whereHas('caseType', function ($q) {
                $q->where('category', 'hukum');
            })
            ->orderBy('created_at', 'desc');

        // Removed user restriction - all users can see all cases

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('case_code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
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


        if ($request->filled('status')) {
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

        $cases = $query->paginate(15);

        // Get case types with case counts for filter dropdown
        $caseTypes = CaseType::where('category', 'hukum')
            ->where('is_active', true)
            ->withCount(['legalCases' => function ($query) {
                // Only count non-deleted cases
                $query->whereNull('deleted_at');
            }])
            ->ordered()
            ->get();
            
        // Get total count for "Semua Kasus" option
        $totalCasesCount = LegalCase::whereHas('caseType', function ($q) {
                $q->where('category', 'hukum');
            })
            ->whereNull('deleted_at')
            ->count();

        return view('legal-cases.index', compact('cases', 'caseTypes', 'totalCasesCount'));
    }

    public function create()
    {
        $this->authorize('create', LegalCase::class);
        
        $users = User::whereIn('role', ['admin', 'manager', 'user'])->get();
        $caseTypes = CaseType::active()->hukum()->ordered()->get();
        return view('legal-cases.create', compact('users', 'caseTypes'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', LegalCase::class);
        
        $activeCaseTypes = CaseType::active()->hukum()->pluck('code')->toArray();
        $validated = $request->validate([
            'case_type' => ['required', Rule::in($activeCaseTypes)],
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'notes' => 'nullable|string',
            
            // Penggugat dan Tergugat
            'penggugat_name' => 'required|string',
            'penggugat_phone' => 'nullable|string',
            'penggugat_address' => 'nullable|string',
            'tergugat_name' => 'required|string',
            'tergugat_phone' => 'nullable|string',
            'tergugat_address' => 'nullable|string',
            
            // Upload dokumen
            'document' => 'nullable|file|max:2048|mimes:pdf,doc,docx,jpg,jpeg,png',
            'document_type' => 'nullable|string',
            'document_description' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['priority'] = $validated['priority'] ?? 'sedang';

        // Use database transaction to ensure both case and primary party are created together
        DB::beginTransaction();
        
        try {
            // Convert case_type code to ID
            $caseType = CaseType::where('code', $validated['case_type'])->first();
            if (!$caseType) {
                throw new \Exception('Invalid case type');
            }
            
            // Create the legal case
            $legalCase = LegalCase::create([
                'case_type' => $caseType->id,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'notes' => $validated['notes'],
                'priority' => $validated['priority'],
                'created_by' => $validated['created_by'],
            ]);

            // Create penggugat
            if (!empty($validated['penggugat_name'])) {
                CaseParty::create([
                    'legal_case_id' => $legalCase->id,
                    'party_type' => 'penggugat',
                    'name' => $validated['penggugat_name'],
                    'identity_type' => 'ktp',
                    'phone' => $validated['penggugat_phone'] ?: null,
                    'address' => $validated['penggugat_address'] ?: '-',
                    'status' => 'aktif',
                    'created_by' => auth()->id(),
                ]);
            }

            // Create tergugat
            if (!empty($validated['tergugat_name'])) {
                CaseParty::create([
                    'legal_case_id' => $legalCase->id,
                    'party_type' => 'tergugat',
                    'name' => $validated['tergugat_name'],
                    'identity_type' => 'ktp',
                    'phone' => $validated['tergugat_phone'] ?: null,
                    'address' => $validated['tergugat_address'] ?: '-',
                    'status' => 'aktif',
                    'created_by' => auth()->id(),
                ]);
            }

            // Handle file upload if provided
            if ($request->hasFile('document') && !empty($validated['document_type'])) {
                $file = $request->file('document');
                $fileName = $legalCase->case_code . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('documents', $fileName, 'private');
                
                \App\Models\CaseDocument::create([
                    'legal_case_id' => $legalCase->id,
                    'document_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'document_type' => $validated['document_type'],
                    'description' => $validated['document_description'],
                    'uploaded_by' => auth()->id(),
                ]);
            }

            DB::commit();

            $successMessage = 'Kasus hukum berhasil dibuat dengan kode ' . $legalCase->case_code . '. Penggugat dan Tergugat telah ditambahkan.';
            if ($request->hasFile('document')) {
                $successMessage .= ' Dokumen pendukung juga berhasil diupload.';
            }

            return redirect()->route('legal-cases.show', $legalCase)
                ->with('success', $successMessage);
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->withErrors(['error' => 'Gagal membuat sengketa: ' . $e->getMessage()]);
        }
    }

    public function show(LegalCase $legalCase)
    {
        $this->authorize('view', $legalCase);

        // Redirect MOU and KONTRAK cases to perikatan
        if ($legalCase->caseType && in_array($legalCase->caseType->code, ['MOU', 'KONTRAK'])) {
            return redirect()->route('perikatan.index')
                ->with('info', 'Kasus MOU dan Kontrak dapat diakses melalui menu Perikatan.');
        }

        $legalCase->load(['assignedUser', 'creator', 'documents.uploader', 'statusLogs.user', 'parties.creator', 'feedbacks.user']);

        return view('legal-cases.show', compact('legalCase'));
    }

    public function edit(LegalCase $legalCase)
    {
        $this->authorize('update', $legalCase);
        
        // Redirect MOU and KONTRAK cases to perikatan
        if ($legalCase->caseType && in_array($legalCase->caseType->code, ['MOU', 'KONTRAK'])) {
            return redirect()->route('perikatan.index')
                ->with('info', 'Kasus MOU dan Kontrak dapat diakses melalui menu Perikatan.');
        }
        
        $users = User::whereIn('role', ['admin', 'manager', 'user'])->get();
        $caseTypes = CaseType::active()->hukum()->ordered()->get();
        return view('legal-cases.edit', compact('legalCase', 'users', 'caseTypes'));
    }

    public function update(Request $request, LegalCase $legalCase)
    {
        $this->authorize('update', $legalCase);
        
        // Redirect MOU and KONTRAK cases to perikatan
        if ($legalCase->caseType && in_array($legalCase->caseType->code, ['MOU', 'KONTRAK'])) {
            return redirect()->route('perikatan.index')
                ->with('info', 'Kasus MOU dan Kontrak dapat diakses melalui menu Perikatan.');
        }
        
        $rules = [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => ['nullable', Rule::in(array_keys(LegalCase::STATUS_OPTIONS))],
            'document' => 'nullable|file|max:2048|mimes:pdf,doc,docx,jpg,jpeg,png',
            'document_name' => 'nullable|string|max:255',
            'process' => 'nullable|string|max:255',
        ];

        $validated = $request->validate($rules);

        // Update only fields that are provided
        $updateData = array_filter($validated, function($value) {
            return !is_null($value);
        });
        
        // Remove document data from update array
        unset($updateData['document'], $updateData['document_name'], $updateData['process']);
        
        // Store change notes for logging
        $changeNotes = $request->notes ?? '';
        $processName = $request->process ?? '';
        
        // Update case data
        if (!empty($updateData)) {
            $legalCase->update($updateData);
        }
        
        // Create manual log if there's process or notes
        if (!empty($processName) || !empty($changeNotes)) {
            CaseStatusLog::create([
                'legal_case_id' => $legalCase->id,
                'user_id' => auth()->id(),
                'field_name' => 'manual_update',
                'old_value' => $processName,  // Store process name in old_value
                'new_value' => $changeNotes,  // Store notes in new_value
                'notes' => $processName ?: 'Update Manual'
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
                'description' => $request->notes ?? 'Dokumen pendukung',
                'uploaded_by' => auth()->id(),
            ]);
        }

        return redirect()->route('legal-cases.show', $legalCase)
            ->with('success', 'Kasus hukum berhasil diperbarui');
    }

    public function updateStatusForm(LegalCase $legalCase)
    {
        $this->authorize('update', $legalCase);
        
        // Redirect MOU and KONTRAK cases to perikatan
        if ($legalCase->caseType && in_array($legalCase->caseType->code, ['MOU', 'KONTRAK'])) {
            return redirect()->route('perikatan.index')
                ->with('info', 'Kasus MOU dan Kontrak dapat diakses melalui menu Perikatan.');
        }
        
        return view('legal-cases.update-status', compact('legalCase'));
    }

    public function updateStatus(Request $request, LegalCase $legalCase)
    {
        $this->authorize('update', $legalCase);
        
        // Redirect MOU and KONTRAK cases to perikatan
        if ($legalCase->caseType && in_array($legalCase->caseType->code, ['MOU', 'KONTRAK'])) {
            return redirect()->route('perikatan.index')
                ->with('info', 'Kasus MOU dan Kontrak dapat diakses melalui menu Perikatan.');
        }
        
        $rules = [
            'status' => ['nullable', Rule::in(array_keys(LegalCase::STATUS_OPTIONS))],
            'document' => 'nullable|file|max:2048|mimes:pdf,doc,docx,jpg,jpeg,png',
            'document_name' => 'nullable|string|max:255',
            'process' => 'required|string|max:255',
            'notes' => 'required|string',
        ];

        $validated = $request->validate($rules);

        // Update only fields that are provided
        $updateData = [];
        if ($request->filled('status')) $updateData['status'] = $validated['status'];
        
        // Update case data if there are changes
        if (!empty($updateData)) {
            $legalCase->update($updateData);
        }
        
        // Create manual log with process and notes
        CaseStatusLog::create([
            'legal_case_id' => $legalCase->id,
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

        return redirect()->route('legal-cases.show', $legalCase)
            ->with('success', 'Status dan dokumen berhasil diperbarui');
    }

    public function destroy(LegalCase $legalCase)
    {
        $this->authorize('delete', $legalCase);
        
        // Redirect MOU and KONTRAK cases to perikatan
        if ($legalCase->caseType && in_array($legalCase->caseType->code, ['MOU', 'KONTRAK'])) {
            return redirect()->route('perikatan.index')
                ->with('info', 'Kasus MOU dan Kontrak dapat diakses melalui menu Perikatan.');
        }
        
        $caseCode = $legalCase->case_code;
        $legalCase->delete();

        return redirect()->route('legal-cases.index')
            ->with('success', "Sengketa {$caseCode} berhasil dihapus");
    }

}
