<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ChecklistKegiatanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenSpjController;
use App\Http\Controllers\FotoDokumentasiController;
use App\Http\Controllers\KegiatanPdfController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KegiatanJenisBelanjaController;
use App\Http\Controllers\Master\BidangController;
use App\Http\Controllers\Master\JenisBelanjaController;
use App\Http\Controllers\Master\TemplateKelengkapanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kegiatan/{kegiatan}/dokumen-keseluruhan/view', [KegiatanPdfController::class, 'view'])
        ->name('kegiatan.pdf-keseluruhan.view');
    Route::get('/kegiatan/{kegiatan}/dokumen-keseluruhan/download', [KegiatanPdfController::class, 'download'])
        ->name('kegiatan.pdf-keseluruhan.download');

    Route::prefix('master')->name('master.')->group(function () {
        Route::resource('bidang', BidangController::class);
        Route::resource('jenis-belanja', JenisBelanjaController::class);
        Route::resource('template-kelengkapan', TemplateKelengkapanController::class);
    });

    // Tahap 9: Dokumentasi Foto Kegiatan & Gallery
    Route::post('/kegiatan/{kegiatan}/foto', [FotoDokumentasiController::class, 'store'])
        ->name('foto.store');
    Route::post('/kegiatan/{kegiatan}/tahap-dokumentasi', [FotoDokumentasiController::class, 'storeTahap'])
        ->name('tahap-dokumentasi.store');
    Route::put('/kegiatan/{kegiatan}/foto/{foto}', [FotoDokumentasiController::class, 'update'])
        ->name('foto.update');
    Route::get('/kegiatan/{kegiatan}/foto/{foto}/view', [FotoDokumentasiController::class, 'show'])
        ->name('foto.view');
    Route::get('/kegiatan/{kegiatan}/foto/{foto}/download', [FotoDokumentasiController::class, 'download'])
        ->name('foto.download');
    Route::delete('/kegiatan/{kegiatan}/foto/{foto}', [FotoDokumentasiController::class, 'destroy'])
        ->name('foto.destroy');

    // Tahap 8: Upload Dokumen SPJ & Secure Document Access
    Route::post('/kegiatan/{kegiatan}/checklist/{checklist}/dokumen', [DokumenSpjController::class, 'store'])
        ->name('dokumen.store');
    Route::get('/kegiatan/{kegiatan}/dokumen/{dokumen}/view', [DokumenSpjController::class, 'show'])
        ->name('dokumen.view');
    Route::get('/kegiatan/{kegiatan}/dokumen/{dokumen}/download', [DokumenSpjController::class, 'download'])
        ->name('dokumen.download');
    Route::put('/kegiatan/{kegiatan}/dokumen/{dokumen}', [DokumenSpjController::class, 'update'])
        ->name('dokumen.update');
    Route::delete('/kegiatan/{kegiatan}/dokumen/{dokumen}', [DokumenSpjController::class, 'destroy'])
        ->name('dokumen.destroy');

    // Tahap 7: Checklist SPJ & Automatic Progress Calculation
    Route::get('/kegiatan/{kegiatan}/checklist', [ChecklistKegiatanController::class, 'index'])
        ->name('checklist.index');
    Route::patch('/kegiatan/{kegiatan}/checklist/{checklist}', [ChecklistKegiatanController::class, 'update'])
        ->name('checklist.update');

    // Tahap 6: Alokasi Jenis Belanja & Auto-Generate Checklist
    Route::get('/kegiatan/{kegiatan}/jenis-belanja', [KegiatanJenisBelanjaController::class, 'index'])
        ->name('kegiatan.jenis-belanja.index');
    Route::post('/kegiatan/{kegiatan}/jenis-belanja', [KegiatanJenisBelanjaController::class, 'store'])
        ->name('kegiatan.jenis-belanja.store');
    Route::delete('/kegiatan/{kegiatan}/jenis-belanja/{kegiatanJenisBelanja}', [KegiatanJenisBelanjaController::class, 'destroy'])
        ->name('kegiatan.jenis-belanja.destroy');

    // Tahap 5: Modul Kegiatan Desa
    Route::post('/kegiatan/{kegiatan}/archive', [KegiatanController::class, 'toggleArchive'])
        ->name('kegiatan.archive');
    Route::resource('kegiatan', KegiatanController::class);
});
