<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h2 class="font-serif text-2xl font-bold text-ink">Iniciar Sesión</h2>
        <p class="text-xs text-muted mt-1">Ingresa como Paciente o como Especialista Verificado</p>
    </div>

    <form method="POST" action="{{ route('login') }}" x-data="{
        fillCredentials(userEmail, userPassword) {
            $refs.emailInput.value = userEmail;
            $refs.passInput.value = userPassword;
        }
    }">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="input-label">Correo electrónico</label>
            <input id="email" x-ref="emailInput" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="tu@correo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <div class="flex justify-between items-center mb-1">
                <label for="password" class="input-label mb-0">Contraseña</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-forest hover:underline" href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
            <input id="password" x-ref="passInput" class="input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-forest-200 text-forest focus:ring-forest" name="remember">
                <span class="ms-2 text-xs text-muted">Recordar mi sesión en este dispositivo</span>
            </label>
        </div>

        <div class="mt-6">
            <button type="submit" class="btn-primary w-full justify-center">
                Ingresar a MenteSana
            </button>
        </div>

        <div class="text-center mt-6 pt-4 border-t border-forest-50 text-xs text-muted">
            ¿No tienes cuenta todavía? 
            <a href="{{ route('register') }}" class="text-forest font-semibold hover:underline">Regístrate como paciente</a>
            o 
            <a href="{{ route('registro-profesional') }}" class="text-forest font-semibold hover:underline">como psicólogo</a>
        </div>

        {{-- Acceso rápido para demostración --}}
        <div class="mt-6 p-4 rounded-2xl bg-forest-50/60 border border-forest-100 text-xs space-y-2.5">
            <span class="font-bold text-forest block">⚡ Acceso Rápido de Demostración (1 clic):</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <button type="button" @click="fillCredentials('mf.quispe.demo@mentesana.test', 'demo_password_123')" 
                        class="px-3 py-2 bg-white border border-forest-200 rounded-xl text-left hover:bg-forest-100 transition-colors">
                    <strong class="text-forest block">👩‍⚕️ Dra. María F. Quispe</strong>
                    <span class="text-[10px] text-muted">Psicóloga PRO · Citas hoy + Historial</span>
                </button>
                <button type="button" @click="fillCredentials('ce.mamani.demo@mentesana.test', 'demo_password_123')" 
                        class="px-3 py-2 bg-white border border-forest-200 rounded-xl text-left hover:bg-forest-100 transition-colors">
                    <strong class="text-forest block">👨‍⚕️ Lic. Carlos E. Mamani</strong>
                    <span class="text-[10px] text-muted">Terapeuta · Apto para Check PRO</span>
                </button>
                <button type="button" @click="fillCredentials('mateo.c@gmail.test', 'password123')" 
                        class="px-3 py-2 bg-white border border-forest-200 rounded-xl text-left hover:bg-forest-100 transition-colors">
                    <strong class="text-ink block">🧑 Mateo Callisaya</strong>
                    <span class="text-[10px] text-muted">Paciente · Citas próximas + Historial</span>
                </button>
                <button type="button" @click="fillCredentials('ana.demo@mentesana.test', 'demo_password_123')" 
                        class="px-3 py-2 bg-white border border-forest-200 rounded-xl text-left hover:bg-forest-100 transition-colors">
                    <strong class="text-ink block">👩 Ana Sofía Morales</strong>
                    <span class="text-[10px] text-muted">Paciente · Virtual/Presencial + Historial</span>
                </button>
            </div>
        </div>
    </form>
</x-guest-layout>
