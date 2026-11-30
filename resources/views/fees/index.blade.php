<x-app-layout>
    <x-slot:title>Gestión de Cuotas | SoteClub</x-slot>
    <x-slot:headerTitle>Emisión y Control de Cuotas Sociales</x-slot>
    <x-slot:headerSubtitle>Generación masiva de períodos, cálculo automático de mora y conciliación</x-slot>

    <div class="space-y-6">

        <!-- Banner de Resumen Financiero del Período -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Facturado Período</span>
                <span class="text-2xl font-black text-slate-900 font-digital mt-1 block">₲ {{ number_format($periodTotal, 0, ',', '.') }}</span>
                <span class="text-[11px] text-slate-500 font-medium">Incluye cuotas base + recargos por mora</span>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Cobrado</span>
                <span class="text-2xl font-black text-emerald-700 font-digital mt-1 block">₲ {{ number_format($periodPaid, 0, ',', '.') }}</span>
                <span class="text-[11px] text-emerald-600 font-medium">Ingresado a caja</span>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Saldo Pendiente / Deuda</span>
                <span class="text-2xl font-black text-rose-700 font-digital mt-1 block">₲ {{ number_format($periodPending, 0, ',', '.') }}</span>
                <span class="text-[11px] text-rose-600 font-medium">Por cobrar a socios morosos</span>
            </div>
        </div>

        <!-- Acciones Masivas: Generar Cuotas y Aplicar Moras -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs flex flex-wrap gap-4 items-center justify-between">
            <div class="flex flex-wrap items-center gap-3">
                <!-- Formulario de Emisión Masiva de Cuotas -->
                <form method="POST" action="{{ route('cuotas.generate') }}" class="flex flex-wrap items-center gap-2" onsubmit="return confirm('¿Generar automáticamente las cuotas para todos los socios activos?')">
                    @csrf
                    <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 p-1 rounded-xl">
                        <span class="text-xs font-bold text-slate-600 pl-2">Período:</span>
                        <input type="month" name="period" value="{{ date('Y-m') }}" required class="text-xs font-bold bg-white px-2 py-1.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                        <input type="hidden" name="due_date_1" value="{{ date('Y-m-10') }}" />
                        <input type="hidden" name="due_date_2" value="{{ date('Y-m-20') }}" />
                        <button type="submit" class="px-3.5 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-xs font-bold transition cursor-pointer">
                            ⚡ Emitir Cuotas Masivas
                        </button>
                    </div>
                </form>

                <!-- Botón de Recargo Automático por Mora -->
                <form method="POST" action="{{ route('cuotas.penalties') }}" onsubmit="return confirm('¿Aplicar recargo de mora (10%) a las cuotas vencidas?')">
                    @csrf
                    <button type="submit" class="px-3.5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-900 text-xs font-bold shadow-xs transition cursor-pointer flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Aplicar Recargos por Mora (10%)</span>
                    </button>
                </form>
            </div>

            <!-- Filtros de Cuotas -->
            <form method="GET" action="{{ route('cuotas.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="period" onchange="this.form.submit()" class="text-xs font-bold px-3 py-2 rounded-lg border border-slate-300">
                    <option value="all">Todos los Períodos</option>
                    @foreach($periods as $p)
                        <option value="{{ $p }}" {{ $selectedPeriod === $p ? 'selected' : '' }}>Período {{ $p }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" class="text-xs px-3 py-2 rounded-lg border border-slate-300">
                    <option value="">Todos los Estados</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendientes</option>
                    <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Vencidas (Mora)</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Pagadas</option>
                </select>
            </form>
        </div>

        <!-- Tabla de Cuotas -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="py-3 px-4">Socio</th>
                            <th class="py-3 px-4">Período / Detalle</th>
                            <th class="py-3 px-4">Monto Base</th>
                            <th class="py-3 px-4">Mora Recargo</th>
                            <th class="py-3 px-4">Total Cuota</th>
                            <th class="py-3 px-4">1º Vencimiento</th>
                            <th class="py-3 px-4">Estado</th>
                            <th class="py-3 px-4 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($fees as $f)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('socios.show', $f->member) }}" class="font-bold text-slate-900 hover:text-teal-700 transition block">
                                        {{ $f->member->fullName }}
                                    </a>
                                    <span class="font-mono text-[11px] text-slate-500">{{ $f->member->member_number }} &bull; DNI: {{ $f->member->dni }}</span>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800">
                                    <span class="font-mono font-bold bg-slate-100 px-1.5 py-0.5 rounded text-slate-700 mr-1">{{ $f->period }}</span>
                                    <span>{{ $f->description }}</span>
                                </td>
                                <td class="py-3.5 px-4 font-digital font-bold text-slate-800">
                                    ₲ {{ number_format($f->base_amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 font-digital font-bold {{ $f->penalty_amount > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                    + ₲ {{ number_format($f->penalty_amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 font-digital font-black text-slate-900">
                                    ₲ {{ number_format($f->totalAmount(), 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $f->due_date_1->format('d/m/Y') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($f->status === 'paid')
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Pagada
                                        </span>
                                    @elseif($f->status === 'overdue')
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-800 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            Vencida
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                            Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @if($f->status !== 'paid')
                                        <a href="{{ route('caja.index', ['search' => $f->member->member_number]) }}" class="px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-slate-900 rounded-lg text-[11px] font-bold transition">
                                            Cobrar
                                        </a>
                                    @else
                                        <span class="text-[11px] text-slate-400">Al día</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-500">
                                    No se encontraron cuotas para el período seleccionado. Puedes emitirlas con el botón superior.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($fees->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $fees->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
