{{-- Back to top: a small round button in the bottom-right corner with a ring that fills as you scroll.
     Styled here (not with build classes) so changes show without rebuilding. --}}
<style>
    .zz-top { position: fixed; right: 1.625rem; bottom: 1.375rem; z-index: 60; width: 44px; height: 44px; border: 0; padding: 0; border-radius: 999px;
        display: flex; align-items: center; justify-content: center; cursor: pointer; color: #0e0f12; background: #fff;
        box-shadow: 0 10px 24px -10px rgb(14 15 18 / .45), 0 0 0 1px rgb(14 15 18 / .06);
        opacity: 0; transform: translateY(12px) scale(.9); pointer-events: none;
        transition: opacity .35s ease, transform .45s cubic-bezier(.16, 1, .3, 1), background-color .25s, color .25s; }
    .zz-top.is-shown { opacity: 1; transform: none; pointer-events: auto; }
    .zz-top:hover { background: #0e0f12; color: var(--color-brand-400, #e2b230); }
    .zz-top:focus-visible { outline: 3px solid rgb(226 178 48 / .5); outline-offset: 3px; }
    .zz-top__ring { position: absolute; inset: 0; transform: rotate(-90deg); }
    .zz-top__ring circle { fill: none; stroke-width: 2.5; }
    .zz-top__track { stroke: rgb(14 15 18 / .08); }
    .zz-top__fill { stroke: var(--color-brand-400, #e2b230); stroke-linecap: round; transition: stroke-dashoffset .15s linear; }
    .zz-top__arrow { position: relative; width: 18px; height: 18px; transition: transform .35s cubic-bezier(.16, 1, .3, 1); }
    .zz-top:hover .zz-top__arrow { transform: translateY(-2px); }
    @media (max-width: 639px) { .zz-top { right: 1.5rem; bottom: 1.25rem; width: 40px; height: 40px; } }
    @media (prefers-reduced-motion: reduce) { .zz-top, .zz-top__arrow, .zz-top__fill { transition: none; } }
</style>
<button type="button" id="back-to-top" class="zz-top" aria-label="Back to top">
    <svg class="zz-top__ring" viewBox="0 0 44 44" aria-hidden="true">
        <circle class="zz-top__track" cx="22" cy="22" r="20.5" />
        <circle class="zz-top__fill" cx="22" cy="22" r="20.5" stroke-dasharray="128.8" stroke-dashoffset="128.8" />
    </svg>
    <svg class="zz-top__arrow" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5v-15m0 0l-6.75 6.75M12 4.5l6.75 6.75"/></svg>
</button>
<script>
    (function () {
        var btn = document.getElementById('back-to-top');
        if (!btn) return;
        var fill = btn.querySelector('.zz-top__fill');
        var update = function () {
            var max = document.documentElement.scrollHeight - window.innerHeight;
            var p = max > 0 ? Math.min(1, window.scrollY / max) : 0;
            fill.style.strokeDashoffset = String(128.8 * (1 - p));
            btn.classList.toggle('is-shown', window.scrollY > 500);
        };
        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        btn.addEventListener('click', function () {
            if (window.zazaLenis) window.zazaLenis.scrollTo(0); else window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        update();
    })();
</script>
