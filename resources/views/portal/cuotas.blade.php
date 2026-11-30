<x-app-layout>
    <x-slot:title>Mis Cuotas y Pagos | SoteClub</x-slot>
    <x-slot:headerTitle>Mis Cuotas & Estado de Cuenta</x-slot>
    <x-slot:headerSubtitle>Consulta de obligaciones mensuales, vencimientos y comprobantes oficiales</x-slot>

    <div class="max-w-3xl mx-auto space-y-6">

        @if($member)
            <!-- Resumen de Deuda / Saldo -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Estado de Mi Cuenta</span>
                    <h3 class="text-xl font-bold text-slate-900 mt-1">{{ $member->fullName }} ({{ $member->member_number }})</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Plan: {{ $member->membershipPlan->name }} &bull; Cuota: ₲ {{ number_format($member->membershipPlan->monthly_fee, 0, ',', '.') }}/mes</p>
                </div>

                <div class="text-right">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Saldo Pendiente</span>
                    <span class="text-2xl font-black font-digital {{ $member->pendingBalance() > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        ₲ {{ number_format($member->pendingBalance(), 0, ',', '.') }}
                    </span>
                    @if($member->isUpToDate())
                        <span class="text-[10px] uppercase font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 inline-block mt-1">
                            Al Día
                        </span>
                    @else
                        <span class="text-[10px] uppercase font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200 inline-block mt-1">
                            Cuotas Vencidas
                        </span>
                    @endif
                </div>
            </div>

            <!-- Listado de Mis Cuotas -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                <h4 class="text-sm font-bold text-slate-900 mb-4">Cuotas Sociales Emitidas</h4>

                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($member->fees as $fee)
                        <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-slate-900 block">{{ $fee->description }}</span>
                                <span class="text-[11px] text-slate-500">
                                    Vence: {{ $fee->due_date_1->format('d/m/Y') }} &bull;
                                    Base: ₲ {{ number_format($fee->base_amount, 0, ',', '.') }}
                                    @if($fee->penalty_amount > 0)
                                        <span class="text-rose-600 font-bold">+ Mora: ₲ {{ number_format($fee->penalty_amount, 0, ',', '.') }}</span>
                                    @endif
                                </span>
                            </div>

                            <div class="text-right">
                                <span class="font-black font-digital text-slate-900 block">
                                    ₲ {{ number_format($fee->totalAmount(), 0, ',', '.') }}
                                </span>
                                @if($fee->status === 'paid')
                                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 inline-block mt-1">
                                        Cancelado
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200 inline-block mt-1">
                                        Pendiente de Pago
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-slate-400 py-6">No tienes cuotas registradas.</p>
                    @endforelse
                </div>
            </div>

            <!-- Listado de Mis Comprobantes de Pago -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                <h4 class="text-sm font-bold text-slate-900 mb-4">Historial de Pagos y Recibos Oficiales</h4>

                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($member->payments as $payment)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <span class="font-mono font-bold text-teal-800">{{ $payment->receipt_number }}</span>
                                <span class="text-slate-500 ml-2">Fecha: {{ $payment->payment_date->format('d/m/Y') }}</span>
                                <span class="text-[11px] text-slate-400 block">{{ ucfirst($payment->payment_method) }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold font-digital text-slate-900">₲ {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                <a href="{{ route('caja.receipt', $payment) }}" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-bold transition">
                                    Ver Recibo
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-slate-400 py-6">No se registran pagos previos.</p>
                    @endforelse
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
