@props(['guard' => 'web'])

@php
    $bellUser = \App\Support\RoleAuth::user($guard);
    if ($bellUser) {
        if ($guard === 'admin' && $bellUser->hasRole('admin')) {
            $q = \App\Models\AdminNotification::where('is_read', false);
            $initUnread = (clone $q)->count();
            $initLatest = (int) ((clone $q)->max('id') ?? 0);
            $initItems  = (clone $q)->latest()->take(10)->get()->map(fn($n) => [
                'id'      => $n->id,
                'title'   => $n->title,
                'message' => $n->message,
                'time'    => $n->created_at->diffForHumans(),
                'link'    => route('admin.dashboard') . '?tab=' . ($n->action_tab ?: 'resumen'),
            ])->values();
        } else {
            $q = \App\Models\UserNotification::where('user_id', $bellUser->id)->where('is_read', false);
            $initUnread = (clone $q)->count();
            $initLatest = (int) ((clone $q)->max('id') ?? 0);
            $initItems  = (clone $q)->latest()->take(10)->get()->map(fn($n) => [
                'id'      => $n->id,
                'title'   => $n->title,
                'message' => $n->message,
                'time'    => $n->created_at->diffForHumans(),
                'link'    => $n->link ?: ($guard === 'professional' ? route('profesional.panel') : route('dashboard')),
            ])->values();
        }
    } else {
        $initUnread = 0;
        $initLatest = 0;
        $initItems  = [];
    }
@endphp

@if($bellUser)
<div class="relative"
     x-data="{
         open: false,
         unreadCount: {{ (int) $initUnread }},
         latestId: {{ (int) $initLatest }},
         items: @js($initItems),
         liveAlert: null,
         playSoftChime() {
             try {
                 const ctx = new (window.AudioContext || window.webkitAudioContext)();
                 const osc = ctx.createOscillator();
                 const gain = ctx.createGain();
                 osc.type = 'sine';
                 osc.frequency.setValueAtTime(784, ctx.currentTime);
                 gain.gain.setValueAtTime(0.06, ctx.currentTime);
                 gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                 osc.connect(gain);
                 gain.connect(ctx.destination);
                 osc.start();
                 osc.stop(ctx.currentTime + 0.35);
             } catch (e) {}
         },
         pollNotifications() {
             fetch('{{ route('notificaciones.tiempo-real') }}?guard={{ $guard }}', {
                 headers: { 'Accept': 'application/json' }
             })
             .then(r => r.json())
             .then(data => {
                 if (!data || !data.authenticated) return;
                 if (data.latest_id > this.latestId && data.items && data.items.length > 0) {
                     this.liveAlert = data.items[0];
                     this.playSoftChime();
                     setTimeout(() => {
                         if (this.liveAlert && this.liveAlert.id === data.items[0].id) {
                             this.liveAlert = null;
                         }
                     }, 9000);
                 }
                 this.latestId = data.latest_id;
                 this.unreadCount = data.unread_count;
                 this.items = data.items;
             })
             .catch(() => {});
         },
         openNotification(item) {
             const id = item.id;
             const targetUrl = item.link;
             this.items = this.items.filter(i => i.id !== id);
             this.unreadCount = Math.max(0, this.unreadCount - 1);
             if (this.liveAlert && this.liveAlert.id === id) {
                 this.liveAlert = null;
             }
             fetch('/notificaciones/' + id + '/abrir', {
                 method: 'POST',
                 keepalive: true,
                 headers: {
                     'Content-Type': 'application/json',
                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                     'Accept': 'application/json'
                 },
                 body: JSON.stringify({ _guard: '{{ $guard }}' })
             }).finally(() => {
                 window.location.href = targetUrl;
             });
         },
         markAllRead() {
             fetch('{{ route('notificaciones.leer-tiempo-real') }}', {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/json',
                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                     'Accept': 'application/json'
                 },
                 body: JSON.stringify({ _guard: '{{ $guard }}' })
             })
             .then(() => {
                 this.unreadCount = 0;
                 this.items = [];
                 this.liveAlert = null;
             })
             .catch(() => {});
         },
         init() {
             setInterval(() => this.pollNotifications(), 3500);
         }
     }">

    {{-- Ícono de Notificaciones --}}
    <button type="button"
            @click="open = !open"
            class="relative p-2 rounded-xl border border-forest-100 bg-forest-50/70 hover:bg-forest-100 text-ink transition-all flex items-center justify-center"
            title="Notificaciones en tiempo real">
        <span class="text-base leading-none">🔔</span>
        <span x-show="unreadCount > 0"
              x-cloak
              x-text="unreadCount > 9 ? '9+' : unreadCount"
              class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center shadow animate-pulse">
        </span>
    </button>

    {{-- Lista desplegable: al entrar a cualquiera, desaparece automáticamente --}}
    <div x-show="open"
         x-cloak
         @click.outside="open = false"
         x-transition
         class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-lifted border border-forest-100 z-50 overflow-hidden">
        <div class="px-4 py-3 bg-forest-50/80 border-b border-forest-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <strong class="text-xs font-bold text-ink">🔔 Notificaciones</strong>
                <span x-show="unreadCount > 0" class="text-[10px] bg-red-100 text-red-700 font-bold px-2 py-0.2 rounded-full" x-text="unreadCount + ' pendiente(s)'"></span>
            </div>
            <button type="button" x-show="unreadCount > 0" @click="markAllRead()" class="text-[11px] font-semibold text-forest hover:underline">
                Limpiar todas
            </button>
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-forest-50">
            <template x-if="items.length === 0">
                <div class="p-6 text-center text-xs text-muted">
                    ✓ Estás al día. No tienes notificaciones pendientes.
                </div>
            </template>

            <template x-for="item in items" :key="item.id">
                <button type="button"
                        @click="openNotification(item)"
                        class="w-full text-left block px-4 py-3 bg-amber-50/40 hover:bg-forest-50 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <strong class="text-xs text-ink leading-snug" x-text="item.title"></strong>
                        <span class="w-2 h-2 rounded-full bg-red-500 flex-shrink-0 mt-1"></span>
                    </div>
                    <p class="text-[11px] text-muted mt-1 leading-relaxed" x-text="item.message"></p>
                    <span class="text-[10px] text-forest-500 font-semibold block mt-1" x-text="item.time + ' · Clic para abrir'"></span>
                </button>
            </template>
        </div>
    </div>

    {{-- Aviso flotante en tiempo real --}}
    <div x-show="liveAlert"
         x-cloak
         x-transition
         class="fixed bottom-5 right-5 z-50 max-w-sm w-full bg-night text-white p-4 rounded-2xl shadow-lifted border-2 border-leaf space-y-2">
        <div class="flex items-start justify-between gap-2">
            <span class="text-[10px] font-bold uppercase tracking-wider text-leaf">🔔 Nueva notificación en tiempo real</span>
            <button type="button" @click="liveAlert = null" class="text-white/60 hover:text-white text-xs">✕</button>
        </div>
        <strong class="text-sm font-bold block text-white" x-text="liveAlert ? liveAlert.title : ''"></strong>
        <p class="text-xs text-white/80 leading-relaxed" x-text="liveAlert ? liveAlert.message : ''"></p>
        <div class="pt-1 flex items-center justify-end gap-2">
            <button type="button"
                    @click="if(liveAlert) openNotification(liveAlert)"
                    class="px-3 py-1.5 rounded-xl bg-leaf text-night font-bold text-xs hover:bg-leaf-300">
                Ver ahora →
            </button>
        </div>
    </div>
</div>
@endif
