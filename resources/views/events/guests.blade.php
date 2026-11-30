<x-app-layout>
    <x-slot:title>Lista de Invitados al Evento | SoteClub</x-slot>
    <x-slot:headerTitle>Lista Oficial de Invitados al Evento</x-slot>
    <x-slot:headerSubtitle>Control de acceso exclusivo para {{ $booking->facility->name }} &bull; {{ $booking->start_time->format('d/m/Y') }}</x-slot>

    <div class="space-y-6">

        <!-- Barra Superior de Navegación -->
        <div class="flex items-center justify-between">
            <a href="{{ route('reservas.index', ['date' => $booking->start_time->format('Y-m-d')]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Volver a Reservas</span>
            </a>

            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-800 border border-teal-200">
                Evento de {{ $booking->facility->name }}
            </span>
        </div>

        <!-- Ficha del Evento y Métricas de Acceso -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Detalles de la Reserva -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Evento / Reserva</span>
                    <h3 class="text-lg font-black text-slate-900 mt-1">{{ $booking->facility->name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Horario: <strong class="text-slate-800 font-mono">{{ $booking->start_time->format('H:i') }} - {{ $booking->end_time->format('H:i') }}</strong>
                    </p>

                    <div class="mt-4 pt-4 border-t border-slate-100 text-xs">
                        <span class="text-slate-400 font-bold uppercase text-[10px] block">Socio Anfitrión</span>
                        <a href="{{ route('socios.show', $booking->member) }}" class="font-bold text-teal-800 hover:underline block text-sm mt-0.5">
                            {{ $booking->member->fullName }}
                        </a>
                        <span class="font-mono text-[11px] text-slate-500">Carnet: {{ $booking->member->member_number }} &bull; DNI: {{ $booking->member->dni }}</span>
                    </div>

                    @if($booking->notes)
                        <div class="mt-3 p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-[11px] text-slate-600">
                            <strong>Motivo:</strong> {{ $booking->notes }}
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100">
                    <span class="text-[11px] text-slate-400 font-medium">
                        Solo los invitados en esta lista pueden ingresar a la portería para este evento.
                    </span>
                </div>
            </div>

            <!-- Métricas de Control de Asistencia -->
            <div class="lg:col-span-2 grid grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-col justify-center text-center">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total en Lista</span>
                    <span class="text-3xl font-black text-slate-900 mt-1">{{ $totalGuests }}</span>
                    <span class="text-[11px] text-slate-500 font-medium mt-1">Personas autorizadas</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-col justify-center text-center">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Ingresaron al Evento</span>
                    <span class="text-3xl font-black text-emerald-600 mt-1">{{ $enteredCount }}</span>
                    <span class="text-[11px] text-emerald-600 font-medium mt-1">Ya en el salón</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-col justify-center text-center">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Pendientes por Llegar</span>
                    <span class="text-3xl font-black text-amber-600 mt-1">{{ $pendingCount }}</span>
                    <span class="text-[11px] text-amber-600 font-medium mt-1">Por recibir en puerta</span>
                </div>
            </div>
        </div>

        <!-- Carga de Invitados: Individual o Pegado en Lote -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Carga Individual Rápida -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                    <span>Agregar Invitado Individual</span>
                </h4>

                <form method="POST" action="{{ route('eventos.guests.store', $booking) }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <input type="text" name="full_name" required placeholder="Nombre y Apellido del invitado *" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="dni" placeholder="Cédula / DNI" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                        <input type="text" name="phone" placeholder="Teléfono" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                    </div>
                    <button type="submit" class="w-full py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-bold transition">
                        + Agregar a la Lista
                    </button>
                </form>
            </div>

            <!-- Importación Masiva (Pegar Lista de WhatsApp / Excel) -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                    <span>Carga Masiva (Pegar Lista Completa)</span>
                </h4>

                <form method="POST" action="{{ route('eventos.guests.store', $booking) }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <textarea name="bulk_guests" rows="3" placeholder="Pega un invitado por línea:&#10;Juan Pérez, 4567890&#10;María Gómez, 3216549&#10;Carlos Benítez" class="w-full px-3 py-2 rounded-lg border border-slate-300 font-mono text-[11px]"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold transition">
                        ⚡ Importar Lista Masiva
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabla de Control de Invitados del Evento -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Nómina de Invitados al Evento</h4>
                    <p class="text-xs text-slate-500">Haz clic en "Registrar Ingreso" al llegar a portería</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="py-3 px-4">#</th>
                            <th class="py-3 px-4">Invitado / Nombre</th>
                            <th class="py-3 px-4">Cédula / DNI</th>
                            <th class="py-3 px-4">Teléfono</th>
                            <th class="py-3 px-4">Estado Acceso</th>
                            <th class="py-3 px-4">Hora de Ingreso</th>
                            <th class="py-3 px-4 text-right">Acción Portería</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($booking->eventGuests as $index => $guest)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-4 text-slate-400 font-mono">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-bold text-slate-900">{{ $guest->full_name }}</td>
                                <td class="py-3 px-4 font-mono text-slate-600">{{ $guest->dni }}</td>
                                <td class="py-3 px-4 text-slate-500">{{ $guest->phone ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    @if($guest->status === 'entered')
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Dentro del Evento
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                            Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-mono text-slate-500">
                                    {{ $guest->entered_at ? $guest->entered_at->format('H:i:s') : '-' }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($guest->status !== 'entered')
                                            <form method="POST" action="{{ route('eventos.guests.checkin', $guest) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[11px] font-bold transition">
                                                    Registrar Ingreso
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[11px] text-emerald-700 font-bold">✓ Ingresado</span>
                                        @endif

                                        <form method="POST" action="{{ route('eventos.guests.destroy', $guest) }}" onsubmit="return confirm('¿Quitar a este invitado?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Eliminar">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500">
                                    Aún no hay invitados cargados para este evento. Puedes agregarlos individualmente o pegar la lista completa arriba.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
