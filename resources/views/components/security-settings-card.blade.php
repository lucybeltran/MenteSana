@props(['user', 'guard' => 'web'])

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6"
     x-data="{
         newPass: '',
         confirmPass: '',
         showPass: false,
         hasMinLen()   { return this.newPass.length >= 8; },
         hasUpper()    { return /[A-ZÁÉÍÓÚÑ]/.test(this.newPass); },
         hasLower()    { return /[a-záéíóúñ]/.test(this.newPass); },
         hasNumber()   { return /[0-9]/.test(this.newPass); },
         hasSymbol()   { return /[^A-Za-z0-9]/.test(this.newPass); },
         matches()     { return this.newPass.length > 0 && this.newPass === this.confirmPass; },
         score() {
             return [this.hasMinLen(), this.hasUpper(), this.hasLower(), this.hasNumber(), this.hasSymbol()].filter(Boolean).length;
         },
         isAllValid() {
             return this.score() === 5 && this.matches();
         }
     }">

    {{-- 1. Actualizar Correo Electrónico y Datos de Cuenta --}}
    <div class="card p-6 sm:p-8 space-y-5 border-2 border-forest-100">
        <div class="pb-4 border-b border-forest-50">
            <span class="text-xs font-bold uppercase tracking-wider text-leaf">Datos de Acceso</span>
            <h2 class="font-serif text-xl font-bold text-ink mt-0.5">Cambiar Correo o Nombre</h2>
            <p class="text-xs text-muted mt-1">
                Actualiza tu correo de inicio de sesión de forma protegida. Se requiere confirmar tu contraseña actual.
            </p>
        </div>

        <form action="{{ route('seguridad.correo.actualizar') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_guard" value="{{ $guard }}">

            <div>
                <label class="input-label">Nombre completo / visible</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input">
                <x-input-error :messages="($errors ?? null)?->get('name')" class="mt-1" />
            </div>

            <div>
                <label class="input-label">Correo electrónico de acceso</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input font-semibold text-forest-800">
                <x-input-error :messages="($errors ?? null)?->get('email')" class="mt-1" />
            </div>

            <div>
                <label class="input-label">Teléfono de contacto (opcional)</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Ej. 72418930" class="input">
            </div>

            <div class="p-3.5 bg-forest-50/70 rounded-xl border border-forest-100">
                <label class="input-label text-xs">🔒 Confirma tu contraseña actual para autorizar el cambio</label>
                <input type="password" name="current_password" required placeholder="Ingresa tu contraseña actual" class="input bg-white mt-1 text-sm">
                <x-input-error :messages="($errors ?? null)?->get('current_password')" class="mt-1" />
            </div>

            <button type="submit" class="btn-primary w-full justify-center">
                💾 Guardar nuevo correo y datos
            </button>
        </form>
    </div>

    {{-- 2. Actualizar Contraseña con Medidor de Alta Seguridad --}}
    <div class="card p-6 sm:p-8 space-y-5 border-2 border-forest-100">
        <div class="flex items-start justify-between gap-3 pb-4 border-b border-forest-50">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-leaf">Protección Cifrada</span>
                <h2 class="font-serif text-xl font-bold text-ink mt-0.5">Cambiar Contraseña Segura</h2>
                <p class="text-xs text-muted mt-1">
                    Por tu seguridad, el sistema exige una clave robusta que cumpla los 5 criterios de protección.
                </p>
            </div>
            <button type="button" @click="showPass = !showPass"
                    class="px-2.5 py-1.5 rounded-xl bg-forest-50 text-forest text-xs font-semibold hover:bg-forest-100 whitespace-nowrap">
                <span x-text="showPass ? '🙈 Ocultar' : '👁️ Mostrar'"></span>
            </button>
        </div>

        <form action="{{ route('seguridad.password.actualizar') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_guard" value="{{ $guard }}">

            <div>
                <label class="input-label">Contraseña actual</label>
                <input :type="showPass ? 'text' : 'password'" name="current_password_for_pass" required placeholder="••••••••" class="input">
                <x-input-error :messages="($errors ?? null)?->get('current_password_for_pass')" class="mt-1" />
            </div>

            <div>
                <label class="input-label">Nueva contraseña segura</label>
                <input :type="showPass ? 'text' : 'password'"
                       name="password"
                       x-model="newPass"
                       required
                       placeholder="Ej. MenteSana#2026"
                       class="input">
                <x-input-error :messages="($errors ?? null)?->get('password')" class="mt-1" />

                {{-- Barra visual de fortaleza --}}
                <div class="mt-2.5 space-y-1.5">
                    <div class="flex items-center justify-between text-[11px] font-bold">
                        <span class="text-muted">Nivel de seguridad:</span>
                        <span :class="score() <= 2 ? 'text-red-600' : (score() <= 4 ? 'text-amber-600' : 'text-forest')"
                              x-text="newPass.length === 0 ? 'Sin ingresar' : (score() <= 2 ? 'Débil (insegura)' : (score() <= 4 ? 'Media (falta requisito)' : '✓ Alta Seguridad'))"></span>
                    </div>
                    <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full transition-all duration-300"
                              :class="score() <= 2 ? 'bg-red-500' : (score() <= 4 ? 'bg-amber-400' : 'bg-forest')"
                              :style="'width: ' + (score() * 20) + '%'"></div>
                    </div>
                </div>
            </div>

            <div>
                <label class="input-label">Confirmar nueva contraseña</label>
                <input :type="showPass ? 'text' : 'password'"
                       name="password_confirmation"
                       x-model="confirmPass"
                       required
                       placeholder="Repite la nueva contraseña"
                       class="input">
            </div>

            {{-- Lista de requisitos verificados en vivo --}}
            <div class="p-3.5 rounded-2xl bg-ivory border border-forest-100 grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-[11px]">
                <span :class="hasMinLen() ? 'text-forest font-bold' : 'text-muted'">
                    <span x-text="hasMinLen() ? '✓' : '○'"></span> Mínimo 8 caracteres
                </span>
                <span :class="hasUpper() ? 'text-forest font-bold' : 'text-muted'">
                    <span x-text="hasUpper() ? '✓' : '○'"></span> Una letra mayúscula (A-Z)
                </span>
                <span :class="hasLower() ? 'text-forest font-bold' : 'text-muted'">
                    <span x-text="hasLower() ? '✓' : '○'"></span> Una letra minúscula (a-z)
                </span>
                <span :class="hasNumber() ? 'text-forest font-bold' : 'text-muted'">
                    <span x-text="hasNumber() ? '✓' : '○'"></span> Al menos un número (0-9)
                </span>
                <span :class="hasSymbol() ? 'text-forest font-bold' : 'text-muted'">
                    <span x-text="hasSymbol() ? '✓' : '○'"></span> Un símbolo (@, #, $, !, *)
                </span>
                <span :class="matches() ? 'text-forest font-bold' : 'text-muted'">
                    <span x-text="matches() ? '✓' : '○'"></span> Las contraseñas coinciden
                </span>
            </div>

            <button type="submit"
                    :disabled="!isAllValid()"
                    :class="!isAllValid() ? 'opacity-50 cursor-not-allowed' : ''"
                    class="btn-primary w-full justify-center">
                🛡️ Actualizar a contraseña segura
            </button>
        </form>
    </div>
</div>
