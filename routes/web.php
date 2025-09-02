<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LegalCaseController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Legal Cases Routes with Role-based Middleware
    Route::get('/legal-cases', [LegalCaseController::class, 'index'])->name('legal-cases.index');
    Route::get('/legal-cases/create', [LegalCaseController::class, 'create'])
        ->name('legal-cases.create');
    Route::post('/legal-cases', [LegalCaseController::class, 'store'])
        ->name('legal-cases.store');
    Route::get('/legal-cases/{legalCase}', [LegalCaseController::class, 'show'])->name('legal-cases.show');
    Route::get('/legal-cases/{legalCase}/edit', [LegalCaseController::class, 'edit'])
        ->middleware('role:admin,manager')->name('legal-cases.edit');
    Route::put('/legal-cases/{legalCase}', [LegalCaseController::class, 'update'])
        ->middleware('role:admin,manager')->name('legal-cases.update');
    Route::get('/legal-cases/{legalCase}/update-status', [LegalCaseController::class, 'updateStatusForm'])
        ->name('legal-cases.update-status-form');
    Route::put('/legal-cases/{legalCase}/update-status', [LegalCaseController::class, 'updateStatus'])
        ->name('legal-cases.update-status');
    Route::delete('/legal-cases/{legalCase}', [LegalCaseController::class, 'destroy'])
        ->middleware('role:admin')->name('legal-cases.destroy');
    Route::patch('/legal-cases/{legalCase}/progress', [LegalCaseController::class, 'updateProgress'])
        ->name('legal-cases.update-progress');
    
    // Perikatan Routes (MOU and Kontrak cases)
    Route::get('/perikatan', [\App\Http\Controllers\PerikatanController::class, 'index'])
        ->name('perikatan.index');
    Route::get('/perikatan/create', [\App\Http\Controllers\PerikatanController::class, 'create'])
        ->name('perikatan.create');
    Route::post('/perikatan', [\App\Http\Controllers\PerikatanController::class, 'store'])
        ->name('perikatan.store');
    Route::get('/perikatan/{legalCase}', [\App\Http\Controllers\PerikatanController::class, 'show'])
        ->name('perikatan.show');
    Route::get('/perikatan/{legalCase}/edit', [\App\Http\Controllers\PerikatanController::class, 'edit'])
        ->middleware('role:admin,manager')
        ->name('perikatan.edit');
    Route::put('/perikatan/{legalCase}', [\App\Http\Controllers\PerikatanController::class, 'update'])
        ->middleware('role:admin,manager')
        ->name('perikatan.update');
    Route::get('/perikatan/{legalCase}/update-status', [\App\Http\Controllers\PerikatanController::class, 'updateStatusForm'])
        ->name('perikatan.update-status-form');
    Route::put('/perikatan/{legalCase}/update-status', [\App\Http\Controllers\PerikatanController::class, 'updateStatus'])
        ->name('perikatan.update-status');
    Route::delete('/perikatan/{legalCase}', [\App\Http\Controllers\PerikatanController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('perikatan.destroy');
    
    // Case Feedback Routes
    Route::post('/legal-cases/{legalCase}/feedback', [\App\Http\Controllers\CaseFeedbackController::class, 'store'])
        ->name('case-feedback.store');
    Route::put('/case-feedback/{feedback}', [\App\Http\Controllers\CaseFeedbackController::class, 'update'])
        ->name('case-feedback.update');
    Route::delete('/case-feedback/{feedback}', [\App\Http\Controllers\CaseFeedbackController::class, 'destroy'])
        ->name('case-feedback.destroy');
    
    // PDF Export Routes
    Route::get('/reports/legal-cases/pdf', [\App\Http\Controllers\ReportController::class, 'exportLegalCasesPdf'])
        ->name('reports.legal-cases-pdf');
    Route::get('/reports/perikatan/pdf', [\App\Http\Controllers\ReportController::class, 'exportPerikatanPdf'])
        ->name('reports.perikatan-pdf');
    Route::get('/reports/legal-case/{legalCase}/pdf', [\App\Http\Controllers\ReportController::class, 'exportSingleLegalCasePdf'])
        ->name('reports.single-legal-case-pdf');
    Route::get('/reports/perikatan/{legalCase}/pdf', [\App\Http\Controllers\ReportController::class, 'exportSinglePerikatanPdf'])
        ->name('reports.single-perikatan-pdf');
    
    // Document Management Routes
    Route::post('/legal-cases/{legalCase}/documents', [\App\Http\Controllers\DocumentController::class, 'upload'])
        ->name('documents.upload');
    Route::get('/documents/{document}/download', [\App\Http\Controllers\DocumentController::class, 'download'])
        ->name('documents.download');
    Route::get('/documents/{document}/view', [\App\Http\Controllers\DocumentController::class, 'show'])
        ->name('documents.view');
    Route::delete('/documents/{document}', [\App\Http\Controllers\DocumentController::class, 'destroy'])
        ->middleware('role:admin,manager')
        ->name('documents.destroy');
    
    // Case Parties Routes
    Route::prefix('legal-cases/{legalCase}/parties')->group(function () {
        Route::get('/', [\App\Http\Controllers\CasePartyController::class, 'index'])
            ->name('case-parties.index');
        Route::get('/create', [\App\Http\Controllers\CasePartyController::class, 'create'])
            ->middleware('role:admin,manager')
            ->name('case-parties.create');
        Route::post('/', [\App\Http\Controllers\CasePartyController::class, 'store'])
            ->middleware('role:admin,manager')
            ->name('case-parties.store');
        Route::get('/{party}', [\App\Http\Controllers\CasePartyController::class, 'show'])
            ->name('case-parties.show');
        Route::get('/{party}/edit', [\App\Http\Controllers\CasePartyController::class, 'edit'])
            ->middleware('role:admin,manager')
            ->name('case-parties.edit');
        Route::put('/{party}', [\App\Http\Controllers\CasePartyController::class, 'update'])
            ->middleware('role:admin,manager')
            ->name('case-parties.update');
        Route::delete('/{party}', [\App\Http\Controllers\CasePartyController::class, 'destroy'])
            ->middleware('role:admin,manager')
            ->name('case-parties.destroy');
    });
    
    // Case Types Management Routes (Admin & Manager)
    Route::prefix('case-types')->group(function () {
        Route::get('/', [\App\Http\Controllers\CaseTypeController::class, 'index'])
            ->middleware('role:admin,manager')
            ->name('case-types.index');
        Route::get('/create', [\App\Http\Controllers\CaseTypeController::class, 'create'])
            ->middleware('role:admin')
            ->name('case-types.create');
        Route::post('/', [\App\Http\Controllers\CaseTypeController::class, 'store'])
            ->middleware('role:admin')
            ->name('case-types.store');
        Route::get('/{caseType}', [\App\Http\Controllers\CaseTypeController::class, 'show'])
            ->middleware('role:admin,manager')
            ->name('case-types.show');
        Route::get('/{caseType}/edit', [\App\Http\Controllers\CaseTypeController::class, 'edit'])
            ->middleware('role:admin')
            ->name('case-types.edit');
        Route::put('/{caseType}', [\App\Http\Controllers\CaseTypeController::class, 'update'])
            ->middleware('role:admin')
            ->name('case-types.update');
        Route::delete('/{caseType}', [\App\Http\Controllers\CaseTypeController::class, 'destroy'])
            ->middleware('role:admin')
            ->name('case-types.destroy');
        Route::patch('/{caseType}/toggle-status', [\App\Http\Controllers\CaseTypeController::class, 'toggleStatus'])
            ->middleware('role:admin')
            ->name('case-types.toggle-status');
    });
    
    // User Management Routes (Admin Only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', \App\Http\Controllers\UserController::class);
        Route::patch('/users/{user}/role', [\App\Http\Controllers\UserController::class, 'updateRole'])
            ->name('users.update-role');
        
        // Admin specific features
        Route::get('/admin/case-codes', [\App\Http\Controllers\AdminController::class, 'caseCodes'])
            ->name('admin.case-codes');
        Route::post('/admin/generate-case-code', [\App\Http\Controllers\AdminController::class, 'generateCaseCode'])
            ->name('admin.generate-case-code');
        Route::put('/admin/case-code/{legalCase}', [\App\Http\Controllers\AdminController::class, 'updateCaseCode'])
            ->name('admin.update-case-code');
        
        // Database Maintenance Routes
        Route::prefix('admin/database')->group(function () {
            Route::get('/', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'index'])
                ->name('admin.database.index');
            Route::get('/deleted-records', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'deletedRecords'])
                ->name('admin.database.deleted-records');
            Route::post('/restore/{id}', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'restore'])
                ->name('admin.database.restore');
            Route::delete('/force-delete/{id}', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'forceDelete'])
                ->name('admin.database.force-delete');
            Route::post('/restore-case-type/{id}', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'restoreCaseType'])
                ->name('admin.database.restore-case-type');
            Route::delete('/force-delete-case-type/{id}', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'forceDeleteCaseType'])
                ->name('admin.database.force-delete-case-type');
            Route::post('/cleanup-test-data', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'cleanupTestData'])
                ->name('admin.database.cleanup-test-data');
            Route::post('/optimize', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'optimizeDatabase'])
                ->name('admin.database.optimize');
            Route::post('/reset-auto-increment', [\App\Http\Controllers\DatabaseMaintenanceController::class, 'resetAutoIncrement'])
                ->name('admin.database.reset-auto-increment');
        });
    });
});


require __DIR__.'/auth.php';
