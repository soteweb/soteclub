<x-app-layout>
    <x-slot:title>Caja y Cobranzas | SoteClub</x-slot>
    <x-slot:headerTitle>Ventanilla de Caja y Cobranzas</x-slot>
    <x-slot:headerSubtitle>Cobro de cuotas sociales, aranceles de instalaciones y emisión de recibos</x-slot>

    <div class="space-y-6">

        <!-- Barra Superior de Navegación entre Ventanilla y Tesorería -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('caja.index') }}" class="px-4 py-2 text-xs font-bold border border-teal-700 bg-teal-800 text-white shadow-2xs">
                    💵 Ventanilla & Cuotas
                </a>
                <a href="{{ route('caja.movements.index') }}" class="px-4 py-2 text-xs font-bold border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition">
                    📊 Tesorería & Movimientos Varios
                </a>
            </div>
            <a href="{{ route('caja.movements.index') }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-2 cursor-pointer shadow-xs">
                <span>➕ Asentar Gasto / Otro Ingreso</span>
            </a>
        </div>

        <!-- Buscador de Socio en Ventanilla -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-xs">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Búsqueda de Socio para Cobranza</h3>
            <form method="GET" action="{{ route('caja.index') }}" class="flex flex-wrap gap-2 max-w-xl">
                <div class="relative flex-1 min-w-[240px]">
                    <input type="text" name="search" value="{{ $search }}" autofocus placeholder="Ingresa Nº de Socio (ej. SOC-1002) o DNI..." class="w-full text-xs px-3.5 py-2.5 pl-9 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600 transition" />
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition cursor-pointer">
                    Buscar Socio
                </button>
            </form>

            <!-- Acceso Rápido Demo -->
            <div class="mt-3 flex items-center gap-2 text-[11px] text-slate-500">
                <span class="font-bold">Ejemplos para probar:</span>
                <a href="{{ route('caja.index', ['search' => 'SOC-1002']) }}" class="text-teal-700 hover:underline font-mono font-bold">SOC-1002 (En Mora)</a>
                <span>&bull;</span>
                <a href="{{ route('caja.index', ['search' => 'SOC-1001']) }}" class="text-teal-700 hover:underline font-mono font-bold">SOC-1001 (Al Día)</a>
            </div>
        </div>

        @if($selectedMember)
            <!-- Panel de Cobro del Socio Seleccionado -->
            <div class="bg-white rounded-2xl border border-teal-200/80 shadow-sm p-6 relative overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4 mb-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-base shadow-xs">
                            {{ strtoupper(substr($selectedMember->first_name, 0, 1).substr($selectedMember->last_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-bold text-slate-900">{{ $selectedMember->fullName }}</h3>
                                <span class="font-mono text-xs font-bold text-teal-800 bg-teal-50 px-2 py-0.5 rounded border border-teal-200">
                                    {{ $selectedMember->member_number }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">DNI: {{ $selectedMember->dni }} &bull; Plan: {{ $selectedMember->membershipPlan->name }}</p>
                        </div>
                    </div>

                    <div class="text-right">
                        <span class="text-xs text-slate-400 uppercase font-bold block">Deuda Total Pendiente</span>
                        <span class="text-2xl font-black font-digital {{ $selectedMember->pendingBalance() > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            ₲ {{ number_format($selectedMember->pendingBalance(), 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Lista de Cuotas y Formulario de Cobro -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600">Cuotas y Obligaciones Registradas</h4>

                    <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
                        @forelse($selectedMember->fees as $fee)
                            <div class="p-4 flex flex-wrap items-center justify-between gap-4 hover:bg-slate-50/50 transition">
                                <div>
                                    <span class="font-bold text-slate-900 block text-xs">{{ $fee->description }}</span>
                                    <span class="text-[11px] text-slate-500">
                                        Vence: {{ $fee->due_date_1->format('d/m/Y') }} &bull;
                                        Base: ₲ {{ number_format($fee->base_amount, 0, ',', '.') }}
                                        @if($fee->penalty_amount > 0)
                                            <span class="text-rose-600 font-bold">+ Mora: ₲ {{ number_format($fee->penalty_amount, 0, ',', '.') }}</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="flex items-center gap-4">
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-slate-900 font-digital block">
                                            Total: ₲ {{ number_format($fee->totalAmount(), 0, ',', '.') }}
                                        </span>
                                        @if($fee->status === 'paid')
                                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                                Cobrado
                                            </span>
                                        @elseif($fee->status === 'overdue')
                                            <span class="text-[10px] font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                                                En Mora
                                            </span>
                                        @else
                                            <span class="text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                                                Pendiente
                                            </span>
                                        @endif
                                    </div>

                                    @if($fee->status !== 'paid')
                                        <!-- Formulario de Cobro Inmediato -->
                                        <form method="POST" action="{{ route('caja.pay') }}" class="flex flex-col sm:flex-row items-end sm:items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="member_id" value="{{ $selectedMember->id }}" />
                                            <input type="hidden" name="fee_id" value="{{ $fee->id }}" />
                                            <input type="hidden" name="amount" value="{{ $fee->remainingBalance() }}" />
                                            
                                            <label class="flex items-center gap-1.5 text-[11px] text-slate-600 font-medium cursor-pointer">
                                                <input type="checkbox" name="autoprint_ticket" value="1" checked class="accent-teal-700 rounded-none cursor-pointer" />
                                                <span>Imprimir 80mm</span>
                                            </label>

                                            <select name="payment_method" class="text-xs px-2.5 py-1.5 rounded-none border border-slate-300 bg-white">
                                                <option value="cash">Efectivo</option>
                                                <option value="transfer">Transferencia</option>
                                                <option value="card">Tarjeta</option>
                                                <option value="qr">QR Bancario</option>
                                            </select>

                                            <button type="submit" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-none text-xs font-bold transition shadow-xs cursor-pointer whitespace-nowrap">
                                                Cobrar ₲ {{ number_format($fee->remainingBalance(), 0, ',', '.') }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-500">
                                El socio no tiene cuotas registradas.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @elseif($search)
            <div class="bg-amber-50 border border-amber-200 rounded-none p-4 text-xs text-amber-800">
                No se encontró ningún socio registrado con la identificación: <strong>{{ $search }}</strong>.
            </div>
        @endif

        <!-- Arqueo de Caja y Cobros del Día -->
        <div class="bg-white rounded-none border border-slate-300 shadow-2xs p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Arqueo de Caja & Recibos Emitidos Hoy</h4>
                    <p class="text-xs text-slate-500">Registro cronológico de cobranzas en mostrador</p>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Recaudación Hoy</span>
                    <span class="text-lg font-black text-emerald-700 font-digital tabular-nums">₲ {{ number_format($todayTotal, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                @forelse($recentPayments as $p)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <span class="font-mono font-bold text-teal-800 tabular-nums">{{ $p->receipt_number }}</span>
                            <span class="text-slate-700 font-semibold ml-2">{{ $p->member->fullName }}</span>
                            <span class="text-[11px] text-slate-400 block font-digital">
                                Método: {{ ucfirst($p->payment_method) }} &bull; Cobrador: {{ $p->cashier->name ?? 'Caja' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold font-digital text-slate-900 text-sm tabular-nums mr-2">
                                ₲ {{ number_format($p->amount, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('caja.receipt.ticket', ['payment' => $p, 'autoprint' => 1]) }}" 
                               target="_blank" 
                               class="px-2.5 py-1 bg-teal-50 hover:bg-teal-100 text-teal-800 border border-teal-200 rounded-none text-[10px] font-bold transition flex items-center gap-1" 
                               title="Imprimir Ticket Térmico 80mm">
                                <span>🖨️ Ticket 80mm</span>
                            </a>
                            <a href="{{ route('caja.receipt', $p) }}" 
                               class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded-none text-[10px] font-bold transition">
                                Recibo A4
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-400 py-6">No se registraron cobranzas aún el día de hoy.</p>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
