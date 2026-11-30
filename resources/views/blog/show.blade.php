<x-app-layout>
    <x-slot:title>{{ $article->title }} — MenteSana</x-slot:title>
    <x-slot:description>{{ $article->seo_description ?? Str::limit(strip_tags($article->body), 150) }}</x-slot:description>

    <div class="container-ms py-12 max-w-3xl">
        <a href="{{ route('blog.index') }}" class="text-xs font-semibold text-forest hover:underline mb-6 inline-block">← Volver a todos los recursos</a>

        <article class="card p-8 md:p-12">
            @if($article->category)
                <span class="text-xs font-semibold text-forest bg-forest-50 px-3 py-1 rounded-full mb-4 inline-block">{{ $article->category }}</span>
            @endif

            <h1 class="font-serif text-3xl md:text-4xl font-bold text-ink mb-4 leading-tight">{{ $article->title }}</h1>
            
            <div class="text-xs text-muted mb-8 pb-4 border-b border-forest-100 flex items-center gap-4">
                <span>Publicado el {{ $article->published_at ? $article->published_at->format('d \d\e F, Y') : '' }}</span>
                <span>•</span>
                <span>Equipo Editorial MenteSana</span>
            </div>

            <div class="prose max-w-none text-ink/80 text-base leading-relaxed space-y-4">
                {!! $article->body !!}
            </div>

            <div class="mt-12 p-6 bg-forest-50 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <h3 class="font-serif font-bold text-ink">¿Sientes que necesitas hablar con alguien?</h3>
                    <p class="text-xs text-muted">Encuentra un especialista verificado en Potosí.</p>
                </div>
                <a href="{{ route('buscar') }}" class="btn-primary text-sm whitespace-nowrap">Buscar psicólogo</a>
            </div>
        </article>
    </div>
</x-app-layout>
