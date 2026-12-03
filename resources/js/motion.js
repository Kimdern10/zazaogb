/**
 * ZazaOGB motion: scroll reveals, staggered entrances, count-ups and page transitions.
 * Shared by the website (site.js) and the admin panel (admin.js).
 * Everything is skipped for visitors who ask their device for reduced motion.
 */

export const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let observer;
function getObserver() {
    if (observer) return observer;
    observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('m-in');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0 });
    return observer;
}

/**
 * Hide elements (without a flash) and reveal them as they scroll into view.
 * @param {Element[]} elements
 * @param {(el: Element, i: number) => {variant?: string, delay?: number}} options
 */
export function reveal(elements, options = () => ({})) {
    if (reducedMotion() || !('IntersectionObserver' in window)) return;
    const fresh = elements.filter((el) => el && !el.classList.contains('m-reveal') && !el.hasAttribute('data-reveal'));
    fresh.forEach((el, i) => {
        const { variant = 'up', delay = 0 } = options(el, i);
        el.classList.add('m-reveal', `m-${variant}`, 'm-prep');
        el.style.setProperty('--m-delay', `${delay}ms`);
    });
    // Let the hidden state apply instantly, then switch transitions back on.
    void document.body.offsetHeight;
    requestAnimationFrame(() => fresh.forEach((el) => {
        el.classList.remove('m-prep');
        getObserver().observe(el);
    }));
}

/** Count a number up from 0 when it comes into view (keeps commas, decimals, + and % signs). */
export function countUp(el, duration = 1300) {
    if (el.dataset.counted || reducedMotion()) return;
    const raw = el.textContent.trim();
    const match = raw.match(/^([^\d-]*)(-?[\d,]*\.?\d+)(.*)$/);
    if (!match) return;
    const [, prefix, numberText, suffix] = match;
    const target = parseFloat(numberText.replace(/,/g, ''));
    if (!Number.isFinite(target) || target === 0) return;
    const decimals = (numberText.split('.')[1] || '').length;
    const withCommas = numberText.includes(',');
    el.dataset.counted = '1';

    const format = (n) => {
        const fixed = n.toFixed(decimals);
        return prefix + (withCommas ? Number(fixed).toLocaleString('en-US', { minimumFractionDigits: decimals }) : fixed) + suffix;
    };
    const run = () => {
        const start = performance.now();
        const tick = (now) => {
            const p = Math.min((now - start) / duration, 1);
            el.textContent = format(target * (1 - Math.pow(1 - p, 4)));
            if (p < 1) requestAnimationFrame(tick);
            else el.textContent = raw;
        };
        el.textContent = format(0);
        requestAnimationFrame(tick);
    };
    const io = new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting) { io.disconnect(); run(); }
    }, { threshold: 0.4 });
    io.observe(el);
}

/** Play a short entrance animation on a freshly shown page area. */
export function pageEnter(el) {
    if (!el || reducedMotion()) return;
    el.classList.remove('m-page');
    void el.offsetWidth;
    el.classList.add('m-page');
    // Remove the class when done: an element that keeps a transform animation acts as a frame for
    // "fixed" children, which would break pinned sections and make content vanish while scrolling.
    el.addEventListener('animationend', () => el.classList.remove('m-page'), { once: true });
    setTimeout(() => el.classList.remove('m-page'), 900);
}

/* Safety net: anything already scrolled past (or on screen) is always shown, even if the
   browser missed its "came into view" moment (fast scrolling, pinned sections, smooth scroll). */
let sweepQueued = false;
function sweep() {
    sweepQueued = false;
    const limit = window.innerHeight * 0.98;
    document.querySelectorAll('.m-reveal:not(.m-in)').forEach((el) => {
        if (el.getBoundingClientRect().top < limit) {
            el.classList.add('m-in');
            observer?.unobserve(el);
        }
    });
}
window.addEventListener('scroll', () => {
    if (sweepQueued) return;
    sweepQueued = true;
    setTimeout(() => requestAnimationFrame(sweep), 250);
}, { passive: true });
window.addEventListener('resize', () => setTimeout(sweep, 300));

/** Staggered rise-in for a list of elements (used in the admin). */
export function stagger(elements, step = 45, max = 600) {
    if (reducedMotion()) return;
    elements.forEach((el, i) => {
        el.classList.remove('m-rise');
        void el.offsetWidth;
        el.style.setProperty('--m-delay', `${Math.min(i * step, max)}ms`);
        el.classList.add('m-rise');
    });
}
