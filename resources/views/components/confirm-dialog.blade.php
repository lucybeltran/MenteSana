{{--
    Diálogo de confirmación y aviso propio de MenteSana (reemplaza confirm() y alert() del navegador).

    Uso en botones / enlaces / formularios:
        data-confirm="Mensaje"                    (obligatorio)
        data-confirm-title="Título"               (opcional)
        data-confirm-ok="Sí, cancelar cita"       (opcional, texto del botón principal)
        data-confirm-cancel="No, mantener"        (opcional)
        data-confirm-variant="danger|warning|success|info"  (opcional, por defecto danger)

    En JS:  msConfirm({...}).then(ok => ...)   ·   msAlert('Mensaje', 'warning')
--}}
<div id="ms-dialog" class="ms-dialog" role="dialog" aria-modal="true" aria-labelledby="ms-dialog-title" aria-describedby="ms-dialog-msg" hidden>
    <div class="ms-dialog__backdrop" data-ms-dismiss></div>
    <div class="ms-dialog__card" role="document">
        <div class="ms-dialog__icon" id="ms-dialog-icon" aria-hidden="true"></div>
        <h2 class="ms-dialog__title" id="ms-dialog-title">¿Estás segura/o?</h2>
        <p class="ms-dialog__msg" id="ms-dialog-msg"></p>
        <div class="ms-dialog__actions">
            <button type="button" class="ms-dialog__btn ms-dialog__btn--ghost" id="ms-dialog-cancel">No, volver</button>
            <button type="button" class="ms-dialog__btn ms-dialog__btn--primary" id="ms-dialog-ok">Sí, continuar</button>
        </div>
    </div>
</div>

<style>
    .ms-dialog { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 1.25rem; }
    .ms-dialog[hidden] { display: none; }
    .ms-dialog__backdrop { position: absolute; inset: 0; background: rgba(21, 36, 26, .45); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); opacity: 0; transition: opacity .2s ease; }
    .ms-dialog__card { position: relative; width: 100%; max-width: 410px; background: #fff; border-radius: 1.75rem; padding: 2rem 1.75rem 1.5rem; text-align: center;
        box-shadow: 0 30px 70px -20px rgba(21, 36, 26, .45), 0 0 0 1px rgba(75, 111, 68, .08);
        transform: translateY(14px) scale(.96); opacity: 0; transition: transform .22s cubic-bezier(.2, .9, .3, 1.2), opacity .2s ease; font-family: inherit; }
    .ms-dialog.is-open .ms-dialog__backdrop { opacity: 1; }
    .ms-dialog.is-open .ms-dialog__card { transform: none; opacity: 1; }
    .ms-dialog__icon { width: 64px; height: 64px; margin: 0 auto 1rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; font-size: 1.85rem; }
    .ms-dialog__icon svg { width: 30px; height: 30px; }
    .ms-dialog__title { font-family: 'Fraunces', Georgia, serif; font-weight: 700; font-size: 1.35rem; color: #15241A; line-height: 1.25; margin: 0 0 .5rem; }
    .ms-dialog__msg { color: #5B6B57; font-size: .95rem; line-height: 1.55; margin: 0 0 1.6rem; }
    .ms-dialog__actions { display: flex; gap: .65rem; flex-direction: column-reverse; }
    @media (min-width: 420px) { .ms-dialog__actions { flex-direction: row; } .ms-dialog__btn { flex: 1; } }
    .ms-dialog__btn { border: 0; cursor: pointer; border-radius: 9999px; padding: .8rem 1.1rem; font-weight: 600; font-size: .92rem; transition: transform .12s ease, box-shadow .15s ease, background .15s ease; font-family: inherit; }
    .ms-dialog__btn:active { transform: scale(.97); }
    .ms-dialog__btn:focus-visible { outline: 3px solid rgba(143, 191, 111, .6); outline-offset: 2px; }
    .ms-dialog__btn--ghost { background: #F1F5EE; color: #2F4A2B; }
    .ms-dialog__btn--ghost:hover { background: #E4ECDF; }
    .ms-dialog__btn--primary { color: #fff; box-shadow: 0 10px 22px -10px var(--ms-accent-shadow, rgba(75, 111, 68, .7)); background: var(--ms-accent, #4B6F44); }
    .ms-dialog__btn--primary:hover { filter: brightness(1.06); }
    .ms-dialog--danger  { --ms-accent: #C2453B; --ms-accent-shadow: rgba(194, 69, 59, .65); }
    .ms-dialog--danger  .ms-dialog__icon { background: #FDECEA; color: #C2453B; }
    .ms-dialog--warning { --ms-accent: #B7791F; --ms-accent-shadow: rgba(183, 121, 31, .6); }
    .ms-dialog--warning .ms-dialog__icon { background: #FDF4E1; color: #B7791F; }
    .ms-dialog--success { --ms-accent: #4B6F44; }
    .ms-dialog--success .ms-dialog__icon { background: #E8F2E2; color: #4B6F44; }
    .ms-dialog--info    { --ms-accent: #4B6F44; }
    .ms-dialog--info    .ms-dialog__icon { background: #E8F2E2; color: #4B6F44; }
    .ms-dialog.is-alert #ms-dialog-cancel { display: none; }
    body.ms-dialog-lock { overflow: hidden; }
</style>

<script>
(function () {
    if (window.msConfirm) return;

    const ICONS = {
        danger:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>',
        warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>',
        success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>',
        info:    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>',
    };
    const DEFAULT_TITLES = { danger: '¿Estás segura/o?', warning: '¿Deseas continuar?', success: '¡Listo!', info: 'Aviso' };

    let resolver = null, lastFocus = null;
    const $ = (id) => document.getElementById(id);

    function open(opts) {
        const root = $('ms-dialog');
        if (!root) return Promise.resolve(window.confirm(opts.message || ''));
        const variant = ICONS[opts.variant] ? opts.variant : 'danger';

        root.className = 'ms-dialog ms-dialog--' + variant + (opts.alert ? ' is-alert' : '');
        $('ms-dialog-icon').innerHTML = ICONS[variant];
        $('ms-dialog-title').textContent = opts.title || DEFAULT_TITLES[variant];
        $('ms-dialog-msg').textContent = opts.message || '';
        $('ms-dialog-ok').textContent = opts.ok || (opts.alert ? 'Entendido' : 'Sí, continuar');
        $('ms-dialog-cancel').textContent = opts.cancel || 'No, volver';

        lastFocus = document.activeElement;
        root.hidden = false;
        document.body.classList.add('ms-dialog-lock');
        requestAnimationFrame(() => { root.classList.add('is-open'); $(opts.alert ? 'ms-dialog-ok' : 'ms-dialog-cancel').focus(); });

        return new Promise((resolve) => { resolver = resolve; });
    }

    function close(result) {
        const root = $('ms-dialog');
        root.classList.remove('is-open');
        document.body.classList.remove('ms-dialog-lock');
        setTimeout(() => { root.hidden = true; }, 180);
        if (lastFocus && lastFocus.focus) lastFocus.focus();
        if (resolver) { const r = resolver; resolver = null; r(result); }
    }

    window.msConfirm = (opts) => open(typeof opts === 'string' ? { message: opts } : (opts || {}));
    window.msAlert = (message, variant = 'info', title = null) => open({ message, variant, title, alert: true });

    function optsFrom(el) {
        return {
            message: el.dataset.confirm,
            title:   el.dataset.confirmTitle,
            ok:      el.dataset.confirmOk,
            cancel:  el.dataset.confirmCancel,
            variant: el.dataset.confirmVariant || 'danger',
        };
    }

    document.addEventListener('DOMContentLoaded', () => {
        $('ms-dialog-ok').addEventListener('click', () => close(true));
        $('ms-dialog-cancel').addEventListener('click', () => close(false));
        document.querySelector('#ms-dialog [data-ms-dismiss]').addEventListener('click', () => close(false));
    });

    document.addEventListener('keydown', (e) => {
        const root = $('ms-dialog');
        if (!root || root.hidden) return;
        if (e.key === 'Escape') { e.preventDefault(); close(false); }
        if (e.key === 'Tab') {
            const f = [$('ms-dialog-cancel'), $('ms-dialog-ok')].filter((b) => b.offsetParent !== null);
            const i = f.indexOf(document.activeElement);
            e.preventDefault();
            f[(i + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus();
        }
    });

    // Botones y enlaces con data-confirm
    document.addEventListener('click', (e) => {
        const el = e.target.closest('[data-confirm]:not(form)');
        if (!el) return;
        if (el.dataset.msConfirmed === '1') { delete el.dataset.msConfirmed; return; }
        e.preventDefault();
        e.stopImmediatePropagation();
        msConfirm(optsFrom(el)).then((ok) => {
            if (!ok) return;
            const form = el.form || el.closest('form');
            if (el.tagName === 'A' && el.href) { window.location.href = el.href; return; }
            if (form) {
                if (form.requestSubmit) form.requestSubmit(el.type === 'submit' ? el : undefined);
                else form.submit();
                return;
            }
            el.dataset.msConfirmed = '1';
            el.click();
        });
    }, true);

    // Formularios con data-confirm (confirmación al enviar)
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form.matches || !form.matches('form[data-confirm]')) return;
        if (form.dataset.msConfirmed === '1') { delete form.dataset.msConfirmed; return; }
        e.preventDefault();
        msConfirm(optsFrom(form)).then((ok) => {
            if (!ok) return;
            form.dataset.msConfirmed = '1';
            if (form.requestSubmit) form.requestSubmit(e.submitter || undefined); else form.submit();
        });
    }, true);
})();
</script>
