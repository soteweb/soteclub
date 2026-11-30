@props([
    'title' => null,
    'description' => null,
    'robots' => null,
])

@php
    $siteName = 'SoteClub';
    $defaultTitle = 'SoteClub | Gestión Integral de Clubes Deportivos, Socios e Instalaciones';
    $pageTitle = isset($title) && trim((string)$title) ? trim((string)$title) : $defaultTitle;

    if (!str_contains($pageTitle, 'SoteClub')) {
        $pageTitle .= ' | ' . $siteName;
    }

    $pageDesc = $description ?? 'Sistema integral de administración para clubes deportivos y sociales: control de socios, cuotas periódicas, alquiler de instalaciones y control de accesos.';
    $pageRobots = $robots ?? 'noindex, nofollow';
@endphp
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="robots" content="{{ $pageRobots }}">
    <meta name="theme-color" content="#0f766e">

    <!-- Favicon Oficial SoteClub -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans (Geométrica moderna) & JetBrains Mono / Share Tech Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Share+Tech+Mono&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                borderRadius: {
                    none: '0px',
                    sm: '0px',
                    DEFAULT: '0px',
                    md: '0px',
                    lg: '0px',
                    xl: '0px',
                    '2xl': '0px',
                    '3xl': '0px',
                    full: '0px',
                },
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['"JetBrains Mono"', '"Share Tech Mono"', 'monospace'],
                    },
                    letterSpacing: {
                        tighter: '-0.04em',
                        tight: '-0.025em',
                        normal: '0em',
                        wide: '0.025em',
                        wider: '0.06em',
                        widest: '0.12em',
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        *, *::before, *::after {
            border-radius: 0px !important;
        }
        html, body {
            font-family: 'Plus Jakarta Sans', Inter, system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        .font-digital, .tabular-nums, table td, .font-mono {
            font-variant-numeric: tabular-nums lining-nums;
        }
        .font-digital {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            letter-spacing: -0.02em;
        }
        .badge-status {
            letter-spacing: 0.06em;
            font-weight: 700;
            text-transform: uppercase;
        }
        [x-cloak] { display: none !important; }
    </style>

    @livewireStyles
</head>
<body class="min-h-full font-sans antialiased text-slate-800 bg-[#f8f7f5] selection:bg-teal-600 selection:text-white">

    {{ $slot }}

    @livewireScripts
</body>
</html>
