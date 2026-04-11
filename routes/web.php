<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\PaketLayananController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\PetaController;



// Redirect root ke login
Route::get('/', fn() => redirect()->route('login'));

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Admin routes (protected)

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Pelanggan
        Route::get('/pelanggan', [PelangganController::class, 'index'])
            ->name('pelanggan.index');
        Route::get('/pelanggan/{user}', [PelangganController::class, 'show'])
            ->name('pelanggan.show');
        Route::post('/pelanggan/{user}/toggle', [PelangganController::class, 'toggleStatus'])
            ->name('pelanggan.toggle');

        // Karyawan
        Route::get('/karyawan', [KaryawanController::class, 'index'])
            ->name('karyawan.index');
        Route::get('/karyawan/tambah', [KaryawanController::class, 'create'])
            ->name('karyawan.create');
        Route::post('/karyawan', [KaryawanController::class, 'store'])
            ->name('karyawan.store');
        Route::get('/karyawan/{user}/edit', [KaryawanController::class, 'edit'])
            ->name('karyawan.edit');
        Route::put('/karyawan/{user}', [KaryawanController::class, 'update'])
            ->name('karyawan.update');
        Route::post('/karyawan/{user}/toggle', [KaryawanController::class, 'toggleStatus'])
            ->name('karyawan.toggle');
        Route::delete('/karyawan/{user}', [KaryawanController::class, 'destroy'])
            ->name('karyawan.destroy');

        // Paket Layanan
        Route::get('/paket', [PaketLayananController::class, 'index'])
            ->name('paket.index');
        Route::get('/paket/tambah', [PaketLayananController::class, 'create'])
            ->name('paket.create');
        Route::post('/paket', [PaketLayananController::class, 'store'])
            ->name('paket.store');
        Route::get('/paket/{paket}/edit', [PaketLayananController::class, 'edit'])
            ->name('paket.edit');
        Route::put('/paket/{paket}', [PaketLayananController::class, 'update'])
            ->name('paket.update');
        Route::post('/paket/{paket}/toggle', [PaketLayananController::class, 'toggleStatus'])
            ->name('paket.toggle');
        Route::delete('/paket/{paket}', [PaketLayananController::class, 'destroy'])
            ->name('paket.destroy');

        // Pesanan
        Route::get('/pesanan', [PesananController::class, 'index'])
            ->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])
            ->name('pesanan.show');
        Route::post('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');

        // Peta Lokasi
        Route::get('/peta', [PetaController::class, 'index'])
            ->name('peta.index');
});

