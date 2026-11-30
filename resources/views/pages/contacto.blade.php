<x-app-layout>
    <x-slot:title>Contacto — MenteSana</x-slot:title>
    <div class="container-ms py-16">
        <div class="max-w-xl mx-auto card p-8 sm:p-10">
            <h1 class="font-serif text-3xl font-bold text-ink mb-2">Contáctanos</h1>
            <p class="text-sm text-muted mb-8">¿Tienes dudas, sugerencias o quieres sumarte como institución en Potosí? Escríbenos.</p>
            <form class="space-y-4" onsubmit="event.preventDefault(); msAlert('Nos pondremos en contacto contigo muy pronto.', 'success', '¡Gracias por tu mensaje!'); this.reset();">
                <div>
                    <label class="input-label">Nombre completo</label>
                    <input type="text" required class="input" placeholder="Tu nombre">
                </div>
                <div>
                    <label class="input-label">Correo electrónico</label>
                    <input type="email" required class="input" placeholder="correo@ejemplo.com">
                </div>
                <div>
                    <label class="input-label">Mensaje</label>
                    <textarea rows="4" required class="input" placeholder="¿En qué te podemos ayudar?"></textarea>
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Enviar mensaje</button>
            </form>
        </div>
    </div>
</x-app-layout>
