{{-- Request a Quote Buttons (plugin): a quote bar fixed to the bottom of product pages on phones. --}}
@if (($config['mobile_bar'] ?? 'on') === 'on' && request()->routeIs('metals.show') && ($quoteProduct = request()->route('product')) instanceof \App\Models\Product)
    <div class="zz-quote-bar" x-data="{ show: false, check() { const s = document.getElementById('enquiry'); this.show = window.scrollY > 320 && (! s || s.getBoundingClientRect().top > window.innerHeight * 0.85) } }" x-init="check()" x-on:scroll.window.passive="check()" :class="show && 'is-on'">
        <div class="zz-quote-bar__text">
            <span class="zz-quote-bar__label">Interested in</span>
            <span class="zz-quote-bar__name">{{ $quoteProduct->name }}</span>
        </div>
        <a href="#enquiry" class="zz-quote-bar__btn">{{ $config['button'] ?: 'Request a quote' }}</a>
    </div>
    <style>
        /* Bottom-left pill, so it never covers the WhatsApp / back-to-top buttons on the right. */
        .zz-quote-bar { position: fixed; left: .875rem; bottom: calc(1.125rem + env(safe-area-inset-bottom)); z-index: 45; display: flex; align-items: center; gap: .75rem; max-width: calc(100% - 6.25rem); padding: .375rem .375rem .375rem 1rem; background: #fff; border-radius: 999px; box-shadow: 0 12px 30px -10px rgb(0 0 0 / .35), 0 0 0 1px rgb(0 0 0 / .06); transform: translateY(160%); transition: transform .4s cubic-bezier(.2,.8,.2,1); }
        .zz-quote-bar.is-on { transform: none; }
        .zz-quote-bar__text { min-width: 0; flex: 1; line-height: 1.15; }
        .zz-quote-bar__label { display: block; font-size: .625rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: #64748b; }
        .zz-quote-bar__name { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: .875rem; font-weight: 600; color: #0e0f12; }
        .zz-quote-bar__btn { flex-shrink: 0; border-radius: 999px; background: var(--color-brand-400, #e2b230); color: #0e0f12; font-size: .8125rem; font-weight: 600; padding: .65rem 1rem; white-space: nowrap; }
        @media (min-width: 768px) { .zz-quote-bar { display: none; } }
    </style>
@endif
