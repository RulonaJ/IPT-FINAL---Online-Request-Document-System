<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentRequestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\DocumentTypeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Student Routes
Route::middleware(['auth', 'role:student|admin|staff'])->group(function () {
    Route::get('/my-requests', [DocumentRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [DocumentRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [DocumentRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{documentRequest}', [DocumentRequestController::class, 'show'])->name('requests.show');
    Route::get('/requests/{documentRequest}/pdf', [DocumentRequestController::class, 'downloadPdf'])->name('requests.download');
});

// Staff/Admin Routes
Route::middleware(['auth', 'role:admin|staff'])->group(function () {
    Route::get('/admin/requests', [DocumentRequestController::class, 'adminIndex'])->name('admin.requests.index');
    Route::get('/admin/requests/{documentRequest}/edit', [DocumentRequestController::class, 'edit'])->name('admin.requests.edit');
    Route::put('/admin/requests/{documentRequest}', [DocumentRequestController::class, 'update'])->name('admin.requests.update');
});

// Admin Only Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('document-types', DocumentTypeController::class)->except(['show']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportPdf'])->name('reports.export');
});

Route::get('/track', function (Request $request) {
    $validated = $request->validate([
        'reference' => ['required', 'string'],
    ]);

    return redirect()->route('requests.track', strtoupper(trim($validated['reference'])));
})->name('tracking.search');

// Public Tracking
Route::get('/track/{reference}', [TrackingController::class, 'show'])->name('requests.track');

require __DIR__.'/auth.php';
