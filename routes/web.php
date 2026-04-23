<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [App\Http\Controllers\JadwalController::class, 'index'])->name('jadwal.index');

    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifikasi
    Route::get('/notifikasi', function () {
        $notifications = auth()->user()->notifications()->paginate(20);
        return view('notifikasi.index', compact('notifications'));
    })->name('notifikasi.index');

    Route::get('/notifikasi/{id}/baca', function ($id) {
        $notif = auth()->user()->notifications()->findOrFail($id);
        $notif->markAsRead();
        return redirect($notif->data['url'] ?? route('dashboard'));
    })->name('notifikasi.baca');

    Route::post('/notifikasi/baca-semua', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    })->name('notifikasi.baca.semua');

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

        // Laporan Routes
        Route::get('/laporan/pemesanan', [App\Http\Controllers\LaporanController::class, 'pemesanan'])->name('laporan.pemesanan');
        Route::get('/laporan/pendapatan', [App\Http\Controllers\LaporanController::class, 'pendapatan'])->name('laporan.pendapatan');
        Route::get('/laporan/export/excel', [App\Http\Controllers\LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
        Route::get('/laporan/export/pdf', [App\Http\Controllers\LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
        Route::resource('jadwal', App\Http\Controllers\JadwalController::class)->except(['index', 'show']);
        Route::post('jadwal/{jadwal}/duplicate', [App\Http\Controllers\JadwalController::class, 'duplicate'])->name('jadwal.duplicate');
        Route::put('/pemesanan/{pemesanan}/konfirmasi', [App\Http\Controllers\PemesananController::class, 'konfirmasi'])->name('pemesanan.konfirmasi');
        Route::put('/pemesanan/{pemesanan}/selesai', [App\Http\Controllers\PemesananController::class, 'selesai'])->name('pemesanan.selesai');
        Route::put('/jadwal/{jadwal}/selesai', [App\Http\Controllers\JadwalController::class, 'selesaiJadwal'])->name('jadwal.selesai');
    });

    // Jadwal show HARUS setelah resource agar /jadwal/create tidak tertangkap oleh {jadwal}
    Route::get('/jadwal/{jadwal}', [App\Http\Controllers\JadwalController::class, 'show'])->name('jadwal.show');

    // Route khusus Super Admin
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('user', App\Http\Controllers\UserController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
