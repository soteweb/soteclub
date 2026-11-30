<x-app-layout>
    <x-slot:title>Instalaciones y Espacios | SoteClub</x-slot>
    <x-slot:headerTitle>Catálogo de Instalaciones & Espacios Deportivos</x-slot>
    <x-slot:headerSubtitle>Configuración de piscinas, salones de eventos, quinchos y canchas de pádel/fútbol</x-slot>

    <div class="space-y-6" x-data="{ modalOpen: false }">

        <!-- Barra Superior con Botón de Alta -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Infraestructura del Club</h3>
                <p class="text-sm font-bold text-slate-900 mt-0.5">Espacios disponibles para uso libre, turnos y alquiler exclusivo</p>
            </div>

            <button @click="modalOpen = true" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Nueva Instalación</span>
            </button>
        </div>

        <!-- Grilla de Tarjetas de Instalaciones -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($facilities as $facility)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <!-- Header de la Tarjeta con Badges -->
                        <div class="flex items-center justify-between mb-3">
                            @if($facility->type === 'free_by_fee')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                    Libre por Cuota
                                </span>
                            @elseif($facility->type === 'exclusive_rent')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                    Alquiler Exclusivo
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                    Turnos Deportivos
                                </span>
                            @endif

                            @if($facility->requires_medical_cert)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    Apto Requerido
                                </span>
                            @endif
                        </div>

                        <h4 class="text-base font-bold text-slate-900">{{ $facility->name }}</h4>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                            {{ $facility->description ?? 'Sin descripción adicional.' }}
                        </p>

                        <!-- Capacidad y Tarifa -->
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <div>
                                <span class="text-slate-400 font-bold uppercase text-[10px] block">Capacidad / Aforo</span>
                                <span class="font-bold text-slate-800">{{ $facility->capacity }} personas</span>
                            </div>
                            <div class="text-right">
                                <span class="text-slate-400 font-bold uppercase text-[10px] block">Tarifa Turno/Hora</span>
                                <span class="font-black font-digital text-teal-800">
                                    {{ $facility->hourly_rate > 0 ? '₲ ' . number_format($facility->hourly_rate, 0, ',', '.') : 'Sin arancel extra' }}
                                </span>
                            </div>
                        </div>

                        @if($facility->rules)
                            <div class="mt-3 p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-[11px] text-slate-600">
                                <strong class="font-bold text-slate-700">Normas:</strong> {{ $facility->rules }}
                            </div>
                        @endif
                    </div>

                    <!-- Botón Rápido de Reservar -->
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] text-slate-500">
                            <strong>{{ $facility->bookings_count }}</strong> reservas activas
                        </span>
                        <a href="{{ route('reservas.index', ['facility_id' => $facility->id]) }}" class="px-3 py-1.5 bg-slate-900 hover:bg-black text-white rounded-lg text-xs font-bold transition">
                            Ver Turnos &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Modal de Nueva Instalación -->
        <div x-show="modalOpen" 
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div @click.outside="modalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Dar de Alta Nueva Instalación</h3>
                    <button @click="modalOpen = false" type="button" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('instalaciones.store') }}" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Nombre de la Instalación *</label>
                        <input type="text" name="name" required placeholder="Ej. Cancha de Tenis Polvo de Ladrillo 1" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Tipo de Uso *</label>
                            <select name="type" required class="w-full px-3 py-2 rounded-lg border border-slate-300">
                                <option value="free_by_fee">Libre por Cuota (Piscina/Gym)</option>
                                <option value="slot_rent">Turnos Deportivos (Canchas)</option>
                                <option value="exclusive_rent">Alquiler Exclusivo (Salón/Quincho)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Capacidad Máxima *</label>
                            <input type="number" name="capacity" min="1" value="10" required class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Tarifa por Turno / Hora (₲)</label>
                        <input type="number" name="hourly_rate" min="0" value="0" class="w-full px-3 py-2 rounded-lg border border-slate-300 font-digital font-bold" />
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Descripción</label>
                        <textarea name="description" rows="2" placeholder="Detalles de comodidades, medidas, iluminación..." class="w-full px-3 py-2 rounded-lg border border-slate-300"></textarea>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Reglamento y Normas de Uso</label>
                        <textarea name="rules" rows="2" placeholder="Requisitos de vestimenta, horarios límite, penalidades..." class="w-full px-3 py-2 rounded-lg border border-slate-300"></textarea>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="requires_medical_cert" value="1" class="w-4 h-4 rounded text-teal-600" />
                            <span class="font-bold text-slate-700">Requiere Apto Médico Vigente para Ingreso</span>
                        </label>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button @click="modalOpen = false" type="button" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg font-bold">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-bold transition">
                            Crear Instalación
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
