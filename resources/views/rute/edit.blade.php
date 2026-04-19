@extends('layouts.app')

@section('title', 'Edit Rute')

@section('content')
<!-- Header -->
<header class="flex justify-between items-end mb-10">
    <div>
        <h2 class="text-4xl font-headline text-primary font-bold tracking-tight">Edit Rute: {{ $rute->kota_asal }} &rarr; {{ $rute->kota_tujuan }}</h2>
        <p class="text-on-surface-variant mt-2 text-sm font-body">Lakukan perubahan pada data rute di bawah ini.</p>
    </div>
    <a href="{{ route('rute.index') }}" class="bg-surface-variant text-on-surface-variant rounded-lg py-3 px-6 font-medium text-sm flex items-center justify-center gap-2 hover:bg-surface-dim transition-colors">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        <span>Kembali</span>
    </a>
</header>

<div class="bg-surface-container-lowest rounded-xl shadow-[0_20px_40px_rgba(15,82,56,0.05)] overflow-hidden max-w-3xl">
    <div class="p-8">
        <form action="{{ route('rute.update', $rute->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kota Asal -->
                <div class="flex flex-col gap-2">
                    <label for="kota_asal" class="font-label text-sm font-medium text-on-surface-variant">Kota Asal <span class="text-error">*</span></label>
                    <input type="text" name="kota_asal" id="kota_asal" value="{{ old('kota_asal', $rute->kota_asal) }}" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface transition-colors">
                    @error('kota_asal') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>

                <!-- Kota Tujuan -->
                <div class="flex flex-col gap-2">
                    <label for="kota_tujuan" class="font-label text-sm font-medium text-on-surface-variant">Kota Tujuan <span class="text-error">*</span></label>
                    <input type="text" name="kota_tujuan" id="kota_tujuan" value="{{ old('kota_tujuan', $rute->kota_tujuan) }}" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface transition-colors">
                    @error('kota_tujuan') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Durasi Menit -->
                <div class="flex flex-col gap-2">
                    <label for="durasi_menit" class="font-label text-sm font-medium text-on-surface-variant">Estimasi Durasi (Menit) <span class="text-error">*</span></label>
                    <input type="number" name="durasi_menit" id="durasi_menit" value="{{ old('durasi_menit', $rute->durasi_menit) }}" min="1" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface transition-colors">
                    @error('durasi_menit') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>

                <!-- Jarak KM -->
                <div class="flex flex-col gap-2">
                    <label for="jarak_km" class="font-label text-sm font-medium text-on-surface-variant">Jarak Jalur (Km) <span class="text-error">*</span></label>
                    <input type="number" step="0.1" name="jarak_km" id="jarak_km" value="{{ old('jarak_km', $rute->jarak_km) }}" min="0.1" required class="w-full px-4 py-3 bg-surface-container-low rounded-lg border-transparent focus:border-primary focus:ring-2 text-sm font-body text-on-surface transition-colors">
                    @error('jarak_km') <span class="text-xs text-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Status Aktif -->
            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="is_aktif" id="is_aktif" value="1" {{ old('is_aktif', $rute->is_aktif) ? 'checked' : '' }} class="w-5 h-5 rounded border-outline text-primary focus:ring-primary bg-surface-container-low cursor-pointer">
                <label for="is_aktif" class="font-label text-sm font-medium text-on-surface-variant cursor-pointer">Rute Aktif (Bisa Diatur Jadwal)</label>
                @error('is_aktif') <span class="text-xs text-error ml-2">{{ $message }}</span> @enderror
            </div>

            <div class="pt-6 border-t border-surface-variant flex justify-end gap-3">
                <a href="{{ route('rute.index') }}" class="px-6 py-3 font-medium text-sm text-primary hover:bg-primary-container/20 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg py-3 px-8 font-medium text-sm shadow-[0_10px_20px_rgba(15,82,56,0.1)] hover:opacity-90 transition-opacity">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
