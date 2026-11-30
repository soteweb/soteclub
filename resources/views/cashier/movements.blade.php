<x-app-layout>
    <x-slot:title>Tesorería & Movimientos de Caja | SoteClub</x-slot>
    <x-slot:headerTitle>Tesorería & Libro Diario de Caja</x-slot>
    <x-slot:headerSubtitle>Control de egresos, pago de servicios públicos y cobro de otros ingresos del club</x-slot>

    <div class="space-y-6" x-data="{ 
        showModal: false, 
        movementType: 'expense',
        categories: {{ json_encode($categories) }},
        init() {
            // default
        }
    }">

        <!-- Mensajes Flash de Éxito o Error -->
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-emerald-500"></span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-300 text-rose-800 text-xs font-bold space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Barra Superior de Navegación entre Ventanilla y Tesorería -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('caja.index') }}" class="px-4 py-2 text-xs font-bold border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition">
                    💵 Ventanilla & Cuotas
                </a>
                <a href="{{ route('caja.movements.index') }}" class="px-4 py-2 text-xs font-bold border border-teal-700 bg-teal-800 text-white shadow-2xs">
                    📊 Tesorería & Movimientos Varios
                </a>
            </div>

            <!-- Botón Principal de Acción: Registrar Movimiento -->
            <button @click="showModal = true" type="button" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-2 cursor-pointer shadow-xs">
                <span>➕ Asentar Ingreso / Egreso</span>
            </button>
        </div>

        <!-- Fila de Tarjetas KPI: Balance Consolidado -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- 1. Total Ingresos Período -->
            <div class="bg-white p-5 border border-slate-300 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Ingresos Totales</span>
                    <span class="text-xs text-emerald-700 font-bold">🟢 Período</span>
                </div>
                <h3 class="text-2xl font-black text-emerald-700 font-digital mt-1">
                    ₲ {{ number_format($periodTotalIncome, 0, ',', '.') }}
                </h3>
                <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                    <span>Cuotas: ₲ {{ number_format($periodFeeIncome, 0, ',', '.') }}</span>
                    <span>Varios: ₲ {{ number_format($periodOtherIncome, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- 2. Total Egresos Período -->
            <div class="bg-white p-5 border border-slate-300 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Egresos / Gastos</span>
                    <span class="text-xs text-rose-700 font-bold">🔴 Período</span>
                </div>
                <h3 class="text-2xl font-black text-rose-600 font-digital mt-1">
                    ₲ {{ number_format($periodExpenses, 0, ',', '.') }}
                </h3>
                <p class="text-[11px] text-slate-500 mt-2 pt-2 border-t border-slate-100">
                    Servicios, mantenimiento, sueldos y proveedores
                </p>
            </div>

            <!-- 3. Balance Neto Período -->
            <div class="bg-white p-5 border border-slate-300 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Balance Neto</span>
                    <span class="text-xs font-bold {{ $periodNetBalance >= 0 ? 'text-teal-700' : 'text-rose-700' }}">
                        {{ $periodNetBalance >= 0 ? 'Superávit' : 'Déficit' }}
                    </span>
                </div>
                <h3 class="text-2xl font-black font-digital mt-1 {{ $periodNetBalance >= 0 ? 'text-teal-800' : 'text-rose-700' }}">
                    ₲ {{ number_format($periodNetBalance, 0, ',', '.') }}
                </h3>
                <p class="text-[11px] text-slate-500 mt-2 pt-2 border-t border-slate-100">
                    Flujo de caja del rango seleccionado
                </p>
            </div>

            <!-- 4. Cierre de Turno / Caja Hoy -->
            <div class="bg-[#0f3d36] text-white p-5 border border-teal-800 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-teal-300 uppercase tracking-wider">Cierre Caja Hoy</span>
                    <span class="w-2 h-2 bg-emerald-400 animate-pulse"></span>
                </div>
                <h3 class="text-2xl font-black text-white font-digital mt-1">
                    ₲ {{ number_format($todayNetBalance, 0, ',', '.') }}
                </h3>
                <div class="mt-2 pt-2 border-t border-teal-700/60 flex items-center justify-between text-[11px] text-teal-200">
                    <span>Hoy Ingresos: ₲ {{ number_format($todayTotalIncome, 0, ',', '.') }}</span>
                    <span>Gastos: ₲ {{ number_format($todayExpenses, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Filtros y Búsqueda -->
        <div class="bg-white p-4 border border-slate-300 shadow-2xs">
            <form method="GET" action="{{ route('caja.movements.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Tipo de Movimiento -->
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Tipo</label>
                    <select name="type" class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white">
                        <option value="">Todos los Tipos</option>
                        <option value="income" {{ $type === 'income' ? 'selected' : '' }}>🟢 Ingresos Extras</option>
                        <option value="expense" {{ $type === 'expense' ? 'selected' : '' }}>🔴 Egresos (Gastos)</option>
                    </select>
                </div>

                <!-- Fecha Desde -->
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Desde</label>
                    <input type="date" name="from" value="{{ $dateFrom }}" class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white" />
                </div>

                <!-- Fecha Hasta -->
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Hasta</label>
                    <input type="date" name="to" value="{{ $dateTo }}" class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white" />
                </div>

                <!-- Buscar Concepto / Comprobante -->
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Buscar</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Concepto, factura, notas..." class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white" />
                </div>

                <!-- Botones de Acción -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 bg-teal-800 hover:bg-teal-900 text-white text-xs font-bold transition">
                        Filtrar
                    </button>
                    <a href="{{ route('caja.movements.index') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold border border-slate-300 transition" title="Restablecer">
                        Limpiar
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabla del Libro Diario de Movimientos -->
        <div class="bg-white border border-slate-300 shadow-2xs overflow-hidden">
            <div class="p-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Movimientos Asentados en Tesorería</h3>
                    <p class="text-xs text-slate-500">Registro cronológico de entradas y salidas de fondos</p>
                </div>
                <span class="text-xs font-mono font-bold text-slate-600 bg-slate-100 px-2.5 py-1 border border-slate-200">
                    {{ $movements->total() }} registros
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Fecha</th>
                            <th class="py-3 px-4">Tipo</th>
                            <th class="py-3 px-4">Categoría / Rubro</th>
                            <th class="py-3 px-4">Concepto & Comprobante</th>
                            <th class="py-3 px-4">Medio de Pago</th>
                            <th class="py-3 px-4">Registrado Por</th>
                            <th class="py-3 px-4 text-right">Monto</th>
                            <th class="py-3 px-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($movements as $m)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-4 font-mono text-slate-600 whitespace-nowrap">
                                    {{ $m->movement_date->format('d/m/Y') }}
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    @if($m->isIncome())
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-300">
                                            + Ingreso
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-800 border border-rose-300">
                                            - Egreso
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-slate-800 font-semibold whitespace-nowrap">
                                    {{ $categories[$m->movement_type][$m->category] ?? ucfirst(str_replace('_', ' ', $m->category)) }}
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-900">{{ $m->concept }}</p>
                                    @if($m->voucher_number)
                                        <p class="text-[11px] text-slate-500 font-mono mt-0.5">Comprobante / Fac: <strong>{{ $m->voucher_number }}</strong></p>
                                    @endif
                                    @if($m->notes)
                                        <p class="text-[10px] text-slate-400 italic mt-0.5">{{ $m->notes }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-600 uppercase text-[10px] whitespace-nowrap">
                                    {{ $m->payment_method }}
                                </td>
                                <td class="py-3 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $m->user->name ?? 'Usuario' }}
                                </td>
                                <td class="py-3 px-4 text-right font-digital font-black text-sm whitespace-nowrap {{ $m->isIncome() ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $m->isIncome() ? '+' : '-' }} ₲ {{ number_format($m->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('caja.movements.ticket', ['cashMovement' => $m, 'autoprint' => 1]) }}" 
                                           target="_blank" 
                                           class="px-2 py-1 text-[11px] font-bold text-teal-800 hover:text-teal-950 bg-teal-50 hover:bg-teal-100 border border-teal-200 transition" 
                                           title="Imprimir Comprobante Térmico (80mm)">
                                            🖨️ 80mm
                                        </a>
                                        <form method="POST" action="{{ route('caja.movements.destroy', $m) }}" onsubmit="return confirm('¿Confirmas anular este asiento contable? Se revertirá del balance.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 text-[11px] font-bold text-rose-700 hover:text-white hover:bg-rose-600 border border-rose-200 transition cursor-pointer" title="Anular Asiento">
                                                ✕
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-400 text-xs">
                                    No se encontraron movimientos registrados en el período seleccionado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($movements->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>

        <!-- MODAL PARA REGISTRAR NUEVO INGRESO / EGRESO -->
        <div x-show="showModal" 
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
             @keydown.escape.window="showModal = false">
            
            <div class="bg-white border border-slate-400 shadow-2xl w-full max-w-lg p-6 space-y-4" @click.outside="showModal = false">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h3 class="text-sm font-black text-slate-900 tracking-tight">Asentar Movimiento en Tesorería</h3>
                    <button type="button" @click="showModal = false" class="text-slate-400 hover:text-slate-700 font-bold text-lg">&times;</button>
                </div>

                <form method="POST" action="{{ route('caja.movements.store') }}" class="space-y-4">
                    @csrf

                    <!-- Selector de Tipo: Ingreso Extra o Egreso -->
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tipo de Movimiento *</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" 
                                    @click="movementType = 'expense'" 
                                    :class="movementType === 'expense' ? 'bg-rose-700 text-white border-rose-800' : 'bg-slate-100 text-slate-700 border-slate-300'"
                                    class="py-2.5 px-3 text-xs font-bold border transition text-center cursor-pointer">
                                🔴 Egreso (Gasto / Servicio)
                            </button>
                            <button type="button" 
                                    @click="movementType = 'income'" 
                                    :class="movementType === 'income' ? 'bg-emerald-700 text-white border-emerald-800' : 'bg-slate-100 text-slate-700 border-slate-300'"
                                    class="py-2.5 px-3 text-xs font-bold border transition text-center cursor-pointer">
                                🟢 Ingreso Extra (No Cuota)
                            </button>
                        </div>
                        <input type="hidden" name="movement_type" :value="movementType">
                    </div>

                    <!-- Categoría / Rubro Dinámico según tipo -->
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Categoría / Rubro *</label>
                        <select name="category" required class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white">
                            <template x-if="movementType === 'expense'">
                                <optgroup label="Gastos y Servicios">
                                    @foreach($categories['expense'] as $k => $v)
                                        <option value="{{ $k }}">{{ $v }}</option>
                                    @endforeach
                                </optgroup>
                            </template>
                            <template x-if="movementType === 'income'">
                                <optgroup label="Ingresos Varios">
                                    @foreach($categories['income'] as $k => $v)
                                        <option value="{{ $k }}">{{ $v }}</option>
                                    @endforeach
                                </optgroup>
                            </template>
                        </select>
                    </div>

                    <!-- Concepto o Descripción -->
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Concepto o Detalle *</label>
                        <input type="text" name="concept" required placeholder="Ej: Factura luz Noviembre, Venta 30 entradas torneo, etc." class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white" />
                    </div>

                    <!-- Monto y Método de Pago -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Monto (₲) *</label>
                            <input type="number" step="1" min="1" name="amount" required placeholder="Ej: 350000" class="w-full text-xs font-mono font-bold px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Forma de Pago *</label>
                            <select name="payment_method" required class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white">
                                <option value="cash">Efectivo</option>
                                <option value="transfer">Transferencia Bancaria</option>
                                <option value="card">Tarjeta de Débito/Crédito</option>
                                <option value="qr">Billetera / QR</option>
                            </select>
                        </div>
                    </div>

                    <!-- Nº Comprobante y Fecha -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Nº Factura / Comprobante</label>
                            <input type="text" name="voucher_number" placeholder="Ej: FAC-001-09823" class="w-full text-xs font-mono px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Fecha de Movimiento *</label>
                            <input type="date" name="movement_date" value="{{ date('Y-m-d') }}" required class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white" />
                        </div>
                    </div>

                    <!-- Notas adicionales -->
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Observaciones / Notas</label>
                        <textarea name="notes" rows="2" placeholder="Detalles de proveedor, lote o aclaraciones adicionales..." class="w-full text-xs px-3 py-2 border border-slate-300 focus:outline-none focus:border-teal-600 bg-white"></textarea>
                    </div>

                    <!-- Botones del Modal -->
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200">
                        <button type="button" @click="showModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold border border-slate-300 transition cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2 bg-teal-800 hover:bg-teal-900 text-white text-xs font-bold transition cursor-pointer shadow-xs">
                            Confirmar y Asentar
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
