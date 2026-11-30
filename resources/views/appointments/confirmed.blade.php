<x-app-layout>
    <x-slot:title>¡Cita Confirmada! — MenteSana</x-slot:title>

    <div class="container-ms py-16">
        <div class="max-w-xl mx-auto card p-8 sm:p-10 text-center shadow-lifted border-2 border-leaf-200">
            <div class="w-20 h-20 rounded-full bg-leaf-100 text-forest mx-auto flex items-center justify-center text-4xl mb-6">
                ✓
            </div>

            <span class="text-xs font-bold uppercase tracking-widest text-leaf mb-2 block">Paso completado</span>
            <h1 class="font-serif text-3xl font-bold text-ink mb-4">¡Tu cita ha sido agendada!</h1>
            <p class="text-muted text-sm leading-relaxed mb-8">
                Has dado un paso importante por tu bienestar. A continuación tienes los detalles de tu sesión con <strong>{{ $appointment->professional->full_name }}</strong>.
            </p>

            <div class="bg-forest-50 p-6 rounded-2xl text-left space-y-3 mb-8 text-sm">
                <div class="flex justify-between py-1 border-b border-forest-100">
                    <span class="text-muted">Fecha y hora:</span>
                    <span class="font-semibold text-ink">{{ $appointment->slot_start->translatedFormat('l, d \d\e F \d\e Y - H:i') }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-forest-100">
                    <span class="text-muted">Modalidad:</span>
                    <span class="font-semibold text-ink">
                        {{ $appointment->modality === 'virtual' ? '📹 Videollamada online' : '📍 Presencial en Potosí' }}
                    </span>
                </div>
                <div class="flex justify-between py-1 border-b border-forest-100">
                    <span class="text-muted">Paciente:</span>
                    <span class="font-semibold text-ink">{{ $appointment->anonymous_alias ? $appointment->anonymous_alias . ' (Modo anónimo)' : $appointment->patient->name }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-muted">Precio de consulta:</span>
                    <span class="font-bold text-forest">Bs {{ $appointment->professional->price_from }}</span>
                </div>
            </div>

            @if($appointment->room_link)
                <div class="p-4 bg-white border border-leaf-300 rounded-xl mb-6 text-left">
                    <span class="text-xs font-bold text-forest block mb-1">Enlace de tu videollamada (Jitsi Meet):</span>
                    <a href="{{ $appointment->room_link }}" target="_blank" class="text-forest text-sm font-semibold underline break-all hover:text-forest-700">
                        {{ $appointment->room_link }}
                    </a>
                    <p class="text-xs text-muted mt-1">No necesitas instalar nada; solo haz clic a la hora acordada.</p>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('dashboard') }}" class="btn-primary flex-1 justify-center">📅 Ver en Mi Panel de Citas</a>
                @if($appointment->modality === 'virtual')
                    <a href="{{ route('sesion.virtual.entrar', $appointment->id) }}" class="btn-secondary flex-1 justify-center">📹 Entrar a Sala Virtual</a>
                @else
                    <a href="{{ route('home') }}" class="btn-secondary flex-1 justify-center">Volver al inicio</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
