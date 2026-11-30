<x-app-layout>
    <x-slot:title>Registro para Psicólogos y Terapeutas — MenteSana</x-slot:title>
    <x-slot:description>Únete a la red de profesionales verificados de salud mental en Potosí. Recibe pacientes y gestiona tu agenda.</x-slot:description>

    <div class="container-ms py-12">
        <div class="max-w-3xl mx-auto" 
             x-data="{ 
                 step: 1,
                 totalSteps: 4,
                 name: '{{ old('name', '') }}',
                 email: '{{ old('email', '') }}',
                 password: '',
                 password_confirmation: '',
                 phone: '{{ old('phone', '') }}',
                 license_number: '{{ old('license_number', '') }}',
                 university: '{{ old('university', '') }}',
                 years_experience: {{ old('years_experience', 3) }},
                 price_from: {{ old('price_from', 80) }},
                 modality: '{{ old('modality', 'both') }}',
                 zone: '{{ old('zone', '') }}',
                 bio: '{{ old('bio', '') }}',
                 approach: '{{ old('approach', '') }}',
                 selectedSpecialties: [],
                 validateStep1() {
                     if (!this.name || !this.email || !this.password || !this.phone) {
                         msAlert('Por favor completa todos los campos de contacto.');
                         return false;
                     }
                     if (this.password !== this.password_confirmation) {
                         msAlert('Las contraseñas no coinciden.');
                         return false;
                     }
                     if (this.password.length < 8) {
                         msAlert('La contraseña debe tener al menos 8 caracteres.');
                         return false;
                     }
                     return true;
                 },
                 validateStep2() {
                     if (!this.license_number || !this.university) {
                         msAlert('Por favor indica tu número de matrícula profesional y universidad de titulación.');
                         return false;
                     }
                     if (!this.price_from || this.price_from < 30) {
                         msAlert('Por favor indica un precio por sesión válido (mínimo Bs 30).');
                         return false;
                     }
                     return true;
                 },
                 validateStep3() {
                     if (this.selectedSpecialties.length === 0) {
                         msAlert('Por favor selecciona al menos una especialidad.');
                         return false;
                     }
                     if (!this.bio || this.bio.length < 30) {
                         msAlert('Por favor escribe una breve presentación sobre ti (mínimo 30 caracteres).');
                         return false;
                     }
                     return true;
                 }
             }">

            {{-- Encabezado con Logo oficial --}}
            <div class="text-center mb-8">
                <img src="{{ asset('images/mentesana-logo-icon.png') }}" alt="MenteSana" class="w-16 h-16 mx-auto mb-3 object-contain">
                <span class="text-xs font-bold uppercase tracking-widest text-leaf mb-2 block">Garantía de Confianza y Calidad</span>
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-ink mb-3">Registro de Profesional Verificado</h1>
                <p class="text-sm text-muted max-w-lg mx-auto">
                    Para cuidar la salud de los pacientes y proteger tu prestigio, verificamos la acreditación legal de cada especialista en Bolivia.
                </p>
            </div>

            {{-- Barra de progreso en 4 pasos --}}
            <div class="card p-4 mb-8 bg-white border border-forest-100 shadow-soft">
                <div class="flex items-center justify-between text-xs font-semibold text-muted mb-2">
                    <span :class="step >= 1 ? 'text-forest font-bold' : ''">1. Datos Personales</span>
                    <span :class="step >= 2 ? 'text-forest font-bold' : ''">2. Registro Profesional</span>
                    <span :class="step >= 3 ? 'text-forest font-bold' : ''">3. Especialidad y Bio</span>
                    <span :class="step >= 4 ? 'text-forest font-bold' : ''">4. Respaldo Legal</span>
                </div>
                <div class="w-full bg-forest-50 h-2 rounded-full overflow-hidden">
                    <div class="bg-forest h-full transition-all duration-300"
                         :style="'width: ' + ((step / totalSteps) * 100) + '%'"></div>
                </div>
            </div>

            {{-- Errores de validación backend --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <strong class="font-bold block mb-1">Por favor corrige los siguientes detalles:</strong>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulario Principal --}}
            <form action="{{ route('registro-profesional.store') }}" method="POST" enctype="multipart/form-data" class="card p-8 sm:p-10 shadow-lifted">
                @csrf

                {{-- ══ PASO 1: Datos de cuenta y contacto ══ --}}
                <div x-show="step === 1" class="space-y-5">
                    <h2 class="font-serif text-xl font-bold text-ink border-b border-forest-50 pb-3">Paso 1: Tus datos personales</h2>

                    <div>
                        <label class="input-label" for="name">Nombre completo y grado académico *</label>
                        <input type="text" id="name" name="name" x-model="name" required 
                               placeholder="Ej. Lic. Gabriel Morales V. o Dra. Patricia Rivera" class="input">
                        <span class="text-xs text-muted mt-1 block">Este nombre aparecerá en tu perfil público para los pacientes.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="input-label" for="email">Correo electrónico *</label>
                            <input type="email" id="email" name="email" x-model="email" required 
                                   placeholder="tu@correo.com" class="input">
                        </div>
                        <div>
                            <label class="input-label" for="phone">Teléfono móvil / WhatsApp *</label>
                            <input type="tel" id="phone" name="phone" x-model="phone" required 
                                   placeholder="Ej. 71234567" class="input">
                            <span class="text-[11px] text-muted">Tu número nunca se expone públicamente; solo se usa para notificaciones.</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="input-label" for="password">Contraseña (mínimo 8 caracteres) *</label>
                            <input type="password" id="password" name="password" x-model="password" required class="input">
                        </div>
                        <div>
                            <label class="input-label" for="password_confirmation">Confirmar contraseña *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" x-model="password_confirmation" required class="input">
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="button" @click="if (validateStep1()) step = 2" class="btn-primary">
                            Siguiente: Registro Profesional →
                        </button>
                    </div>
                </div>

                {{-- ══ PASO 2: Acreditación, Modalidad y Honorarios ══ --}}
                <div x-show="step === 2" class="space-y-6" x-cloak>
                    <h2 class="font-serif text-xl font-bold text-ink border-b border-forest-50 pb-3">Paso 2: Acreditación legal y consulta</h2>

                    <div class="p-4 bg-cream border border-gold/40 rounded-2xl text-xs text-ink/80 leading-relaxed">
                        🛡️ <strong>¿Cómo sabe el paciente que eres un profesional real?</strong><br>
                        Mostramos de forma transparente tu número de matrícula profesional y universidad de titulación, para que cualquier persona en Potosí pueda validar tu idoneidad.
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="input-label" for="license_number">N° de Matrícula / Registro Profesional *</label>
                            <input type="text" id="license_number" name="license_number" x-model="license_number" required 
                                   placeholder="Ej. CDP-PTS 0582 o SEDES-LPZ 1204" class="input">
                            <span class="text-xs text-muted mt-1 block">Colegio Departamental de Psicólogos o registro oficial.</span>
                        </div>
                        <div>
                            <label class="input-label" for="university">Universidad de Titulación *</label>
                            <input type="text" id="university" name="university" x-model="university" required 
                                   placeholder="Ej. Univ. Autónoma Tomás Frías (UATF)" class="input">
                        </div>
                    </div>

                    <div>
                        <label class="input-label">Modalidad de atención *</label>
                        <div class="grid grid-cols-3 gap-3 mt-2">
                            <label class="p-4 rounded-xl border text-center cursor-pointer transition-all"
                                   :class="modality === 'both' ? 'border-forest bg-forest-50 font-bold text-forest' : 'border-forest-100 text-muted'">
                                <input type="radio" name="modality" value="both" x-model="modality" class="sr-only">
                                <span class="text-2xl block mb-1">🤝</span>
                                <span class="text-xs sm:text-sm">Ambas</span>
                            </label>
                            <label class="p-4 rounded-xl border text-center cursor-pointer transition-all"
                                   :class="modality === 'virtual' ? 'border-forest bg-forest-50 font-bold text-forest' : 'border-forest-100 text-muted'">
                                <input type="radio" name="modality" value="virtual" x-model="modality" class="sr-only">
                                <span class="text-2xl block mb-1">📹</span>
                                <span class="text-xs sm:text-sm">Solo virtual</span>
                            </label>
                            <label class="p-4 rounded-xl border text-center cursor-pointer transition-all"
                                   :class="modality === 'presential' ? 'border-forest bg-forest-50 font-bold text-forest' : 'border-forest-100 text-muted'">
                                <input type="radio" name="modality" value="presential" x-model="modality" class="sr-only">
                                <span class="text-2xl block mb-1">📍</span>
                                <span class="text-xs sm:text-sm">Solo presencial</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="input-label" for="price_from">Honorario por sesión (en Bolivianos - Bs) *</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted font-bold">Bs</span>
                                <input type="number" id="price_from" name="price_from" x-model="price_from" min="30" max="1000" required class="input pl-12 font-bold text-forest text-lg">
                            </div>
                            <span class="text-xs text-muted mt-1 block">El paciente te abona directamente este monto (transferencia, QR o efectivo).</span>
                        </div>
                        <div>
                            <label class="input-label" for="years_experience">Años de experiencia clínica *</label>
                            <input type="number" id="years_experience" name="years_experience" x-model="years_experience" min="0" max="50" required class="input">
                        </div>
                    </div>

                    <div>
                        <label class="input-label" for="zone">Zona aproximada de consulta en Potosí</label>
                        <input type="text" id="zone" name="zone" x-model="zone" placeholder="Ej. Zona Centro / Villa Imperial" class="input">
                        <span class="text-xs text-muted mt-1 block">Por seguridad del profesional, la dirección exacta solo se envía al paciente una vez confirmada la cita.</span>
                    </div>

                    <div class="pt-4 flex justify-between">
                        <button type="button" @click="step = 1" class="btn-secondary">← Volver</button>
                        <button type="button" @click="if (validateStep2()) step = 3" class="btn-primary">
                            Siguiente: Especialidades →
                        </button>
                    </div>
                </div>

                {{-- ══ PASO 3: Especialidades, Enfoque y Bio ══ --}}
                <div x-show="step === 3" class="space-y-6" x-cloak>
                    <h2 class="font-serif text-xl font-bold text-ink border-b border-forest-50 pb-3">Paso 3: Áreas de especialidad</h2>

                    <div>
                        <label class="input-label mb-2">Selecciona los motivos de consulta que atiendes *</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($specialties as $spec)
                                <label class="p-3 rounded-xl border text-xs sm:text-sm flex items-center gap-2 cursor-pointer transition-all hover:bg-forest-50"
                                       :class="selectedSpecialties.includes('{{ $spec->id }}') ? 'border-forest bg-forest-50 font-semibold text-forest' : 'border-forest-100 text-ink'">
                                    <input type="checkbox" name="specialties[]" value="{{ $spec->id }}" x-model="selectedSpecialties" class="rounded text-forest focus:ring-forest">
                                    <span>{{ $spec->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="input-label" for="approach">Enfoque psicoterapéutico</label>
                        <input type="text" id="approach" name="approach" x-model="approach" 
                               placeholder="Ej. Terapia Cognitivo-Conductual (TCC), Terapia Sistémica, Humanista, Gestalt..." class="input">
                    </div>

                    <div>
                        <label class="input-label" for="bio">Biografía y carta de presentación para el paciente *</label>
                        <textarea id="bio" name="bio" x-model="bio" rows="4" required class="input"
                                  placeholder="Explica tu formación, metodología de trabajo y cómo acompañas a tus pacientes..."></textarea>
                        <span class="text-xs text-muted mt-1 block">Mínimo 30 caracteres. Un mensaje cálido genera empatía y confianza inmediata.</span>
                    </div>

                    <div class="pt-4 flex justify-between">
                        <button type="button" @click="step = 2" class="btn-secondary">← Volver</button>
                        <button type="button" @click="if (validateStep3()) step = 4" class="btn-primary">
                            Siguiente: Respaldo Legal →
                        </button>
                    </div>
                </div>

                {{-- ══ PASO 4: Documentación y Seguridad Jurídica ══ --}}
                <div x-show="step === 4" class="space-y-6" x-cloak>
                    <h2 class="font-serif text-xl font-bold text-ink border-b border-forest-50 pb-3">Paso 4: Auditoría y Respaldo Legal</h2>

                    <div class="p-5 bg-leaf-50 border border-leaf-300 rounded-2xl text-xs sm:text-sm text-forest-900 space-y-2">
                        <strong class="font-bold flex items-center gap-2 text-forest">
                            <x-badge-verified /> Proceso de Auditoría MenteSana
                        </strong>
                        <p class="leading-relaxed">
                            Para evitar intrusismo y garantizar que solo profesionales acreditados ofrezcan terapia, nuestro equipo coteja los documentos con los registros departamentales y universitarios de Bolivia.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="p-5 bg-forest-50/50 rounded-2xl border border-forest-100">
                            <label class="input-label font-bold text-ink" for="document_title">
                                📜 Título en Provisión Nacional o Matrícula
                            </label>
                            <input type="file" id="document_title" name="document_title" accept=".pdf,.jpg,.jpeg,.png"
                                   class="block w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-forest-100 file:text-forest-700 hover:file:bg-forest-200 cursor-pointer mt-2">
                            <span class="text-[11px] text-muted mt-1 block">Foto clara o PDF de tu título o certificado del Colegio de Psicólogos.</span>
                        </div>

                        <div class="p-5 bg-forest-50/50 rounded-2xl border border-forest-100">
                            <label class="input-label font-bold text-ink" for="document_id">
                                🪪 Cédula de Identidad (CI)
                            </label>
                            <input type="file" id="document_id" name="document_id" accept=".pdf,.jpg,.jpeg,.png"
                                   class="block w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-forest-100 file:text-forest-700 hover:file:bg-forest-200 cursor-pointer mt-2">
                            <span class="text-[11px] text-muted mt-1 block">Para certificar que quien ejerce es el titular del título presentado.</span>
                        </div>
                    </div>

                    <div class="p-4 bg-ivory rounded-xl border border-forest-100 text-xs text-muted leading-relaxed">
                        🔒 <strong>Confidencialidad de tus documentos:</strong> Tus documentos personales no son públicos ni descargables por los pacientes; únicamente son accesibles por el equipo de verificación de MenteSana bajo acuerdo de confidencialidad y Ley N° 164.
                    </div>

                    <div class="pt-4 flex justify-between">
                        <button type="button" @click="step = 3" class="btn-secondary">← Volver</button>
                        <button type="submit" class="btn-primary btn-lg">
                            Enviar y registrar perfil 🌿
                        </button>
                    </div>
                </div>

            </form>

            <div class="text-center mt-6 text-sm text-muted">
                ¿Ya tienes una cuenta registrada? 
                <a href="{{ route('login') }}" class="text-forest font-semibold hover:underline">Inicia sesión aquí</a>
            </div>
        </div>
    </div>
</x-app-layout>
