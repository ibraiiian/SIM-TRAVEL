@extends('layouts.app')

@section('title', 'Laporan Rekap Pendapatan')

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
                        <a class="hover:text-primary transition-colors" href="{{ route('laporan.pemesanan') }}">Laporan</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                        <span class="text-primary font-medium">Rekap Pendapatan</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-3xl font-headline font-bold text-primary-container">Rekap Pendapatan {{ $tahunIni }}</h1>
    </div>
    
    <div class="flex gap-3">
        <a href="{{ route('laporan.pemesanan') }}" class="flex items-center gap-2 px-4 py-2 border border-primary-container text-primary-container rounded-lg transition-colors text-sm font-medium hover:bg-primary-container hover:text-on-primary">
            <span class="material-symbols-outlined text-lg">list_alt</span>
            Semua Transaksi
        </a>
    </div>
</header>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    
    <!-- Rekap per Bulan -->
    <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant overflow-hidden">
        <div class="p-6 border-b border-surface-variant bg-surface">
            <h3 class="font-headline text-lg font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary-container">calendar_month</span>
                Rekap Tahunan per Bulan
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-wider font-label border-b border-surface-variant">
                        <th class="px-6 py-4 font-medium">Bulan</th>
                        <th class="px-6 py-4 font-medium text-right">Total Transaksi</th>
                        <th class="px-6 py-4 font-medium text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-body text-on-surface">
                    @php $sumTransaksi = 0; $sumPendapatan = 0; @endphp
                    @for($i = 1; $i <= 12; $i++)
                        @php
                            $data = $rekapBulan->get($i);
                            $trans = $data ? $data->total_transaksi : 0;
                            $pend = $data ? $data->pendapatan : 0;
                            $sumTransaksi += $trans;
                            $sumPendapatan += $pend;
                            $isCurrentMonth = (now()->month == $i);
                        @endphp
                        <tr class="border-b border-surface-variant/50 hover:bg-surface-container-low transition-colors {{ $isCurrentMonth ? 'bg-primary-container/5 font-medium' : '' }}">
                            <td class="px-6 py-4 {{ $isCurrentMonth ? 'text-primary-container font-bold' : '' }}">
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                @if($isCurrentMonth) <span class="text-[10px] bg-primary text-on-primary px-1.5 py-0.5 ml-2 rounded uppercase tracking-wider">Saat Ini</span> @endif
                            </td>
                            <td class="px-6 py-4 text-right">{{ number_format($trans) }}</td>
                            <td class="px-6 py-4 text-right font-headline text-primary">Rp {{ number_format($pend, 0, ',', '.') }}</td>
                        </tr>
                    @endfor
                </tbody>
                <tfoot class="bg-primary-container text-on-primary">
                    <tr>
                        <td class="px-6 py-4 font-bold text-right">TOTAL TAHUN {{ $tahunIni }}</td>
                        <td class="px-6 py-4 font-bold text-right">{{ number_format($sumTransaksi) }}</td>
                        <td class="px-6 py-4 font-bold text-lg text-right">Rp {{ number_format($sumPendapatan, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
    
    <!-- 10 Rute Paling Menguntungkan -->
    <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant overflow-hidden h-fit">
        <div class="p-6 border-b border-surface-variant bg-surface">
            <h3 class="font-headline text-lg font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-[#C9A84C]">emoji_events</span>
                10 Rute Paling Menguntungkan
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-wider font-label border-b border-surface-variant">
                        <th class="px-6 py-4 font-medium">Peringkat</th>
                        <th class="px-6 py-4 font-medium">Rute Perjalanan</th>
                        <th class="px-6 py-4 font-medium text-right">Volume</th>
                        <th class="px-6 py-4 font-medium text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-body text-on-surface divide-y divide-surface-variant/50">
                    @forelse($ruteTeratas as $idx => $rute)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="px-6 py-4">
                            @if($idx < 3)
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#C9A84C] to-amber-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                    {{ $idx + 1 }}
                                </div>
                            @else
                                <div class="w-8 h-8 rounded-full bg-surface-variant flex items-center justify-center font-medium text-xs text-outline">
                                    {{ $idx + 1 }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium">{{ $rute->kota_asal }} &rarr; {{ $rute->kota_tujuan }}</td>
                        <td class="px-6 py-4 text-right text-on-surface-variant">{{ number_format($rute->total) }}</td>
                        <td class="px-6 py-4 text-right font-headline font-bold text-primary-container">Rp {{ number_format($rute->pendapatan, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-on-surface-variant">Belum ada pendapatan yang terkumpul tahun ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
