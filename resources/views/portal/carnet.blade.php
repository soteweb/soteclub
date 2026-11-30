<x-app-layout>
    <x-slot:title>Mi Carnet Digital | SoteClub</x-slot>
    <x-slot:headerTitle>Portal del Socio &bull; Credencial Digital</x-slot>
    <x-slot:headerSubtitle>Presenta este código en el lector de portería o molinete para ingresar</x-slot>

    <div class="max-w-md mx-auto space-y-6">

        @if($member)
            <!-- Credencial / Carnet Digital Interactivo Mobile-First (Bordes rectos, esquinas nítidas, color sólido sin degradados) -->
            <div class="bg-[#0d3b35] text-white rounded-none p-6 sm:p-7 shadow-xs border border-teal-700/60 relative">

                <!-- Cabecera del Carnet -->
                <div class="flex items-center justify-between border-b border-white/15 pb-4 mb-5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-none bg-teal-600/30 border border-teal-400/40 flex items-center justify-center font-black text-teal-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <span class="font-black text-base tracking-tight block">SOTECLUB</span>
                            <span class="text-[10px] text-teal-300 uppercase tracking-widest font-semibold block">Membresía Oficial</span>
                        </div>
                    </div>

                    <div class="text-right">
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-none bg-teal-400/20 text-teal-200 border border-teal-400/30 tabular-nums">
                            {{ $member->member_number }}
                        </span>
                    </div>
                </div>

                <!-- Foto y Datos del Titular (Avatar cuadrado con esquinas nítidas) -->
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 rounded-none bg-teal-700 border-2 border-teal-400/40 flex items-center justify-center text-xl font-black text-white shrink-0 tracking-tight">
                        {{ strtoupper(substr($member->first_name, 0, 1).substr($member->last_name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-black tracking-tight leading-tight">{{ $member->fullName }}</h3>
                        <p class="text-xs text-teal-200 font-mono mt-0.5 tabular-nums">DNI: {{ $member->dni }}</p>
                        <p class="text-[10px] font-bold text-teal-300 mt-1 uppercase tracking-wider">{{ $member->membershipPlan->name }}</p>
                    </div>
                </div>

                <!-- CÓDIGO QR PARA ESCANEO EN MOLINETE -->
                <div class="bg-white rounded-none p-5 text-center text-slate-900 border border-teal-900/20 mb-6">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Escáner de Acceso Portería</p>
                    
                    <!-- Imagen de QR dinámico -->
                    <div class="flex justify-center my-2">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($member->member_number) }}" 
                             alt="QR Carnet Socio" 
                             class="w-40 h-40 rounded-none border border-slate-200" />
                    </div>

                    <span class="font-mono font-bold text-xs text-teal-900 tracking-wider tabular-nums block mt-1">
                        {{ $member->member_number }}
                    </span>
                    <span class="text-[10px] text-slate-500 block">Pase personal e intransferible</span>
                </div>

                <!-- Semáforo de Estado en Vivo -->
                <div class="grid grid-cols-2 gap-3 text-xs pt-2 border-t border-white/15">
                    <div class="p-2.5 rounded-none bg-teal-950/70 border border-teal-700/50 text-center">
                        <span class="text-[10px] text-teal-300 uppercase font-bold tracking-wider block">Estado de Cuota</span>
                        @if($member->isUpToDate())
                            <span class="font-black text-emerald-300 text-xs mt-1 flex items-center justify-center gap-1.5 badge-status">
                                <span class="w-1.5 h-1.5 bg-emerald-400"></span>
                                AL DÍA
                            </span>
                        @else
                            <span class="font-black text-rose-300 text-xs mt-1 flex items-center justify-center gap-1.5 badge-status">
                                <span class="w-1.5 h-1.5 bg-rose-400"></span>
                                EN MORA
                            </span>
                        @endif
                    </div>

                    <div class="p-2.5 rounded-none bg-teal-950/70 border border-teal-700/50 text-center">
                        <span class="text-[10px] text-teal-300 uppercase font-bold tracking-wider block">Apto Médico</span>
                        <span class="font-bold text-xs mt-1 block tabular-nums badge-status {{ $member->hasValidMedicalCertificate() ? 'text-emerald-300' : 'text-rose-300' }}">
                            {{ $member->medical_certificate_expires_at ? $member->medical_certificate_expires_at->format('d/m/Y') : 'Vencido' }}
                        </span>
                    </div>
                </div>

                @if($member->familyMembers->isNotEmpty())
                    <!-- Familiares Habilitados -->
                    <div class="mt-4 pt-4 border-t border-white/10">
                        <span class="text-[10px] text-teal-300 uppercase tracking-wider font-bold block mb-2">Grupo Familiar Habilitado:</span>
                        <div class="space-y-1.5 text-xs text-teal-100">
                            @foreach($member->familyMembers as $fam)
                                <div class="flex items-center justify-between text-[11px] bg-white/5 px-2.5 py-1.5 rounded-none border border-white/10">
                                    <span>{{ $fam->fullName }} ({{ $fam->relationship }})</span>
                                    <span class="font-mono text-teal-300">{{ $fam->dni }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Accesos Rápidos del Socio -->
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('socio.cuotas') }}" class="p-3.5 bg-white rounded-none border border-slate-300 text-center hover:border-teal-600 transition">
                    <span class="text-sm font-bold text-slate-800 block">Mis Cuotas</span>
                    <span class="text-[11px] text-slate-500">Historial & Pagos</span>
                </a>
                <a href="{{ route('socio.reservas') }}" class="p-3.5 bg-white rounded-none border border-slate-300 text-center hover:border-teal-600 transition">
                    <span class="text-sm font-bold text-slate-800 block">Reservar Turno</span>
                    <span class="text-[11px] text-slate-500">Pádel, fútbol y salón</span>
                </a>
            </div>
        @else
            <div class="bg-white rounded-none p-6 text-center text-xs text-slate-500 border border-slate-300">
                No hay un registro de socio asociado a esta cuenta de usuario.
            </div>
        @endif

    </div>
</x-app-layout>
