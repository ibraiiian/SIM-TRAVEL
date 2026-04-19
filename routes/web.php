<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [App\Http\Controllers\JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/{jadwal}', [App\Http\Controllers\JadwalController::class, 'show'])->name('jadwal.show');

    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pemesanan (Dapat diakses user yang sudah login)
    Route::get('/pemesanan', [App\Http\Controllers\PemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/cari', [App\Http\Controllers\PemesananController::class, 'search'])->name('pemesanan.cari');
    Route::get('/pemesanan/buat/{jadwal}', [App\Http\Controllers\PemesananController::class, 'create'])->name('pemesanan.create');
    Route::post('/pemesanan', [App\Http\Controllers\PemesananController::class, 'store'])->name('pemesanan.store');
    Route::get('/pemesanan/{pemesanan}', [App\Http\Controllers\PemesananController::class, 'show'])->name('pemesanan.show');
    Route::put('/pemesanan/{pemesanan}/batal', [App\Http\Controllers\PemesananController::class, 'batal'])->name('pemesanan.batal');
    Route::get('/pemesanan/{pemesanan}/tiket', [App\Http\Controllers\PemesananController::class, 'tiket'])->name('pemesanan.tiket');

    // Route untuk Admin (Super Admin & Admin Operasional)
    Route::middleware('role:super_admin,admin_operasional')->group(function () {
        Route::resource('rute', App\Http\Controllers\RuteController::class);
        Route::resource('armada', App\Http\Controllers\ArmadaController::class);
        Route::resource('jadwal', App\Http\Controllers\JadwalController::class)->except(['index', 'show']);
        Route::post('jadwal/{jadwal}/duplicate', [App\Http\Controllers\JadwalController::class, 'duplicate'])->name('jadwal.duplicate');
        Route::put('/pemesanan/{pemesanan}/konfirmasi', [App\Http\Controllers\PemesananController::class, 'konfirmasi'])->name('pemesanan.konfirmasi');
    });

    // Route khusus Super Admin
    Route::middleware('role:super_admin')->group(function () {
        // Route Kelola User akan diletakkan di sini
    });
});

require __DIR__.'/auth.php';
