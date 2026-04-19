@extends('layouts.app')

@section('title', 'Buat Jadwal Baru')

@section('content')
<!-- Header -->
<header class="mb-8 flex justify-between items-start">
    <div>
        <h2 class="text-3xl font-headline text-on-surface">Buat Jadwal Baru</h2>
        <p class="text-sm text-on-surface-variant mt-1">Konfigurasi Rute, Armada, dan Penetapan Harga Perjalanan.</p>
    </div>
    <a href="{{ route('jadwal.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg text-on-surface-variant hover:text-primary border border-outline-variant/30 hover:bg-surface-container-low transition-colors text-sm font-medium shadow-sm">
        <span class="material-symbols-outlined">arrow_back</span>
        Kembali
    </a>
</header>

<x-alert />

<!-- Form Content -->
<form action="{{ route('jadwal.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 pb-10">
    @csrf

    <!-- Left Card: Form Inputs (60%) -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-surface-container-lowest rounded-xl p-8 relative overflow-hidden group shadow-[0_20px_40px_rgba(15,82,56,0.05)]">
            <!-- Left Green Accent -->
            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary rounded-l-xl"></div>
            
            <h3 class="text-lg font-headline text-on-surface mb-8 border-b border-surface-variant pb-2">Informasi Perjalanan</h3>
            
            <div class="space-y-6">
                <!-- Rute -->
                <div>
                    <label class="block text-sm font-label text-on-surface-variant mb-2">Pilih Rute <span class="text-error">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline">location_on</span>
                        </div>
                        <select name="rute_id" required class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant/30 rounded-lg text-on-surface focus:ring-2 focus:ring-primary focus:outline-none appearance-none transition-shadow">
                            <option disabled selected value="">Pilih Rute Perjalanan...</option>
                            @foreach($rutes as $rute)
                                <option value="{{ $rute->id }}" {{ old('rute_id') == $rute->id ? 'selected' : '' }}>
                                    {{ $rute->kota_asal }} &rarr; {{ $rute->kota_tujuan }} (±{{ $rute->durasi_menit }} menit)
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline">expand_more</span>
                        </div>
                    </div>
                    @error('rute_id') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
                </div>

                <!-- Armada -->
                <div>
                    <label class="block text-sm font-label text-on-surface-variant mb-2">Pilih Armada <span class="text-error">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline">directions_bus</span>
                        </div>
                        <select name="armada_id" required class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant/30 rounded-lg text-on-surface focus:ring-2 focus:ring-primary focus:outline-none appearance-none transition-shadow">
                            <option disabled selected value="">Pilih Kendaraan...</option>
                            @foreach($armadas as $armada)
                                <option value="{{ $armada->id }}" {{ old('armada_id') == $armada->id ? 'selected' : '' }}>
                                    {{ $armada->nama }} - {{ $armada->plat_nomor }} (Kapasitas: {{ $armada->kapasitas }})
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline">expand_more</span>
                        </div>
                    </div>
                    @error('armada_id') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-label text-on-surface-variant mb-2">Tanggal Keberangkatan <span class="text-error">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline">calendar_today</span>
                        </div>
                        <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat') }}" required min="{{ date('Y-m-d') }}" class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant/30 rounded-lg text-on-surface focus:ring-2 focus:ring-primary focus:outline-none transition-shadow" />
                    </div>
                    @error('tanggal_berangkat') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
                </div>

                <!-- Waktu -->
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-label text-on-surface-variant mb-2">Jam Berangkat <span class="text-error">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-outline">schedule</span>
                            </div>
                            <input type="time" name="jam_berangkat" value="{{ old('jam_berangkat') }}" required class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant/30 rounded-lg text-on-surface focus:ring-2 focus:ring-primary focus:outline-none transition-shadow" />
                        </div>
                        @error('jam_berangkat') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-label text-on-surface-variant mb-2">Jam Tiba (Estimasi)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-outline">update</span>
                            </div>
                            <input type="time" name="jam_tiba" value="{{ old('jam_tiba') }}" class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant/30 rounded-lg text-on-surface focus:ring-2 focus:ring-primary focus:outline-none transition-shadow" />
                        </div>
                        @error('jam_tiba') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Harga Tiket -->
                <div>
                    <label class="block text-sm font-label text-on-surface-variant mb-2">Harga Tiket (per kursi) <span class="text-error">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-primary font-medium font-mono text-sm">Rp</span>
                        </div>
                        <input type="number" name="harga" value="{{ old('harga') }}" required min="1000" class="w-full pl-12 pr-4 py-3 bg-surface-container-low border border-outline-variant/30 rounded-lg text-on-surface focus:ring-2 focus:ring-primary transition-shadow font-mono font-medium" placeholder="85000" />
                    </div>
                    @error('harga') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
                </div>

                <!-- Catatan -->
                <div>
                    <label class="block text-sm font-label text-on-surface-variant mb-2 flex justify-between">
                        <span>Catatan Tambahan</span>
                        <span class="text-outline-variant">Opsional</span>
                    </label>
                    <textarea name="catatan" rows="3" class="w-full p-4 bg-surface-container-low border border-outline-variant/30 rounded-lg text-on-surface focus:ring-2 focus:ring-primary focus:outline-none transition-shadow resize-none placeholder:text-outline">{{ old('catatan') }}</textarea>
                    @error('catatan') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
                </div>
                
                <div class="flex justify-end pt-4 border-t border-surface-variant">
                    <button type="submit" class="px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg font-medium shadow-[0_10px_20px_rgba(15,82,56,0.1)] hover:opacity-90 transition-opacity flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">save</span>
                        Simpan Jadwal Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Card: Setup Guide (40%) -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-primary/5 rounded-xl p-8 sticky top-24 border border-primary/10">
            <h3 class="text-lg font-headline text-primary mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">info</span>
                Panduan Pembuatan
            </h3>
            <div class="space-y-4 text-sm text-on-surface-variant leading-relaxed">
                <p>Jadwal Perjalanan yang Anda buat di sini akan otomatis tampil di menu pelanggan untuk dipesan.</p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Kursi yang tersedia akan otomatis dikalkulasi sesuai kapasitas Armada aktif yang dipilih.</li>
                    <li>Pastikan Rute dan Armada adalah data master yang benar.</li>
                    <li>Tiket terjual tidak dapat dibatalkan melalui form edit, hanya melalui menu pemesanan/booking.</li>
                </ul>
            </div>
        </div>
    </div>
</form>
@endsection
