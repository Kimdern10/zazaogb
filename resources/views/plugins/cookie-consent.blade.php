<div id="cookie-consent" class="zz-cookie fixed z-50 mx-auto hidden max-w-2xl border border-slate-200 bg-white p-5 sm:flex sm:items-center sm:gap-6">
    <p class="text-sm text-slate-600">{{ $config['message'] }} <a href="{{ route('privacy') }}" class="font-semibold text-ink underline decoration-brand-400 decoration-2 underline-offset-2">Privacy Policy</a></p>
    <button type="button" id="cookie-consent-accept" class="zz-cookie__btn btn-primary mt-4 shrink-0 px-5 py-2.5 sm:mt-0">{{ $config['button'] ?: 'Accept' }}</button>
</div>
<style>
    /* Phones: a sheet along the bottom edge, above the WhatsApp / call / back-to-top buttons. Larger screens: a card at the bottom centre. */
    .zz-cookie { z-index: 75; left: 0; right: 0; bottom: 0; border-radius: 1rem 1rem 0 0; padding-bottom: calc(1.25rem + env(safe-area-inset-bottom)); box-shadow: 0 -12px 40px -12px rgb(0 0 0 / .3); }
    .zz-cookie__btn { width: 100%; }
    @media (min-width: 640px) {
        .zz-cookie { left: 1rem; right: 1rem; bottom: 1.5rem; border-radius: .75rem; padding-bottom: 1.25rem; box-shadow: 0 25px 50px -12px rgb(0 0 0 / .25); }
        .zz-cookie__btn { width: auto; }
    }
</style>
<script>
    (function () {
        var box = document.getElementById('cookie-consent');
        var accepted = false;
        try { accepted = localStorage.getItem('zazaogb_cookies') === 'yes'; } catch (e) {}
        if (!accepted) { box.classList.remove('hidden'); }
        document.getElementById('cookie-consent-accept').addEventListener('click', function () {
            try { localStorage.setItem('zazaogb_cookies', 'yes'); } catch (e) {}
            box.remove();
        });
    })();
</script>
