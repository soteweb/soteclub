<x-app-layout>
    <x-slot:title>Reservar Instalaciones | SoteClub</x-slot>
    <x-slot:headerTitle>Portal del Socio &bull; Reservas y Turnos Online</x-slot>
    <x-slot:headerSubtitle>Reserva canchas de pádel, fútbol, quinchos y salones desde tu celular</x-slot>

    <div class="max-w-4xl mx-auto space-y-6">

        @if($member)
            <!-- Alerta si el socio está en mora -->
            @if(!$member->isUpToDate())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>
                            <strong>Atención:</strong> Tienes cuotas pendientes de pago. Para realizar reservas de canchas y quinchos debes estar al día con la tesorería del club.
                        </span>
                    </div>
                    <a href="{{ route('socio.cuotas') }}" class="px-3 py-1 bg-rose-600 text-white rounded-lg font-bold hover:bg-rose-700 transition shrink-0">
                        Ver Mis Cuotas
                    </a>
                </div>
            @endif

            <!-- Formulario de Nueva Reserva Online -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
                <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                    <span>Solicitar Nuevo Turno o Alquiler</span>
                </h3>

                <form method="POST" action="{{ route('socio.reservas.store') }}" class="space-y-4 text-xs">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-1">
                            <label class="block font-bold uppercase text-slate-600 mb-1">Instalación *</label>
                            <select name="facility_id" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                                @foreach($facilities as $f)
                                    <option value="{{ $f->id }}">
                                        {{ $f->name }} ({{ $f->hourly_rate > 0 ? '₲ ' . number_format($f->hourly_rate, 0, ',', '.') . '/hr' : 'Sin arancel' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Fecha y Hora Inicio *</label>
                            <input type="datetime-local" name="start_time" value="{{ date('Y-m-d\T19:00', strtotime('+1 day')) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        </div>

                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Fecha y Hora Fin *</label>
                            <input type="datetime-local" name="end_time" value="{{ date('Y-m-d\T20:30', strtotime('+1 day')) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Observación o Motivo</label>
                        <input type="text" name="notes" placeholder="Ej. Partido de pádel casual, reunión familiar..." class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                    </div>

                    <div class="pt-2 flex items-center justify-end">
                        <button type="submit" 
                                {{ !$member->isUpToDate() ? 'disabled' : '' }}
                                class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-xs font-bold rounded-xl transition cursor-pointer shadow-xs">
                            Confirmar Reserva Online
                        </button>
                    </div>
                </form>
            </div>

            <!-- Listado de Mis Reservas -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                <h4 class="text-sm font-bold text-slate-900 mb-4">Mis Turnos Programados</h4>

                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($myBookings as $b)
                        <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-slate-900 block">{{ $b->facility->name }}</span>
                                <span class="text-[11px] text-slate-500">
                                    {{ $b->start_time->format('d/m/Y') }} &bull; {{ $b->start_time->format('H:i') }} a {{ $b->end_time->format('H:i') }}
                                </span>
                            </div>

                            <div class="text-right">
                                <span class="font-bold font-digital text-slate-800 block">
                                    ₲ {{ number_format($b->cost, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $b->status === 'confirmed' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-slate-400 py-6">No tienes reservas activas por el momento.</p>
                    @endforelse
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
