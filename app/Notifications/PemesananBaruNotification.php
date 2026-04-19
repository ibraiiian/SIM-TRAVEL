<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Pemesanan;

class PemesananBaruNotification extends Notification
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
            'pesan' => 'Pemesanan baru ' . $this->pemesanan->no_booking . ' dari ' . $this->pemesanan->user->name,
            'jumlah' => 'Rp ' . number_format($this->pemesanan->total_harga, 0, ',', '.'),
            'url' => route('pemesanan.show', $this->pemesanan->id),
            'icon' => 'shopping_cart',
            'tipe' => 'pemesanan_baru',
        ];
    }
}
