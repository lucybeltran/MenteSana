{{-- Tarjeta de profesional --}}
@props(['professional'])

<article class="card group flex flex-col overflow-hidden relative {{ $professional->is_featured ? 'border-2 border-amber-300 shadow-lifted' : '' }}">
    
    {{-- Listón superior si es Destacado PRO --}}
    @if($professional->is_featured)
        <div class="bg-gradient-to-r from-amber-400 via-yellow-400 to-amber-500 text-night py-1 px-4 text-[11px] font-bold flex items-center justify-between">
            <span class="flex items-center gap-1">
                ⭐ ESPECIALISTA DESTACADO PRO
            </span>
            <span class="text-[10px] bg-night/10 px-2 py-0.2 rounded-full">Top Valoración</span>
        </div>
    @endif

    {{-- Foto y datos principales --}}
    <div class="flex gap-4 p-5">
        {{-- Avatar --}}
        <div class="flex-shrink-0 relative">
            @if ($professional->avatar_url)
                <img src="{{ $professional->avatar_url }}"
                     alt="Foto de {{ $professional->full_name }}"
                     class="w-16 h-16 rounded-2xl object-cover {{ $professional->is_featured ? 'ring-2 ring-amber-400' : '' }}"
                     loading="lazy">
            @else
                <div class="w-16 h-16 rounded-2xl bg-forest-100 flex items-center justify-center text-2xl font-serif text-forest-500 {{ $professional->is_featured ? 'ring-2 ring-amber-400' : '' }}">
                    {{ mb_substr($professional->full_name, 0, 1) }}
                </div>
            @endif

            @if($professional->is_featured)
                <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-amber-400 rounded-full flex items-center justify-center text-xs text-night font-bold shadow-sm" title="Destacado PRO">
                    ★
                </span>
            @endif
        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-1 flex-wrap">
                <h3 class="font-semibold text-ink text-base leading-tight truncate group-hover:text-forest transition-colors">
                    {{ $professional->full_name }}
                </h3>
                
                <div class="flex items-center gap-1 flex-shrink-0">
                    @if ($professional->is_featured)
                        <x-badge-featured />
                    @elseif ($professional->verification_status === 'approved')
                        <x-badge-verified />
                    @endif
                </div>
            </div>

            @if($professional->license_number)
                <div class="text-[11px] font-medium text-forest-700 flex items-center gap-1 mt-0.5">
                    <span>🏛️ {{ $professional->license_number }}</span>
                    @if($professional->university)
                        <span class="text-muted truncate">· {{ Str::limit($professional->university, 18) }}</span>
                    @endif
                </div>
            @endif

            {{-- Especialidades --}}
            <div class="flex flex-wrap gap-1 mt-2">
                @foreach ($professional->specialties->take(3) as $specialty)
                    <span class="text-xs text-muted bg-forest-50 px-2 py-0.5 rounded-full">
                        {{ $specialty->name }}
                    </span>
                @endforeach
                @if ($professional->specialties->count() > 3)
                    <span class="text-xs text-muted">+{{ $professional->specialties->count() - 3 }}</span>
                @endif
            </div>

            {{-- Rating --}}
            @if ($professional->review_count > 0)
                <div class="flex items-center gap-1.5 mt-2">
                    <div class="stars text-sm">★</div>
                    <span class="text-sm font-semibold text-ink">{{ number_format($professional->avg_rating, 1) }}</span>
                    <span class="text-xs text-muted">({{ $professional->review_count }} reseñas)</span>
                    @if($professional->completed_appointments_count > 0)
                        <span class="text-[10px] text-muted">· {{ $professional->completed_appointments_count }} citas</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Detalles: modalidad, precio --}}
    <div class="px-5 pb-4 flex items-center gap-3 text-xs text-muted border-t border-forest-50 pt-3 mt-auto">
        {{-- Modalidad --}}
        <span class="flex items-center gap-1">
            @if ($professional->modality === 'virtual' || $professional->modality === 'both')
                <span title="Videollamada">📹</span>
            @endif
            @if ($professional->modality === 'presential' || $professional->modality === 'both')
                <span title="Presencial">📍</span>
            @endif
            {{ match($professional->modality) {
                'presential' => 'Presencial',
                'virtual'    => 'Virtual',
                'both'       => 'Presencial y virtual',
                default      => ''
            } }}
        </span>

        <span class="text-forest-200">·</span>

        {{-- Precio --}}
        <span class="font-medium text-ink">
            Desde Bs {{ number_format($professional->price_from) }}
        </span>
    </div>

    {{-- CTA --}}
    <div class="px-5 pb-5">
        <a href="{{ route('profesionales.show', $professional->slug) }}"
           class="btn-primary w-full justify-center text-sm {{ $professional->is_featured ? 'bg-forest hover:bg-forest-700' : '' }}"
           aria-label="Ver perfil de {{ $professional->full_name }}">
            Ver perfil y agendar
        </a>
    </div>
</article>
