{{-- Badge "Destacado PRO" tipo Check Azul/Dorado --}}
@props(['size' => 'sm'])

<span class="inline-flex items-center gap-1.5 font-bold {{ $size === 'lg' ? 'text-xs px-3 py-1' : 'text-[11px] px-2.5 py-0.5' }} rounded-full bg-gradient-to-r from-amber-400 to-yellow-500 text-night shadow-sm border border-yellow-300/60"
      title="Especialista Destacado PRO: Verificado, alta calificación y puntualidad de atención" 
      role="img" 
      aria-label="Destacado PRO">
    <svg class="{{ $size === 'lg' ? 'w-3.5 h-3.5' : 'w-3 h-3' }} text-night fill-current" viewBox="0 0 20 20">
        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
    </svg>
    <span>PRO Destacado</span>
</span>
