<x-app-layout>
    <x-slot:title>Nuevo Socio | SoteClub</x-slot>
    <x-slot:headerTitle>Inscripción de Nuevo Socio</x-slot>
    <x-slot:headerSubtitle>Alta al padrón, asignación de membresía y apto médico</x-slot>

    <div class="max-w-4xl mx-auto space-y-6">

        <div class="flex items-center justify-between">
            <a href="{{ route('socios.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Volver al Padrón</span>
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
            <form method="POST" action="{{ route('socios.store') }}" class="space-y-6">
                @csrf

                <!-- Sección: Membresía y Carnet -->
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                        <span>1. Plan de Membresía & Número de Carnet</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Plan de Membresía *</label>
                            <select name="membership_plan_id" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ old('membership_plan_id') == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }} &bull; ₲ {{ number_format($plan->monthly_fee, 0, ',', '.') }}/mes
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nº de Socio / Carnet *</label>
                            <input type="text" name="member_number" value="{{ old('member_number', $suggestedNumber) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 font-mono font-bold focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600 uppercase" />
                        </div>
                    </div>
                </div>

                <!-- Sección: Datos Personales -->
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                        <span>2. Datos del Titular</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nombres *</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="Ej. Juan Andrés" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Apellidos *</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Ej. Pérez Silva" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Cédula de Identidad / DNI *</label>
                            <input type="text" name="dni" value="{{ old('dni') }}" required placeholder="Ej. 4567890" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Fecha de Nacimiento</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Género</label>
                            <select name="gender" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Teléfono Móvil / WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+595 981 123 456" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Correo Electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="socio@ejemplo.com" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Domicilio / Dirección</label>
                            <input type="text" name="address" value="{{ old('address') }}" placeholder="Calle, Barrio, Ciudad" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>
                    </div>
                </div>

                <!-- Sección: Estado y Salud -->
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                        <span>3. Estado Operativo y Revisación Médica</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Estado Inicial *</label>
                            <select name="status" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                                <option value="active">Al Día (Activo)</option>
                                <option value="in_arrears">En Mora</option>
                                <option value="suspended">Suspendido</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Fecha de Ingreso *</label>
                            <input type="date" name="joined_at" value="{{ old('joined_at', date('Y-m-d')) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Apto Médico Vence</label>
                            <input type="date" name="medical_certificate_expires_at" value="{{ old('medical_certificate_expires_at', date('Y-m-d', strtotime('+6 months'))) }}" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>
                    </div>

                    <!-- Crear cuenta de usuario -->
                    <div class="mt-4 p-4 rounded-xl bg-teal-50/60 border border-teal-200/60 flex items-center gap-3">
                        <input type="checkbox" name="create_user_account" id="create_user_account" value="1" checked class="w-4 h-4 rounded text-teal-600 border-slate-300 focus:ring-teal-500" />
                        <label for="create_user_account" class="text-xs text-slate-700 cursor-pointer">
                            <strong class="font-bold text-slate-900 block">Habilitar Portal Web del Socio</strong>
                            Crea automáticamente el usuario con su correo para que pueda ingresar con contraseña por defecto <code class="bg-white px-1.5 py-0.5 rounded border border-teal-200">socio123</code>.
                        </label>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('socios.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        Registrar y Generar Carnet
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
