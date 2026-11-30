<x-app-layout>
    <x-slot:title>Centro de Control Ejecutivo — MenteSana Admin</x-slot:title>

    <div class="container-ms py-10" x-data="{ tab: '{{ request('tab', session('active_admin_tab', 'resumen')) }}' }">

        {{-- ═══════════════════════════════════════════════════════════════
             ENCABEZADO EJECUTIVO DEL ADMINISTRADOR
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="card p-6 sm:p-8 mb-8 bg-night text-white border border-forest-700 shadow-lifted">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/10 p-2 flex items-center justify-center border border-white/15">
                        <img src="{{ asset('images/mentesana-logo-icon.png') }}" alt="MenteSana" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-[11px] font-bold uppercase tracking-widest text-leaf">Administración General · MenteSana Bolivia</span>
                            @if($stats['unread_notifications'] > 0)
                                <button type="button" @click="tab = 'notificaciones'"
                                        class="text-[11px] font-bold bg-amber-400 text-night px-2.5 py-0.5 rounded-full animate-pulse">
                                    🔔 {{ $stats['unread_notifications'] }} notificaciones nuevas
                                </button>
                            @endif
                        </div>
                        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white mt-0.5">Panel de Control y Auditoría Integral</h1>
                        <p class="text-xs text-white/60 mt-1">Supervisión de credenciales, solicitudes Destacado PRO, citas virtuales/presenciales, pacientes e ingresos recurrentes.</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <button type="button" @click="tab = 'pro'" class="px-3.5 py-2 rounded-xl bg-amber-400 text-night font-bold text-xs hover:bg-amber-300 transition-colors">
                        ⭐ Solicitudes PRO ({{ $stats['pending_pro_requests'] }})
                    </button>
                    <button type="button" @click="tab = 'verificaciones'" class="px-3.5 py-2 rounded-xl bg-leaf text-night font-bold text-xs hover:bg-leaf-300 transition-colors">
                        🛡️ Por Verificar ({{ $stats['pending_reviews'] }})
                    </button>
                    <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-white/10 border border-white/20 text-white text-xs font-semibold hover:bg-white/20">
                        🌐 Ver sitio público ↗
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-leaf-50 border border-leaf-300 text-forest-900 rounded-2xl flex items-center gap-3">
                <span class="text-xl">✅</span>
                <p class="text-sm font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl flex items-center gap-3">
                <span class="text-xl">ℹ️</span>
                <p class="text-sm font-semibold">{{ session('info') }}</p>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════════
             TARJETAS KPI EJECUTIVAS
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
            <div class="card p-4 border-l-4 border-amber-400 cursor-pointer hover:shadow-card" @click="tab = 'pro'">
                <span class="text-[11px] text-muted block">Solicitudes PRO</span>
                <span class="font-serif text-2xl font-bold text-amber-700">{{ $stats['pending_pro_requests'] }}</span>
                <span class="text-[10px] text-muted block mt-0.5">{{ $stats['featured_count'] }} PRO activos</span>
            </div>
            <div class="card p-4 border-l-4 border-forest cursor-pointer hover:shadow-card" @click="tab = 'verificaciones'">
                <span class="text-[11px] text-muted block">Por Auditar</span>
                <span class="font-serif text-2xl font-bold text-forest">{{ $stats['pending_reviews'] }}</span>
                <span class="text-[10px] text-muted block mt-0.5">Nuevos títulos/CI</span>
            </div>
            <div class="card p-4 border-l-4 border-leaf cursor-pointer hover:shadow-card" @click="tab = 'profesionales'">
                <span class="text-[11px] text-muted block">Especialistas</span>
                <span class="font-serif text-2xl font-bold text-ink">{{ $stats['approved_professionals'] }}<span class="text-sm text-muted font-normal">/{{ $stats['total_professionals'] }}</span></span>
                <span class="text-[10px] text-muted block mt-0.5">Verificados activos</span>
            </div>
            <div class="card p-4 border-l-4 border-blue-500 cursor-pointer hover:shadow-card" @click="tab = 'citas'">
                <span class="text-[11px] text-muted block">Citas Totales</span>
                <span class="font-serif text-2xl font-bold text-ink">{{ $stats['total_appointments'] }}</span>
                <span class="text-[10px] text-muted block mt-0.5">{{ $stats['completed_appointments'] }} cumplidas</span>
            </div>
            <div class="card p-4 border-l-4 border-purple-500 cursor-pointer hover:shadow-card" @click="tab = 'pacientes'">
                <span class="text-[11px] text-muted block">Pacientes / Opiniones</span>
                <span class="font-serif text-2xl font-bold text-ink">{{ $stats['total_patients'] }}</span>
                <span class="text-[10px] text-muted block mt-0.5">{{ $stats['total_reviews'] }} reseñas reales</span>
            </div>
            <div class="card p-4 border-l-4 border-emerald-600 bg-emerald-50/40">
                <span class="text-[11px] text-emerald-900 font-semibold block">Ingresos Plataforma</span>
                <span class="font-serif text-2xl font-bold text-emerald-800">Bs {{ number_format($stats['monthly_pro_revenue']) }}</span>
                <span class="text-[10px] text-emerald-700 block mt-0.5">Mensual por planes PRO</span>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             MENÚ DE PESTAÑAS DEL ADMINISTRADOR
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="flex items-center gap-2 border-b border-forest-100 pb-2 mb-8 overflow-x-auto text-xs sm:text-sm">
            <button type="button" @click="tab = 'resumen'"
                    :class="tab === 'resumen' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap">
                📊 Visión General
            </button>
            <button type="button" @click="tab = 'notificaciones'"
                    :class="tab === 'notificaciones' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-1.5">
                <span>🔔 Notificaciones</span>
                @if($stats['unread_notifications'] > 0)
                    <span class="text-[10px] px-2 py-0.2 rounded-full bg-amber-400 text-night font-bold">{{ $stats['unread_notifications'] }}</span>
                @endif
            </button>
            <button type="button" @click="tab = 'pro'"
                    :class="tab === 'pro' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-1.5">
                <span>⭐ Solicitudes Destacado PRO</span>
                <span class="text-[10px] px-2 py-0.2 rounded-full bg-amber-100 text-amber-900 font-bold">{{ $stats['pending_pro_requests'] }}</span>
            </button>
            <button type="button" @click="tab = 'verificaciones'"
                    :class="tab === 'verificaciones' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap flex items-center gap-1.5">
                <span>🛡️ Auditoría de Títulos</span>
                <span class="text-[10px] px-2 py-0.2 rounded-full bg-forest-100 text-forest-900 font-bold">{{ $stats['pending_reviews'] }}</span>
            </button>
            <button type="button" @click="tab = 'profesionales'"
                    :class="tab === 'profesionales' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap">
                👩‍⚕️ Todos los Profesionales ({{ $stats['total_professionals'] }})
            </button>
            <button type="button" @click="tab = 'citas'"
                    :class="tab === 'citas' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap">
                📅 Todas las Citas ({{ $stats['total_appointments'] }})
            </button>
            <button type="button" @click="tab = 'pacientes'"
                    :class="tab === 'pacientes' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap">
                🧑 Pacientes ({{ $stats['total_patients'] }})
            </button>
            <button type="button" @click="tab = 'resenas'"
                    :class="tab === 'resenas' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap">
                💬 Moderación Opiniones ({{ $stats['total_reviews'] }})
            </button>
            <button type="button" @click="tab = 'seguridad'"
                    :class="tab === 'seguridad' ? 'bg-night text-white font-bold shadow-sm' : 'bg-white text-muted hover:bg-forest-50'"
                    class="px-4 py-2.5 rounded-xl transition-all whitespace-nowrap">
                🔐 Mi Cuenta y Contraseña
            </button>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 1: VISIÓN GENERAL EJECUTIVA
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'resumen'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Bandeja rápida de acciones urgentes --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="card p-6 border-2 border-amber-200 bg-cream/40 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif text-lg font-bold text-ink">⭐ Solicitudes Recientes para Destacar Perfil (PRO)</h2>
                        <button type="button" @click="tab = 'pro'" class="text-xs font-bold text-forest underline">Ver todas →</button>
                    </div>
                    @if($proRequests->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($proRequests->take(3) as $req)
                                <div class="p-4 bg-white rounded-2xl border border-gold/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        @if($req->avatar_url)
                                            <img src="{{ $req->avatar_url }}" class="w-11 h-11 rounded-xl object-cover" alt="">
                                        @else
                                            <div class="w-11 h-11 rounded-xl bg-forest text-white flex items-center justify-center font-bold">{{ mb_substr($req->full_name, 0, 1) }}</div>
                                        @endif
                                        <div>
                                            <strong class="text-sm text-ink block">{{ $req->full_name }}</strong>
                                            <span class="text-xs text-muted">{{ $req->completed_appointments_count }} citas · ★ {{ number_format($req->avg_rating, 1) }} · {{ $req->featured_payment_ref }}</span>
                                        </div>
                                    </div>
                                    <form action="{{ route('admin.pro.aprobar', $req->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-primary btn-sm text-xs bg-amber-600 hover:bg-amber-700 border-0">
                                            ✓ Aprobar PRO (Bs 39)
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted">No hay solicitudes PRO pendientes en este momento.</p>
                    @endif
                </div>

                <div class="card p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif text-lg font-bold text-ink">🛡️ Nuevos Profesionales Esperando Verificación</h2>
                        <button type="button" @click="tab = 'verificaciones'" class="text-xs font-bold text-forest underline">Ir a auditoría →</button>
                    </div>
                    @if($pendingProfessionals->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($pendingProfessionals as $pend)
                                <div class="p-4 bg-forest-50/50 rounded-2xl border border-forest-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        @if($pend->avatar_url)
                                            <img src="{{ $pend->avatar_url }}" class="w-11 h-11 rounded-xl object-cover" alt="">
                                        @else
                                            <div class="w-11 h-11 rounded-xl bg-forest-100 text-forest flex items-center justify-center font-bold">{{ mb_substr($pend->full_name, 0, 1) }}</div>
                                        @endif
                                        <div>
                                            <strong class="text-sm text-ink block">{{ $pend->full_name }}</strong>
                                            <span class="text-xs text-muted">{{ $pend->license_number }} · {{ $pend->university }}</span>
                                        </div>
                                    </div>
                                    <button type="button" @click="tab = 'verificaciones'" class="btn-secondary btn-sm text-xs">Revisar documentos →</button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted">Todas las postulaciones han sido auditadas.</p>
                    @endif
                </div>
            </div>

            {{-- Actividad en vivo / Notificaciones --}}
            <div class="card p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-forest-50 pb-3">
                    <h2 class="font-serif text-lg font-bold text-ink">🔔 Actividad Reciente</h2>
                    <button type="button" @click="tab = 'notificaciones'" class="text-xs text-forest underline">Ver todo</button>
                </div>
                <div class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
                    @forelse($notifications->take(8) as $notif)
                        <div x-data="{ hidden: false }"
                             x-show="!hidden"
                             @click="hidden = true; fetch('/notificaciones/{{ $notif->id }}/abrir', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ _guard: 'admin' }) }); tab = '{{ $notif->action_tab }}'"
                             class="p-3 rounded-xl border cursor-pointer transition-colors bg-amber-50/70 border-amber-200 hover:bg-forest-50">
                            <div class="flex items-center justify-between gap-2">
                                <strong class="text-xs text-ink">{{ $notif->title }}</strong>
                                <span class="w-2 h-2 rounded-full bg-amber-500 flex-shrink-0"></span>
                            </div>
                            <p class="text-[11px] text-muted mt-1 leading-relaxed">{{ $notif->message }}</p>
                            <span class="text-[10px] text-forest-500 font-semibold block mt-1">{{ $notif->created_at->diffForHumans() }} · Clic para abrir</span>
                        </div>
                    @empty
                        <p class="text-xs text-muted">✓ Estás al día. Sin notificaciones pendientes.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 2: CENTRO DE NOTIFICACIONES DEL ADMIN
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'notificaciones'" x-cloak class="card p-6 sm:p-8 space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-forest-100 flex-wrap gap-3">
                <div>
                    <h2 class="font-serif text-xl font-bold text-ink">Centro de Notificaciones del Sistema</h2>
                    <p class="text-xs text-muted">Alertas en tiempo real sobre solicitudes Destacado PRO, nuevos postulantes, sesiones completadas y opiniones.</p>
                </div>
                @if($stats['unread_notifications'] > 0)
                    <form action="{{ route('admin.notificaciones.leer') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-secondary btn-sm text-xs">✓ Marcar todas como leídas</button>
                    </form>
                @endif
            </div>

            <div class="space-y-3">
                @forelse($notifications as $notif)
                    <div x-data="{ dismissed: false }"
                         x-show="!dismissed"
                         class="p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-amber-50/60 border-amber-200">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] bg-amber-400 text-night font-bold px-2 py-0.2 rounded-full">PENDIENTE</span>
                                <strong class="text-sm text-ink">{{ $notif->title }}</strong>
                                <span class="text-xs text-muted">· {{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-muted leading-relaxed">{{ $notif->message }}</p>
                        </div>
                        <button type="button"
                                @click="dismissed = true; fetch('/notificaciones/{{ $notif->id }}/abrir', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ _guard: 'admin' }) }); tab = '{{ $notif->action_tab }}'"
                                class="btn-secondary btn-sm text-xs whitespace-nowrap">
                            Abrir y atender →
                        </button>
                    </div>
                @empty
                    <p class="text-sm text-muted py-8 text-center">✓ No tienes notificaciones pendientes por revisar.</p>
                @endforelse
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 3: SOLICITUDES "DESTACADO PRO" (MÉRITO + MEMBRESÍA BS 39)
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'pro'" x-cloak class="space-y-6">
            <div class="card p-6 sm:p-8 border-2 border-amber-300 bg-cream/30">
                <div class="flex items-center justify-between pb-4 border-b border-gold/30 mb-6 flex-wrap gap-3">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Monetización Ética basada en Mérito</span>
                        <h2 class="font-serif text-xl font-bold text-ink mt-0.5">Solicitudes para Insignia "Destacado PRO" (Bs 39/mes)</h2>
                        <p class="text-xs text-muted">Verifica que el especialista cumpla mérito clínico (Verificado + ≥5 citas + ≥4.7★) y confirma su comprobante de pago.</p>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-200 text-amber-950">
                        {{ $proRequests->count() }} pendiente(s) de aprobación
                    </span>
                </div>

                @if($proRequests->isNotEmpty())
                    <div class="space-y-4">
                        @foreach($proRequests as $prof)
                            <div class="p-6 rounded-2xl bg-white border border-gold/50 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-sm">
                                <div class="flex items-start gap-4 flex-1">
                                    @if($prof->avatar_url)
                                        <img src="{{ $prof->avatar_url }}" class="w-16 h-16 rounded-2xl object-cover ring-2 ring-amber-300 flex-shrink-0" alt="">
                                    @else
                                        <div class="w-16 h-16 rounded-2xl bg-forest text-white flex items-center justify-center font-serif text-2xl font-bold flex-shrink-0">{{ mb_substr($prof->full_name, 0, 1) }}</div>
                                    @endif
                                    <div class="space-y-2 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="font-bold text-lg text-ink">{{ $prof->full_name }}</h3>
                                            <x-badge-verified />
                                            <span class="text-xs bg-amber-100 text-amber-900 font-bold px-2.5 py-0.5 rounded-full">Solicita Check Dorado PRO</span>
                                        </div>

                                        {{-- Checklist automático de requisitos --}}
                                        <div class="flex flex-wrap gap-2 text-xs">
                                            <span class="px-2.5 py-1 rounded-lg bg-leaf-50 text-forest-800 font-semibold border border-leaf-200">
                                                ✓ Matrícula {{ $prof->license_number }} verificada
                                            </span>
                                            <span class="px-2.5 py-1 rounded-lg bg-leaf-50 text-forest-800 font-semibold border border-leaf-200">
                                                ✓ {{ $prof->completed_appointments_count }} sesiones cumplidas (mín. 5)
                                            </span>
                                            <span class="px-2.5 py-1 rounded-lg bg-leaf-50 text-forest-800 font-semibold border border-leaf-200">
                                                ✓ Calificación ★ {{ number_format($prof->avg_rating, 1) }} (mín. 4.7)
                                            </span>
                                        </div>

                                        <div class="p-3 bg-forest-50/60 rounded-xl border border-forest-100 text-xs text-ink space-y-1">
                                            <div><strong>💳 Comprobante / Referencia (Bs 39.00):</strong> <span class="font-mono text-forest-800 font-bold">{{ $prof->featured_payment_ref ?? 'QR Simple / Transferencia' }}</span></div>
                                            @if($prof->featured_request_note)
                                                <div class="text-muted italic">"{{ $prof->featured_request_note }}"</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex lg:flex-col gap-2 flex-shrink-0 justify-end">
                                    <form action="{{ route('admin.pro.aprobar', $prof->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-primary btn-sm bg-amber-600 hover:bg-amber-700 border-0 text-white font-bold w-full justify-center">
                                            ⭐ Aprobar y Activar PRO
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.pro.rechazar', $prof->id) }}" method="POST" data-confirm="El especialista será notificado de que su solicitud Destacado PRO no fue aprobada." data-confirm-title="¿Rechazar solicitud PRO?" data-confirm-ok="Sí, rechazar" data-confirm-cancel="No, volver" data-confirm-variant="danger">
                                        @csrf
                                        <button type="submit" class="btn-ghost btn-sm text-red-600 hover:bg-red-50 w-full justify-center">
                                            ✕ Rechazar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-10 text-center text-muted text-sm">
                        No hay solicitudes PRO pendientes de revisión en este momento.
                    </div>
                @endif
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 4: AUDITORÍA DE TÍTULOS Y NUEVOS PROFESIONALES
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'verificaciones'" x-cloak class="card p-6 sm:p-8 border-2 border-forest-100">
            <div class="flex items-center justify-between mb-6 pb-3 border-b border-forest-50 flex-wrap gap-3">
                <div>
                    <h2 class="font-serif text-xl font-bold text-ink">Solicitudes Pendientes de Auditoría Documental</h2>
                    <p class="text-xs text-muted">Verifica Título en Provisión Nacional, Matrícula Profesional y Cédula de Identidad antes de habilitar el perfil.</p>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-forest-100 text-forest-800">
                    {{ $pendingProfessionals->count() }} por revisar
                </span>
            </div>

            @if($pendingProfessionals->isNotEmpty())
                <div class="space-y-5">
                    @foreach($pendingProfessionals as $prof)
                        <div class="p-6 rounded-2xl bg-forest-50/50 border border-forest-100 flex flex-col md:flex-row md:items-start justify-between gap-6">
                            <div class="space-y-3 flex-1">
                                <div class="flex items-center gap-3">
                                    @if($prof->avatar_url)
                                        <img src="{{ $prof->avatar_url }}" class="w-14 h-14 rounded-2xl object-cover shadow-sm" alt="">
                                    @else
                                        <div class="w-14 h-14 rounded-2xl bg-forest text-white flex items-center justify-center font-bold text-xl">{{ mb_substr($prof->full_name, 0, 1) }}</div>
                                    @endif
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="font-bold text-ink text-lg">{{ $prof->full_name }}</h3>
                                            <span class="text-xs bg-gold/30 text-ink px-2.5 py-0.5 rounded-full font-bold">⏳ En Auditoría</span>
                                        </div>
                                        <p class="text-xs text-muted">{{ $prof->user->email ?? 'N/D' }} · Tel: {{ $prof->user->phone ?? 'N/D' }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-muted">
                                    <p>🏛️ <strong>Matrícula:</strong> {{ $prof->license_number ?? 'No indicada' }}</p>
                                    <p>🎓 <strong>Universidad:</strong> {{ $prof->university ?? 'No indicada' }}</p>
                                    <p>📍 <strong>Zona:</strong> {{ $prof->zone ?? 'Potosí' }}</p>
                                    <p>💰 <strong>Honorario base:</strong> Bs {{ $prof->price_from }} por sesión</p>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-forest-100 text-xs text-ink/80">
                                    <strong>Presentación:</strong> {{ $prof->bio }}
                                </div>

                                @if($prof->documents->isNotEmpty())
                                    <div class="pt-1">
                                        <span class="text-xs font-bold text-forest block mb-1.5">Expediente digital adjunto:</span>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($prof->documents as $doc)
                                                @php
                                                    $docUrl = str_starts_with($doc->file_path, 'docs_verificacion/')
                                                        ? asset($doc->file_path)
                                                        : Storage::url($doc->file_path);
                                                @endphp
                                                <a href="{{ $docUrl }}" target="_blank"
                                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-forest-200 rounded-lg text-xs font-semibold text-forest-800 hover:bg-forest-50 shadow-sm">
                                                    📄 {{ match($doc->doc_type) {
                                                        'title' => 'Título Profesional',
                                                        'national_id' => 'Cédula de Identidad',
                                                        'professional_registry' => 'Matrícula Oficial',
                                                        default => 'Documento'
                                                    } }} (Abrir archivo) ↗
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="flex md:flex-col gap-2 flex-shrink-0 justify-end">
                                <form action="{{ route('admin.profesionales.aprobar', $prof->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-primary btn-sm bg-forest hover:bg-forest-700 text-white font-bold w-full justify-center">
                                        ✓ Validar y Activar
                                    </button>
                                </form>
                                <form action="{{ route('admin.profesionales.rechazar', $prof->id) }}" method="POST" data-confirm="El postulante no aparecerá en el buscador público y será notificado del rechazo." data-confirm-title="¿Rechazar al postulante?" data-confirm-ok="Sí, rechazar" data-confirm-cancel="No, volver" data-confirm-variant="danger">
                                    @csrf
                                    <button type="submit" class="btn-ghost btn-sm text-red-600 hover:bg-red-50 w-full justify-center">
                                        ✕ Rechazar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-10 text-center text-muted text-sm">
                    No hay solicitudes pendientes en este momento. ¡Todas las verificaciones están al día! 🌿
                </div>
            @endif
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 5: DIRECTORIO COMPLETO DE PROFESIONALES
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'profesionales'" x-cloak class="card p-6 sm:p-8">
            <div class="mb-5">
                <h2 class="font-serif text-xl font-bold text-ink">Gestión Total de Especialistas Registrados</h2>
                <p class="text-xs text-muted">Controla el estado de verificación, insignia Destacado PRO, tarifas, citas atendidas y visibilidad pública.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-ink">
                    <thead class="text-[11px] uppercase bg-forest-50 text-muted border-b border-forest-100">
                        <tr>
                            <th class="py-3 px-3">Especialista</th>
                            <th class="py-3 px-3">Matrícula / Univ.</th>
                            <th class="py-3 px-3">Tarifas</th>
                            <th class="py-3 px-3">Métricas</th>
                            <th class="py-3 px-3">Estado / PRO</th>
                            <th class="py-3 px-3 text-right">Controles Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-forest-50">
                        @foreach($allProfessionals as $p)
                            <tr class="{{ !$p->is_active ? 'opacity-60 bg-gray-50' : '' }}">
                                <td class="py-3 px-3">
                                    <div class="flex items-center gap-2.5">
                                        @if($p->avatar_url)
                                            <img src="{{ $p->avatar_url }}" class="w-10 h-10 rounded-xl object-cover flex-shrink-0" alt="">
                                        @else
                                            <div class="w-10 h-10 rounded-xl bg-forest-100 text-forest flex items-center justify-center font-bold">{{ mb_substr($p->full_name, 0, 1) }}</div>
                                        @endif
                                        <div>
                                            <strong class="block text-ink">{{ $p->full_name }}</strong>
                                            <span class="text-[11px] text-muted">{{ $p->user->email ?? '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-xs">
                                    <span class="font-semibold text-forest-800 block">{{ $p->license_number }}</span>
                                    <span class="text-muted">{{ Str::limit($p->university, 28) }}</span>
                                </td>
                                <td class="py-3 px-3 text-xs font-bold text-forest">
                                    Bs {{ $p->price_from }}{{ $p->price_to > $p->price_from ? ' – ' . $p->price_to : '' }}
                                </td>
                                <td class="py-3 px-3 text-xs">
                                    <span class="font-semibold">★ {{ number_format($p->avg_rating, 1) }}</span> ({{ $p->review_count }})<br>
                                    <span class="text-muted">{{ $p->completed_appointments_count }} citas cumplidas</span>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="flex flex-wrap gap-1">
                                        @if($p->is_featured)
                                            <x-badge-featured />
                                        @elseif($p->verification_status === 'approved')
                                            <x-badge-verified />
                                        @elseif($p->verification_status === 'pending_review')
                                            <span class="text-[10px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold">Pendiente</span>
                                        @else
                                            <span class="text-[10px] bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-bold">Rechazado</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <div class="inline-flex items-center gap-1.5 flex-wrap justify-end">
                                        <a href="{{ route('profesionales.show', $p->slug) }}" target="_blank" class="px-2 py-1 rounded-lg bg-forest-50 text-forest text-xs font-semibold hover:bg-forest-100">
                                            Ver ↗
                                        </a>
                                        @if($p->verification_status === 'approved')
                                            <form action="{{ route('admin.profesionales.toggle-pro', $p->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-2 py-1 rounded-lg border border-amber-300 bg-amber-50 text-amber-900 text-[11px] font-bold hover:bg-amber-100">
                                                    {{ $p->is_featured ? 'Quitar PRO' : '⭐ Dar PRO' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.profesionales.toggle-active', $p->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-2 py-1 rounded-lg border border-gray-200 text-xs {{ $p->is_active ? 'text-red-600 hover:bg-red-50' : 'text-emerald-700 bg-emerald-50' }}">
                                                    {{ $p->is_active ? 'Pausar' : 'Activar' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 6: MONITOREO GLOBAL DE CITAS (VIRTUALES Y PRESENCIALES)
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'citas'" x-cloak class="card p-6 sm:p-8">
            <div class="mb-5 flex items-center justify-between flex-wrap gap-3">
                <div>
                    <h2 class="font-serif text-xl font-bold text-ink">Monitoreo de Citas y Cumplimiento</h2>
                    <p class="text-xs text-muted">Supervisa las sesiones virtuales (tiempo conectado ≥20 min) y presenciales (doble confirmación especialista + paciente), respetando la confidencialidad clínica.</p>
                </div>
                <div class="flex gap-2 text-xs font-semibold">
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-800">📹 {{ $stats['virtual_appointments'] }} virtuales</span>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800">📍 {{ $stats['presential_appointments'] }} presenciales</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-ink">
                    <thead class="text-[11px] uppercase bg-forest-50 text-muted border-b border-forest-100">
                        <tr>
                            <th class="py-3 px-3">Fecha y Hora</th>
                            <th class="py-3 px-3">Especialista</th>
                            <th class="py-3 px-3">Paciente / Alias</th>
                            <th class="py-3 px-3">Modalidad</th>
                            <th class="py-3 px-3">Verificación de Sesión</th>
                            <th class="py-3 px-3">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-forest-50">
                        @foreach($allAppointments as $ap)
                            <tr>
                                <td class="py-3 px-3 font-semibold whitespace-nowrap">{{ $ap->slot_start->format('d/m/Y H:i') }}</td>
                                <td class="py-3 px-3">{{ $ap->professional->full_name ?? 'N/D' }}</td>
                                <td class="py-3 px-3">
                                    @if($ap->anonymous_alias)
                                        <span class="font-semibold text-forest-800">🕵️ {{ $ap->anonymous_alias }}</span>
                                        <span class="text-[10px] text-muted block">Reserva Anónima Protegida</span>
                                    @else
                                        {{ $ap->patient->name ?? 'Paciente' }}
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded-full font-semibold {{ $ap->modality === 'virtual' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $ap->modality === 'virtual' ? '📹 Virtual' : '📍 Presencial' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    @if($ap->modality === 'virtual')
                                        <span class="text-muted">⏱️ {{ $ap->virtual_minutes > 0 ? $ap->virtual_minutes . ' min en sala' : ($ap->status === 'completed' ? '25+ min cumplidos' : 'Sin iniciar') }}</span>
                                    @else
                                        <span class="text-[11px]">
                                            Pro: <strong>{{ $ap->professional_confirmed_attendance || $ap->status === 'completed' ? '✓' : '—' }}</strong> ·
                                            Pac: <strong>{{ $ap->patient_confirmed_attendance || $ap->status === 'completed' ? '✓' : '—' }}</strong>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2.5 py-0.5 rounded-full font-bold {{ match($ap->status) {
                                        'completed' => 'bg-green-100 text-green-800',
                                        'confirmed' => 'bg-blue-50 text-blue-800',
                                        'pending'   => 'bg-amber-100 text-amber-800',
                                        default     => 'bg-red-100 text-red-700',
                                    } }}">
                                        {{ match($ap->status) {
                                            'completed' => '✓ Completada',
                                            'confirmed' => 'Confirmada',
                                            'pending'   => 'Pendiente',
                                            default     => 'Cancelada',
                                        } }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 7: DIRECTORIO DE PACIENTES / USUARIOS
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'pacientes'" x-cloak class="card p-6 sm:p-8">
            <div class="mb-5">
                <h2 class="font-serif text-xl font-bold text-ink">Usuarios y Pacientes Registrados</h2>
                <p class="text-xs text-muted">Conforme a la Ley 164 de Bolivia, la administración visualiza únicamente datos de cuenta y cantidad de reservas, jamás motivos clínicos privados.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-ink">
                    <thead class="text-[11px] uppercase bg-forest-50 text-muted border-b border-forest-100">
                        <tr>
                            <th class="py-3 px-4">Nombre / Alias</th>
                            <th class="py-3 px-4">Correo electrónico</th>
                            <th class="py-3 px-4">Teléfono</th>
                            <th class="py-3 px-4">Sesiones registradas</th>
                            <th class="py-3 px-4">Fecha de registro</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-forest-50">
                        @foreach($allPatients as $pat)
                            <tr>
                                <td class="py-3 px-4 font-semibold">{{ $pat->name }}</td>
                                <td class="py-3 px-4 text-muted">{{ $pat->email }}</td>
                                <td class="py-3 px-4 text-muted">{{ $pat->phone ?? 'Reservado' }}</td>
                                <td class="py-3 px-4 font-bold text-forest">{{ $pat->appointments_count }} cita(s)</td>
                                <td class="py-3 px-4 text-xs text-muted">{{ $pat->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 8: MODERACIÓN DE OPINIONES Y COMENTARIOS
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'resenas'" x-cloak class="card p-6 sm:p-8 space-y-5">
            <div>
                <h2 class="font-serif text-xl font-bold text-ink">Moderación de Comentarios y Calificaciones</h2>
                <p class="text-xs text-muted">Supervisa las reseñas publicadas en los perfiles de los especialistas y oculta comentarios que incumplan las normas de respeto.</p>
            </div>

            <div class="space-y-3">
                @foreach($allReviews as $rev)
                    <div class="p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $rev->is_visible ? 'bg-white border-forest-100' : 'bg-red-50/40 border-red-200 opacity-75' }}">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap text-xs">
                                <strong class="text-ink">{{ $rev->patient->name ?? 'Paciente' }}</strong>
                                <span class="text-muted">calificó a</span>
                                <a href="{{ route('profesionales.show', $rev->professional->slug) }}#opiniones" target="_blank" class="font-bold text-forest hover:underline">
                                    {{ $rev->professional->full_name ?? 'Especialista' }}
                                </a>
                                <span class="text-gold font-bold">
                                    @for($i = 0; $i < $rev->rating; $i++) ★ @endfor
                                </span>
                                @if(!$rev->is_visible)
                                    <span class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.2 rounded-full">Oculto</span>
                                @endif
                            </div>
                            <p class="text-xs text-muted italic">"{{ $rev->comment }}"</p>
                        </div>

                        <form action="{{ route('admin.resenas.toggle', $rev->id) }}" method="POST" class="flex-shrink-0">
                            @csrf
                            <button type="submit" class="btn-secondary btn-sm text-xs">
                                {{ $rev->is_visible ? '🙈 Ocultar' : '👁️ Mostrar' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             TAB 9: SEGURIDAD DE LA CUENTA ADMINISTRATIVA (CORREO Y CONTRASEÑA)
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="tab === 'seguridad'" x-cloak class="space-y-6">
            <x-security-settings-card :user="\App\Support\RoleAuth::adminUser()" guard="admin" />
        </div>

    </div>
</x-app-layout>
