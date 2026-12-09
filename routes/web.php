<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HseReportController;
use App\Http\Controllers\HseReportExportController;
use App\Http\Controllers\HseReportPdfExportController;
use App\Http\Controllers\StaffAccountController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('reports.dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [
        HseReportController::class,
        'dashboard',
    ])->name('reports.dashboard');

    Route::get('/manajemen-staff', [
        StaffAccountController::class,
        'index',
    ])->name('staff-accounts.index');

    Route::get('/manajemen-staff/tambah', [
        StaffAccountController::class,
        'create',
    ])->name('staff-accounts.create');

    Route::post('/manajemen-staff', [
        StaffAccountController::class,
        'store',
    ])->name('staff-accounts.store');

    Route::get('/manajemen-staff/{staff}/edit', [
        StaffAccountController::class,
        'edit',
    ])->name('staff-accounts.edit');

    Route::put('/manajemen-staff/{staff}', [
        StaffAccountController::class,
        'update',
    ])->name('staff-accounts.update');

    Route::delete('/manajemen-staff/{staff}', [
        StaffAccountController::class,
        'destroy',
    ])->name('staff-accounts.destroy');


    Route::get('/laporan/buat', [
        HseReportController::class,
        'create',
    ])->name('reports.create');

    Route::post('/laporan', [
        HseReportController::class,
        'store',
    ])->name('reports.store');

    Route::get('/riwayat', [
        HseReportController::class,
        'history',
    ])->name('reports.history');


    /*
    |--------------------------------------------------------------------------
    | Export Laporan
    |--------------------------------------------------------------------------
    */

    // Export Excel
    Route::get('/riwayat/export', [
        HseReportExportController::class,
        'export',
    ])->name('reports.export');

    // Export PDF
    Route::get('/riwayat/export/pdf', [
        HseReportPdfExportController::class,
        'export',
    ])->name('reports.export.pdf');


    /*
    |--------------------------------------------------------------------------
    | Evidence / Bukti Kegiatan
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan/{report}/evidence', [
        HseReportController::class,
        'evidence',
    ])->name('reports.evidence');


    /*
    |--------------------------------------------------------------------------
    | Edit dan Hapus Laporan
    |--------------------------------------------------------------------------
    |
    | Khusus Staff Executive.
    | Staff biasa hanya dapat melihat seluruh laporan.
    | Validasi role wajib dilakukan di controller.
    |
    */

    Route::get('/laporan/{report}/edit', [
        HseReportController::class,
        'edit',
    ])->name('reports.edit');

    Route::put('/laporan/{report}', [
        HseReportController::class,
        'update',
    ])->name('reports.update');

    Route::delete('/laporan/{report}', [
        HseReportController::class,
        'destroy',
    ])->name('reports.destroy');

});