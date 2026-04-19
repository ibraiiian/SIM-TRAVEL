<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <title>Laporan Pemesanan Sinar Gemilang Travel</title>
    <style>
        body { margin: 0; padding: 20px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #ffffff; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2D6A4F; padding-bottom: 10px; }
        .company-name { font-size: 28px; font-weight: bold; color: #2D6A4F; margin-bottom: 5px; }
        .report-title { font-size: 18px; font-weight: normal; margin-bottom: 10px; }
        .meta-info { font-size: 12px; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #2D6A4F; color: #ffffff; text-transform: uppercase; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        hr { border: none; border-top: 1px dashed #cccccc; margin: 20px 0; }
        .footer { display: flex; justify-content: space-between; font-size: 14px; font-weight: bold; margin-top: 20px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; color: #fff; }
        .status-terkonfirmasi { background-color: #006d48; }
        .status-menunggu { background-color: #8a6400; }
        .status-dibatalkan { background-color: #ba1a1a; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">SINAR GEMILANG TRAVEL</div>
        <div class="report-title">LAPORAN REKAPITULASI PEMESANAN</div>
        <div class="meta-info">
            Rentang Waktu: {{ \Carbon\Carbon::parse($filter['date_from'])->format('d M Y') }} - {{ \Carbon\Carbon::parse($filter['date_to'])->format('d M Y') }}<br>
            Dicetak pada: {{ now()->format('d M Y H:i:s') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">No Booking</th>
                <th width="15%">Pemesan</th>
                <th width="20%">Rute Perjalanan</th>
                <th width="15%">Jadwal</th>
                <th width="5%" class="text-center">Pax</th>
                <th width="15%" class="text-right">Total (Rp)</th>
                <th width="15%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pemesanans as $idx => $item)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td><strong>{{ $item->no_booking }}</strong></td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->jadwal->rute->kota_asal }} - {{ $item->jadwal->rute->kota_tujuan }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($item->jadwal->tanggal_berangkat)->format('d/m/Y') }} 
                    {{ \Carbon\Carbon::parse($item->jadwal->jam_berangkat)->format('H:i') }}
                </td>
                <td class="text-center">{{ $item->jumlah_penumpang }}</td>
                <td class="text-right">{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                <td class="text-center">
                    @php
                        $colorClass = 'status-menunggu';
                        if(in_array($item->status, ['terkonfirmasi', 'lunas'])) $colorClass = 'status-terkonfirmasi';
                        if($item->status == 'dibatalkan') $colorClass = 'status-dibatalkan';
                    @endphp
                    <span class="status-badge {{ $colorClass }}">{{ strtoupper(str_replace('_', ' ', $item->status)) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 20px;">Tidak ada data pemesanan pada rentang waktu ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

    <table style="border: none; font-size: 14px;">
        <tr style="background: none;">
            <td style="border: none; width: 60%;"></td>
            <td style="border: none; text-align: right; width: 25%;"><strong>Total Transaksi Filter:</strong></td>
            <td style="border: none; text-align: right; width: 15%;">{{ $pemesanans->count() }}</td>
        </tr>
        <tr style="background: none;">
            <td style="border: none;"></td>
            <td style="border: none; text-align: right;"><strong>Total Pendapatan (Valid):</strong></td>
            <td style="border: none; text-align: right; color: #2D6A4F;"><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <div style="margin-top: 50px; text-align: right; font-size: 12px; color: #666;">
        <em>Laporan ini digenerate secara otomatis oleh sistem Sinar Gemilang Sanctuary.</em>
    </div>
</body>
</html>
