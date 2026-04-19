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

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route untuk Admin (Super Admin & Admin Operasional)
    Route::middleware('role:super_admin,admin_operasional')->group(function () {
        Route::resource('rute', App\Http\Controllers\RuteController::class);
        Route::resource('armada', App\Http\Controllers\ArmadaController::class);
        Route::resource('jadwal', App\Http\Controllers\JadwalController::class)->except(['index', 'show']);
        Route::post('jadwal/{jadwal}/duplicate', [App\Http\Controllers\JadwalController::class, 'duplicate'])->name('jadwal.duplicate');
    });

    // Route khusus Super Admin
    Route::middleware('role:super_admin')->group(function () {
        // Route Kelola User akan diletakkan di sini
    });
});

require __DIR__.'/auth.php';
