@extends('layouts.app')

@section('title', 'Laporan Pemesanan')

@section('content')
<header class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
    <div>
        <nav aria-label="Breadcrumb" class="flex text-sm text-on-surface-variant mb-2 font-label">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a class="hover:text-primary transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                        <span class="text-primary font-medium">Laporan Pemesanan</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-3xl font-headline font-bold text-primary-container">Laporan Pemesanan</h1>
    </div>
    
    <div class="flex gap-3">
        <a href="{{ route('laporan.export.excel', request()->all()) }}" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-primary-container text-primary-container hover:bg-primary-container hover:text-on-primary transition-colors text-sm font-medium">
            <span class="material-symbols-outlined text-lg">table_view</span>
            Export Excel
        </a>
        <a href="{{ route('laporan.export.pdf', request()->all()) }}" target="_blank" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-error text-error hover:bg-error hover:text-on-error transition-colors text-sm font-medium">
            <span class="material-symbols-outlined text-lg">picture_as_pdf</span>
            Export PDF
        </a>
        <a href="{{ route('laporan.pendapatan') }}" class="flex items-center gap-2 px-4 py-2 bg-primary-container text-on-primary rounded-lg transition-colors text-sm font-medium hover:shadow-lg">
            <span class="material-symbols-outlined text-lg">bar_chart</span>
            Grafik Pendapatan
        </a>
    </div>
</header>

<!-- Filter Card -->
<section class="bg-surface-container-lowest rounded-xl p-6 shadow-sm mb-6 border border-surface-variant">
    <h2 class="text-sm font-headline font-semibold text-primary-container mb-4">Filter Data</h2>
    <form action="{{ route('laporan.pemesanan') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <div>
            <label class="block text-xs font-label text-on-surface-variant mb-1">Dari Tanggal</label>
            <input name="date_from" type="date" value="{{ $filter['date_from'] }}" class="w-full bg-surface-container-low border-none rounded-lg text-sm text-on-surface focus:ring-2 focus:ring-primary-container focus:bg-surface-container-lowest transition-colors px-3 py-2"/>
        </div>
        <div>
            <label class="block text-xs font-label text-on-surface-variant mb-1">Sampai Tanggal</label>
            <input name="date_to" type="date" value="{{ $filter['date_to'] }}" class="w-full bg-surface-container-low border-none rounded-lg text-sm text-on-surface focus:ring-2 focus:ring-primary-container focus:bg-surface-container-lowest transition-colors px-3 py-2"/>
        </div>
        <div>
            <label class="block text-xs font-label text-on-surface-variant mb-1">Rute</label>
            <select name="rute_id" class="w-full bg-surface-container-low border-none rounded-lg text-sm text-on-surface focus:ring-2 focus:ring-primary-container focus:bg-surface-container-lowest transition-colors px-3 py-2">
                <option value="">Semua Rute</option>
                @foreach($rutes as $rute)
                    <option value="{{ $rute->id }}" {{ $filter['rute_id'] == $rute->id ? 'selected' : '' }}>
                        {{ $rute->kota_asal }} - {{ $rute->kota_tujuan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-label text-on-surface-variant mb-1">Status</label>
            <select name="status" class="w-full bg-surface-container-low border-none rounded-lg text-sm text-on-surface focus:ring-2 focus:ring-primary-container focus:bg-surface-container-lowest transition-colors px-3 py-2">
                <option value="">Semua Status</option>
                <option value="terkonfirmasi" {{ $filter['status'] === 'terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
                <option value="menunggu_pembayaran" {{ $filter['status'] === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu</option>
                <option value="dibatalkan" {{ $filter['status'] === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <button type="submit" class="w-full bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg py-2 text-sm font-medium hover:shadow-lg transition-all">
                Terapkan Filter
            </button>
            <a href="{{ route('laporan.pemesanan') }}" class="text-center text-xs text-outline hover:text-primary transition-colors">Reset Filter</a>
        </div>
    </form>
</section>

<!-- Summary Result Bar -->
<section class="bg-secondary-fixed rounded-xl p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm mb-6 border border-secondary-fixed-dim/20">
    <p class="text-sm font-medium text-on-secondary-fixed-variant">Menampilkan <span class="font-bold text-primary-container">{{ $pemesanans->total() }}</span> transaksi tersaring</p>
    
    <div class="flex items-center gap-4 text-sm bg-surface-container-lowest/50 py-1 px-4 rounded-full">
        <!-- These could optionally be dynamically counted from the collection if needed -->
        <span class="text-on-surface-variant">Data dalam rentang <span class="font-semibold text-on-surface">{{ \Carbon\Carbon::parse($filter['date_from'])->format('d M') }} - {{ \Carbon\Carbon::parse($filter['date_to'])->format('d M Y') }}</span></span>
    </div>
    
    <p class="text-sm font-medium text-on-secondary-fixed-variant">Potensi/Total Pendapatan <span class="font-headline font-bold text-lg text-primary-container ml-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span></p>
</section>

<!-- Report Table Card -->
<section class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden border border-surface-variant">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-primary-container text-on-primary text-xs uppercase tracking-wider font-label">
                    <th class="px-6 py-4 font-medium">No</th>
                    <th class="px-6 py-4 font-medium">No Booking</th>
                    <th class="px-6 py-4 font-medium">Pemesan</th>
                    <th class="px-6 py-4 font-medium">Rute</th>
                    <th class="px-6 py-4 font-medium">Jadwal</th>
                    <th class="px-6 py-4 font-medium text-right">Penumpang</th>
                    <th class="px-6 py-4 font-medium text-right">Total</th>
                    <th class="px-6 py-4 font-medium text-center">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm font-body text-on-surface">
                @forelse($pemesanans as $idx => $item)
                <tr class="border-b border-surface-container-high/50 hover:bg-surface-container-low transition-colors {{ $idx % 2 == 1 ? 'bg-surface-container-low/30' : '' }}">
                    <td class="px-6 py-4 text-on-surface-variant">{{ $pemesanans->firstItem() + $idx }}</td>
                    <td class="px-6 py-4 font-medium">{{ $item->no_booking }}</td>
                    <td class="px-6 py-4">{{ $item->user->name }}</td>
                    <td class="px-6 py-4">{{ $item->jadwal->rute->kota_asal }} - {{ $item->jadwal->rute->kota_tujuan }}</td>
                    <td class="px-6 py-4 font-headline text-on-surface-variant text-xs">
                        {{ \Carbon\Carbon::parse($item->jadwal->tanggal_berangkat)->format('d M y') }}, {{ \Carbon\Carbon::parse($item->jadwal->jam_berangkat)->format('H:i') }}
                    </td>
                    <td class="px-6 py-4 text-right">{{ $item->jumlah_penumpang }} org</td>
                    <td class="px-6 py-4 text-right font-headline font-bold text-primary-container">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <x-badge-status :status="$item->status" />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-on-surface-variant font-medium">Tidak ada transaksi ditemukan pada filter ini.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-surface-container-high/30">
                <tr>
                    <td class="px-6 py-4 text-right font-headline font-bold text-on-surface" colspan="6">TOTAL KESELURUHAN HALAMAN INI</td>
                    <td class="px-6 py-4 text-right font-headline font-bold text-xl text-primary">Rp {{ number_format($pemesanans->sum('total_harga'), 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="px-6 py-4 bg-surface-container-lowest border-t border-surface-variant">
        {{ $pemesanans->links() }}
    </div>
</section>
@endsection
