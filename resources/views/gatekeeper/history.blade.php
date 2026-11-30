<x-app-layout>
    <x-slot:title>Historial de Accesos | SoteClub</x-slot>
    <x-slot:headerTitle>Auditoría y Registro Histórico de Accesos</x-slot>
    <x-slot:headerSubtitle>Control de molinetes, intentos de ingreso y motivos de rechazo</x-slot>

    <div class="space-y-6">

        <!-- Barra de Filtros -->
        <div class="bg-white rounded-xl p-4 sm:p-5 border border-slate-200/80 shadow-xs flex flex-wrap gap-4 items-center justify-between">
            <form method="GET" action="{{ route('accesos.index') }}" class="flex flex-wrap items-center gap-3">
                <input type="date" name="date" value="{{ request('date') }}" class="text-xs px-3 py-2 rounded-lg border border-slate-300" />

                <select name="status" class="text-xs px-3 py-2 rounded-lg border border-slate-300">
                    <option value="">Todos los Estados</option>
                    <option value="granted" {{ request('status') === 'granted' ? 'selected' : '' }}>Solo Permitidos</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Solo Rechazados</option>
                </select>

                <select name="facility_id" class="text-xs px-3 py-2 rounded-lg border border-slate-300">
                    <option value="">Todas las Instalaciones</option>
                    @foreach($facilities as $f)
                        <option value="{{ $f->id }}" {{ request('facility_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-3.5 py-2 bg-slate-900 text-white rounded-lg text-xs font-bold hover:bg-black transition cursor-pointer">
                    Filtrar
                </button>

                @if(request()->hasAny(['date', 'status', 'facility_id']))
                    <a href="{{ route('accesos.index') }}" class="px-3 py-2 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold hover:bg-slate-200 transition">
                        Limpiar
                    </a>
                @endif
            </form>

            <a href="{{ route('porteria.index') }}" class="px-4 py-2 rounded-xl bg-teal-600 text-white text-xs font-bold hover:bg-teal-700 transition">
                Abrir Pantalla de Portería &rarr;
            </a>
        </div>

        <!-- Tabla de Auditoría -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="py-3 px-4">Fecha y Hora</th>
                            <th class="py-3 px-4">Socio / Persona</th>
                            <th class="py-3 px-4">Nº Carnet / DNI</th>
                            <th class="py-3 px-4">Instalación</th>
                            <th class="py-3 px-4">Resultado Molinete</th>
                            <th class="py-3 px-4">Motivo / Observación</th>
                            <th class="py-3 px-4">Operador</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($logs as $log)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap">
                                    {{ $log->scanned_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-900">
                                    @if($log->familyMember)
                                        {{ $log->familyMember->fullName }} <span class="text-[10px] text-teal-700 font-semibold">(Adherente)</span>
                                    @elseif($log->member)
                                        <a href="{{ route('socios.show', $log->member) }}" class="hover:text-teal-700 transition">
                                            {{ $log->member->fullName }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">Desconocido</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-mono text-slate-600">
                                    {{ $log->member ? $log->member->member_number : '-' }}
                                </td>
                                <td class="py-3 px-4 font-semibold text-slate-800">
                                    {{ $log->facility ? $log->facility->name : 'Entrada General' }}
                                </td>
                                <td class="py-3 px-4">
                                    @if($log->access_granted)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            PERMITIDO
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-800 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            RECHAZADO
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-slate-600">
                                    {{ $log->rejection_reason ?? $log->notes ?? 'OK' }}
                                </td>
                                <td class="py-3 px-4 text-slate-500">
                                    {{ $log->gatekeeper->name ?? 'Sistema' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500">
                                    No se encontraron registros de acceso.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
