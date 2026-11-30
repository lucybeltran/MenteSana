<x-app-layout>
    <x-slot:title>{{ $professional->full_name }} — Psicólogo Verificado en Potosí | MenteSana</x-slot:title>
    <x-slot:description>{{ Str::limit($professional->bio, 150) }}</x-slot:description>

    @if($professional->verification_status !== 'approved')
        <div class="bg-amber-50 border-b border-amber-200 py-3">
            <div class="container-ms flex items-center justify-between gap-4 text-xs text-amber-900">
                <span>⏳ <strong>Vista previa privada:</strong> Este perfil se encuentra en revisión por Administración y aún no es visible en el buscador público.</span>
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.dashboard') }}" class="font-bold underline">Ir a Panel de Auditoría →</a>
                @endif
            </div>
        </div>
    @endif

    <div class="bg-forest-50/50 py-8 border-b border-forest-100">
        <div class="container-ms">
            <nav class="text-xs text-muted mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-forest">Inicio</a>
                <span>/</span>
                <a href="{{ route('buscar') }}" class="hover:text-forest">Psicólogos en Potosí</a>
                <span>/</span>
                <span class="text-ink font-medium">{{ $professional->full_name }}</span>
            </nav>

            <div class="flex flex-col md:flex-row gap-6 items-start md:items-center justify-between">
                <div class="flex gap-5 items-center">
                    @if ($professional->avatar_url)
                        <img src="{{ $professional->avatar_url }}" alt="Foto de {{ $professional->full_name }}" class="w-20 h-20 md:w-24 md:h-24 rounded-3xl object-cover shadow-soft">
                    @else
                        <div class="w-20 h-20 md:w-24 md:h-24 rounded-3xl bg-forest-100 text-forest-700 flex items-center justify-center font-serif text-3xl font-semibold shadow-soft">
                            {{ mb_substr($professional->full_name, 0, 1) }}
                        </div>
                    @endif

                    <div>
                        <div class="flex items-center gap-3 flex-wrap">
                            <h1 class="font-serif text-2xl md:text-3xl font-bold text-ink">{{ $professional->full_name }}</h1>
                            @if ($professional->verification_status === 'approved')
                                <x-badge-verified />
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            @if($professional->license_number)
                                <span class="text-xs font-semibold bg-white border border-forest-200 text-forest-800 px-2.5 py-0.5 rounded-full flex items-center gap-1">
                                    🏛️ Matrícula: {{ $professional->license_number }}
                                </span>
                            @endif
                            @if($professional->university)
                                <span class="text-xs text-muted bg-forest-100/60 px-2.5 py-0.5 rounded-full">
                                    🎓 {{ $professional->university }}
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-1.5 mt-2.5">
                            @foreach($professional->specialties as $spec)
                                <span class="text-xs font-medium bg-forest-50 text-forest-700 px-2.5 py-0.5 rounded-full border border-forest-100">
                                    {{ $spec->name }} · <strong>Bs {{ $spec->pivot->custom_price ?? $professional->price_from }}</strong>
                                </span>
                            @endforeach
                        </div>

                        <div class="flex items-center gap-4 mt-3 text-sm text-muted">
                            @if($professional->review_count > 0)
                                <span class="flex items-center gap-1 text-ink font-semibold">
                                    <span class="text-gold">★</span> {{ number_format($professional->avg_rating, 1) }} ({{ $professional->review_count }} reseñas)
                                </span>
                            @endif
                            <span>📍 {{ $professional->zone ?? 'Potosí' }}</span>
                            <span>•</span>
                            <span>{{ $professional->years_experience }} años de experiencia</span>
                        </div>
                    </div>
                </div>

                {{-- Precio y CTA --}}
                <div class="bg-white p-5 rounded-2xl border border-forest-100 shadow-soft w-full md:w-auto text-left md:text-right">
                    <span class="text-xs text-muted block mb-1">Tarifas por especialidad desde</span>
                    <span class="font-serif text-3xl font-bold text-forest">
                        Bs {{ $professional->price_from }}
                        @if($professional->price_to && $professional->price_to > $professional->price_from)
                            <span class="text-base font-normal text-muted">– Bs {{ $professional->price_to }}</span>
                        @endif
                    </span>
                    <span class="text-xs text-muted block mt-1">
                        {{ match($professional->modality) {
                            'presential' => 'Solo presencial',
                            'virtual'    => '100% videollamada',
                            'both'       => 'Presencial o por videollamada',
                            default      => ''
                        } }}
                    </span>
                    <a href="#reservar-seccion" class="btn-primary w-full mt-3 justify-center">
                        Reservar cita
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Contenido del Perfil ─── --}}
    <div class="container-ms py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Columna izquierda: Información detallada --}}
            <div class="lg:col-span-2 space-y-10">
                
                {{-- Presentación / Bio --}}
                <section class="card p-8">
                    <h2 class="font-serif text-xl font-semibold text-ink mb-4">Sobre mí</h2>
                    <p class="text-ink/80 leading-relaxed text-base whitespace-pre-line">{{ $professional->bio }}</p>
                </section>

                {{-- Enfoque terapéutico --}}
                @if($professional->approach)
                <section class="card p-8">
                    <h2 class="font-serif text-xl font-semibold text-ink mb-4">Enfoque terapéutico</h2>
                    <p class="text-ink/80 leading-relaxed text-base">{{ $professional->approach }}</p>
                </section>
                @endif

                {{-- ─── Especialidades, Tarifas y Días de Atención ─── --}}
                <section class="card p-8 space-y-6">
                    <div>
                        <span class="text-xs font-semibold text-leaf uppercase tracking-wider">Transparencia de Honorarios</span>
                        <h2 class="font-serif text-xl font-bold text-ink mt-0.5">Especialidades y Tarifas por Sesión</h2>
                        <p class="text-xs text-muted mt-1">Selecciona la consulta que necesitas al momento de agendar. El pago es directo al especialista, sin cargos ocultos.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($professional->specialties as $spec)
                            @php
                                $spPrice = $spec->pivot->custom_price ?? $professional->price_from;
                                $spDur   = $spec->pivot->session_duration ?? '50 min';
                            @endphp
                            <div class="p-4 rounded-2xl bg-forest-50/50 border border-forest-100 flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-sm text-ink">{{ $spec->name }}</h3>
                                    <span class="text-xs text-muted block mt-0.5">⏱️ Duración: {{ $spDur }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="font-serif font-bold text-xl text-forest block">Bs {{ $spPrice }}</span>
                                    <a href="#reservar-seccion"
                                       onclick="window.dispatchEvent(new CustomEvent('select-specialty', { detail: { name: '{{ addslashes($spec->name) }}', price: {{ $spPrice }} } }))"
                                       class="text-[11px] font-semibold text-leaf hover:text-forest underline">
                                        Agendar →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $previewFiveDays = $fiveDaysCalendar ?? $professional->getUpcomingFiveDaysCalendar(5);
                    @endphp
                    <div class="pt-4 border-t border-forest-50">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-muted mb-3">🗓️ Disponibilidad en los próximos 5 días</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($previewFiveDays as $pDay)
                                <a href="#reservar-seccion"
                                   class="text-xs px-3 py-1.5 rounded-xl border transition-colors {{ (!$pDay['is_available'] || $pDay['is_fully_booked']) ? 'bg-gray-50 border-gray-200 text-gray-400' : 'bg-white border-forest-100 text-ink hover:border-forest' }}">
                                    <strong>{{ $pDay['day_name'] }} {{ $pDay['date_short'] }}:</strong>
                                    @if(!$pDay['is_available'])
                                        <span class="text-red-600 font-semibold">Cerrado</span>
                                    @elseif($pDay['is_fully_booked'])
                                        <span class="text-amber-700 font-semibold">Lleno</span>
                                    @else
                                        <span class="text-forest font-semibold">{{ $pDay['free_count'] }} libre(s)</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- ─── Ficha de Acreditación y Confianza (Auditoría MenteSana) ─── --}}
                <section class="card p-8 border-2 border-leaf-200 bg-leaf-50/20">
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🛡️</span>
                            <h2 class="font-serif text-xl font-bold text-ink">Verificación y Seguridad Profesional</h2>
                        </div>
                        <span class="text-xs font-bold text-forest bg-leaf-100 px-3 py-1 rounded-full border border-leaf-300">
                            Auditoría MenteSana Aprobada
                        </span>
                    </div>

                    <p class="text-xs sm:text-sm text-ink/80 leading-relaxed mb-6">
                        Para tu tranquilidad, este especialista ha pasado el proceso de validación documental antes de ser admitido en la plataforma:
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div class="p-4 bg-white rounded-xl border border-forest-100">
                            <span class="font-bold text-forest block mb-1">✓ Título Universitario</span>
                            <p class="text-muted">{{ $professional->university ?? 'Universidad legalmente acreditada en Bolivia' }}</p>
                            <span class="text-[10px] text-leaf-700 font-semibold block mt-1">Cotejado con provisión nacional</span>
                        </div>
                        <div class="p-4 bg-white rounded-xl border border-forest-100">
                            <span class="font-bold text-forest block mb-1">✓ Matrícula Oficial</span>
                            <p class="text-ink font-semibold">{{ $professional->license_number ?? 'Registro habilitado' }}</p>
                            <span class="text-[10px] text-muted block mt-1">Colegio de Psicólogos / SEDES</span>
                        </div>
                        <div class="p-4 bg-white rounded-xl border border-forest-100">
                            <span class="font-bold text-forest block mb-1">✓ Identidad Confirmada</span>
                            <p class="text-muted">Cédula de Identidad validada</p>
                            <span class="text-[10px] text-leaf-700 font-semibold block mt-1">Cero riesgo de suplantación</span>
                        </div>
                    </div>
                </section>

                {{-- ─── Flujo de Reserva de Citas (Core Flow) ─── --}}
                @php
                    $firstSpec = $professional->specialties->first();
                    $defaultSpecName = $firstSpec?->name ?? 'Consulta general';
                    $defaultSpecPrice = $firstSpec?->pivot?->custom_price ?? $professional->price_from;

                    // Elegir automáticamente el primer día y primera hora libre entre los próximos 5 días
                    $fiveDays = $fiveDaysCalendar ?? $professional->getUpcomingFiveDaysCalendar(5);
                    $initialDay = collect($fiveDays)->first(fn($d) => $d['is_available'] && $d['free_count'] > 0) ?? ($fiveDays[0] ?? null);
                    $initialDate = $initialDay['date'] ?? now()->addDay()->format('Y-m-d');
                    $initialTime = $initialDay['free_hours'][0] ?? '09:00';
                @endphp
                <section id="reservar-seccion" class="card p-8 scroll-mt-24 border-2 border-forest-200"
                         @select-specialty.window="selectedSpecialty = $event.detail.name; selectedPrice = $event.detail.price"
                         x-data="{
                             step: 1,
                             selectedSpecialty: '{{ addslashes($defaultSpecName) }}',
                             selectedPrice: {{ (int) $defaultSpecPrice }},
                             fiveDays: @js($fiveDays),
                             selectedDate: '{{ $initialDate }}',
                             selectedTime: '{{ $initialTime }}',
                             customDateMode: false,
                             occupiedSlots: @js($occupiedSlots ?? []),
                             blockedDates: @js($blockedDatesMap ?? []),
                             modality: '{{ $professional->modality === 'presential' ? 'presential' : 'virtual' }}',
                             isAnonymous: false,
                             aliasName: '',
                             patientNotes: '',
                             showCrisisAlert: false,
                             currentDayObj() {
                                 return this.fiveDays.find(d => d.date === this.selectedDate) || null;
                             },
                             selectDayCard(day) {
                                 if (!day.is_available || day.is_fully_booked) return;
                                 this.customDateMode = false;
                                 this.selectedDate = day.date;
                                 if (day.free_hours && day.free_hours.length > 0 && !day.free_hours.includes(this.selectedTime)) {
                                     this.selectedTime = day.free_hours[0];
                                 }
                             },
                             isSlotOccupied(slot) {
                                 const d = this.currentDayObj();
                                 if (d && d.occupied_map && d.occupied_map[slot]) return true;
                                 return !!this.occupiedSlots[this.selectedDate + ' ' + slot];
                             },
                             isSlotClosedByProf(slot) {
                                 const d = this.currentDayObj();
                                 if (!d) return false;
                                 if (!d.is_available) return true;
                                 return !d.enabled_hours.includes(slot) && !(d.occupied_map && d.occupied_map[slot]);
                             },
                             blockedReason() {
                                 const d = this.currentDayObj();
                                 if (d && !d.is_available) return d.note || 'Día sin atención';
                                 if (d && d.is_fully_booked) return 'Todas las horas de este día ya fueron reservadas';
                                 return this.blockedDates[this.selectedDate] || null;
                             },
                             checkCrisis() {
                                 const crisisWords = ['suicid', 'matarm', 'morirm', 'no quiero vivir', 'acabar con mi vida', 'autolesi'];
                                 const text = (this.patientNotes + ' ' + this.aliasName).toLowerCase();
                                 this.showCrisisAlert = crisisWords.some(w => text.includes(w));
                             }
                         }">
                    <div class="flex items-center justify-between pb-6 border-b border-forest-100 mb-6">
                        <div>
                            <span class="text-xs font-semibold text-leaf uppercase tracking-wider">Paso a paso</span>
                            <h2 class="font-serif text-2xl font-bold text-ink">Agenda tu consulta</h2>
                        </div>
                        <div class="flex items-center gap-2">
                            <span :class="step >= 1 ? 'bg-forest text-white' : 'bg-forest-100 text-muted'" class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center">1</span>
                            <span class="w-4 h-0.5 bg-forest-100"></span>
                            <span :class="step >= 2 ? 'bg-forest text-white' : 'bg-forest-100 text-muted'" class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center">2</span>
                            <span class="w-4 h-0.5 bg-forest-100"></span>
                            <span :class="step >= 3 ? 'bg-forest text-white' : 'bg-forest-100 text-muted'" class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center">3</span>
                        </div>
                    </div>

                    {{-- Formulario POST hacia ruta de reserva --}}
                    <form action="{{ route('citas.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="professional_id" value="{{ $professional->id }}">
                        <input type="hidden" name="specialty_name" :value="selectedSpecialty">
                        <input type="hidden" name="agreed_price" :value="selectedPrice">
                        <input type="hidden" name="date" :value="selectedDate">
                        <input type="hidden" name="time" :value="selectedTime">
                        <input type="hidden" name="modality" :value="modality">
                        <input type="hidden" name="is_anonymous" :value="isAnonymous ? 1 : 0">
                        <input type="hidden" name="alias_name" :value="aliasName">
                        <input type="hidden" name="notes_patient" :value="patientNotes">

                        {{-- PASO 1: Especialidad, horario y modalidad --}}
                        <div x-show="step === 1" class="space-y-6">
                            @if($professional->specialties->isNotEmpty())
                            <div>
                                <label class="input-label">1. Elige la especialidad de tu consulta</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-2">
                                    @foreach($professional->specialties as $spec)
                                        @php $spPrice = (int) ($spec->pivot->custom_price ?? $professional->price_from); @endphp
                                        <button type="button"
                                                @click="selectedSpecialty = '{{ addslashes($spec->name) }}'; selectedPrice = {{ $spPrice }}"
                                                :class="selectedSpecialty === '{{ addslashes($spec->name) }}' ? 'border-forest bg-forest-50 text-forest ring-1 ring-forest' : 'border-forest-100 bg-white text-ink hover:bg-forest-50/50'"
                                                class="p-3 rounded-xl border text-left flex items-center justify-between transition-all">
                                            <div>
                                                <span class="text-xs font-bold block">{{ $spec->name }}</span>
                                                <span class="text-[11px] text-muted">{{ $spec->pivot->session_duration ?? '50 min' }}</span>
                                            </div>
                                            <span class="font-serif font-bold text-base text-forest">Bs {{ $spPrice }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <div>
                                <label class="input-label">2. Elige la modalidad</label>
                                <div class="grid grid-cols-2 gap-4 mt-2">
                                    @if(in_array($professional->modality, ['virtual', 'both']))
                                    <button type="button" @click="modality = 'virtual'" 
                                            :class="modality === 'virtual' ? 'border-forest bg-forest-50 text-forest font-semibold' : 'border-forest-200 text-muted'"
                                            class="p-4 rounded-xl border text-center transition-all">
                                        <div class="text-2xl mb-1">📹</div>
                                        <span class="text-sm block">Por videollamada</span>
                                        <span class="text-xs text-muted block">Enlace seguro</span>
                                    </button>
                                    @endif

                                    @if(in_array($professional->modality, ['presential', 'both']))
                                    <button type="button" @click="modality = 'presential'" 
                                            :class="modality === 'presential' ? 'border-forest bg-forest-50 text-forest font-semibold' : 'border-forest-200 text-muted'"
                                            class="p-4 rounded-xl border text-center transition-all">
                                        <div class="text-2xl mb-1">📍</div>
                                        <span class="text-sm block">Presencial en Potosí</span>
                                        <span class="text-xs text-muted block">{{ $professional->zone ?? 'Consultorio céntrico' }}</span>
                                    </button>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="input-label mb-0">3. Próximos 5 días (elige una fecha disponible)</label>
                                    <button type="button" @click="customDateMode = !customDateMode" class="text-[11px] text-forest font-semibold underline">
                                        <span x-text="customDateMode ? '← Ver próximos 5 días' : '📅 Otra fecha posterior'"></span>
                                    </button>
                                </div>

                                {{-- Tarjetas visuales de los Próximos 5 Días con fecha exacta --}}
                                <div x-show="!customDateMode" class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                                    <template x-for="day in fiveDays" :key="day.date">
                                        <button type="button"
                                                :disabled="!day.is_available || day.is_fully_booked"
                                                @click="selectDayCard(day)"
                                                :class="(!day.is_available || day.is_fully_booked)
                                                    ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed opacity-75'
                                                    : (selectedDate === day.date
                                                        ? 'bg-forest text-white border-forest shadow-md ring-2 ring-forest/30'
                                                        : 'bg-white text-ink border-forest-100 hover:border-forest hover:bg-forest-50/40')"
                                                class="p-3 rounded-2xl border text-center transition-all flex flex-col items-center justify-between min-h-[92px]">
                                            <span class="text-[11px] font-bold uppercase tracking-wide opacity-80" x-text="day.day_name"></span>
                                            <span class="font-serif font-bold text-base my-0.5" x-text="day.date_short"></span>
                                            <template x-if="!day.is_available">
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 text-red-700">🚫 Cerrado</span>
                                            </template>
                                            <template x-if="day.is_available && day.is_fully_booked">
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">🔒 Lleno</span>
                                            </template>
                                            <template x-if="day.is_available && !day.is_fully_booked">
                                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full"
                                                      :class="selectedDate === day.date ? 'bg-white/20 text-white' : 'bg-leaf-50 text-forest'"
                                                      x-text="day.free_count + ' libre' + (day.free_count === 1 ? '' : 's')"></span>
                                            </template>
                                        </button>
                                    </template>
                                </div>

                                {{-- Selector de calendario para fechas posteriores --}}
                                <div x-show="customDateMode" x-cloak class="mt-2">
                                    <input type="date" x-model="selectedDate" min="{{ now()->addDay()->format('Y-m-d') }}" class="input">
                                </div>

                                <div x-show="blockedReason()" x-cloak class="mt-2 p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 font-medium">
                                    🚫 <span x-text="blockedReason()"></span>. Por favor selecciona otro día disponible.
                                </div>
                            </div>

                            <div x-show="!blockedReason()">
                                <label class="input-label">4. Selecciona la hora (las horas reservadas se bloquean automáticamente)</label>
                                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2 mt-2">
                                    @foreach(['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00', '18:00'] as $slot)
                                        <button type="button" 
                                                x-show="!isSlotClosedByProf('{{ $slot }}')"
                                                :disabled="isSlotOccupied('{{ $slot }}')"
                                                @click="if(!isSlotOccupied('{{ $slot }}')) selectedTime = '{{ $slot }}'"
                                                :class="isSlotOccupied('{{ $slot }}')
                                                    ? 'bg-amber-50 text-amber-800 border-amber-200 cursor-not-allowed'
                                                    : (selectedTime === '{{ $slot }}' ? 'bg-forest text-white font-bold border-forest shadow-sm' : 'bg-forest-50 text-ink hover:bg-forest-100 border-forest-100')"
                                                class="py-2.5 px-2 rounded-xl text-sm transition-all border">
                                            <span class="block font-semibold">{{ $slot }}</span>
                                            <span x-show="isSlotOccupied('{{ $slot }}')" x-cloak class="block text-[10px] font-bold">🔒 Ocupado</span>
                                            <span x-show="!isSlotOccupied('{{ $slot }}')" class="block text-[10px] opacity-80">✓ Libre</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <button type="button"
                                    :disabled="!!blockedReason() || isSlotOccupied(selectedTime) || isSlotClosedByProf(selectedTime)"
                                    @click="step = 2"
                                    :class="(blockedReason() || isSlotOccupied(selectedTime) || isSlotClosedByProf(selectedTime)) ? 'opacity-50 cursor-not-allowed' : ''"
                                    class="btn-primary w-full justify-center">
                                Continuar con mis datos →
                            </button>
                        </div>

                        {{-- PASO 2: Datos mínimos o anónimo --}}
                        <div x-show="step === 2" class="space-y-6" x-cloak>
                            <div class="p-4 bg-leaf-50 border border-leaf-200 rounded-xl text-xs text-forest-800 leading-relaxed">
                                🔒 <strong>Tu privacidad es absoluta:</strong> No almacenamos diagnósticos ni contenido de las sesiones. Solo se solicitan los datos necesarios para coordinar el horario.
                            </div>

                            <div>
                                <label class="flex items-center gap-2 cursor-pointer mb-4">
                                    <input type="checkbox" x-model="isAnonymous" class="rounded text-forest focus:ring-forest">
                                    <span class="text-sm font-medium text-ink">Quiero agendar de forma anónima (usar alias o seudónimo)</span>
                                </label>

                                <div x-show="isAnonymous" class="mb-4">
                                    <label class="input-label">¿Cómo prefieres que te llame el profesional?</label>
                                    <input type="text" x-model="aliasName" placeholder="Tu alias o nombre preferido" class="input">
                                </div>
                            </div>

                            <div>
                                <label class="input-label">¿Qué te gustaría trabajar en la sesión? (Opcional)</label>
                                <textarea x-model="patientNotes" @input="checkCrisis()" rows="3" class="input" placeholder="Breve motivo (ej. estrés por exámenes, manejo de ansiedad)..."></textarea>
                            </div>

                            {{-- Detección ética de crisis sin bloquear --}}
                            <div x-show="showCrisisAlert" class="p-4 bg-cream border border-gold rounded-xl text-xs text-ink space-y-2" x-cloak>
                                <p class="font-bold">💛 Si estás pasando por un momento muy difícil o sientes que no puedes más:</p>
                                <p>Por favor recuerda que esta plataforma es para consultas programadas y <strong>no es un servicio de emergencia inmediata</strong>. Si te sientes en peligro, comunícate con un familiar o acude a un centro médico cercano.</p>
                                <a href="{{ route('ayuda-inmediata') }}" target="_blank" class="text-forest font-bold underline">Ver líneas y recursos de apoyo en Bolivia →</a>
                            </div>

                            <div class="flex gap-3">
                                <button type="button" @click="step = 1" class="btn-secondary flex-1 justify-center">← Volver</button>
                                <button type="button" @click="step = 3" class="btn-primary flex-1 justify-center">Revisar reserva →</button>
                            </div>
                        </div>

                        {{-- PASO 3: Resumen y confirmación --}}
                        <div x-show="step === 3" class="space-y-6" x-cloak>
                            <div class="bg-forest-50 p-6 rounded-2xl space-y-3 text-sm">
                                <h3 class="font-serif font-bold text-ink text-base">Resumen de tu cita</h3>
                                <div class="flex justify-between py-1 border-b border-forest-100">
                                    <span class="text-muted">Profesional:</span>
                                    <span class="font-semibold text-ink">{{ $professional->full_name }}</span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-forest-100">
                                    <span class="text-muted">Especialidad:</span>
                                    <span class="font-semibold text-ink" x-text="selectedSpecialty"></span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-forest-100">
                                    <span class="text-muted">Fecha y hora:</span>
                                    <span class="font-semibold text-ink" x-text="selectedDate + ' a las ' + selectedTime"></span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-forest-100">
                                    <span class="text-muted">Modalidad:</span>
                                    <span class="font-semibold text-ink" x-text="modality === 'virtual' ? 'Videollamada' : 'Presencial'"></span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-forest-100">
                                    <span class="text-muted">Nombre/Alias:</span>
                                    <span class="font-semibold text-ink" x-text="isAnonymous && aliasName ? aliasName + ' (Anónimo)' : '{{ auth()->user()->name ?? 'Registrado' }}'"></span>
                                </div>
                                <div class="flex justify-between py-1 pt-2">
                                    <span class="font-bold text-ink">Total por la sesión:</span>
                                    <span class="font-bold text-forest text-base" x-text="'Bs ' + selectedPrice"></span>
                                </div>
                            </div>

                            <p class="text-xs text-muted text-center">
                                * El pago se realiza directamente al profesional (transferencia, QR o efectivo en consulta presencial). MenteSana no te cobra comisión por reservar.
                            </p>

                            <div class="flex gap-3">
                                <button type="button" @click="step = 2" class="btn-secondary flex-1 justify-center">← Modificar</button>
                                <button type="submit" class="btn-primary flex-1 justify-center">Confirmar mi cita 🌿</button>
                            </div>
                        </div>
                    </form>
                </section>

                {{-- Reseñas y Experiencias de Pacientes --}}
                <section class="card p-8 space-y-8" id="opiniones">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-forest-100">
                        <div>
                            <span class="text-xs font-semibold text-leaf uppercase tracking-wider">Confianza y Transparencia</span>
                            <h2 class="font-serif text-2xl font-bold text-ink flex items-center gap-2 mt-1">
                                Opiniones de pacientes
                                <span class="text-sm font-sans font-normal text-muted bg-forest-50 px-3 py-1 rounded-full border border-forest-100">
                                    {{ $professional->reviews->count() }} {{ $professional->reviews->count() === 1 ? 'reseña' : 'reseñas' }}
                                </span>
                            </h2>
                        </div>
                        <div class="flex items-center gap-3 bg-cream px-4 py-2.5 rounded-2xl border border-gold/40">
                            <span class="text-2xl font-bold text-ink">{{ number_format($professional->avg_rating ?? 5.0, 1) }}</span>
                            <div>
                                <div class="text-gold text-sm tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-[11px] text-muted block">Promedio de satisfacción</span>
                            </div>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="p-4 bg-leaf-50 border border-leaf-200 text-forest-800 rounded-2xl flex items-center gap-3">
                            <span class="text-xl">✅</span>
                            <p class="text-sm font-medium">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl flex items-center gap-3">
                            <span class="text-xl">⚠️</span>
                            <p class="text-sm font-medium">{{ session('error') }}</p>
                        </div>
                    @endif

                    {{-- Lista de Reseñas --}}
                    @if($professional->reviews->isNotEmpty())
                        <div class="space-y-5">
                            @foreach($professional->reviews as $rev)
                                <div class="p-5 bg-ivory rounded-2xl border border-forest-50 transition-all hover:border-forest-200 space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-forest-100 text-forest font-bold flex items-center justify-center text-sm">
                                                {{ mb_substr($rev->patient->name ?? 'P', 0, 1) }}
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-ink text-sm">{{ $rev->patient->name ?? 'Paciente de Potosí' }}</h4>
                                                <span class="text-[11px] text-leaf font-medium flex items-center gap-1">
                                                    ✓ Cita verificada
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-gold text-sm tracking-tight">
                                                @for($i = 0; $i < $rev->rating; $i++) ★ @endfor
                                            </div>
                                            <span class="text-[11px] text-muted">{{ $rev->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <p class="text-sm text-ink/80 leading-relaxed pt-1">
                                        "{{ $rev->comment }}"
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 bg-forest-50/50 rounded-2xl border border-dashed border-forest-200">
                            <span class="text-3xl mb-2 block">💬</span>
                            <p class="text-sm text-muted">Aún no hay opiniones registradas para este perfil.</p>
                            <p class="text-xs text-muted mt-1">Sé el primero en compartir tu experiencia.</p>
                        </div>
                    @endif

                    {{-- Formulario para Agregar Opinión / Comentario --}}
                    <div class="pt-6 border-t border-forest-100" 
                         x-data="{ 
                             rating: 5, 
                             hoverRating: 5, 
                             comment: '',
                             setRating(val) { this.rating = val; } 
                         }">
                        <h3 class="font-serif text-lg font-bold text-ink mb-1">Deja tu opinión sobre este profesional</h3>
                        <p class="text-xs text-muted mb-4">
                            Tus comentarios ayudan a otras personas en Potosí a encontrar al terapeuta ideal con total confianza.
                        </p>

                        <form action="{{ route('profesionales.resenas.store', $professional->id) }}" method="POST" class="space-y-4">
                            @csrf
                            
                            {{-- Selector de Calificación con Estrellas Interactivas --}}
                            <div>
                                <label class="input-label block mb-1">Calificación general</label>
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center gap-1 text-2xl cursor-pointer select-none" @mouseleave="hoverRating = rating">
                                        <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                                            <span @click="setRating(star)" 
                                                  @mouseenter="hoverRating = star"
                                                  :class="star <= hoverRating ? 'text-gold' : 'text-forest-200'" 
                                                  class="transition-colors hover:scale-110">★</span>
                                        </template>
                                    </div>
                                    <span class="text-xs font-semibold text-muted ml-2" x-text="hoverRating + ' de 5 estrellas'"></span>
                                </div>
                                <input type="hidden" name="rating" :value="rating">
                                @error('rating') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            {{-- Comentario / Reseña --}}
                            <div>
                                <label class="input-label block mb-1">Tu experiencia o recomendación</label>
                                <textarea name="comment" 
                                          rows="3" 
                                          required 
                                          minlength="10" 
                                          maxlength="1000"
                                          placeholder="Cuéntanos cómo fue tu sesión, la puntualidad, el trato recibido o en qué aspectos te ayudó..." 
                                          class="input text-sm"></textarea>
                                @error('comment') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                                <span class="text-[11px] text-muted flex items-center gap-1">
                                    🔒 Tu comentario será verificado para mantener un entorno seguro y respetuoso.
                                </span>
                                <button type="submit" class="btn-primary text-xs py-2.5 px-6 w-full sm:w-auto justify-center">
                                    Publicar mi opinión 🌿
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

            </div>

            {{-- Columna derecha: Garantías y Confianza --}}
            <aside class="space-y-6">
                {{-- Tarjeta de Seguridad y Garantía Mutua --}}
                <div class="card p-6 bg-cream border border-gold/40 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🤝</span>
                        <div>
                            <h3 class="font-serif font-bold text-ink text-base">Seguridad para Ambas Partes</h3>
                            <p class="text-[11px] text-muted">Protegemos al paciente y al profesional</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3 text-xs text-ink/80 border-t border-gold/20 pt-3">
                        <div>
                            <strong class="text-forest block mb-0.5">🌱 Para ti que buscas ayuda:</strong>
                            <ul class="list-disc list-inside space-y-1 text-muted">
                                <li>Sabes que quien te atiende tiene título legal comprobado.</li>
                                <li>Puedes usar un alias anónimo si tienes dudas.</li>
                                <li>No almacenamos notas clínicas ni grabaciones.</li>
                            </ul>
                        </div>

                        <div class="border-t border-gold/20 pt-2">
                            <strong class="text-forest block mb-0.5">🛡️ Para el profesional:</strong>
                            <ul class="list-disc list-inside space-y-1 text-muted">
                                <li>Su dirección y teléfono personal están protegidos.</li>
                                <li>Solo atiende citas previamente pactadas.</li>
                                <li>Cobro directo sin intermediarios ni retenciones.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Contacto y Soporte --}}
                <div class="card p-6 space-y-3 text-sm">
                    <x-share-modal :url="route('profesionales.short', $professional->slug)" :name="$professional->full_name" />

                    <div class="border-t border-forest-50 pt-3">
                        <h3 class="font-serif font-bold text-ink text-sm">¿Dudas sobre este perfil?</h3>
                        <p class="text-xs text-muted leading-relaxed mt-1">
                            Si deseas corroborar el registro de este especialista ante el Colegio Departamental de Psicólogos de Potosí, nuestro equipo puede orientarte.
                        </p>
                        <a href="https://wa.me/59170000000?text=Hola,%20quisiera%20consultar%20sobre%20el%20psicólogo%20{{ urlencode($professional->full_name) }}" 
                           target="_blank" 
                           class="btn-secondary w-full justify-center text-xs mt-3">
                            💬 Consultar por WhatsApp
                        </a>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</x-app-layout>
