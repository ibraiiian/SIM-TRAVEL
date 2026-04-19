@props(['status'])

@php
    $status = strtolower($status);
    $colorClass = 'bg-surface-variant text-on-surface-variant border-outline-variant'; // abu-abu

    if (in_array($status, ['tersedia', 'terkonfirmasi', 'aktif', 'lunas'])) {
        $colorClass = 'bg-primary-container text-on-primary-container border-primary/20'; // hijau
    } elseif (in_array($status, ['menunggu', 'perawatan', 'pending'])) {
        $colorClass = 'bg-yellow-100 text-yellow-800 border-yellow-200'; // kuning
    } elseif (in_array($status, ['dibatalkan', 'tidak_aktif', 'gagal'])) {
        $colorClass = 'bg-error-container text-on-error-container border-error/20'; // merah
    }
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded border text-xs font-medium uppercase tracking-wider {{ $colorClass }}">
    {{ str_replace('_', ' ', $status) }}
</span>
