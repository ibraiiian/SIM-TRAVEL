@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8">
        <div>
            <div class="flex items-center gap-2 text-sm text-on-surface-variant font-label mb-2">
                <a class="hover:text-primary transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <a class="hover:text-primary transition-colors" href="{{ route('pemesanan.index') }}">Pemesanan</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary font-medium">Detail</span>
            </div>
            <h1 class="font-headline text-3xl font-bold text-on-surface">Detail Pemesanan</h1>
        </div>
        
        @if($pemesanan->status === 'terkonfirmasi')
            <a href="{{ route('pemesanan.tiket', $pemesanan->id) }}" target="_blank" class="mt-4 md:mt-0 flex items-center gap-2 bg-gradient-to-br from-primary to-primary-container text-on-primary px-6 py-3 rounded-lg font-label font-medium hover:opacity-90 transition-opacity shadow-sm">
                <span class="material-symbols-outlined text-sm">print</span>
                Cetak Tiket / PDF
            </a>
        @endif
    </div>

    <x-alert />

    <!-- Top Status Bar Card -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 border border-surface-container-high/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-4">
            <span class="font-mono text-xl font-bold tracking-tight text-on-surface">{{ $pemesanan->no_booking }}</span>
            <x-badge-status :status="$pemesanan->status" />
        </div>
        
        <div class="text-left md:text-right flex flex-col gap-1 w-full md:w-auto">
            <span class="text-sm text-on-surface font-medium">Tgl Pesan: {{ \Carbon\Carbon::parse($pemesanan->created_at)->format('d M Y, H:i') }}</span>
            @if($pemesanan->status === 'menunggu_pembayaran')
                @php
                    $now = \Carbon\Carbon::now();
                    $batas = \Carbon\Carbon::parse($pemesanan->batas_bayar);
                    $isExpired = $now->greaterThan($batas);
                @endphp
                <span class="text-xs {{ $isExpired ? 'text-error font-bold' : 'text-on-surface-variant' }}">
                    Batas Pembayaran: {{ $batas->format('d M y, H:i') }}
                    @if($isExpired) (Kedaluwarsa) @endif
                </span>
            @endif
        </div>
    </div>

    <!-- Timeline Status Visual -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 border border-surface-container-high/50 mb-8 overflow-x-auto">
        <div class="min-w-[400px] flex items-center justify-between relative px-4">
            <div class="absolute left-12 right-12 top-1/2 h-1 -translate-y-1/2 bg-surface-variant z-0"></div>
            
            <!-- Step 1: Menunggu -->
            <div class="flex flex-col items-center relative z-10 w-24">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold mb-2 {{ $pemesanan->status !== 'dibatalkan' ? 'bg-primary text-on-primary ring-4 ring-surface-container-lowest' : 'bg-surface-variant text-on-surface-variant' }}">
                    <span class="material-symbols-outlined text-sm">schedule</span>
                </div>
                <span class="text-xs font-medium text-center">Menunggu<br>Pembayaran</span>
            </div>

            <div class="absolute left-1/4 right-1/2 top-1/2 h-1 -translate-y-1/2 z-0 {{ in_array($pemesanan->status, ['terkonfirmasi', 'selesai', 'lunas']) ? 'bg-primary' : 'bg-transparent' }}"></div>

            <!-- Step 2: Terkonfirmasi -->
            <div class="flex flex-col items-center relative z-10 w-24">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold mb-2 {{ in_array($pemesanan->status, ['terkonfirmasi', 'selesai', 'lunas']) ? 'bg-primary text-on-primary ring-4 ring-surface-container-lowest' : 'bg-surface-variant text-on-surface-variant' }}">
                    <span class="material-symbols-outlined text-sm">check_circle</span>
                </div>
                <span class="text-xs font-medium text-center">Terkonfirmasi</span>
            </div>

            <div class="absolute left-1/2 right-1/4 top-1/2 h-1 -translate-y-1/2 z-0 {{ $pemesanan->status === 'selesai' ? 'bg-primary' : 'bg-transparent' }}"></div>

            <!-- Step 3: Selesai -->
            <div class="flex flex-col items-center relative z-10 w-24">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold mb-2 {{ $pemesanan->status === 'selesai' ? 'bg-primary text-on-primary ring-4 ring-surface-container-lowest' : 'bg-surface-variant text-on-surface-variant' }}">
                    <span class="material-symbols-outlined text-sm">flag</span>
                </div>
                <span class="text-xs font-medium text-center">Perjalanan<br>Selesai</span>
            </div>
            
            @if($pemesanan->status === 'dibatalkan')
            <div class="absolute left-1/2 top-1/2 h-1 w-1/2 bg-error -translate-y-1/2 -mt-6 origin-left transform rotate-12 z-20"></div>
            <div class="absolute right-0 top-0 flex flex-col items-center relative z-30 w-24">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold mb-2 bg-error text-on-error ring-4 ring-surface-container-lowest">
                    <span class="material-symbols-outlined text-sm">cancel</span>
                </div>
                <span class="text-xs font-bold text-error text-center">Dibatalkan</span>
            </div>
            @endif
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column (7/12) -->
        <div class="lg:col-span-7 space-y-8">
            
            <!-- Informasi Perjalanan Card -->
            <section class="bg-surface-container-lowest rounded-xl shadow-sm p-6 border border-outline-variant/15 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-primary-container"></div>
                <h3 class="font-headline text-lg font-bold text-on-surface mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container">route</span>
                    Informasi Perjalanan
                </h3>
                
                <div class="flex items-center justify-between mb-8 bg-surface p-4 rounded-lg border border-surface-container-high">
                    <div class="text-center w-5/12">
                        <span class="block text-xs font-label text-on-surface-variant uppercase tracking-widest mb-1">Keberangkatan</span>
                        <span class="font-headline text-xl md:text-2xl font-bold text-primary-container uppercase">{{ $pemesanan->jadwal->rute->kota_asal }}</span>
                    </div>
                    <div class="flex-1 flex items-center justify-center px-2 relative">
                        <div class="h-px bg-outline-variant w-full absolute top-1/2 -translate-y-1/2"></div>
                        <span class="material-symbols-outlined text-primary-container bg-surface px-1 md:px-2 relative z-10 text-sm md:text-base">arrow_forward</span>
                    </div>
                    <div class="text-center w-5/12">
                        <span class="block text-xs font-label text-on-surface-variant uppercase tracking-widest mb-1">Tujuan</span>
                        <span class="font-headline text-xl md:text-2xl font-bold text-primary-container uppercase">{{ $pemesanan->jadwal->rute->kota_tujuan }}</span>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <span class="text-xs font-label text-on-surface-variant uppercase tracking-wider">Tanggal</span>
                        <p class="font-medium text-on-surface">{{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal_berangkat)->translatedFormat('l, d M Y') }}</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs font-label text-on-surface-variant uppercase tracking-wider">Jam Berangkat</span>
                        <p class="font-medium text-on-surface">{{ \Carbon\Carbon::parse($pemesanan->jadwal->jam_berangkat)->format('H:i') }} WIB</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs font-label text-on-surface-variant uppercase tracking-wider">Armada</span>
                        <p class="font-medium text-on-surface">{{ $pemesanan->jadwal->armada->nama }} ({{ $pemesanan->jadwal->armada->jenis }})</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs font-label text-on-surface-variant uppercase tracking-wider">Estimasi Tiba</span>
                        <p class="font-medium text-on-surface">{{ $pemesanan->jadwal->jam_tiba ? \Carbon\Carbon::parse($pemesanan->jadwal->jam_tiba)->format('H:i') . ' WIB' : '-' }}</p>
                    </div>
                </div>
            </section>

            <!-- Data Penumpang Card -->
            <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/15 overflow-hidden">
                <div class="p-6 border-b border-surface-container-high bg-surface/50">
                    <h3 class="font-headline text-lg font-bold text-on-surface flex items-center gap-2">
                         <span class="material-symbols-outlined text-primary-container">group</span>
                         Data Penumpang ({{ $pemesanan->jumlah_penumpang }} Orang)
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant font-label text-xs uppercase tracking-wider border-b border-surface-container-high">
                                <th class="py-4 px-6 font-medium">No</th>
                                <th class="py-4 px-6 font-medium">Nama / NIK</th>
                                <th class="py-4 px-6 font-medium">Kursi</th>
                                <th class="py-4 px-6 font-medium">No HP</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-body divide-y divide-surface-container-high">
                            @foreach($pemesanan->detailPemesanans as $idx => $detail)
                            <tr class="hover:bg-surface-container-low/50 transition-colors">
                                <td class="py-4 px-6 text-on-surface-variant">{{ $idx + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-on-surface">{{ $detail->nama_penumpang }}</div>
                                    @if($detail->nik)<div class="text-xs text-on-surface-variant mt-1">NIK: {{ $detail->nik }}</div>@endif
                                </td>
                                <td class="py-4 px-6"><span class="bg-surface-container-high px-2 py-1 rounded text-xs font-bold font-mono">{{ $detail->kursi->nomor_kursi }}</span></td>
                                <td class="py-4 px-6 text-on-surface-variant font-mono">{{ $detail->no_hp }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Right Column (5/12) -->
        <div class="lg:col-span-5 space-y-8">
            
            <!-- Informasi Pembayaran Card -->
            <section class="bg-surface-container-lowest rounded-xl shadow-sm p-6 border border-outline-variant/15">
                <h3 class="font-headline text-lg font-bold text-on-surface mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container">payments</span>
                    Informasi Pembayaran
                </h3>
                
                <div class="bg-surface p-6 rounded-xl border border-surface-container-high mb-6 text-center">
                    <span class="block text-xs font-label text-on-surface-variant uppercase tracking-widest mb-2">Total Harga</span>
                    <span class="font-headline text-3xl font-bold text-primary-container">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                </div>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-surface-container-high/50">
                        <span class="text-sm text-on-surface-variant">Metode</span>
                        <span class="text-sm font-medium text-on-surface uppercase">{{ $pemesanan->pembayaran->metode_pembayaran ?? 'Menunggu' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-surface-container-high/50">
                        <span class="text-sm text-on-surface-variant">Status Dana</span>
                        @if($pemesanan->pembayaran && $pemesanan->pembayaran->status === 'lunas')
                            <span class="flex items-center gap-1 text-sm font-bold text-primary-container bg-secondary-container px-2 py-1 rounded">
                                <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                Lunas ({{ \Carbon\Carbon::parse($pemesanan->pembayaran->tanggal_bayar)->format('d M') }})
                            </span>
                        @else
                            <span class="flex items-center gap-1 text-sm font-bold text-amber-700 bg-amber-100 px-2 py-1 rounded">
                                Pending
                            </span>
                        @endif
                    </div>
                    @if($pemesanan->pembayaran && $pemesanan->pembayaran->bukti_pembayaran)
                    <div class="py-2">
                        <span class="text-sm text-on-surface-variant block mb-2">Bukti Pembayaran</span>
                        <a href="{{ Storage::url($pemesanan->pembayaran->bukti_pembayaran) }}" target="_blank" class="inline-flex items-center gap-2 text-sm text-primary hover:underline">
                            <span class="material-symbols-outlined text-[16px]">image</span> Lihat Foto Struk
                        </a>
                    </div>
                    @endif
                </div>
            </section>

            <!-- Aksi Kontekstual -->
            <section class="bg-surface-container-lowest rounded-xl shadow-sm p-6 border border-outline-variant/15 relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-tertiary-fixed-dim/20 rounded-full blur-2xl"></div>
                <h3 class="font-headline text-lg font-bold text-on-surface mb-6 relative z-10 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#C9A84C]">star</span>
                    Aksi & Manajamen
                </h3>

                @if($pemesanan->status === 'terkonfirmasi')
                    <div class="mb-6 relative z-10">
                        <a href="{{ route('pemesanan.tiket', $pemesanan->id) }}" target="_blank" class="w-full flex items-center justify-center gap-2 bg-gradient-to-br from-primary to-primary-container text-on-primary px-6 py-4 rounded-lg font-label font-medium hover:opacity-90 transition-opacity shadow-lg shadow-primary/20">
                            <span class="material-symbols-outlined">download</span>
                            Download Tiket PDF
                        </a>
                        <p class="text-xs text-center text-on-surface-variant mt-4">Tiket elektronik sudah diterbitkan dan siap diunduh.</p>
                    </div>
                @endif

                {{-- Tombol Tandai Selesai (Admin Only) --}}
                @if($pemesanan->status === 'terkonfirmasi' && auth()->user()->hasRole(['super_admin', 'admin_operasional']))
                    <div class="mb-6 relative z-10">
                        <form action="{{ route('pemesanan.selesai', $pemesanan->id) }}" method="POST" onsubmit="return confirm('Yakin menandai perjalanan ini selesai?');">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="w-full flex items-center justify-center gap-2 border-2 border-emerald-700 text-emerald-700 px-4 py-2.5 rounded-lg font-medium hover:bg-emerald-50 transition-colors">
                                <span class="material-symbols-outlined text-sm">flag</span>
                                Tandai Selesai
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Admin Konfirmasi Form -->
                @if(auth()->user()->hasRole(['super_admin', 'admin_operasional']) && $pemesanan->status === 'menunggu_pembayaran')
                    <div class="mb-8 border-b border-surface-container-high pb-6">
                        <h4 class="text-sm font-bold text-primary mb-4 uppercase tracking-wider">Verifikasi Admin</h4>
                        <form action="{{ route('pemesanan.konfirmasi', $pemesanan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 relative z-10">
                            @csrf
                            @method('PUT')
                            
                            <div>
                                <label class="block text-xs font-medium text-on-surface-variant mb-1">Metode Bayar (Diterima)</label>
                                <select name="metode_pembayaran" required class="w-full text-sm bg-surface border border-outline-variant/30 rounded-lg py-2 px-3 focus:ring-primary focus:border-primary">
                                    <option value="transfer_bank">Transfer Bank</option>
                                    <option value="qris">QRIS / E-Wallet</option>
                                    <option value="tunai">Tunai / Cash</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-on-surface-variant mb-1">Jumlah Diterima (Rp)</label>
                                <input name="jumlah_bayar" type="number" required value="{{ $pemesanan->total_harga }}" class="w-full text-sm bg-surface border border-outline-variant/30 rounded-lg py-2 px-3 focus:ring-primary focus:border-primary">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-on-surface-variant mb-1">Unggah Bukti (Opsional)</label>
                                <input name="bukti_pembayaran" type="file" accept="image/*" class="w-full text-xs text-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:bg-surface-variant file:text-on-surface hover:file:bg-surface-container-highest cursor-pointer">
                            </div>

                            <button type="submit" onclick="return confirm('Konfirmasi bahwa pembayaran valid dan lunas?')" class="w-full flex items-center justify-center gap-2 bg-gradient-to-br from-primary to-primary-container text-on-primary px-4 py-2.5 rounded-lg font-medium shadow-sm hover:opacity-90 transition-opacity">
                                <span class="material-symbols-outlined text-sm">verified</span> Tandai Lunas & Konfirmasi
                            </button>
                        </form>
                    </div>
                @endif
                
                <div class="space-y-3 relative z-10">
                    <!-- Tombol Batalkan -->
                    @if($pemesanan->status === 'menunggu_pembayaran' || auth()->user()->hasRole(['super_admin', 'admin_operasional']))
                        @if($pemesanan->status !== 'dibatalkan' && $pemesanan->status !== 'selesai')
                            <form action="{{ route('pemesanan.batal', $pemesanan->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin membatalkan pesanan ini?');">
                                @csrf
                                @method('PUT')
                                @if(auth()->user()->hasRole(['super_admin', 'admin_operasional']))
                                    <input type="text" name="catatan_pembatalan" placeholder="Alasan pembatasan admin..." required class="w-full text-sm mb-2 bg-white border border-error/30 focus:border-error focus:ring-error rounded px-3 py-2">
                                @endif
                                <button type="submit" class="w-full flex items-center justify-center gap-2 border border-error text-error px-4 py-2.5 rounded-lg font-medium hover:bg-error-container hover:text-on-error-container transition-colors">
                                    <span class="material-symbols-outlined text-sm">cancel</span> Batalkan Pesanan
                                </button>
                            </form>
                        @endif
                    @endif

                    @if($pemesanan->status === 'dibatalkan')
                        <div class="p-3 bg-error-container border border-error/20 rounded-lg text-sm text-on-error-container">
                            <strong>Dibatalkan:</strong> {{ $pemesanan->catatan_pembatalan ?? 'Oleh penumpang/sistem.' }}
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
