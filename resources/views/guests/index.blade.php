<x-app-layout>
    <x-slot:title>Gestión de Invitados y Pases Diarios | SoteClub</x-slot>
    <x-slot:headerTitle>Control de Invitados & Pases Diarios</x-slot>
    <x-slot:headerSubtitle>Emisión de pases con cargo a cupo mensual o arancel diario pagado</x-slot>

    <div class="space-y-6" x-data="{ modalOpen: false }">

        <!-- Métricas del Mes -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Pases Emitidos Este Mes</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $monthPassesCount }}</span>
                    <span class="text-[11px] text-slate-500 font-medium">Invitaciones totales</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-lg">
                    🎟️
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Con Cargo a Cupo Gratuito</span>
                    <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $monthFreePasses }}</span>
                    <span class="text-[11px] text-emerald-600 font-medium">Beneficio mensual de socios</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-lg">
                    ✓
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Recaudación Pases Pagados</span>
                    <span class="text-2xl font-black text-slate-900 font-digital mt-1 block">₲ {{ number_format($monthPaidAmount, 0, ',', '.') }}</span>
                    <span class="text-[11px] text-slate-500 font-medium">Ingresos adicionales al club</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-lg">
                    ₲
                </div>
            </div>
        </div>

        <!-- Barra de Acciones y Filtros -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs flex flex-wrap gap-4 items-center justify-between">
            <form method="GET" action="{{ route('invitados.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1 min-w-[280px]">
                <div class="relative flex-1 min-w-[180px]">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por invitado, DNI o socio titular..." class="w-full text-xs px-3.5 py-2 pl-9 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <input type="date" name="date" value="{{ request('date') }}" class="text-xs px-3 py-2 rounded-xl border border-slate-300" />

                <select name="status" class="text-xs px-3 py-2 rounded-xl border border-slate-300">
                    <option value="">Todos los Estados</option>
                    <option value="issued" {{ request('status') === 'issued' ? 'selected' : '' }}>Emitido / Sin Ingresar</option>
                    <option value="used" {{ request('status') === 'used' ? 'selected' : '' }}>Ya Ingresó</option>
                </select>

                <button type="submit" class="px-3.5 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-black transition cursor-pointer">
                    Filtrar
                </button>
            </form>

            <button @click="modalOpen = true" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Emitir Pase Diario</span>
            </button>
        </div>

        <!-- Tabla de Pases Diarios -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="py-3 px-4">Fecha</th>
                            <th class="py-3 px-4">Invitado / DNI</th>
                            <th class="py-3 px-4">Socio Patrocinador (Responsable)</th>
                            <th class="py-3 px-4">Instalación</th>
                            <th class="py-3 px-4">Modalidad</th>
                            <th class="py-3 px-4">Importe</th>
                            <th class="py-3 px-4">Estado Molinete</th>
                            <th class="py-3 px-4 text-right">Acción Portería</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($dailyPasses as $pass)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4 font-mono text-slate-500">
                                    {{ $pass->pass_date->format('d/m/Y') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-900 block text-xs">{{ $pass->guest_name }}</span>
                                    <span class="font-mono text-[11px] text-slate-500">DNI: {{ $pass->guest_dni }}</span>
                                    @if($pass->guest_phone)
                                        <span class="text-[10px] text-slate-400 block">{{ $pass->guest_phone }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('socios.show', $pass->member) }}" class="font-bold text-slate-900 hover:text-teal-700 transition block">
                                        {{ $pass->member->fullName }}
                                    </a>
                                    <span class="font-mono text-[11px] text-teal-800 bg-teal-50 px-1 rounded">
                                        {{ $pass->member->member_number }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800">
                                    {{ $pass->facility ? $pass->facility->name : 'Acceso General Club' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($pass->payment_method === 'free_quota')
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Cupo Gratis Socio
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase">
                                            {{ $pass->payment_method }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-black font-digital text-slate-900">
                                    {{ $pass->fee_amount > 0 ? '₲ ' . number_format($pass->fee_amount, 0, ',', '.') : 'Sin Cargo' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($pass->isUsed())
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Ingresó: {{ $pass->scanned_at ? $pass->scanned_at->format('H:i') : 'OK' }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                                            Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @if(!$pass->isUsed())
                                        <form method="POST" action="{{ route('invitados.checkin', $pass) }}">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[10px] font-bold transition cursor-pointer">
                                                Registrar Paso
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[10px] text-slate-400 font-bold">Completado</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-500">
                                    No se encontraron pases diarios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($dailyPasses->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $dailyPasses->links() }}
                </div>
            @endif
        </div>

        <!-- Modal de Emisión de Pase Diario -->
        <div x-show="modalOpen" 
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div @click.outside="modalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Emitir Invitación / Pase Diario</h3>
                    <button @click="modalOpen = false" type="button" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('invitados.store') }}" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Socio Titular que Invita (Responsable) *</label>
                        <select name="member_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                            @foreach($activeMembers as $m)
                                <option value="{{ $m->id }}">
                                    {{ $m->fullName }} ({{ $m->member_number }}) &bull; Cupo Restante: {{ $m->remainingGuestQuotaThisMonth() }} gratis
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[10px] text-slate-400 block mt-1">El socio debe estar con su cuota al día para avalar invitados.</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Nombre del Invitado *</label>
                            <input type="text" name="guest_name" required placeholder="Ej. Roberto Gómez" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">DNI / Cédula *</label>
                            <input type="text" name="guest_dni" required placeholder="Ej. 3456789" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Teléfono Móvil</label>
                            <input type="text" name="guest_phone" placeholder="+595 981 ..." class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Fecha de Uso *</label>
                            <input type="date" name="pass_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Instalación / Destino</label>
                        <select name="facility_id" class="w-full px-3 py-2 rounded-lg border border-slate-300">
                            <option value="">Acceso General al Club</option>
                            @foreach($facilities as $f)
                                <option value="{{ $f->id }}">{{ $f->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200">
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Modalidad de Pase *</label>
                            <select name="payment_method" required class="w-full px-3 py-2 rounded-lg border border-slate-300">
                                <option value="free_quota">Con cargo a Cupo Gratis del Socio</option>
                                <option value="cash">Pase Pagado - Efectivo</option>
                                <option value="card">Pase Pagado - Tarjeta</option>
                                <option value="qr">Pase Pagado - QR</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Monto Arancel (₲)</label>
                            <input type="number" name="fee_amount" value="35000" placeholder="0 para cupo gratis" class="w-full px-3 py-2 rounded-lg border border-slate-300 font-digital" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Observaciones</label>
                        <input type="text" name="notes" placeholder="Ej. Invitado especial para almuerzo familiar..." class="w-full px-3 py-2 rounded-lg border border-slate-300" />
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button @click="modalOpen = false" type="button" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg font-bold">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-bold transition">
                            Emitir Invitación
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
