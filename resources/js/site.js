import { reveal, pageEnter, reducedMotion } from './motion';
import { premiumEnabled, startPremium } from './premium';

/**
 * ZazaOGB public website scripts.
 * - Branded loading screen on the first visit
 * - Smooth page changes with Livewire (no full reloads) and a yellow progress bar
 * - Scroll progress line, fade-in images, back-to-top friendly anchors
 */

const root = document.documentElement;

/* ---------- Loading screen ---------- */
function hideLoader() {
    root.classList.add('is-loaded');
}
if (document.readyState !== 'loading') {
    hideLoader();
} else {
    // Hide as soon as the page is readable; don't wait for every photo and the video.
    document.addEventListener('DOMContentLoaded', () => setTimeout(hideLoader, 150), { once: true });
    setTimeout(hideLoader, 1200);
}

/* ---------- Scroll progress line ---------- */
function updateScrollProgress() {
    const bar = document.getElementById('scroll-progress');
    if (!bar) return;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    bar.style.transform = `scaleX(${max > 0 ? Math.min(window.scrollY / max, 1) : 0})`;
}
window.addEventListener('scroll', updateScrollProgress, { passive: true });
window.addEventListener('resize', updateScrollProgress, { passive: true });

/* ---------- Fade images in once they have loaded ---------- */
function fadeInImages() {
    document.querySelectorAll('img[loading="lazy"]:not([data-faded])').forEach((img) => {
        img.dataset.faded = '1';
        if (img.complete) return;
        img.classList.add('img-fade');
        img.addEventListener('load', () => img.classList.add('img-loaded'), { once: true });
        img.addEventListener('error', () => img.classList.add('img-loaded'), { once: true });
    });
}

/* ---------- Smooth page changes with Livewire ---------- */
const SKIP_PATHS = /^\/(admin|login|logout|register|dashboard|settings|forgot-password|reset-password|two-factor|email|user|livewire)/;

function isTranslated() {
    return /(?:^|;\s*)googtrans=\/[^/]+\/(?!en\b)[^;]+/.test(document.cookie);
}

// "See plugins on the website" from admin: show the welcome popup and cookie banner again.
if (new URLSearchParams(location.search).has('plugin-preview')) {
    try {
        localStorage.removeItem('zaza-popup-seen');
        localStorage.removeItem('zazaogb_cookies');
    } catch (e) {}
}

document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    const link = event.target.closest('a[href]');
    if (!link || link.target || link.hasAttribute('download') || link.hasAttribute('wire:navigate') || link.dataset.noNavigate !== undefined) return;

    const url = new URL(link.href, location.href);
    if (url.origin !== location.origin || SKIP_PATHS.test(url.pathname)) return;
    if (/\.(pdf|jpe?g|png|webp|svg|mp4|webm|zip)$/i.test(url.pathname)) return;
    if (url.pathname === location.pathname && url.search === location.search && url.hash) return; // same-page anchor

    // Google ads, chat widgets and custom code need normal page loads (and so do translated pages).
    // The curtain still closes over the old page; the loading screen then opens the new one.
    if (root.hasAttribute('data-full-reload') || isTranslated() || !window.Livewire?.navigate) {
        if (typeof window.zazaCurtainCover === 'function' && window.zazaCurtainCover()) {
            event.preventDefault();
            setTimeout(() => location.assign(url.href), 420);
        }
        return;
    }

    event.preventDefault();
    window.Livewire.navigate(url.href);
});

/* ---------- Modern motion: scroll reveals, image wipes, hero parallax, page transitions ---------- */
function siteMotion() {
    const main = document.querySelector('main');
    if (!main || main.dataset.motion) return;
    main.dataset.motion = '1';

    const hero = main.querySelector(':scope > section:first-child h1')?.closest('section');
    const skip = (el) => (hero && hero.contains(el))
        || el.closest('[wire\\:id], [data-reveal], [x-cloak]')
        || (el.parentElement && el.parentElement.closest('.m-reveal'));

    // Cards and columns in grids: rise in one after another.
    const gridItems = [];
    main.querySelectorAll('.grid').forEach((grid) => {
        const items = [...grid.children].filter((c) => c.offsetParent !== null);
        if (items.length < 2) return;
        items.forEach((item, i) => !skip(item) && gridItems.push([item, i]));
    });
    reveal(gridItems.map(([el]) => el), (el, i) => ({ variant: 'up', delay: (gridItems[i][1] % 4) * 90 }));

    // Section headings and intros (headlines are split into lines by premium.js when it is on).
    const heads = [...main.querySelectorAll(premiumEnabled ? 'section h2 + p, section .link-more' : 'section h2, section h2 + p, section .link-more')].filter((el) => !skip(el));
    reveal(heads, (el) => ({ variant: el.tagName === 'H2' ? 'up' : 'fade', delay: el.tagName === 'H2' ? 0 : 120 }));

    // Large photos: a soft wipe and settle.
    const photos = [...main.querySelectorAll('img')].filter((img) => !img.classList.contains('hero-slide') && !img.closest('article.group')
        && !(hero && hero.contains(img)) && img.getBoundingClientRect().width > 220 && !img.closest('[wire\\:id]'));
    reveal(photos, () => ({ variant: 'wipe' }));
}

// Hero text drifts up and fades as you scroll past it.
let heroText = null;
function bindParallax() {
    // Only the home page's photo/video hero fades its text away; page titles elsewhere stay put.
    const heroSection = document.querySelector('main > section:first-child');
    heroText = heroSection?.querySelector('.hero-slide, video') ? heroSection.querySelector('h1')?.parentElement || null : null;
}
window.addEventListener('scroll', () => {
    if (!heroText || reducedMotion()) return;
    const y = window.scrollY;
    if (y > window.innerHeight) return;
    heroText.style.transform = `translate3d(0, ${y * 0.22}px, 0)`;
    heroText.style.opacity = String(Math.max(0, 1 - y / (window.innerHeight * 0.85)));
}, { passive: true });

/* ---------- Run on first load and after every Livewire page change ---------- */
function onPageReady() {
    hideLoader();
    updateScrollProgress();
    fadeInImages();
    siteMotion();
    bindParallax();

    // Jump to #anchor after a Livewire page change
    if (location.hash) {
        const target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
        if (target) setTimeout(() => target.scrollIntoView(), 50);
    }

    // Count this page view in Google Analytics, if the plugin is on
    if (typeof window.gtag === 'function') {
        window.gtag('event', 'page_view', { page_location: location.href, page_title: document.title });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updateScrollProgress();
    fadeInImages();
    siteMotion();
    bindParallax();
    startPremium();
});
// If the animation library cannot load, fall back to simple heading reveals.
document.addEventListener('zaza:premium-failed', () => {
    reveal([...document.querySelectorAll('main section h2')], () => ({ variant: 'up' }));
});
document.addEventListener('livewire:navigated', onPageReady);
// Smooth page change: the new page slides in gently.
document.addEventListener('livewire:navigated', () => pageEnter(document.querySelector('main')));
