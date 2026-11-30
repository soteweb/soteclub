<x-app-layout>
    <x-slot:title>Editar {{ $member->fullName }} | SoteClub</x-slot>
    <x-slot:headerTitle>Modificar Ficha de Socio</x-slot>
    <x-slot:headerSubtitle>Actualización de datos personales y estado de afiliación</x-slot>

    <div class="max-w-4xl mx-auto space-y-6">

        <div class="flex items-center justify-between">
            <a href="{{ route('socios.show', $member) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Volver a la Ficha</span>
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
            <form method="POST" action="{{ route('socios.update', $member) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Plan y Carnet -->
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                        <span>1. Membresía y Carnet</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Plan de Membresía *</label>
                            <select name="membership_plan_id" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ old('membership_plan_id', $member->membership_plan_id) == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }} &bull; ₲ {{ number_format($plan->monthly_fee, 0, ',', '.') }}/mes
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nº de Socio / Carnet *</label>
                            <input type="text" name="member_number" value="{{ old('member_number', $member->member_number) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 font-mono font-bold uppercase focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>
                    </div>
                </div>

                <!-- Datos Personales -->
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                        <span>2. Datos Personales</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nombres *</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $member->first_name) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Apellidos *</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $member->last_name) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Cédula / DNI *</label>
                            <input type="text" name="dni" value="{{ old('dni', $member->dni) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Fecha de Nacimiento</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date', $member->birth_date?->format('Y-m-d')) }}" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Género</label>
                            <select name="gender" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                                <option value="Masculino" {{ $member->gender === 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                <option value="Femenino" {{ $member->gender === 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                <option value="Otro" {{ $member->gender === 'Otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Teléfono</label>
                            <input type="text" name="phone" value="{{ old('phone', $member->phone) }}" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Correo Electrónico</label>
                            <input type="email" name="email" value="{{ old('email', $member->email) }}" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Domicilio</label>
                            <input type="text" name="address" value="{{ old('address', $member->address) }}" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>
                    </div>
                </div>

                <!-- Estado y Salud -->
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                        <span>3. Estado y Vigencia Médica</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Estado de Afiliación *</label>
                            <select name="status" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                                <option value="active" {{ $member->status === 'active' ? 'selected' : '' }}>Al Día (Activo)</option>
                                <option value="in_arrears" {{ $member->status === 'in_arrears' ? 'selected' : '' }}>En Mora</option>
                                <option value="suspended" {{ $member->status === 'suspended' ? 'selected' : '' }}>Suspendido</option>
                                <option value="inactive" {{ $member->status === 'inactive' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Fecha de Ingreso *</label>
                            <input type="date" name="joined_at" value="{{ old('joined_at', $member->joined_at?->format('Y-m-d')) }}" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Apto Médico Vence</label>
                            <input type="date" name="medical_certificate_expires_at" value="{{ old('medical_certificate_expires_at', $member->medical_certificate_expires_at?->format('Y-m-d')) }}" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600" />
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('socios.show', $member) }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
