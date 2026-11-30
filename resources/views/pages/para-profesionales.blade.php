<x-app-layout>
    <x-slot:title>Para Profesionales — MenteSana</x-slot:title>
    <div class="container-ms py-16">
        <div class="max-w-3xl mx-auto text-center mb-12">
            <span class="text-xs font-bold uppercase tracking-widest text-leaf mb-2 block">Comunidad de Especialistas</span>
            <h1 class="font-serif text-display-md text-ink mb-4">Llega a más personas que necesitan tu apoyo en Potosí</h1>
            <p class="text-muted text-base">Organiza tu agenda con facilidad, visibiliza tu experiencia y reduce el tiempo administrativo.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto mb-12">
            <div class="card p-6 border-t-4 border-forest">
                <h3 class="font-serif font-bold text-lg mb-2">Visibilidad Real</h3>
                <p class="text-sm text-muted">Aparece en el directorio verificado para pacientes de Potosí que buscan activamente tu especialidad.</p>
            </div>
            <div class="card p-6 border-t-4 border-leaf">
                <h3 class="font-serif font-bold text-lg mb-2">Agenda Digital</h3>
                <p class="text-sm text-muted">Tus pacientes reservan según tus horarios disponibles y reciben recordatorios automáticos.</p>
            </div>
            <div class="card p-6 border-t-4 border-gold">
                <h3 class="font-serif font-bold text-lg mb-2">Cero Trabas</h3>
                <p class="text-sm text-muted">El paciente te abona la consulta directamente a ti por transferencia, QR o efectivo.</p>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('registro-profesional') }}" class="btn-primary btn-lg">Postular como profesional</a>
        </div>
    </div>
</x-app-layout>
