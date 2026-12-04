@php
    $authUser = auth()->user();
    $currentRoute = request()->route() ? request()->route()->getName() : '';
@endphp

<!-- Mobile Sidebar Backdrop (Off-canvas) -->
<div x-show="sidebarOpen" 
     x-cloak
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 lg:hidden">
</div>

<!-- Sidebar Container (Base44 SaaS Style - Expands to w-64, Collapses to w-16 Mini Rail on Desktop) -->
<aside :class="{
           'translate-x-0': sidebarOpen, 
           '-translate-x-full': !sidebarOpen, 
           'lg:w-16': isCollapsed(), 
           'lg:w-64': !isCollapsed()
       }"
       class="fixed inset-y-0 left-0 z-50 w-72 lg:w-64 bg-[#fcfbfa] text-slate-800 flex flex-col transition-all duration-300 ease-in-out border-r border-[#eae8e4] shadow-2xl lg:shadow-none font-sans select-none overflow-x-hidden lg:static lg:h-screen lg:sticky lg:top-0 lg:shrink-0 lg:translate-x-0 lg:z-30">
        
    <!-- 1. Brand Header -->
    <div class="h-16 flex items-center border-b border-[#f0eee9] shrink-0"
         :class="isCollapsed() ? 'lg:justify-center px-2' : 'justify-between px-4'">
        
        <!-- Logo y Nombre (visible cuando el menú está expandido o en móvil) -->
        <a x-show="!isCollapsed()"
           href="{{ $authUser && $authUser->isMember() ? route('socio.carnet') : route('dashboard') }}" 
           class="flex items-center gap-2.5 group focus:outline-none" 
           title="SoteClub">
            <!-- SoteClub Teal/Emerald Badge -->
            <div class="w-9 h-9 bg-teal-600 flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform shrink-0 text-white font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex items-center gap-1.5 whitespace-nowrap transition-opacity">
                <span class="text-base font-black text-slate-900 tracking-tight">
                    Sote<span class="text-teal-600">Club</span>
                </span>
                @if($authUser && $authUser->isMember())
                    <span class="px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                        Socio
                    </span>
                @else
                    <span class="px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider bg-teal-50 text-teal-800 border border-teal-200">
                        Pro
                    </span>
                @endif
            </div>
        </a>

        <!-- Botón Toggle de Menú: NUNCA se oculta, permite contraer y expandir en cualquier estado -->
        <button @click="toggleSidebar()" 
                type="button"
                class="p-2 text-slate-500 hover:text-teal-700 hover:bg-[#f2f0eb] transition-colors cursor-pointer flex items-center justify-center"
                :title="isCollapsed() ? 'Expandir menú completo' : 'Contraer menú'">
            <!-- Móvil: Cruz para cerrar -->
            <svg class="w-5 h-5 lg:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            
            <!-- Desktop Expandido: Icono para contraer (hacia la izquierda) -->
            <svg x-show="!isCollapsed()" class="w-5 h-5 hidden lg:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>

            <!-- Desktop Contraído: Icono para expandir (hacia la derecha en teal destacado) -->
            <svg x-show="isCollapsed()" class="w-5 h-5 hidden lg:block text-teal-700 hover:text-teal-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
            </svg>
        </button>
    </div>

    <!-- 2. Navigation List -->
    <div @click="if (window.innerWidth < 1024) sidebarOpen = false" 
         class="flex-1 overflow-y-auto px-2.5 py-4 space-y-4" style="scrollbar-width: thin;">

        @if($authUser && $authUser->canAccessAdmin())
            <!-- SECCIÓN: OPERACIONES RÁPIDAS (EXCLUSIVO PERSONAL DEL CLUB) -->
            <div class="space-y-1">
                <div x-show="!isCollapsed()" class="px-3 flex items-center justify-between mb-1.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Operaciones Diarias</p>
                </div>

                @if($authUser->isAdmin())
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ $currentRoute === 'dashboard' ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Dashboard Principal' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ $currentRoute === 'dashboard' ? 'text-teal-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Panel General</span>
                    </a>
                @endif

                @if($authUser->isGatekeeper())
                    <!-- Portería y Molinete -->
                    <a href="{{ route('porteria.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'porteria') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Control Portería & QR' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'porteria') ? 'text-teal-600' : 'text-emerald-500 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate flex items-center justify-between w-full">
                            <span>Portería / Molinete</span>
                            <span class="text-[9px] bg-emerald-100 text-emerald-800 px-1 font-bold">QR</span>
                        </span>
                    </a>
                @endif

                @if($authUser->isCashier())
                    <!-- Caja y Cobranzas -->
                    <a href="{{ route('caja.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ $currentRoute === 'caja.index' ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Caja y Cobranzas' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ $currentRoute === 'caja.index' ? 'text-teal-600' : 'text-amber-500 group-hover:text-amber-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Caja & Cobranzas</span>
                    </a>

                    <!-- Tesorería & Gastos -->
                    <a href="{{ route('caja.movements.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'caja.movements') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Tesorería & Gastos' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'caja.movements') ? 'text-teal-600' : 'text-emerald-600 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Tesorería & Gastos</span>
                    </a>
                @endif

                <!-- Reservas e Instalaciones -->
                <a href="{{ route('reservas.index') }}" 
                   class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'reservas') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                   :title="isCollapsed() ? 'Reservas & Turnos' : ''">
                    <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'reservas') ? 'text-teal-600' : 'text-indigo-500 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span x-show="!isCollapsed()" class="truncate">Reservas & Turnos</span>
                </a>

                <!-- Invitados & Pases Diarios -->
                <a href="{{ route('invitados.index') }}" 
                   class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'invitados') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                   :title="isCollapsed() ? 'Invitados & Pases Diarios' : ''">
                    <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'invitados') ? 'text-teal-600' : 'text-purple-500 group-hover:text-purple-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                    <span x-show="!isCollapsed()" class="truncate">Invitados & Pases</span>
                </a>
            </div>

            <!-- SECCIÓN: GESTIÓN DEL CLUB -->
            <div class="space-y-1">
                <div x-show="!isCollapsed()" class="px-3 flex items-center justify-between mb-1.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Administración</p>
                </div>

                @if($authUser->isAdmin() || $authUser->isCashier())
                    <!-- Padrón de Socios -->
                    <a href="{{ route('socios.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'socios') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Padrón de Socios' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'socios') ? 'text-teal-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Padrón de Socios</span>
                    </a>

                    <!-- Cuotas y Facturación -->
                    <a href="{{ route('cuotas.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'cuotas') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Gestión de Cuotas' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'cuotas') ? 'text-teal-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Cuotas & Facturación</span>
                    </a>
                @endif

                @if($authUser->isAdmin())
                    <!-- Planes de Membresía -->
                    <a href="{{ route('planes.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'planes') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Planes de Membresía' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'planes') ? 'text-teal-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Planes de Membresía</span>
                    </a>

                    <!-- Catálogo de Instalaciones -->
                    <a href="{{ route('instalaciones.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'instalaciones') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Instalaciones y Canchas' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'instalaciones') ? 'text-teal-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Instalaciones & Canchas</span>
                    </a>
                @endif

                @if($authUser->isAdmin() || $authUser->isGatekeeper())
                    <!-- Auditoría de Accesos -->
                    <a href="{{ route('accesos.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'accesos') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                       :title="isCollapsed() ? 'Auditoría de Accesos' : ''">
                        <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'accesos') ? 'text-teal-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Historial de Accesos</span>
                    </a>
                @endif
            </div>
        @endif

        <!-- SECCIÓN: PORTAL DEL SOCIO (SIEMPRE VISIBLE PARA EL SOCIO) -->
        <div class="space-y-1 {{ $authUser && $authUser->canAccessAdmin() ? 'pt-2 border-t border-slate-200/60' : '' }}">
            <div x-show="!isCollapsed()" class="px-3 flex items-center justify-between mb-1.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-teal-700">
                    {{ $authUser && $authUser->isMember() ? 'Mi Cuenta de Socio' : 'Portal del Socio' }}
                </p>
            </div>

            <!-- Carnet Digital -->
            <a href="{{ route('socio.carnet') }}" 
               class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'socio.carnet') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
               :title="isCollapsed() ? 'Mi Carnet Digital' : ''">
                <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'socio.carnet') ? 'text-teal-600' : 'text-teal-500 group-hover:text-teal-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                </svg>
                <span x-show="!isCollapsed()" class="truncate">Mi Carnet Digital</span>
            </a>

            <!-- Mis Cuotas -->
            <a href="{{ route('socio.cuotas') }}" 
               class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'socio.cuotas') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
               :title="isCollapsed() ? 'Mis Cuotas y Pagos' : ''">
                <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'socio.cuotas') ? 'text-teal-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-show="!isCollapsed()" class="truncate">Mis Cuotas & Pagos</span>
            </a>

            <!-- Reservar Online -->
            <a href="{{ route('socio.reservas') }}" 
               class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold transition-colors group relative {{ str_starts_with($currentRoute, 'socio.reservas') ? 'bg-teal-50 text-teal-900 font-bold border border-teal-200/60 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
               :title="isCollapsed() ? 'Reservar Instalaciones' : ''">
                <svg class="w-4 h-4 shrink-0 {{ str_starts_with($currentRoute, 'socio.reservas') ? 'text-teal-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span x-show="!isCollapsed()" class="truncate">Reservar Instalaciones</span>
            </a>
        </div>
    </div>

    <!-- 3. User Footer Profile -->
    <div class="p-3 border-t border-[#f0eee9] bg-white/60">
        <div class="flex items-center gap-2.5" :class="isCollapsed() ? 'justify-center' : 'justify-between'">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 bg-teal-700 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                    {{ strtoupper(substr($authUser->name ?? 'U', 0, 1)) }}
                </div>
                <div x-show="!isCollapsed()" class="min-w-0 transition-opacity">
                    <p class="text-xs font-bold text-slate-900 truncate">{{ $authUser->name ?? 'Usuario' }}</p>
                    <p class="text-[10px] text-teal-700 font-semibold uppercase tracking-wider capitalize truncate">
                        {{ $authUser->role ?? 'Socio' }}
                    </p>
                </div>
            </div>

            <!-- Botón Cerrar Sesión -->
            <form method="POST" action="{{ route('logout') }}" x-show="!isCollapsed()">
                @csrf
                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer" title="Cerrar Sesión">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
