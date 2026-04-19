@extends('layouts.app')

@section('title', 'Daftar Armada')

@section('content')
<!-- Header -->
<header class="flex justify-between items-end mb-10">
    <div>
        <h2 class="text-4xl font-headline text-primary font-bold tracking-tight">Master Data Armada</h2>
        <p class="text-on-surface-variant mt-2 text-sm font-body">Manage routes and fleet operations.</p>
    </div>
    <a href="{{ route('armada.create') }}" class="bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg py-3 px-6 font-medium text-sm flex items-center justify-center gap-2 shadow-[0_20px_40px_rgba(15,82,56,0.05)] hover:opacity-90 transition-opacity">
        <span class="material-symbols-outlined text-[20px]">add</span>
        <span>Tambah Armada</span>
    </a>
</header>

<x-alert />

<!-- Tabs -->
<div class="flex gap-8 border-b border-surface-variant mb-8 px-2">
    <a href="{{ route('rute.index') }}" class="pb-4 text-on-surface-variant font-medium border-b-2 border-transparent hover:text-primary transition-colors flex items-center gap-2 font-body text-sm">
        <span class="material-symbols-outlined text-[20px]">map</span>
        Daftar Rute
    </a>
    <button class="pb-4 text-primary font-bold border-b-2 border-primary flex items-center gap-2 font-body text-sm">
        <span class="material-symbols-outlined text-[20px]">directions_bus</span>
        Daftar Armada
    </button>
</div>

<div class="flex flex-col gap-6">
    <!-- Filters -->
    <form method="GET" action="{{ route('armada.index') }}" class="flex flex-col sm:flex-row items-center gap-4 bg-surface-container-lowest p-4 rounded-xl shadow-[0_20px_40px_rgba(15,82,56,0.05)]">
        <div class="flex-1 relative w-full">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
            <input type="text" name="q" value="{{ request('q') }}" class="w-full pl-12 pr-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-0 text-sm font-body text-on-surface placeholder:text-outline transition-colors" placeholder="Cari nama atau plat nomor...">
        </div>
        <div class="relative min-w-[200px] w-full sm:w-auto flex gap-2">
            <select name="status" class="w-full pl-4 pr-10 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-0 text-sm font-body text-on-surface appearance-none cursor-pointer">
                <option value="">Status: Semua</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="perawatan" {{ request('status') === 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                <option value="tidak_aktif" {{ request('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            <span class="material-symbols-outlined absolute right-[70px] top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
            <button type="submit" class="px-4 py-3 bg-surface-variant text-on-surface-variant rounded-lg hover:bg-surface-dim transition-colors">
                Filter
            </button>
        </div>
    </form>

    <!-- Table Card -->
    <div class="bg-surface-container-lowest rounded-xl shadow-[0_20px_40px_rgba(15,82,56,0.05)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant text-xs font-semibold uppercase tracking-wider border-b border-surface-variant">
                        <th class="px-6 py-4 w-16 text-center">No</th>
                        <th class="px-6 py-4">Foto</th>
                        <th class="px-6 py-4">Informasi Armada</th>
                        <th class="px-6 py-4">Plat Nomor</th>
                        <th class="px-6 py-4 text-center">Kapasitas</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant text-sm font-body text-on-surface">
                    @forelse($armadas as $index => $armada)
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="px-6 py-5 text-center text-outline">
                            {{ $armadas->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-5 text-center">
                            @if($armada->foto)
                                <img src="{{ Storage::url($armada->foto) }}" alt="{{ $armada->nama }}" class="w-12 h-12 rounded object-cover border border-outline-variant">
                            @else
                                <div class="w-12 h-12 rounded bg-surface-variant flex items-center justify-center text-on-surface-variant">
                                    <span class="material-symbols-outlined text-xl">directions_bus</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="font-bold text-on-surface">{{ $armada->nama }}</span>
                                <span class="text-xs text-on-surface-variant mt-0.5">{{ $armada->jenis }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5 font-mono font-medium text-on-surface">{{ $armada->plat_nomor }}</td>
                        <td class="px-6 py-5 text-center">
                            <span class="inline-flex items-center gap-1 bg-surface-container px-2 py-1 rounded-md text-xs font-semibold text-on-surface-variant">
                                <span class="material-symbols-outlined text-[14px]">chair</span> {{ $armada->kapasitas }} Kursi
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <x-badge-status :status="$armada->status" />
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('armada.show', $armada->id) }}" class="p-2 text-outline hover:text-primary transition-colors rounded-lg hover:bg-surface-container-high" title="Lihat Detail & Kursi">
                                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                                </a>
                                <a href="{{ route('armada.edit', $armada->id) }}" class="p-2 text-outline hover:text-primary transition-colors rounded-lg hover:bg-surface-container-high" title="Edit">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>
                                <form action="{{ route('armada.destroy', $armada->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus armada ini?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-outline hover:text-error transition-colors rounded-lg hover:bg-surface-container-high" title="Hapus">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-on-surface-variant">
                            Mmmm, tidak ada armada yang ditemukan. Coba ganti filter/pencarian Anda.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $armadas->links() }}
    </div>
</div>
@endsection
