<x-app-layout>
    <x-slot:title>Planes de Membresía | SoteClub</x-slot>
    <x-slot:headerTitle>Configuración de Planes de Membresía</x-slot>
    <x-slot:headerSubtitle>Tarifas mensuales, beneficios incluidos, cupo familiar y pases gratuitos de invitados</x-slot>

    <div class="space-y-6" x-data="{
        createModalOpen: false,
        editModalOpen: false,
        editingPlan: {
            id: null,
            name: '',
            code: '',
            monthly_fee: 0,
            description: '',
            includes_pool: false,
            includes_gym: false,
            max_family_members: 0,
            guest_free_quota: 0,
            is_active: true
        },
        openEdit(plan) {
            this.editingPlan = { ...plan };
            this.editModalOpen = true;
        }
    }">

        <!-- Resumen de Métricas -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 border border-slate-200/80 shadow-xs">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Planes Activos</p>
                <p class="text-2xl font-black font-digital text-slate-900 mt-1">{{ $activePlansCount }} <span class="text-xs font-semibold text-slate-400">/ {{ $plans->count() }}</span></p>
            </div>
            <div class="bg-white p-5 border border-slate-200/80 shadow-xs">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Socios Asignados</p>
                <p class="text-2xl font-black font-digital text-teal-800 mt-1">{{ $totalMembersCount }}</p>
            </div>
            <div class="bg-white p-5 border border-slate-200/80 shadow-xs">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Facturación Mensual Estimada</p>
                <p class="text-2xl font-black font-digital text-emerald-700 mt-1">₲ {{ number_format($estimatedMonthlyRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Barra Superior con Botón de Alta -->
        <div class="bg-white p-5 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Catálogo Tarifario del Club</h3>
                <p class="text-sm font-bold text-slate-900 mt-0.5">Define cuotas mensuales, acceso a piscina/gimnasio y cupos por categoría</p>
            </div>

            <button @click="createModalOpen = true" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Nuevo Plan</span>
            </button>
        </div>

        <!-- Grilla de Tarjetas de Planes -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($plans as $plan)
                <div class="bg-white border {{ $plan->is_active ? 'border-slate-200/80' : 'border-slate-200 opacity-75' }} shadow-xs p-5 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <!-- Header con Código y Estado -->
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-0.5 text-[10px] font-bold font-mono bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $plan->code }}
                            </span>

                            @if($plan->is_active)
                                <span class="px-2.5 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Activo
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                    Inactivo
                                </span>
                            @endif
                        </div>

                        <h4 class="text-base font-bold text-slate-900">{{ $plan->name }}</h4>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                            {{ $plan->description ?? 'Sin descripción adicional.' }}
                        </p>

                        <!-- Cuota Mensual -->
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-baseline justify-between">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Cuota Mensual</span>
                            <span class="text-xl font-black font-digital text-teal-800">
                                ₲ {{ number_format($plan->monthly_fee, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Beneficios y Cupos -->
                        <div class="mt-3 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                            <div class="p-2 bg-slate-50 border border-slate-100">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Grupo Familiar</span>
                                <span class="font-bold text-slate-800">
                                    {{ $plan->max_family_members > 0 ? "Hasta {$plan->max_family_members} adherentes" : 'Solo titular' }}
                                </span>
                            </div>
                            <div class="p-2 bg-slate-50 border border-slate-100">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Pases Invitados</span>
                                <span class="font-bold text-slate-800">
                                    {{ $plan->guest_free_quota > 0 ? "{$plan->guest_free_quota} gratis / mes" : 'Sin cupo gratis' }}
                                </span>
                            </div>
                        </div>

                        <!-- Badges de Acceso -->
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <span class="px-2 py-0.5 text-[10px] font-bold border {{ $plan->includes_pool ? 'bg-cyan-50 text-cyan-800 border-cyan-200' : 'bg-slate-50 text-slate-400 border-slate-200 line-through' }}">
                                Piscina
                            </span>
                            <span class="px-2 py-0.5 text-[10px] font-bold border {{ $plan->includes_gym ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-slate-50 text-slate-400 border-slate-200 line-through' }}">
                                Gimnasio
                            </span>
                        </div>
                    </div>

                    <!-- Footer con Socios y Acciones -->
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <a href="{{ route('socios.index', ['plan_id' => $plan->id]) }}" class="text-[11px] text-slate-500 hover:text-teal-700 transition">
                            <strong>{{ $plan->members_count }}</strong> socios
                        </a>

                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                @click="openEdit({
                                    id: {{ $plan->id }},
                                    name: @js($plan->name),
                                    code: @js($plan->code),
                                    monthly_fee: {{ (float) $plan->monthly_fee }},
                                    description: @js($plan->description ?? ''),
                                    includes_pool: {{ $plan->includes_pool ? 'true' : 'false' }},
                                    includes_gym: {{ $plan->includes_gym ? 'true' : 'false' }},
                                    max_family_members: {{ (int) $plan->max_family_members }},
                                    guest_free_quota: {{ (int) $plan->guest_free_quota }},
                                    is_active: {{ $plan->is_active ? 'true' : 'false' }}
                                })"
                                class="px-2.5 py-1.5 bg-slate-900 hover:bg-black text-white text-[11px] font-bold transition cursor-pointer">
                                Editar
                            </button>

                            <form method="POST" action="{{ route('planes.toggle', $plan) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2.5 py-1.5 border text-[11px] font-bold transition cursor-pointer {{ $plan->is_active ? 'border-amber-300 text-amber-800 hover:bg-amber-50' : 'border-emerald-300 text-emerald-800 hover:bg-emerald-50' }}">
                                    {{ $plan->is_active ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>

                            @if($plan->members_count === 0)
                                <form method="POST" action="{{ route('planes.destroy', $plan) }}" onsubmit="return confirm('¿Eliminar este plan de membresía?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1.5 border border-rose-200 text-rose-700 hover:bg-rose-50 text-[11px] font-bold transition cursor-pointer" title="Eliminar plan">
                                        &times;
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 border border-slate-200 text-center text-xs text-slate-500">
                    No hay planes de membresía configurados todavía.
                </div>
            @endforelse
        </div>

        <!-- Modal de Nuevo Plan -->
        <div x-show="createModalOpen"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div @click.outside="createModalOpen = false" class="bg-white max-w-lg w-full p-6 shadow-xl border border-slate-200">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Crear Nuevo Plan de Membresía</h3>
                    <button @click="createModalOpen = false" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('planes.store') }}" class="space-y-4 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block font-bold uppercase text-slate-600 mb-1">Nombre del Plan *</label>
                            <input type="text" name="name" required placeholder="Ej. Plan Familiar VIP" class="w-full px-3 py-2 border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Código *</label>
                            <input type="text" name="code" required placeholder="FAM-VIP" class="w-full px-3 py-2 border border-slate-300 uppercase font-mono focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Cuota Mensual (₲) *</label>
                            <input type="number" name="monthly_fee" min="0" step="1000" value="150000" required class="w-full px-3 py-2 border border-slate-300" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Máx. Familiares *</label>
                            <input type="number" name="max_family_members" min="0" max="50" value="0" required class="w-full px-3 py-2 border border-slate-300" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Pases Gratis/Mes *</label>
                            <input type="number" name="guest_free_quota" min="0" max="100" value="2" required class="w-full px-3 py-2 border border-slate-300" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Descripción / Beneficios</label>
                        <textarea name="description" rows="2" placeholder="Detalle de accesos y beneficios incluidos en esta categoría..." class="w-full px-3 py-2 border border-slate-300"></textarea>
                    </div>

                    <div class="flex flex-wrap gap-4 pt-1">
                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="includes_pool" value="1" checked class="border-slate-300 text-teal-600" />
                            <span>Incluye Piscina</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="includes_gym" value="1" checked class="border-slate-300 text-teal-600" />
                            <span>Incluye Gimnasio</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="border-slate-300 text-teal-600" />
                            <span>Plan Activo</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                        <button @click="createModalOpen = false" type="button" class="px-4 py-2 border border-slate-300 text-slate-700 font-bold hover:bg-slate-50 cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold cursor-pointer">
                            Guardar Plan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal de Editar Plan -->
        <div x-show="editModalOpen"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div @click.outside="editModalOpen = false" class="bg-white max-w-lg w-full p-6 shadow-xl border border-slate-200">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Editar Plan de Membresía</h3>
                    <button @click="editModalOpen = false" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" :action="`{{ url('/planes') }}/${editingPlan.id}`" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block font-bold uppercase text-slate-600 mb-1">Nombre del Plan *</label>
                            <input type="text" name="name" x-model="editingPlan.name" required class="w-full px-3 py-2 border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Código *</label>
                            <input type="text" name="code" x-model="editingPlan.code" required class="w-full px-3 py-2 border border-slate-300 uppercase font-mono focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Cuota Mensual (₲) *</label>
                            <input type="number" name="monthly_fee" x-model="editingPlan.monthly_fee" min="0" step="1000" required class="w-full px-3 py-2 border border-slate-300" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Máx. Familiares *</label>
                            <input type="number" name="max_family_members" x-model="editingPlan.max_family_members" min="0" max="50" required class="w-full px-3 py-2 border border-slate-300" />
                        </div>
                        <div>
                            <label class="block font-bold uppercase text-slate-600 mb-1">Pases Gratis/Mes *</label>
                            <input type="number" name="guest_free_quota" x-model="editingPlan.guest_free_quota" min="0" max="100" required class="w-full px-3 py-2 border border-slate-300" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold uppercase text-slate-600 mb-1">Descripción / Beneficios</label>
                        <textarea name="description" x-model="editingPlan.description" rows="2" class="w-full px-3 py-2 border border-slate-300"></textarea>
                    </div>

                    <div class="flex flex-wrap gap-4 pt-1">
                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="includes_pool" value="1" x-model="editingPlan.includes_pool" class="border-slate-300 text-teal-600" />
                            <span>Incluye Piscina</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="includes_gym" value="1" x-model="editingPlan.includes_gym" class="border-slate-300 text-teal-600" />
                            <span>Incluye Gimnasio</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="editingPlan.is_active" class="border-slate-300 text-teal-600" />
                            <span>Plan Activo</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                        <button @click="editModalOpen = false" type="button" class="px-4 py-2 border border-slate-300 text-slate-700 font-bold hover:bg-slate-50 cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-black text-white font-bold cursor-pointer">
                            Actualizar Plan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
