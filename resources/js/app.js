import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

Alpine.plugin(focus);
window.Alpine = Alpine;

/* ---------------------------------------------------------------------------
 * reCAPTCHA v2 (checkbox): loaded lazily, only when a form is about to be used,
 * with explicit rendering so many widgets can live on one page (incl. the modal).
 * ------------------------------------------------------------------------- */
let recaptchaReady;
function loadRecaptcha() {
    if (recaptchaReady) return recaptchaReady;
    recaptchaReady = new Promise((resolve, reject) => {
        window.__gtRecaptchaLoaded = () => resolve(window.grecaptcha);
        const s = document.createElement('script');
        s.src = 'https://www.google.com/recaptcha/api.js?render=explicit&onload=__gtRecaptchaLoaded';
        s.async = true;
        s.onerror = reject;
        document.head.appendChild(s);
    });
    return recaptchaReady;
}

window.renderCaptcha = async function (el) {
    if (!el || el.dataset.rendered || !el.dataset.sitekey) return;
    el.dataset.rendered = '1';
    try {
        const g = await loadRecaptcha();
        g.ready(() => { el.dataset.widgetId = g.render(el, { sitekey: el.dataset.sitekey }); });
    } catch (e) {
        el.dataset.rendered = '';
        el.insertAdjacentHTML('beforeend', '<p class="field-error">Could not load the security check. Please refresh the page.</p>');
    }
};

/* Any element with data-enquiry opens the enquiry modal (optional data-topic / data-package).
 * One delegated listener instead of an Alpine component per button keeps the page light. */
document.addEventListener('click', (e) => {
    const el = e.target.closest('[data-enquiry]');
    if (!el) return;
    e.preventDefault();
    window.dispatchEvent(new CustomEvent('open-enquiry', { detail: { topic: el.dataset.topic || '', packageId: el.dataset.package || '' } }));
});

function pushEvent(payload) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(payload);
}

/* ---------------------------------------------------------------------------
 * Enquiry form (shared by every form): submits via fetch, shows inline errors,
 * then redirects to the Thank You page. Works as a normal POST without JS.
 * ------------------------------------------------------------------------- */
Alpine.data('enquiryForm', (formName) => ({
    errors: {},
    sending: false,
    success: false,
    formError: '',
    // Phone: the selected country's dial code lives IN the number field ("+61 431 862 705"). The server checks the whole number.
    dialChange() {
        const sel = this.$root.querySelector("select[name=country_code]");
        const input = this.$root.querySelector("input[name=phone]");
        if (!sel || !input) return;
        const opt = sel.selectedOptions[0];
        const fill = opt?.dataset.fill || '';
        let rest = input.value.trim();
        // drop the previous country's base code (+1 / +61), keep the digits after it
        const base = [...new Set([...sel.options].map((o) => o.dataset.dial).filter(Boolean))].sort((x, y) => y.length - x.length).find((d) => rest.startsWith(d));
        if (base) rest = rest.slice(base.length).trim();
        // an area code already in the fill (+1 340) is not repeated
        const area = fill.slice((opt?.dataset.dial || '').length).trim();
        if (area && rest.startsWith(area)) rest = rest.slice(area.length).trim();
        input.value = fill + ' ' + rest;
        if (this.errors.phone) this.errors.phone = '';
    },
    // Typing/pasting a different country's code ("+61...") switches the country to match; the code can't be deleted by accident.
    phoneTyped() {
        const sel = this.$root.querySelector("select[name=country_code]");
        const input = this.$root.querySelector("input[name=phone]");
        if (!sel || !input) return;
        const v = input.value.trim();
        if (v === '') { input.value = (sel.selectedOptions[0]?.dataset.fill || '') + ' '; return; }
        if (!v.startsWith('+')) { input.value = (sel.selectedOptions[0]?.dataset.fill || '') + ' ' + v; return; }
        const dial = sel.selectedOptions[0]?.dataset.dial || '';
        if (v.startsWith(dial)) return;
        const match = [...sel.options].find((o) => v.startsWith(o.dataset.dial || '#'));
        if (match) { sel.value = match.value; }
    },
    init() {
        const phone = this.$root.querySelector("input[name=phone]");
        if (phone && !phone.value.trim()) this.dialChange();
        const slot = this.$el.querySelector('.captcha-slot');
        if (!slot) return;
        // Render the checkbox when the form is actually on screen (also true when the modal opens).
        const io = new IntersectionObserver((entries) => {
            if (entries.some((e) => e.isIntersecting)) {
                window.renderCaptcha(slot);
                io.disconnect();
            }
        }, { rootMargin: '200px' });
        io.observe(slot);
    },
    async submit() {
        this.errors = {};
        this.formError = '';
        this.sending = true;
        const form = this.$el.tagName === 'FORM' ? this.$el : this.$el.querySelector('form');
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
                credentials: 'same-origin',
            });
            if (res.status === 422) {
                const body = await res.json();
                Object.entries(body.errors || {}).forEach(([k, v]) => (this.errors[k.replace(/\..*/, '')] = v[0]));
                this.formError = 'Please check the highlighted fields.';
                if (window.grecaptcha && form.querySelector('.captcha-slot[data-rendered]')) {
                    try { window.grecaptcha.reset(form.querySelector('.captcha-slot').dataset.widgetId); } catch (e) { /* ignore */ }
                }
                this.$nextTick(() => form.querySelector('[aria-invalid="true"]')?.focus());
            } else if (res.status === 429) {
                this.formError = 'Too many attempts. Please wait a minute and try again.';
            } else if (res.ok) {
                const body = await res.json();
                this.success = true;
                try { sessionStorage.removeItem('gbt_quiz'); } catch (e) { /* ignore */ }
                pushEvent({ event: 'enquiry_submit', form_name: formName, ...(body.event || {}) });
                setTimeout(() => (window.location.href = body.redirect), 400);
                return;
            } else {
                this.formError = 'Something went wrong. Please try again or contact us directly.';
            }
        } catch (e) {
            this.formError = 'We could not reach the server. Please check your connection and try again.';
        }
        this.sending = false;
    },
}));

/* ---------------------------------------------------------------------------
 * Hero quiz: one question per step, answers kept in Alpine state and submitted
 * with the contact form in a single request.
 * options = { stepKey: { value: label } }
 * ------------------------------------------------------------------------- */
Alpine.data('quiz', (keys, options, selectKeys = []) => ({
    step: 0,
    total: keys.length,
    answers: {},
    advancing: false, // true for a moment after a tile is picked, so a double tap cannot skip a question
    started: false,
    browsing: false, // true while the visitor arrows through a closed dropdown (Windows fires `change` per key press)
    init() {
        // Resume where the visitor left off if they navigated away and came back (this tab only).
        try {
            const saved = JSON.parse(sessionStorage.getItem('gbt_quiz') || 'null');
            if (saved && saved.keys === keys.join(',') && saved.step > 0 && saved.step <= this.total) {
                this.answers = saved.answers || {};
                this.step = saved.step;
                this.started = true;
            }
        } catch (e) { /* storage blocked: start fresh */ }
        this.$watch('step', () => this.save());
        this.$watch('answers', () => this.save());
    },
    save() {
        try {
            if (this.step === 0 && !Object.keys(this.answers).length) sessionStorage.removeItem('gbt_quiz');
            else sessionStorage.setItem('gbt_quiz', JSON.stringify({ keys: keys.join(','), step: this.step, answers: this.answers }));
        } catch (e) { /* ignore */ }
    },
    restart() {
        this.answers = {};
        this.step = 0;
        this.started = false;
        this.focusStep();
    },
    get labels() {
        const out = {};
        keys.forEach((k) => { if (this.answers[k]) out[k] = options[k]?.[this.answers[k]] ?? this.answers[k]; });
        return out;
    },
    get final() { return this.step >= this.total; },
    pick(key, value, auto = true) {
        if (this.advancing) return;
        this.answers[key] = value;
        if (!auto) return;
        // A short pause so the chosen tile visibly "takes" before the next question appears.
        this.advancing = true;
        setTimeout(() => { this.advancing = false; this.next(); }, window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 180);
    },
    // Dropdown steps advance on their own: on a mouse/touch pick straight away, from the keyboard on Enter
    // (arrow keys only browse the options).
    selectKeydown(e, index) {
        if (e.key === 'Enter') { e.preventDefault(); this.browsing = false; if (e.target.value && this.step === index) this.next(); }
        else if (/^(Arrow|Page|Home|End)/.test(e.key) || e.key.length === 1) this.browsing = true;
    },
    selectChange(e, index) {
        if (this.browsing) { this.browsing = false; return; }
        if (e.target.value && this.step === index) this.next();
    },
    next() {
        if (this.step >= this.total) return;
        const key = keys[this.step];
        if (!this.started) { this.started = true; pushEvent({ event: 'quiz_start' }); }
        pushEvent({ event: 'quiz_step', quiz_step: this.step + 1, quiz_step_key: key, quiz_answer: this.labels[key] || '' });
        this.step++;
        if (this.final) pushEvent({ event: 'quiz_complete', quiz_steps: this.total });
        this.focusStep();
    },
    back() {
        if (this.step > 0) this.step--;
        // No Next button, and re-choosing the same option fires no `change`, so reset a dropdown step on the way back.
        const key = keys[this.step];
        if (selectKeys.includes(key)) delete this.answers[key];
        this.focusStep();
    },
    // Move focus to the visible question heading so keyboard/screen-reader users follow the flow.
    focusStep() {
        this.$nextTick(() => {
            const heads = [...(this.$refs.card?.querySelectorAll('[data-step-heading]') ?? [])];
            heads.find((el) => el.offsetParent !== null)?.focus({ preventScroll: true });
        });
    },
}));

document.documentElement.classList.add('js');
/* Big hidden parts of the header (desktop mega menus, the phone menu panel) are marked x-ignore so Alpine does not
 * scan them on every page load; they are started on demand (menu panel: first tap of the button; mega menus: when
 * the screen is desktop width and the browser is idle). The links stay in the HTML either way. */
window.gbtInit = (el) => {
    if (!el || !el.hasAttribute('x-ignore')) return;
    el.removeAttribute('x-ignore');
    delete el._x_ignore;
    Alpine.initTree(el);
};
Alpine.start();
{
    const desktop = window.matchMedia('(min-width: 1024px)');
    const startMega = () => document.querySelectorAll('[data-mega]').forEach(window.gbtInit);
    const whenIdle = (fn) => ('requestIdleCallback' in window ? requestIdleCallback(fn, { timeout: 2500 }) : setTimeout(fn, 1200));
    const check = () => { if (desktop.matches) whenIdle(startMega); };
    if (document.readyState === 'complete') check(); else addEventListener('load', check, { once: true });
    desktop.addEventListener('change', check);
    // a hover/focus on the main nav before the idle callback fires must still open a menu
    document.addEventListener('pointerover', (e) => { if (e.target.closest && e.target.closest('header nav[aria-label="Main"]')) startMega(); }, { once: true, passive: true });
}

/* Mobile carousels (.m-carousel): thin progress bar under each, like the live site.
 * Batched (insert every bar, then read all sizes once, then write) so the page is laid out once, not once per carousel. */
{
    const items = [...document.querySelectorAll('.m-carousel')].map((c) => {
        const bar = document.createElement('div'); bar.className = 'm-progress'; bar.setAttribute('aria-hidden', 'true');
        const fill = document.createElement('i'); bar.append(fill); c.after(bar);
        return { c, fill };
    });
    const measure = (list) => {
        const m = list.map(({ c }) => ({ cw: c.clientWidth, sw: c.scrollWidth, left: c.scrollLeft }));
        list.forEach(({ c, fill }, i) => {
            const { cw, sw, left } = m[i]; const max = sw - cw;
            // keyboard users must be able to scroll a carousel that has nothing focusable inside it
            if (max > 1 && !c.querySelector('a[href],button,input,select,textarea,[tabindex]')) c.setAttribute('tabindex', '0'); else if (c.getAttribute('tabindex') === '0' && !c.querySelector('a[href],button,input,select,textarea,[tabindex]')) c.removeAttribute('tabindex');
            const share = Math.max(max > 0 ? cw / sw : 1, 0.15); const pos = max > 0 ? left / max : 0;
            fill.style.width = `${share * 100}%`; fill.style.transform = `translateX(${pos * (1 / share - 1) * 100}%)`;
        });
    };
    if (items.length) {
        measure(items);
        items.forEach((it) => it.c.addEventListener('scroll', () => measure([it]), { passive: true }));
        window.addEventListener('resize', () => measure(items));
    }
}

/* Package pagination without a reload: swap the list from the server's partial; plain links still work without JS. */
document.addEventListener('click', (e) => {
    const link = e.target.closest('[data-ajax-list] nav[aria-label="Pagination"] a[href]');
    if (!link || e.metaKey || e.ctrlKey || e.shiftKey || e.button) return;
    e.preventDefault();
    loadList(link.href, true);
});
window.addEventListener('popstate', () => {
    const box = document.querySelector('[data-ajax-list]');
    if (box && box.dataset.ajaxReady) loadList(location.href, false);
});
async function loadList(url, push) {
    const box = document.querySelector('[data-ajax-list]');
    if (!box) { location.href = url; return; }
    box.dataset.ajaxReady = '1';
    box.setAttribute('aria-busy', 'true'); box.style.opacity = '.5'; box.style.transition = 'opacity .15s';
    try {
        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, cache: 'no-store', credentials: 'same-origin' });
        if (!res.ok) throw new Error(res.status);
        const html = await res.text();
        if (/<html[\s>]|<!doctype/i.test(html.slice(0, 300))) throw new Error('not a list fragment'); // a cached or challenge page: do a normal load instead
        box.innerHTML = html;
        if (push) history.pushState({}, '', url);
        const top = (box.closest('section') || box).getBoundingClientRect().top + window.scrollY - 90;
        window.scrollTo({ top: Math.max(top, 0), behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        box.querySelector('[aria-current="page"]')?.closest('nav')?.setAttribute('tabindex', '-1');
    } catch (err) {
        location.href = url; // fall back to a normal page load
        return;
    }
    box.removeAttribute('aria-busy'); box.style.opacity = '';
}

/* Story stats: count up once when they scroll into view (numbers stay in the HTML, so no-JS / reduced motion show the final value) */
const counters = document.querySelectorAll('[data-count]');
if (counters.length && 'IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
        if (!en.isIntersecting) return;
        io.unobserve(en.target);
        const el = en.target, end = +el.dataset.count, suffix = el.dataset.suffix || '', t0 = performance.now();
        const tick = (now) => {
            const k = Math.min((now - t0) / 1200, 1);
            el.textContent = Math.round(end * (1 - Math.pow(1 - k, 3))) + (k === 1 ? suffix : '');
            if (k < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }), { threshold: 0.5 });
    counters.forEach((c) => io.observe(c));
}

/* Cookie consent. Nothing that tracks loads before the visitor chooses: GTM, Google Ads, Meta Pixel and Clarity are
 * injected here only for the categories accepted (a = analytics, m = marketing). The choice lives in the gbt_consent
 * cookie (read server-side by CaptureTracking). Global Privacy Control keeps marketing off. Google Consent Mode v2
 * is updated to match. Withdrawing a category removes its cookies and reloads the page. */
{
    const NAME = 'gbt_consent', VERSION = 1;
    const cfg = window.gbtTracking || {};
    const gpc = navigator.globalPrivacyControl === true;
    const box = document.getElementById('cookie-banner');
    const loaded = {};
    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    const read = () => {
        try {
            const m = document.cookie.match(new RegExp('(?:^|; )' + NAME + '=([^;]*)'));
            const c = m ? JSON.parse(decodeURIComponent(m[1])) : null;
            return c && c.v === VERSION ? c : null;
        } catch (e) { return null; }
    };
    const write = (a, m) => {
        const c = { v: VERSION, a: a ? 1 : 0, m: m && !gpc ? 1 : 0, t: Math.floor(Date.now() / 1000) };
        document.cookie = `${NAME}=${encodeURIComponent(JSON.stringify(c))}; max-age=${182 * 86400}; path=/; SameSite=Lax${location.protocol === 'https:' ? '; Secure' : ''}`;
        return c;
    };
    const inject = (src) => { const s = document.createElement('script'); s.async = true; s.src = src; document.head.appendChild(s); };
    const purge = () => {
        const host = location.hostname.split('.');
        const domains = ['', location.hostname, '.' + location.hostname, '.' + host.slice(-2).join('.')];
        document.cookie.split('; ').map((p) => p.split('=')[0]).filter((n) => /^(_ga|_gid|_gat|_gcl|_fbp|_fbc|_clck|_clsk|CLID|ANONCHK|MR|MUID|SM|_uet|gt_first|gt_last)/.test(n)).forEach((n) => {
            domains.forEach((d) => { document.cookie = `${n}=; max-age=0; path=/${d ? '; domain=' + d : ''}`; });
        });
    };
    function apply(c) {
        const a = !!c.a, m = !!c.m && !gpc;
        gtag('consent', 'update', { analytics_storage: a ? 'granted' : 'denied', ad_storage: m ? 'granted' : 'denied', ad_user_data: m ? 'granted' : 'denied', ad_personalization: m ? 'granted' : 'denied' });
        if ((a || m) && cfg.gtm && !loaded.gtm) { loaded.gtm = 1; window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' }); inject('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(cfg.gtm)); }
        if (m && cfg.ads && !loaded.ads) { loaded.ads = 1; inject('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.ads)); gtag('js', new Date()); gtag('config', cfg.ads); }
        if (m && cfg.pixel && !loaded.pixel) {
            loaded.pixel = 1;
            !function (f, b, e, v, n, t, s) { if (f.fbq) return; n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); }; if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = []; t = b.createElement(e); t.async = !0; t.src = v; s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s); }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            window.fbq('init', cfg.pixel); window.fbq('track', 'PageView');
        }
        if (a && cfg.clarity && !loaded.clarity) {
            loaded.clarity = 1;
            (function (c, l, a2, r, i, t, y) { c[a2] = c[a2] || function () { (c[a2].q = c[a2].q || []).push(arguments); }; t = l.createElement(r); t.async = 1; t.src = 'https://www.clarity.ms/tag/' + i; y = l.getElementsByTagName(r)[0]; y.parentNode.insertBefore(t, y); })(window, document, 'clarity', 'script', cfg.clarity);
        }
    }
    gtag('consent', 'default', { analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
    let current = read();
    if (current) apply(current);

    if (box) {
        const panel = box.querySelector('[data-cc-panel]'), custom = box.querySelector('[data-cc="custom"]'), save = box.querySelector('[data-cc="save"]');
        const boxA = box.querySelector('[data-cc-a]'), boxM = box.querySelector('[data-cc-m]');
        if (gpc) { boxM.disabled = true; boxM.checked = false; box.querySelector('[data-cc-gpc]').hidden = false; }
        const open = (focus) => {
            boxA.checked = !!(current && current.a); boxM.checked = !gpc && !!(current && current.m);
            box.hidden = false;
            if (focus) { panel.hidden = false; custom.hidden = true; save.hidden = false; box.querySelector('[data-cc-title]').focus(); }
        };
        const choose = (a, m) => {
            const was = current || {};
            current = write(a, m);
            const withdrew = (loaded.gtm && !current.a && !current.m) || (loaded.clarity && !current.a) || ((loaded.ads || loaded.pixel) && !current.m) || (was.m && !current.m && /(^|; )(gt_first|gt_last)=/.test(document.cookie));
            if (withdrew) { purge(); location.reload(); return; }
            apply(current); box.hidden = true;
            // The landing request happened before this choice, so nothing was stored. Ask the server for this same URL
            // once, now that marketing is allowed, so it writes gt_first / gt_last with the UTMs / click IDs still in the URL.
            if (current.m && !was.m) fetch(location.href, { credentials: 'same-origin', keepalive: true, headers: { 'X-Gbt-Capture': '1', 'X-Gbt-Referrer': document.referrer || '' } }).catch(() => {});
        };
        if (!current) open(false);
        box.addEventListener('click', (e) => {
            const b = e.target.closest('[data-cc]'); if (!b) return;
            const k = b.dataset.cc;
            if (k === 'accept') choose(true, true);
            else if (k === 'reject') choose(false, false);
            else if (k === 'custom') { panel.hidden = false; custom.hidden = true; save.hidden = false; boxA.focus(); }
            else if (k === 'save') choose(boxA.checked, boxM.checked);
        });
        document.addEventListener('click', (e) => { if (e.target.closest('[data-cookie-settings]')) { e.preventDefault(); open(true); } });
    }
}
