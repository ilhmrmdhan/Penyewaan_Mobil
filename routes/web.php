<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\SewaController;
use App\Http\Controllers\Admin\DetailPenyewaanController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Customer\CustomerPortalController;
use App\Http\Controllers\Auth\UnifiedAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [HomeController::class, 'landing'])->name('landing');

// ============================================
// UNIFIED LOGIN (Customer & Admin)
// ============================================
Route::get('/login', [UnifiedAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [UnifiedAuthController::class, 'login'])->name('unified.login');
Route::post('/logout', [UnifiedAuthController::class, 'logout'])->name('unified.logout');

// ============================================
// ADMIN AUTH & ROUTES
// ============================================
Route::prefix('admin')->group(function () {
    // Admin Auth (keep separate routes for direct access)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Admin Protected Routes
    Route::middleware('auth:admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('admin.dashboard');

        // Customer CRUD
        Route::resource('customer', CustomerController::class);

        // Mobil CRUD
        Route::resource('mobil', MobilController::class);
        Route::patch('/mobil/{mobil}/update-status', [MobilController::class, 'updateStatus'])->name('mobil.updateStatus');

        // Sewa CRUD
        Route::resource('sewa', SewaController::class);
        Route::get('/sewa/{no_kwitansi}/detail', [SewaController::class, 'detail'])->name('sewa.detail');
        Route::get('/sewa/{no_kwitansi}/cetak', [SewaController::class, 'cetak'])->name('sewa.cetak');
        Route::patch('/sewa/{no_kwitansi}/status', [SewaController::class, 'updateStatus'])->name('sewa.updateStatus');
        Route::post('/sewa/{no_kwitansi}/upload-bukti', [SewaController::class, 'uploadBukti'])->name('sewa.uploadBukti');
        Route::get('/riwayat-pesanan', [SewaController::class, 'riwayat'])->name('sewa.riwayat');

        // Detail Penyewaan
        Route::resource('detail-penyewaan', DetailPenyewaanController::class)->except(['index', 'show', 'create']);
    });
});

// ============================================
// CUSTOMER AUTH & ROUTES
// ============================================
Route::prefix('customer')->group(function () {
    // Customer Auth (Guest only)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
        Route::post('/login', [CustomerAuthController::class, 'login']);
        Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
        Route::post('/register', [CustomerAuthController::class, 'register']);
    });

    // Customer Protected Routes
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
        
        // Dashboard
        Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('customer.dashboard');
        
        // Katalog
        Route::get('/katalog', [CustomerPortalController::class, 'katalog'])->name('customer.katalog');
        
        // Pesanan
        Route::get('/pesanan', [CustomerPortalController::class, 'pesanan'])->name('customer.pesanan');
        Route::get('/pesanan/create', [CustomerPortalController::class, 'createPesanan'])->name('customer.pesanan.create');
        Route::post('/pesanan', [CustomerPortalController::class, 'storePesanan'])->name('customer.pesanan.store');
        Route::get('/pesanan/{no_kwitansi}', [CustomerPortalController::class, 'showPesanan'])->name('customer.pesanan.show');
        Route::post('/pesanan/{no_kwitansi}/bayar', [CustomerPortalController::class, 'uploadPembayaran'])->name('customer.pesanan.bayar');
        Route::patch('/pesanan/{no_kwitansi}/cancel', [CustomerPortalController::class, 'cancelPesanan'])->name('customer.pesanan.cancel');
        Route::get('/pesanan/{no_kwitansi}/cetak', [CustomerPortalController::class, 'cetak'])->name('customer.pesanan.cetak');
        
        // Riwayat
        Route::get('/riwayat', [CustomerPortalController::class, 'riwayat'])->name('customer.riwayat');
    });
});
