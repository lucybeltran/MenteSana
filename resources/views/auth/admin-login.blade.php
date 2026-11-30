<x-guest-layout>
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-forest-100 text-forest text-2xl mb-2">
            🛡️
        </div>
        <span class="text-[11px] font-bold uppercase tracking-widest text-forest block">Acceso Privado</span>
        <h2 class="font-serif text-2xl font-bold text-ink">Administrador MenteSana</h2>
        <p class="text-xs text-muted mt-1">Ingresa con tu cuenta administrativa para gestionar todo el sistema</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('admin.authenticate') }}">
        @csrf

        <div>
            <label for="email" class="input-label">Correo de Administrador</label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email', 'admin@mentesana.bo') }}" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="mt-4">
            <label for="password" class="input-label">Clave de Seguridad</label>
            <input id="password" class="input" type="password" name="password" value="admin_secret_2024" required />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="mt-6">
            <button type="submit" class="btn-primary w-full justify-center bg-night hover:bg-forest text-white">
                Entrar al Panel de Administración ⚙️
            </button>
        </div>
    </form>
</x-guest-layout>
