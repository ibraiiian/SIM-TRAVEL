<!DOCTYPE html>
<html class="antialiased" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sinar Gemilang Travel') }}</title>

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
<body class="bg-surface text-on-surface font-body overflow-x-hidden min-h-screen">
    @yield('content')

    @stack('scripts')
</body>
</html>
