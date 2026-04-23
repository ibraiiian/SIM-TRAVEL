@extends('layouts.app')

@section('title', 'Detail Jadwal')

@section('content')
<!-- Page Header Actions -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
    <div>
        <nav aria-label="Breadcrumb" class="flex text-sm font-medium text-on-surface-variant font-label mb-2">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a class="inline-flex items-center hover:text-primary transition-colors" href="{{ route('jadwal.index') }}">Schedules</a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                        <span class="text-primary font-semibold">Detail Jadwal</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h2 class="text-3xl font-headline font-bold text-primary tracking-tight">Detail Jadwal #{{ $jadwal->id }}</h2>
        <p class="text-on-surface-variant mt-2">Manage schedule particulars and passenger manifests.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('jadwal.index') }}" class="px-5 py-2.5 rounded-lg font-medium text-sm border border-outline-variant text-on-surface-variant hover:bg-surface-container-high transition-colors">
            Kembali
        </a>
        @if(auth()->user()->hasRole(['super_admin', 'admin_operasional']) && !in_array($jadwal->status, ['dibatalkan', 'selesai']))
            <form action="{{ route('jadwal.selesai', $jadwal->id) }}" method="POST" onsubmit="return confirm('Tandai jadwal selesai? Semua pemesanan terkonfirmasi akan ikut diupdate menjadi selesai.');" class="inline-block">
                @csrf
                @method('PUT')
                <button type="submit" class="px-5 py-2.5 rounded-lg font-medium text-sm bg-emerald-700 text-white hover:bg-emerald-800 transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">flag</span>
                    Tandai Jadwal Selesai
                </button>
            </form>
            <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" onsubmit="return confirm('Batalkan jadwal ini?');" class="inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-5 py-2.5 rounded-lg font-medium text-sm border border-error text-error hover:bg-error-container transition-colors">
                    Batalkan Jadwal
                </button>
            </form>
            <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="px-5 py-2.5 rounded-lg font-medium text-sm border border-primary text-primary hover:bg-secondary-container transition-colors">
                Edit Jadwal
            </a>
        @endif
    </div>
</div>

<x-alert />

<!-- Top Journey Card -->
<div class="bg-surface-container-lowest rounded-xl p-8 mb-10 shadow-[0_20px_40px_rgba(15,82,56,0.03)] border border-outline-variant border-opacity-15 relative overflow-hidden">
    <!-- Subtle background decorative element -->
    <div class="absolute right-0 top-0 w-64 h-full bg-gradient-to-l from-surface-container-low to-transparent opacity-50 pointer-events-none"></div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center relative z-10">
        
        <!-- Left: Route & Fleet -->
        <div class="flex flex-col">
            <div class="flex items-center gap-3 mb-2">
                <span class="text-2xl font-headline font-bold text-primary tracking-tight">{{ strtoupper($jadwal->rute->kota_asal) }}</span>
                <span class="material-symbols-outlined text-[#C9A84C]">arrow_forward</span>
                <span class="text-2xl font-headline font-bold text-primary tracking-tight">{{ strtoupper($jadwal->rute->kota_tujuan) }}</span>
            </div>
            <div class="flex items-center gap-2 text-on-surface-variant mt-2">
                <span class="material-symbols-outlined text-sm">directions_bus</span>
                <span class="font-medium text-sm">{{ $jadwal->armada->nama }}</span>
                <span class="px-2 py-0.5 rounded bg-surface-container-high text-xs font-semibold ml-2 text-primary font-mono">{{ $jadwal->armada->plat_nomor }}</span>
            </div>
        </div>
        
        <!-- Center: Timeline -->
        <div class="flex flex-col items-center justify-center px-4">
            <div class="flex w-full items-center justify-between text-sm font-semibold text-primary mb-2">
                <span>{{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }} WIB</span>
                <span class="text-xs text-on-surface-variant bg-surface px-2 py-1 rounded-full border border-surface-variant border-opacity-30">±{{ $jadwal->rute->durasi_menit }} mnt</span>
                <span>{{ $jadwal->jam_tiba ? \Carbon\Carbon::parse($jadwal->jam_tiba)->format('H:i').' WIB' : '-' }}</span>
            </div>
            <div class="w-full flex items-center relative h-8">
                <div class="absolute w-full h-px border-t-2 border-dashed border-outline-variant top-1/2 -translate-y-1/2"></div>
                <div class="w-3 h-3 rounded-full bg-primary z-10 absolute left-0 top-1/2 -translate-y-1/2 ring-4 ring-surface-container-lowest"></div>
                <div class="w-8 h-8 rounded-full bg-surface-container-lowest border border-outline-variant z-10 absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 flex items-center justify-center text-primary shadow-sm">
                    <span class="material-symbols-outlined text-base">directions_bus</span>
                </div>
                <div class="w-3 h-3 rounded-full bg-outline-variant z-10 absolute right-0 top-1/2 -translate-y-1/2 ring-4 ring-surface-container-lowest"></div>
            </div>
        </div>
        
        <!-- Right: Price & Status -->
        <div class="flex flex-col items-end border-l border-outline-variant border-opacity-15 pl-8">
            <div class="text-3xl font-headline font-bold text-primary mb-1">Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</div>
            <div class="flex items-center gap-2 mb-4 text-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-sm">event</span>
                {{ \Carbon\Carbon::parse($jadwal->tanggal_berangkat)->translatedFormat('l, d M Y') }}
            </div>
            <div class="w-full">
                <div class="flex justify-between items-end mb-2">
                    <x-badge-status :status="$jadwal->status" />
                    <span class="text-sm font-medium text-on-surface-variant ml-2">{{ $jadwal->sisa_kursi }} / {{ $jadwal->armada->kapasitas }} kursi</span>
                </div>
                <div class="w-full bg-surface-container-high rounded-full h-2">
                    @php
                        $terisi = $jadwal->armada->kapasitas - $jadwal->sisa_kursi;
                        $persen = $jadwal->armada->kapasitas > 0 ? ($terisi / $jadwal->armada->kapasitas) * 100 : 0;
                        $barColor = $persen == 100 ? 'bg-error' : 'bg-primary';
                    @endphp
                    <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $persen }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Left Column: Seat Map -->
    <div class="lg:col-span-4 flex flex-col gap-6">
        <div class="bg-surface-container-lowest rounded-xl p-8 shadow-[0_20px_40px_rgba(15,82,56,0.03)] border border-outline-variant border-opacity-15 h-full">
            <h3 class="text-lg font-headline font-semibold text-primary mb-6">Denah Kursi</h3>
            
            <!-- Legend -->
            <div class="flex gap-4 mb-8 text-sm">
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <div class="w-6 h-6 rounded border border-outline-variant border-opacity-30 bg-surface flex items-center justify-center"></div>
                    <span>Tersedia</span>
                </div>
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <div class="w-6 h-6 rounded bg-error text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-[14px]">close</span>
                    </div>
                    <span>Terpesan</span>
                </div>
            </div>
            
            <!-- Seat Grid Wrapper -->
            <div class="bg-surface-container-low rounded-xl p-6 border border-outline-variant border-opacity-10 relative">
                <div class="text-center text-xs font-bold text-on-surface-variant tracking-widest mb-6 py-2 border-b border-surface-variant border-opacity-20 uppercase">Depan</div>
                
                @php
                    $groupedKursi = [];
                    foreach($jadwal->armada->kursis as $k) {
                        preg_match('/(\D+)(\d+)/', $k->nomor_kursi, $matches);
                        $row = count($matches) === 3 ? (int)$matches[2] : 1;
                        $groupedKursi[$row][] = $k;
                    }
                    ksort($groupedKursi);
                @endphp

                <div class="grid grid-cols-[auto_1fr_auto] gap-x-6 gap-y-4 max-w-[280px] mx-auto">
                    @foreach($groupedKursi as $rowNum => $kursisRow)
                        @php
                            $leftSeats = array_slice($kursisRow, 0, 2);
                            $rightSeats = array_slice($kursisRow, 2);
                        @endphp
                        
                        <!-- Left Side -->
                        <div class="flex gap-3">
                            @foreach($leftSeats as $kursi)
                                @php $isBooked = in_array($kursi->id, $kursiTerpesanIds); @endphp
                                <div class="w-10 h-10 rounded-lg {{ $isBooked ? 'bg-error text-white cursor-not-allowed' : 'border border-outline-variant/30 bg-surface-container-lowest text-on-surface-variant' }} flex items-center justify-center text-sm font-medium shadow-sm" title="Tipe: {{ $kursi->tipe }}">
                                    {{ $kursi->nomor_kursi }}
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Row Number -->
                        <div class="w-8 flex items-center justify-center text-xs text-outline-variant">{{ $rowNum }}</div>
                        
                        <!-- Right Side -->
                        <div class="flex gap-3">
                            @foreach($rightSeats as $kursi)
                                @php $isBooked = in_array($kursi->id, $kursiTerpesanIds); @endphp
                                <div class="w-10 h-10 rounded-lg {{ $isBooked ? 'bg-error text-white cursor-not-allowed' : 'border border-outline-variant/30 bg-surface-container-lowest text-on-surface-variant' }} flex items-center justify-center text-sm font-medium shadow-sm" title="Tipe: {{ $kursi->tipe }}">
                                    {{ $kursi->nomor_kursi }}
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
                
                <div class="text-center text-xs font-bold text-on-surface-variant tracking-widest mt-8 pt-4 border-t border-surface-variant border-opacity-20 uppercase">Belakang</div>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Passenger List & Stats -->
    <div class="lg:col-span-8 flex flex-col gap-6">
        
        <!-- Quick Stats -->
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-surface-container-lowest rounded-xl p-6 shadow-[0_20px_40px_rgba(15,82,56,0.03)] border border-outline-variant border-opacity-15">
                <p class="text-sm text-on-surface-variant font-medium mb-1">Total Pendapatan Terkonfirmasi</p>
                @php
                    $totalPendapatan = $jadwal->pemesanans->whereIn('status', ['terkonfirmasi', 'lunas'])->sum('total_harga');
                    $tiketTerjual = $jadwal->pemesanans->whereIn('status', ['terkonfirmasi', 'lunas'])->sum('jumlah_penumpang');
                @endphp
                <p class="text-2xl font-headline font-bold text-primary">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                <p class="text-xs text-on-surface-variant mt-2">Dari {{ $tiketTerjual }} kursi terjual/lunas</p>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-6 shadow-[0_20px_40px_rgba(15,82,56,0.03)] border border-outline-variant border-opacity-15">
                <p class="text-sm text-on-surface-variant font-medium mb-1">Status Keberangkatan</p>
                @php
                    $hariIni = \Carbon\Carbon::now()->startOfDay();
                    $tglBerangkat = \Carbon\Carbon::parse($jadwal->tanggal_berangkat)->startOfDay();
                    $diff = $hariIni->diffInDays($tglBerangkat, false);
                    if ($diff < 0) {
                        $teksStatus = 'Sudah Lewat';
                        $icon = 'history_toggle_off';
                    } elseif ($diff == 0) {
                        $teksStatus = 'Hari Ini!';
                        $icon = 'today';
                    } else {
                        $teksStatus = 'Persiapan';
                        $icon = 'schedule';
                    }
                @endphp
                <p class="text-xl font-headline font-semibold text-on-surface mt-1">{{ $teksStatus }}</p>
                <div class="flex items-center gap-1 text-xs {{ $diff == 0 ? 'text-error font-bold' : 'text-primary' }} mt-2">
                    <span class="material-symbols-outlined text-[14px]">{{ $icon }}</span>
                    @if($diff > 0) {{ $diff }} hari lagi @elseif($diff < 0) Berlalu @else Bersiap @endif
                </div>
            </div>
        </div>
        
        <!-- Passenger List -->
        <div class="bg-surface-container-lowest rounded-xl shadow-[0_20px_40px_rgba(15,82,56,0.03)] border border-outline-variant border-opacity-15 flex-grow overflow-hidden flex flex-col">
            <div class="p-6 border-b border-surface-variant border-opacity-15 flex justify-between items-center bg-surface-container-lowest">
                <h3 class="text-lg font-headline font-semibold text-primary">Daftar Penumpang & Pemesanan</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-wider">
                            <th class="p-4 font-semibold">Kursi</th>
                            <th class="p-4 font-semibold">Nama Penumpang</th>
                            <th class="p-4 font-semibold">Kode Booking</th>
                            <th class="p-4 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-surface-variant divide-opacity-15">
                        @forelse($jadwal->pemesanans as $pesanan)
                            @foreach($pesanan->detailPemesanans as $detail)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-semibold text-primary text-lg font-mono">{{ $detail->kursi->nomor_kursi }}</td>
                                <td class="p-4">
                                    <div class="font-medium text-on-surface">{{ $detail->nama_penumpang }}</div>
                                    <div class="text-xs text-on-surface-variant">{{ $detail->no_hp }}</div>
                                </td>
                                <td class="p-4 font-mono text-xs text-on-surface-variant">{{ $pesanan->no_booking }}</td>
                                <td class="p-4 text-right">
                                    <x-badge-status :status="$pesanan->status" />
                                </td>
                            </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-outline-variant">Belum ada pemesanan penumpang di jadwal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if(count($jadwal->pemesanans) == 0 && $jadwal->sisa_kursi > 0)
            <!-- Empty space filler for presentation if no passengers -->
            <div class="flex-grow bg-surface-container-lowest p-8 flex flex-col items-center justify-center text-center text-outline-variant opacity-60">
                <span class="material-symbols-outlined text-4xl mb-2">airline_seat_recline_normal</span>
                <p class="text-sm">{{ $jadwal->sisa_kursi }} kursi masih tersedia untuk dipesan.</p>
            </div>
            @endif
        </div>
        
    </div>
</div>
@endsection
