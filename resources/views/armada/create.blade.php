@extends('layouts.app')

@section('title', 'Tambah Armada')

@section('content')
<!-- Header -->
<header class="flex justify-between items-end mb-10">
    <div>
        <h2 class="text-4xl font-headline text-primary font-bold tracking-tight">Tambah Armada</h2>
        <p class="text-on-surface-variant mt-2 text-sm font-body">Silakan lengkapi form di bawah ini untuk menambahkan kendaraan.</p>
    </div>
    <a href="{{ route('armada.index') }}" class="bg-surface-variant text-on-surface-variant rounded-lg py-3 px-6 font-medium text-sm flex items-center justify-center gap-2 hover:bg-surface-dim transition-colors">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        <span>Kembali</span>
    </a>
</header>

<div class="bg-surface-container-lowest rounded-xl shadow-[0_20px_40px_rgba(15,82,56,0.05)] overflow-hidden max-w-4xl">
    <div class="p-8">
        <form action="{{ route('armada.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Armada -->
                <div class="flex flex-col gap-2">
                    <label for="nama" class="font-label text-sm font-medium text-on-surface-variant">Nama Armada <span class="text-error">*</span></label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface transition-colors" placeholder="Cth: Executive Surya">
                    @error('nama') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>

                <!-- Jenis Kendaraan -->
                <div class="flex flex-col gap-2">
                    <label for="jenis" class="font-label text-sm font-medium text-on-surface-variant">Jenis Kendaraan <span class="text-error">*</span></label>
                    <input type="text" name="jenis" id="jenis" value="{{ old('jenis') }}" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface transition-colors" placeholder="Cth: Toyota Hiace">
                    @error('jenis') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Plat Nomor -->
                <div class="flex flex-col gap-2">
                    <label for="plat_nomor" class="font-label text-sm font-medium text-on-surface-variant">Plat Nomor <span class="text-error">*</span></label>
                    <input type="text" name="plat_nomor" id="plat_nomor" value="{{ old('plat_nomor') }}" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface font-mono transition-colors" placeholder="D 1234 XY">
                    @error('plat_nomor') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>

                <!-- Kapasitas Kursi -->
                <div class="flex flex-col gap-2">
                    <label for="kapasitas" class="font-label text-sm font-medium text-on-surface-variant">Kapasitas Kursi <span class="text-error">*</span></label>
                    <input type="number" name="kapasitas" id="kapasitas" value="{{ old('kapasitas') }}" min="1" max="60" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface transition-colors">
                    <p class="text-[11px] text-outline">Kursi akan terbuat otomatis berdasar nilai ini.</p>
                    @error('kapasitas') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>

                <!-- Status -->
                <div class="flex flex-col gap-2">
                    <label for="status" class="font-label text-sm font-medium text-on-surface-variant">Status <span class="text-error">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface overflow-hidden">
                        <option value="aktif" {{ old('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="perawatan" {{ old('status') === 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                        <option value="tidak_aktif" {{ old('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Upload Foto -->
            <div class="flex flex-col gap-2 pt-2">
                <label for="foto" class="font-label text-sm font-medium text-on-surface-variant">Upload Foto Kendaraan</label>
                <input type="file" name="foto" id="foto" accept="image/png, image/jpeg, image/jpg" class="w-full text-sm text-on-surface-variant file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-surface-container-high file:text-on-surface hover:file:bg-surface-variant cursor-pointer">
                <p class="text-xs text-outline mt-1">Format: JPG, PNG. Maksimal: 2MB.</p>
                @error('foto') <span class="text-xs text-error">{{ $message }}</span> @enderror
            </div>

            <div class="pt-8 border-t border-surface-variant flex justify-end gap-3">
                <a href="{{ route('armada.index') }}" class="px-6 py-3 font-medium text-sm text-primary hover:bg-primary-container/20 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg py-3 px-8 font-medium text-sm shadow-[0_10px_20px_rgba(15,82,56,0.1)] hover:opacity-90 transition-opacity">Simpan Armada</button>
            </div>
        </form>
    </div>
</div>
@endsection
