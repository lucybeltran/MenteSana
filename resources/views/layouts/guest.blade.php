<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MenteSana') }} — Tu bienestar, más cerca de ti</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-ivory text-ink antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center py-8 px-4">
            <div class="text-center">
                <a href="{{ request()->is('admin*') ? route('admin.dashboard') : (request()->is('profesional*') ? route('profesional.panel') : route('home')) }}"
                   class="flex flex-col items-center gap-2 group">
                    <x-application-logo class="w-16 h-16" />
                    <span class="font-serif font-bold text-2xl">
                        <span class="text-ink">Mente</span><span class="text-forest">Sana</span>
                    </span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-7 sm:px-8 py-8 bg-white shadow-lifted rounded-3xl border border-forest-100">
                {{ $slot }}
            </div>

            <div class="mt-6 text-center text-xs text-muted">
                <p>© {{ date('Y') }} MenteSana · Potosí, Bolivia</p>
                @if(!request()->is('admin*') && !request()->is('profesional*'))
                    <a href="{{ route('ayuda-inmediata') }}" class="text-forest hover:underline mt-1 inline-block">¿Necesitas ayuda de emergencia?</a>
                @endif
            </div>
        </div>
        <x-confirm-dialog />
    </body>
</html>
