<?php

namespace App\Exports;

use App\Models\Pemesanan;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class PemesananExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected $filter;

    public function __construct(array $filter)
    {
        $this->filter = $filter;
    }

    public function query()
    {
        $query = Pemesanan::query()->with(['user', 'jadwal.rute', 'jadwal.armada']);

        $date_from = $this->filter['date_from'] ?? Carbon::now()->startOfMonth()->toDateString();
        $date_to = $this->filter['date_to'] ?? Carbon::now()->toDateString();

        $query->whereBetween('created_at', [$date_from . ' 00:00:00', $date_to . ' 23:59:59']);

        if (!empty($this->filter['rute_id'])) {
            $query->whereHas('jadwal.rute', function ($q) {
                $q->where('id', $this->filter['rute_id']);
            });
        }

        if (!empty($this->filter['armada_id'])) {
            $query->whereHas('jadwal.armada', function ($q) {
                $q->where('id', $this->filter['armada_id']);
            });
        }

        if (!empty($this->filter['status'])) {
            $query->where('status', $this->filter['status']);
        }

        return $query->latest();
    }

    public function headings(): array
    {
        return [
            'No Booking',
            'Pemesan',
            'Rute',
            'Tanggal Keberangkatan',
            'Armada',
            'Penumpang',
            'Total Harga',
            'Status',
            'Tanggal Pesan'
        ];
    }

    public function map($pemesanan): array
    {
        return [
            $pemesanan->no_booking,
            $pemesanan->user->name,
            $pemesanan->jadwal->rute->kota_asal . ' - ' . $pemesanan->jadwal->rute->kota_tujuan,
            Carbon::parse($pemesanan->jadwal->tanggal_berangkat)->format('d/m/Y') . ' ' . Carbon::parse($pemesanan->jadwal->jam_berangkat)->format('H:i'),
            $pemesanan->jadwal->armada->nama . ' (' . $pemesanan->jadwal->armada->plat_nomor . ')',
            $pemesanan->jumlah_penumpang,
            $pemesanan->total_harga,
            strtoupper(str_replace('_', ' ', $pemesanan->status)),
            Carbon::parse($pemesanan->created_at)->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
