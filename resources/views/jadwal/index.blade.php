@extends('layouts.app')

@section('title', 'Jadwal Perjalanan')

@section('content')
<!-- Page Header & Actions -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-headline font-bold text-on-surface">Jadwal Perjalanan</h2>
        <p class="text-sm text-on-surface-variant mt-2 font-body">Pilih dan pantau jadwal untuk rute & armada operasional.</p>
    </div>
    @if(auth()->user()->hasRole(['super_admin', 'admin_operasional']))
    <a href="{{ route('jadwal.create') }}" class="bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg px-6 py-3 font-body text-sm font-medium flex items-center gap-2 shadow-[0_20px_40px_rgba(15,82,56,0.1)] hover:-translate-y-0.5 transition-transform">
        <span class="material-symbols-outlined">add</span>
        Buat Jadwal
    </a>
    @endif
</div>

<x-alert />

<!-- Filter Card -->
<form action="{{ route('jadwal.index') }}" method="GET" class="bg-surface-container-lowest rounded-xl p-6 shadow-[0_20px_40px_rgba(15,82,56,0.05)] mb-8 flex flex-wrap items-end gap-4">
    <div class="flex-1 min-w-[200px]">
        <label class="font-label text-sm text-on-surface-variant block mb-2">Tanggal</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-70">calendar_today</span>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="w-full bg-surface-container-high border-transparent rounded-lg py-3 pl-10 pr-4 text-sm font-body text-on-surface focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all" />
        </div>
    </div>
    <div class="flex-1 min-w-[200px]">
        <label class="font-label text-sm text-on-surface-variant block mb-2">Rute</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-70">pin_drop</span>
            <select name="rute_id" class="w-full bg-surface-container-high border-transparent rounded-lg py-3 pl-10 pr-10 text-sm font-body text-on-surface focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest appearance-none transition-all">
                <option value="">Semua Rute</option>
                @foreach($rutes as $rute)
                    <option value="{{ $rute->id }}" {{ request('rute_id') == $rute->id ? 'selected' : '' }}>
                        {{ $rute->kota_asal }} &rarr; {{ $rute->kota_tujuan }}
                    </option>
                @endforeach
            </select>
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-70 pointer-events-none">expand_more</span>
        </div>
    </div>
    <div class="flex-1 min-w-[200px]">
        <label class="font-label text-sm text-on-surface-variant block mb-2">Status</label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-70">filter_list</span>
            <select name="status" class="w-full bg-surface-container-high border-transparent rounded-lg py-3 pl-10 pr-10 text-sm font-body text-on-surface focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest appearance-none transition-all">
                <option value="">Semua Status</option>
                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="penuh" {{ request('status') == 'penuh' ? 'selected' : '' }}>Penuh</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-70 pointer-events-none">expand_more</span>
        </div>
    </div>
    <button type="submit" class="px-6 py-3 rounded-lg border border-primary text-primary font-body text-sm font-medium hover:bg-primary-container/10 transition-colors flex items-center gap-2">
        <span class="material-symbols-outlined text-sm">search</span>
        Filter
    </button>
    <a href="{{ route('jadwal.index') }}" class="px-4 py-3 rounded-lg text-on-surface-variant font-body text-sm font-medium hover:bg-surface-container-high transition-colors">
        Reset
    </a>
</form>

<!-- Main Table Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-[0_20px_40px_rgba(15,82,56,0.05)] overflow-hidden flex flex-col">
    <div class="overflow-x-auto">
        <table class="w-full text-left font-body text-sm whitespace-nowrap">
            <thead class="bg-surface-container-high text-on-surface font-semibold border-b border-surface-variant">
                <tr>
                    <th class="py-4 px-6">No</th>
                    <th class="py-4 px-6">Rute</th>
                    <th class="py-4 px-6">Armada</th>
                    <th class="py-4 px-6">Waktu</th>
                    <th class="py-4 px-6">Harga</th>
                    <th class="py-4 px-6">Sisa Kursi</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-on-surface divide-y divide-surface-variant">
                @forelse($jadwals as $index => $jadwal)
                <tr class="hover:bg-surface-container-low transition-colors group {{ $jadwal->status == 'dibatalkan' || $jadwal->status == 'selesai' ? 'opacity-60' : '' }}">
                    <td class="py-4 px-6 text-on-surface-variant">{{ $jadwals->firstItem() + $index }}</td>
                    <td class="py-4 px-6">
                        <div class="font-semibold text-on-surface">{{ $jadwal->rute->kota_asal }} &rarr; {{ $jadwal->rute->kota_tujuan }}</div>
                        <div class="text-xs text-on-surface-variant mt-0.5">Durasi {{ $jadwal->rute->durasi_menit }}m</div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-medium">{{ $jadwal->armada->nama }}</div>
                        <div class="text-xs text-on-surface-variant mt-0.5 font-mono">{{ $jadwal->armada->plat_nomor }}</div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-medium font-headline">{{ \Carbon\Carbon::parse($jadwal->tanggal_berangkat)->translatedFormat('d M Y') }}</div>
                        <div class="text-xs text-primary font-medium mt-0.5">{{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }} WIB</div>
                    </td>
                    <td class="py-4 px-6 font-headline font-semibold text-primary">Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            <span class="font-medium font-headline">{{ $jadwal->sisa_kursi }}/{{ $jadwal->armada->kapasitas }}</span>
                            <div class="w-16 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                                @php
                                    $terisi = $jadwal->armada->kapasitas - $jadwal->sisa_kursi;
                                    $persen = $jadwal->armada->kapasitas > 0 ? ($terisi / $jadwal->armada->kapasitas) * 100 : 0;
                                    $barColor = $persen == 100 ? 'bg-error' : 'bg-primary';
                                @endphp
                                <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <x-badge-status :status="$jadwal->status" />
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center justify-center gap-2 transition-opacity">
                            <a href="{{ route('jadwal.show', $jadwal->id) }}" class="p-2 rounded-lg text-secondary hover:bg-secondary-container transition-colors" title="Lihat Detail">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </a>
                            @if(auth()->user()->hasRole(['super_admin', 'admin_operasional']))
                            <form action="{{ route('jadwal.duplicate', $jadwal->id) }}" method="POST" onsubmit="return confirm('Duplikasi jadwal ini?');" class="inline-block">
                                @csrf
                                <button type="submit" class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-100 transition-colors" title="Duplikasi Jadwal">
                                    <span class="material-symbols-outlined text-[20px]">content_copy</span>
                                </button>
                            </form>
                            @if(!in_array($jadwal->status, ['dibatalkan', 'selesai']))
                            <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="p-2 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Edit Jadwal">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" onsubmit="return confirm('Batalkan jadwal ini?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-error hover:bg-error-container transition-colors" title="Batalkan Jadwal">
                                    <span class="material-symbols-outlined text-[20px]">cancel</span>
                                </button>
                            </form>
                            @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-10 text-center text-on-surface-variant">Belum ada jadwal perjalanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer inside Card -->
    <div class="bg-surface-container-highest/30 px-6 py-4 flex items-center justify-between border-t border-surface-variant/20 mt-auto">
        <div class="w-full">
            {{ $jadwals->links() }}
        </div>
    </div>
</div>
@endsection
