<x-app-layout>
    <x-slot:title>Sala de Videoconsulta Segura — MenteSana</x-slot:title>

    <div class="bg-night text-white min-h-screen py-8"
         x-data="{
             seconds: {{ (int) $elapsedSeconds }},
             isCompleted: {{ $appointment->status === 'completed' ? 'true' : 'false' }},
             rating: 5,
             hoverRating: 5,
             formattedTime() {
                 const mins = Math.floor(this.seconds / 60);
                 const secs = this.seconds % 60;
                 return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
             },
             progressPercent() {
                 return Math.min(100, Math.round((this.seconds / (45 * 60)) * 100));
             },
             sendHeartbeat(simulate = false) {
                 fetch('{{ route('sesion.virtual.heartbeat', $appointment->id) }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                         'Accept': 'application/json'
                     },
                     body: JSON.stringify({
                         elapsed_seconds: this.seconds,
                         simulate_threshold: simulate
                     })
                 })
                 .then(r => r.json())
                 .then(data => {
                     if (simulate) {
                         this.seconds = Math.max(this.seconds, 45 * 60);
                     }
                     if (data.status === 'completed') {
                         this.isCompleted = true;
                     }
                 })
                 .catch(() => {});
             },
             completeEarlyWithEntry() {
                 fetch('{{ route('sesion.virtual.finalizar-ingreso', $appointment->id) }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                         'Accept': 'application/json'
                     },
                     body: JSON.stringify({})
                 })
                 .then(r => r.json())
                 .then(data => {
                     if (data.status === 'completed') {
                         this.isCompleted = true;
                     }
                 })
                 .catch(() => {});
             },
             init() {
                 setInterval(() => {
                     this.seconds++;
                     if (this.seconds % 15 === 0) {
                         this.sendHeartbeat(false);
                     }
                 }, 1000);
             }
         }">

        <div class="container-ms space-y-6">
            {{-- Barra superior de estado y cronómetro de 45 minutos --}}
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-forest flex items-center justify-center text-2xl">
                        📹
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold uppercase tracking-wider text-leaf">Sala Cifrada · Ingreso Registrado</span>
                            <template x-if="isCompleted">
                                <span class="text-xs bg-leaf text-night font-bold px-2.5 py-0.5 rounded-full">✓ Sesión Completada</span>
                            </template>
                            <template x-if="!isCompleted">
                                <span class="text-xs bg-amber-400/20 text-amber-300 border border-amber-400/30 font-semibold px-2.5 py-0.5 rounded-full">● Conexión activa</span>
                            </template>
                        </div>
                        <h1 class="font-serif text-xl sm:text-2xl font-bold text-white mt-0.5">
                            {{ $appointment->professional->full_name }}
                            <span class="text-white/50 font-sans text-sm font-normal">
                                con {{ $appointment->anonymous_alias ? $appointment->anonymous_alias . ' (Anónimo)' : $appointment->patient->name }}
                            </span>
                        </h1>
                        <p class="text-[11px] text-white/60 mt-0.5">
                            🔗 Enlace adjunto: <a href="{{ $appointment->room_link }}" target="_blank" class="text-leaf underline">{{ $appointment->room_link }}</a>
                        </p>
                    </div>
                </div>

                {{-- Cronómetro de validación a los 45 minutos + respaldo tras ingreso --}}
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="bg-night/80 border border-white/15 rounded-xl px-4 py-2.5 min-w-[225px]">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="text-white/70">⏱️ Tiempo en sesión:</span>
                            <span class="font-mono font-bold text-base text-leaf" x-text="formattedTime()"></span>
                        </div>
                        <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full bg-leaf transition-all duration-500" :style="'width:' + progressPercent() + '%'"></div>
                        </div>
                        <span class="text-[10px] text-white/60 block mt-1" x-show="!isCompleted">
                            Completado automático al pasar <strong>45 min</strong>.
                        </span>
                        <span class="text-[10px] text-leaf font-semibold block mt-1" x-show="isCompleted" x-cloak>
                            ✓ Sesión validada y guardada en ambos historiales
                        </span>
                    </div>

                    {{-- Si hubo corte o concluyeron antes de los 45 min habiendo entrado a la sala --}}
                    <button type="button"
                            x-show="!isCompleted"
                            @click="completeEarlyWithEntry()"
                            class="px-3 py-2 rounded-xl bg-leaf text-night font-bold text-xs hover:bg-leaf-300 transition-colors shadow-sm"
                            title="Si ya entraron a la sesión pero concluyó antes de los 45 min o hubo corte de red, márcala como realizada">
                        ✓ Concluir sesión (ingreso registrado)
                    </button>

                    {{-- Botón rápido para demostración académica de los 45 min --}}
                    <button type="button"
                            x-show="!isCompleted"
                            @click="sendHeartbeat(true)"
                            class="px-3 py-2 rounded-xl bg-amber-400 text-night font-bold text-xs hover:bg-amber-300 transition-colors shadow-sm"
                            title="Adelanta el cronómetro a 45 minutos para demostrar el completado automático">
                        ⏩ Simular +45 min
                    </button>

                    <a href="{{ $returnUrl ?? route('dashboard') }}" class="btn-secondary btn-sm bg-white/10 border-white/20 text-white hover:bg-white/20">
                        Volver a Mi Panel
                    </a>
                </div>
            </div>

            {{-- Aviso cuando se completa + Formulario inmediato de calificación --}}
            <div x-show="isCompleted" x-cloak class="bg-white text-ink rounded-2xl p-6 sm:p-8 shadow-lifted border-2 border-leaf space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-forest-100">
                    <div class="flex items-center gap-3">
                        <span class="w-12 h-12 rounded-full bg-leaf-100 text-forest flex items-center justify-center text-2xl font-bold">✓</span>
                        <div>
                            <h2 class="font-serif text-xl font-bold text-ink">¡Sesión Virtual Completada!</h2>
                            <p class="text-xs text-muted">
                                La consulta quedó registrada como <strong>Cumplida</strong> tanto para el especialista como para el paciente.
                            </p>
                        </div>
                    </div>
                    <a href="{{ $returnUrl ?? route('dashboard') }}" class="btn-secondary btn-sm whitespace-nowrap">Ver en mi Historial →</a>
                </div>

                @if($isPatient && !$appointment->review)
                    <form action="{{ route('profesionales.resenas.store', $appointment->professional->id) }}" method="POST" class="space-y-4 bg-forest-50/50 p-5 rounded-2xl border border-forest-100">
                        @csrf
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-forest">Tu opinión genera confianza</span>
                            <h3 class="font-serif text-lg font-bold text-ink mt-0.5">¿Cómo fue tu sesión con {{ $appointment->professional->full_name }}?</h3>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="flex items-center gap-1 text-2xl cursor-pointer select-none" @mouseleave="hoverRating = rating">
                                <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                                    <span @click="rating = star"
                                          @mouseenter="hoverRating = star"
                                          :class="star <= hoverRating ? 'text-gold' : 'text-gray-300'"
                                          class="transition-transform hover:scale-110">★</span>
                                </template>
                            </div>
                            <span class="text-xs font-semibold text-muted" x-text="hoverRating + ' de 5 estrellas'"></span>
                            <input type="hidden" name="rating" :value="rating">
                        </div>

                        <div>
                            <textarea name="comment" rows="3" required minlength="10"
                                      placeholder="Escribe tu recomendación o comentario sobre la atención recibida..."
                                      class="input text-sm bg-white"></textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="btn-primary btn-sm">⭐ Publicar mi calificación y comentario</button>
                        </div>
                    </form>
                @elseif($appointment->review)
                    <div class="p-4 bg-leaf-50 border border-leaf-200 rounded-xl text-xs text-forest-800 font-semibold">
                        ⭐ Ya dejaste tu calificación para esta sesión. ¡Muchas gracias por compartir tu experiencia!
                    </div>
                @endif
            </div>

            {{-- Visor de Videollamada Jitsi Meet Integrado --}}
            <div class="rounded-3xl overflow-hidden border-2 border-white/15 bg-black shadow-lifted relative" style="height: 560px;">
                <iframe src="https://meet.jit.si/{{ $roomName }}#config.prejoinPageEnabled=false&config.disableDeepLinking=true"
                        allow="camera; microphone; fullscreen; display-capture; autoplay"
                        class="w-full h-full border-0"
                        title="Videoconsulta Segura MenteSana"></iframe>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/60">
                <span>🔒 Cumplimiento Ley 164: MenteSana no almacena audio, video ni notas clínicas de esta videollamada.</span>
                <a href="{{ $appointment->room_link }}" target="_blank" class="text-leaf underline hover:text-white">
                    Abrir enlace directo Jitsi en pestaña externa ↗
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
