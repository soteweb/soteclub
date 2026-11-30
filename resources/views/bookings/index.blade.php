<x-app-layout>
    <x-slot:title>Reservas y Turnos | SoteClub</x-slot>
    <x-slot:headerTitle>Gestión de Reservas & Calendario de Turnos</x-slot>
    <x-slot:headerSubtitle>Planificación de salones de eventos, quinchos y turnos en canchas deportivas</x-slot>

    <div class="space-y-6" x-data="{ modalOpen: false }">

        <!-- Barra de Filtros por Fecha e Instalación + Botón de Reserva -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs flex flex-wrap gap-4 items-center justify-between">
            <form method="GET" action="{{ route('reservas.index') }}" class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 p-1 rounded-xl">
                    <span class="text-xs font-bold text-slate-600 pl-2">Fecha:</span>
                    <input type="date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()" class="text-xs font-bold bg-white px-2 py-1.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                </div>

                <select name="facility_id" onchange="this.form.submit()" class="text-xs font-bold px-3 py-2.5 rounded-xl border border-slate-300">
                    <option value="all">Todas las Instalaciones</option>
                    @foreach($facilities as $f)
                        <option value="{{ $f->id }}" {{ $facilityId == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                    @endforeach
                </select>
            </form>

            <button @click="modalOpen = true" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Crear Nueva Reserva</span>
            </button>
        </div>

        <!-- Matriz / Lista de Reservas del Día -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">
                        Turnos y Eventos del {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d \d\e F \d\e Y') }}
                    </h3>
                    <p class="text-xs text-slate-500">{{ $bookings->count() }} turnos programados</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($bookings as $b)
                    <div class="p-4 sm:px-6 flex flex-wrap items-center justify-between gap-4 hover:bg-slate-50/60 transition text-xs">
                        <div class="flex items-center gap-4">
                            <!-- Franja Horaria Destacada -->
                            <div class="w-24 text-center p-2 rounded-xl bg-teal-50 border border-teal-200/60 font-mono shrink-0">
                                <span class="font-bold text-teal-900 text-sm block">{{ $b->start_time->format('H:i') }}</span>
                                <span class="text-[10px] text-teal-700">hasta {{ $b->end_time->format('H:i') }}</span>
                            </div>

                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="font-bold text-slate-900 text-sm">{{ $b->facility->name }}</h4>
                                    <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded-full {{ $b->status === 'confirmed' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $b->status === 'confirmed' ? 'Confirmado' : $b->status }}
                                    </span>
                                </div>

                                <div class="mt-1 flex items-center gap-2 text-slate-600">
                                    <span>Socio: <strong class="text-slate-900">{{ $b->member->fullName }}</strong></span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="font-mono text-teal-700 font-bold">{{ $b->member->member_number }}</span>
                                    @if($b->notes)
                                        <span class="text-slate-300">&bull;</span>
                                        <span class="text-slate-500 italic">"{{ $b->notes }}"</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <span class="text-xs font-black font-digital text-slate-900 block">
                                    ₲ {{ number_format($b->cost, 0, ',', '.') }}
                                </span>
                                @if($b->deposit_paid > 0)
                                    <span class="text-[10px] text-emerald-700 font-bold block">
                                        Seña: ₲ {{ number_format($b->deposit_paid, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('eventos.guests.index', $b) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-800 border border-teal-200 text-xs font-bold transition" title="Lista de Invitados">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span>Lista Invitados ({{ $b->eventGuests->count() }})</span>
                            </a>

                            @if($b->status === 'confirmed')
                                <form method="POST" action="{{ route('reservas.cancel', $b) }}" onsubmit="return confirm('¿Cancelar esta reserva?')">
                                    @csrf
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Cancelar Reserva">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-xs text-slate-500">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="font-bold text-slate-700">No hay reservas programadas para este día.</p>
                        <p class="mt-1">Todas las canchas y salones se encuentran disponibles para alquiler o turno.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Modal de Nueva Reserva -->
        <div x-show="modalOpen" 
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div @click.outside="modalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Reservar Instalación / Turno</h3>
                    <button @click="modalOpen = false" type="button" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('reservas.store') }}" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Instalación *</label>
                        <select name="facility_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                            @foreach($facilities as $f)
                                <option value="{{ $f->id }}">
                                    {{ $f->name }} &bull; {{ $f->hourly_rate > 0 ? '₲ ' . number_format($f->hourly_rate, 0, ',', '.') . '/hr' : 'Sin costo' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Socio Titular Solicitante *</label>
                        <select name="member_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                            @foreach($members as $m)
                                <option value="{{ $m->id }}">
                                    {{ $m->fullName }} ({{ $m->member_number }}) - DNI: {{ $m->dni }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[10px] text-slate-400 block mt-1">El socio debe estar con su cuota al día para confirmar.</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Fecha y Hora Inicio *</label>
                            <input type="datetime-local" name="start_time" value="{{ date('Y-m-d\T19:00') }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Fecha y Hora Fin *</label>
                            <input type="datetime-local" name="end_time" value="{{ date('Y-m-d\T20:30') }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Costo Total (₲)</label>
                            <input type="number" name="cost" min="0" placeholder="Automático" class="w-full px-3 py-2 rounded-lg border border-slate-300 font-digital" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Seña Pagada (₲)</label>
                            <input type="number" name="deposit_paid" min="0" value="0" class="w-full px-3 py-2 rounded-lg border border-slate-300 font-digital" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Notas o Motivo del Evento</label>
                        <input type="text" name="notes" placeholder="Ej. Partido de pádel entre socios, cumpleaños..." class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button @click="modalOpen = false" type="button" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg font-bold">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-bold transition">
                            Confirmar Reserva
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
