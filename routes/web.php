<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiPeminjamanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Laporan PDF (admin melihat semua transaksi, anggota hanya miliknya sendiri)
    Route::get('/laporan/pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.pdf');

    // Halaman khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

        Route::resource('peralatan', PeralatanController::class)->except(['show']);

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/transaksi', [TransaksiPeminjamanController::class, 'adminIndex'])->name('transaksi.index');
            Route::get('/transaksi/create', [TransaksiPeminjamanController::class, 'adminCreate'])->name('transaksi.create');
            Route::post('/transaksi', [TransaksiPeminjamanController::class, 'adminStore'])->name('transaksi.store');
            Route::get('/transaksi/{transaksi}/edit', [TransaksiPeminjamanController::class, 'adminEdit'])->name('transaksi.edit');
            Route::put('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'adminUpdate'])->name('transaksi.update');
            Route::patch('/transaksi/{transaksi}/kembalikan', [TransaksiPeminjamanController::class, 'adminKembalikan'])->name('transaksi.kembalikan');
            Route::delete('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'adminDestroy'])->name('transaksi.destroy');
        });
    });

    // Halaman khusus Anggota
    Route::middleware('role:anggota')->prefix('anggota')->name('anggota.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'anggota'])->name('dashboard');
        Route::get('/peralatan', [PeralatanController::class, 'katalog'])->name('peralatan');

        Route::get('/transaksi', [TransaksiPeminjamanController::class, 'anggotaIndex'])->name('transaksi.index');
        Route::get('/transaksi/create', [TransaksiPeminjamanController::class, 'anggotaCreate'])->name('transaksi.create');
        Route::post('/transaksi', [TransaksiPeminjamanController::class, 'anggotaStore'])->name('transaksi.store');
        Route::get('/transaksi/{transaksi}/edit', [TransaksiPeminjamanController::class, 'anggotaEdit'])->name('transaksi.edit');
        Route::put('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'anggotaUpdate'])->name('transaksi.update');
        Route::patch('/transaksi/{transaksi}/kembalikan', [TransaksiPeminjamanController::class, 'anggotaKembalikan'])->name('transaksi.kembalikan');
        Route::delete('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'anggotaDestroy'])->name('transaksi.destroy');
    });
});

require __DIR__.'/auth.php';
