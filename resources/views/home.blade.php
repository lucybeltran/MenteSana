<x-app-layout>
    <x-slot:title>MenteSana — Tu bienestar, más cerca de ti | Potosí, Bolivia</x-slot:title>
    <x-slot:description>Encuentra al psicólogo adecuado para ti en Potosí en minutos. Profesionales verificados, precios claros desde Bs 70 y total confidencialidad.</x-slot:description>

    {{-- ═══════════════════════════════════════════════════════════════
         HERO
    ═══════════════════════════════════════════════════════════════════ --}}
    <section class="section-hero min-h-[90vh] flex items-center relative overflow-hidden">
        {{-- Fondo decorativo --}}
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute top-0 right-0 w-96 h-96 bg-forest-500/20 rounded-full blur-3xl translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-leaf-400/10 rounded-full blur-3xl -translate-x-1/3 translate-y-1/3"></div>
        </div>

        <div class="container-ms relative z-10 py-20 md:py-28">
            <div class="max-w-3xl">
                {{-- Chip de prueba social --}}
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 rounded-full px-4 py-1.5 text-sm text-white/80 mb-8 animate-fade-up">
                    <span class="flex -space-x-1.5">
                        @foreach(['F','C','S','R'] as $initial)
                        <span class="inline-flex w-6 h-6 rounded-full bg-leaf-{{ ['400','300','500','200'][array_search($initial,['F','C','S','R'])] }} border-2 border-night items-center justify-center text-xs font-bold text-night">{{ $initial }}</span>
                        @endforeach
                    </span>
                    <span>+{{ $stats['professionals'] ?? 5 }} psicólogos verificados en Potosí</span>
                    <span class="w-2 h-2 rounded-full bg-leaf animate-pulse-soft"></span>
                </div>

                {{-- Titular principal --}}
                <h1 class="text-display-xl font-serif text-white text-balance mb-6 animate-fade-up" style="animation-delay:100ms">
                    Tu bienestar,<br>
                    <em class="not-italic text-leaf">más cerca de ti.</em>
                </h1>

                {{-- Subtítulo --}}
                <p class="text-xl text-white/70 leading-relaxed mb-10 max-w-xl animate-fade-up" style="animation-delay:200ms">
                    Encuentra al psicólogo adecuado para ti en Potosí en minutos,
                    sin vueltas ni preguntas incómodas.
                </p>

                {{-- ─── Buscador protagonista ────────────────────────── --}}
                <form action="{{ route('buscar') }}" method="GET"
                      class="bg-white rounded-2xl p-2 flex flex-col sm:flex-row gap-2 shadow-lifted animate-fade-up max-w-2xl"
                      style="animation-delay:300ms"
                      role="search"
                      aria-label="Buscar psicólogo">
                    <div class="flex-1 relative">
                        <label for="hero-especialidad" class="sr-only">¿Qué te gustaría trabajar?</label>
                        <select id="hero-especialidad" name="especialidad"
                                class="input border-0 bg-transparent text-ink appearance-none pr-8 pl-4 w-full cursor-pointer">
                            <option value="">¿Qué te gustaría trabajar?</option>
                            @foreach($specialties as $spec)
                                <option value="{{ $spec->slug }}">{{ $spec->name }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>

                    <div class="hidden sm:block w-px bg-forest-100 self-stretch my-1"></div>

                    <div class="flex-1 relative">
                        <label for="hero-modalidad" class="sr-only">¿Presencial o por videollamada?</label>
                        <select id="hero-modalidad" name="modalidad"
                                class="input border-0 bg-transparent text-ink appearance-none pr-8 pl-4 w-full cursor-pointer">
                            <option value="">¿Presencial o videollamada?</option>
                            <option value="presential">Presencial</option>
                            <option value="virtual">Por videollamada</option>
                            <option value="both">Cualquiera</option>
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>

                    <button type="submit" class="btn-primary px-6 whitespace-nowrap w-full sm:w-auto">
                        Buscar
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>

                {{-- Confianza discreta --}}
                <div class="flex flex-wrap gap-5 mt-8 text-sm text-white/60 animate-fade-up" style="animation-delay:400ms">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-leaf" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Todos verificados
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-leaf" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Precios claros, sin sorpresas
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-leaf" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Tu información es privada
                    </span>
                </div>
            </div>
        </div>

        {{-- Brote animado decorativo --}}
        <div class="absolute bottom-8 right-8 opacity-20 hidden lg:block" aria-hidden="true">
            <svg class="w-24 h-24 text-leaf animate-sprout" viewBox="0 0 48 48" fill="none">
                <path d="M24 40 C24 40 24 20 24 16 C24 10 30 6 36 8 C36 15 30 20 24 20" fill="currentColor" opacity="0.6"/>
                <path d="M24 36 C24 36 24 24 24 20 C24 14 18 10 12 12 C12 19 18 24 24 24" fill="currentColor" opacity="0.8"/>
                <line x1="24" y1="16" x2="24" y2="42" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         CÓMO FUNCIONA (3 pasos)
    ═══════════════════════════════════════════════════════════════════ --}}
    <section class="section bg-white" aria-labelledby="como-funciona-titulo">
        <div class="container-ms">
            <div class="text-center max-w-xl mx-auto mb-14">
                <p class="text-leaf font-semibold text-sm uppercase tracking-widest mb-3">Simple y rápido</p>
                <h2 id="como-funciona-titulo" class="font-serif text-display-md text-ink text-balance">
                    Encontrar apoyo nunca fue tan fácil
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach([
                    ['num'=>'01','icon'=>'🔍','title'=>'Busca','desc'=>'Filtra por especialidad, modalidad y precio. Ve perfiles verificados con reseñas reales.'],
                    ['num'=>'02','icon'=>'📅','title'=>'Elige un horario','desc'=>'Selecciona el día y hora que te convenga. Confirma en segundos, con opción de reserva anónima.'],
                    ['num'=>'03','icon'=>'💚','title'=>'Comienza','desc'=>'Recibe la confirmación por correo con el enlace de tu sesión. Presencial o por videollamada, tú decides.'],
                ] as $step)
                <div class="relative p-6 rounded-2xl bg-ivory border border-forest-100 hover:border-leaf hover:shadow-card transition-all duration-250 group">
                    <div class="text-4xl mb-4" aria-hidden="true">{{ $step['icon'] }}</div>
                    <span class="absolute top-5 right-5 text-xs font-bold text-forest-200 font-serif">{{ $step['num'] }}</span>
                    <h3 class="font-serif text-xl font-semibold text-ink mb-2 group-hover:text-forest transition-colors">{{ $step['title'] }}</h3>
                    <p class="text-muted text-sm leading-relaxed">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('buscar') }}" class="btn-primary btn-lg">
                    Buscar psicólogo ahora
                </a>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         GRID BENTO DE BENEFICIOS
    ═══════════════════════════════════════════════════════════════════ --}}
    <section class="section bg-ivory" aria-labelledby="beneficios-titulo">
        <div class="container-ms">
            <div class="text-center max-w-xl mx-auto mb-14">
                <h2 id="beneficios-titulo" class="font-serif text-display-md text-ink text-balance">
                    Diseñado para que te sientas seguro/a
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach([
                    ['icon'=>'🛡️','color'=>'bg-forest','text_color'=>'text-white','title'=>'Profesionales verificados','desc'=>'Revisamos título profesional y registro antes de publicar cada perfil.'],
                    ['icon'=>'💰','color'=>'bg-cream','text_color'=>'text-ink','title'=>'Precios claros','desc'=>'Ves el precio por sesión desde el primer momento. Sin costos ocultos.'],
                    ['icon'=>'🔒','color'=>'bg-night','text_color'=>'text-white','title'=>'Tu privacidad, primero','desc'=>'Puedes reservar con alias. No guardamos el contenido de las sesiones.'],
                    ['icon'=>'⚡','color'=>'bg-leaf','text_color'=>'text-night','title'=>'En minutos','desc'=>'De la búsqueda a la cita confirmada: menos de 2 minutos desde el celular.'],
                ] as $b)
                <div class="p-6 rounded-2xl {{ $b['color'] }} {{ $b['text_color'] }}">
                    <div class="text-3xl mb-4" aria-hidden="true">{{ $b['icon'] }}</div>
                    <h3 class="font-serif text-lg font-semibold mb-2">{{ $b['title'] }}</h3>
                    <p class="text-sm leading-relaxed opacity-80">{{ $b['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         PROFESIONALES DESTACADOS (datos demo ficticios)
    ═══════════════════════════════════════════════════════════════════ --}}
    @if($featuredProfessionals->isNotEmpty())
    <section class="section bg-white" aria-labelledby="profesionales-titulo">
        <div class="container-ms">
            <div class="flex items-end justify-between mb-10 gap-4 flex-wrap">
                <div>
                    <p class="text-leaf font-semibold text-sm uppercase tracking-widest mb-2">En Potosí</p>
                    <h2 id="profesionales-titulo" class="font-serif text-display-md text-ink">
                        Psicólogos disponibles
                    </h2>
                    <p class="text-xs text-muted mt-2">⚠️ Datos de demostración — no representan personas reales</p>
                </div>
                <a href="{{ route('buscar') }}" class="btn-secondary">Ver todos →</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProfessionals as $prof)
                    <x-professional-card :professional="$prof" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════════════════════════════════════════════════════════════
         HISTORIA DE MATEO
    ═══════════════════════════════════════════════════════════════════ --}}
    <section class="section bg-night text-white" aria-labelledby="mateo-titulo">
        <div class="container-ms">
            <div class="max-w-2xl mx-auto text-center">
                <div class="text-5xl mb-6" aria-hidden="true">🌙</div>
                <p class="text-leaf font-semibold text-sm uppercase tracking-widest mb-4">Por qué existimos</p>
                <h2 id="mateo-titulo" class="font-serif text-display-md text-white text-balance mb-8">
                    La historia de Mateo
                </h2>
                <blockquote class="text-white/80 text-lg leading-relaxed mb-8 italic font-serif">
                    "Mateo tiene 22 años, una tesis pendiente y son las 3 de la mañana.<br>
                    No puede dormir. <span class="text-white not-italic">'El Ruido'</span> le susurra: <em>¿y si repruebas?</em><br><br>
                    Aguantar solo lo hace más grande.<br>
                    Encuentra MenteSana, habla con un profesional y descubre que no está solo.<br><br>
                    <span class="text-leaf">Pedir ayuda era más fácil de lo que creía.</span>"
                </blockquote>
                <a href="{{ route('por-que-existimos') }}" class="btn-leaf btn-lg">
                    Leer nuestra historia completa
                </a>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         CTA PARA PROFESIONALES
    ═══════════════════════════════════════════════════════════════════ --}}
    <section class="section bg-cream" aria-labelledby="profesionales-cta-titulo">
        <div class="container-ms">
            <div class="max-w-3xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 bg-gold/20 border border-gold/40 rounded-full px-4 py-1.5 text-sm text-ink font-medium mb-6">
                    🌿 Para psicólogos y terapeutas
                </div>
                <h2 id="profesionales-cta-titulo" class="font-serif text-display-md text-ink text-balance mb-5">
                    ¿Eres psicólogo/a en Potosí?
                </h2>
                <p class="text-muted text-lg leading-relaxed mb-8 max-w-lg mx-auto">
                    Llega a más pacientes que necesitan tu ayuda. Sin intermediarios, sin complicaciones.
                    Tú te concentras en lo que importa: acompañar.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('para-profesionales') }}" class="btn-primary btn-lg">
                        Conocer los planes
                    </a>
                    <a href="{{ route('registro-profesional') }}" class="btn-secondary btn-lg">
                        Registrarme como profesional
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         ARTÍCULOS RECIENTES
    ═══════════════════════════════════════════════════════════════════ --}}
    @if($recentArticles->isNotEmpty())
    <section class="section bg-white" aria-labelledby="articulos-titulo">
        <div class="container-ms">
            <div class="flex items-end justify-between mb-10 gap-4 flex-wrap">
                <div>
                    <p class="text-leaf font-semibold text-sm uppercase tracking-widest mb-2">Recursos</p>
                    <h2 id="articulos-titulo" class="font-serif text-display-md text-ink">
                        Bienestar y salud mental
                    </h2>
                </div>
                <a href="{{ route('blog.index') }}" class="btn-secondary">Ver todos →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($recentArticles as $article)
                <article class="card group flex flex-col">
                    <div class="p-6 flex-1">
                        @if($article->category)
                            <span class="chip chip-sm text-xs mb-3 inline-flex">{{ $article->category }}</span>
                        @endif
                        <h3 class="font-serif text-lg font-semibold text-ink mb-2 group-hover:text-forest transition-colors leading-snug">
                            <a href="{{ route('blog.show', $article->slug) }}" class="focus-visible:outline-forest">
                                {{ $article->title }}
                            </a>
                        </h3>
                        <p class="text-muted text-sm leading-relaxed line-clamp-3">
                            {{ Str::limit(strip_tags($article->body), 120) }}
                        </p>
                    </div>
                    <div class="px-6 pb-5">
                        <a href="{{ route('blog.show', $article->slug) }}"
                           class="text-forest text-sm font-semibold hover:text-forest-700 transition-colors">
                            Leer más →
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════════════════════════════════════════════════════════════
         CTA FINAL
    ═══════════════════════════════════════════════════════════════════ --}}
    <section class="section bg-forest text-white text-center" aria-labelledby="cta-final">
        <div class="container-ms">
            <div class="max-w-xl mx-auto">
                <div class="text-4xl mb-5" aria-hidden="true">
                    <svg class="inline-block w-12 h-12" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <path d="M24 42 C24 42 24 22 24 18 C24 12 30 8 36 10 C36 17 30 22 24 22" fill="white" opacity="0.6"/>
                        <path d="M24 38 C24 38 24 26 24 22 C24 16 18 12 12 14 C12 21 18 26 24 26" fill="white" opacity="0.8"/>
                        <line x1="24" y1="18" x2="24" y2="44" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <h2 id="cta-final" class="font-serif text-display-md text-white text-balance mb-5">
                    Pedir ayuda es más fácil de lo que crees.
                </h2>
                <p class="text-white/70 text-lg mb-8">Da el primer paso hoy.</p>
                <a href="{{ route('buscar') }}" class="btn-leaf btn-lg">
                    Encontrar mi psicólogo
                </a>
            </div>
        </div>
    </section>

</x-app-layout>
