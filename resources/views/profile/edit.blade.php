@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<header class="flex justify-between items-center mb-8">
    <div>
        <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-2 font-label">
            <a href="{{ route('dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="font-medium text-primary">Profil</span>
        </div>
        <h1 class="text-3xl font-headline font-bold text-on-surface">Profil Saya</h1>
    </div>
</header>

<div class="max-w-3xl space-y-8">
    {{-- Profile Info Card --}}
    <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant p-8 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary to-tertiary-fixed-dim"></div>
        
        <div class="flex items-center gap-6 mb-8">
            <div class="w-20 h-20 rounded-full bg-primary-container text-on-primary text-3xl font-bold flex items-center justify-center uppercase shadow-md">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 class="font-headline text-xl font-bold text-on-surface">{{ $user->name }}</h2>
                <p class="text-sm text-on-surface-variant">{{ $user->email }}</p>
                <span class="mt-1 inline-block bg-secondary-fixed text-on-secondary-fixed px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">
                    {{ str_replace('_', ' ', $user->roles->pluck('name')->first() ?? 'Pengguna') }}
                </span>
            </div>
        </div>

        @if (session('status') === 'profile-updated')
        <div class="bg-secondary-container/50 border border-secondary-container rounded-lg p-3 mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-lg">check_circle</span>
            <span class="text-sm text-on-secondary-container font-medium">Profil berhasil diperbarui.</span>
        </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('patch')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-label text-on-surface-variant">Nama Lengkap</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">person</span>
                        <input name="name" type="text" value="{{ old('name', $user->name) }}" required
                            class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"/>
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="text-xs text-error" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-label text-on-surface-variant">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">mail</span>
                        <input name="email" type="email" value="{{ old('email', $user->email) }}" required
                            class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"/>
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="text-xs text-error" />
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg hover:shadow-lg transition-all text-sm font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">save</span>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>

    {{-- Change Password Card --}}
    <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant p-8">
        <h3 class="font-headline text-lg font-bold text-on-surface mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary-container">lock</span>
            Ganti Password
        </h3>

        @if (session('status') === 'password-updated')
        <div class="bg-secondary-container/50 border border-secondary-container rounded-lg p-3 mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-lg">check_circle</span>
            <span class="text-sm text-on-secondary-container font-medium">Password berhasil diperbarui.</span>
        </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            @method('put')

            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-label text-on-surface-variant">Password Saat Ini</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                    <input name="current_password" type="password" required autocomplete="current-password"
                        class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"/>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="text-xs text-error" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-label text-on-surface-variant">Password Baru</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock_reset</span>
                        <input name="password" type="password" required autocomplete="new-password"
                            class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"/>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="text-xs text-error" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-label text-on-surface-variant">Konfirmasi Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                        <input name="password_confirmation" type="password" required autocomplete="new-password"
                            class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-4 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"/>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="text-xs text-error" />
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg hover:shadow-lg transition-all text-sm font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">vpn_key</span>
                    Update Password
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
