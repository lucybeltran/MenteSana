<x-app-layout>
    <x-slot:title>Recursos de Bienestar y Salud Mental — MenteSana</x-slot:title>
    <div class="bg-forest-50/50 py-12 border-b border-forest-100">
        <div class="container-ms">
            <span class="text-xs font-bold uppercase tracking-widest text-leaf mb-2 block">Aprender y cuidar</span>
            <h1 class="font-serif text-display-md text-ink mb-3">Recursos para tu bienestar</h1>
            <p class="text-muted text-base max-w-2xl">Artículos, herramientas y reflexiones para entender lo que sientes y desmitificar la salud mental.</p>
        </div>
    </div>

    <div class="container-ms py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($articles as $article)
                <article class="card flex flex-col group overflow-hidden">
                    <div class="p-6 flex-1">
                        @if($article->category)
                            <span class="text-xs font-semibold text-forest bg-forest-50 px-2.5 py-1 rounded-full mb-3 inline-block">{{ $article->category }}</span>
                        @endif
                        <h2 class="font-serif text-xl font-bold text-ink mb-3 group-hover:text-forest transition-colors leading-snug">
                            <a href="{{ route('blog.show', $article->slug) }}">{{ $article->title }}</a>
                        </h2>
                        <p class="text-sm text-muted leading-relaxed line-clamp-3">
                            {{ Str::limit(strip_tags($article->body), 130) }}
                        </p>
                    </div>
                    <div class="px-6 pb-6 pt-2 border-t border-forest-50 flex items-center justify-between text-xs text-muted">
                        <span>{{ $article->published_at ? $article->published_at->format('d M, Y') : '' }}</span>
                        <a href="{{ route('blog.show', $article->slug) }}" class="text-forest font-semibold hover:underline">Leer artículo →</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-app-layout>
