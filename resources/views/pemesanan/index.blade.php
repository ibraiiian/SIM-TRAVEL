@extends('layouts.app')

@section('title', 'Daftar Pemesanan')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <div class="flex items-center text-sm text-on-surface-variant font-label mb-1 space-x-2">
                <a class="hover:text-primary transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-background font-medium">Pemesanan</span>
            </div>
            <h1 class="font-headline font-bold text-3xl text-primary">Daftar Pemesanan</h1>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('pemesanan.cari') }}" class="py-3 px-6 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg font-medium text-sm flex items-center justify-center space-x-2 hover:opacity-90 transition-opacity shadow-sm">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Buat Pemesanan Baru</span>
            </a>
        </div>
    </div>

    <x-alert />

    <!-- Summary Row -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total -->
        <div class="bg-surface-container-lowest rounded-xl p-5 flex items-center shadow-sm border-l-4 border-blue-500 relative overflow-hidden group">
            <div class="absolute right-0 top-0 opacity-5 -mt-4 -mr-4 transform group-hover:scale-110 transition-transform duration-500">
                <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">confirmation_number</span>
            </div>
            <div class="flex-1 z-10">
                <p class="text-sm font-label text-on-surface-variant mb-1">Total Pemesanan</p>
                <h3 class="font-headline text-3xl font-bold text-on-background">{{ $stats['total'] }}</h3>
            </div>
        </div>
        <!-- Menunggu -->
        <div class="bg-surface-container-lowest rounded-xl p-5 flex items-center shadow-sm border-l-4 border-amber-500 relative overflow-hidden group">
            <div class="absolute right-0 top-0 opacity-5 -mt-4 -mr-4 transform group-hover:scale-110 transition-transform duration-500">
                <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">schedule</span>
            </div>
            <div class="flex-1 z-10">
                <p class="text-sm font-label text-on-surface-variant mb-1">Menunggu</p>
                <h3 class="font-headline text-3xl font-bold text-on-background">{{ $stats['menunggu'] }}</h3>
            </div>
        </div>
        <!-- Terkonfirmasi -->
        <div class="bg-surface-container-lowest rounded-xl p-5 flex items-center shadow-sm border-l-4 border-green-600 relative overflow-hidden group">
            <div class="absolute right-0 top-0 opacity-5 -mt-4 -mr-4 transform group-hover:scale-110 transition-transform duration-500 text-green-700">
                <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <div class="flex-1 z-10">
                <p class="text-sm font-label text-on-surface-variant mb-1">Terkonfirmasi</p>
                <h3 class="font-headline text-3xl font-bold text-on-background">{{ $stats['terkonfirmasi'] }}</h3>
            </div>
        </div>
        <!-- Dibatalkan -->
        <div class="bg-surface-container-lowest rounded-xl p-5 flex items-center shadow-sm border-l-4 border-red-500 relative overflow-hidden group">
            <div class="absolute right-0 top-0 opacity-5 -mt-4 -mr-4 transform group-hover:scale-110 transition-transform duration-500 text-red-700">
                <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">cancel</span>
            </div>
            <div class="flex-1 z-10">
                <p class="text-sm font-label text-on-surface-variant mb-1">Dibatalkan</p>
                <h3 class="font-headline text-3xl font-bold text-on-background">{{ $stats['dibatalkan'] }}</h3>
            </div>
        </div>
    </section>

    <!-- Filter Bar -->
    <section class="bg-surface-container-lowest rounded-xl p-6 shadow-sm border border-outline-variant/15 relative z-20">
        <form action="{{ route('pemesanan.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4 items-end">
            <div class="flex-1 w-full relative">
                <label class="block text-sm font-label text-on-surface-variant mb-2">Pencarian</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                    <input name="q" value="{{ request('q') }}" class="w-full pl-10 pr-4 py-3 bg-surface-container-low border-0 rounded-lg focus:ring-2 focus:ring-primary text-sm font-body text-on-background placeholder-outline" placeholder="Cari no. booking / nama pemesan..." type="text"/>
                </div>
            </div>
            <div class="w-full lg:w-48">
                <label class="block text-sm font-label text-on-surface-variant mb-2">Status</label>
                <div class="relative">
                    <select name="status" class="w-full px-4 py-3 bg-surface-container-low border-0 rounded-lg focus:ring-2 focus:ring-primary text-sm font-body text-on-background appearance-none pr-10 cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="menunggu_pembayaran" {{ request('status') == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu</option>
                        <option value="terkonfirmasi" {{ request('status') == 'terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                </div>
            </div>
            <div class="w-full lg:w-40">
                <label class="block text-sm font-label text-on-surface-variant mb-2">Dari Tanggal</label>
                <input name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full px-4 py-3 bg-surface-container-low border-0 rounded-lg focus:ring-2 focus:ring-primary text-sm font-body text-on-background" type="date"/>
            </div>
            <div class="w-full lg:w-40">
                <label class="block text-sm font-label text-on-surface-variant mb-2">Sampai Tanggal</label>
                <input name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="w-full px-4 py-3 bg-surface-container-low border-0 rounded-lg focus:ring-2 focus:ring-primary text-sm font-body text-on-background" type="date"/>
            </div>
            <button type="submit" class="w-full lg:w-auto px-6 py-3 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg font-medium text-sm flex items-center justify-center space-x-2 hover:opacity-90 transition-all">
                <span class="material-symbols-outlined text-sm">filter_list</span>
                <span>Filter</span>
            </button>
            @if(request()->anyFilled(['q', 'status', 'tanggal_dari', 'tanggal_sampai']))
                <a href="{{ route('pemesanan.index') }}" class="w-full lg:w-auto px-4 py-3 bg-surface-variant text-on-surface-variant rounded-lg font-medium text-sm flex items-center justify-center hover:bg-outline-variant transition-all">
                    Reset
                </a>
            @endif
        </form>
    </section>

    <!-- Main Table Card -->
    <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/15 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-high border-b border-surface-variant">
                        <th class="py-4 px-6 text-sm font-label font-medium text-on-surface-variant whitespace-nowrap">No Booking</th>
                        <th class="py-4 px-6 text-sm font-label font-medium text-on-surface-variant">Pemesan</th>
                        <th class="py-4 px-6 text-sm font-label font-medium text-on-surface-variant">Rute & Jadwal</th>
                        <th class="py-4 px-6 text-sm font-label font-medium text-on-surface-variant">Total</th>
                        <th class="py-4 px-6 text-sm font-label font-medium text-on-surface-variant">Status</th>
                        <th class="py-4 px-6 text-sm font-label font-medium text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant/50">
                    @forelse($pemesanans as $pesanan)
                        <!-- Row -->
                        <tr class="hover:bg-primary/5 transition-colors group">
                            <td class="py-4 px-6">
                                <span class="font-mono text-primary font-medium text-sm bg-primary/10 px-2 py-1 rounded">{{ $pesanan->no_booking }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="h-8 w-8 rounded-full bg-surface-variant flex items-center justify-center text-xs font-bold text-on-surface-variant uppercase">
                                        {{ substr($pesanan->user->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-on-background">{{ $pesanan->user->name }}</p>
                                        <p class="text-xs text-on-surface-variant">{{ $pesanan->jumlah_penumpang }} Penumpang</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <p class="text-sm font-medium text-on-background capitalize">{{ $pesanan->jadwal->rute->kota_asal }} - {{ $pesanan->jadwal->rute->kota_tujuan }}</p>
                                <p class="text-xs text-on-surface-variant flex items-center mt-1">
                                    <span class="material-symbols-outlined text-[14px] mr-1">calendar_today</span>
                                    {{ \Carbon\Carbon::parse($pesanan->jadwal->tanggal_berangkat)->format('d M Y') }} • {{ \Carbon\Carbon::parse($pesanan->jadwal->jam_berangkat)->format('H:i') }}
                                </p>
                            </td>
                            <td class="py-4 px-6">
                                <p class="font-headline font-semibold text-primary text-base">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-col items-start gap-1">
                                    <x-badge-status :status="$pesanan->status" />
                                    
                                    @if($pesanan->status === 'menunggu_pembayaran')
                                        @php
                                            $now = \Carbon\Carbon::now();
                                            $batas = \Carbon\Carbon::parse($pesanan->batas_bayar);
                                            $isExpired = $now->greaterThan($batas);
                                        @endphp
                                        <span class="text-[11px] font-medium flex items-center {{ $isExpired ? 'text-red-600' : 'text-amber-600' }}">
                                            <span class="material-symbols-outlined text-[12px] mr-0.5">timer</span>
                                            {{ $isExpired ? 'Waktu habis' : 'Sisa ' . $batas->diffForHumans(['parts' => 2, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]) }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex justify-end space-x-2">
                                    <a href="{{ route('pemesanan.show', $pesanan->id) }}" class="p-1.5 rounded-lg text-primary hover:bg-primary/10 transition-colors" title="Detail">
                                        <span class="material-symbols-outlined text-sm">visibility</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-4xl mb-3 text-outline">inbox</span>
                                <p>Belum ada data pemesanan yang ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-surface-variant flex items-center justify-between bg-surface-container-lowest">
            {{ $pemesanans->links() }}
        </div>
    </section>
</div>
@endsection
