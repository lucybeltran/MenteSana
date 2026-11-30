<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'MenteSana — Tu bienestar, más cerca de ti' }}</title>
    <meta name="description" content="{{ $description ?? 'Encuentra al psicólogo adecuado para ti en Potosí en minutos. Profesionales verificados, precios claros y total confidencialidad.' }}">

    {{-- Open Graph --}}
    <meta property="og:title"       content="{{ $title ?? 'MenteSana — Tu bienestar, más cerca de ti' }}">
    <meta property="og:description" content="{{ $description ?? 'Conectamos a personas de Potosí con psicólogos calificados de forma rápida, accesible y confidencial.' }}">
    <meta property="og:type"        content="website">
    <meta property="og:locale"      content="es_BO">
    <meta property="og:site_name"   content="MenteSana">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-ivory text-ink antialiased" x-data="{ mobileMenuOpen: false }">

    {{-- ─── Skip to content (accesibilidad) ─────────────────────────── --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50
              btn-primary text-sm">
        Ir al contenido principal
    </a>

    {{-- ─── Banner de crisis (solo en el portal público/paciente) ─────── --}}
    @if(!request()->is('admin*') && !request()->is('profesional*'))
        <x-crisis-banner />
    @endif

    {{-- ─── Header / Navegación ───────────────────────────────────────── --}}
    <x-header />

    {{-- ─── Contenido principal ───────────────────────────────────────── --}}
    <main id="main-content" class="min-h-screen">
        @if (session('success'))
            <x-toast type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-toast type="error" :message="session('error')" />
        @endif

        {{ $slot }}
    </main>

    {{-- ─── Footer ─────────────────────────────────────────────────────── --}}
    <x-footer />

    <x-confirm-dialog />
    @stack('scripts')
</body>
</html>
