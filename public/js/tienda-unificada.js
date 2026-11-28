document.addEventListener('DOMContentLoaded', () => {
    const nav = document.getElementById('floatingNavbar');
    const prodBtn = document.getElementById('productosMenuBtn');
    const mega = document.getElementById('productosMegaMenu');
    const backdrop = document.getElementById('megaBackdrop');
    const account = document.getElementById('mimishiAccount');

    function positionMega() {
        if (!nav || !mega) return;
        const top = Math.max(0, nav.getBoundingClientRect().bottom) + 9;
        mega.style.top = `${top}px`;
        mega.style.maxHeight = `calc(100dvh - ${top + 14}px)`;
    }

    function toggleMega(open) {
        if (!mega || !prodBtn || !backdrop) return;
        const isOpen = typeof open === 'boolean' ? open : !mega.classList.contains('open');
        if (isOpen && account) account.open = false;
        positionMega();
        mega.classList.toggle('open', isOpen);
        backdrop.classList.toggle('open', isOpen);
        prodBtn.classList.toggle('active', isOpen);
        prodBtn.setAttribute('aria-expanded', String(isOpen));
        mega.setAttribute('aria-hidden', String(!isOpen));
        mega.inert = !isOpen;
    }

    toggleMega(false);
    prodBtn?.addEventListener('click', () => toggleMega());
    backdrop?.addEventListener('click', () => toggleMega(false));
    mega?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => toggleMega(false)));
    account?.addEventListener('toggle', () => { if (account.open) toggleMega(false); });
    document.addEventListener('click', event => { if (account?.open && !account.contains(event.target)) account.open = false; });

    let lastScrollY = window.scrollY || 0;
    let scrollTicking = false;

    function onScroll() {
        const currentY = Math.max(0, window.scrollY || 0);
        const delta = currentY - lastScrollY;
        const menuOpen = (mega && mega.classList.contains('open')) || (account && account.open);

        if (nav) {
            nav.classList.toggle('is-scrolled', currentY > 30);

            if (currentY <= 45) {
                nav.classList.remove('nav-hidden', 'nav-floating-show');
            } else if (menuOpen) {
                nav.classList.remove('nav-hidden');
                nav.classList.add('nav-floating-show');
            } else if (delta > 6 && currentY > 95) {
                nav.classList.add('nav-hidden');
                nav.classList.remove('nav-floating-show');
            } else if (delta < -6) {
                nav.classList.remove('nav-hidden');
                nav.classList.add('nav-floating-show');
            }
        }

        positionMega();
        lastScrollY = currentY;
        scrollTicking = false;
    }

    window.addEventListener('scroll', () => {
        if (!scrollTicking) {
            window.requestAnimationFrame(onScroll);
            scrollTicking = true;
        }
    }, { passive: true });
    window.addEventListener('resize', onScroll);
    onScroll();

    document.addEventListener('keydown', event => { if (event.key === 'Escape') { toggleMega(false); if (account) account.open = false; } });

    const dialog = document.getElementById('mimishiAuth');
    if (!dialog || typeof dialog.showModal !== 'function') return;
    const errorBox = dialog.querySelector('.auth-errors');
    const forms = Array.from(dialog.querySelectorAll('[data-auth-form]'));
    let mode = 'login';
    let lastFocus = null;
    let requestedNext = null;
    function showErrors(messages) {
        errorBox.replaceChildren();
        for (const message of messages) { const p = document.createElement('p'); p.textContent = message; errorBox.appendChild(p); }
        errorBox.hidden = !messages.length;
    }
    function setMode(value, clearErrors = true) {
        mode = value === 'registro' ? 'registro' : 'login';
        forms.forEach(form => { form.hidden = form.dataset.authForm !== mode; });
        dialog.querySelectorAll('[data-auth-switch]').forEach(btn => btn.setAttribute('aria-pressed', String(btn.dataset.authSwitch === mode)));
        dialog.querySelector('#authTitulo').textContent = mode === 'login' ? '¡Qué gusto verte!' : '¡Bienvenido a MIMISHI!';
        dialog.querySelector('.auth-intro').textContent = mode === 'login' ? 'Ingresa y encuentra todo para tu gato.' : 'Crea tu cuenta y disfruta de tu próxima compra.';
        if (clearErrors) showErrors([]);
    }
    function open(value, clearErrors = true) {
        toggleMega(false);
        if (account) account.open = false;
        setMode(value, clearErrors);
        if (!dialog.open) { lastFocus = document.activeElement; dialog.showModal(); document.body.classList.add('auth-open'); }
        dialog.querySelector(`form[data-auth-form="${mode}"] input:not([type=hidden])`)?.focus();
    }
    dialog.querySelector('.auth-close').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
    dialog.addEventListener('close', () => { document.body.classList.remove('auth-open'); lastFocus?.focus?.(); });
    dialog.querySelectorAll('[data-auth-switch]').forEach(btn => btn.addEventListener('click', () => setMode(btn.dataset.authSwitch)));
    document.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const anchor = event.target.closest('a[href]'); if (!anchor) return;
        const url = new URL(anchor.href, location.href);
        const loginUrl = new URL(dialog.dataset.login, location.href);
        const regUrl = new URL(dialog.dataset.registro, location.href);
        const target = anchor.dataset.auth || (url.origin === location.origin && url.pathname === loginUrl.pathname ? 'login' : url.origin === location.origin && url.pathname === regUrl.pathname ? 'registro' : null);
        if (target) {
            event.preventDefault();
            if (account) account.open = false;
            requestedNext = anchor.dataset.authNext || null;
            open(target);
        }
    });
    forms.forEach(form => form.addEventListener('submit', async event => {
        if (!window.fetch) return;
        event.preventDefault(); showErrors([]);
        const btn = form.querySelector('button[type=submit]'); btn.disabled = true;
        const label = btn.textContent; btn.textContent = 'Procesando…';
        try {
            const response = await fetch(form.action, {method:'POST', body:new FormData(form), credentials:'same-origin', headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}});
            const data = await response.json().catch(() => ({}));
            if (response.ok) {
                const target = new URL(data.redirect || requestedNext || location.href, location.origin);
                const next = target.origin === location.origin ? target : new URL(location.href);
                next.searchParams.delete('auth');
                location.assign(next.href); return;
            }
            const messages = data.errors ? Object.values(data.errors).flat() : [response.status === 419 ? 'Tu sesión expiró. Recarga la página y vuelve a intentarlo.' : response.status === 429 ? 'Demasiados intentos. Inténtalo más tarde.' : 'No fue posible completar la solicitud. Inténtalo nuevamente.'];
            showErrors(messages);
        } catch { showErrors(['No se pudo conectar con el servidor. Revisa tu conexión e inténtalo nuevamente.']); }
        finally { btn.disabled = false; btn.textContent = label; }
    }));
    if (['login','registro'].includes(dialog.dataset.inicial)) open(dialog.dataset.inicial, false);
});