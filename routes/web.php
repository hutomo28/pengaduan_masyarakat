<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasyarakatAuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\PengaduanAdminController;
use App\Http\Controllers\Admin\LaporanAdminController;
use App\Http\Controllers\Petugas\DashboardPetugasController;
use App\Http\Controllers\Petugas\PengaduanPetugasController;
// Auth (register & login)
Route::get('/register', [MasyarakatAuthController::class, 'showRegister'])->name('masyarakat.register');
Route::post('/register', [MasyarakatAuthController::class, 'register']);
Route::get('/login', [MasyarakatAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [MasyarakatAuthController::class, 'login']);
Route::post('/logout', [MasyarakatAuthController::class, 'logout'])->name('masyarakat.logout');

// Protected (hanya masyarakat yang login)
Route::middleware('auth:masyarakat')->group(function () {
    Route::get('/', [PengaduanController::class, 'index'])->name('masyarakat');
    Route::post('/', [PengaduanController::class, 'store'])->name('pengaduan.store');
});


Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AuthController::class, 'login'])->name('admin.login.process');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth:petugas')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

     // CRUD Petugas (pakai modal di index.blade)
    Route::get('petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::post('petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::put('petugas/{id}', [PetugasController::class, 'update'])->name('petugas.update');
    Route::delete('petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');

     // 🔹 Verifikasi & Tanggapan
    Route::get('pengaduan', [PengaduanAdminController::class, 'index'])->name('admin.pengaduan');
    Route::put('pengaduan/{id}/verifikasi', [PengaduanAdminController::class, 'verifikasi'])->name('admin.pengaduan.verifikasi');
    Route::post('pengaduan/{id}/tanggapan', [PengaduanAdminController::class, 'tanggapan'])->name('admin.pengaduan.tanggapan');


        // Laporan (PDF & Excel)
    Route::get('laporan', [App\Http\Controllers\Admin\LaporanAdminController::class,'index'])->name('admin.laporan');
    Route::get('laporan/pdf', [App\Http\Controllers\Admin\LaporanAdminController::class,'exportPDF'])->name('admin.laporan.pdf');
    Route::get('laporan/excel', [App\Http\Controllers\Admin\LaporanAdminController::class,'exportExcel'])->name('admin.laporan.excel');

    });
});

Route::prefix('petugas')->group(function () {
    // Login Petugas
    Route::get('login', [AuthController::class,'showLoginPetugas'])->name('petugas.login');
    Route::post('login', [AuthController::class,'loginPetugas'])->name('petugas.login.process');
    Route::post('logout', [AuthController::class,'logoutPetugas'])->name('petugas.logout');

    // Protected (hanya petugas login)
    Route::middleware('auth:petugas')->group(function () {
        Route::get('dashboard', [DashboardPetugasController::class,'index'])->name('petugas.dashboard');
        //
    Route::get('pengaduan', [PengaduanPetugasController::class, 'index'])->name('petugas.pengaduan');
    Route::put('pengaduan/{id}/verifikasi', [PengaduanPetugasController::class, 'verifikasi'])->name('petugas.pengaduan.verifikasi');
    Route::post('pengaduan/{id}/tanggapan', [PengaduanPetugasController::class, 'tanggapan'])->name('petugas.pengaduan.tanggapan');
    });
});
