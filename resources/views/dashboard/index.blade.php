@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-headline font-bold text-3xl text-primary">Overview</h1>
            <p class="text-sm text-on-surface-variant font-body mt-1">Ringkasan aktivitas hari ini, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        </div>
        <div>
            <a href="{{ route('pemesanan.index') }}" class="px-6 py-2 bg-primary text-on-primary rounded-lg font-medium shadow-md hover:shadow-lg transition-all font-body text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">confirmation_number</span>
                Manajemen Pemesanan
            </a>
        </div>
    </div>

    <!-- 5 Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
        
        <!-- Pemesanan Hari Ini -->
        <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/15 shadow-sm relative overflow-hidden group hover:border-primary/30 transition-colors">
            <div class="absolute right-0 top-0 opacity-5 -mt-4 -mr-4 transform group-hover:scale-110 transition-transform duration-500 text-primary">
                <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">confirmation_number</span>
            </div>
            <div class="relative z-10 flex flex-col h-full justify-between">
                <p class="text-xs font-label font-medium text-on-surface-variant uppercase tracking-wider mb-2">Pemesanan Hari Ini</p>
                <div class="flex items-end gap-3">
                    <h3 class="font-headline text-3xl font-bold text-on-background">{{ number_format($stats['pemesanan_hari_ini']) }}</h3>
                </div>
            </div>
        </div>

        <!-- Pendapatan Bulan Ini -->
        <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/15 shadow-sm relative overflow-hidden group hover:border-primary/30 transition-colors md:col-span-2 lg:col-span-2">
            <div class="absolute right-0 top-0 opacity-5 -mt-4 -mr-4 transform group-hover:scale-110 transition-transform duration-500 text-green-600">
                <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">payments</span>
            </div>
            <div class="relative z-10 flex flex-col h-full justify-between">
                <p class="text-xs font-label font-medium text-on-surface-variant uppercase tracking-wider mb-2">Pendapatan (Bulan Ini)</p>
                <div class="flex items-end gap-3">
                    <h3 class="font-headline text-3xl font-bold text-primary">Rp {{ number_format($stats['pendapatan_bulan_ini'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Total Bulan Ini -->
        <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/15 shadow-sm relative overflow-hidden group hover:border-primary/30 transition-colors">
            <div class="absolute right-0 top-0 opacity-5 -mt-4 -mr-4 transform group-hover:scale-110 transition-transform duration-500 text-blue-500">
                <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">date_range</span>
            </div>
            <div class="relative z-10 flex flex-col h-full justify-between">
                <p class="text-xs font-label font-medium text-on-surface-variant uppercase tracking-wider mb-2">Pemesanan B.Ini</p>
                <div class="flex items-end gap-3">
                    <h3 class="font-headline text-3xl font-bold text-on-background">{{ number_format($stats['pemesanan_bulan_ini']) }}</h3>
                </div>
            </div>
        </div>

        <!-- Jadwal Hari Ini / Keberangkatan -->
        <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/15 shadow-sm relative overflow-hidden group hover:border-primary/30 transition-colors">
            <div class="absolute right-0 top-0 opacity-5 -mt-4 -mr-4 transform group-hover:scale-110 transition-transform duration-500 text-amber-500">
                <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">directions_bus</span>
            </div>
            <div class="relative z-10 flex flex-col h-full justify-between">
                <p class="text-xs font-label font-medium text-on-surface-variant uppercase tracking-wider mb-2">Jadwal Keberangkatan</p>
                <div class="flex items-end gap-3">
                    <h3 class="font-headline text-3xl font-bold text-on-background">{{ number_format($stats['jadwal_hari_ini']) }}</h3>
                    <span class="text-xs text-on-surface-variant mb-1 border-l border-outline-variant/50 pl-2">Hari ini</span>
                </div>
            </div>
        </div>

    </div>

    @if($stats['pemesanan_menunggu'] > 0)
    <!-- Banner Pemberitahuan Menunggu Pembayaran -->
    <div class="bg-amber-100 border border-amber-200 text-amber-800 rounded-xl p-4 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-amber-200 flex items-center justify-center text-amber-800 shrink-0">
                <span class="material-symbols-outlined text-[18px]">priority_high</span>
            </div>
            <div>
                <p class="font-medium text-sm font-label">Terdapat {{ $stats['pemesanan_menunggu'] }} Pemesanan Menunggu Pembayaran / Verifikasi.</p>
            </div>
        </div>
        <a href="{{ route('pemesanan.index', ['status' => 'menunggu_pembayaran']) }}" class="text-xs font-medium text-amber-800 hover:text-amber-900 underline whitespace-nowrap">
            Lihat Sekarang
        </a>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <!-- Left Column: Chart (Span 2) -->
        <div class="xl:col-span-2 space-y-6">
            <!-- Tren Chart Card -->
            <div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/15 shadow-sm">
                <h3 class="font-headline font-bold text-lg text-on-background mb-4">Tren Pemesanan (30 Hari Terakhir)</h3>
                <div class="relative w-full h-[300px]">
                    <canvas id="trenChart"></canvas>
                </div>
            </div>

            <!-- Jadwal Hari Ini Table -->
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/15 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-surface-container-high bg-surface-container-lowest flex justify-between items-center">
                    <h3 class="font-headline font-bold text-lg text-on-background">Jadwal Keberangkatan Hari Ini</h3>
                    <a href="{{ route('jadwal.index', ['filter_tanggal' => today()->format('Y-m-d')]) }}" class="text-sm font-medium text-primary hover:underline flex items-center gap-1">
                        Lihat Semua <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-wider font-label">
                                <th class="py-3 px-6 font-medium">Jam</th>
                                <th class="py-3 px-6 font-medium">Rute</th>
                                <th class="py-3 px-6 font-medium">Armada</th>
                                <th class="py-3 px-6 font-medium">Ketersediaan</th>
                                <th class="py-3 px-6 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-surface-container-high">
                            @forelse($jadwalHariIni as $jadwal)
                            <tr class="hover:bg-surface-container-lowest/80 transition-colors">
                                <td class="py-4 px-6">
                                    <span class="font-mono font-bold text-primary">{{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }}</span>
                                </td>
                                <td class="py-4 px-6 font-medium text-on-surface">
                                    {{ $jadwal->rute->kota_asal }} &rarr; {{ $jadwal->rute->kota_tujuan }}
                                </td>
                                <td class="py-4 px-6 text-on-surface-variant">
                                    {{ $jadwal->armada->nama }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-16 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                                            @php
                                                $percentage = max(0, min(100, (($jadwal->armada->kapasitas - $jadwal->sisa_kursi) / $jadwal->armada->kapasitas) * 100));
                                                $color = $jadwal->sisa_kursi > 0 ? 'bg-primary' : 'bg-error';
                                            @endphp
                                            <div class="h-full {{ $color }}" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <span class="text-xs text-on-surface-variant">{{ $jadwal->sisa_kursi }}/{{ $jadwal->armada->kapasitas }} Sisa</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <x-badge-status :status="$jadwal->status" />
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-on-surface-variant text-sm">
                                    Tidak ada jadwal keberangkatan untuk hari ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Popular Routes (Span 1) -->
        <div class="xl:col-span-1 space-y-6">
            <div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/15 shadow-sm">
                <h3 class="font-headline font-bold text-lg text-on-background mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#C9A84C]">trending_up</span>
                    5 Rute Terpopuler
                </h3>

                <div class="space-y-6">
                    @forelse($rutePopuler as $index => $rute)
                    <div>
                        <div class="flex justify-between items-end mb-2">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold w-5 h-5 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center">{{ $index + 1 }}</span>
                                <span class="text-sm font-medium text-on-surface capitalize">{{ $rute->kota_asal }} - {{ $rute->kota_tujuan }}</span>
                            </div>
                            <span class="text-xs font-bold text-primary">{{ number_format($rute->total_pemesanan) }} <span class="font-normal text-on-surface-variant">tiket</span></span>
                        </div>
                        <div class="w-full h-2 bg-surface-container-highest rounded-full overflow-hidden">
                            @php
                                $width = ($rute->total_pemesanan / $maxPopuler) * 100;
                            @endphp
                            <div class="h-full bg-gradient-to-r from-primary to-primary-container rounded-full" style="width: {{ $width }}%"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-sm text-on-surface-variant">
                        Belum ada data rute yang dipesan.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('trenChart').getContext('2d');
    
    // Create Gradient
    let gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(45, 106, 79, 0.4)'); // primary color with opacity
    gradient.addColorStop(1, 'rgba(45, 106, 79, 0.0)');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Jumlah Pemesanan',
                data: @json($data),
                borderColor: '#2D6A4F', // primary
                backgroundColor: gradient,
                borderWidth: 2,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#2D6A4F',
                pointBorderWidth: 2,
                pointRadius: 3,
                pointHoverRadius: 5,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(28, 28, 21, 0.9)',
                    titleFont: { family: 'Inter', size: 13 },
                    bodyFont: { family: 'Inter', size: 14, weight: 'bold' },
                    padding: 10,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' Tiket';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: { family: 'Inter', size: 11 },
                        color: '#707973',
                        maxTicksLimit: 10
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(191, 201, 193, 0.2)',
                        drawBorder: false
                    },
                    ticks: {
                        font: { family: 'Inter', size: 11 },
                        color: '#707973',
                        stepSize: 1,
                        beginAtZero: true
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
