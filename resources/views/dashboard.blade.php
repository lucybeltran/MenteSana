<x-app-layout>
    <x-slot:title>Mi Panel — MenteSana</x-slot:title>

    @php
        $currentUser  = $panelUser ?? \App\Support\RoleAuth::user();
        $currentGuard = $activeGuard ?? ($currentUser?->professional ? 'professional' : 'web');
    @endphp

    <div class="container-ms py-10" x-data="{
        tab: '{{ session('active_tab', 'citas') }}',
        copied: false,
        copyLink(url) {
            navigator.clipboard.writeText(url).then(() => {
                this.copied = true;
                setTimeout(() => this.copied = false, 3000);
            });
        }
    }">

        {{-- ═══════════════════════════════════════════════
             ENCABEZADO DEL USUARIO
        ═══════════════════════════════════════════════ --}}
        <div class="card p-6 sm:p-8 mb-8 bg-gradient-to-r from-forest-50 via-ivory to-white border border-forest-100 shadow-soft">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    @if($currentUser->professional && $currentUser->professional->avatar_url)
                        <div class="relative flex-shrink-0">
                            <img src="{{ $currentUser->professional->avatar_url }}"
                                 alt="Foto de {{ $currentUser->name }}"
                                 class="w-16 h-16 min-w-[4rem] rounded-2xl object-cover shadow-sm ring-2 ring-forest-200">
                            <button type="button" @click="tab = 'perfil'"
                                    class="absolute -bottom-1.5 -right-1.5 w-6 h-6 rounded-full bg-forest text-white text-xs flex items-center justify-center shadow"
                                    title="Cambiar foto de perfil">📷</button>
                        </div>
                    @else
                        <div class="w-16 h-16 flex-shrink-0 rounded-2xl bg-forest text-white flex items-center justify-center font-serif text-2xl font-bold shadow-sm relative">
                            {{ mb_substr($currentUser->name, 0, 1) }}
                            @if($currentUser->professional)
                                <button type="button" @click="tab = 'perfil'"
                                        class="absolute -bottom-1.5 -right-1.5 w-6 h-6 rounded-full bg-leaf text-night text-xs flex items-center justify-center shadow"
                                        title="Subir foto de perfil">📷</button>
                            @endif
                        </div>
                    @endif
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-ink">{{ $currentUser->name }}</h1>
                            @if($currentUser->hasRole('admin'))
                                <span class="text-xs bg-amber-100 text-amber-800 font-bold px-2.5 py-0.5 rounded-full">Administrador</span>
                            @elseif($currentUser->professional)
                                @if($currentUser->professional->is_featured)
                                    <x-badge-featured />
                                @elseif($currentUser->professional->verification_status === 'approved')
                                    <x-badge-verified />
                                @else
                                    <span class="text-xs bg-gold/30 text-ink font-bold px-2.5 py-0.5 rounded-full">⏳ En Verificación</span>
                                @endif
                            @else
                                <span class="text-xs bg-forest-100 text-forest-800 font-bold px-2.5 py-0.5 rounded-full">🧑 Paciente</span>
                            @endif
                        </div>
                        <p class="text-xs text-muted mt-1">{{ $currentUser->email }} · {{ $currentUser->phone ?? 'Sin teléfono registrado' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <button type="button" @click="tab = 'seguridad'" class="btn-secondary btn-sm">
                        🔐 Cambiar correo / contraseña
                    </button>
                    @if($currentUser->professional)
                        <a href="{{ route('profesionales.show', $currentUser->professional->slug) }}" target="_blank" class="btn-secondary btn-sm">
                            👁️ Ver mi perfil público
                        </a>
                    @else
                        <a href="{{ route('buscar') }}" class="btn-primary btn-sm">🔍 Buscar especialista</a>
                    @endif
                </div>
            </div>
        </div>

        @if(session('schedule_saved'))
            <div class="mb-6 p-4 bg-leaf-50 border border-leaf-200 text-forest-800 rounded-2xl flex items-center gap-3">
                <span class="text-xl">✅</span>
                <p class="text-sm font-medium">{{ session('schedule_saved') }}</p>
            </div>
        @endif

        @if(session('profile_saved'))
            <div class="mb-6 p-4 bg-leaf-50 border border-leaf-200 text-forest-800 rounded-2xl flex items-center gap-3">
                <span class="text-xl">✅</span>
                <p class="text-sm font-medium">{{ session('profile_saved') }}</p>
            </div>
        @endif

        @if(session('appt_updated') || session('appt_deleted'))
            <div class="mb-6 p-4 bg-leaf-50 border border-leaf-200 text-forest-800 rounded-2xl flex items-center gap-3">
                <span class="text-xl">ℹ️</span>
                <p class="text-sm font-medium">{{ session('appt_updated') ?? session('appt_deleted') }}</p>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════
             VISTA PSICÓLOGOS / PROFESIONALES
        ═══════════════════════════════════════════════ --}}
        @if($currentUser->professional)
            @php
                $prof = $currentUser->professional;
                $personalUrl = url('/p/' . $prof->slug);

                // Citas pendientes / confirmadas (próximas) — sin las que el profesional ocultó
                $upcomingAppointments = \App\Models\Appointment::with('patient')
                    ->where('professional_id', $prof->id)
                    ->where('professional_deleted', false)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->orderBy('slot_start')
                    ->get();

                // Historial (completadas / canceladas) — sin las que el profesional ocultó
                $historyAppointments = \App\Models\Appointment::with('patient')
                    ->where('professional_id', $prof->id)
                    ->where('professional_deleted', false)
                    ->whereIn('status', ['completed', 'cancelled'])
                    ->orderByDesc('slot_start')
                    ->get();

                $profReviews = \App\Models\Review::with('patient')
                    ->where('professional_id', $prof->id)
                    ->latest()
                    ->get();

                $schedules   = $prof->schedules;
                $blockedDates = $prof->blockedDates()->where('blocked_date', '>=', now()->toDateString())->get();

                // Días de semana para el gestor de horarios
                $dayNames = \App\Models\ProfessionalSchedule::$dayNames;
                $scheduledDays = $schedules->keyBy('day_of_week');
            @endphp

            {{-- Pestañas --}}
            <div class="flex items-center gap-2 border-b border-forest-100 pb-2 mb-8 overflow-x-auto text-sm">
                <button type="button" @click="tab = 'citas'"
                        :class="tab === 'citas' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-2">
                    <span>📅 Próximas Citas</span>
                    <span class="text-xs px-2 rounded-full" :class="tab === 'citas' ? 'bg-white/20' : 'bg-forest-100 text-forest'">{{ $upcomingAppointments->count() }}</span>
                </button>

                <button type="button" @click="tab = 'historial'"
                        :class="tab === 'historial' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-2">
                    <span>🗂️ Historial de Atenciones</span>
                    <span class="text-xs px-2 rounded-full" :class="tab === 'historial' ? 'bg-white/20' : 'bg-forest-100 text-forest'">{{ $historyAppointments->count() }}</span>
                </button>

                <button type="button" @click="tab = 'horarios'"
                        :class="tab === 'horarios' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap">
                    🗓️ Mis Horarios y Disponibilidad
                </button>

                <button type="button" @click="tab = 'resenas'"
                        :class="tab === 'resenas' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-2">
                    <span>⭐ Calificaciones</span>
                    <span class="text-xs px-2 rounded-full" :class="tab === 'resenas' ? 'bg-white/20' : 'bg-forest-100 text-forest'">{{ $profReviews->count() }}</span>
                </button>

                <button type="button" @click="tab = 'ingresos'"
                        :class="tab === 'ingresos' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap">
                    💰 Honorarios
                </button>

                <button type="button" @click="tab = 'enlace'"
                        :class="tab === 'enlace' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap">
                    🔗 Mi Enlace Personal
                </button>

                <button type="button" @click="tab = 'perfil'"
                        :class="tab === 'perfil' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap">
                    ✏️ Mi Perfil y Precios
                </button>

                <button type="button" @click="tab = 'seguridad'"
                        :class="tab === 'seguridad' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap">
                    🔐 Seguridad y Contraseña
                </button>
            </div>

            {{-- ── TAB 1: PRÓXIMAS CITAS ── --}}
            <div x-show="tab === 'citas'" class="space-y-6">
                <div class="card p-6 sm:p-8">
                    <div class="flex items-center justify-between pb-4 border-b border-forest-50 mb-6 flex-wrap gap-4">
                        <div>
                            <h2 class="font-serif text-xl font-bold text-ink">Próximas Citas con Pacientes</h2>
                            <p class="text-xs text-muted">Citas pendientes de confirmación o confirmadas. Puedes marcarlas como completadas o cancelarlas.</p>
                        </div>
                        <span class="text-xs font-bold text-forest bg-forest-50 px-3 py-1 rounded-full">
                            {{ $upcomingAppointments->where('status','confirmed')->count() }} confirmadas · {{ $upcomingAppointments->where('status','pending')->count() }} pendientes
                        </span>
                    </div>

                    @if($upcomingAppointments->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($upcomingAppointments as $cita)
                                @php
                                    $isPast = $cita->slot_start->isPast();
                                    $isToday = $cita->slot_start->isToday();
                                    $minutesUntil = now()->diffInMinutes($cita->slot_start, false);
                                    $showReminder = $minutesUntil > 0 && $minutesUntil <= 60; // dentro de 1 hora
                                @endphp
                                <div class="p-5 rounded-2xl border {{ $isToday ? 'border-gold bg-cream/60' : ($isPast ? 'border-red-200 bg-red-50/40' : 'border-forest-100 bg-forest-50/30') }} space-y-3">
                                    {{-- Header de la cita --}}
                                    <div class="flex items-start justify-between gap-4 flex-wrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-forest text-white flex items-center justify-center font-bold text-sm">
                                                {{ mb_substr($cita->anonymous_alias ?? $cita->patient->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-ink text-sm">
                                                    {{ $cita->anonymous_alias ? $cita->anonymous_alias . ' (Anónimo)' : $cita->patient->name }}
                                                </p>
                                                <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                                    <span class="text-[11px] px-2 py-0.5 rounded-full font-semibold {{ $cita->modality === 'virtual' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                                                        {{ $cita->modality === 'virtual' ? '📹 Videollamada' : '📍 Presencial' }}
                                                    </span>
                                                    <span class="text-[11px] px-2 py-0.5 rounded-full font-bold {{ $cita->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                                        {{ $cita->status === 'confirmed' ? 'Confirmada ✓' : 'Pendiente' }}
                                                    </span>
                                                    @if($isToday)
                                                        <span class="text-[11px] px-2 py-0.5 rounded-full bg-gold/40 text-amber-900 font-bold">📆 HOY</span>
                                                    @endif
                                                    @if($showReminder)
                                                        <span class="text-[11px] px-2 py-0.5 rounded-full bg-red-100 text-red-700 font-bold animate-pulse">⏰ En menos de 1 hora</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-right text-xs">
                                            <p class="font-bold text-ink">{{ $cita->slot_start->translatedFormat('l d/m/Y') }}</p>
                                            <p class="text-muted">{{ $cita->slot_start->format('H:i') }} – {{ $cita->slot_end->format('H:i') }}</p>
                                        </div>
                                    </div>

                                    {{-- Recordatorio y validación según modalidad --}}
                                    @if($cita->modality === 'virtual')
                                        @php
                                            $attachedRoom = $cita->room_link ?: ('https://meet.jit.si/MenteSana-' . $cita->id);
                                        @endphp
                                        <div class="p-3.5 bg-blue-50 border border-blue-200 rounded-xl space-y-2">
                                            <div class="flex items-center justify-between gap-3 flex-wrap">
                                                <div class="text-xs text-blue-900 space-y-1">
                                                    <div>
                                                        📹 <strong>Sesión virtual ({{ $cita->slot_start->format('d/m/Y H:i') }}):</strong>
                                                        Se marca <strong>Completada automáticamente pasando 45 minutos</strong> en la sesión.
                                                    </div>
                                                    <div class="text-[11px] text-blue-800">
                                                        🔗 <strong>Enlace adjunto para ambos:</strong>
                                                        <a href="{{ route('sesion.virtual.entrar', $cita->id) }}?guard=professional" class="font-mono underline font-semibold">{{ $attachedRoom }}</a>
                                                        @if($cita->session_started_at)
                                                            <span class="ml-1 font-bold text-forest">· ✓ Ingreso a sala registrado ({{ max(1, (int) $cita->virtual_minutes) }} min)</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <a href="{{ route('sesion.virtual.entrar', $cita->id) }}?guard=professional" class="btn-primary btn-sm whitespace-nowrap text-xs">
                                                        📹 Entrar a la Sesión
                                                    </a>
                                                    @if($cita->session_started_at && $cita->status !== 'completed')
                                                        <form action="{{ route('sesion.virtual.finalizar-ingreso', $cita->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="_guard" value="professional">
                                                            <button type="submit" class="btn-secondary btn-sm text-xs whitespace-nowrap" title="Si ya ingresaron a la sala pero la sesión duró menos de 45 min">
                                                                ✓ Marcar cumplida (ya ingresó)
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl space-y-2">
                                            <p class="text-xs text-emerald-900">
                                                📍 <strong>Sesión presencial</strong> el {{ $cita->slot_start->format('d/m/Y') }} a las {{ $cita->slot_start->format('H:i') }} en {{ $prof->zone ?? 'tu consultorio en Potosí' }}.
                                                <span class="block text-[11px] text-emerald-700 mt-0.5">Para mayor transparencia, tanto tú como el paciente confirman la asistencia para marcarla completada (2/2).</span>
                                            </p>
                                            <div class="flex items-center justify-between gap-2 flex-wrap pt-1">
                                                <div class="flex items-center gap-2 text-[11px] font-semibold">
                                                    <span class="px-2 py-0.5 rounded-full {{ $cita->professional_confirmed_attendance ? 'bg-emerald-200 text-emerald-900' : 'bg-white text-muted border border-emerald-200' }}">
                                                        👩‍⚕️ Tú: {{ $cita->professional_confirmed_attendance ? '✓ Confirmaste' : 'Pendiente' }}
                                                    </span>
                                                    <span class="px-2 py-0.5 rounded-full {{ $cita->patient_confirmed_attendance ? 'bg-emerald-200 text-emerald-900' : 'bg-white text-muted border border-emerald-200' }}">
                                                        🧑 Paciente: {{ $cita->patient_confirmed_attendance ? '✓ Confirmó' : 'Pendiente' }}
                                                    </span>
                                                </div>
                                                @if(!$cita->professional_confirmed_attendance)
                                                    <form action="{{ route('dashboard.citas.asistencia-presencial', $cita->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="_guard" value="professional">
                                                        <button type="submit" class="btn-primary btn-sm text-xs bg-emerald-700 hover:bg-emerald-800 border-0">
                                                            📍 Marcar que atendí al paciente
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if($cita->notes_patient)
                                        <div class="p-3 bg-white border border-forest-100 rounded-xl text-xs text-ink/80">
                                            <strong class="text-forest block mb-0.5">Motivo indicado por el paciente:</strong>
                                            "{{ $cita->notes_patient }}"
                                        </div>
                                    @endif

                                    {{-- Acciones del profesional --}}
                                    <div class="flex items-center gap-2 flex-wrap pt-1">
                                        @if($cita->status === 'pending')
                                            <form action="{{ route('dashboard.citas.confirmar', $cita->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-primary btn-sm text-xs bg-leaf-700 hover:bg-forest">✓ Confirmar cita</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('dashboard.citas.cancelar', $cita->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-secondary btn-sm text-xs" data-confirm="El paciente recibirá una notificación y el horario volverá a quedar libre en tu agenda." data-confirm-title="¿Cancelar esta cita?" data-confirm-ok="Sí, cancelar cita" data-confirm-cancel="No, mantenerla" data-confirm-variant="danger">
                                                ✖ Cancelar cita
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 text-center space-y-3 text-muted">
                            <span class="text-4xl block">📅</span>
                            <p class="text-sm">No tienes citas próximas. ¡Comparte tu enlace personal para comenzar a recibir pacientes!</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ── TAB 2: HISTORIAL DE ATENCIONES ── --}}
            <div x-show="tab === 'historial'" x-cloak class="space-y-6">
                <div class="card p-6 sm:p-8">
                    <div class="flex items-center justify-between pb-4 border-b border-forest-50 mb-6 flex-wrap gap-4">
                        <div>
                            <h2 class="font-serif text-xl font-bold text-ink">Historial de Atenciones</h2>
                            <p class="text-xs text-muted">Registro de sesiones completadas y canceladas. Puedes eliminar registros de tu historial.</p>
                        </div>
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="text-xs bg-green-100 text-green-800 font-bold px-3 py-1 rounded-full">
                                ✅ {{ $historyAppointments->where('status','completed')->count() }} cumplidas
                            </span>
                            <span class="text-xs bg-red-100 text-red-800 font-bold px-3 py-1 rounded-full">
                                ✖ {{ $historyAppointments->where('status','cancelled')->count() }} canceladas
                            </span>
                            @if($historyAppointments->isNotEmpty())
                                <form action="{{ route('dashboard.historial.limpiar-todo-profesional') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            data-confirm="Se ocultarán todas tus atenciones pasadas de este panel. Esta acción no se puede deshacer." data-confirm-title="¿Limpiar todo el historial?" data-confirm-ok="Sí, limpiar todo" data-confirm-cancel="No, conservar" data-confirm-variant="danger"
                                            class="text-xs text-red-600 hover:text-red-800 underline font-semibold">
                                        🗑️ Limpiar todo el historial
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    @if($historyAppointments->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($historyAppointments as $cita)
                                <div class="p-4 rounded-2xl border {{ $cita->status === 'completed' ? 'border-green-100 bg-green-50/40' : 'border-red-100 bg-red-50/40' }} flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full {{ $cita->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} flex items-center justify-center font-bold text-sm flex-shrink-0">
                                            {{ $cita->status === 'completed' ? '✅' : '✖' }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-ink text-sm">
                                                {{ $cita->anonymous_alias ? $cita->anonymous_alias . ' (Anónimo)' : $cita->patient->name }}
                                            </p>
                                            <p class="text-xs text-muted">
                                                {{ $cita->slot_start->translatedFormat('l d \\d\\e F \\d\\e Y — H:i') }}
                                                · {{ $cita->modality === 'virtual' ? '📹 Virtual' : '📍 Presencial' }}
                                                @if($cita->status === 'cancelled' && $cita->cancel_reason)
                                                    · <em>{{ $cita->cancel_reason }}</em>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <form action="{{ route('dashboard.citas.eliminar-profesional', $cita->id) }}" method="POST" class="flex-shrink-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 underline"
                                                data-confirm="Este registro dejará de aparecer en tu historial." data-confirm-title="¿Eliminar este registro?" data-confirm-ok="Sí, eliminar" data-confirm-cancel="No, conservar" data-confirm-variant="danger">
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 text-center space-y-2 text-muted">
                            <span class="text-4xl block">🗂️</span>
                            <p class="text-sm">Tu historial de atenciones está vacío por ahora.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ── TAB 3: HORARIOS Y DISPONIBILIDAD (PRÓXIMOS 5 DÍAS CON FECHA) ── --}}
            @php
                $fiveDaysCalendar = $prof->getUpcomingFiveDaysCalendar(5);
            @endphp
            <div x-show="tab === 'horarios'" x-cloak class="space-y-6"
                 x-data="{
                    days: [
                        { id: 1, name: 'Lunes',     active: {{ $scheduledDays->get(1) ? 'true' : 'false' }}, start: '{{ $scheduledDays->get(1)?->start_time ?? '09:00' }}', end: '{{ $scheduledDays->get(1)?->end_time ?? '18:00' }}' },
                        { id: 2, name: 'Martes',    active: {{ $scheduledDays->get(2) ? 'true' : 'false' }}, start: '{{ $scheduledDays->get(2)?->start_time ?? '09:00' }}', end: '{{ $scheduledDays->get(2)?->end_time ?? '18:00' }}' },
                        { id: 3, name: 'Miércoles', active: {{ $scheduledDays->get(3) ? 'true' : 'false' }}, start: '{{ $scheduledDays->get(3)?->start_time ?? '09:00' }}', end: '{{ $scheduledDays->get(3)?->end_time ?? '18:00' }}' },
                        { id: 4, name: 'Jueves',    active: {{ $scheduledDays->get(4) ? 'true' : 'false' }}, start: '{{ $scheduledDays->get(4)?->start_time ?? '09:00' }}', end: '{{ $scheduledDays->get(4)?->end_time ?? '18:00' }}' },
                        { id: 5, name: 'Viernes',   active: {{ $scheduledDays->get(5) ? 'true' : 'false' }}, start: '{{ $scheduledDays->get(5)?->start_time ?? '09:00' }}', end: '{{ $scheduledDays->get(5)?->end_time ?? '18:00' }}' },
                        { id: 6, name: 'Sábado',    active: {{ $scheduledDays->get(6) ? 'true' : 'false' }}, start: '{{ $scheduledDays->get(6)?->start_time ?? '09:00' }}', end: '{{ $scheduledDays->get(6)?->end_time ?? '14:00' }}' },
                        { id: 0, name: 'Domingo',   active: {{ $scheduledDays->get(0) ? 'true' : 'false' }}, start: '{{ $scheduledDays->get(0)?->start_time ?? '10:00' }}', end: '{{ $scheduledDays->get(0)?->end_time ?? '14:00' }}' },
                    ]
                 }">

                {{-- 1. GESTOR PRINCIPAL: PRÓXIMOS 5 DÍAS CON FECHA Y HORAS EN TIEMPO REAL --}}
                <div class="card p-6 sm:p-8 border-2 border-forest-200">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-forest-100 mb-6">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-leaf">Control en Tiempo Real</span>
                            <h2 class="font-serif text-xl sm:text-2xl font-bold text-ink mt-0.5">Mis Próximos 5 Días con Fecha y Horas</h2>
                            <p class="text-xs text-muted mt-1">
                                Activa o desactiva qué días y qué horas tienes libres. Cuando un paciente agenda una cita, esa hora pasa a <strong>Ocupado automáticamente</strong>.
                            </p>
                        </div>

                        {{-- Leyenda visual --}}
                        <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                            <span class="px-2.5 py-1 rounded-lg bg-forest text-white">✓ Hora libre</span>
                            <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-500 border border-gray-200">Cerrado por mí</span>
                            <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300">🔒 Ocupado por paciente</span>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.proximos-dias.guardar') }}" method="POST" class="space-y-5">
                        @csrf

                        @foreach($fiveDaysCalendar as $dIdx => $dayInfo)
                            <div x-data="{
                                    dayActive: {{ $dayInfo['is_available'] ? 'true' : 'false' }},
                                    selectedHours: @js($dayInfo['enabled_hours']),
                                    toggleHour(h) {
                                        if (this.selectedHours.includes(h)) {
                                            this.selectedHours = this.selectedHours.filter(item => item !== h);
                                        } else {
                                            this.selectedHours.push(h);
                                            this.selectedHours.sort();
                                        }
                                    }
                                 }"
                                 :class="dayActive ? 'border-forest-200 bg-forest-50/40' : 'border-red-200 bg-red-50/30'"
                                 class="p-5 rounded-2xl border transition-all space-y-4">

                                <input type="hidden" name="days[{{ $dIdx }}][date]" value="{{ $dayInfo['date'] }}">

                                {{-- Cabecera de cada fecha --}}
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                            <input type="checkbox"
                                                   name="days[{{ $dIdx }}][is_available]"
                                                   value="1"
                                                   x-model="dayActive"
                                                   class="rounded text-forest focus:ring-forest w-5 h-5">
                                            <div>
                                                <span class="font-serif font-bold text-base sm:text-lg text-ink">
                                                    {{ $dayInfo['date_full'] }}
                                                </span>
                                                @if($dayInfo['is_tomorrow'])
                                                    <span class="ml-1.5 text-[10px] font-bold uppercase bg-gold/40 text-amber-900 px-2 py-0.5 rounded-full">Mañana</span>
                                                @endif
                                            </div>
                                        </label>
                                    </div>

                                    <div class="flex items-center gap-2 text-xs">
                                        <template x-if="dayActive">
                                            <span class="font-bold text-forest bg-white px-3 py-1 rounded-full border border-forest-100">
                                                🟢 <span x-text="selectedHours.length"></span> horas habilitadas
                                                @if($dayInfo['occupied_count'] > 0)
                                                    · <span class="text-amber-800">{{ $dayInfo['occupied_count'] }} ya ocupada(s)</span>
                                                @endif
                                            </span>
                                        </template>
                                        <template x-if="!dayActive">
                                            <span class="font-bold text-red-700 bg-white px-3 py-1 rounded-full border border-red-200">
                                                🚫 Día libre / No atiendo
                                            </span>
                                        </template>
                                    </div>
                                </div>

                                {{-- Grilla de horas de esa fecha --}}
                                <div x-show="dayActive" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5 pt-2 border-t border-forest-100">
                                    @foreach($dayInfo['standard_hours'] as $hourStr)
                                        @php
                                            $occ = $dayInfo['occupied_map'][$hourStr] ?? null;
                                        @endphp

                                        @if($occ)
                                            {{-- Hora ocupada automáticamente por paciente --}}
                                            <div class="p-2.5 rounded-xl bg-amber-100/90 border-2 border-amber-300 text-left shadow-sm">
                                                <input type="hidden" name="days[{{ $dIdx }}][hours][]" value="{{ $hourStr }}">
                                                <div class="flex items-center justify-between">
                                                    <span class="font-bold text-xs text-amber-950">{{ $hourStr }}</span>
                                                    <span class="text-[10px] font-bold bg-amber-200 text-amber-900 px-1.5 py-0.2 rounded">🔒 Ocupado</span>
                                                </div>
                                                <span class="text-[10px] text-amber-900 font-medium block truncate mt-1" title="{{ $occ['patient_name'] }}">
                                                    👤 {{ $occ['patient_name'] }}
                                                </span>
                                            </div>
                                        @else
                                            {{-- Hora editable por el profesional (Libre vs Cerrado) --}}
                                            <div>
                                                <template x-if="selectedHours.includes('{{ $hourStr }}')">
                                                    <input type="hidden" name="days[{{ $dIdx }}][hours][]" value="{{ $hourStr }}">
                                                </template>
                                                <button type="button"
                                                        @click="toggleHour('{{ $hourStr }}')"
                                                        :class="selectedHours.includes('{{ $hourStr }}')
                                                            ? 'bg-forest text-white border-forest shadow-sm font-bold'
                                                            : 'bg-white text-gray-400 border-dashed border-gray-300 hover:border-forest-300 hover:text-ink'"
                                                        class="w-full p-2.5 rounded-xl border text-left transition-all">
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-xs">{{ $hourStr }}</span>
                                                        <span class="text-[10px]" x-text="selectedHours.includes('{{ $hourStr }}') ? '✓ Libre' : 'Cerrado'"></span>
                                                    </div>
                                                    <span class="text-[10px] opacity-80 block mt-0.5"
                                                          x-text="selectedHours.includes('{{ $hourStr }}') ? 'Disponible' : 'Clic para abrir'"></span>
                                                </button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                {{-- Motivo opcional cuando el día está desactivado --}}
                                <div x-show="!dayActive" x-cloak class="pt-2 border-t border-red-100">
                                    <input type="text"
                                           name="days[{{ $dIdx }}][note]"
                                           value="{{ $dayInfo['note'] }}"
                                           placeholder="Motivo opcional (ej. Día libre, Congreso, Consulta externa...)"
                                           class="input text-xs bg-white py-2">
                                </div>
                            </div>
                        @endforeach

                        <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <a href="{{ route('profesionales.show', $prof->slug) }}#reservar-seccion" target="_blank" class="text-xs text-forest font-semibold underline">
                                👁️ Ver cómo ven los pacientes mis próximos 5 días →
                            </a>
                            <button type="submit" class="btn-primary w-full sm:w-auto justify-center">
                                💾 Guardar disponibilidad de los próximos 5 días
                            </button>
                        </div>
                    </form>
                </div>

                {{-- 2. Plantilla Horaria Semanal Habitual --}}
                <div class="card p-6 sm:p-8">
                    <div class="pb-4 border-b border-forest-50 mb-6">
                        <h2 class="font-serif text-lg font-bold text-ink">Horario Base Semanal (Plantilla general)</h2>
                        <p class="text-xs text-muted mt-1">Se aplica por defecto a las semanas siguientes cuando no personalizas una fecha específica arriba.</p>
                    </div>

                    <form action="{{ route('dashboard.horarios.guardar') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-3">
                            <template x-for="(day, index) in days" :key="day.id">
                                <div class="flex items-center gap-4 p-4 rounded-xl border transition-all"
                                     :class="day.active ? 'border-forest bg-forest-50/60' : 'border-forest-100 bg-white opacity-70'">
                                    <label class="flex items-center gap-2 cursor-pointer min-w-[7rem]">
                                        <input type="checkbox"
                                               :name="'schedules[' + index + '][is_active]'"
                                               value="1"
                                               x-model="day.active"
                                               class="rounded text-forest focus:ring-forest w-4 h-4">
                                        <span class="font-semibold text-sm text-ink" x-text="day.name"></span>
                                    </label>

                                    <input type="hidden" :name="'schedules[' + index + '][day_of_week]'" :value="day.id">

                                    <template x-if="day.active">
                                        <div class="flex items-center gap-2 flex-1 flex-wrap">
                                            <span class="text-xs text-muted">De</span>
                                            <input type="time"
                                                   :name="'schedules[' + index + '][start_time]'"
                                                   x-model="day.start"
                                                   class="input py-1.5 text-xs w-28">
                                            <span class="text-xs text-muted">a</span>
                                            <input type="time"
                                                   :name="'schedules[' + index + '][end_time]'"
                                                   x-model="day.end"
                                                   class="input py-1.5 text-xs w-28">
                                            <span class="text-[11px] text-leaf font-medium">✓ Disponible</span>
                                        </div>
                                    </template>
                                    <template x-if="!day.active">
                                        <span class="text-xs text-muted italic ml-2">No atiendo este día</span>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="btn-primary">💾 Guardar mis horarios</button>
                        </div>
                    </form>
                </div>

                {{-- Bloquear fechas específicas --}}
                <div class="card p-6 sm:p-8">
                    <div class="pb-4 border-b border-forest-50 mb-6">
                        <h2 class="font-serif text-lg font-bold text-ink">Bloquear Fechas Específicas</h2>
                        <p class="text-xs text-muted mt-1">Si tienes vacaciones, feriados o compromisos particulares, bloquea esos días para que no lleguen solicitudes.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Formulario para agregar bloqueo --}}
                        <form action="{{ route('dashboard.bloquear-fecha') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="input-label">Fecha a bloquear</label>
                                <input type="date" name="blocked_date" min="{{ now()->toDateString() }}" class="input" required>
                            </div>
                            <div>
                                <label class="input-label">Motivo (opcional)</label>
                                <input type="text" name="reason" placeholder="ej. Feriado, Vacaciones, Compromiso personal..." class="input text-sm">
                            </div>
                            <button type="submit" class="btn-secondary w-full justify-center">🚫 Bloquear este día</button>
                        </form>

                        {{-- Fechas bloqueadas actuales --}}
                        <div>
                            <h3 class="text-sm font-semibold text-ink mb-3">📋 Días bloqueados próximos:</h3>
                            @if($blockedDates->isNotEmpty())
                                <div class="space-y-2">
                                    @foreach($blockedDates as $bd)
                                        <div class="flex items-center justify-between p-3 bg-red-50 border border-red-100 rounded-xl text-xs">
                                            <div>
                                                <span class="font-bold text-red-800">{{ $bd->blocked_date->translatedFormat('l d/m/Y') }}</span>
                                                @if($bd->reason)
                                                    <span class="text-muted ml-1">· {{ $bd->reason }}</span>
                                                @endif
                                            </div>
                                            <form action="{{ route('dashboard.desbloquear-fecha', $bd->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 underline">Quitar</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="p-4 bg-forest-50/50 border border-dashed border-forest-200 rounded-xl text-xs text-muted text-center">
                                    <span class="block text-xl mb-1">✅</span>
                                    No tienes días bloqueados próximamente. Tienes disponibilidad según tu horario semanal.
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Vista de citas ocupadas --}}
                    @php
                        $occupiedSlots = \App\Models\Appointment::with('patient')
                            ->where('professional_id', $prof->id)
                            ->whereIn('status', ['pending','confirmed'])
                            ->where('slot_start', '>=', now())
                            ->orderBy('slot_start')
                            ->take(10)
                            ->get();
                    @endphp
                    @if($occupiedSlots->isNotEmpty())
                        <div class="mt-6 pt-5 border-t border-forest-50">
                            <h3 class="text-sm font-semibold text-ink mb-3">⏳ Horarios ya reservados (próximos):</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @foreach($occupiedSlots as $slot)
                                    <div class="flex items-center gap-2 p-2.5 bg-amber-50 border border-amber-200 rounded-xl text-xs">
                                        <span class="text-amber-600">🔒</span>
                                        <div>
                                            <strong>{{ $slot->slot_start->format('d/m/Y H:i') }}</strong>
                                            <span class="text-muted block">{{ $slot->anonymous_alias ?? $slot->patient->name }} · {{ $slot->modality === 'virtual' ? 'Virtual' : 'Presencial' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ── TAB 4: CALIFICACIONES ── --}}
            <div x-show="tab === 'resenas'" x-cloak class="space-y-6">
                <div class="card p-6 sm:p-8">
                    <div class="flex items-center justify-between pb-4 border-b border-forest-50 mb-6 flex-wrap gap-4">
                        <div>
                            <h2 class="font-serif text-xl font-bold text-ink">Calificaciones de tus Pacientes</h2>
                            <p class="text-xs text-muted">Las valoraciones que dejan tus pacientes tras completar cada sesión.</p>
                        </div>
                        <div class="flex items-center gap-3 bg-cream px-4 py-2 rounded-2xl border border-gold/40">
                            <span class="text-gold text-2xl font-bold">★</span>
                            <div>
                                <span class="font-serif text-2xl font-bold text-ink">{{ number_format($prof->avg_rating ?? 5.0, 1) }}</span>
                                <span class="text-xs text-muted block">de 5.0 · {{ $profReviews->count() }} opiniones</span>
                            </div>
                        </div>
                    </div>

                    @if($profReviews->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($profReviews as $rev)
                                <div class="p-5 rounded-2xl bg-white border border-forest-100 space-y-2">
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <div class="flex items-center gap-2">
                                            <strong class="text-ink font-semibold text-sm">{{ $rev->patient->name ?? 'Paciente' }}</strong>
                                            <span class="text-[11px] text-muted">· {{ $rev->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="text-gold text-sm font-bold">
                                            @for($i = 0; $i < $rev->rating; $i++) ★ @endfor
                                        </div>
                                    </div>
                                    <p class="text-xs sm:text-sm text-ink/80 leading-relaxed italic">"{{ $rev->comment }}"</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 text-center text-muted text-sm space-y-2">
                            <span class="text-4xl block">⭐</span>
                            <p>Aún no tienes reseñas. Aparecerán aquí cuando tus pacientes califiquen sus sesiones.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ── TAB 5: HONORARIOS Y CHECK DORADO PRO ── --}}
            <div x-show="tab === 'ingresos'" x-cloak class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="card p-6 border-l-4 border-forest">
                        <span class="text-xs text-muted block mb-1">Tarifa Desde</span>
                        <span class="font-serif text-3xl font-bold text-forest">
                            Bs {{ $prof->price_from }}
                            @if($prof->price_to && $prof->price_to > $prof->price_from)
                                <span class="text-base font-normal text-muted">– Bs {{ $prof->price_to }}</span>
                            @endif
                        </span>
                        <button type="button" @click="tab = 'perfil'" class="text-[11px] text-forest underline font-semibold block mt-1">
                            ✏️ Editar precios por especialidad →
                        </button>
                    </div>
                    <div class="card p-6 border-l-4 border-leaf">
                        <span class="text-xs text-muted block mb-1">Sesiones Completadas</span>
                        <span class="font-serif text-3xl font-bold text-ink">{{ $prof->completed_appointments_count }}</span>
                        <span class="text-[11px] text-muted block mt-1">Sesiones realizadas con éxito</span>
                    </div>
                    <div class="card p-6 border-l-4 border-gold">
                        <span class="text-xs text-muted block mb-1">Ingresos Estimados</span>
                        <span class="font-serif text-3xl font-bold text-ink">Bs {{ number_format($prof->completed_appointments_count * $prof->price_from) }}</span>
                        <span class="text-[11px] text-muted block mt-1">100% cobro directo del paciente a ti</span>
                    </div>
                </div>

                {{-- Resumen de Tarifas Actuales por Especialidad --}}
                <div class="card p-6 sm:p-8">
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
                        <div>
                            <h3 class="font-serif font-bold text-ink text-lg">Tus Tarifas Actuales por Especialidad</h3>
                            <p class="text-xs text-muted">Cada especialidad puede tener un precio y duración propios según la complejidad clínica.</p>
                        </div>
                        <button type="button" @click="tab = 'perfil'" class="btn-secondary btn-sm text-xs">
                            ✏️ Modificar tarifas
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach($prof->specialties as $sp)
                            <div class="p-4 rounded-xl bg-forest-50/60 border border-forest-100 flex items-center justify-between">
                                <div>
                                    <span class="font-semibold text-sm text-ink block">{{ $sp->name }}</span>
                                    <span class="text-[11px] text-muted">Duración: {{ $sp->pivot->session_duration ?? '50 min' }}</span>
                                </div>
                                <span class="font-serif font-bold text-lg text-forest">
                                    Bs {{ $sp->pivot->custom_price ?? $prof->price_from }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Membresía Check Dorado PRO (Mérito + Suscripción accesible) --}}
                <div class="card p-6 sm:p-8 bg-cream border-2 border-gold/50 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xl">⭐</span>
                                <h3 class="font-serif font-bold text-ink text-lg">Insignia Oficial "Destacado PRO"</h3>
                                @if($prof->is_featured)
                                    <x-badge-featured />
                                @endif
                            </div>
                            <p class="text-xs text-muted max-w-xl">
                                Aparece en los primeros lugares del buscador en Potosí con el sello dorado. Requiere cuenta verificada, mínimo 5 sesiones cumplidas y calificación ≥ 4.7 ⭐ (inversión accesible de <strong>Bs 39/mes</strong>).
                            </p>
                        </div>

                        <div class="flex-shrink-0">
                            @if($prof->is_featured)
                                <form action="{{ route('profesional.cancelar-pro') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-secondary btn-sm text-xs" data-confirm="Tu perfil dejará de mostrarse en los primeros lugares hasta que vuelvas a activarla." data-confirm-title="¿Pausar Destacado PRO?" data-confirm-ok="Sí, pausar" data-confirm-cancel="No, mantener" data-confirm-variant="warning">
                                        Pausar Plan PRO
                                    </button>
                                </form>
                            @elseif($prof->featured_request_status === 'pending')
                                <div class="p-3 bg-amber-100/80 border border-amber-300 rounded-xl text-xs text-amber-950 space-y-1 max-w-xs">
                                    <strong class="block">⏳ Solicitud enviada al Administrador</strong>
                                    <span class="block text-[11px]">Comprobante: {{ $prof->featured_payment_ref ?? 'En revisión' }}</span>
                                    <form action="{{ route('profesional.cancelar-pro') }}" method="POST" class="pt-1">
                                        @csrf
                                        <button type="submit" class="text-[11px] text-red-700 underline">Cancelar solicitud</button>
                                    </form>
                                </div>
                            @elseif($prof->qualifiesForFeatured())
                                <form action="{{ route('profesional.activar-pro') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                    @csrf
                                    <input type="text" name="payment_ref" placeholder="N° comprobante QR/Banco (Bs 39)" class="input py-1.5 text-xs bg-white w-52">
                                    <button type="submit" class="btn-primary btn-sm text-xs bg-amber-600 hover:bg-amber-700 border-0 whitespace-nowrap">
                                        ✨ Solicitar Destacado PRO (Bs 39/mes)
                                    </button>
                                </form>
                            @else
                                <span class="text-xs bg-white px-3 py-2 rounded-xl border border-gold/40 text-muted font-semibold inline-block">
                                    🔒 Requisitos: Verificado + 5 citas ({{ $prof->completed_appointments_count }}/5) + 4.7★ ({{ number_format($prof->avg_rating, 1) }})
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card p-6 sm:p-8 space-y-3">
                    <h3 class="font-serif font-bold text-ink text-lg">¿Cómo funciona el cobro de tus consultas?</h3>
                    <p class="text-sm text-muted leading-relaxed">
                        En MenteSana no retenemos comisiones de tus consultas. El paciente te abona el honorario de la especialidad elegida directamente mediante transferencia bancaria, QR interoperable o efectivo en tu consultorio presencial. Tú recibes el 100%.
                    </p>
                </div>
            </div>

            {{-- ── TAB 6: ENLACE PERSONAL ── --}}
            <div x-show="tab === 'enlace'" x-cloak class="space-y-6">
                <div class="card p-6 sm:p-8 space-y-6">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-ink mb-1">Tu Enlace Personal Oficial</h2>
                        <p class="text-xs text-muted">Compártelo en tus redes sociales para que cualquier persona en Potosí agende contigo en 1 minuto.</p>
                    </div>
                    <div class="p-5 bg-forest-50/70 rounded-2xl border border-forest-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="font-mono text-xs font-bold text-forest select-all">{{ $personalUrl }}</div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="copyLink('{{ $personalUrl }}')" class="btn-primary btn-sm">
                                <span x-show="!copied">📋 Copiar enlace</span>
                                <span x-show="copied" x-cloak>✓ ¡Copiado!</span>
                            </button>
                            <a href="https://wa.me/?text={{ urlencode('Hola! Puedes agendar tu consulta conmigo en mi perfil verificado de MenteSana: ' . $personalUrl) }}"
                               target="_blank" class="btn-secondary btn-sm">💬 Enviar a WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── TAB 7: MI PERFIL Y PRECIOS POR ESPECIALIDAD ── --}}
            @php
                $allSpecialties = \App\Models\Specialty::with('category')->where('is_active', true)->orderBy('category_id')->orderBy('name')->get();
                $profSpecsMap = $prof->specialties->keyBy('id');
            @endphp
            <div x-show="tab === 'perfil'" x-cloak class="space-y-6" x-data="{ photoPreview: null }">
                <form action="{{ route('dashboard.perfil.guardar') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- 0. Foto de Perfil Profesional --}}
                    <div class="card p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 border-2 border-forest-100">
                        <div class="flex items-center gap-5">
                            <div class="w-20 h-20 rounded-3xl overflow-hidden bg-forest-100 flex items-center justify-center text-forest font-serif text-3xl font-bold shadow-soft flex-shrink-0">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" class="w-full h-full object-cover" alt="Vista previa">
                                </template>
                                <template x-if="!photoPreview">
                                    @if($prof->avatar_url)
                                        <img src="{{ $prof->avatar_url }}" class="w-full h-full object-cover" alt="Foto actual">
                                    @else
                                        <span>{{ mb_substr($prof->full_name, 0, 1) }}</span>
                                    @endif
                                </template>
                            </div>
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-leaf">Imagen Profesional</span>
                                <h2 class="font-serif text-xl font-bold text-ink mt-0.5">Foto de Perfil</h2>
                                <p class="text-xs text-muted mt-1 max-w-md">
                                    Una fotografía cálida y profesional transmite mayor cercanía y confianza a tus pacientes en el buscador de Potosí.
                                </p>
                            </div>
                        </div>

                        <div class="w-full sm:w-auto">
                            <label class="btn-secondary btn-sm cursor-pointer w-full sm:w-auto justify-center">
                                📷 Seleccionar nueva foto
                                <input type="file"
                                       name="avatar"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="hidden"
                                       @change="const f = $event.target.files[0]; if (f) { const r = new FileReader(); r.onload = e => photoPreview = e.target.result; r.readAsDataURL(f); }">
                            </label>
                            <span x-show="photoPreview" x-cloak class="text-[11px] text-forest font-semibold block mt-1.5 text-center">
                                ✓ Foto lista — haz clic en "Guardar precios y perfil" abajo
                            </span>
                        </div>
                    </div>

                    {{-- 1. Tarifas diferenciadas por Especialidad --}}
                    <div class="card p-6 sm:p-8 border-2 border-forest-100">
                        <div class="pb-4 border-b border-forest-50 mb-6">
                            <span class="text-xs font-bold uppercase tracking-wider text-leaf">Tarifario Personalizado</span>
                            <h2 class="font-serif text-xl font-bold text-ink mt-0.5">Precios según la Especialidad que Brindas</h2>
                            <p class="text-xs text-muted mt-1">
                                Marca las especialidades que atiendes y define el precio en Bolivianos (Bs) para cada una (por ejemplo: consulta individual Bs 80, terapia de pareja Bs 130, evaluación especializada Bs 160).
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($allSpecialties as $idx => $specItem)
                                @php
                                    $attached = $profSpecsMap->get($specItem->id);
                                    $isEnabled = $attached !== null;
                                    $specPrice = $attached?->pivot?->custom_price ?? $prof->price_from;
                                    $specDuration = $attached?->pivot?->session_duration ?? '50 min';
                                @endphp
                                <div x-data="{ enabled: {{ $isEnabled ? 'true' : 'false' }} }"
                                     :class="enabled ? 'border-forest bg-forest-50/60 shadow-sm' : 'border-forest-100 bg-white opacity-75'"
                                     class="p-4 rounded-2xl border transition-all flex flex-col justify-between gap-3">
                                    <input type="hidden" name="specialties[{{ $idx }}][id]" value="{{ $specItem->id }}">

                                    <div class="flex items-center justify-between gap-2">
                                        <label class="flex items-center gap-2.5 cursor-pointer">
                                            <input type="checkbox"
                                                   name="specialties[{{ $idx }}][enabled]"
                                                   value="1"
                                                   x-model="enabled"
                                                   class="rounded text-forest focus:ring-forest w-4 h-4">
                                            <div>
                                                <span class="font-bold text-sm text-ink block leading-tight">{{ $specItem->name }}</span>
                                                <span class="text-[11px] text-muted">{{ $specItem->category->name ?? 'Salud Mental' }}</span>
                                            </div>
                                        </label>
                                        <span x-show="enabled" class="text-[11px] font-bold text-forest bg-white px-2 py-0.5 rounded-full border border-forest-200">Activa</span>
                                    </div>

                                    <div x-show="enabled" x-cloak class="grid grid-cols-2 gap-2 pt-2 border-t border-forest-100">
                                        <div>
                                            <label class="text-[11px] font-semibold text-muted block mb-1">Precio (Bs)</label>
                                            <div class="relative">
                                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-forest">Bs</span>
                                                <input type="number"
                                                       name="specialties[{{ $idx }}][custom_price]"
                                                       value="{{ $specPrice }}"
                                                       min="20"
                                                       max="9999"
                                                       class="input py-1.5 pl-9 text-sm font-bold text-ink">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-[11px] font-semibold text-muted block mb-1">Duración</label>
                                            <select name="specialties[{{ $idx }}][session_duration]" class="input py-1.5 text-xs">
                                                @foreach(['45 min', '50 min', '60 min', '90 min'] as $dur)
                                                    <option value="{{ $dur }}" {{ $specDuration === $dur ? 'selected' : '' }}>{{ $dur }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 2. Datos Generales del Consultorio y Presentación --}}
                    <div class="card p-6 sm:p-8 space-y-5">
                        <div class="pb-3 border-b border-forest-50">
                            <h3 class="font-serif text-lg font-bold text-ink">Configuración General de tu Perfil Público</h3>
                            <p class="text-xs text-muted">Actualiza tu tarifa base, modalidad de atención, ubicación referencial y presentación.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="input-label">Precio base general (Bs)</label>
                                <input type="number" name="price_from" value="{{ $prof->price_from }}" min="20" max="9999" required class="input font-bold text-forest">
                                <span class="text-[11px] text-muted block mt-1">Se usa si una especialidad no tiene tarifa propia.</span>
                            </div>

                            <div>
                                <label class="input-label">Modalidad de atención</label>
                                <select name="modality" class="input">
                                    <option value="both" {{ $prof->modality === 'both' ? 'selected' : '' }}>Presencial y Videollamada</option>
                                    <option value="virtual" {{ $prof->modality === 'virtual' ? 'selected' : '' }}>Solo Videollamada Online</option>
                                    <option value="presential" {{ $prof->modality === 'presential' ? 'selected' : '' }}>Solo Presencial en Potosí</option>
                                </select>
                            </div>

                            <div>
                                <label class="input-label">Años de experiencia</label>
                                <input type="number" name="years_experience" value="{{ $prof->years_experience }}" min="0" max="60" class="input">
                            </div>
                        </div>

                        <div>
                            <label class="input-label">Zona de tu consultorio en Potosí (sin dirección privada exacta)</label>
                            <input type="text" name="zone" value="{{ $prof->zone }}" placeholder="Ej. Zona Central / Av. Sevilla" class="input">
                        </div>

                        <div>
                            <label class="input-label">Sobre mí (Presentación para tus pacientes)</label>
                            <textarea name="bio" rows="3" class="input text-sm">{{ $prof->bio }}</textarea>
                        </div>

                        <div>
                            <label class="input-label">Enfoque terapéutico y metodología</label>
                            <textarea name="approach" rows="2" class="input text-sm">{{ $prof->approach }}</textarea>
                        </div>

                        <div class="flex items-center justify-between gap-4 pt-3 border-t border-forest-50 flex-wrap">
                            <a href="{{ route('profesionales.show', $prof->slug) }}" target="_blank" class="text-xs text-forest font-semibold underline">
                                👁️ Ver cómo ven los pacientes mi perfil →
                            </a>
                            <button type="submit" class="btn-primary">
                                💾 Guardar precios y perfil
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ── TAB 8: SEGURIDAD DE LA CUENTA DEL PROFESIONAL ── --}}
            <div x-show="tab === 'seguridad'" x-cloak class="space-y-6">
                <x-security-settings-card :user="$currentUser" guard="professional" />
            </div>

        {{-- ═══════════════════════════════════════════════
             VISTA PACIENTE
        ═══════════════════════════════════════════════ --}}
        @else
            @php
                $myUpcoming = $currentUser->appointments()
                    ->with('professional')
                    ->where('patient_deleted', false)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->orderBy('slot_start')
                    ->get();

                $myHistory = $currentUser->appointments()
                    ->with('professional')
                    ->where('patient_deleted', false)
                    ->whereIn('status', ['completed', 'cancelled'])
                    ->orderByDesc('slot_start')
                    ->get();
            @endphp

            {{-- Pestañas paciente --}}
            <div class="flex items-center gap-2 border-b border-forest-100 pb-2 mb-8 overflow-x-auto text-sm">
                <button type="button" @click="tab = 'citas'"
                        :class="tab === 'citas' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-2">
                    <span>📅 Próximas Sesiones</span>
                    <span class="text-xs px-2 rounded-full" :class="tab === 'citas' ? 'bg-white/20' : 'bg-forest-100 text-forest'">{{ $myUpcoming->count() }}</span>
                </button>
                <button type="button" @click="tab = 'historial'"
                        :class="tab === 'historial' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-2">
                    <span>🗂️ Mi Historial</span>
                    <span class="text-xs px-2 rounded-full" :class="tab === 'historial' ? 'bg-white/20' : 'bg-forest-100 text-forest'">{{ $myHistory->count() }}</span>
                </button>
                <button type="button" @click="tab = 'seguridad'"
                        :class="tab === 'seguridad' ? 'bg-forest text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                        class="px-5 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-2">
                    <span>🔐 Mi Cuenta y Contraseña</span>
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">

                    {{-- TAB: Próximas sesiones --}}
                    <div x-show="tab === 'citas'" class="card p-6 sm:p-8">
                        <div class="flex items-center justify-between mb-6 pb-3 border-b border-forest-50 flex-wrap gap-4">
                            <div>
                                <h2 class="font-serif text-xl font-bold text-ink">Mis Próximas Sesiones</h2>
                                <p class="text-xs text-muted">Tus citas confirmadas o pendientes con especialistas verificados.</p>
                            </div>
                            <a href="{{ route('buscar') }}" class="btn-primary btn-sm">+ Nueva cita</a>
                        </div>

                        @if($myUpcoming->isNotEmpty())
                            <div class="space-y-4">
                                @foreach($myUpcoming as $cita)
                                    @php
                                        $isToday = $cita->slot_start->isToday();
                                        $minutesUntil = now()->diffInMinutes($cita->slot_start, false);
                                        $showReminder = $minutesUntil > 0 && $minutesUntil <= 120; // dentro de 2 horas
                                    @endphp
                                    <div class="p-5 rounded-2xl border {{ $isToday ? 'border-gold bg-cream/60' : 'border-forest-100 bg-forest-50/40' }} space-y-3">
                                        <div class="flex items-start justify-between gap-4 flex-wrap">
                                            <div>
                                                <h3 class="font-bold text-ink text-base">{{ $cita->professional->full_name }}</h3>
                                                <div class="flex items-center gap-2 mt-1 flex-wrap">
                                                    <span class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold {{ $cita->modality === 'virtual' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                                                        {{ $cita->modality === 'virtual' ? '📹 Videollamada' : '📍 Presencial en Potosí' }}
                                                    </span>
                                                    <span class="text-[11px] px-2.5 py-0.5 rounded-full font-bold {{ $cita->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                                        {{ $cita->status === 'confirmed' ? 'Confirmada ✓' : 'Pendiente' }}
                                                    </span>
                                                    @if($isToday)
                                                        <span class="text-[11px] px-2 py-0.5 rounded-full bg-gold/40 text-amber-900 font-bold">📆 HOY</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-right text-xs">
                                                <p class="font-bold text-ink">{{ $cita->slot_start->translatedFormat('l d/m/Y') }}</p>
                                                <p class="text-muted">{{ $cita->slot_start->format('H:i') }} – {{ $cita->slot_end->format('H:i') }}</p>
                                            </div>
                                        </div>

                                        {{-- Recordatorio y validación según modalidad (Paciente) --}}
                                        @if($cita->modality === 'virtual')
                                            @php
                                                $patRoom = $cita->room_link ?: ('https://meet.jit.si/MenteSana-' . $cita->id);
                                            @endphp
                                            <div class="p-3.5 bg-blue-50 border border-blue-200 rounded-xl space-y-2">
                                                <div class="flex items-center justify-between gap-3 flex-wrap">
                                                    <div class="text-xs text-blue-900 space-y-1">
                                                        <div>
                                                            📹 <strong>Sesión virtual ({{ $cita->slot_start->format('d/m/Y H:i') }}):</strong>
                                                            Se marca <strong>Completada automáticamente pasando 45 minutos</strong> y habilita tu calificación.
                                                        </div>
                                                        <div class="text-[11px] text-blue-800">
                                                            🔗 <strong>Enlace de tu sesión:</strong>
                                                            <a href="{{ route('sesion.virtual.entrar', $cita->id) }}?guard=web" class="font-mono underline font-semibold">{{ $patRoom }}</a>
                                                            @if($cita->session_started_at)
                                                                <span class="ml-1 font-bold text-forest">· ✓ Ingreso registrado ({{ max(1, (int) $cita->virtual_minutes) }} min)</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <a href="{{ route('sesion.virtual.entrar', $cita->id) }}?guard=web" class="btn-primary btn-sm text-xs whitespace-nowrap">
                                                            📹 Entrar a la Sesión →
                                                        </a>
                                                        @if($cita->session_started_at && $cita->status !== 'completed')
                                                            <form action="{{ route('sesion.virtual.finalizar-ingreso', $cita->id) }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="_guard" value="web">
                                                                <button type="submit" class="btn-secondary btn-sm text-xs whitespace-nowrap" title="Si ya ingresaste a la sesión pero no llegó a los 45 min">
                                                                    ✓ Concluir sesión
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl space-y-2">
                                                <div class="text-xs text-emerald-900">
                                                    📍 <strong>Consulta presencial</strong> el {{ $cita->slot_start->format('d/m/Y') }} a las {{ $cita->slot_start->format('H:i') }} en <strong>{{ $cita->professional->zone ?? 'Consultorio en Potosí' }}</strong>. Llega 5 minutos antes.
                                                </div>
                                                <div class="flex items-center justify-between gap-2 flex-wrap pt-1">
                                                    <div class="flex items-center gap-2 text-[11px] font-semibold">
                                                        <span class="px-2 py-0.5 rounded-full {{ $cita->professional_confirmed_attendance ? 'bg-emerald-200 text-emerald-900' : 'bg-white text-muted border border-emerald-200' }}">
                                                            👩‍⚕️ Especialista: {{ $cita->professional_confirmed_attendance ? '✓ Confirmó' : 'Pendiente' }}
                                                        </span>
                                                        <span class="px-2 py-0.5 rounded-full {{ $cita->patient_confirmed_attendance ? 'bg-emerald-200 text-emerald-900' : 'bg-white text-muted border border-emerald-200' }}">
                                                            🧑 Tú: {{ $cita->patient_confirmed_attendance ? '✓ Confirmaste' : 'Pendiente' }}
                                                        </span>
                                                    </div>
                                                    @if(!$cita->patient_confirmed_attendance)
                                                        <form action="{{ route('dashboard.citas.asistencia-presencial', $cita->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="_guard" value="web">
                                                            <button type="submit" class="btn-primary btn-sm text-xs bg-emerald-700 hover:bg-emerald-800 border-0">
                                                                📍 Marcar que asistí a consulta
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        <div class="flex justify-between items-center pt-1 flex-wrap gap-2">
                                            <span class="text-xs text-forest font-semibold">Bs {{ $cita->professional->price_from }} · pago directo al profesional</span>
                                            <form action="{{ route('dashboard.citas.cancelar-paciente', $cita->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                        data-confirm="El especialista será notificado y ese horario quedará libre para otra persona." data-confirm-title="¿Cancelar esta sesión?" data-confirm-ok="Sí, cancelar sesión" data-confirm-cancel="No, mantenerla" data-confirm-variant="danger"
                                                        class="text-xs text-red-500 hover:text-red-700 underline">
                                                    ✖ Cancelar cita
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="py-12 text-center space-y-4 text-muted">
                                <span class="text-4xl block">🌱</span>
                                <p class="text-sm">No tienes citas próximas.</p>
                                <a href="{{ route('buscar') }}" class="btn-primary inline-flex">Buscar un especialista en Potosí</a>
                            </div>
                        @endif
                    </div>

                    {{-- TAB: Historial del paciente --}}
                    <div x-show="tab === 'historial'" x-cloak class="card p-6 sm:p-8">
                        <div class="flex items-center justify-between mb-6 pb-3 border-b border-forest-50 flex-wrap gap-4">
                            <div>
                                <h2 class="font-serif text-xl font-bold text-ink">Mi Historial de Sesiones</h2>
                                <p class="text-xs text-muted">Registro de tus consultas pasadas. Puedes eliminar registros individuales o limpiar todo el historial.</p>
                            </div>
                            @if($myHistory->isNotEmpty())
                                <form action="{{ route('dashboard.historial.limpiar-todo') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            data-confirm="Se ocultarán todas tus sesiones pasadas de tu panel. Esta acción no se puede deshacer." data-confirm-title="¿Eliminar todo tu historial?" data-confirm-ok="Sí, eliminar todo" data-confirm-cancel="No, conservar" data-confirm-variant="danger"
                                            class="text-xs text-red-500 hover:text-red-700 underline font-medium">
                                        🗑️ Limpiar todo el historial
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if($myHistory->isNotEmpty())
                            <div class="space-y-3">
                                @foreach($myHistory as $cita)
                                    <div class="p-4 rounded-2xl border {{ $cita->status === 'completed' ? 'border-green-100 bg-green-50/40' : 'border-red-100 bg-red-50/40' }} flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full {{ $cita->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} flex items-center justify-center font-bold text-sm flex-shrink-0">
                                                {{ $cita->status === 'completed' ? '✅' : '✖' }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-ink text-sm">{{ $cita->professional->full_name }}</p>
                                                <p class="text-xs text-muted">
                                                    {{ $cita->slot_start->translatedFormat('l d \\d\\e F \\d\\e Y — H:i') }}
                                                    · {{ $cita->modality === 'virtual' ? '📹 Virtual' : '📍 Presencial' }}
                                                    · <span class="{{ $cita->status === 'completed' ? 'text-green-700' : 'text-red-600' }} font-semibold">{{ $cita->status === 'completed' ? 'Sesión realizada ✓' : 'Cancelada' }}</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 flex-shrink-0">
                                            @if($cita->status === 'completed')
                                                <a href="{{ route('profesionales.show', $cita->professional->slug) }}#opiniones" class="text-xs text-forest underline">Dejar opinión ⭐</a>
                                            @endif
                                            <form action="{{ route('dashboard.historial.eliminar', $cita->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-500 hover:text-red-700 underline"
                                                        data-confirm="Este registro dejará de aparecer en tu historial." data-confirm-title="¿Eliminar este registro?" data-confirm-ok="Sí, eliminar" data-confirm-cancel="No, conservar" data-confirm-variant="danger">
                                                    🗑️ Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="py-12 text-center space-y-2 text-muted">
                                <span class="text-4xl block">🗂️</span>
                                <p class="text-sm">Tu historial de sesiones está vacío.</p>
                            </div>
                        @endif
                    </div>

                    {{-- TAB: Seguridad del paciente (Correo y Contraseña) --}}
                    <div x-show="tab === 'seguridad'" x-cloak class="lg:col-span-2">
                        <x-security-settings-card :user="$currentUser" guard="web" />
                    </div>

                </div>

                {{-- Columna lateral paciente --}}
                <div class="space-y-6">
                    <div class="card p-6 bg-cream border border-gold/30 space-y-3 text-xs leading-relaxed text-ink/80">
                        <strong class="font-bold text-ink block text-sm">🔒 Tu tranquilidad es primero</strong>
                        <p>No almacenamos diagnósticos ni el contenido de tus sesiones.</p>
                        <p>El pago de tu consulta se realiza directamente con el profesional mediante transferencia bancaria, QR o efectivo.</p>
                    </div>
                    <div class="card p-6 text-center space-y-3">
                        <span class="text-2xl block">💬</span>
                        <h3 class="font-serif font-bold text-ink text-sm">¿Dudas o soporte?</h3>
                        <p class="text-xs text-muted">Si necesitas ayuda para coordinar con tu especialista, estamos para colaborarte.</p>
                        <a href="{{ route('contacto') }}" class="btn-secondary w-full justify-center text-xs">Escribir a soporte</a>
                    </div>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
