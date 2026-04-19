@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<header class="flex justify-between items-center mb-8">
    <div class="flex flex-col">
        <h2 class="font-headline text-3xl font-bold text-on-surface">Tambah Pengguna Baru</h2>
        <div class="flex items-center gap-2 text-sm text-on-surface-variant mt-2 font-label">
            <a href="{{ route('dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <a href="{{ route('user.index') }}" class="hover:text-primary transition-colors">Kelola User</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="font-medium text-primary">Tambah Baru</span>
        </div>
    </div>
    <a href="{{ route('user.index') }}" class="flex items-center gap-2 px-4 py-2 border border-outline-variant text-on-surface-variant rounded-lg hover:bg-surface-container-high transition-colors text-sm font-medium">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Kembali
    </a>
</header>

<div class="flex-1 flex justify-center pb-8 border-t border-surface-variant pt-8">
    <div class="w-full max-w-[700px] bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-8">
        
        <x-alert />

        <div class="flex flex-col items-center mb-8">
            <div class="w-24 h-24 rounded-full border-2 border-dashed border-outline-variant flex items-center justify-center bg-surface-container-low text-on-surface-variant cursor-not-allowed transition-colors mb-3">
                <span class="material-symbols-outlined text-3xl">photo_camera</span>
            </div>
            <span class="text-sm font-medium text-primary">Profile Avatar Default</span>
            <p class="text-xs text-on-surface-variant text-center mt-1">Sistem akan secara otomatis me-*generate* inisial nama<br>sebagai avatar default pengguna baru.</p>
        </div>

        <form action="{{ route('user.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Dua Kolom -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Lengkap -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-label text-on-surface-variant">Nama Lengkap</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">person</span>
                        <input name="name" type="text" value="{{ old('name') }}" required autofocus
                            class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm"/>
                    </div>
                </div>

                <!-- Alamat Email -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-label text-on-surface-variant">Alamat Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">mail</span>
                        <input name="email" type="email" value="{{ old('email') }}" required
                            class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm"/>
                    </div>
                </div>
            </div>

            <!-- Role Pengguna -->
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-label text-on-surface-variant">Role Pengguna</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">badge</span>
                    <select name="role" required class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-10 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm appearance-none cursor-pointer">
                        <option disabled selected value="">Pilih Role Akses Sistem</option>
                        <option value="super_admin" {{ old('role') === 'super_admin' ? 'selected' : '' }}>Super Admin (Hak Akses Penuh)</option>
                        <option value="admin_operasional" {{ old('role') === 'admin_operasional' ? 'selected' : '' }}>Admin Operasional (Manajemen Master Data)</option>
                        <option value="pelanggan" {{ old('role') === 'pelanggan' ? 'selected' : '' }}>Pelanggan (Hanya Order)</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                </div>
            </div>

            <!-- Password Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Password -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-label text-on-surface-variant">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                        <input name="password" type="password" required
                            class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm"/>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-label text-on-surface-variant">Konfirmasi Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                        <input name="password_confirmation" type="password" required
                            class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm"/>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-secondary-container/50 border border-secondary-container rounded-lg p-4 flex items-start gap-3 mt-4">
                <span class="material-symbols-outlined text-primary mt-0.5 text-xl">info</span>
                <p class="text-xs md:text-sm text-on-secondary-container leading-relaxed font-medium">
                    Password minimal 8 karakter. Setelah mendaftarkan pelanggan atau staf admin baru, berikan kredensial password mereka secara manual.
                </p>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-surface-variant mt-8">
                <a href="{{ route('user.index') }}" class="px-6 py-2.5 border border-outline-variant text-on-surface-variant rounded-lg hover:bg-surface-container-high transition-colors text-sm font-medium w-32 text-center">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg hover:shadow-lg hover:shadow-primary/20 transition-all text-sm font-medium flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-lg">save</span>
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
