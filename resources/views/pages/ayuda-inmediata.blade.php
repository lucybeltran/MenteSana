<x-app-layout>
    <x-slot:title>Recursos de Ayuda Inmediata — MenteSana</x-slot:title>
    <div class="container-ms py-16">
        <div class="max-w-3xl mx-auto">
            <div class="p-6 bg-cream border-2 border-gold rounded-3xl mb-10 text-center">
                <span class="text-4xl block mb-2">⚠️</span>
                <h1 class="font-serif text-2xl md:text-3xl font-bold text-ink mb-3">Información de Emergencia</h1>
                <p class="text-ink/80 text-sm leading-relaxed max-w-xl mx-auto">
                    <strong>MenteSana no es un servicio de atención de crisis de emergencia en tiempo real ni sustituye a una guardia médica.</strong> Si tú o alguien cercano está en riesgo inminente, recurre de inmediato a los servicios de auxilio o acude al centro de salud más cercano.
                </p>
            </div>

            <div class="card p-8 space-y-6">
                <h2 class="font-serif text-xl font-bold text-ink">Líneas de ayuda en Bolivia</h2>
                <div class="space-y-4 text-sm">
                    <div class="p-4 bg-forest-50 rounded-2xl flex items-start gap-4">
                        <span class="text-2xl">🚨</span>
                        <div>
                            <strong class="font-bold text-ink block">Policía / Emergencias Nacionales: 911 / 110</strong>
                            <p class="text-muted text-xs">Atención general de auxilio inmediato y seguridad.</p>
                        </div>
                    </div>
                    <div class="p-4 bg-forest-50 rounded-2xl flex items-start gap-4">
                        <span class="text-2xl">🏥</span>
                        <div>
                            <strong class="font-bold text-ink block">Emergencias Médicas / Ambulancia: 118 / 160</strong>
                            <p class="text-muted text-xs">Para traslados urgentes o emergencias de salud física.</p>
                        </div>
                    </div>
                    <div class="p-4 bg-forest-50 rounded-2xl flex items-start gap-4">
                        <span class="text-2xl">📞</span>
                        <div>
                            <strong class="font-bold text-ink block">Línea de Apoyo Psicológico y Contención Emocional:</strong>
                            <p class="text-muted text-xs">
                                <em>[Nota de MenteSana: VERIFICAR números oficiales vigentes de las defensorías y colegios de psicólogos de Potosí y Bolivia antes del lanzamiento piloto público].</em>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-forest-100 flex justify-between items-center flex-wrap gap-4">
                    <span class="text-xs text-muted">¿Deseas programar una sesión con cita previa?</span>
                    <a href="{{ route('buscar') }}" class="btn-primary btn-sm">Ver profesionales disponibles</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
