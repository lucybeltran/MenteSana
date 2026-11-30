<x-app-layout>
    <x-slot:title>Cómo funciona — MenteSana</x-slot:title>
    <div class="container-ms py-16">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <span class="text-xs font-bold uppercase tracking-widest text-leaf mb-2 block">Paso a paso</span>
            <h1 class="font-serif text-display-md text-ink mb-4">¿Cómo funciona MenteSana?</h1>
            <p class="text-muted text-lg">Diseñado para que buscar y recibir apoyo psicológico sea tan simple como enviar un mensaje.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="card p-8 text-center space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-forest-100 text-forest text-3xl flex items-center justify-center mx-auto">1</div>
                <h3 class="font-serif text-xl font-bold text-ink">Explora y filtra</h3>
                <p class="text-sm text-muted leading-relaxed">Filtra por motivo de consulta (ansiedad, estrés, pareja...), modalidad (virtual o presencial en Potosí) y rango de precio.</p>
            </div>
            <div class="card p-8 text-center space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-leaf-100 text-forest text-3xl flex items-center justify-center mx-auto">2</div>
                <h3 class="font-serif text-xl font-bold text-ink">Elige tu horario</h3>
                <p class="text-sm text-muted leading-relaxed">Revisa los horarios libres del especialista y reserva en menos de 2 minutos. Si lo prefieres, puedes agendar con un alias.</p>
            </div>
            <div class="card p-8 text-center space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-cream text-ink text-3xl flex items-center justify-center mx-auto">3</div>
                <h3 class="font-serif text-xl font-bold text-ink">Asiste a tu sesión</h3>
                <p class="text-sm text-muted leading-relaxed">Recibes el enlace de videollamada o la ubicación exacta de la consulta en Potosí. El pago es directo con el profesional.</p>
            </div>
        </div>
        <div class="text-center mt-12">
            <a href="{{ route('buscar') }}" class="btn-primary btn-lg">Buscar psicólogo ahora</a>
        </div>
    </div>
</x-app-layout>
