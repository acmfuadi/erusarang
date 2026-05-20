<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ControlPanelController;
use App\Http\Controllers\LegalConsultationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - E-RUSARANG
|--------------------------------------------------------------------------
*/

// 1. Home
Route::get('/', [LandingPageController::class, 'index'])->name('home');

// 2. Profil Group
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/sejarah', [LandingPageController::class, 'sejarah'])->name('sejarah');
    Route::get('/visi-misi', [LandingPageController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/struktur-organisasi', [LandingPageController::class, 'struktur'])->name('struktur');
    Route::get('/pimpinan', [LandingPageController::class, 'pimpinan'])->name('pimpinan');
    Route::get('/sarana-prasarana', [LandingPageController::class, 'sarana'])->name('sarana');
});

// 3. Layanan Group
Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/kunjungan', [LandingPageController::class, 'kunjungan'])->name('kunjungan');
    
    // --- PENGADUAN ---
    Route::get('/pengaduan', [LandingPageController::class, 'pengaduan'])->name('pengaduan');
    Route::post('/pengaduan/store', [LandingPageController::class, 'storePengaduan'])->name('pengaduan.store');
    
    // Bantuan Hukum & Navigasi Internalnya
    Route::prefix('bantuan-hukum')->group(function () {
        Route::get('/', [LandingPageController::class, 'bantuanHukum'])->name('bantuan-hukum');
        
        // --- SEKSI KONSULTASI HUKUM ---
        Route::get('/konsultasi', [LandingPageController::class, 'konsultasiHukum'])->name('konsultasi-hukum');
        Route::post('/konsultasi/store', [LegalConsultationController::class, 'store'])->name('konsultasi.store');
        
        // --- SEKSI PENDAMPINGAN HUKUM ---
        Route::get('/pendampingan', [LandingPageController::class, 'pendampinganHukum'])->name('pendampingan-hukum');
        
        /**
         * OPSI A: Menghapus titik di depan nama.
         * Nama rute menjadi: layanan.pendampingan.store
         */
        Route::post('/pendampingan/store', [LandingPageController::class, 'storePendampingan'])->name('pendampingan.store');
        
        Route::get('/monitoring', [LandingPageController::class, 'monitoringBantuan'])->name('monitoring-bantuan');
    });
    
    // Integrasi
    Route::get('/hak-integrasi', [LandingPageController::class, 'integrasi'])->name('integrasi');
    Route::post('/cek-status-keluarga', [LandingPageController::class, 'verifyFamily'])->name('verify-family');
});

// 4. Pembinaan Group, Berita, dll (Tetap sama)
Route::prefix('pembinaan')->name('pembinaan.')->group(function () {
    Route::get('/kepribadian', [LandingPageController::class, 'kepribadian'])->name('kepribadian');
    Route::get('/kemandirian', [LandingPageController::class, 'kemandirian'])->name('kemandirian');
    Route::get('/kegiatan-kerja', [LandingPageController::class, 'kegiatanKerja'])->name('kegiatan-kerja');
});

Route::prefix('berita')->name('berita.')->group(function () {
    Route::get('/', [LandingPageController::class, 'news'])->name('index');
    Route::get('/{slug}', [LandingPageController::class, 'newsShow'])->name('show');
});

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/control-panel/detail', [ControlPanelController::class, 'detail'])->name('control-panel.detail');

Route::get('/kontak', [LandingPageController::class, 'kontak'])->name('kontak');
Route::get('/prasyarat', [LandingPageController::class, 'prasyarat'])->name('prasyarat');
Route::get('/privasi', [LandingPageController::class, 'privasi'])->name('privasi');
Route::get('/inventaris/download', [LandingPageController::class, 'downloadInventaris'])->name('inventaris.download');

Route::middleware(['auth'])->group(function () {
    Route::get('/siap/dashboard', [LandingPageController::class, 'siapDashboard'])->name('siap.dashboard');
});