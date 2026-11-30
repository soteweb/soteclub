<x-app-layout>
    <x-slot:title>Panel General | SoteClub</x-slot>
    <x-slot:headerTitle>Tablero de Control Deportivo y Operativo</x-slot>
    <x-slot:headerSubtitle>Visión global del club, estado de padrón, recaudaciones y accesos</x-slot>

    <div class="space-y-6">

        <!-- Banner Superior de Bienvenida con accesos rápidos (Sin degradados, esquinas rectas y nítidas) -->
        <div class="bg-teal-900 border border-teal-800 p-6 sm:p-8 text-white relative">
            <div class="relative z-10 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 text-xs font-semibold text-teal-100 mb-3 border border-white/15">
                    <span class="w-2 h-2 bg-emerald-400"></span>
                    <span>Sistema Operativo en Línea &bull; PostgreSQL Conectado</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Bienvenido a SoteClub</h2>
                <p class="text-teal-100/90 text-sm sm:text-base mt-2 leading-relaxed">
                    Gestiona el ciclo de vida completo de socios, la emisión automatizada de cuotas, el control de acceso en molinetes y el alquiler de piscinas y salones deportivos.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('porteria.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-teal-950 text-xs font-bold border border-slate-200 hover:bg-teal-50 transition cursor-pointer">
                        <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Abrir Portería / Molinete</span>
                    </a>
                    <a href="{{ route('caja.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-teal-800 hover:bg-teal-700 text-white border border-white/20 text-xs font-bold transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Ventanilla de Cobranzas</span>
                    </a>
                    <a href="{{ route('socios.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Nuevo Socio</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Fila de KPIs Principales -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- Total Socios -->
            <div class="bg-white p-5 border border-slate-300 shadow-2xs flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Socios</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight tabular-nums">{{ $totalMembers }}</h3>
                    <div class="flex items-center gap-1.5 mt-2 text-[10px]">
                        <span class="badge-status text-emerald-800 bg-emerald-50 px-2 py-0.5 border border-emerald-300 font-bold">{{ $activeMembers }} Al Día</span>
                        <span class="badge-status text-rose-800 bg-rose-50 px-2 py-0.5 border border-rose-300 font-bold">{{ $arrearsMembers }} En Mora</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 border border-teal-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>

            <!-- Recaudación Mes -->
            <div class="bg-white p-5 border border-slate-300 shadow-2xs flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Recaudación Mensual</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 font-digital tabular-nums">₲ {{ number_format($monthlyCollections, 0, ',', '.') }}</h3>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">Hoy: <strong class="text-emerald-700 font-bold font-digital tabular-nums">₲ {{ number_format($todayCollections, 0, ',', '.') }}</strong></p>
                </div>
                <div class="w-12 h-12 bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            <!-- Reservas Hoy -->
            <div class="bg-white p-5 border border-slate-300 shadow-2xs flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Turnos y Reservas Hoy</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight tabular-nums">{{ $activeBookingsToday }}</h3>
                    <p class="badge-status text-indigo-800 bg-indigo-50 px-2 py-0.5 border border-indigo-200 inline-block mt-2 text-[10px]">Salones & Canchas</p>
                </div>
                <div class="w-12 h-12 bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0 border border-indigo-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>

            <!-- Ingresos Portería Hoy -->
            <div class="bg-white p-5 border border-slate-300 shadow-2xs flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Accesos Portería Hoy</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight tabular-nums">{{ $accessesToday }}</h3>
                    <div class="flex items-center gap-1.5 mt-2 text-[10px]">
                        <span class="badge-status text-emerald-800 bg-emerald-50 px-2 py-0.5 border border-emerald-300 font-bold">✓ {{ $grantedToday }} OK</span>
                        <span class="badge-status text-rose-800 bg-rose-50 px-2 py-0.5 border border-rose-300 font-bold">✕ {{ $rejectedToday }} Rebotados</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 border border-amber-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
            </div>
        </div>

        <!-- Grillas de Tablas de Resumen Operativo -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Últimos Ingresos en Portería / Molinete -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Actividad Reciente en Portería</h4>
                        <p class="text-xs text-slate-500">Escaneos en vivo en piscina y accesos</p>
                    </div>
                    <a href="{{ route('porteria.index') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 transition">
                        Ver Portería &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentAccesses as $access)
                        <div class="p-3.5 sm:px-5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-white shrink-0 {{ $access->access_granted ? 'bg-emerald-500' : 'bg-rose-500' }}">
                                    @if($access->access_granted)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">
                                        {{ $access->member ? $access->member->fullName : 'No Registrado' }}
                                    </p>
                                    <p class="text-[11px] text-slate-500">
                                        {{ $access->facility ? $access->facility->name : 'Acceso General' }}
                                        @if(!$access->access_granted)
                                            <span class="text-rose-600 font-semibold block">{{ $access->rejection_reason }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <span class="font-mono text-[11px] text-slate-400">
                                {{ $access->scanned_at->format('H:i:s') }}
                            </span>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-500">
                            No hay registros de ingreso el día de hoy.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Próximas Reservas Confirmadas -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Próximos Turnos & Alquileres</h4>
                        <p class="text-xs text-slate-500">Canchas de pádel, fútbol y salón de eventos</p>
                    </div>
                    <a href="{{ route('reservas.index') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 transition">
                        Ver Calendario &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($upcomingBookings as $booking)
                        <div class="p-3.5 sm:px-5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ $booking->start_time->format('d/m') }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $booking->facility->name }}</p>
                                    <p class="text-[11px] text-slate-500">Socio: {{ $booking->member->fullName }} ({{ $booking->member->member_number }})</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-mono text-xs font-bold text-teal-800 block">
                                    {{ $booking->start_time->format('H:i') }} - {{ $booking->end_time->format('H:i') }}
                                </span>
                                <span class="text-[10px] uppercase font-bold px-1.5 py-0.2 rounded bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Confirmado
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-500">
                            No hay próximas reservas registradas.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
