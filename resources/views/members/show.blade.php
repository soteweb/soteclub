<x-app-layout>
    <x-slot:title>{{ $member->fullName }} | Ficha de Socio</x-slot>
    <x-slot:headerTitle>Ficha Integral del Socio</x-slot>
    <x-slot:headerSubtitle>Detalles de membresía, adherentes, cuotas y reservas</x-slot>

    <div class="space-y-6">

        <!-- Barra Superior de Navegación y Acciones -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('socios.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Volver al Padrón</span>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('caja.index', ['search' => $member->member_number]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-900 text-xs font-bold shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Cobrar en Caja</span>
                </a>
                <a href="{{ route('socios.edit', $member) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    <span>Editar Ficha</span>
                </a>
            </div>
        </div>

        <!-- Encabezado de la Ficha con Tarjeta Carnet Digital -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Carnet Digital en Pantalla (Color sólido teal sin degradados, esquinas rectas) -->
            <div class="bg-[#0d3b35] p-6 text-white border border-teal-700/60 flex flex-col justify-between relative">
                <!-- Branding Header -->
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-teal-600/30 border border-teal-400/30 flex items-center justify-center font-bold text-teal-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <span class="font-black text-sm tracking-tight">Sote<span class="text-teal-400">Club</span> Carnet Digital</span>
                    </div>
                    <span class="font-mono text-xs font-bold px-2 py-0.5 bg-teal-400/20 text-teal-200 border border-teal-400/30">
                        {{ $member->member_number }}
                    </span>
                </div>

                <!-- Foto y Datos -->
                <div class="my-6 flex items-center gap-4">
                    <div class="w-16 h-16 bg-teal-700 border-2 border-teal-400/40 flex items-center justify-center text-xl font-bold text-white shrink-0">
                        {{ strtoupper(substr($member->first_name, 0, 1).substr($member->last_name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg font-black tracking-tight leading-tight truncate">{{ $member->fullName }}</h3>
                        <p class="text-xs text-teal-200/90 font-mono mt-0.5">DNI: {{ $member->dni }}</p>
                        <p class="text-xs text-teal-300 font-semibold mt-1">{{ $member->membershipPlan->name }}</p>
                    </div>
                </div>

                <!-- Footer del Carnet -->
                <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs">
                    <div>
                        <span class="text-[10px] text-teal-300 uppercase tracking-wider block">Estado Cuota</span>
                        @if($member->isUpToDate())
                            <span class="font-bold text-emerald-300 flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                AL DÍA
                            </span>
                        @else
                            <span class="font-bold text-rose-300 flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                                EN MORA
                            </span>
                        @endif
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-teal-300 uppercase tracking-wider block">Apto Médico</span>
                        <span class="font-bold {{ $member->hasValidMedicalCertificate() ? 'text-emerald-300' : 'text-rose-300' }}">
                            {{ $member->medical_certificate_expires_at ? $member->medical_certificate_expires_at->format('d/m/Y') : 'Sin certificado' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Información General y Contacto -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                        <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Detalles de la Cuenta</h4>
                        <span class="text-xs text-slate-500 font-medium">Socio desde: {{ $member->joined_at ? $member->joined_at->format('d/m/Y') : '-' }}</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 uppercase font-bold text-[10px] block">Teléfono / WhatsApp</span>
                            <span class="font-semibold text-slate-800">{{ $member->phone ?? 'No registrado' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold text-[10px] block">Correo Electrónico</span>
                            <span class="font-semibold text-slate-800">{{ $member->email ?? 'No registrado' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold text-[10px] block">Domicilio</span>
                            <span class="font-semibold text-slate-800">{{ $member->address ?? 'No registrado' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold text-[10px] block">Tarifa Mensual</span>
                            <span class="font-bold text-teal-700 font-digital text-sm">₲ {{ number_format($member->membershipPlan->monthly_fee, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold text-[10px] block">Saldo Adeudado</span>
                            <span class="font-bold font-digital text-sm {{ $member->pendingBalance() > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                ₲ {{ number_format($member->pendingBalance(), 0, ',', '.') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold text-[10px] block">Acceso Piscina / Gimnasio</span>
                            <span class="font-bold {{ $member->isUpToDate() && $member->hasValidMedicalCertificate() ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $member->isUpToDate() && $member->hasValidMedicalCertificate() ? 'Habilitado' : 'Bloqueado' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Formulario Rápido de Actualización de Apto Médico -->
                <div class="mt-6 pt-4 border-t border-slate-100 bg-slate-50 p-4 rounded-xl">
                    <form method="POST" action="{{ route('socios.medical.update', $member) }}" class="flex flex-wrap items-center justify-between gap-3 text-xs">
                        @csrf
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="font-bold text-slate-800">Actualizar Fecha de Apto Médico:</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="date" name="medical_certificate_expires_at" value="{{ $member->medical_certificate_expires_at ? $member->medical_certificate_expires_at->format('Y-m-d') : date('Y-m-d', strtotime('+6 months')) }}" required class="text-xs px-2.5 py-1.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                            <button type="submit" class="px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-bold transition cursor-pointer">
                                Guardar Vigencia
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Grupo Familiar / Adherentes -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Grupo Familiar y Adherentes</h4>
                    <p class="text-xs text-slate-500">Personas asociadas a la cuenta del titular que comparten los beneficios de las instalaciones</p>
                </div>
                <span class="text-xs font-bold text-teal-800 bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-200">
                    {{ $member->familyMembers->count() }} registrados
                </span>
            </div>

            <!-- Listado de Adherentes -->
            @if($member->familyMembers->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-6">
                    @foreach($member->familyMembers as $fam)
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-slate-900 block">{{ $fam->fullName }}</span>
                                <span class="text-[11px] text-slate-500 block">DNI: {{ $fam->dni }} &bull; {{ $fam->relationship }}</span>
                                <span class="text-[10px] font-semibold block mt-1 {{ $fam->hasValidMedicalCertificate() ? 'text-emerald-700' : 'text-rose-600' }}">
                                    Apto: {{ $fam->medical_certificate_expires_at ? $fam->medical_certificate_expires_at->format('d/m/Y') : 'Sin cert.' }}
                                </span>
                            </div>
                            <form method="POST" action="{{ route('socios.family.destroy', $fam) }}" onsubmit="return confirm('¿Quitar a este familiar?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Eliminar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Formulario para agregar adherente -->
            <form method="POST" action="{{ route('socios.family.store', $member) }}" class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Agregar Nuevo Familiar Adherente</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 text-xs">
                    <div>
                        <input type="text" name="first_name" placeholder="Nombres *" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                    </div>
                    <div>
                        <input type="text" name="last_name" placeholder="Apellidos *" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                    </div>
                    <div>
                        <input type="text" name="dni" placeholder="Cédula / DNI *" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20" />
                    </div>
                    <div>
                        <select name="relationship" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                            <option value="Cónyuge">Cónyuge</option>
                            <option value="Hijo/a">Hijo/a</option>
                            <option value="Padre/Madre">Padre/Madre</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="w-full py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-bold transition cursor-pointer">
                            + Agregar
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Historial de Cuotas y Pagos Realizados -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Cuotas Emitidas -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h4 class="text-sm font-bold text-slate-900">Historial de Cuotas</h4>
                    <span class="text-xs text-slate-500">{{ $member->fees->count() }} registradas</span>
                </div>

                <div class="space-y-3">
                    @forelse($member->fees as $fee)
                        <div class="p-3 rounded-xl border border-slate-200 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-slate-900 block">{{ $fee->description }}</span>
                                <span class="text-[11px] text-slate-500 font-digital">
                                    Base: ₲ {{ number_format($fee->base_amount, 0, ',', '.') }}
                                    @if($fee->penalty_amount > 0)
                                        <span class="text-rose-600 font-bold">+ Mora: ₲ {{ number_format($fee->penalty_amount, 0, ',', '.') }}</span>
                                    @endif
                                </span>
                            </div>
                            <div class="text-right">
                                @if($fee->status === 'paid')
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        Pagada
                                    </span>
                                @else
                                    <a href="{{ route('caja.index', ['search' => $member->member_number]) }}" class="inline-block px-2.5 py-1 rounded text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200 hover:bg-rose-100 transition">
                                        Pagar Ahora &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-xs text-slate-400 py-4">No hay cuotas emitidas todavía.</p>
                    @endforelse
                </div>
            </div>

            <!-- Pagos y Recibos -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h4 class="text-sm font-bold text-slate-900">Comprobantes y Pagos</h4>
                    <span class="text-xs text-slate-500">{{ $member->payments->count() }} emitidos</span>
                </div>

                <div class="space-y-3">
                    @forelse($member->payments as $payment)
                        <div class="p-3 rounded-xl border border-slate-200 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-mono font-bold text-teal-800 block">{{ $payment->receipt_number }}</span>
                                <span class="text-[11px] text-slate-500 font-digital">
                                    ₲ {{ number_format($payment->amount, 0, ',', '.') }} &bull; {{ ucfirst($payment->payment_method) }} &bull; {{ $payment->payment_date->format('d/m/Y') }}
                                </span>
                            </div>
                            <div>
                                <a href="{{ route('caja.receipt', $payment) }}" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[10px] font-bold transition">
                                    Ver Recibo
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-xs text-slate-400 py-4">No se registran pagos previos.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
