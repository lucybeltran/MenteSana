{{-- Componente Toast / Flash message --}}
@props(['type' => 'success', 'message' => ''])

@php
    $colors = [
        'success' => 'bg-leaf-50 border-leaf text-forest-700',
        'error'   => 'bg-red-50 border-red-300 text-red-700',
        'info'    => 'bg-forest-50 border-forest-200 text-forest-700',
    ];
    $icons = [
        'success' => '✓',
        'error'   => '✕',
        'info'    => 'ℹ',
    ];
@endphp

<div x-data="{ show: true }"
     x-show="show"
     x-init="setTimeout(() => show = false, 4000)"
     x-transition:leave="transition ease-in duration-300"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 -translate-y-2"
     class="fixed top-20 right-4 z-50 max-w-sm w-full"
     role="alert"
     aria-live="polite"
     x-cloak>
    <div class="flex items-start gap-3 px-4 py-3 rounded-xl border shadow-card {{ $colors[$type] ?? $colors['info'] }}">
        <span class="text-base font-bold mt-0.5" aria-hidden="true">{{ $icons[$type] ?? $icons['info'] }}</span>
        <p class="text-sm font-medium flex-1">{{ $message }}</p>
        <button @click="show = false"
                class="text-current opacity-60 hover:opacity-100 transition-opacity ml-2 min-h-[24px] min-w-[24px] flex items-center justify-center"
                aria-label="Cerrar notificación">
            ✕
        </button>
    </div>
</div>
