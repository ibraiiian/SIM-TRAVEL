<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Jadwal;
use Carbon\Carbon;

class UpdateStatusJadwal extends Command
{
    protected $signature = 'jadwal:update-status';
    protected $description = 'Update status jadwal & pemesanan secara otomatis (selesai, penuh, tersedia)';

    public function handle()
    {
        $sekarang = now(); // Asia/Jakarta timezone (set di config/app.php)
        $today = $sekarang->toDateString();

        // ═══════════════════════════════════════
        // 1. AUTO SELESAI: jadwal yang jam_tiba + 30 menit sudah terlewat
        // ═══════════════════════════════════════
        $jadwalAktif = Jadwal::whereIn('status', ['tersedia', 'penuh'])
            ->whereNotNull('tanggal_berangkat')
            ->get();

        $jumlahSelesai = 0;

        foreach ($jadwalAktif as $jadwal) {
            $tanggal = $jadwal->tanggal_berangkat;

            if ($jadwal->jam_tiba) {
                // Gabungkan tanggal + jam_tiba
                $waktuSelesai = Carbon::parse($tanggal . ' ' . $jadwal->jam_tiba);
                // Toleransi 30 menit setelah jam tiba
                if ($sekarang->greaterThan($waktuSelesai->addMinutes(30))) {
                    $jadwal->update(['status' => 'selesai']);

                    // Update semua pemesanan terkonfirmasi di jadwal ini
                    $jadwal->pemesanans()
                        ->where('status', 'terkonfirmasi')
                        ->update(['status' => 'selesai']);

                    $jumlahSelesai++;
                }
            } else {
                // Tidak ada jam_tiba → fallback: selesai jika tanggal sudah lewat
                if (Carbon::parse($tanggal)->lt(Carbon::today())) {
                    $jadwal->update(['status' => 'selesai']);

                    $jadwal->pemesanans()
                        ->where('status', 'terkonfirmasi')
                        ->update(['status' => 'selesai']);

                    $jumlahSelesai++;
                }
            }
        }

        // ═══════════════════════════════════════
        // 2. Sisa kursi = 0 AND status = tersedia → penuh
        // ═══════════════════════════════════════
        Jadwal::where('sisa_kursi', '<=', 0)
            ->where('status', 'tersedia')
            ->update(['status' => 'penuh']);

        // ═══════════════════════════════════════
        // 3. Sisa kursi > 0 AND status = penuh → tersedia
        // ═══════════════════════════════════════
        Jadwal::where('sisa_kursi', '>', 0)
            ->where('status', 'penuh')
            ->update(['status' => 'tersedia']);

        $this->info("Status jadwal diperbarui. {$jumlahSelesai} jadwal ditandai selesai.");
    }
}
