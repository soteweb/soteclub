<x-app-layout>
    <x-slot:title>Recibo Oficial {{ $payment->receipt_number }} | SoteClub</x-slot>
    <x-slot:headerTitle>Recibo de Cobranza Oficial</x-slot>
    <x-slot:headerSubtitle>Comprobante oficial de pago de cuota social y servicios</x-slot>

    <div class="max-w-2xl mx-auto space-y-6">

        <!-- Acciones: Imprimir y Volver -->
        <div class="flex flex-wrap items-center justify-between gap-3 no-print">
            <a href="{{ route('caja.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 bg-white border border-slate-300 px-3 py-2 transition shadow-2xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Volver a Caja</span>
            </a>

            <div class="flex items-center gap-2">
                <!-- Botón Ticket Térmico 80mm -->
                <a href="{{ route('caja.receipt.ticket', ['payment' => $payment, 'autoprint' => 1]) }}" 
                   target="_blank" 
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-none bg-teal-800 hover:bg-teal-900 text-white text-xs font-bold transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Imprimir Ticket (80mm)</span>
                </a>

                <!-- Botón Recibo Completo A4 -->
                <button onclick="window.print()" 
                        type="button" 
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-none bg-slate-900 hover:bg-black text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Imprimir A4</span>
                </button>
            </div>
        </div>

        <!-- Tarjeta de Recibo Oficial Imprimible -->
        <div class="bg-white rounded-none border border-slate-300 p-8 shadow-xs text-slate-800 print:shadow-none print:border-none print:p-0">
            <!-- Header del Recibo -->
            <div class="flex items-center justify-between border-b-2 border-slate-900 pb-5 mb-6">
                <div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-none bg-teal-600 flex items-center justify-center text-white font-bold text-sm">
                            SC
                        </div>
                        <h2 class="text-xl font-black tracking-tight text-slate-900">SOTECLUB</h2>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 font-medium">Club Social, Deportivo y Recreativo</p>
                    <p class="text-[10px] text-slate-400">RUC: 80099123-4 &bull; Asunción, Paraguay</p>
                </div>

                <div class="text-right">
                    <span class="inline-block px-2.5 py-1 rounded-none bg-slate-100 text-slate-800 font-mono font-bold text-xs uppercase tracking-wider border border-slate-200">
                        RECIBO OFICIAL
                    </span>
                    <h3 class="text-lg font-black font-mono text-teal-800 mt-1 tabular-nums">{{ $payment->receipt_number }}</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5 tabular-nums">Fecha: {{ $payment->payment_date->format('d/m/Y') }}</p>
                </div>
            </div>

            <!-- Datos del Socio Pagador -->
            <div class="bg-slate-50 rounded-none p-4 border border-slate-200 mb-6 text-xs grid grid-cols-2 gap-3">
                <div>
                    <span class="text-slate-400 font-bold uppercase text-[10px] tracking-wider block">Recibido de (Socio Titular):</span>
                    <span class="font-bold text-slate-900 text-sm block">{{ $payment->member->fullName }}</span>
                    <span class="text-slate-600 tabular-nums">Cédula / DNI: {{ $payment->member->dni }}</span>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 font-bold uppercase text-[10px] tracking-wider block">Número de Socio & Plan:</span>
                    <span class="font-mono font-bold text-teal-800 text-sm block tabular-nums">{{ $payment->member->member_number }}</span>
                    <span class="text-slate-600 uppercase font-semibold text-[11px]">{{ $payment->member->membershipPlan->name }}</span>
                </div>
            </div>

            <!-- Detalle de Conceptos Pagados -->
            <table class="w-full text-left text-xs mb-6">
                <thead class="border-b border-slate-300 font-bold text-slate-600 uppercase text-[10px]">
                    <tr>
                        <th class="py-2">Concepto / Descripción</th>
                        <th class="py-2 text-right">Método</th>
                        <th class="py-2 text-right">Importe Pagado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-3">
                            <span class="font-bold text-slate-900 block">
                                {{ $payment->fee ? $payment->fee->description : 'Pago de arancel o servicio en club' }}
                            </span>
                            @if($payment->notes)
                                <span class="text-[11px] text-slate-500">{{ $payment->notes }}</span>
                            @endif
                        </td>
                        <td class="py-3 text-right uppercase font-semibold text-slate-600">
                            {{ $payment->payment_method }}
                        </td>
                        <td class="py-3 text-right font-bold font-digital text-slate-900 text-sm">
                            ₲ {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-900">
                        <td colspan="2" class="py-3 font-bold uppercase text-slate-900 text-xs">Total Cancelado</td>
                        <td class="py-3 text-right font-black font-digital text-emerald-800 text-base">
                            ₲ {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>

            <!-- Firmas y Pie -->
            <div class="pt-8 border-t border-slate-200 grid grid-cols-2 gap-8 text-center text-xs">
                <div>
                    <div class="h-12 border-b border-dashed border-slate-400 mb-2"></div>
                    <span class="font-bold text-slate-700 block">Firma del Socio</span>
                    <span class="text-[10px] text-slate-400">{{ $payment->member->fullName }}</span>
                </div>
                <div>
                    <div class="h-12 border-b border-dashed border-slate-400 mb-2"></div>
                    <span class="font-bold text-slate-700 block">Cobrador Autorizado</span>
                    <span class="text-[10px] text-slate-400">{{ $payment->cashier->name ?? 'Caja Central' }}</span>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
