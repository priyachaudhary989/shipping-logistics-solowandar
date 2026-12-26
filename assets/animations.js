/* =========================================================
   MAHALAXMI-STYLE ANIMATION SYSTEM  (ported for Solowandar)
========================================================= */
document.addEventListener('DOMContentLoaded', function () {

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasIO = 'IntersectionObserver' in window;
    document.body.classList.add('page-loaded');

    /* ---------- 1. AOS attributes ---------- */
    const skip = el => el.closest('.site-header') || el.classList.contains('reveal') ||
                       el.classList.contains('reveal-section') || el.hasAttribute('data-aos');
    const aos = (sel, type, opt) => document.querySelectorAll(sel).forEach((el, i) => {
        if (skip(el)) return;
        el.setAttribute('data-aos', type);
        el.setAttribute('data-aos-duration', (opt && opt.dur) || 1800);
        if (opt && opt.stagger) el.setAttribute('data-aos-delay', (i % 3) * 150);
        else if (opt && opt.delay) el.setAttribute('data-aos-delay', opt.delay);
    });

    aos('.section', 'fade-up', { delay: 100 });
    aos('.section-photo-pair .photo-main, .leadership-photo, .home-hero-image', 'fade-right', { delay: 100 });
    aos('.section-photo-pair .photo-side', 'fade-left', { delay: 100 });
    aos('.section-heading h2, .section h2, .section h3, .leadership-copy h3, .page-hero h1', 'fade-up');
    aos('.section p, .leadership-copy p, .leadership-heading p', 'fade-up');
    aos('.feature-card, .director-card', 'flip-up', { stagger: true });
    aos('.service-tile, .contact-card, .faq-item', 'zoom-in', { stagger: true });
    aos('.btn', 'zoom-in', { dur: 1500 });

    document.querySelectorAll('.section-photo, .leadership-photo').forEach(el => el.classList.add('water-image'));

    if (window.AOS && !reduce) {
        AOS.init({ duration: 1800, offset: 100, once: true, easing: 'ease-in-out', mirror: false });
    } else {
        document.querySelectorAll('[data-aos]').forEach(el => el.removeAttribute('data-aos'));
    }

    /* ---------- 2. Scroll reveal (footer, CTA, etc.) ---------- */
    const revealSel = '.cta-band, .footer-grid > div, .copyright, .leadership-message, .leadership-heading';
    const revealEls = document.querySelectorAll(revealSel);
    revealEls.forEach(el => el.classList.add('scroll-reveal'));
    if (!reduce && hasIO) {
        const io = new IntersectionObserver((entries, o) => entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('reveal-visible'); o.unobserve(e.target); }
        }), { threshold: .12, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(el => io.observe(el));
    } else revealEls.forEach(el => el.classList.add('reveal-visible'));

    /* ---------- 3. Left / right slide ---------- */
    const slide = document.querySelectorAll('.reveal-left, .reveal-right');
    if (!reduce && hasIO) {
        const so = new IntersectionObserver((entries, o) => entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('is-visible'); o.unobserve(e.target); }
        }), { threshold: .15, rootMargin: '0px 0px -50px 0px' });
        slide.forEach(el => so.observe(el));
    } else slide.forEach(el => el.classList.add('is-visible'));

    /* ---------- 4. Water ripple highlight on images ---------- */
    document.querySelectorAll('.water-image').forEach(el => {
        el.addEventListener('pointermove', e => {
            const r = el.getBoundingClientRect();
            el.style.setProperty('--ripple-x', ((e.clientX - r.left) / r.width * 100) + '%');
            el.style.setProperty('--ripple-y', ((e.clientY - r.top) / r.height * 100) + '%');
            el.classList.add('water-active');
        });
        el.addEventListener('pointerleave', () => el.classList.remove('water-active'));
    });

    /* ---------- 5. Click ripple ---------- */
    if (!reduce) {
        document.addEventListener('click', e => {
            const t = e.target.closest('.btn, .nav-cta, .language-toggle');
            if (!t) return;
            const r = document.createElement('span');
            r.className = 'click-ripple';
            const b = t.getBoundingClientRect();
            r.style.left = (e.clientX - b.left) + 'px';
            r.style.top = (e.clientY - b.top) + 'px';
            t.appendChild(r);
            setTimeout(() => r.remove(), 650);
        });
    }

    /* ---------- 6. Back to top ---------- */
    const top = document.getElementById('backToTop');
    if (top) {
        window.addEventListener('scroll', () => top.classList.toggle('show', window.scrollY > 350), { passive: true });
        top.addEventListener('click', e => { e.preventDefault(); window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });
    }

    /* ---------- 7. Light-word heading scrub (GSAP) ---------- */
    if (window.gsap && window.ScrollTrigger && !reduce) {
        gsap.registerPlugin(ScrollTrigger);
        const dark = '.trust-strip, .hero-image-overlay, .cta-band, .leadership-message, .footer, .hero, .home-hero, .site-header, .hero-slide';
        document.querySelectorAll('h1, h2, h3').forEach(h => {
            if (h.dataset.animated === 'true' || h.closest(dark) || h.children.length) return;
            const text = h.textContent.trim();
            if (!text) return;
            h.dataset.animated = 'true';
            h.setAttribute('aria-label', text);
            h.textContent = '';
            text.split(/\s+/).forEach(w => {
                const s = document.createElement('span');
                s.className = 'light-word';
                s.textContent = w;
                h.appendChild(s);
                h.appendChild(document.createTextNode(' '));
            });
            gsap.fromTo(h.querySelectorAll('.light-word'),
                { backgroundPosition: '100% 0%' },
                { backgroundPosition: '0% 0%', stagger: .15, ease: 'none',
                  scrollTrigger: { trigger: h, start: 'top 90%', end: 'bottom 30%', scrub: 1 } });
        });
        ScrollTrigger.refresh();
    }

    /* ---------- 8. Language switcher (Google Translate) ---------- */
    (function () {
        const toggle = document.getElementById('languageToggle');
        const menu = document.getElementById('languageMenu');
        const label = document.getElementById('currentLanguage');
        if (!toggle || !menu || !label) return;

        toggle.addEventListener('click', e => {
            e.stopPropagation();
            toggle.setAttribute('aria-expanded', String(menu.classList.toggle('show')));
        });
        document.addEventListener('click', e => {
            if (!e.target.closest('.language-switcher')) {
                menu.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        window.googleTranslateElementInit = function () {
            if (!window.google || !google.translate) return;
            new google.translate.TranslateElement({
                pageLanguage: 'en', includedLanguages: 'en,hi,fr,es,zh-TW,ta,te', autoDisplay: false
            }, 'google_translate_element');
        };
        if (!document.getElementById('google-translate-script')) {
            const s = document.createElement('script');
            s.id = 'google-translate-script';
            s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            s.async = true;
            document.head.appendChild(s);
        }

        menu.querySelectorAll('[data-lang]').forEach(btn => btn.addEventListener('click', () => {
            const lang = btn.dataset.lang;
            label.textContent = btn.dataset.label;
            menu.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
            const setCookie = v => {
                document.cookie = 'googtrans=' + v + '; path=/; max-age=31536000';
                document.cookie = 'googtrans=' + v + '; path=/; domain=' + location.hostname + '; max-age=31536000';
            };
            if (lang === 'en') { setCookie('/en/en'); location.reload(); return; }
            setCookie('/en/' + lang);
            const apply = () => {
                const sel = document.querySelector('.goog-te-combo');
                if (sel) { sel.value = lang; sel.dispatchEvent(new Event('change')); }
            };
            apply(); setTimeout(apply, 700); setTimeout(apply, 1500);
        }));
    })();
});
