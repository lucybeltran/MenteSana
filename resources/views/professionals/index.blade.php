<x-app-layout>
    <x-slot:title>Buscar Psicólogos en Potosí — MenteSana</x-slot:title>
    <x-slot:description>Encuentra psicólogos verificados en Potosí. Filtra por especialidad, modalidad y precio. Agenda tu sesión hoy mismo.</x-slot:description>

    <div class="bg-forest-50/50 py-8 border-b border-forest-100">
        <div class="container-ms">
            <h1 class="font-serif text-display-md text-ink mb-2">Especialistas Verificados en Potosí</h1>
            <p class="text-muted text-sm max-w-2xl mb-6">
                Psicólogos clínicos, médicos psiquiatras, terapeutas de pareja y nutricionistas con matrícula oficial comprobada en Bolivia.
            </p>

            {{-- Chips Rápidos de Categoría --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-2 text-xs">
                <a href="{{ route('buscar', request()->except(['categoria', 'page'])) }}" 
                   class="px-4 py-2 rounded-full font-bold transition-all whitespace-nowrap {{ !request('categoria') ? 'bg-forest text-white shadow-sm' : 'bg-white border border-forest-200 text-forest hover:bg-forest-50' }}">
                    🌿 Todas las Áreas
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('buscar', array_merge(request()->except(['categoria', 'page']), ['categoria' => $cat->slug])) }}" 
                       class="px-4 py-2 rounded-full font-bold transition-all whitespace-nowrap {{ request('categoria') === $cat->slug ? 'bg-forest text-white shadow-sm' : 'bg-white border border-forest-200 text-forest hover:bg-forest-50' }}">
                        {{ match($cat->slug) {
                            'psicologia' => '🧠 Psicología Clínica',
                            'psiquiatria' => '🩺 Psiquiatría Médica',
                            'bienestar-integral' => '🥗 Nutrición y Bienestar',
                            default => $cat->name
                        } }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-ms py-10" x-data="{ mobileFiltersOpen: false }">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- ─── Botón Filtros Mobile (< 1024px) ─── --}}
            <div class="lg:hidden flex items-center justify-between">
                <button @click="mobileFiltersOpen = true" class="btn-secondary w-full justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filtrar resultados ({{ $professionals->total() }})
                </button>
            </div>

            {{-- ─── Panel de Filtros Desktop ─── --}}
            <aside class="hidden lg:block w-72 flex-shrink-0">
                <form action="{{ route('buscar') }}" method="GET" class="card p-6 sticky top-24 space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-forest-50">
                        <h2 class="font-semibold text-ink text-base">Filtros</h2>
                        <a href="{{ route('buscar') }}" class="text-xs text-forest hover:underline">Limpiar</a>
                    </div>

                    {{-- Búsqueda por texto --}}
                    <div>
                        <label for="q" class="input-label">Buscar por nombre o palabra</label>
                        <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ej. Ana, ansiedad..." class="input">
                    </div>

                    {{-- Especialidad --}}
                    <div>
                        <label for="especialidad" class="input-label">Especialidad</label>
                        <select id="especialidad" name="especialidad" class="input">
                            <option value="">Todas las especialidades</option>
                            @foreach($specialties as $spec)
                                <option value="{{ $spec->slug }}" {{ request('especialidad') === $spec->slug ? 'selected' : '' }}>
                                    {{ $spec->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Modalidad --}}
                    <div>
                        <label class="input-label">Modalidad</label>
                        <div class="space-y-2 mt-2 text-sm">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="modalidad" value="" {{ !request('modalidad') ? 'checked' : '' }} class="text-forest focus:ring-forest">
                                <span>Cualquiera</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="modalidad" value="virtual" {{ request('modalidad') === 'virtual' ? 'checked' : '' }} class="text-forest focus:ring-forest">
                                <span>📹 Videollamada</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="modalidad" value="presential" {{ request('modalidad') === 'presential' ? 'checked' : '' }} class="text-forest focus:ring-forest">
                                <span>📍 Presencial en Potosí</span>
                            </label>
                        </div>
                    </div>

                    {{-- Género --}}
                    <div>
                        <label class="input-label">Preferencia del profesional</label>
                        <div class="space-y-2 mt-2 text-sm">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="genero" value="" {{ !request('genero') ? 'checked' : '' }} class="text-forest focus:ring-forest">
                                <span>Sin preferencia</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="genero" value="female" {{ request('genero') === 'female' ? 'checked' : '' }} class="text-forest focus:ring-forest">
                                <span>Mujer</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="genero" value="male" {{ request('genero') === 'male' ? 'checked' : '' }} class="text-forest focus:ring-forest">
                                <span>Varón</span>
                            </label>
                        </div>
                    </div>

                    {{-- Precio Máximo --}}
                    <div>
                        <label for="precio_max" class="input-label">Presupuesto máximo por sesión</label>
                        <select id="precio_max" name="precio_max" class="input">
                            <option value="">Cualquier precio</option>
                            <option value="80" {{ request('precio_max') === '80' ? 'selected' : '' }}>Hasta Bs 80</option>
                            <option value="100" {{ request('precio_max') === '100' ? 'selected' : '' }}>Hasta Bs 100</option>
                            <option value="120" {{ request('precio_max') === '120' ? 'selected' : '' }}>Hasta Bs 120</option>
                            <option value="150" {{ request('precio_max') === '150' ? 'selected' : '' }}>Hasta Bs 150</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center">Aplicar filtros</button>
                </form>
            </aside>

            {{-- ─── Lista de Resultados ─── --}}
            <main class="flex-1">
                <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
                    <p class="text-sm text-muted">
                        Mostrando <strong class="text-ink">{{ $professionals->total() }}</strong> profesionales en Potosí
                    </p>

                    {{-- Selector de orden --}}
                    <form action="{{ route('buscar') }}" method="GET" class="flex items-center gap-2 text-sm">
                        @foreach(request()->except(['orden', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <label for="orden" class="text-muted whitespace-nowrap">Ordenar por:</label>
                        <select id="orden" name="orden" onchange="this.form.submit()" class="input py-1.5 text-xs pr-8 w-auto">
                            <option value="" {{ !request('orden') ? 'selected' : '' }}>Recomendados</option>
                            <option value="precio_asc" {{ request('orden') === 'precio_asc' ? 'selected' : '' }}>Precio: menor a mayor</option>
                            <option value="precio_desc" {{ request('orden') === 'precio_desc' ? 'selected' : '' }}>Precio: mayor a menor</option>
                            <option value="rating" {{ request('orden') === 'rating' ? 'selected' : '' }}>Mejor valorados</option>
                        </select>
                    </form>
                </div>

                {{-- Grid de profesionales --}}
                @if($professionals->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($professionals as $prof)
                            <x-professional-card :professional="$prof" />
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $professionals->links() }}
                    </div>
                @else
                    {{-- Estado vacío amable --}}
                    <div class="card p-12 text-center max-w-md mx-auto my-12">
                        <div class="text-5xl mb-4">🌿</div>
                        <h3 class="font-serif text-xl font-semibold text-ink mb-2">No encontramos coincidencias</h3>
                        <p class="text-sm text-muted leading-relaxed mb-6">
                            Aún no hay resultados con esos filtros exactos. Prueba ampliando la búsqueda; estamos sumando más profesionales en Potosí permanentemente.
                        </p>
                        <a href="{{ route('buscar') }}" class="btn-secondary">Limpiar todos los filtros</a>
                    </div>
                @endif
            </main>
        </div>

        {{-- ─── Drawer Modal de Filtros Mobile ─── --}}
        <div x-show="mobileFiltersOpen" 
             x-cloak 
             class="fixed inset-0 z-50 overflow-y-auto lg:hidden"
             role="dialog" 
             aria-modal="true">
            <div class="fixed inset-0 bg-night/50 backdrop-blur-sm" @click="mobileFiltersOpen = false"></div>
            <div class="relative min-h-screen flex items-end sm:items-center justify-center p-0 sm:p-4">
                <div class="relative bg-white w-full max-w-lg rounded-t-3xl sm:rounded-3xl p-6 shadow-lifted max-h-[90vh] overflow-y-auto">
                    <div class="flex items-center justify-between pb-4 border-b border-forest-50 mb-6">
                        <h2 class="font-serif text-lg font-semibold text-ink">Filtros de búsqueda</h2>
                        <button @click="mobileFiltersOpen = false" class="p-2 text-muted hover:text-ink text-xl">✕</button>
                    </div>

                    <form action="{{ route('buscar') }}" method="GET" class="space-y-6">
                        <div>
                            <label class="input-label">Buscar por palabra</label>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nombre o especialidad..." class="input">
                        </div>
                        <div>
                            <label class="input-label">Especialidad</label>
                            <select name="especialidad" class="input">
                                <option value="">Todas</option>
                                @foreach($specialties as $spec)
                                    <option value="{{ $spec->slug }}" {{ request('especialidad') === $spec->slug ? 'selected' : '' }}>
                                        {{ $spec->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="input-label">Modalidad</label>
                            <select name="modalidad" class="input">
                                <option value="">Cualquiera</option>
                                <option value="virtual" {{ request('modalidad') === 'virtual' ? 'selected' : '' }}>Videollamada</option>
                                <option value="presential" {{ request('modalidad') === 'presential' ? 'selected' : '' }}>Presencial</option>
                            </select>
                        </div>
                        <div>
                            <label class="input-label">Precio Máximo</label>
                            <select name="precio_max" class="input">
                                <option value="">Cualquier precio</option>
                                <option value="80" {{ request('precio_max') === '80' ? 'selected' : '' }}>Hasta Bs 80</option>
                                <option value="100" {{ request('precio_max') === '100' ? 'selected' : '' }}>Hasta Bs 100</option>
                                <option value="120" {{ request('precio_max') === '120' ? 'selected' : '' }}>Hasta Bs 120</option>
                            </select>
                        </div>
                        <div class="pt-4 flex gap-3">
                            <a href="{{ route('buscar') }}" class="btn-secondary flex-1 justify-center">Limpiar</a>
                            <button type="submit" class="btn-primary flex-1 justify-center">Aplicar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
