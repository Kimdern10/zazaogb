/**
 * ZazaOGB premium motion layer (website only).
 *
 * Built on GSAP (+ ScrollTrigger, SplitText) and Lenis, loaded from the jsDelivr CDN so no
 * npm install is needed. If the CDN cannot be reached the site keeps the lighter animations
 * from motion.js, so nothing ever breaks.
 *
 *  - Smooth inertia scrolling (computers only)
 *  - Headlines revealed line by line from behind a mask
 *  - "How it works" pinned: the steps slide sideways as you scroll (computers)
 *  - Photo parallax for depth
 *  - Magnetic buttons
 *  - 3D tilt on product and news cards
 *  - A yellow curtain with the logo between page changes
 *  - Yellow tags that draw in from the left
 * Phones get a lighter set. Visitors with "reduce motion" switched on get none of it.
 */

const CDN = 'https://cdn.jsdelivr.net/npm';
const LIBS = [
    `${CDN}/gsap@3.13.0/dist/gsap.min.js`,
    `${CDN}/gsap@3.13.0/dist/ScrollTrigger.min.js`,
    `${CDN}/gsap@3.13.0/dist/SplitText.min.js`,
    `${CDN}/lenis@1.3.4/dist/lenis.min.js`,
];

const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const desktop = () => window.matchMedia('(min-width: 1024px) and (pointer: fine)').matches;

// The heavy effects (GSAP, split-line headlines, parallax, smooth scrolling) run on desktop computers only.
// Phones skip downloading them altogether: pages appear sooner and scrolling stays smooth.
// The page-change curtain is plain CSS, so phones keep it.
// Tell motion.js that headings are handled here (so they are not animated twice).
export const premiumEnabled = !reduced() && desktop();
const curtainEnabled = !reduced();
if (premiumEnabled) {
    // Hide headlines for a moment so they don't flash before their entrance (never longer than 2.5 s).
    document.documentElement.classList.add('is-premium', 'zz-pending');
    setTimeout(() => document.documentElement.classList.remove('zz-pending'), 1200); // never hide headings for long
}

function loadScript(src) {
    return new Promise((resolve, reject) => {
        if (document.querySelector(`script[src="${src}"]`)) return resolve();
        const s = document.createElement('script');
        s.src = src;
        s.async = false; // keep order: gsap before its plugins
        s.onload = resolve;
        s.onerror = () => reject(new Error(`Could not load ${src}`));
        document.head.appendChild(s);
    });
}

let ready;
function loadLibs() {
    ready ??= Promise.all(LIBS.map(loadScript)).then(() => {
        window.gsap.registerPlugin(window.ScrollTrigger, window.SplitText);
    });
    return ready;
}

let lenis = null;
let ctx = null;

/* ------------------------------------------------------------------ smooth scroll */
function startLenis() {
    if (lenis || !desktop() || !window.Lenis) return;
    lenis = new window.Lenis({ duration: 1.15, easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true, allowNestedScroll: true });
    lenis.on('scroll', window.ScrollTrigger.update);
    window.gsap.ticker.add((time) => lenis && lenis.raf(time * 1000));
    window.gsap.ticker.lagSmoothing(0);
    window.zazaLenis = lenis;

    // In-page links (#enquiry etc.) glide instead of jumping.
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href*="#"]');
        if (!link || !lenis) return;
        const url = new URL(link.href, location.href);
        if (url.pathname !== location.pathname || !url.hash) return;
        const target = document.querySelector(url.hash);
        if (!target) return;
        e.preventDefault();
        lenis.scrollTo(target, { offset: -90 });
        history.replaceState(null, '', url.hash);
    });
}

/* ------------------------------------------------------------------ page curtain */
let curtain;
function buildCurtain() {
    if (curtain || reduced()) return;
    const logo = document.querySelector('header img[src*="logo"]')?.getAttribute('src');
    curtain = document.createElement('div');
    curtain.className = 'zz-curtain';
    curtain.setAttribute('aria-hidden', 'true');
    curtain.innerHTML = `<div class="zz-curtain__panel"></div><div class="zz-curtain__panel zz-curtain__panel--dark"></div>${logo ? `<img class="zz-curtain__logo" src="${logo}" alt="">` : ''}`;
    // Livewire replaces <body> on page changes, so the curtain lives on <html>.
    document.documentElement.appendChild(curtain);
}
let curtainSafety;
document.addEventListener('livewire:navigate', (e) => {
    if (!curtain || e.detail?.history) return; // no curtain for back/forward
    curtain.classList.remove('is-leaving');
    curtain.classList.add('is-covering');
    // Never leave the page covered: lift after 4 s even if the new page never reports back.
    clearTimeout(curtainSafety);
    curtainSafety = setTimeout(dropCurtain, 4000);
});
/** Close the curtain before a normal (full) page load. Returns false when there is no curtain. */
window.zazaCurtainCover = () => {
    if (!curtain) return false;
    curtain.classList.remove('is-leaving');
    curtain.classList.add('is-covering');
    clearTimeout(curtainSafety);
    curtainSafety = setTimeout(dropCurtain, 4000);
    return true;
};
/**
 * Going Back, Livewire puts back its saved copy of the page, taken while the curtain was covering it.
 * That copy brings a second, frozen curtain with it: remove every curtain except the real one.
 */
function removeCurtainCopies() {
    document.querySelectorAll('.zz-curtain').forEach((el) => { if (el !== curtain) el.remove(); });
}
document.addEventListener('livewire:navigated', removeCurtainCopies);
/** Remove the curtain straight away (no animation). */
function dropCurtain() {
    clearTimeout(curtainSafety);
    removeCurtainCopies();
    curtain?.classList.remove('is-covering', 'is-leaving');
    document.documentElement.classList.remove('zz-pending');
}
// Phones keep the old page in memory: going Back shows it exactly as it was left, curtain included.
window.addEventListener('pageshow', (e) => { if (e.persisted) dropCurtain(); });
window.addEventListener('popstate', dropCurtain);
function liftCurtain() {
    clearTimeout(curtainSafety);
    if (!curtain || !curtain.classList.contains('is-covering')) return;
    // Short hold so the logo is seen, then lift (kept quick so pages feel fast).
    setTimeout(() => {
        curtain.classList.add('is-leaving');
        setTimeout(() => curtain.classList.remove('is-covering', 'is-leaving'), 500);
    }, 120);
}

/* ------------------------------------------------------------------ per page */
function pageEffects() {
    const { gsap, ScrollTrigger, SplitText } = window;
    const main = document.querySelector('main');
    if (!main || main.dataset.premium) return;
    main.dataset.premium = '1';
    const hero = main.querySelector(':scope > section:first-child h1')?.closest('section');
    const inHero = (el) => hero && hero.contains(el);
    const isDesktop = desktop();

    ctx = gsap.context(() => {
        /* Headlines: lines rise from behind a mask */
        main.querySelectorAll('h2').forEach((h) => {
            if (inHero(h) || h.closest('[wire\\:id], .step-card')) return;
            h.classList.remove('m-reveal', 'm-up', 'm-in');
            const split = SplitText.create(h, { type: 'lines', mask: 'lines', linesClass: 'zz-line' });
            gsap.from(split.lines, {
                yPercent: 110, duration: 1.1, ease: 'expo.out', stagger: 0.09,
                scrollTrigger: { trigger: h, start: 'top 88%', once: true },
            });
        });

        /* Yellow tags draw in from the left */
        main.querySelectorAll('.kicker, .eyebrow').forEach((k) => {
            if (inHero(k)) return;
            gsap.fromTo(k, { clipPath: 'inset(0 100% 0 0)' }, {
                clipPath: 'inset(0 0% 0 0)', duration: 0.9, ease: 'expo.inOut',
                scrollTrigger: { trigger: k, start: 'top 92%', once: true },
            });
        });

        /* Hero: background drifts and slowly zooms as you scroll away */
        if (hero) {
            const media = hero.querySelectorAll(':scope > video, :scope > img');
            gsap.to(media, { yPercent: 12, scale: 1.08, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
        }

        /* Photo parallax for depth (photos inside a clipped frame) */
        main.querySelectorAll('img').forEach((img) => {
            if (inHero(img) || img.closest('article.group, [wire\\:id], .step-card')) return;
            const frame = img.parentElement;
            if (!frame || img.getBoundingClientRect().width < 260 || getComputedStyle(frame).overflow !== 'hidden') return;
            gsap.fromTo(img, { yPercent: isDesktop ? -7 : -4, scale: isDesktop ? 1.16 : 1.1 }, {
                yPercent: isDesktop ? 7 : 4, ease: 'none',
                scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: true },
            });
        });

        /* Key numbers and big figures pop slightly as they arrive */
        main.querySelectorAll('.text-3xl.font-semibold, .text-4xl.font-semibold').forEach((n) => {
            if (inHero(n)) return;
            gsap.from(n, { scale: 0.85, opacity: 0, duration: 0.9, ease: 'back.out(2)', scrollTrigger: { trigger: n, start: 'top 92%', once: true } });
        });

        if (!isDesktop) return;

        /* "How it works": pin the section and slide the steps sideways while scrolling */
        main.classList.remove('m-page'); // a leftover entrance animation would break the pin
        main.querySelectorAll('[data-steps]').forEach((section) => {
            const track = section.querySelector('.step-track');
            const data = window.Alpine?.$data(section);
            if (!track || !data) return;
            const distance = () => Math.max(0, track.scrollWidth - track.clientWidth);
            if (distance() < 40) return;
            // Only pin when the whole section fits on screen; short screens keep the normal slider.
            section.classList.add('is-pinned-section');
            if (section.offsetHeight > window.innerHeight + 10) { section.classList.remove('is-pinned-section'); return; }
            track.classList.add('is-pinned');
            data.pinned = true;
            const tween = gsap.to(track, {
                x: () => -distance(), ease: 'none',
                scrollTrigger: {
                    trigger: section, start: 'top top', end: () => `+=${distance() + window.innerHeight * 0.6}`,
                    pin: true, scrub: 0.6, invalidateOnRefresh: true, anticipatePin: 1,
                    onUpdate: (self) => { data.active = Math.round(self.progress * (data.total - 1)); },
                },
            });
            data.goOverride = (i) => {
                const st = tween.scrollTrigger;
                const top = st.start + (st.end - st.start) * (i / (data.total - 1));
                lenis ? lenis.scrollTo(top) : window.scrollTo({ top, behavior: 'smooth' });
            };
        });

        /* Magnetic buttons */
        main.querySelectorAll('.btn-gold, .btn-primary, .btn-outline-light, .step-arrow, .link-more').forEach((btn) => {
            const mx = gsap.quickTo(btn, 'x', { duration: 0.5, ease: 'elastic.out(1, 0.4)' });
            const my = gsap.quickTo(btn, 'y', { duration: 0.5, ease: 'elastic.out(1, 0.4)' });
            btn.addEventListener('mousemove', (e) => {
                const r = btn.getBoundingClientRect();
                mx((e.clientX - r.left - r.width / 2) * 0.3);
                my((e.clientY - r.top - r.height / 2) * 0.35);
            });
            btn.addEventListener('mouseleave', () => { mx(0); my(0); });
        });

        /* 3D tilt on product and news cards */
        main.querySelectorAll('article.group > a:first-child').forEach((card) => {
            gsap.set(card, { transformPerspective: 900, transformOrigin: 'center' });
            const rx = gsap.quickTo(card, 'rotationX', { duration: 0.6, ease: 'power3' });
            const ry = gsap.quickTo(card, 'rotationY', { duration: 0.6, ease: 'power3' });
            const article = card.parentElement;
            article.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                ry(((e.clientX - r.left) / r.width - 0.5) * 10);
                rx(-((e.clientY - r.top) / r.height - 0.5) * 8);
            });
            article.addEventListener('mouseleave', () => { rx(0); ry(0); });
        });
    }, main);
    document.documentElement.classList.remove('zz-pending');

    // Images and fonts change heights: measure again once everything has loaded.
    setTimeout(() => ScrollTrigger.refresh(), 400);
    setTimeout(() => ScrollTrigger.refresh(), 1500);
    if (document.fonts?.ready) document.fonts.ready.then(() => ScrollTrigger.refresh());
}

function cleanup() {
    ctx?.revert();
    ctx = null;
}

/* ------------------------------------------------------------------ boot */
export function startPremium() {
    if (!premiumEnabled) {
        if (curtainEnabled) buildCurtain(); // phones: curtain only, no animation libraries
        return;
    }
    loadLibs().then(() => {
        startLenis();
        // Anything whose trigger is already behind us (e.g. after a re-measure) shows straight away.
        window.ScrollTrigger.addEventListener('refresh', () => {
            window.ScrollTrigger.getAll().forEach((st) => {
                if (st.vars.once && st.animation && st.start <= window.scrollY && st.animation.progress() < 1) st.animation.progress(1);
            });
        });
        buildCurtain();
        pageEffects();
        window.addEventListener('load', () => window.ScrollTrigger.refresh(), { once: true });
    }).catch(() => {
        // CDN unreachable: show headings normally and keep the light animations.
        document.documentElement.classList.remove('is-premium', 'zz-pending');
        document.dispatchEvent(new CustomEvent('zaza:premium-failed'));
    });
}

document.addEventListener('livewire:navigating', cleanup);
document.addEventListener('livewire:navigated', () => {
    if (!premiumEnabled || !window.gsap) {
        liftCurtain(); // phones: just open the curtain on the new page
        return;
    }
    if (lenis) {
        lenis.resize();
        if (!location.hash) lenis.scrollTo(0, { immediate: true });
    }
    pageEffects();
    liftCurtain();
});
