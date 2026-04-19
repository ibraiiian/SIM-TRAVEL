@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center space-x-2 text-sm text-on-surface-variant font-label mb-2">
        <a class="hover:text-primary transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-primary font-medium">Detail Pemesanan</span>
    </div>
    
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="font-headline text-3xl font-bold text-on-surface">Pemesanan #{{ $pemesanan->no_booking }}</h2>
            <p class="text-on-surface-variant mt-1">Status: <x-badge-status :status="$pemesanan->status" /></p>
        </div>
        @if($pemesanan->status === 'menunggu_pembayaran')
        <div class="text-right">
            <p class="text-sm text-on-surface-variant mb-1">Batas Waktu Pembayaran:</p>
            <p class="font-bold text-error">{{ \Carbon\Carbon::parse($pemesanan->batas_bayar)->format('d M Y H:i') }} WIB</p>
        </div>
        @endif
    </div>

    <x-alert />

    <!-- Summary -->
    <div class="bg-surface-container-lowest rounded-xl p-8 mb-8 shadow-sm border border-outline-variant/20">
        <h3 class="font-headline text-xl font-bold text-primary mb-6 border-b border-surface-container-high pb-4">Ringkasan Perjalanan</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <p class="text-sm text-on-surface-variant font-medium mb-1">Rute Perjalanan</p>
                <p class="text-lg font-bold text-on-surface uppercase">{{ $pemesanan->jadwal->rute->kota_asal }} &rarr; {{ $pemesanan->jadwal->rute->kota_tujuan }}</p>
                
                <p class="text-sm text-on-surface-variant font-medium mt-4 mb-1">Waktu Keberangkatan</p>
                <p class="text-base text-on-surface">
                    {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal_berangkat)->translatedFormat('l, d M Y') }}<br>
                    {{ \Carbon\Carbon::parse($pemesanan->jadwal->jam_berangkat)->format('H:i') }} WIB
                </p>
            </div>
            
            <div>
                <p class="text-sm text-on-surface-variant font-medium mb-1">Armada</p>
                <p class="text-base text-on-surface">{{ $pemesanan->jadwal->armada->nama }} ({{ $pemesanan->jadwal->armada->jenis }})</p>
                
                <p class="text-sm text-on-surface-variant font-medium mt-4 mb-1">Total Pembayaran</p>
                <p class="font-headline text-2xl font-bold text-primary">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Passengers -->
    <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant/20 mb-8">
        <h3 class="font-headline text-xl font-bold text-primary mb-6 border-b border-surface-container-high pb-4">Daftar Penumpang</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-wider">
                        <th class="p-4 font-semibold rounded-l-lg">Kursi</th>
                        <th class="p-4 font-semibold">Nama Penumpang</th>
                        <th class="p-4 font-semibold rounded-r-lg">Kontak</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-surface-variant divide-opacity-15">
                    @foreach($pemesanan->detailPemesanans as $detail)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-4 font-bold text-primary text-lg font-mono">{{ $detail->kursi->nomor_kursi }}</td>
                        <td class="p-4">
                            <div class="font-medium text-on-surface">{{ $detail->nama_penumpang }}</div>
                            @if($detail->nik)<div class="text-xs text-on-surface-variant mt-1">NIK: {{ $detail->nik }}</div>@endif
                        </td>
                        <td class="p-4 font-mono text-xs text-on-surface-variant">{{ $detail->no_hp }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
