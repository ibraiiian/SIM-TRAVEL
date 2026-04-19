<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Pemesanan;

class PemesananDibatalkanNotification extends Notification
{
    use Queueable;

    protected $pemesanan;
    protected $alasan;

    public function __construct(Pemesanan $pemesanan, string $alasan = '')
    {
        $this->pemesanan = $pemesanan;
        $this->alasan = $alasan;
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
            'pesan' => 'Pemesanan ' . $this->pemesanan->no_booking . ' telah dibatalkan.' . ($this->alasan ? ' Alasan: ' . $this->alasan : ''),
            'url' => route('pemesanan.show', $this->pemesanan->id),
            'icon' => 'cancel',
            'tipe' => 'pemesanan_dibatalkan',
        ];
    }
}
