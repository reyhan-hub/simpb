<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProcurementItemController;
use App\Http\Controllers\ProfileController;

// Rute untuk halaman profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Dashboard route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Logout route
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    
    // Vendor resource route
    Route::resource('vendors', VendorController::class);
    
    // Procurement resource route
    Route::resource('procurements', ProcurementController::class);

    // Laporan Pengadaan (Reports)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportPDF'])->name('reports.export');

    // Kelompokkan rute pengadaan dan item pengadaan
    Route::prefix('procurements')->name('procurements.')->group(function() {
        // Daftar pengadaan
        Route::get('/', [ProcurementController::class, 'index'])->name('index');
        
        // Melihat daftar item dalam pengadaan
        Route::get('{procurement_id}/items', [ProcurementItemController::class, 'index'])->name('items.index');

        // Menyimpan pengadaan
        Route::post('/', [ProcurementController::class, 'store'])->name('store');

        // Hapus item dari pengadaan
        Route::delete('{procurement_id}/items/{item_id}', [ProcurementItemController::class, 'destroy'])->name('items.destroy');    
    });
});

// Route untuk halaman depan (dashboard) yang tidak memerlukan autentikasi
Route::get('/', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// Mengimpor file auth routes (login, register, dll.)
require __DIR__.'/auth.php';
