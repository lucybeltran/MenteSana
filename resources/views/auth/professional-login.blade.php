<x-guest-layout>
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-forest-100 text-forest text-2xl mb-2">
            👩‍⚕️
        </div>
        <span class="text-[11px] font-bold uppercase tracking-widest text-forest block">Portal de Especialistas</span>
        <h2 class="font-serif text-2xl font-bold text-ink">Acceso Profesional</h2>
        <p class="text-xs text-muted mt-1">Gestiona tus citas, próximos 5 días, precios por especialidad y notificaciones en vivo</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('profesional.authenticate') }}" x-data="{
        fillProf(userEmail, userPass) {
            $refs.profEmail.value = userEmail;
            $refs.profPass.value = userPass;
        }
    }">
        @csrf

        <div>
            <label for="email" class="input-label">Correo del Especialista</label>
            <input id="email" x-ref="profEmail" class="input" type="email" name="email" value="{{ old('email', 'mf.quispe.demo@mentesana.test') }}" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="mt-4">
            <label for="password" class="input-label">Contraseña</label>
            <input id="password" x-ref="profPass" class="input" type="password" name="password" value="demo_password_123" required />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="mt-6">
            <button type="submit" class="btn-primary w-full justify-center">
                Entrar a Mi Panel Profesional 🌿
            </button>
        </div>

        {{-- Selección rápida para demostración --}}
        <div class="mt-6 p-4 rounded-2xl bg-forest-50/70 border border-forest-100 text-xs space-y-2">
            <span class="font-bold text-forest block">⚡ Elegir cuenta de prueba (1 clic):</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <button type="button" @click="fillProf('mf.quispe.demo@mentesana.test', 'demo_password_123')"
                        class="p-2.5 bg-white border border-forest-200 rounded-xl text-left hover:bg-forest-100">
                    <strong class="text-forest block">👩‍⚕️ Dra. María F. Quispe</strong>
                    <span class="text-[10px] text-muted">Psicóloga PRO · UATF</span>
                </button>
                <button type="button" @click="fillProf('ce.mamani.demo@mentesana.test', 'demo_password_123')"
                        class="p-2.5 bg-white border border-forest-200 rounded-xl text-left hover:bg-forest-100">
                    <strong class="text-forest block">👨‍⚕️ Lic. Carlos E. Mamani</strong>
                    <span class="text-[10px] text-muted">Terapeuta · Apto PRO</span>
                </button>
            </div>
        </div>

        <div class="text-center mt-5 pt-4 border-t border-forest-50 text-xs text-muted">
            ¿Aún no eres parte de la red?
            <a href="{{ route('registro-profesional') }}" class="text-forest font-semibold hover:underline">Postula como especialista verificado →</a>
        </div>
    </form>
</x-guest-layout>
