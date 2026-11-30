<x-guest-layout>
    <div x-data="{ role: 'patient' }" class="w-full">

        <div class="text-center mb-6">
            <h2 class="font-serif text-2xl font-bold text-ink">Crea tu cuenta en MenteSana</h2>
            <p class="text-xs text-muted mt-1">Tu bienestar emocional, con respaldo profesional y total confidencialidad</p>
        </div>

        {{-- Selector Visual de Tipo de Cuenta --}}
        <div class="grid grid-cols-2 gap-3 mb-6">
            <button type="button" @click="role = 'patient'" 
                    :class="role === 'patient' 
                        ? 'border-2 border-forest bg-forest-50/70 text-forest shadow-sm' 
                        : 'border border-forest-100 bg-white text-muted hover:border-forest-200'"
                    class="p-4 rounded-2xl text-center transition-all">
                <span class="text-2xl block mb-1">🧑</span>
                <strong class="text-xs sm:text-sm block text-ink">Soy Paciente</strong>
                <span class="text-[11px] text-muted block mt-0.5">Busco orientación</span>
            </button>

            <button type="button" @click="role = 'professional'" 
                    :class="role === 'professional' 
                        ? 'border-2 border-forest bg-forest-50/70 text-forest shadow-sm' 
                        : 'border border-forest-100 bg-white text-muted hover:border-forest-200'"
                    class="p-4 rounded-2xl text-center transition-all">
                <span class="text-2xl block mb-1">👩‍⚕️</span>
                <strong class="text-xs sm:text-sm block text-ink">Soy Psicólogo/a</strong>
                <span class="text-[11px] text-muted block mt-0.5">Ofrezco mis servicios</span>
            </button>
        </div>

        {{-- ══ Opción 1: Formulario Rápido de Paciente ══ --}}
        <div x-show="role === 'patient'" class="space-y-4">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name / Alias -->
                <div>
                    <label for="name" class="input-label">Nombre o Alias preferido</label>
                    <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Ej. Ana o Seudónimo" />
                    <span class="text-[11px] text-muted mt-1 block">Puedes usar tu nombre real o un alias para mayor privacidad.</span>
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- Email -->
                <div class="mt-4">
                    <label for="email" class="input-label">Correo electrónico</label>
                    <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required placeholder="tu@correo.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <label for="password" class="input-label">Contraseña</label>
                    <input id="password" class="input" type="password" name="password" required placeholder="Mínimo 8 caracteres" autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Password Confirmation -->
                <div class="mt-4">
                    <label for="password_confirmation" class="input-label">Confirmar contraseña</label>
                    <input id="password_confirmation" class="input" type="password" name="password_confirmation" required placeholder="Repite tu contraseña" autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <div class="mt-6">
                    <button type="submit" class="btn-primary w-full justify-center">
                        Crear mi cuenta de Paciente 🌿
                    </button>
                </div>
            </form>
        </div>

        {{-- ══ Opción 2: Tarjeta Directa de Registro Profesional ══ --}}
        <div x-show="role === 'professional'" x-cloak class="p-6 bg-forest-50/60 rounded-2xl border border-forest-100 text-center space-y-4">
            <span class="text-3xl block">🏛️</span>
            <h3 class="font-serif font-bold text-ink text-base">Únete a la red verificada de Potosí</h3>
            <p class="text-xs text-muted leading-relaxed">
                Para garantizar la seguridad de los pacientes, el registro de profesionales requiere ingresar matrícula profesional, universidad y documentos de acreditación legal.
            </p>
            <a href="{{ route('registro-profesional') }}" class="btn-primary w-full justify-center text-sm shadow-md">
                Continuar al registro de especialista (4 pasos) →
            </a>
        </div>

        {{-- Pie común --}}
        <div class="text-center mt-6 pt-4 border-t border-forest-50 text-xs text-muted">
            ¿Ya tienes una cuenta registrada? 
            <a href="{{ route('login') }}" class="text-forest font-semibold hover:underline">Inicia sesión aquí</a>
        </div>

    </div>
</x-guest-layout>
