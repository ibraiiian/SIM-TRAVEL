<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <title>E-Tiket Sinar Gemilang Travel</title>
</head>
<body style="margin: 0; padding: 20px; font-family: Arial, Helvetica, sans-serif; background-color: #ffffff;">
    <div style="max-width: 700px; margin: 0 auto; background-color: #ffffff; border: 1px solid #ddd;">
        <!-- Header -->
        <div style="background-color: #2D6A4F; color: #ffffff; padding: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; vertical-align: middle;">
                        <div style="font-size: 24px; font-weight: bold; font-family: serif;">Sinar Gemilang</div>
                        <div style="font-size: 12px; letter-spacing: 1px; margin-top: 5px;">TRAVEL & SANCTUARY</div>
                    </td>
                    <td style="text-align: right; vertical-align: middle;">
                        <div style="font-size: 18px; font-weight: bold;">E-TIKET</div>
                        <div style="font-size: 12px; margin-top: 5px;">Dicetak: {{ now()->translatedFormat('d M Y, H:i') }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Booking Section -->
        <div style="padding: 30px 20px; text-align: center;">
            <div style="font-size: 12px; color: #666666; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">Nomor Booking</div>
            <div style="display: inline-block; padding: 15px 40px; border: 2px dashed #2D6A4F; font-family: monospace; font-size: 24px; font-weight: bold; color: #333333; background-color: #f9f9f9;">
                {{ $pemesanan->no_booking }}
            </div>
        </div>

        <!-- Route Section -->
        <div style="padding: 0 20px 20px 20px; text-align: center;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 40%; text-align: center;">
                        <div style="font-size: 20px; font-weight: bold; color: #333333; text-transform: uppercase;">{{ $pemesanan->jadwal->rute->kota_asal }}</div>
                        <div style="font-size: 12px; color: #666666; margin-top: 5px;">Kota Asal</div>
                    </td>
                    <td style="width: 20%; text-align: center; color: #2D6A4F;">
                        <div style="font-size: 24px;">&rarr;</div>
                        <div style="font-size: 12px; color: #666666; margin-top: 5px;">&plusmn;{{ $pemesanan->jadwal->rute->durasi_menit }} menit</div>
                    </td>
                    <td style="width: 40%; text-align: center;">
                        <div style="font-size: 20px; font-weight: bold; color: #333333; text-transform: uppercase;">{{ $pemesanan->jadwal->rute->kota_tujuan }}</div>
                        <div style="font-size: 12px; color: #666666; margin-top: 5px;">Kota Tujuan</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Divider -->
        <div style="margin: 0 20px; border-top: 1px dashed #cccccc;"></div>

        <!-- Journey Info -->
        <div style="padding: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding-bottom: 15px; width: 50%;">
                        <div style="font-size: 12px; color: #666666;">Tanggal Berangkat</div>
                        <div style="font-size: 14px; font-weight: bold; color: #333333; margin-top: 3px;">{{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal_berangkat)->translatedFormat('l, d M Y') }}</div>
                    </td>
                    <td style="padding-bottom: 15px; width: 50%;">
                        <div style="font-size: 12px; color: #666666;">Jam Berangkat</div>
                        <div style="font-size: 14px; font-weight: bold; color: #333333; margin-top: 3px;">{{ \Carbon\Carbon::parse($pemesanan->jadwal->jam_berangkat)->format('H:i') }} WIB</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div style="font-size: 12px; color: #666666;">Nama Armada</div>
                        <div style="font-size: 14px; font-weight: bold; color: #333333; margin-top: 3px;">{{ $pemesanan->jadwal->armada->nama }} ({{ $pemesanan->jadwal->armada->jenis }})</div>
                    </td>
                    <td>
                        <div style="font-size: 12px; color: #666666;">Plat Nomor</div>
                        <div style="font-size: 14px; font-weight: bold; color: #333333; margin-top: 3px;">{{ $pemesanan->jadwal->armada->plat_nomor }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Passenger Table -->
        <div style="padding: 0 20px 20px 20px;">
            <div style="font-size: 14px; font-weight: bold; margin-bottom: 10px; color: #333333;">Daftar Penumpang:</div>
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr>
                        <th style="background-color: #2D6A4F; color: #ffffff; padding: 10px; border: 1px solid #ddd; text-align: center; width: 10%;">No</th>
                        <th style="background-color: #2D6A4F; color: #ffffff; padding: 10px; border: 1px solid #ddd; text-align: left;">Nama Penumpang</th>
                        <th style="background-color: #2D6A4F; color: #ffffff; padding: 10px; border: 1px solid #ddd; text-align: center; width: 20%;">No Kursi</th>
                        <th style="background-color: #2D6A4F; color: #ffffff; padding: 10px; border: 1px solid #ddd; text-align: left; width: 30%;">No HP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pemesanan->detailPemesanans as $idx => $detail)
                    <tr style="background-color: {{ $idx % 2 == 0 ? '#ffffff' : '#f9f9f9' }}; color: #333333;">
                        <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ $idx + 1 }}</td>
                        <td style="padding: 10px; border: 1px solid #ddd;">{{ $detail->nama_penumpang }}</td>
                        <td style="padding: 10px; border: 1px solid #ddd; text-align: center; font-weight: bold;">{{ $detail->kursi->nomor_kursi }}</td>
                        <td style="padding: 10px; border: 1px solid #ddd;">{{ $detail->no_hp }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Payment Footer -->
        <div style="background-color: #f9f9f9; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed #ddd; border-bottom: 1px dashed #ddd;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left;">
                        <div style="font-size: 12px; color: #666666;">Total Pembayaran</div>
                        <div style="font-size: 18px; font-weight: bold; color: #333333; margin-top: 3px;">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</div>
                    </td>
                    <td style="text-align: right;">
                        <div style="font-size: 12px; color: #666666;">Status</div>
                        <div style="font-size: 18px; font-weight: bold; color: #2D6A4F; margin-top: 3px;">LUNAS ({{ strtoupper($pemesanan->pembayaran->metode_pembayaran ?? '-') }})</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Footer Notes -->
        <div style="padding: 20px; text-align: center; font-size: 11px; color: #888888; font-style: italic;">
            Harap tunjukkan e-tiket ini kepada petugas armada atau loket sebelum keberangkatan.<br>E-tiket ini sah sebagai bukti perjalanan Anda.
        </div>
    </div>
</body>
</html>
