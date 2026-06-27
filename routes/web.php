<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\LayananKtpController;
use App\Http\Controllers\LayananKkController;
use App\Http\Controllers\AktaNikahController;
use App\Http\Controllers\PendataanAnakController;
use App\Http\Controllers\PerubahanNamaController;
use App\Http\Controllers\PartaiPolitikController;
use App\Http\Controllers\AbsensiPegawaiController;
use App\Http\Controllers\AuthController;

// =========================================================================
// 1. PUBLIC ROUTE: Dashboard Overview (Bisa diakses tanpa login - Poin 8)
// =========================================================================
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// =========================================================================
// 2. AUTHENTICATION ROUTES (Pintu Masuk & Keluar Sesi)
// =========================================================================
Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================================================================
// 3. PROTECTED ROUTES: Hanya bisa diakses oleh akun yang sudah Login
// =========================================================================
Route::middleware('auth')->group(function () {

    // --- MANAJEMEN PEGAWAI (Poin 6, 9, & 10) ---
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

    // --- ABSENSI PEGAWAI (Poin 6, 10, & Tarif Baru) ---
    Route::get('/absensi', [AbsensiPegawaiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi/manual', [AbsensiPegawaiController::class, 'storeManual'])->name('absensi.storeManual');
    Route::post('/absensi/bulk', [AbsensiPegawaiController::class, 'storeBulk'])->name('absensi.storeBulk');
    Route::put('/absensi/{id}', [AbsensiPegawaiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{id}', [AbsensiPegawaiController::class, 'destroy'])->name('absensi.destroy');

    // --- LAYANAN KTP (Poin 2, 3, & Limit 3x Ganti) ---
    Route::get('/ktp', [LayananKtpController::class, 'index'])->name('ktp.index');
    Route::post('/ktp/manual', [LayananKtpController::class, 'storeManual'])->name('ktp.storeManual');
    Route::post('/ktp/bulk', [LayananKtpController::class, 'storeBulk'])->name('ktp.storeBulk');
    Route::put('/ktp/{id}', [LayananKtpController::class, 'update'])->name('ktp.update');
    Route::delete('/ktp/{id}', [LayananKtpController::class, 'destroy'])->name('ktp.destroy');

    // --- LAYANAN KK (Poin 1 & Block Parser) ---
    Route::get('/kk', [LayananKkController::class, 'index'])->name('kk.index');
    Route::post('/kk/bulk', [LayananKkController::class, 'storeBulk'])->name('kk.storeBulk');
    Route::put('/kk/{id}', [LayananKkController::class, 'update'])->name('kk.update');
    Route::delete('/kk/{id}', [LayananKkController::class, 'destroy'])->name('kk.destroy');

    // --- AKTA NIKAH (Poin 7 & Block Parser) ---
    Route::get('/nikah', [AktaNikahController::class, 'index'])->name('nikah.index');
    Route::post('/nikah/bulk', [AktaNikahController::class, 'storeBulk'])->name('nikah.storeBulk');
    Route::put('/nikah/{id}', [AktaNikahController::class, 'update'])->name('nikah.update');
    Route::delete('/nikah/{id}', [AktaNikahController::class, 'destroy'])->name('nikah.destroy');

    // --- PENDATAAN ANAK (Poin 6 CRUD Universal) ---
    Route::get('/anak', [PendataanAnakController::class, 'index'])->name('anak.index');
    Route::post('/anak', [PendataanAnakController::class, 'store'])->name('anak.store');
    Route::put('/anak/{id}', [PendataanAnakController::class, 'update'])->name('anak.update');
    Route::delete('/anak/{id}', [PendataanAnakController::class, 'destroy'])->name('anak.destroy');

    // --- PERUBAHAN NAMA (Poin 6 CRUD Universal) ---
    Route::get('/perubahan-nama', [PerubahanNamaController::class, 'index'])->name('nama.index');
    Route::post('/perubahan-nama', [PerubahanNamaController::class, 'store'])->name('nama.store');
    Route::put('/perubahan-nama/{id}', [PerubahanNamaController::class, 'update'])->name('nama.update');
    Route::delete('/perubahan-nama/{id}', [PerubahanNamaController::class, 'destroy'])->name('nama.destroy');

    // --- PARTAI POLITIK (Poin 6 CRUD Universal) ---
    Route::get('/partai', [PartaiPolitikController::class, 'index'])->name('partai.index');
    Route::post('/partai', [PartaiPolitikController::class, 'store'])->name('partai.store');
    Route::put('/partai/{id}', [PartaiPolitikController::class, 'update'])->name('partai.update');
    Route::delete('/partai/{id}', [PartaiPolitikController::class, 'destroy'])->name('partai.destroy');

    // --- EXPORT EXCEL ---
    Route::get('/export', [\App\Http\Controllers\ExportController::class, 'index'])->name('export.index');
    Route::post('/export/process', [\App\Http\Controllers\ExportController::class, 'process'])->name('export.process');

});