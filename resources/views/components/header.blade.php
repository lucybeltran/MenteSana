@php
    $activeGuard = \App\Support\RoleAuth::detectGuard();
    $headerUser  = \App\Support\RoleAuth::user($activeGuard);
    $panelHref   = match($activeGuard) {
        'admin'        => route('admin.dashboard'),
        'professional' => route('profesional.panel'),
        default        => route('dashboard'),
    };
@endphp
<nav class="bg-ivory/95 backdrop-blur-sm border-b border-forest-100 sticky top-0 z-40"
     x-data="{ open: false }"
     role="navigation"
     aria-label="Navegación principal">
    <div class="container-ms">
        <div class="flex items-center justify-between h-16">

            {{-- ─── Logo Oficial ────────────────────────────────────────── --}}
            <a href="{{ $activeGuard === 'admin' ? route('admin.dashboard') : ($activeGuard === 'professional' ? route('profesional.panel') : route('home')) }}"
               class="flex items-center gap-2.5 group flex-shrink-0" aria-label="MenteSana">
                <x-logo class="h-9 w-9" />
                <span class="font-serif font-bold text-xl leading-none">
                    <span class="text-ink">Mente</span><span class="text-forest">Sana</span>
                </span>
            </a>

            {{-- ─── Nav desktop (solo en portal público / usuario) ──────── --}}
            @if($activeGuard === 'web')
            <div class="hidden lg:flex items-center gap-6 text-sm font-medium whitespace-nowrap">
                <a href="{{ route('home') }}"
                   class="text-muted hover:text-forest transition-colors {{ request()->routeIs('home') ? 'text-forest font-semibold' : '' }}">
                    Inicio
                </a>
                <a href="{{ route('buscar') }}"
                   class="text-muted hover:text-forest transition-colors {{ request()->routeIs('buscar') ? 'text-forest font-semibold' : '' }}">
                    Buscar especialista
                </a>
                <a href="{{ route('como-funciona') }}"
                   class="text-muted hover:text-forest transition-colors {{ request()->routeIs('como-funciona') ? 'text-forest font-semibold' : '' }}">
                    Cómo funciona
                </a>
                <a href="{{ route('blog.index') }}"
                   class="text-muted hover:text-forest transition-colors {{ request()->routeIs('blog.*') ? 'text-forest font-semibold' : '' }}">
                    Recursos
                </a>
            </div>
            @endif

            {{-- ─── CTA + Campana en Tiempo Real + Auth desktop ─────────── --}}
            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                @if($headerUser)
                    {{-- Ícono de Notificaciones en Tiempo Real para CADA ROL --}}
                    <x-notification-bell :guard="$activeGuard" />

                    <div class="flex items-center gap-3 bg-white px-3 py-1.5 rounded-2xl border border-forest-100 shadow-sm">
                        <div class="text-left text-xs">
                            <span class="font-bold text-ink block leading-tight">{{ Str::limit($headerUser->name, 18) }}</span>
                            @if($activeGuard === 'admin' || $headerUser->hasRole('admin'))
                                <span class="text-[10px] text-amber-700 font-bold bg-amber-50 px-1.5 py-0.2 rounded">⚙️ Administrador</span>
                            @elseif($activeGuard === 'professional' || $headerUser->professional)
                                <span class="text-[10px] text-forest font-bold bg-forest-50 px-1.5 py-0.2 rounded">👩‍⚕️ Especialista</span>
                            @else
                                <span class="text-[10px] text-muted font-bold bg-gray-50 px-1.5 py-0.2 rounded">🧑 Paciente</span>
                            @endif
                        </div>

                        <a href="{{ $panelHref }}" class="btn-primary btn-sm py-1.5 px-3 text-xs">
                            Mi Panel
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <input type="hidden" name="_guard" value="{{ $activeGuard }}">
                            <button type="submit" class="text-xs text-red-600 hover:text-red-800 p-1 font-semibold" title="Cerrar sesión de esta pestaña">
                                Salir
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost btn-sm font-semibold">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary btn-sm shadow-sm">
                        Registrarse gratis
                    </a>
                @endif
            </div>

            {{-- ─── Mobile: Campana + Hamburger ─────────────────────────── --}}
            <div class="lg:hidden flex items-center gap-2">
                @if($headerUser)
                    <x-notification-bell :guard="$activeGuard" />
                @endif
                <button @click="open = !open"
                        class="p-2 rounded-lg text-muted hover:text-forest hover:bg-forest-50 transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-menu"
                        aria-label="Abrir menú">
                    <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ─── Menú mobile ──────────────────────────────────────────────────── --}}
    <div id="mobile-menu"
         x-show="open"
         x-transition
         class="lg:hidden border-t border-forest-100 bg-ivory pb-5"
         x-cloak>
        <div class="container-ms flex flex-col gap-1 pt-3">
            <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-xl text-sm font-medium text-ink hover:bg-forest-50">
                🏠 Inicio
            </a>
            <a href="{{ route('buscar') }}" class="px-3 py-2.5 rounded-xl text-sm font-medium text-ink hover:bg-forest-50 flex items-center gap-2">
                🔍 Buscar especialista
            </a>
            <a href="{{ route('como-funciona') }}" class="px-3 py-2.5 rounded-xl text-sm font-medium text-ink hover:bg-forest-50">
                Cómo funciona
            </a>
            <a href="{{ route('blog.index') }}" class="px-3 py-2.5 rounded-xl text-sm font-medium text-ink hover:bg-forest-50">
                Recursos de bienestar
            </a>
            <div class="divider-leaf my-2"></div>
            @if($headerUser)
                <div class="px-3 py-2 bg-white rounded-xl border border-forest-100 mb-2">
                    <p class="text-xs font-bold text-ink">{{ $headerUser->name }}</p>
                    <p class="text-[11px] text-muted">{{ $headerUser->email }}</p>
                </div>
                <a href="{{ $panelHref }}" class="btn-primary w-full justify-center mb-2">
                    Ir a Mi Panel
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <input type="hidden" name="_guard" value="{{ $activeGuard }}">
                    <button type="submit" class="btn-secondary w-full justify-center text-red-600">
                        Cerrar sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-secondary w-full justify-center mb-2">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="btn-primary w-full justify-center">Crear cuenta gratis</a>
            @endif
        </div>
    </div>
</nav>
