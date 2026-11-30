{{-- Componente Modal / Botón Compartir Perfil --}}
@props(['url', 'name'])

<div x-data="{ shareModalOpen: false, linkCopied: false }">
    {{-- Botón visible --}}
    <button type="button" @click="shareModalOpen = true" 
            class="btn-secondary w-full justify-center text-xs gap-1.5 font-bold shadow-sm">
        <svg class="w-4 h-4 text-forest" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
        </svg>
        📤 Compartir Perfil
    </button>

    {{-- Modal flotante --}}
    <div x-show="shareModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" 
         aria-modal="true">
        <div class="fixed inset-0 bg-night/60 backdrop-blur-sm" @click="shareModalOpen = false"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="relative bg-white w-full max-w-md rounded-3xl p-6 sm:p-8 shadow-lifted text-left space-y-5" @click.away="shareModalOpen = false">
                <div class="flex items-center justify-between pb-3 border-b border-forest-50">
                    <h3 class="font-serif font-bold text-lg text-ink">Compartir perfil profesional</h3>
                    <button @click="shareModalOpen = false" class="text-muted hover:text-ink text-xl">✕</button>
                </div>

                <p class="text-xs text-muted leading-relaxed">
                    Comparte el enlace verificado de <strong>{{ $name }}</strong> para que otras personas puedan agendar su consulta:
                </p>

                {{-- Campo con botón copiar --}}
                <div class="flex items-center gap-2">
                    <input type="text" readonly value="{{ $url }}" class="input text-xs font-mono bg-forest-50/50 py-2">
                    <button type="button" 
                            @click="navigator.clipboard.writeText('{{ $url }}'); linkCopied = true; setTimeout(() => linkCopied = false, 2500)" 
                            class="btn-primary text-xs whitespace-nowrap">
                        <span x-show="!linkCopied">Copiar</span>
                        <span x-show="linkCopied" x-cloak>✓ ¡Copiado!</span>
                    </button>
                </div>

                {{-- Opciones directas a redes sociales --}}
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="https://wa.me/?text={{ urlencode('Te recomiendo el perfil verificado de ' . $name . ' en MenteSana: ' . $url) }}" 
                       target="_blank" 
                       class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-center gap-2 hover:bg-emerald-100 transition-colors">
                        💬 WhatsApp
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}" 
                       target="_blank" 
                       class="p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-bold flex items-center justify-center gap-2 hover:bg-blue-100 transition-colors">
                        📘 Facebook
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
