<x-app-layout>
    <x-slot:title>Control de Portería & Molinete | SoteClub</x-slot>
    <x-slot:headerTitle>Control de Acceso en Portería & Molinete</x-slot>
    <x-slot:headerSubtitle>Escaneo de carnets QR, validación instantánea de cuotas y aptos médicos</x-slot>

    <div class="space-y-6">

        <!-- Barra de Estadísticas de Hoy en Portería -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Escaneos Hoy</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $todayTotal }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center font-bold text-slate-600">
                    #
                </div>
            </div>

            <div class="bg-white rounded-xl p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Ingresos Permitidos</span>
                    <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $todayGranted }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold">
                    ✓
                </div>
            </div>

            <div class="bg-white rounded-xl p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Rechazados / Rebotados</span>
                    <span class="text-2xl font-black text-rose-700 mt-1 block">{{ $todayRejected }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center font-bold">
                    ✕
                </div>
            </div>
        </div>

        <!-- Consola de Escaneo en Vivo -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('porteria.scan') }}" class="max-w-2xl mx-auto space-y-4">
                @csrf

                <!-- Selector de Instalación / Puerta -->
                <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 p-3 rounded-none border border-slate-300">
                    <label class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-teal-600"></span>
                        <span>Sector / Instalación de Ingreso:</span>
                    </label>
                    <select name="facility_id" class="text-xs font-bold px-3 py-1.5 rounded-none border border-slate-300 focus:outline-none focus:ring-1 focus:ring-teal-600 bg-white">
                        @foreach($facilities as $f)
                            <option value="{{ $f->id }}" {{ $selectedFacilityId == $f->id ? 'selected' : '' }}>
                                {{ $f->name }} {{ $f->requires_medical_cert ? '(Requiere Apto Médico)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Input Gigante de Escaneo de QR o Cédula -->
                <div>
                    <div class="relative">
                        <input type="text" 
                               name="identifier" 
                               id="scanner_input"
                               autofocus 
                               required
                               placeholder="Escanea el Carnet Digital QR o escribe el DNI / Nº de Socio..." 
                               class="w-full text-base sm:text-lg font-mono font-bold px-5 py-4 pl-12 rounded-2xl border-2 border-teal-500/80 focus:border-teal-600 focus:ring-4 focus:ring-teal-500/20 transition shadow-inner bg-teal-50/10 placeholder:text-slate-400 placeholder:text-sm" />
                        
                        <div class="absolute left-4 top-4 text-teal-600">
                            <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2 text-center font-medium">
                        Acepta lecturas instantáneas por pistola láser QR, código de barras o teclado manual (Presiona Enter para procesar).
                    </p>
                </div>

                <!-- Botones Demo para Testear Directamente con 1 Clic -->
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-slate-400 font-bold text-[10px] uppercase">Probar Rápido:</span>
                        <button type="button" onclick="document.getElementById('scanner_input').value='SOC-1001'; this.form.submit();" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold hover:bg-emerald-100 transition cursor-pointer">
                            ✓ Socio Al Día (SOC-1001)
                        </button>
                        <button type="button" onclick="document.getElementById('scanner_input').value='SOC-1002'; this.form.submit();" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 font-bold hover:bg-rose-100 transition cursor-pointer">
                            ✕ En Mora (SOC-1002)
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('invitados.index') }}" class="px-3 py-1 rounded-lg bg-purple-50 text-purple-800 border border-purple-200 font-bold hover:bg-purple-100 transition">
                            🎟️ Pases Diarios
                        </a>
                        <a href="{{ route('reservas.index') }}" class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-800 border border-indigo-200 font-bold hover:bg-indigo-100 transition">
                            📋 Listas de Eventos
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- SEMÁFORO VISUAL GIGANTE DE RESULTADO -->
        @if($scanResult)
            @if($scanResult['granted'])
                <!-- VERDE: ACCESO PERMITIDO -->
                <div class="bg-emerald-600 text-white rounded-2xl p-6 sm:p-8 shadow-lg flex flex-col md:flex-row items-center justify-between gap-6 animate-bounce-once">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl bg-white/20 border-2 border-white/40 flex items-center justify-center font-black text-4xl shrink-0 shadow-inner">
                            ✓
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-none bg-white/20 text-xs font-black uppercase tracking-wider mb-2">
                                <span>MOLINETE HABILITADO</span> &bull; <span>INGRESO PERMITIDO</span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                                {{ $scanResult['family_member'] ? $scanResult['family_member']->fullName : $scanResult['member']->fullName }}
                            </h2>
                            <p class="text-emerald-100 text-xs sm:text-sm mt-1">
                                Sector: <strong>{{ $scanResult['facility_name'] }}</strong> &bull; Carnet: <strong class="font-mono">{{ $scanResult['member']->member_number }}</strong>
                                @if($scanResult['family_member'])
                                    (Adherente: {{ $scanResult['family_member']->relationship }})
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20 text-xs text-right min-w-[200px]">
                        <span class="text-emerald-200 text-[10px] uppercase font-bold block">Condición Administrativa</span>
                        <span class="font-bold text-white text-sm block mt-0.5">CUOTA AL DÍA</span>
                        <span class="text-[11px] text-emerald-200 block mt-1">Apto Médico: VIGENTE</span>
                        <span class="font-mono text-[10px] text-emerald-300 block mt-2">Hora: {{ $scanResult['scanned_at'] }}</span>
                    </div>
                </div>
            @else
                <!-- ROJO: ACCESO DENEGADO -->
                <div class="bg-rose-600 text-white rounded-2xl p-6 sm:p-8 shadow-lg flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl bg-white/20 border-2 border-white/40 flex items-center justify-center font-black text-4xl shrink-0 shadow-inner">
                            ✕
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-none bg-white/20 text-xs font-black uppercase tracking-wider mb-2">
                                <span>MOLINETE BLOQUEADO</span> &bull; <span>ACCESO DENEGADO</span>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-black tracking-tight">
                                {{ $scanResult['member'] ? $scanResult['member']->fullName : 'Socio No Identificado' }}
                            </h2>
                            <div class="mt-2 p-3 rounded-xl bg-white/15 border border-white/20 text-xs font-bold leading-relaxed">
                                Motivo: {{ $scanResult['reason'] }}
                            </div>
                        </div>
                    </div>

                    @if($scanResult['member'])
                        <div class="text-right">
                            <a href="{{ route('caja.index', ['search' => $scanResult['member']->member_number]) }}" class="inline-block px-4 py-2.5 rounded-xl bg-white text-rose-700 text-xs font-bold shadow hover:bg-rose-50 transition">
                                Derivar a Caja para Regularizar &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        @endif

        <!-- Historial de Últimos Escaneos de Hoy -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Auditoría en Tiempo Real de Portería</h4>
                    <p class="text-xs text-slate-500">Últimos registros automáticos del molinete</p>
                </div>
                <a href="{{ route('accesos.index') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 transition">
                    Ver Historial Completo &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                @forelse($recentLogs as $log)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-7 h-7 flex items-center justify-center font-bold text-white text-[11px] shrink-0 {{ $log->access_granted ? 'bg-emerald-500' : 'bg-rose-500' }}">
                                {{ $log->access_granted ? '✓' : '✕' }}
                            </div>
                            <div>
                                <span class="font-bold text-slate-800">
                                    {{ $log->familyMember ? $log->familyMember->fullName : ($log->member ? $log->member->fullName : 'No identificado') }}
                                </span>
                                <span class="text-[11px] text-slate-500 block">
                                    {{ $log->facility ? $log->facility->name : 'General' }}
                                    @if(!$log->access_granted)
                                        <span class="text-rose-600 font-semibold block">&bull; {{ $log->rejection_reason }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="font-mono text-slate-400 text-[11px]">
                                {{ $log->scanned_at->format('H:i:s') }}
                            </span>
                            <span class="text-[10px] font-bold block {{ $log->access_granted ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $log->access_granted ? 'Permitido' : 'Rechazado' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-400 py-6">No hay registros de ingreso aún el día de hoy.</p>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
