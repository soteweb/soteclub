<x-app-layout>
    <x-slot:title>Padrón de Socios | SoteClub</x-slot>
    <x-slot:headerTitle>Padrón General de Socios</x-slot>
    <x-slot:headerSubtitle>Listado completo, estado de cuotas, categorías y certificados médicos</x-slot>

    <div class="space-y-6">

        <!-- Barra de Acciones y Filtros -->
        <div class="bg-white rounded-xl p-4 sm:p-5 border border-slate-200/80 shadow-xs flex flex-col md:flex-row gap-4 items-center justify-between">
            <form method="GET" action="{{ route('socios.index') }}" class="flex flex-wrap gap-2.5 items-center w-full md:w-auto flex-1">
                <div class="relative flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, DNI o carnet..." class="w-full text-xs px-3.5 py-2 pl-9 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600 transition" />
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <!-- Filtro por Estado -->
                <select name="status" class="text-xs px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                    <option value="">Todos los Estados</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Al Día (Activo)</option>
                    <option value="in_arrears" {{ request('status') === 'in_arrears' ? 'selected' : '' }}>En Mora</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspendido</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactivo</option>
                </select>

                <!-- Filtro por Plan -->
                <select name="plan_id" class="text-xs px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                    <option value="">Todos los Planes</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-900 text-white text-xs font-bold hover:bg-black transition cursor-pointer">
                    Filtrar
                </button>

                @if(request()->hasAny(['search', 'status', 'plan_id']))
                    <a href="{{ route('socios.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-bold transition">
                        Limpiar
                    </a>
                @endif
            </form>

            <a href="{{ route('socios.create') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Nuevo Socio</span>
            </a>
        </div>

        <!-- Tabla de Socios -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="py-3 px-4">Socio / Carnet</th>
                            <th class="py-3 px-4">DNI / Contacto</th>
                            <th class="py-3 px-4">Plan / Membresía</th>
                            <th class="py-3 px-4">Estado Cuotas</th>
                            <th class="py-3 px-4">Apto Médico</th>
                            <th class="py-3 px-4">Familiares</th>
                            <th class="py-3 px-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($members as $m)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-teal-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                            {{ strtoupper(substr($m->first_name, 0, 1).substr($m->last_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('socios.show', $m) }}" class="font-bold text-slate-900 hover:text-teal-700 transition block">
                                                {{ $m->fullName }}
                                            </a>
                                            <span class="font-mono text-[11px] text-teal-800 font-semibold bg-teal-50 px-1.5 py-0.2 rounded border border-teal-200/60">
                                                {{ $m->member_number }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-medium text-slate-900 block">DNI: {{ $m->dni }}</span>
                                    <span class="text-[11px] text-slate-500 block">{{ $m->phone ?? $m->email ?? 'Sin teléfono' }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-800 block">{{ $m->membershipPlan->name }}</span>
                                    <span class="text-[11px] text-slate-500 font-digital">₲ {{ number_format($m->membershipPlan->monthly_fee, 0, ',', '.') }}/mes</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($m->isUpToDate())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Al Día
                                        </span>
                                    @elseif($m->status === 'suspended')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                                            Suspendido
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            En Mora
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($m->hasValidMedicalCertificate())
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Vence: {{ $m->medical_certificate_expires_at->format('d/m/Y') }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-700">
                                            <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            <span>{{ $m->medical_certificate_expires_at ? 'Vencido (' . $m->medical_certificate_expires_at->format('d/m/Y') . ')' : 'No presentado' }}</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-600">
                                    {{ $m->familyMembers->count() }} adherentes
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('socios.show', $m) }}" class="p-1.5 text-slate-500 hover:text-teal-700 hover:bg-slate-100 rounded-lg transition" title="Ver Ficha">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a href="{{ route('socios.edit', $m) }}" class="p-1.5 text-slate-500 hover:text-indigo-700 hover:bg-slate-100 rounded-lg transition" title="Editar Socio">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500">
                                    No se encontraron socios con los filtros aplicados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($members->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $members->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
