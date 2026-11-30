@props(['class' => 'h-10 w-10', 'variant' => 'default'])

<img src="{{ asset('images/mentesana-logo-icon.png') }}" 
     alt="Logo MenteSana" 
     {{ $attributes->merge(['class' => $class . ' object-contain rounded-full shadow-sm']) }}
     loading="eager">
