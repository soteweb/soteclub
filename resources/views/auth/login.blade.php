<x-guest-layout>
    <x-slot:title>Acceso al Sistema | SoteClub</x-slot>

    <!-- Cloudflare Turnstile API -->
    @if(config('services.turnstile.site_key'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    <div class="min-h-screen flex flex-col justify-center items-center py-10 px-4 sm:px-6 bg-[#f8f9fa] antialiased font-sans text-slate-800"
         x-data="{
             fillDemo(email, pass) {
                 document.getElementById('email').value = email;
                 document.getElementById('password').value = pass;
             }
         }">
        <!-- Brand Logo SoteClub -->
        <div class="mb-6 text-center">
            <div class="inline-flex items-center gap-2.5 group">
                <div class="w-12 h-12 bg-teal-700 flex items-center justify-center text-white font-bold rounded-none">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="text-2xl font-black text-slate-900 tracking-tight">
                    Sote<span class="text-teal-600">Club</span>
                    <span class="text-[10px] uppercase px-2 py-0.5 bg-teal-50 text-teal-800 font-bold tracking-wider ml-1.5 border border-teal-200 rounded-none">
                        v2.0
                    </span>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-1 font-medium">Gestión Integral de Clubes Deportivos, Socios e Instalaciones</p>
        </div>

        <!-- Auth Card -->
        <div class="w-full sm:max-w-md bg-white shadow-xs border border-slate-300 rounded-none p-6 sm:p-8">
            <div class="mb-5 text-center">
                <h2 class="text-xl font-black text-slate-900 tracking-tight">Iniciar Sesión</h2>
                <p class="text-xs text-slate-500 mt-0.5 font-normal">Ingresa tus credenciales para ingresar a la plataforma</p>
            </div>

            @if(session('error'))
                <div class="mb-4 p-3 rounded-none bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Correo Electrónico -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Correo Electrónico *</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@soteclub.com') }}" required autofocus autocomplete="username" class="w-full text-sm px-3.5 py-2.5 rounded-none border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600 transition" />
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Contraseña *</label>
                    </div>
                    <input id="password" type="password" name="password" value="password" required autocomplete="current-password" class="w-full text-sm px-3.5 py-2.5 rounded-none border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600 transition" />
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Recordarme -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" checked class="w-4 h-4 rounded-none border-slate-300 text-teal-600 focus:ring-teal-500">
                        <span class="font-normal text-slate-600">Recordar mi sesión</span>
                    </label>
                </div>

                <!-- Cloudflare Turnstile Widget -->
                @if(config('services.turnstile.site_key'))
                    <div class="pt-2 flex flex-col items-center justify-center">
                        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light"></div>
                        @error('cf-turnstile-response')
                            <p class="text-xs text-rose-600 font-bold mt-1 text-center">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3 px-5 bg-teal-600 hover:bg-teal-700 text-white font-black text-xs uppercase tracking-wider rounded-none shadow-xs transition-all duration-150 active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer border border-teal-500">
                        <span>Ingresar a SoteClub</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </form>

            <!-- Acceso Rápido Demo -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2.5 text-center">Acceso Rápido por Rol (Demostración)</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button type="button" @click="fillDemo('admin@soteclub.com', 'password')" class="p-2 bg-slate-50 hover:bg-teal-50 hover:border-teal-300 border border-slate-200 rounded-none text-left transition text-slate-700 cursor-pointer">
                        <span class="font-bold text-slate-900 block text-[11px]">👑 Administrador</span>
                        <span class="text-[10px] text-slate-500">Gestión global</span>
                    </button>
                    <button type="button" @click="fillDemo('caja@soteclub.com', 'password')" class="p-2 bg-slate-50 hover:bg-teal-50 hover:border-teal-300 border border-slate-200 rounded-none text-left transition text-slate-700 cursor-pointer">
                        <span class="font-bold text-slate-900 block text-[11px]">💵 Caja / Cobros</span>
                        <span class="text-[10px] text-slate-500">Cobro de cuotas</span>
                    </button>
                    <button type="button" @click="fillDemo('porteria@soteclub.com', 'password')" class="p-2 bg-slate-50 hover:bg-teal-50 hover:border-teal-300 border border-slate-200 rounded-none text-left transition text-slate-700 cursor-pointer">
                        <span class="font-bold text-slate-900 block text-[11px]">🛡️ Portería</span>
                        <span class="text-[10px] text-slate-500">Molinete & QR</span>
                    </button>
                    <button type="button" @click="fillDemo('socio@soteclub.com', 'password')" class="p-2 bg-slate-50 hover:bg-teal-50 hover:border-teal-300 border border-slate-200 rounded-none text-left transition text-slate-700 cursor-pointer">
                        <span class="font-bold text-slate-900 block text-[11px]">👤 Portal Socio</span>
                        <span class="text-[10px] text-slate-500">Carnet y reservas</span>
                    </button>
                </div>
            </div>
        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-6 text-center max-w-md px-4">
            <span class="text-[11px] text-slate-400 font-normal leading-relaxed">
                SoteClub&reg; &bull; Arquitectura TALL Stack + PostgreSQL &bull; Desarrollado por <a href="https://soteweb.com/" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-slate-900 font-medium underline transition-colors">Soteweb</a>
            </span>
        </div>
    </div>
</x-guest-layout>
