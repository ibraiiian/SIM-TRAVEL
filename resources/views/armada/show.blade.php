@extends('layouts.app')

@push('styles')
<style>
    .seat-grid {
        display: grid;
        grid-template-columns: repeat(2, 44px) 32px repeat(2, 44px);
        gap: 12px;
        justify-content: center;
    }
</style>
@endpush

@section('content')
<!-- Header -->
<header class="flex justify-between items-end mb-10">
    <div>
        <nav class="flex text-xs text-on-surface-variant mb-2 gap-2 font-medium">
            <span class="opacity-60">Master Data</span>
            <span class="opacity-60">/</span>
            <a href="{{ route('armada.index') }}" class="opacity-80 hover:underline">Armada</a>
            <span class="opacity-60">/</span>
            <span class="text-primary">Detail</span>
        </nav>
        <h2 class="text-4xl font-headline text-primary font-bold tracking-tight">Detail Armada</h2>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('armada.edit', $armada->id) }}" class="flex items-center gap-2 px-5 py-2.5 border-2 border-primary-container text-primary-container font-semibold rounded-lg hover:bg-primary-container/5 transition-all text-sm">
            <span class="material-symbols-outlined text-lg">edit</span>
            Edit Armada
        </a>
        <a href="{{ route('armada.index') }}" class="px-5 py-2.5 bg-surface-container-high text-on-surface-variant font-semibold rounded-lg hover:bg-surface-variant transition-all text-sm">
            Kembali
        </a>
    </div>
</header>

<div class="max-w-6xl space-y-8">
    <!-- Top Info Card -->
    <div class="bg-surface-container-lowest p-8 rounded-xl flex items-center gap-8 shadow-[0_10px_30px_-15px_rgba(15,82,56,0.1)]">
        <div class="w-24 h-24 shrink-0 bg-primary-fixed flex items-center justify-center rounded-full text-primary-container">
            <span class="material-symbols-outlined text-5xl" style="font-variation-settings: 'FILL' 1;">directions_bus</span>
        </div>
        
        <div class="flex-1 flex flex-col sm:flex-row justify-between items-start gap-6">
            <div class="space-y-3">
                <div>
                    <h3 class="text-3xl font-headline font-bold text-on-background">{{ $armada->nama }}</h3>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-on-surface-variant font-medium">{{ $armada->jenis }}</span>
                        <span class="px-3 py-0.5 bg-surface-container-high text-on-surface-variant rounded font-mono text-sm tracking-wider font-bold">{{ $armada->plat_nomor }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-4 py-1.5 bg-surface-container text-on-secondary-fixed-variant rounded-full text-xs font-bold border border-surface-variant">{{ $armada->kapasitas }} Kursi</span>
                    <x-badge-status :status="$armada->status" />
                </div>
            </div>
            
            <div class="w-48 h-32 rounded-lg overflow-hidden border border-surface-variant shrink-0 bg-surface-container flex items-center justify-center relative">
                @if($armada->foto)
                    <img class="w-full h-full object-cover" src="{{ Storage::url($armada->foto) }}" alt="Foto Armada">
                @else
                    <span class="material-symbols-outlined text-5xl text-outline-variant">hide_image</span>
                    <span class="absolute bottom-2 text-[10px] uppercase font-bold text-outline">Tanpa Foto</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Content Grid for Seat Map -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Seat Map Card (Asymmetric Layout - Main Area) -->
        <div class="lg:col-span-8 bg-surface-container-lowest p-8 rounded-xl shadow-[0_10px_30px_-15px_rgba(15,82,56,0.05)] border border-surface-container">
            <div class="flex justify-between items-center mb-10 pb-6 border-b border-surface-variant/30">
                <div>
                    <h4 class="text-xl font-headline font-semibold text-on-background">Denah Kursi</h4>
                    <p class="text-on-surface-variant text-sm mt-1">Peta posisi kursi sistematis</p>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-surface border border-primary-container rounded flex items-center justify-center"></div>
                        <span class="text-xs font-semibold text-on-surface-variant">Posisi Kursi</span>
                    </div>
                    <span class="text-sm font-bold text-primary bg-primary-fixed px-3 py-1 rounded-lg">{{ $armada->kursis->count() }} Terdaftar</span>
                </div>
            </div>

            <div class="relative w-full max-w-sm mx-auto bg-surface-container-low rounded-3xl p-8 border border-surface-variant/50 overflow-hidden">
                <!-- Driver Area Decoration -->
                <div class="absolute top-0 inset-x-0 h-14 bg-surface-container-high/50 rounded-t-3xl flex items-center justify-center border-b border-surface-variant/30">
                    <span class="text-[10px] uppercase tracking-widest font-black text-on-surface-variant/40">Area Pengemudi</span>
                </div>
                
                <div class="mt-10 mb-4 text-center">
                    <span class="text-[10px] font-black tracking-widest text-on-surface-variant/30 uppercase">DEPAN</span>
                </div>
                
                @php
                    // Parse kursi into structured rows: group by row number
                    $seatsByRow = [];
                    foreach($armada->kursis as $kursi) {
                        preg_match('/([A-Z])(\d+)/', $kursi->nomor_kursi, $m);
                        if(count($m) === 3) {
                            $col = $m[1]; // A, B, C, D
                            $row = (int)$m[2]; // 1, 2, 3...
                            $seatsByRow[$row][$col] = $kursi;
                        }
                    }
                    ksort($seatsByRow);
                    $columns = ['A', 'B', 'C', 'D']; // Left window, Left aisle, Right aisle, Right window
                @endphp

                <div class="space-y-3 mx-auto" style="max-width: 220px;">
                    @foreach($seatsByRow as $rowNum => $seats)
                    <div class="flex items-center justify-center gap-0">
                        {{-- Left pair (A, B) --}}
                        <div class="flex gap-2">
                            @foreach(['A', 'B'] as $col)
                                @if(isset($seats[$col]))
                                <div class="w-11 h-11 bg-surface border-2 border-primary-container/60 rounded-lg flex items-center justify-center text-[11px] font-bold text-primary-container shadow-sm hover:bg-primary-fixed hover:border-primary transition-all cursor-default" title="Kursi {{ $seats[$col]->nomor_kursi }} — {{ ucfirst($seats[$col]->tipe) }}">
                                    {{ $seats[$col]->nomor_kursi }}
                                </div>
                                @else
                                <div class="w-11 h-11"></div>
                                @endif
                            @endforeach
                        </div>

                        {{-- Aisle --}}
                        <div class="w-8 flex items-center justify-center">
                            <div class="w-px h-8 bg-surface-variant/50"></div>
                        </div>

                        {{-- Right pair (C, D) --}}
                        <div class="flex gap-2">
                            @foreach(['C', 'D'] as $col)
                                @if(isset($seats[$col]))
                                <div class="w-11 h-11 bg-surface border-2 border-primary-container/60 rounded-lg flex items-center justify-center text-[11px] font-bold text-primary-container shadow-sm hover:bg-primary-fixed hover:border-primary transition-all cursor-default" title="Kursi {{ $seats[$col]->nomor_kursi }} — {{ ucfirst($seats[$col]->tipe) }}">
                                    {{ $seats[$col]->nomor_kursi }}
                                </div>
                                @else
                                <div class="w-11 h-11"></div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-6 text-center">
                    <span class="text-[10px] font-black tracking-widest text-on-surface-variant/30 uppercase">BELAKANG</span>
                </div>
            </div>
        </div>
        
        <!-- Info Side Panel -->
        <div class="col-span-1 lg:col-span-4 space-y-6">
            <div class="bg-primary text-on-primary p-6 rounded-xl relative overflow-hidden shadow-xl">
                <div class="relative z-10">
                    <h5 class="text-lg font-headline font-bold mb-2">Informasi Status</h5>
                    <div class="space-y-4 mt-6 text-sm">
                        <p class="opacity-90 leading-relaxed">
                            Armada digunakan saat membuat Jadwal Keberangkatan. 
                            Pastikan status armada selalu valid. Jika Armada ini dihapus, kursi yang terkait juga akan di-cascade.
                        </p>
                    </div>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-10">
                    <span class="material-symbols-outlined text-[120px]">analytics</span>
                </div>
            </div>
            
            <div class="bg-surface-container-high/50 p-6 rounded-xl border border-surface-variant/30">
                <h5 class="font-bold text-on-background mb-4">Informasi Tambahan</h5>
                <ul class="space-y-3 text-sm text-on-surface-variant">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-lg">event_available</span>
                        <span>Cocok untuk Rute Panjang/Pendek antar Provinsi</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-lg">settings</span>
                        <span>Dirawat secara berkala di pool pusat</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Footer Meta -->
    <div class="flex flex-col gap-4 pt-6 border-t border-surface-variant/30">
        <p class="text-xs text-on-surface-variant italic flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">info</span>
            Kursi otomatis di-generate berdasarkan perhitungan kapasitas yang diset.
        </p>
    </div>
</div>
@endsection
