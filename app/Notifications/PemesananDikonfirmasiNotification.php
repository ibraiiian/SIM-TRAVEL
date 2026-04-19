<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Pemesanan;

class PemesananDikonfirmasiNotification extends Notification
{
    use Queueable;

    protected $pemesanan;

    public function __construct(Pemesanan $pemesanan)
    {
        $this->pemesanan = $pemesanan;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'pemesanan_id' => $this->pemesanan->id,
            'no_booking' => $this->pemesanan->no_booking,
            'pesan' => 'Pemesanan ' . $this->pemesanan->no_booking . ' telah dikonfirmasi! Tiket Anda siap diunduh.',
            'url' => route('pemesanan.show', $this->pemesanan->id),
            'icon' => 'check_circle',
            'tipe' => 'pemesanan_dikonfirmasi',
        ];
    }
}
