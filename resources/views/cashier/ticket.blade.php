<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket {{ $payment->receipt_number }} (80mm) | SoteClub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        * {
            border-radius: 0 !important;
            box-sizing: border-box;
        }
        body {
            font-family: 'JetBrains Mono', 'Courier New', Courier, monospace;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
            font-variant-numeric: tabular-nums lining-nums;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums lining-nums;
        }
        @page {
            size: 80mm auto;
            margin: 0;
        }
        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 80mm;
            }
            .no-print {
                display: none !important;
            }
            .ticket-card {
                width: 78mm !important;
                max-width: 78mm !important;
                box-shadow: none !important;
                border: none !important;
                padding: 2mm 3mm !important;
                margin: 0 auto !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-6 px-3 flex flex-col items-center justify-start text-slate-900">

    <!-- Barra Superior de Acciones (No se imprime) -->
    <div class="no-print w-full max-w-[320px] mb-4 flex items-center justify-between gap-2">
        <a href="{{ route('caja.receipt', $payment) }}" class="inline-flex items-center gap-1 text-xs font-sans font-bold text-slate-600 hover:text-slate-900 bg-white border border-slate-300 px-3 py-1.5 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Ver Recibo A4</span>
        </a>
        <button onclick="window.print()" type="button" class="inline-flex items-center gap-1.5 text-xs font-sans font-black text-white bg-slate-900 hover:bg-black px-4 py-1.5 transition cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Imprimir (80mm)</span>
        </button>
    </div>

    <!-- TICKET TÉRMICO FÍSICO 80MM (Ancho estándar de 300px ~ 78mm) -->
    <div class="ticket-card w-full max-w-[320px] bg-white border border-slate-300 p-4 shadow-sm text-[12px] leading-tight text-black">
        
        <!-- CABECERA INSTITUCIONAL -->
        <div class="text-center pb-2 border-b border-dashed border-black">
            <h1 class="text-base font-black tracking-tight uppercase">SOTECLUB</h1>
            <p class="text-[10px] font-semibold text-slate-700 uppercase">Club Social y Deportivo</p>
            <p class="text-[10px] text-slate-700 mt-0.5">RUC: 80099123-4</p>
            <p class="text-[10px] text-slate-700">Tel: +595 21 000-000</p>
            <p class="text-[10px] text-slate-700">Asunción, Paraguay</p>
        </div>

        <!-- DATOS DEL COMPROBANTE -->
        <div class="py-2 border-b border-dashed border-black space-y-1">
            <div class="flex justify-between items-center font-bold">
                <span>TICKET N°:</span>
                <span class="font-black text-[13px] tracking-tight">{{ $payment->receipt_number }}</span>
            </div>
            <div class="flex justify-between items-center text-[11px]">
                <span>FECHA: {{ $payment->payment_date->format('d/m/Y') }}</span>
                <span>HORA: {{ $payment->created_at ? $payment->created_at->format('H:i') : now()->format('H:i') }}</span>
            </div>
            <div class="flex justify-between items-center text-[11px]">
                <span>CAJA: Central</span>
                <span class="truncate max-w-[150px] text-right">{{ $payment->cashier->name ?? 'Cajero' }}</span>
            </div>
        </div>

        <!-- DATOS DEL SOCIO -->
        <div class="py-2 border-b border-dashed border-black space-y-1">
            <div class="text-[10px] font-bold text-slate-700 uppercase">DATOS DEL SOCIO:</div>
            <div class="font-bold text-[12px] leading-snug">{{ $payment->member->fullName }}</div>
            <div class="flex justify-between text-[11px]">
                <span>N° SOCIO: <b>{{ $payment->member->member_number }}</b></span>
                <span>C.I.: <b>{{ $payment->member->dni }}</b></span>
            </div>
            <div class="text-[10px] text-slate-800 uppercase">
                PLAN: {{ $payment->member->membershipPlan->name }}
            </div>
        </div>

        <!-- DETALLE DEL CONCEPTO COBRADO -->
        <div class="py-2 border-b-2 border-black space-y-1.5">
            <div class="text-[10px] font-bold text-slate-700 uppercase">CONCEPTO:</div>
            <div class="font-semibold text-[11px] leading-snug">
                {{ $payment->fee ? $payment->fee->description : 'Cobro de arancel / servicio de club' }}
            </div>
            
            <div class="flex justify-between text-[11px] pt-1">
                <span>FORMA DE PAGO:</span>
                <span class="font-bold uppercase">{{ $payment->payment_method }}</span>
            </div>

            @if($payment->reference_code)
                <div class="flex justify-between text-[10px]">
                    <span>COMPROBANTE/OP:</span>
                    <span class="font-bold font-mono">{{ $payment->reference_code }}</span>
                </div>
            @endif

            @if($payment->notes)
                <div class="text-[10px] text-slate-600 italic">
                    Obs: {{ $payment->notes }}
                </div>
            @endif
        </div>

        <!-- TOTAL ABONADO (DESTACADO) -->
        <div class="py-3 border-b-2 border-black text-center space-y-1">
            <span class="text-[11px] font-black uppercase tracking-wider block">TOTAL PAGADO</span>
            <span class="text-xl font-black tracking-tight tabular-nums block">
                ₲ {{ number_format($payment->amount, 0, ',', '.') }}
            </span>
        </div>

        <!-- ESTADO DE CUENTA ACTUALIZADO -->
        <div class="py-2 border-b border-dashed border-black text-[11px] space-y-0.5">
            <div class="flex justify-between items-center">
                <span>ESTADO CUOTA:</span>
                @if($payment->member->isUpToDate())
                    <span class="font-black text-black">AL DÍA (HABILITADO)</span>
                @else
                    <span class="font-black text-black">EN MORA</span>
                @endif
            </div>
            @if($payment->member->pendingBalance() > 0)
                <div class="flex justify-between items-center text-[10px] text-slate-700">
                    <span>SALDO RESTANTE:</span>
                    <span class="font-bold tabular-nums">₲ {{ number_format($payment->member->pendingBalance(), 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <!-- CÓDIGO QR DE AUTENTICACIÓN -->
        <div class="py-3 text-center border-b border-dashed border-black">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($payment->receipt_number . '|' . $payment->member->member_number) }}" 
                 alt="QR Verificación" 
                 class="w-24 h-24 mx-auto mb-1 border border-slate-300" />
            <span class="text-[9px] uppercase tracking-wider block font-bold text-slate-600">Comprobante Oficial SoteClub</span>
        </div>

        <!-- PIE DE TICKET Y CORTE DE PAPEL -->
        <div class="pt-3 pb-6 text-center text-[10px] text-slate-700 space-y-1">
            <p class="font-bold">*** ¡GRACIAS POR SU PAGO! ***</p>
            <p>Conserve este ticket como constancia.</p>
            <p class="text-[9px] text-slate-500 pt-1">Sistema SoteClub &bull; Impresión POS 80mm</p>
            <div class="h-6"></div> <!-- Margen para corte de guillotina -->
        </div>

    </div>

    @if(request('autoprint') == 1)
        <script>
            window.addEventListener('load', function() {
                setTimeout(function() {
                    window.print();
                }, 300);
            });
        </script>
    @endif

</body>
</html>
