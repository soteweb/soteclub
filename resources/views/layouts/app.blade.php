<!DOCTYPE html>
<html lang="es" class="h-full bg-[#f8f7f5]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'SoteClub | Gestión Deportiva y Social' }}</title>

    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="theme-color" content="#0f766e">

    <!-- Favicon -->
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
                    },
                    boxShadow: {
                        '2xs': '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
                        'xs': '0 1px 3px 0 rgba(0, 0, 0, 0.07), 0 1px 2px 0 rgba(0, 0, 0, 0.04)',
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
        /* Cifras numéricas, montos e importes con ancho tabular uniforme */
        .font-digital, .tabular-nums, table td, .font-mono {
            font-variant-numeric: tabular-nums lining-nums;
        }
        .font-digital {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            letter-spacing: -0.02em;
        }
        /* Chips y Estados Operativos: espaciado equilibrado y jerarquía tipográfica */
        .badge-status {
            letter-spacing: 0.06em;
            font-weight: 700;
            text-transform: uppercase;
        }
        [x-cloak] { display: none !important; }
    </style>

    @livewireStyles
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-[#f8f7f5] overflow-x-hidden" 
      x-data="{ 
          sidebarOpen: false, 
          sidebarCollapsed: localStorage.getItem('soteclub_sidebar_collapsed') === 'true',
          isDesktop: window.innerWidth >= 1024,
          init() {
              window.addEventListener('resize', () => {
                  this.isDesktop = window.innerWidth >= 1024;
                  if (this.isDesktop) {
                      this.sidebarOpen = false;
                  }
              });
          },
          isCollapsed() {
              return this.isDesktop && this.sidebarCollapsed;
          },
          toggleSidebar() {
              if (this.isDesktop) {
                  this.sidebarCollapsed = !this.sidebarCollapsed;
                  localStorage.setItem('soteclub_sidebar_collapsed', this.sidebarCollapsed);
              } else {
                  this.sidebarOpen = !this.sidebarOpen;
              }
          }
      }">

    <div class="min-h-screen flex">
        <!-- Sidebar Navigation -->
        @include('layouts.navigation')

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-300 ease-in-out">
            
            <!-- Topbar Header -->
            <header class="h-16 bg-white border-b border-slate-200/80 sticky top-0 z-30 flex items-center justify-between px-3 sm:px-6 lg:px-8 shadow-xs">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <!-- Sidebar Toggle Button (Móvil y Escritorio) -->
                    <button @click="toggleSidebar()" 
                            type="button" 
                            class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 focus:outline-none transition-colors cursor-pointer shrink-0"
                            aria-label="Alternar menú lateral"
                            title="Expandir / Contraer menú">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Page Title or Breadcrumb -->
                    <div class="min-w-0">
                        <h1 class="text-sm sm:text-base font-bold text-slate-900 truncate">
                            {{ $headerTitle ?? 'SoteClub Management' }}
                        </h1>
                        <p class="text-[11px] text-slate-500 hidden sm:block truncate">
                            {{ $headerSubtitle ?? 'Club Social y Deportivo' }}
                        </p>
                    </div>
                </div>

                <!-- Right Topbar Controls -->
                <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                    @php $authUser = auth()->user(); @endphp

                    @if($authUser && $authUser->canAccessAdmin())
                        @if($authUser->isGatekeeper() || $authUser->isAdmin())
                            <!-- Quick Portería Pill -->
                            <a href="{{ route('porteria.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-none bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold transition">
                                <span class="w-2 h-2 rounded-none bg-emerald-500 animate-pulse"></span>
                                <span>Portería QR</span>
                            </a>
                        @endif

                        @if($authUser->isCashier() || $authUser->isAdmin())
                            <!-- Quick Caja Pill -->
                            <a href="{{ route('caja.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-none bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 text-xs font-bold transition">
                                <span>💵 Cobrar Cuota</span>
                            </a>
                        @endif
                    @else
                        <!-- Socio Quick Pill -->
                        <a href="{{ route('socio.cuotas') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-none bg-teal-50 text-teal-800 border border-teal-200 text-xs font-bold transition">
                            <span>🧾 Mis Cuotas</span>
                        </a>
                    @endif

                    <!-- User Pill Dropdown -->
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen" 
                                @click.outside="userMenuOpen = false"
                                type="button" 
                                class="flex items-center gap-2 p-1.5 sm:px-3 sm:py-1.5 border border-slate-300 hover:bg-slate-50 transition text-left cursor-pointer">
                            <div class="w-7 h-7 bg-teal-700 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <span class="block text-xs font-bold text-slate-800 leading-tight">{{ auth()->user()->name ?? 'Usuario' }}</span>
                                <span class="block text-[10px] text-slate-500 capitalize leading-none">{{ auth()->user()->role ?? 'Socio' }}</span>
                            </div>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="userMenuOpen" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white border border-slate-300 shadow-md py-1 z-50">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-800">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('socio.carnet') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 font-medium">Mi Carnet Digital</a>
                            @if(auth()->user()->canAccessAdmin())
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 font-medium">Panel Principal</a>
                            @else
                                <a href="{{ route('socio.cuotas') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 font-medium">Mis Cuotas</a>
                                <a href="{{ route('socio.reservas') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 font-medium">Mis Reservas</a>
                            @endif
                            <div class="border-t border-slate-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 font-semibold cursor-pointer">
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content Slot -->
            <main class="flex-1 py-6 px-4 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">
                <!-- Flash Alert Error -->
                @if (session('error'))
                    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 p-4 text-rose-800 flex items-center justify-between shadow-xs" x-data="{ show: true }" x-show="show">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="text-xs font-semibold">{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" type="button" class="text-rose-400 hover:text-rose-600 transition-colors p-1 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                <!-- Flash Alert Success -->
                @if (session('message') || session('success'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 flex items-center justify-between shadow-xs" x-data="{ show: true }" x-show="show">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-xs font-semibold">{{ session('message') ?? session('success') }}</span>
                        </div>
                        <button @click="show = false" type="button" class="text-emerald-400 hover:text-emerald-600 transition-colors p-1 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="py-4 px-6 border-t border-[#f0eee9] text-center bg-white/70">
                <p class="text-xs text-slate-500 font-medium">
                    SoteClub&reg; v2.0 &bull; Sistema de Gestión de Clubes Deportivos y Socios &bull; Desarrollado por <a href="https://soteweb.com/" target="_blank" rel="noopener noreferrer" class="text-teal-700 hover:text-teal-800 font-bold underline transition-colors">Soteweb Tecnología</a>
                </p>
            </footer>
        </div>
    </div>

    @livewireScripts
</body>
</html>
