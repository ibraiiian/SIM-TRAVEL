@extends('layouts.app')

@section('title', 'Semua Notifikasi')

@section('content')
<header class="flex justify-between items-center mb-8">
    <div>
        <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-2 font-label">
            <a href="{{ route('dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="font-medium text-primary">Notifikasi</span>
        </div>
        <h1 class="text-3xl font-headline font-bold text-on-surface">Notifikasi</h1>
    </div>
    @if(auth()->user()->unreadNotifications->count() > 0)
    <form method="POST" action="{{ route('notifikasi.baca.semua') }}">
        @csrf
        <button type="submit" class="flex items-center gap-2 px-4 py-2 border border-primary-container text-primary-container rounded-lg hover:bg-primary-container hover:text-on-primary transition-colors text-sm font-medium">
            <span class="material-symbols-outlined text-lg">done_all</span>
            Tandai Semua Dibaca
        </button>
    </form>
    @endif
</header>

<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant overflow-hidden">
    <div class="divide-y divide-surface-variant/50">
        @forelse($notifications as $notif)
        <a href="{{ route('notifikasi.baca', $notif->id) }}" class="flex gap-4 px-6 py-4 hover:bg-surface-container-low transition-colors {{ !$notif->read_at ? 'bg-primary-fixed/5 border-l-4 border-primary' : 'border-l-4 border-transparent' }}">
            <div class="w-10 h-10 rounded-full flex-shrink-0 flex items-center justify-center
                {{ ($notif->data['tipe'] ?? '') === 'pemesanan_baru' ? 'bg-primary-container text-on-primary-container' : '' }}
                {{ ($notif->data['tipe'] ?? '') === 'pemesanan_dikonfirmasi' ? 'bg-tertiary-fixed text-on-tertiary-fixed' : '' }}
                {{ ($notif->data['tipe'] ?? '') === 'pemesanan_dibatalkan' ? 'bg-error-container text-on-error-container' : '' }}
                {{ !in_array($notif->data['tipe'] ?? '', ['pemesanan_baru','pemesanan_dikonfirmasi','pemesanan_dibatalkan']) ? 'bg-surface-variant text-on-surface-variant' : '' }}
            ">
                <span class="material-symbols-outlined text-[20px]">{{ $notif->data['icon'] ?? 'info' }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm text-on-surface leading-snug {{ !$notif->read_at ? 'font-medium' : '' }}">{{ $notif->data['pesan'] ?? '' }}</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-xs text-on-surface-variant">{{ $notif->created_at->diffForHumans() }}</span>
                    @if(!$notif->read_at)
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    @endif
                </div>
            </div>
            <div class="flex items-center">
                <span class="material-symbols-outlined text-outline-variant text-lg">chevron_right</span>
            </div>
        </a>
        @empty
        <div class="px-6 py-12 text-center">
            <span class="material-symbols-outlined text-4xl text-outline-variant mb-3 block">notifications_off</span>
            <p class="text-on-surface-variant font-medium">Belum ada notifikasi</p>
        </div>
        @endforelse
    </div>
    <div class="px-6 py-4 border-t border-surface-variant bg-surface-container-lowest">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
