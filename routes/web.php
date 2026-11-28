<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanPdfController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TahapSpjController;
use App\Http\Controllers\UserAccountController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::get('/lupa-kata-sandi', [UserAccountController::class, 'showRecoveryForm'])->name('password.request');
    Route::post('/lupa-kata-sandi/verifikasi', [UserAccountController::class, 'verifyRecoveryCode'])->name('password.recovery.verify');
    Route::post('/lupa-kata-sandi/reset', [UserAccountController::class, 'resetForgottenPassword'])->name('password.recovery.reset');
    Route::post('/lupa-kata-sandi/batal', [UserAccountController::class, 'cancelPasswordRecovery'])->name('password.recovery.cancel');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
    Route::get('/akun', [UserAccountController::class, 'index'])->name('akun.index');
    Route::get('/akun/kata-sandi', fn () => redirect()->route('akun.index'))->name('akun.password.redirect');
    Route::put('/akun/pengaturan-awal', [UserAccountController::class, 'setupSecurity'])->name('akun.security.setup');
    Route::put('/akun/kata-sandi', [UserAccountController::class, 'updatePassword'])->name('akun.password.update');
    Route::put('/akun/kode-pemulihan', [UserAccountController::class, 'updateRecoveryCode'])->name('akun.recovery.update');
    Route::middleware('account.manager')->prefix('akun')->name('akun.')->group(function () {
        Route::post('/', [UserAccountController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserAccountController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserAccountController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserAccountController::class, 'destroy'])->name('destroy');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:perangkat_desa,sekretaris_desa,kepala_desa')->prefix('arsip')->name('kegiatan.arsip.')->group(function () {
        Route::get('/', [KegiatanController::class, 'completedIndex'])->name('index');
        Route::get('/{kegiatan}', [KegiatanController::class, 'completedShow'])->name('show');
    });
    Route::post('/kegiatan/{kegiatan}/arsipkan', [KegiatanController::class, 'finishSpj'])->middleware('role:perangkat_desa')->name('kegiatan.arsip.archive');
    Route::post('/kegiatan/{kegiatan}/buka-dari-arsip', [KegiatanController::class, 'reopenSpj'])->middleware('role:perangkat_desa')->name('kegiatan.arsip.reopen');

    Route::middleware('role:perangkat_desa,sekretaris_desa,kepala_desa')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/kegiatan', [LaporanController::class, 'activity'])->name('kegiatan');
        Route::get('/kegiatan/pdf/lihat', [LaporanController::class, 'viewActivityPdf'])->name('kegiatan.pdf.view');
        Route::get('/kegiatan/pdf', [LaporanController::class, 'downloadActivity'])->name('kegiatan.pdf');
        Route::get('/bulanan', [LaporanController::class, 'monthly'])->name('bulanan');
        Route::get('/bulanan/pdf/lihat', [LaporanController::class, 'viewMonthlyPdf'])->name('bulanan.pdf.view');
        Route::get('/bulanan/pdf', [LaporanController::class, 'downloadMonthly'])->name('bulanan.pdf');
        Route::get('/tahunan', [LaporanController::class, 'annual'])->name('tahunan');
        Route::get('/tahunan/pdf/lihat', [LaporanController::class, 'viewAnnualPdf'])->name('tahunan.pdf.view');
        Route::get('/tahunan/pdf', [LaporanController::class, 'downloadAnnual'])->name('tahunan.pdf');
    });

    Route::middleware('role:perangkat_desa,sekretaris_desa')->group(function () {
        Route::get('/kegiatan/{kegiatan}/tahapan-spj', [TahapSpjController::class, 'show'])->name('tahapan-spj.show');
        Route::post('/kegiatan/{kegiatan}/tahapan', [TahapSpjController::class, 'storeStage'])->middleware('role:perangkat_desa')->name('tahapan-spj.stage.store');
        Route::put('/kegiatan/{kegiatan}/tahapan/{tahap}', [TahapSpjController::class, 'updateStage'])->middleware('role:perangkat_desa')->name('tahapan-spj.stage.update');
        Route::post('/kegiatan/{kegiatan}/tahapan/{tahap}/jenis-belanja', [TahapSpjController::class, 'saveAllocation'])->middleware('role:perangkat_desa')->name('tahapan-spj.allocation.store');
        Route::delete('/kegiatan/{kegiatan}/tahapan/{tahap}/jenis-belanja/{alokasi}', [TahapSpjController::class, 'destroyAllocation'])->middleware('role:perangkat_desa')->name('tahapan-spj.allocation.destroy');
        Route::post('/kegiatan/{kegiatan}/tahapan/{tahap}/pdf', [TahapSpjController::class, 'storePdf'])->middleware('role:perangkat_desa')->name('tahapan-spj.pdf.store');
        Route::delete('/kegiatan/{kegiatan}/tahapan/{tahap}/pdf', [TahapSpjController::class, 'destroyGeneralPdf'])->middleware('role:perangkat_desa')->name('tahapan-spj.pdf.destroy');
        Route::delete('/kegiatan/{kegiatan}/tahapan/{tahap}/jenis-belanja/{dokumen}/pdf', [TahapSpjController::class, 'destroyExpensePdf'])->middleware('role:perangkat_desa')->name('tahapan-spj.realisasi.pdf.destroy');
        Route::post('/kegiatan/{kegiatan}/tahapan/{tahap}/foto', [TahapSpjController::class, 'storePhotos'])->middleware('role:perangkat_desa')->name('tahapan-spj.photo.store');
        Route::delete('/kegiatan/{kegiatan}/tahapan/{tahap}/foto/{foto}', [TahapSpjController::class, 'destroyPhoto'])->middleware('role:perangkat_desa')->name('tahapan-spj.photo.destroy');
        Route::put('/kegiatan/{kegiatan}/tahapan/{tahap}/foto/{foto}', [TahapSpjController::class, 'replacePhoto'])->middleware('role:perangkat_desa')->name('tahapan-spj.photo.replace');
        Route::post('/kegiatan/{kegiatan}/tahapan/{tahap}/dokumen/{dokumen}/verifikasi', [TahapSpjController::class, 'verify'])->middleware('role:sekretaris_desa')->name('tahapan-spj.verify');
        Route::post('/kegiatan/{kegiatan}/tahapan/{tahap}/dokumen/{dokumen}/batalkan-verifikasi', [TahapSpjController::class, 'cancelVerification'])->middleware('role:sekretaris_desa')->name('tahapan-spj.verify.cancel');
        Route::post('/kegiatan/{kegiatan}/tahapan/{tahap}/realisasi/{realisasi}/validasi', [TahapSpjController::class, 'verifyRealisasi'])->middleware('role:sekretaris_desa')->name('tahapan-spj.realisasi.verify');
        Route::post('/kegiatan/{kegiatan}/tahapan/{tahap}/realisasi/{realisasi}/batalkan-validasi', [TahapSpjController::class, 'cancelRealisasiVerification'])->middleware('role:sekretaris_desa')->name('tahapan-spj.realisasi.verify.cancel');
    });
    Route::middleware('role:perangkat_desa,sekretaris_desa,kepala_desa')->group(function () {
        Route::get('/kegiatan/{kegiatan}/tahapan/{tahap}/dokumen/{dokumen}/lihat', [TahapSpjController::class, 'viewPdf'])->name('tahapan-spj.pdf.view');
        Route::get('/kegiatan/{kegiatan}/tahapan/{tahap}/dokumen/{dokumen}/unduh', [TahapSpjController::class, 'downloadPdf'])->name('tahapan-spj.pdf.download');
        Route::get('/kegiatan/{kegiatan}/tahapan/{tahap}/realisasi/{realisasi}/lihat', [TahapSpjController::class, 'viewRealisasiPdf'])->name('tahapan-spj.realisasi.pdf.view');
        Route::get('/kegiatan/{kegiatan}/tahapan/{tahap}/realisasi/{realisasi}/unduh', [TahapSpjController::class, 'downloadRealisasiPdf'])->name('tahapan-spj.realisasi.pdf.download');
        Route::get('/kegiatan/{kegiatan}/tahapan/{tahap}/foto/{foto}', [TahapSpjController::class, 'viewPhoto'])->name('tahapan-spj.photo.view');
        Route::get('/kegiatan/{kegiatan}/tahapan/{tahap}/foto/{foto}/download', [TahapSpjController::class, 'downloadPhoto'])->name('tahapan-spj.photo.download');
    });
    Route::middleware('role:kepala_desa')->prefix('kades')->name('kades.')->group(function () {
        Route::get('/paket-spj', [TahapSpjController::class, 'kadesIndex'])->name('paket.index');
        Route::get('/paket-spj/{kegiatan}', [TahapSpjController::class, 'kadesShow'])->name('paket.show');
        Route::post('/paket-spj/{kegiatan}/tahap/{tahap}/keputusan', [TahapSpjController::class, 'decideByKades'])->name('paket.decide');
        Route::get('/paket-spj/{kegiatan}/pdf', [KegiatanPdfController::class, 'viewReadyStages'])->name('paket.pdf.view');
        Route::get('/paket-spj/{kegiatan}/pdf/download', [KegiatanPdfController::class, 'downloadReadyStages'])->name('paket.pdf.download');
    });
    Route::middleware('role:sekretaris_desa')->prefix('sekdes')->name('sekdes.')->group(function () {
        Route::get('/verifikasi', [TahapSpjController::class, 'reviewIndex'])->name('review.index');
    });

    Route::middleware('role:perangkat_desa')->group(function () {
        Route::resource('kegiatan', KegiatanController::class);
    });
});
