@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-headline text-on-surface mb-6">@yield('title')</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-variant flex flex-col gap-2">
            <span class="text-sm font-medium text-on-surface-variant">Total Pemesanan Hari Ini</span>
            <span class="text-3xl font-bold text-primary">{{ $totalPemesananHariIni }}</span>
        </div>

        <!-- Card 2 -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-variant flex flex-col gap-2">
            <span class="text-sm font-medium text-on-surface-variant">Total Pemesanan Bulan Ini</span>
            <span class="text-3xl font-bold text-primary">{{ $totalPemesananBulanIni }}</span>
        </div>

        <!-- Card 3 -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-variant flex flex-col gap-2">
            <span class="text-sm font-medium text-on-surface-variant">Pendapatan Bulan Ini</span>
            <span class="text-3xl font-bold text-tertiary">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Jadwal Hari Ini -->
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant overflow-hidden">
            <div class="px-6 py-4 border-b border-surface-variant bg-surface-container-low">
                <h2 class="font-headline text-xl text-on-surface">Jadwal Keberangkatan Hari Ini</h2>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left text-sm text-on-surface">
                    <thead class="bg-surface border-b border-surface-variant">
                        <tr>
                            <th class="px-6 py-3 font-medium text-on-surface-variant">Rute</th>
                            <th class="px-6 py-3 font-medium text-on-surface-variant">Waktu</th>
                            <th class="px-6 py-3 font-medium text-on-surface-variant">Armada</th>
                            <th class="px-6 py-3 font-medium text-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalHariIni as $jadwal)
                        <tr class="border-b border-surface-variant last:border-0 hover:bg-surface-container transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-medium">{{ $jadwal->rute->kota_asal }} &rarr; {{ $jadwal->rute->kota_tujuan }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium">{{ substr($jadwal->jam_berangkat, 0, 5) }}</span>
                            </td>
                            <td class="px-6 py-4">{{ $jadwal->armada->nama }}</td>
                            <td class="px-6 py-4">
                                <x-badge-status :status="$jadwal->status" />
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-on-surface-variant">
                                Tidak ada jadwal keberangkatan hari ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rute Populer -->
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant overflow-hidden">
            <div class="px-6 py-4 border-b border-surface-variant bg-surface-container-low">
                <h2 class="font-headline text-xl text-on-surface">5 Rute Terpopuler</h2>
            </div>
            <div class="p-6">
                <ul class="space-y-4">
                    @forelse($rutePopuler as $index => $rute)
                    <li class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-sm">
                                {{ $index + 1 }}
                            </div>
                            <span class="font-medium text-on-surface">{{ $rute->kota_asal }} &rarr; {{ $rute->kota_tujuan }}</span>
                        </div>
                        <span class="text-sm font-medium text-on-surface-variant bg-surface-variant px-3 py-1 rounded-full">
                            {{ $rute->pemesanan_count }} Pemesanan
                        </span>
                    </li>
                    @empty
                    <li class="text-center text-on-surface-variant py-4">
                        Belum ada data pemesanan.
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const trenData = @json($trenPemesanan);
    console.log('Tren Pemesanan 7 Hari Terakhir:', trenData);
</script>
@endpush
