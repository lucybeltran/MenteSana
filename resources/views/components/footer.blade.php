<footer class="bg-night text-white/80 pt-16 pb-8" role="contentinfo">
    <div class="container-ms">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-white/10">

            {{-- ─── Marca ──────────────────────────────────────── --}}
            <div class="md:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 mb-4">
                    <x-logo class="h-9 w-9" variant="light" />
                    <span class="font-serif text-xl font-semibold">
                        <span class="text-white">Mente</span><span class="text-leaf">Sana</span>
                    </span>
                </a>
                <p class="text-sm text-white/60 leading-relaxed max-w-xs">
                    Tu bienestar, más cerca de ti.<br>
                    Conectamos a personas de Potosí con psicólogos calificados de forma rápida, accesible y confidencial.
                </p>
            </div>

            {{-- ─── Pacientes ───────────────────────────────────── --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-4">Para pacientes</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('buscar') }}"          class="hover:text-leaf transition-colors">Buscar psicólogo</a></li>
                    <li><a href="{{ route('como-funciona') }}"   class="hover:text-leaf transition-colors">Cómo funciona</a></li>
                    <li><a href="{{ route('blog.index') }}"      class="hover:text-leaf transition-colors">Recursos de bienestar</a></li>
                    <li><a href="{{ route('ayuda-inmediata') }}" class="hover:text-leaf transition-colors font-medium text-leaf/80">Ayuda inmediata</a></li>
                </ul>
            </div>

            {{-- ─── Profesionales ───────────────────────────────── --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-4">Para profesionales</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('para-profesionales') }}"    class="hover:text-leaf transition-colors">Únete a MenteSana</a></li>
                    <li><a href="{{ route('por-que-existimos') }}"     class="hover:text-leaf transition-colors">Nuestra misión</a></li>
                    <li><a href="{{ route('contacto') }}"              class="hover:text-leaf transition-colors">Contacto</a></li>
                </ul>
            </div>

            {{-- ─── Legal + Crisis ──────────────────────────────── --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-4">Legal y seguridad</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('privacidad') }}" class="hover:text-leaf transition-colors">Política de privacidad</a></li>
                    <li><a href="{{ route('terminos') }}"   class="hover:text-leaf transition-colors">Términos de servicio</a></li>
                </ul>

                <div class="mt-6 p-3 bg-white/5 rounded-xl border border-white/10 text-xs text-white/60 leading-relaxed">
                    <strong class="text-white/80">¿En crisis ahora?</strong><br>
                    Esta plataforma no es un servicio de emergencia.<br>
                    <a href="{{ route('ayuda-inmediata') }}" class="text-leaf underline underline-offset-2 hover:text-leaf-300">Ver recursos de ayuda →</a>
                </div>
            </div>
        </div>

        {{-- ─── Pie ─────────────────────────────────────────────────── --}}
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/40">
            <p>© {{ date('Y') }} MenteSana · Potosí, Bolivia · Hecho con cuidado 🌿</p>
            <p>Los datos de demostración en esta plataforma son <strong class="text-white/60">ficticios</strong> y no representan personas reales.</p>
        </div>
    </div>
</footer>
