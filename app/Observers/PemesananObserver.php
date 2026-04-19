<?php

namespace App\Observers;

use App\Models\Pemesanan;

class PemesananObserver
{
    /**
     * Handle the Pemesanan "updated" event.
     */
    public function updated(Pemesanan $pemesanan): void
    {
        if ($pemesanan->isDirty('status')) {
            $jadwal = $pemesanan->jadwal;
            $oldStatus = $pemesanan->getOriginal('status');
            $newStatus = $pemesanan->status;

            // Jika berubah menjadi terkonfirmasi (dan sebelumnya belum mempengaruhi seat)
            if ($newStatus === 'terkonfirmasi' && $oldStatus !== 'terkonfirmasi') {
                $baru = $jadwal->sisa_kursi - $pemesanan->jumlah_penumpang;
                $baru = max(0, $baru); // Tidak boleh minus
                
                $jadwal->update(['sisa_kursi' => $baru]);

                if ($baru == 0 && $jadwal->status == 'tersedia') {
                    $jadwal->update(['status' => 'penuh']);
                }
            } 
            // Jika berubah menjadi dibatalkan
            elseif ($newStatus === 'dibatalkan') {
                // Hanya kembalikan jika sebelumnya sempat mengurangi sisa kursi
                if (in_array($oldStatus, ['terkonfirmasi', 'lunas'])) {
                    $baru = $jadwal->sisa_kursi + $pemesanan->jumlah_penumpang;
                    $max = $jadwal->armada->kapasitas;
                    $baru = min($max, $baru); // Tidak boleh luhur
                    
                    $jadwal->update(['sisa_kursi' => $baru]);

                    if ($jadwal->status == 'penuh' && $baru > 0) {
                        $jadwal->update(['status' => 'tersedia']);
                    }
                }
            }
        }
    }
}
