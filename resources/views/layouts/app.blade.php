<!DOCTYPE html>
<html class="antialiased" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'The Sanctuary') }}</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "inverse-primary": "#95d4b3",
                        "primary": "#0f5238",
                        "error": "#ba1a1a",
                        "on-error-container": "#93000a",
                        "inverse-surface": "#313129",
                        "on-primary-fixed": "#002114",
                        "error-container": "#ffdad6",
                        "on-secondary-container": "#526a5c",
                        "outline-variant": "#bfc9c1",
                        "tertiary-fixed-dim": "#75daa8",
                        "on-primary": "#ffffff",
                        "surface-container-high": "#ece8dd",
                        "surface": "#fdf9ee",
                        "on-secondary-fixed-variant": "#354c3f",
                        "secondary-fixed": "#cfe9d8",
                        "surface-tint": "#2c694e",
                        "surface-bright": "#fdf9ee",
                        "on-primary-fixed-variant": "#0e5138",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#e6e2d8",
                        "on-secondary-fixed": "#092016",
                        "secondary": "#4c6357",
                        "on-secondary": "#ffffff",
                        "on-background": "#1c1c15",
                        "primary-fixed-dim": "#95d4b3",
                        "tertiary": "#005236",
                        "on-primary-container": "#a8e7c5",
                        "primary-container": "#2d6a4f",
                        "on-surface": "#1c1c15",
                        "primary-fixed": "#b1f0ce",
                        "surface-container-highest": "#e6e2d8",
                        "tertiary-container": "#006d48",
                        "surface-container-low": "#f7f3e8",
                        "secondary-fixed-dim": "#b3ccbd",
                        "surface-container": "#f2eee3",
                        "tertiary-fixed": "#92f7c3",
                        "on-error": "#ffffff",
                        "outline": "#707973",
                        "background": "#fdf9ee",
                        "on-tertiary-container": "#89edba",
                        "secondary-container": "#cfe9d8",
                        "on-surface-variant": "#404943",
                        "surface-dim": "#dddacf",
                        "on-tertiary-fixed-variant": "#005235",
                        "on-tertiary-fixed": "#002113",
                        "inverse-on-surface": "#f4f1e6",
                        "on-tertiary": "#ffffff"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    fontFamily: {
                        "headline": ["Noto Serif", "serif"],
                        "body": ["Inter", "sans-serif"],
                        "label": ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(253, 249, 238, 0.7);
            backdrop-filter: blur(20px);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #1B4332 0%, #2D6A4F 100%);
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body h-screen overflow-hidden flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-surface-container-lowest border-r border-surface-variant flex flex-col items-center py-6 h-full flex-shrink-0">
        <!-- Logo -->
        <div class="flex items-center gap-2 mb-8 px-6 w-full">
            <span class="material-symbols-outlined text-3xl text-primary" style="font-variation-settings: 'FILL' 1;">eco</span>
            <span class="font-headline text-xl text-primary">The Sanctuary</span>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 w-full px-4 space-y-2 overflow-y-auto">
            <!-- Dashboard (semua role) -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary border border-primary/20 text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-medium text-sm">Dashboard</span>
            </a>

            <!-- Jadwal Perjalanan (semua role) -->
            <a href="{{ route('jadwal.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('jadwal.*') ? 'bg-primary border border-primary/20 text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined">calendar_month</span>
                <span class="font-medium text-sm">Jadwal Perjalanan</span>
            </a>

            <!-- Pemesanan (semua role) -->
            <a href="{{ route('pemesanan.index') }}" class="flex items-center justify-between px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('pemesanan.*') ? 'bg-primary border border-primary/20 text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined">book_online</span>
                    <span class="font-medium text-sm">Pemesanan</span>
                </div>
                @php
                    $pendingQuery = \App\Models\Pemesanan::where('status', 'menunggu_pembayaran');
                    if(auth()->check() && !auth()->user()->hasRole(['super_admin', 'admin_operasional'])) {
                        $pendingQuery->where('user_id', auth()->id());
                    }
                    $pendingCount = auth()->check() ? $pendingQuery->count() : 0;
                @endphp
                @if($pendingCount > 0)
                <span class="bg-error text-on-error min-w-5 h-5 flex items-center justify-center rounded-full text-[10px] font-bold px-1 shadow-sm">
                    {{ $pendingCount }}
                </span>
                @endif
            </a>

            @hasanyrole('super_admin|admin_operasional')
            <!-- Rute (admin saja) -->
            <a href="{{ route('rute.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('rute.*') ? 'bg-primary border border-primary/20 text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined">route</span>
                <span class="font-medium text-sm">Rute</span>
            </a>

            <!-- Armada (admin saja) -->
            <a href="{{ route('armada.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('armada.*') ? 'bg-primary border border-primary/20 text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined">directions_bus</span>
                <span class="font-medium text-sm">Armada</span>
            </a>

            <!-- Laporan (admin saja) -->
            <a href="{{ route('laporan.pemesanan') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('laporan.*') ? 'bg-primary border border-primary/20 text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined">bar_chart</span>
                <span class="font-medium text-sm">Laporan</span>
            </a>
            @endhasanyrole

            <!-- Kelola User (super_admin saja) -->
            @hasrole('super_admin')
            <a href="{{ route('user.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('user.*') ? 'bg-primary border border-primary/20 text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined">manage_accounts</span>
                <span class="font-medium text-sm">Kelola User</span>
            </a>
            @endhasrole
        </nav>

        <!-- User Info & Logout -->
        <div class="w-full px-4 mt-auto border-t border-surface-variant pt-4">
            <div class="flex items-center gap-3 px-4 py-2 mb-2">
                <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold uppercase">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="text-sm font-medium text-on-surface truncate">{{ Auth::user()->name ?? 'User' }}</span>
                    <span class="text-xs text-on-surface-variant truncate capitalize">{{ str_replace('_', ' ', Auth::user()->roles->pluck('name')->first() ?? 'Guest') }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-error hover:bg-error-container rounded-lg transition-colors">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="text-sm font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-y-auto bg-surface relative">
        <div class="p-8">
            <x-alert />
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
