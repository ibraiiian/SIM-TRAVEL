<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Jadwal;
use Carbon\Carbon;

class UpdateStatusJadwal extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jadwal:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update status jadwal secara otomatis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->toDateString();

        // 1. Jadwal dengan tanggal_berangkat < today AND status = tersedia/penuh -> selesai
        Jadwal::whereNotNull('tanggal_berangkat')
            ->whereDate('tanggal_berangkat', '<', $today)
            ->whereIn('status', ['tersedia', 'penuh'])
            ->update(['status' => 'selesai']);

        // 2. Sisa kursi = 0 AND status = tersedia -> penuh
        Jadwal::where('sisa_kursi', '<=', 0)
            ->where('status', 'tersedia')
            ->update(['status' => 'penuh']);

        // 3. Sisa kursi > 0 AND status = penuh -> tersedia
        Jadwal::where('sisa_kursi', '>', 0)
            ->where('status', 'penuh')
            ->update(['status' => 'tersedia']);

        $this->info('Status jadwal berhasil diperbarui.');
    }
}
