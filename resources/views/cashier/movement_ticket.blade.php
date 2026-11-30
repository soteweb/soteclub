<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Caja {{ $cashMovement->voucher_number ?? 'MOV-'.$cashMovement->id }} (80mm) | SoteClub</title>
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
        <a href="{{ route('caja.movements.index') }}" class="inline-flex items-center gap-1 text-xs font-sans font-bold text-slate-600 hover:text-slate-900 bg-white border border-slate-300 px-3 py-1.5 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Volver a Tesorería</span>
        </a>
        <button onclick="window.print()" type="button" class="inline-flex items-center gap-1.5 text-xs font-sans font-black text-white bg-slate-900 hover:bg-black px-4 py-1.5 transition cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Imprimir (80mm)</span>
        </button>
    </div>

    <!-- TICKET TÉRMICO FÍSICO 80MM (COMPROBANTE DE TESORERÍA) -->
    <div class="ticket-card w-full max-w-[320px] bg-white border border-slate-300 p-4 shadow-sm text-[12px] leading-tight text-black">
        
        <!-- CABECERA INSTITUCIONAL -->
        <div class="text-center pb-2 border-b border-dashed border-black">
            <h1 class="text-base font-black tracking-tight uppercase">SOTECLUB</h1>
            <p class="text-[10px] font-semibold text-slate-700 uppercase">Club Social y Deportivo &bull; Tesorería</p>
            <p class="text-[10px] text-slate-700 mt-0.5">RUC: 80099123-4 &bull; Asunción, PY</p>
        </div>

        <!-- TIPO DE MOVIMIENTO -->
        <div class="py-2 border-b-2 border-black text-center">
            <span class="text-[11px] font-black uppercase tracking-wider block">
                {{ $cashMovement->movement_type === 'expense' ? 'COMPROBANTE DE EGRESO (GASTO)' : 'COMPROBANTE DE INGRESO EXTRA' }}
            </span>
            <span class="text-[10px] text-slate-600 block mt-0.5">
                RUBRO: {{ strtoupper($cashMovement->category) }}
            </span>
        </div>

        <!-- DATOS DEL COMPROBANTE -->
        <div class="py-2 border-b border-dashed border-black space-y-1">
            <div class="flex justify-between items-center font-bold">
                <span>N° ASIENTO:</span>
                <span class="font-black text-[13px] tracking-tight">MOV-{{ str_pad($cashMovement->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            @if($cashMovement->voucher_number)
                <div class="flex justify-between items-center text-[11px]">
                    <span>FACTURA/N° VOUCHER:</span>
                    <span class="font-mono font-bold">{{ $cashMovement->voucher_number }}</span>
                </div>
            @endif
            <div class="flex justify-between items-center text-[11px]">
                <span>FECHA: {{ $cashMovement->movement_date->format('d/m/Y') }}</span>
                <span>RESPONSABLE: {{ $cashMovement->user->name ?? 'Tesorería' }}</span>
            </div>
        </div>

        <!-- CONCEPTO Y DETALLE -->
        <div class="py-2 border-b-2 border-black space-y-1.5">
            <div class="text-[10px] font-bold text-slate-700 uppercase">DESCRIPCIÓN / MOTIVO:</div>
            <div class="font-bold text-[12px] leading-snug">
                {{ $cashMovement->concept }}
            </div>
            
            <div class="flex justify-between text-[11px] pt-1">
                <span>MÉTODO:</span>
                <span class="font-bold uppercase">{{ $cashMovement->payment_method }}</span>
            </div>

            @if($cashMovement->notes)
                <div class="text-[10px] text-slate-600 italic">
                    Obs: {{ $cashMovement->notes }}
                </div>
            @endif
        </div>

        <!-- IMPORTE (DESTACADO) -->
        <div class="py-3 border-b-2 border-black text-center space-y-1">
            <span class="text-[11px] font-black uppercase tracking-wider block">
                {{ $cashMovement->movement_type === 'expense' ? 'IMPORTE EGRESADO' : 'IMPORTE INGRESADO' }}
            </span>
            <span class="text-xl font-black tracking-tight tabular-nums block">
                ₲ {{ number_format($cashMovement->amount, 0, ',', '.') }}
            </span>
        </div>

        <!-- FIRMA DEL RESPONSABLE -->
        <div class="pt-6 pb-2 border-b border-dashed border-black text-center">
            <div class="w-3/4 mx-auto border-b border-black mb-1"></div>
            <span class="text-[10px] font-bold uppercase block">{{ $cashMovement->user->name ?? 'Responsable de Caja' }}</span>
            <span class="text-[9px] text-slate-600 block">Firma & Aclaración</span>
        </div>

        <!-- PIE DE TICKET Y CORTE DE PAPEL -->
        <div class="pt-2 pb-6 text-center text-[9px] text-slate-600 space-y-1">
            <p>Comprobante Interno de Tesorería &bull; SoteClub</p>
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
